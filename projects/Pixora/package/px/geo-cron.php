<?php
// Optional background enrichment job; 5-minute cron. NEVER exposed through HTTP.
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Forbidden'); }
require __DIR__ . '/lib.php';
require __DIR__ . '/geo-lib.php';
// Requires consent/privacy review before enabling this scheduled job.
const PIXORA_GEO_MAX_PER_RUN = 8;
const PIXORA_GEO_DAILY_CAP = 200; // Well below free API's published 1000/day maximum.
if (!pixora_init_storage()) { fwrite(STDERR, "Private data storage unavailable\n"); exit(1); }
$events = pixora_load_log();
$ips = [];
foreach ($events as $event) {
    // Geolocation is informational and independent of email send status.
    // Only public IPs with unidentified user agents are sent to the provider.
    // Excludes recognized Gmail proxies and automated scanners. Requires
    // a privacy review before enabling this optional cron job.
    if (pixora_geo_is_lookup_candidate($event)) $ips[(string)$event['ip']] = true;
}
$cache = pixora_geo_cache();
// Remove lookups whose IPs no longer occur in retained non-proxy requests.
// This follows individual event deletions without changing the original tracking log.
$stale = array_diff(array_keys($cache), array_keys($ips));
if ($stale) {
    $pruned = pixora_change_json('geo_cache.json', static function(array $rows) use ($stale): array {
        foreach ($stale as $ip) unset($rows[$ip]);
        return $rows;
    });
    if (!$pruned) { fwrite(STDERR, "Geo cache pruning failed; stopping\n"); exit(1); }
    foreach ($stale as $ip) unset($cache[$ip]);
}
$day = date('Y-m-d');
$usage = pixora_read_json('geo_usage.json');
$used = (int)($usage[$day] ?? 0);
$done = 0;
foreach (array_keys($ips) as $ip) {
    if ($done >= PIXORA_GEO_MAX_PER_RUN || $used >= PIXORA_GEO_DAILY_CAP) break;
    $record = $cache[$ip] ?? null;
    if (is_array($record)) {
        if (($record['status'] ?? '') === 'ok') continue;
        if (($record['status'] ?? '') === 'error' && strtotime((string)($record['retry_after'] ?? '')) > time()) continue;
    }
    // Count attempts *before* requests to prevent accidental quota overruns on restarts.
    $counted = pixora_change_json('geo_usage.json', static function(array $data) use ($day): array {
        $data[$day] = (int)($data[$day] ?? 0) + 1;
        foreach (array_keys($data) as $k) if ($k < date('Y-m-d',strtotime('-7 days'))) unset($data[$k]);
        return $data;
    });
    if (!$counted) { fwrite(STDERR, "Geo usage record could not be saved; stopping\n"); exit(1); }
    $used++;
    $newRecord = pixora_geo_location_lookup($ip);
    $saved = pixora_change_json('geo_cache.json', static function(array $data) use ($ip, $newRecord): array {
        $data[$ip] = $newRecord;
        return $data;
    });
    if (!$saved) { fwrite(STDERR, "Geo cache could not be saved; stopping\n"); exit(1); }
    $cache[$ip] = $newRecord;
    @chmod(pixora_path('geo_cache.json'), 0600);
    @chmod(pixora_path('geo_usage.json'), 0600);
    $done++;
}
echo date('c') . " Approximate IP network lookup: {$done} new attempts, " . count($ips) . " candidate unique IPs, {$used} API attempts today. Proxy traffic skipped.\n";
