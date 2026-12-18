<?php
// Pixora email tracking pixel. Returns a 1x1 GIF even on invalid requests.
declare(strict_types=1);
@ini_set('display_errors', '0');
require __DIR__ . '/lib.php';
header('Content-Type: image/gif');
header('Cache-Control: private, no-store, no-cache, must-revalidate, max-age=0');
header('Pragma: no-cache');
header('Expires: 0');
header('X-Content-Type-Options: nosniff');
$pixelId = (string)($_GET['id'] ?? '');
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && pixora_valid_id($pixelId) && !pixora_pixel_retired($pixelId)) {
    try {
        // Unknown ids are logged but never added to pixels.json: registration
        // happens only in the dashboard and the Gmail sync. (The 50,000-entry
        // cap that guarded the old auto-registration is no longer needed here,
        // because t.php no longer writes to pixels.json at all.)
        pixora_log_request($pixelId);
    } catch (Throwable $ignored) { /* always return a valid image */ }
}
// 1x1 transparent GIF, pixel bytes are not fetched from an external host.
echo base64_decode('R0lGODlhAQABAIEAAAAAAAAAAAAAAAAAACH5BAEAAAAALAAAAAABAAEAAAgEAAEEBAA7');
