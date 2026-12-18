<?php
// Pixora private pixel tracker utility functions.
declare(strict_types=1);
date_default_timezone_set('Asia/Karachi');

function pixora_cfg(): array {
    static $config = null;
    if ($config === null) {
        $config = require __DIR__ . '/config.php';
    }
    return $config;
}
function pixora_storage(): string { return rtrim((string)pixora_cfg()['storage_dir'], '/'); }
function pixora_init_storage(): bool {
    $dir = pixora_storage();
    if (!is_dir($dir) && !@mkdir($dir, 0700, true) && !is_dir($dir)) return false;
    if (!is_writable($dir)) return false;
    // This data is outside public_html. Defense in depth if relocated later.
    if (!file_exists($dir . '/.htaccess')) @file_put_contents($dir . '/.htaccess', "Require all denied\n");
    return true;
}
function pixora_path(string $file): string { return pixora_storage() . '/' . $file; }
function pixora_e($value): string { return htmlspecialchars((string)$value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'); }
function pixora_read_json(string $file): array {
    $path = pixora_path($file);
    if (!is_file($path)) return [];
    $handle = @fopen($path, 'rb');
    if (!$handle) return [];
    if (!flock($handle, LOCK_SH)) { fclose($handle); return []; }
    $json = stream_get_contents($handle);
    flock($handle, LOCK_UN);
    fclose($handle);
    $decoded = json_decode((string)$json, true);
    return is_array($decoded) ? $decoded : [];
}
function pixora_change_json(string $file, callable $change): bool {
    if (!pixora_init_storage()) return false;
    $fp = @fopen(pixora_path($file), 'c+');
    if (!$fp) return false;
    if (!flock($fp, LOCK_EX)) { fclose($fp); return false; }
    rewind($fp);
    $raw = (string)stream_get_contents($fp);
    $data = $raw === '' ? [] : json_decode($raw, true);
    // Never silently replace damaged JSON with an empty database.
    if (!is_array($data) || ($raw !== '' && json_last_error() !== JSON_ERROR_NONE)) {
        flock($fp, LOCK_UN); fclose($fp); return false;
    }
    $changed = $change($data);
    if (!is_array($changed)) { flock($fp, LOCK_UN); fclose($fp); return false; }
    $contents = json_encode($changed, JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES);
    if ($contents === false) { flock($fp, LOCK_UN); fclose($fp); return false; }
    rewind($fp);
    $success = ftruncate($fp, 0) && pixora_write_all($fp, $contents . "\n") && fflush($fp);
    flock($fp, LOCK_UN);
    fclose($fp);
    return $success;
}
function pixora_write_all($fp, string $text): bool {
    $length = strlen($text);
    $offset = 0;
    while ($offset < $length) {
        $count = fwrite($fp, substr($text, $offset));
        if ($count === false || $count === 0) return false;
        $offset += $count;
    }
    return true;
}
function pixora_clean_header(string $str, int $max): string {
    return substr(str_replace(["\r", "\n", "\t", "\0"], ' ', $str), 0, $max);
}
// Accept Muse-generated opaque IDs as well as dashboard IDs. Never allow path separators,
// whitespace or control characters. Keep the same rule for tracking and dashboard actions.
function pixora_valid_id(string $str): bool {
    return preg_match('/^[A-Za-z0-9][A-Za-z0-9._:@+\-]{0,119}$/D', $str) === 1;
}
function pixora_load_log(): array {
    $path = pixora_path('opens.log');
    if (!is_file($path)) return [];
    $fp = @fopen($path, 'rb');
    if (!$fp) return [];
    if (!flock($fp, LOCK_SH)) { fclose($fp); return []; }
    $lines = [];
    while (($line = fgets($fp)) !== false) $lines[] = rtrim($line, "\r\n");
    flock($fp, LOCK_UN); fclose($fp);
    $result = [];
    foreach ($lines as $i => $line) {
        if ($line === '') continue;
        $p = explode("\t", $line);
        if (count($p) < 4) continue;
        $eventId = (isset($p[4]) && preg_match('/^[a-f0-9]{16,32}$/', $p[4])) ? $p[4] : ('legacy_' . $i . '_' . substr(hash('sha256', $line), 0, 16));
        $result[] = ['time'=>$p[0], 'id'=>$p[1], 'ip'=>$p[2], 'ua'=>$p[3], 'event_id'=>$eventId, 'raw_line'=>$line];
    }
    return $result;
}
function pixora_log_request(string $pixelId): bool {
    if (!pixora_init_storage()) return false;
    $ua = pixora_clean_header((string)($_SERVER['HTTP_USER_AGENT'] ?? ''), 450);
    $ip = pixora_clean_header((string)($_SERVER['REMOTE_ADDR'] ?? ''), 60);
    $nonce = bin2hex(random_bytes(12));
    $line = date('Y-m-d H:i:s') . "\t" . $pixelId . "\t" . $ip . "\t" . $ua . "\t" . $nonce . "\n";
    return @file_put_contents(pixora_path('opens.log'), $line, FILE_APPEND | LOCK_EX) !== false;
}
function pixora_delete_events(string $pixelId, ?string $eventId): array {
    if (!pixora_init_storage()) return [false, 0, 'Private storage unavailable'];
    $path = pixora_path('opens.log');
    if (!is_file($path)) return [true, 0, 'No events to remove'];
    $fp = @fopen($path, 'c+');
    if (!$fp) return [false, 0, 'Cannot open log'];
    if (!flock($fp, LOCK_EX)) { fclose($fp); return [false,0,'Cannot lock log']; }
    rewind($fp);
    $raw = (string)stream_get_contents($fp);
    $lines = preg_split('/(?<=\n)/', $raw, -1, PREG_SPLIT_NO_EMPTY);
    $kept = []; $removed = 0; $n = 0; $removedIDs = [];
    foreach ($lines as $lineWithNewline) {
        $line = rtrim($lineWithNewline, "\r\n");
        if ($line === '') { $kept[] = $lineWithNewline; continue; }
        $parts = explode("\t", $line);
        $rowID = $parts[1] ?? '';
        $uid = (isset($parts[4]) && preg_match('/^[a-f0-9]{16,32}$/', $parts[4])) ? $parts[4] : ('legacy_' . $n . '_' . substr(hash('sha256', $line), 0, 16));
        $n++;
        if ($rowID === $pixelId && ($eventId === null || $uid === $eventId)) {
            $removed++; $removedIDs[] = $uid;
        } else $kept[] = $lineWithNewline;
    }
    if ($removed === 0) { flock($fp, LOCK_UN); fclose($fp); return [true,0,'No matching events']; }
    $backupDir = pixora_path('backups');
    if (!is_dir($backupDir) && !@mkdir($backupDir, 0700, true) && !is_dir($backupDir)) {
        flock($fp, LOCK_UN); fclose($fp); return [false,0,'Cannot create backup directory'];
    }
    $backupFile = $backupDir . '/opens-' . date('Ymd-His') . '-' . bin2hex(random_bytes(4)) . '.log';
    if (@file_put_contents($backupFile, $raw, LOCK_EX) !== strlen($raw)) {
        @unlink($backupFile);
        flock($fp, LOCK_UN); fclose($fp); return [false,0,'Backup failed. Nothing deleted.'];
    }
    @chmod($backupFile, 0600);
    $rewritten = implode('', $kept);
    rewind($fp);
    $ok = ftruncate($fp, 0) && pixora_write_all($fp, $rewritten) && fflush($fp);
    flock($fp, LOCK_UN); fclose($fp);
    if (!$ok) return [false,0,'Log update failed; restore from backup ' . basename($backupFile)];
    // Discard exclusions for removed stable IDs. Old legacy IDs may shift after deletions.
    pixora_change_json('exclusions.json', function(array $ex) use ($removedIDs): array {
        foreach ($removedIDs as $id) unset($ex[$id]);
        return $ex;
    });
    return [true,$removed,'Deleted ' . $removed . ' event(s); private backup saved'];
}
// Retired pixel IDs must not be automatically re-registered by image requests
// or by a later Gmail Sent scan. This file is stored in private storage.
function pixora_pixel_retired(string $pixelId): bool {
    $retired = pixora_read_json('deleted_pixels.json');
    return isset($retired[$pixelId]);
}

// Permanently remove one tracked email, its event history, and its metadata.
// Retire its ID first so repeated Gmail image requests cannot revive it.
// Existing individual-event and all-opens delete operations remain separate.
function pixora_delete_pixel(string $pixelId): array {
    if (!pixora_valid_id($pixelId)) return [false, 'Invalid pixel ID.'];
    if (!pixora_init_storage()) return [false, 'Private storage is unavailable.'];
    $pixels = pixora_read_json('pixels.json');
    if (!isset($pixels[$pixelId])) return [false, 'Tracked email no longer exists.'];
    $backupDir = pixora_path('backups');
    if (!is_dir($backupDir) && !@mkdir($backupDir, 0700, true) && !is_dir($backupDir)) {
        return [false, 'Cannot create private backup directory.'];
    }
    $backup = $backupDir . '/pixel-' . date('Ymd-His') . '-' . bin2hex(random_bytes(5)) . '.json';
    $content = json_encode(['pixel_id'=>$pixelId, 'metadata'=>$pixels[$pixelId]], JSON_PRETTY_PRINT|JSON_UNESCAPED_SLASHES);
    if ($content === false || @file_put_contents($backup, $content, LOCK_EX) !== strlen($content)) {
        @unlink($backup);
        return [false, 'Pixel backup failed; no changes made.'];
    }
    @chmod($backup, 0600);
    $retired = pixora_change_json('deleted_pixels.json', static function(array $items) use ($pixelId): array {
        $items[$pixelId] = ['retired_at'=>date('Y-m-d H:i:s')];
        return $items;
    });
    if (!$retired) return [false, 'Could not retire pixel ID; nothing deleted.'];
    [$ok, $removed, $message] = pixora_delete_events($pixelId, null);
    if (!$ok) {
        // Restore registration behavior because history was not deleted.
        pixora_change_json('deleted_pixels.json', static function(array $items) use ($pixelId): array {
            unset($items[$pixelId]); return $items;
        });
        return [false, 'Could not delete pixel requests: ' . $message];
    }
    $ok = pixora_change_json('pixels.json', static function(array $items) use ($pixelId): array {
        unset($items[$pixelId]); return $items;
    });
    if (!$ok) return [false, 'Raw requests removed, but pixel metadata could not be deleted. Try again.'];
    return [true, 'Tracked email deleted (' . $removed . ' requests removed). The pixel ID is retired and cannot reappear.'];
}

function pixora_local_datetime(string $value): ?string {
    if (preg_match('/^\d{4}-\d{2}-\d{2}T\d{2}:\d{2}$/D', $value) !== 1) return null;
    $date = DateTimeImmutable::createFromFormat('!Y-m-d\\TH:i', $value, new DateTimeZone('Asia/Karachi'));
    if (!$date || $date->format('Y-m-d\\TH:i') !== $value) return null;
    return $date->format('Y-m-d H:i:s');
}
function pixora_classify(array $r, array $pixels, array $ex): string {
    // Security-first interpretation: never equate a pixel request with a human open.
    if (isset($ex[$r['event_id']])) return 'self';
    $pixel = $pixels[$r['id']] ?? null;
    if (!is_array($pixel)) return 'unconfirmed';
    // Only Gmail Sent matches count as verified send times. Manually typed times
    // stay visible for recovery but cannot make a draft image request eligible.
    if (($pixel['status'] ?? '') !== 'sent' || empty($pixel['sent_at'])
        || ($pixel['send_source'] ?? '') !== 'gmail_api'
        || empty($pixel['gmail_message_id'])) return 'unconfirmed';
    $sent = strtotime((string)$pixel['sent_at']);
    $hit = strtotime((string)$r['time']);
    if ($sent === false || $hit === false) return 'unconfirmed';
    // An exact same-second request is conservatively considered pre-send.
    // Later activity still cannot identify which human/device caused a load.
    return $hit <= $sent ? 'presend' : 'possible';
}
function pixora_proxy_label(string $ua): string {
    $u = strtolower($ua);
    if (strpos($u, 'googleimageproxy') !== false) return 'Google image proxy';
    if (strpos($u, 'bot') !== false || strpos($u, 'crawler') !== false) return 'Crawler / automated';
    if (strpos($u, 'iphone') !== false) return 'iPhone / UA';
    if (strpos($u, 'android') !== false) return 'Android / UA';
    if (strpos($u, 'windows') !== false) return 'Windows / UA';
    if (strpos($u, 'macintosh') !== false) return 'Mac / UA';
    return 'Unknown client';
}
