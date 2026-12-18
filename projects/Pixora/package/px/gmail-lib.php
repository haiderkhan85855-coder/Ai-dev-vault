<?php
// Pixora Gmail read-only synchronization. No sending, drafting or mail modification.
declare(strict_types=1);
require_once __DIR__ . '/lib.php';
require_once __DIR__ . '/secret-lib.php';

const PIXORA_GMAIL_SCOPE = 'https://www.googleapis.com/auth/gmail.readonly';
const PIXORA_GMAIL_REDIRECT = 'https://<YOUR_DOMAIN>/px/gmail.php';

function pixora_gmail_http(string $url, ?array $form = null, string $bearer = ''): array {
    if (!function_exists('curl_init')) throw new RuntimeException('PHP cURL extension is required.');
    $ch = curl_init($url);
    $headers = ['Accept: application/json'];
    if ($bearer !== '') $headers[] = 'Authorization: Bearer ' . $bearer;
    if ($form !== null) $headers[] = 'Content-Type: application/x-www-form-urlencoded';
    curl_setopt_array($ch, [
        CURLOPT_RETURNTRANSFER => true, CURLOPT_FOLLOWLOCATION => false,
        CURLOPT_TIMEOUT => 20, CURLOPT_CONNECTTIMEOUT => 7,
        CURLOPT_HTTPHEADER => $headers,
        CURLOPT_SSL_VERIFYPEER => true, CURLOPT_SSL_VERIFYHOST => 2,
        CURLOPT_USERAGENT => 'Pixora-ReadOnly-PixelSync/1.0',
    ]);
    if ($form !== null) {
        curl_setopt($ch, CURLOPT_POST, true);
        curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($form, '', '&', PHP_QUERY_RFC3986));
    }
    $body = curl_exec($ch);
    $error = curl_error($ch);
    $status = (int)curl_getinfo($ch, CURLINFO_RESPONSE_CODE);
    curl_close($ch);
    if ($body === false) throw new RuntimeException('Gmail connection failed: ' . substr($error, 0, 140));
    $decoded = json_decode((string)$body, true);
    if ($status < 200 || $status >= 300) {
        $description = 'Google API error';
        if (is_array($decoded)) {
            if (isset($decoded['error_description']) && is_string($decoded['error_description'])) $description = $decoded['error_description'];
            elseif (isset($decoded['error']['message']) && is_string($decoded['error']['message'])) $description = $decoded['error']['message'];
            elseif (isset($decoded['error']) && is_string($decoded['error'])) $description = $decoded['error'];
        }
        if ($status === 401) $description = 'Google authorization expired or was revoked; reconnect in the dashboard.';
        throw new RuntimeException('Google API HTTP ' . $status . ': ' . substr($description, 0, 220));
    }
    if (!is_array($decoded)) throw new RuntimeException('Gmail returned invalid JSON.');
    return $decoded;
}

function pixora_gmail_connected(): bool {
    $a = pixora_secret_read('gmail_auth.json');
    $c = pixora_secret_read('gmail_client.json');
    return !empty($a['refresh_token']) && !empty($c['client_id']) && !empty($c['client_secret']);
}

function pixora_gmail_token(): string {
    $auth = pixora_secret_read('gmail_auth.json');
    $client = pixora_secret_read('gmail_client.json');
    if (empty($auth['refresh_token']) || empty($client['client_id']) || empty($client['client_secret'])) {
        throw new RuntimeException('Gmail is not connected; use Gmail setup in your dashboard.');
    }
    if (!empty($auth['access_token']) && (int)($auth['expires_at'] ?? 0) > time() + 120) return (string)$auth['access_token'];
    // A concurrent cron invocation can request another token. The scheduled job is serialized;
    // update under the JSON lock, preserving any refresh-token rotation.
    $res = pixora_gmail_http('https://oauth2.googleapis.com/token', [
        'client_id' => $client['client_id'], 'client_secret' => $client['client_secret'],
        'refresh_token' => $auth['refresh_token'], 'grant_type' => 'refresh_token',
    ]);
    if (empty($res['access_token'])) throw new RuntimeException('Google did not return an access token.');
    pixora_secret_change('gmail_auth.json', static function(array $current) use ($res): array {
        $current['access_token'] = (string)$res['access_token'];
        $current['expires_at'] = time() + (int)($res['expires_in'] ?? 3600);
        if (!empty($res['refresh_token'])) $current['refresh_token'] = (string)$res['refresh_token'];
        return $current;
    });
    return (string)$res['access_token'];
}

function pixora_gmail_decode(string $encoded): string {
    $decoded = base64_decode(strtr($encoded, '-_', '+/'), true);
    return $decoded === false ? '' : $decoded;
}

function pixora_gmail_parts(array $part, array &$texts): void {
    $body = $part['body']['data'] ?? null;
    if (is_string($body) && $body !== '') {
        $decoded = pixora_gmail_decode($body);
        // Both HTML and plain text are searched for the exact pixel endpoint.
        if ($decoded !== '') {
            $texts[] = $decoded;
            // Some messages retain quoted-printable within the decoded MIME body.
            if (strpos($decoded, '=3D') !== false) $texts[] = quoted_printable_decode($decoded);
        }
    }
    foreach (($part['parts'] ?? []) as $child) if (is_array($child)) pixora_gmail_parts($child, $texts);
}

function pixora_gmail_find_ids(array $message): array {
    $texts = [];
    if (!empty($message['payload']) && is_array($message['payload'])) pixora_gmail_parts($message['payload'], $texts);
    $ids = [];
    foreach ($texts as $body) {
        // Only count URLs pointing at our own tracker. HTML entity escaping is normalized.
        $body = html_entity_decode($body, ENT_QUOTES | ENT_HTML5, 'UTF-8');
        if (!preg_match_all('~https?://(?:www\.)?pixora\.com/px/t\.php\?[^\s<>"\']+~i', $body, $matches)) continue;
        foreach ($matches[0] as $candidate) {
            $candidate = rtrim($candidate, '.,);]');
            $query = parse_url($candidate, PHP_URL_QUERY);
            if (!is_string($query)) continue;
            parse_str($query, $params);
            $id = $params['id'] ?? null;
            if (is_string($id) && pixora_valid_id($id)) $ids[$id] = true;
        }
    }
    return array_keys($ids);
}

function pixora_gmail_set_status(array $info): void {
    pixora_change_json('gmail_sync.json', static function(array $old) use ($info): array {
        foreach ($info as $k => $v) $old[$k] = $v;
        $old['checked_at'] = date('Y-m-d H:i:s');
        return $old;
    });
}

// Suitable for a Hostinger cron task every five or fifteen minutes. Scans recent SENT items
// without ever sending email or mutating Gmail. Pixel IDs need no manual registration.
function pixora_gmail_sync(): array {
    if (!pixora_init_storage()) throw new RuntimeException('Private storage is not writable.');
    $lockFile = pixora_path('gmail-sync.lock');
    $lock = @fopen($lockFile, 'c');
    if (!$lock || !flock($lock, LOCK_EX | LOCK_NB)) {
        if ($lock) fclose($lock);
        return ['status'=>'already-running'];
    }
    try {
        $token = pixora_gmail_token();
        $seen = pixora_read_json('gmail_seen.json');
        $matched = [];
        $newSeen = [];
        $examined = 0;
        $maxPages = 3;
        $page = '';
        for ($p = 0; $p < $maxPages; $p++) {
            $query = ['labelIds'=>'SENT', 'q'=>'newer_than:14d', 'maxResults'=>100];
            if ($page !== '') $query['pageToken'] = $page;
            $list = pixora_gmail_http('https://gmail.googleapis.com/gmail/v1/users/me/messages?' . http_build_query($query), null, $token);
            foreach (($list['messages'] ?? []) as $row) {
                $msgID = (string)($row['id'] ?? '');
                if ($msgID === '' || isset($seen[$msgID])) continue;
                $m = pixora_gmail_http('https://gmail.googleapis.com/gmail/v1/users/me/messages/' . rawurlencode($msgID) . '?format=full', null, $token);
                if (!in_array('SENT', $m['labelIds'] ?? [], true)) continue;
                $ms = $m['internalDate'] ?? '';
                if (!is_numeric($ms) || (float)$ms <= 0) continue;
                $sentTime = date('Y-m-d H:i:s', (int)floor(((float)$ms) / 1000));
                foreach (pixora_gmail_find_ids($m) as $pixelId) {
                    // Keep the earliest sent timestamp if somebody reused an ID.
                    if (!isset($matched[$pixelId]) || $sentTime < $matched[$pixelId]['sent_at']) {
                        $matched[$pixelId] = ['sent_at'=>$sentTime, 'gmail_message_id'=>$msgID];
                    }
                }
                $newSeen[$msgID] = time();
                $examined++;
            }
            $page = (string)($list['nextPageToken'] ?? '');
            if ($page === '') break;
        }
        $retiredIds = pixora_read_json('deleted_pixels.json');
        if ($matched && !pixora_change_json('pixels.json', static function(array $pixels) use ($matched, $retiredIds): array {
            foreach ($matched as $id=>$mail) {
                if (isset($retiredIds[$id])) continue;
                if (!isset($pixels[$id])) {
                    $pixels[$id] = ['label'=>$id, 'status'=>'draft', 'scheduled_at'=>null, 'sent_at'=>null,
                        'created_at'=>date('Y-m-d H:i:s'), 'source'=>'gmail-sync'];
                }
                $old = (string)($pixels[$id]['sent_at'] ?? '');
                if ($old === '' || $mail['sent_at'] < $old || ($pixels[$id]['send_source'] ?? '') !== 'gmail_api') {
                    $pixels[$id]['sent_at'] = $mail['sent_at'];
                    $pixels[$id]['gmail_message_id'] = $mail['gmail_message_id'];
                }
                $pixels[$id]['status'] = 'sent';
                $pixels[$id]['send_source'] = 'gmail_api';
            }
            return $pixels;
        })) throw new RuntimeException('Could not update pixel send metadata.');
        if ($newSeen && !pixora_change_json('gmail_seen.json', static function(array $current) use ($newSeen): array {
            $cutoff = time() - 40 * 86400;
            foreach ($current as $id=>$timestamp) if ((int)$timestamp < $cutoff) unset($current[$id]);
            foreach ($newSeen as $id=>$timestamp) $current[$id] = $timestamp;
            return $current;
        })) throw new RuntimeException('Could not save Gmail sync position.');
        $result = ['status'=>'ok', 'new_messages'=>$examined, 'matched_pixels'=>count($matched), 'last_success'=>date('Y-m-d H:i:s'), 'last_error'=>''];
        pixora_gmail_set_status($result);
        return $result;
    } catch (Throwable $e) {
        pixora_gmail_set_status(['status'=>'error', 'last_error'=>substr($e->getMessage(),0,280)]);
        throw $e;
    } finally {
        flock($lock, LOCK_UN);
        fclose($lock);
    }
}
