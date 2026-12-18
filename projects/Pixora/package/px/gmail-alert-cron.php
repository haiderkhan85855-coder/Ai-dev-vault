<?php
// Independent Hostinger PHP cron every 10 minutes.
// Detects a stopped Gmail cron: impossible to detect a missing run from inside that run.
declare(strict_types=1);
if (PHP_SAPI !== 'cli') { http_response_code(403); exit('Forbidden'); }
require __DIR__ . '/gmail-alert-lib.php';
try {
    $result = pixora_alert_check();
    echo date('c') . ' Gmail health watch: ' . json_encode($result) . PHP_EOL;
    if (($result['status'] ?? '') === 'error') exit(1);
} catch (Throwable $e) {
    file_put_contents('php://stderr', date('c') . ' Gmail health watch error (check PHP/storage).' . PHP_EOL);
    exit(1);
}
