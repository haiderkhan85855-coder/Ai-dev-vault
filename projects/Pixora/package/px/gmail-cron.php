<?php
// Existing Hostinger cron (every five minutes). Keep PHP CLI only.
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Forbidden'); }
require __DIR__ . '/gmail-alert-lib.php';
try {
    $result = pixora_gmail_sync();
    echo date('c') . ' Gmail sent sync: ' . json_encode($result) . PHP_EOL;
    $health = pixora_alert_check();
    echo date('c') . ' Gmail sync health: ' . json_encode($health) . PHP_EOL;
} catch (Throwable $e) {
    // pixora_gmail_sync records its failure in private gmail_sync.json.
    // This alert uses hosting mail(), independent of Gmail's API authorization.
    try { $health = pixora_alert_check(); }
    catch (Throwable $unused) { $health = ['status'=>'error']; }
    // Avoid printing OAuth access tokens, refresh tokens, or credentials.
    file_put_contents('php://stderr', date('c') . ' Gmail sync failed. Monitor: ' . json_encode($health) . PHP_EOL);
    exit(1);
}
