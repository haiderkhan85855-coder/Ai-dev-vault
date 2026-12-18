<?php
// Pixora PRIVATE dashboard location intelligence, PHP 8.0+.
// Must be loaded after lib.php. No network traffic occurs in dashboard requests.
declare(strict_types=1);
if (realpath((string)($_SERVER['SCRIPT_FILENAME'] ?? '')) === __FILE__) {
    http_response_code(403); exit('Forbidden');
}

function pixora_geo_kind(string $ua): string {
    $s = strtolower($ua);
    if (str_contains($s, 'gmail-content-sampling')) return 'google_scan';
    if (str_contains($s, 'googleimageproxy')) return 'gmail_proxy';
    if (preg_match('/(?:^|[\s\/+\-])(bot|crawler|spider|preview|scanner)(?:[\s\/+\-;]|$)/i', $ua)) return 'automated';
    return 'unknown';
}
function pixora_geo_source(array $event): array {
    $kind = pixora_geo_kind((string)($event['ua'] ?? ''));
    if ($kind === 'google_scan') return ['kind'=>$kind,'heading'=>'Google automated scan','note'=>'Automated sampling. Not evidence a person opened this email.','location'=>'Location hidden by Google','trust'=>'automated'];
    if ($kind === 'gmail_proxy') return ['kind'=>$kind,'heading'=>'Gmail image proxy','note'=>'Google fetched the image. The recipient’s device and location are masked; this could be a view or a proxy fetch.','location'=>'Location hidden by Google','trust'=>'masked'];
    if ($kind === 'automated') return ['kind'=>$kind,'heading'=>'Automated image request','note'=>'Crawler/scanner-like user agent. Not reliable evidence of a reader.','location'=>'Location not reliable (automated fetch)','trust'=>'automated'];
    return ['kind'=>$kind,'heading'=>'Other image request','note'=>'Origin is not verified. A proxy, VPN, scanner, or email app may be involved.','location'=>'IP location pending','trust'=>'unknown'];
}
function pixora_geo_is_lookup_candidate(array $event): bool {
    if (pixora_geo_kind((string)($event['ua'] ?? '')) !== 'unknown') return false;
    $ip = (string)($event['ip'] ?? '');
    return filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) !== false;
}
function pixora_geo_ua_hint(string $ua): string {
    // User-Agent is self-declared and may be spoofed. Never report it for Gmail proxies.
    $u = strtolower($ua);
    $os = 'Unknown OS';
    if (str_contains($u, 'windows')) $os = 'Windows';
    elseif (str_contains($u, 'iphone')) $os = 'iPhone';
    elseif (str_contains($u, 'ipad')) $os = 'iPad';
    elseif (str_contains($u, 'android')) $os = 'Android';
    elseif (str_contains($u, 'macintosh')) $os = 'Mac';
    elseif (str_contains($u, 'linux')) $os = 'Linux';
    $browser = 'Unknown browser';
    if (str_contains($u, 'edg/') || str_contains($u, 'edge/')) $browser = 'Edge';
    elseif (str_contains($u, 'firefox/')) $browser = 'Firefox';
    elseif (str_contains($u, 'chrome/')) $browser = 'Chrome';
    elseif (str_contains($u, 'safari/')) $browser = 'Safari';
    return $browser . ' · ' . $os . ' (unverified)';
}
function pixora_geo_view(array $event, array $cache): array {
    $source = pixora_geo_source($event);
    if ($source['kind'] !== 'unknown') return $source;
    $source['device_hint'] = pixora_geo_ua_hint((string)($event['ua'] ?? ''));
    $ip = (string)($event['ip'] ?? '');
    if (!pixora_geo_is_lookup_candidate($event)) {
        $source['location'] = 'Location unavailable';
        return $source;
    }
    // The IP lookup is independent of send/open classification: an IP's
    // country can be shown for a draft preview, a marked self-view, or an
    // after-send load. None of those labels identifies who made the request.
    $rec = $cache[$ip] ?? null;
    if (!is_array($rec) || ($rec['status'] ?? '') !== 'ok') {
        $source['location'] = 'IP location pending';
        return $source;
    }
    $org = strtolower((string)($rec['network'] ?? ''));
    if (preg_match('/google|amazon|aws|microsoft|azure|cloudflare|apple|proofpoint|mimecast|barracuda/', $org)) {
        $source['heading'] = 'Provider / hosted network';
        $source['note'] = 'The IP belongs to a technology provider. Its mapped location is not the reader’s location.';
        $source['trust'] = 'provider';
    }
    // Be explicit and neutral: city + country when available, otherwise country.
    // This is an approximate location of the requesting IP, NOT a person's location.
    $city = trim((string)($rec['city'] ?? ''));
    $country = trim((string)($rec['country'] ?? ''));
    $region = trim((string)($rec['region'] ?? ''));
    $places = array_values(array_filter([$city, $country], static fn($v): bool => $v !== ''));
    $source['location'] = $places ? implode(', ', $places) : 'Location unavailable';
    $source['geo_label'] = 'Approximate IP network location';
    $source['region'] = $region;
    $source['country_code'] = (string)($rec['country_code'] ?? '');
    $source['network'] = (string)($rec['network'] ?? '');
    $source['checked_at'] = (string)($rec['checked_at'] ?? '');
    return $source;
}
function pixora_geo_cache(): array {
    return pixora_read_json('geo_cache.json');
}
function pixora_geo_location_lookup(string $ip): array {
    if (filter_var($ip, FILTER_VALIDATE_IP, FILTER_FLAG_NO_PRIV_RANGE | FILTER_FLAG_NO_RES_RANGE) === false) return ['status'=>'skipped'];
    // Only this fixed HTTPS geolocation endpoint is called. No user-supplied hosts/redirects.
    $url = 'https://ipwho.is/' . rawurlencode($ip);
    $body = false;
    $statusCode = 0;
    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        if ($ch !== false) {
            curl_setopt_array($ch, [CURLOPT_RETURNTRANSFER=>true, CURLOPT_FOLLOWLOCATION=>false,
                CURLOPT_CONNECTTIMEOUT=>3, CURLOPT_TIMEOUT=>6, CURLOPT_SSL_VERIFYPEER=>true,
                CURLOPT_SSL_VERIFYHOST=>2, CURLOPT_USERAGENT=>'Pixora-GeoCache/1.0 (private-dashboard)',
                CURLOPT_MAXREDIRS=>0]);
            $body = curl_exec($ch);
            $statusCode = (int)curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
        }
    } elseif (ini_get('allow_url_fopen')) {
        $ctx = stream_context_create(['http'=>['method'=>'GET', 'timeout'=>6, 'follow_location'=>0, 'header'=>"User-Agent: Pixora-GeoCache/1.0\r\n"],
            'ssl'=>['verify_peer'=>true, 'verify_peer_name'=>true]]);
        $body = @file_get_contents($url, false, $ctx);
        if ($body !== false) $statusCode = 200;
    }
    $now = date('Y-m-d H:i:s');
    $result = ['status'=>'error', 'checked_at'=>$now];
    if (!is_string($body) || $statusCode !== 200 || strlen($body) > 50000) {
        $result['retry_after'] = date('Y-m-d H:i:s', time() + ($statusCode === 429 ? 86400 : 21600));
        return $result;
    }
    $json = json_decode($body, true);
    if (!is_array($json) || ($json['success'] ?? false) !== true || ($json['ip'] ?? null) !== $ip) {
        $result['retry_after'] = date('Y-m-d H:i:s', time() + 86400);
        return $result;
    }
    $safeText = static function($v, int $limit=100): string { return is_string($v) ? substr(preg_replace('/[\x00-\x1F\x7F]/', '', $v), 0, $limit) : ''; };
    $conn = is_array($json['connection'] ?? null) ? $json['connection'] : [];
    $countryCode = $safeText($json['country_code'] ?? '', 2);
    if (!preg_match('/^[A-Z]{2}$/', $countryCode)) $countryCode = '';
    return [
        'status'=>'ok','checked_at'=>$now,
        'country'=>$safeText($json['country'] ?? ''), 'country_code'=>$countryCode,
        'region'=>$safeText($json['region'] ?? ''), 'city'=>$safeText($json['city'] ?? ''),
        'network'=>$safeText($conn['org'] ?? $conn['isp'] ?? ''),
        'asn'=>isset($conn['asn']) && is_numeric($conn['asn']) ? (int)$conn['asn'] : null,
    ];
}
