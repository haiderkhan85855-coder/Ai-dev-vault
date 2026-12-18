<?php
// Pixora private dashboard. PHP 8.0+; Gmail Sent sync is automatic once connected and cron configured.
declare(strict_types=1);
require __DIR__ . '/lib.php';
require __DIR__ . '/geo-lib.php';
require __DIR__ . '/login-guard.php';
require __DIR__ . '/secret-lib.php';
@ini_set('display_errors', '0');
header('Cache-Control: private, no-store, max-age=0');
header('Referrer-Policy: no-referrer');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header("Content-Security-Policy: default-src 'none'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'; style-src 'self' 'unsafe-inline'; script-src 'unsafe-inline'; img-src 'self' data:");
$secureCookie = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO'] ?? '') === 'https');
ini_set('session.use_strict_mode', '1');
session_name('PIXORA_ADMIN');
session_set_cookie_params(['lifetime'=>0, 'path'=>'/px/', 'secure'=>$secureCookie, 'httponly'=>true, 'samesite'=>'Strict']);
session_start();
if (empty($_SESSION['csrf'])) $_SESSION['csrf'] = bin2hex(random_bytes(20));
$csrf = $_SESSION['csrf'];
$cfg = pixora_cfg();
$logged = !empty($_SESSION['authenticated']);
$error = '';
$flash = (string)($_SESSION['flash'] ?? '');
unset($_SESSION['flash']);

function pixora_redirect(string $message): void {
    $_SESSION['flash'] = $message;
    $params = [];
    foreach (['from','to','q','tab','state','pixel','kind','country','area'] as $k) {
        $v = trim((string)($_POST[$k] ?? ''));
        if ($v !== '') $params[$k] = $v;
    }
    header('Location: stats.php' . ($params ? '?' . http_build_query($params) : ''), true, 303);
    exit;
}
function pixora_form_datetime(string $time): string {
    $ts = strtotime($time);
    return $ts ? date('Y-m-d\\TH:i', $ts) : '';
}
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $tokenValid = hash_equals((string)($_SESSION['csrf'] ?? ''), (string)($_POST['csrf'] ?? ''));
    if (!$tokenValid) { http_response_code(403); $error = 'Security token expired. Refresh and try again.'; }
    else {
        $action = (string)($_POST['action'] ?? '');
        if (!$logged && $action === 'login') {
            $blocked = (int)($_SESSION['blocked_until'] ?? 0) > time() || pixora_login_guard_blocked();
            $candidate = (string)($_POST['login_key'] ?? '');
            if (!$blocked && password_verify($candidate, (string)$cfg['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['authenticated'] = true;
                $_SESSION['csrf'] = bin2hex(random_bytes(20));
                $_SESSION['failures'] = 0;
                    pixora_login_guard_record_success();
                header('Location: stats.php', true, 303); exit;
            }
            $_SESSION['failures'] = (int)($_SESSION['failures'] ?? 0) + 1;
                    pixora_login_guard_record_failure();
            if ($_SESSION['failures'] >= 5) { $_SESSION['blocked_until'] = time() + 600; $_SESSION['failures'] = 0; }
            $error = $blocked ? 'Too many attempts. Please try again later.' : 'Incorrect login key.';
        } elseif ($logged && $action === 'logout') {
            $_SESSION = [];
            if (ini_get('session.use_cookies')) {
                $par = session_get_cookie_params();
                setcookie(session_name(), '', time()-42000, $par['path'], $par['domain'], $par['secure'], $par['httponly']);
            }
            session_destroy(); header('Location: stats.php', true, 303); exit;
        } elseif (!$logged) { http_response_code(403); $error = 'Please log in first.'; }
        else {
            $id = trim((string)($_POST['pixel_id'] ?? ''));
            if ($action === 'create') {
                $label = trim((string)($_POST['label'] ?? ''));
                $label = substr($label, 0, 90);
                if ($label === '') pixora_redirect('Please enter a label such as "QuickFix - first email".');
                $newID = 'pixora_' . bin2hex(random_bytes(12));
                $ok = pixora_change_json('pixels.json', function(array $pixels) use ($label, $newID): array {
                    $pixels[$newID] = ['label'=>$label, 'status'=>'draft', 'scheduled_at'=>null, 'sent_at'=>null, 'created_at'=>date('Y-m-d H:i:s')];
                    return $pixels;
                });
                pixora_redirect($ok ? ('Created pixel ' . $newID . '. Copy its tracking URL or HTML snippet below.') : 'ERROR: Could not write private storage. Check hosting permissions.');
            } elseif (!pixora_valid_id($id)) {
                pixora_redirect('Invalid pixel ID.');
            } elseif (in_array($action, ['schedule','confirm_sent','reset_draft','exclude','unexclude','delete_one','delete_all','delete_pixel'], true)) {
                // Require registered ID for all pixel actions.
                $known = pixora_read_json('pixels.json');
                if (!isset($known[$id])) pixora_redirect('Unknown pixel ID.');
                if (in_array($action, ['schedule','confirm_sent','reset_draft'], true)
                    && (($known[$id]['send_source'] ?? '') === 'gmail_api')
                    && (($known[$id]['status'] ?? '') === 'sent')) {
                    pixora_redirect('Gmail already verified this send time. Its status is locked to protect tracking accuracy.');
                }
                if ($action === 'schedule') {
                    $date = pixora_local_datetime((string)($_POST['schedule_at'] ?? ''));
                    if ($date === null) pixora_redirect('Enter a valid scheduled date and time (PKT).');
                    $ok = pixora_change_json('pixels.json', function(array $pixels) use ($id, $date): array {
                        if (!isset($pixels[$id])) return $pixels;
                        $pixels[$id]['status'] = 'scheduled';
                        $pixels[$id]['scheduled_at'] = $date;
                        $pixels[$id]['sent_at'] = null;
                        $pixels[$id]['send_source'] = 'scheduled_reference';
                        unset($pixels[$id]['gmail_message_id']);
                        return $pixels;
                    });
                    pixora_redirect($ok ? 'Scheduled time saved for reference. Gmail read-only sync confirms the actual Sent timestamp automatically (if connected).' : 'Failed to save scheduled time.');
                }
                if ($action === 'confirm_sent') {
                    $value = (string)($_POST['sent_at'] ?? '');
                    $date = $value === 'NOW' ? date('Y-m-d H:i:s') : pixora_local_datetime($value);
                    if (!$date || strtotime($date) > time() + 60) pixora_redirect('Enter the actual send time in PKT (not a future time).');
                    $ok = pixora_change_json('pixels.json', function(array $pixels) use ($id, $date): array {
                        if (!isset($pixels[$id])) return $pixels;
                        $pixels[$id]['status'] = 'sent';
                        $pixels[$id]['sent_at'] = $date;
                        $pixels[$id]['send_source'] = 'manual_reference';
                        unset($pixels[$id]['gmail_message_id']);
                        return $pixels;
                    });
                    pixora_redirect($ok ? 'Manual send time saved for reference. Only a Gmail Sent match can enable after-send counts.' : 'Failed to confirm send time.');
                }
                if ($action === 'reset_draft') {
                    $ok = pixora_change_json('pixels.json', function(array $pixels) use ($id): array {
                        if (isset($pixels[$id])) { $pixels[$id]['status'] = 'draft'; $pixels[$id]['sent_at'] = null; $pixels[$id]['scheduled_at'] = null; $pixels[$id]['send_source'] = 'manual_reference'; unset($pixels[$id]['gmail_message_id']); }
                        return $pixels;
                    });
                    pixora_redirect($ok ? 'Returned to Draft. All requests now unconfirmed.' : 'Could not update pixel.');
                }
                if ($action === 'exclude' || $action === 'unexclude') {
                    $event = (string)($_POST['event_id'] ?? '');
                    if (!preg_match('/^(?:[a-f0-9]{16,32}|legacy_[0-9]+_[a-f0-9]{16})$/D', $event)) pixora_redirect('Invalid event ID.');
                    $found = false;
                    foreach (pixora_load_log() as $row) {
                        if ($row['id'] === $id && $row['event_id'] === $event) { $found = true; break; }
                    }
                    if (!$found) pixora_redirect('Event not found (it may already have been deleted).');
                    $ok = pixora_change_json('exclusions.json', function(array $excluded) use ($action, $event): array {
                        if ($action === 'exclude') $excluded[$event] = ['reason'=>'sender-self-open','at'=>date('Y-m-d H:i:s')];
                        else unset($excluded[$event]);
                        return $excluded;
                    });
                    pixora_redirect($ok ? ($action === 'exclude' ? 'Marked as your open.' : 'Manual exclusion removed.') : 'Unable to save exclusion.');
                }
                if ($action === 'delete_one' || $action === 'delete_all') {
                    $event = $action === 'delete_one' ? (string)($_POST['event_id'] ?? '') : null;
                    if ($event !== null && !preg_match('/^(?:[a-f0-9]{16,32}|legacy_[0-9]+_[a-f0-9]{16})$/D', $event)) pixora_redirect('Invalid event ID.');
                    [$ok, $count, $message] = pixora_delete_events($id, $event);
                    pixora_redirect(($ok ? '' : 'ERROR: ') . $message . ' The tracked email remains listed.');
                }
                if ($action === 'delete_pixel') {
                    [$ok, $message] = pixora_delete_pixel($id);
                    pixora_redirect(($ok ? '' : 'ERROR: ') . $message);
                }
            } else { http_response_code(400); $error = 'Unknown action.'; }
        }
    }
}
if (!$logged) {
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pixora · Private Tracker Login</title><style>
*{box-sizing:border-box}body{margin:0;background:#071326;color:#e9f2ff;font:15px system-ui,-apple-system,Segoe UI,sans-serif;min-height:100vh;display:grid;place-items:center;padding:24px}main{width:min(410px,100%);background:#101d32;border:1px solid #233653;border-radius:18px;padding:32px;box-shadow:0 25px 80px #020b1f88}h1{font-size:24px;margin:12px 0 8px}p{color:#91a4c0;line-height:1.6}label{display:block;font-size:13px;margin:20px 0 9px}input{width:100%;background:#071326;color:#fff;border:1px solid #3a4b67;padding:13px 12px;border-radius:10px;font:inherit}button{width:100%;border:0;border-radius:10px;padding:13px;background:#24baff;color:#00132d;font-weight:750;margin-top:16px;cursor:pointer}.error{background:#47202b;color:#ffc7cf;padding:12px;border-radius:9px}.brand{font-weight:800;letter-spacing:.07em;color:#53d7ff;font-size:13px}
</style><link rel="stylesheet" href="dashboard.css?v=2"></head><body><main><div class="brand">PIXORA · PRIVATE</div><h1>Pixora</h1><p>Enter the login key from <strong>LOGIN-KEY-KEEP-PRIVATE.txt</strong> in your setup package.</p><?php if ($error): ?><p class="error"><?=pixora_e($error)?></p><?php endif; ?><form method="post" action="stats.php"><input type="hidden" name="csrf" value="<?=pixora_e($csrf)?>"><input type="hidden" name="action" value="login"><label for="login">Private login key</label><input id="login" type="password" name="login_key" autocomplete="current-password" required autofocus><button type="submit">Unlock dashboard</button></form></main></body></html><?php exit;
}
$storageOK = pixora_init_storage();
$gmailAuth = $storageOK ? pixora_secret_read('gmail_auth.json') : [];
$gmailClient = $storageOK ? pixora_secret_read('gmail_client.json') : [];
$gmailSync = $storageOK ? pixora_read_json('gmail_sync.json') : [];
$gmailConnected = !empty($gmailAuth['refresh_token']) && !empty($gmailClient['client_id']) && !empty($gmailClient['client_secret']);
$gmailSyncStamp = (string)($gmailSync['last_success'] ?? '');
$gmailHealthy = $gmailConnected && $gmailSyncStamp !== '' && (time() - (strtotime($gmailSyncStamp) ?: 0)) < 1200 && (($gmailSync['status'] ?? '') === 'ok');
$pixels = $storageOK ? pixora_read_json('pixels.json') : [];
$exclusions = $storageOK ? pixora_read_json('exclusions.json') : [];
$events = $storageOK ? pixora_load_log() : [];
$geoCache = $storageOK ? pixora_geo_cache() : [];
$from = preg_match('/^\d{4}-\d{2}-\d{2}$/D', (string)($_GET['from'] ?? '')) ? (string)$_GET['from'] : '';
$to = preg_match('/^\d{4}-\d{2}-\d{2}$/D', (string)($_GET['to'] ?? '')) ? (string)$_GET['to'] : '';
$q = substr(trim((string)($_GET['q'] ?? '')),0,90);
$activeTab = in_array((string)($_GET['tab'] ?? ''), ['emails','activity','locations'], true) ? (string)$_GET['tab'] : 'emails';
$activityStates = ['possible'=>'After send','scan'=>'Automated scans','presend'=>'Before send','unconfirmed'=>'Not verified','self'=>'Marked mine','all'=>'All requests'];
$geoTypes = ['all'=>'All networks','gmail_proxy'=>'Gmail proxy','google_scan'=>'Google sampling','automated'=>'Other automation','unknown'=>'Other / unidentified'];
$geoType = (string)($_GET['kind'] ?? 'all');
if (!isset($geoTypes[$geoType])) $geoType = 'all';
$geoCountry = strtoupper(trim((string)($_GET['country'] ?? '')));
if (!preg_match('/^[A-Z]{2}$/D', $geoCountry)) $geoCountry = '';
$geoCountries = [];
foreach ($geoCache as $locationRow) {
    if (is_array($locationRow) && ($locationRow['status'] ?? '') === 'ok' && preg_match('/^[A-Z]{2}$/D', (string)($locationRow['country_code'] ?? ''))) {
        $geoCountries[$locationRow['country_code']] = (string)($locationRow['country'] ?? $locationRow['country_code']);
    }
}
asort($geoCountries);
// Select city/region from *known* cached locations; use a stable hash ID in the URL.
// Neither a city nor a country identifies a person who viewed the message.
$geoAreas = [];
foreach ($geoCache as $loc) {
    if (!is_array($loc) || ($loc['status'] ?? '') !== 'ok') continue;
    $city = trim((string)($loc['city'] ?? ''));
    $code = strtoupper(trim((string)($loc['country_code'] ?? '')));
    if ($city === '' || !preg_match('/^[A-Z]{2}$/D', $code)) continue;
    $key = substr(hash('sha256', $code . '|' . strtolower($city)), 0, 18);
    $geoAreas[$key] = ['city'=>$city,'country_code'=>$code,'label'=>$city . ', ' . (string)($loc['country'] ?? $code)];
}
uasort($geoAreas, static fn($a,$b): int => strcmp($a['label'],$b['label']));
$geoArea = (string)($_GET['area'] ?? '');
if (!isset($geoAreas[$geoArea])) $geoArea = '';
$activityState = (string)($_GET['state'] ?? 'possible');
if (!isset($activityStates[$activityState])) $activityState = 'possible';
$activityPixel = trim((string)($_GET['pixel'] ?? ''));
if ($activityPixel !== '' && !pixora_valid_id($activityPixel)) $activityPixel = '';
$activityPage = max(1, min(100000, (int)($_GET['page'] ?? 1)));
$shown = [];
$stats = ['raw'=>0, 'possible'=>0, 'scan'=>0, 'presend'=>0, 'self'=>0, 'unconfirmed'=>0];
$groups = [];
foreach ($events as $event) {
    $day = substr($event['time'],0,10);
    if ($from !== '' && $day < $from) continue;
    if ($to !== '' && $day > $to) continue;
    $label = (string)($pixels[$event['id']]['label'] ?? '');
    if ($q !== '' && stripos($event['id'] . ' ' . $label, $q) === false) continue;
    $event['class'] = pixora_classify($event, $pixels, $exclusions);
    // Gmail's content-sampling and identifiable crawlers are automated, not reader engagement.
    if ($event['class'] === 'possible' && in_array(pixora_geo_kind((string)$event['ua']), ['google_scan','automated'], true)) $event['class'] = 'scan';
    $shown[] = $event;
    $stats['raw']++;
    $stats[$event['class']]++;
    if (!isset($groups[$event['id']])) $groups[$event['id']] = [];
    $groups[$event['id']][] = $event;
}
foreach ($groups as &$group) usort($group, function($a,$b) { return strcmp($b['time'], $a['time']); });
unset($group);
uasort($groups, function($a,$b) { return strcmp($b[0]['time'], $a[0]['time']); });
$possibleIds = 0;
foreach ($groups as $group) { foreach ($group as $event) { if ($event['class'] === 'possible') { $possibleIds++; break; } } }
// Network/IP geography insight: after-send requests only; no recipient or human-attribution claims.
$geoSummary = ['after_send'=>$stats['possible'], 'known'=>0, 'masked'=>0, 'pending'=>0, 'other_auto'=>$stats['scan'], 'unique_ips'=>[], 'countries'=>[], 'cities'=>[]];
$geoSeenLatest = '';
foreach ($geoCache as $rec) {
    if (!is_array($rec) || ($rec['status'] ?? '') !== 'ok') continue;
    $stamp = (string)($rec['checked_at'] ?? '');
    if ($stamp > $geoSeenLatest) $geoSeenLatest = $stamp;
}
foreach ($shown as $event) {
    if ($event['class'] !== 'possible') continue;
    $kind = pixora_geo_kind((string)$event['ua']);
    if ($kind === 'gmail_proxy') { $geoSummary['masked']++; continue; }
    if ($kind !== 'unknown') { $geoSummary['pending']++; continue; }
    $ip = (string)$event['ip'];
    $rec = $geoCache[$ip] ?? [];
    if (!is_array($rec) || ($rec['status'] ?? '') !== 'ok' || empty($rec['country'])) { $geoSummary['pending']++; continue; }
    $code = strtoupper((string)($rec['country_code'] ?? ''));
    $country = (string)$rec['country'];
    if (!preg_match('/^[A-Z]{2}$/D', $code)) { $geoSummary['pending']++; continue; }
    $geoSummary['known']++;
    $geoSummary['unique_ips'][$ip] = true;
    if (!isset($geoSummary['countries'][$code])) $geoSummary['countries'][$code] = ['country'=>$country,'code'=>$code,'requests'=>0,'ips'=>[]];
    $geoSummary['countries'][$code]['requests']++;
    $geoSummary['countries'][$code]['ips'][$ip] = true;
    $city = trim((string)($rec['city'] ?? ''));
    if ($city !== '') {
        $key = substr(hash('sha256', $code . '|' . strtolower($city)), 0, 18);
        if (!isset($geoSummary['cities'][$key])) $geoSummary['cities'][$key] = ['city'=>$city,'country'=>$country,'code'=>$code,'requests'=>0,'ips'=>[]];
        $geoSummary['cities'][$key]['requests']++;
        $geoSummary['cities'][$key]['ips'][$ip] = true;
    }
}
uasort($geoSummary['countries'], static fn($a,$b): int => ($b['requests'] <=> $a['requests']) ?: strcmp($a['country'],$b['country']));
uasort($geoSummary['cities'], static fn($a,$b): int => ($b['requests'] <=> $a['requests']) ?: strcmp($a['city'],$b['city']));
$validPixels = [];
foreach ($pixels as $id=>$meta) {
    if ($q === '' || stripos($id . ' ' . ($meta['label'] ?? ''), $q) !== false) $validPixels[$id] = $meta;
}
$today = date('Y-m-d');
$week = date('Y-m-d', strtotime('-6 days'));
$month = date('Y-m-d', strtotime('-29 days'));
$viewLink = static function(array $overrides = []) use ($q, $from, $to, $activeTab, $activityState, $activityPixel, $geoType, $geoCountry, $geoArea): string {
    $params = array_merge(['tab'=>$activeTab, 'from'=>$from, 'to'=>$to, 'q'=>$q, 'state'=>$activityState, 'pixel'=>$activityPixel, 'kind'=>$geoType==='all'?'':$geoType,'country'=>$geoCountry,'area'=>$geoArea], $overrides);
    foreach ($params as $key=>$value) if ($value === '' || $value === null) unset($params[$key]);
    return 'stats.php?' . http_build_query($params, '', '&', PHP_QUERY_RFC3986);
};
$link = static function(string $start, string $end) use ($viewLink): string { return $viewLink(['from'=>$start, 'to'=>$end]); };
$activityRows = array_values(array_filter($shown, static function(array $event) use ($activityState, $activityPixel, $geoType, $geoCountry, $geoArea, $geoAreas, $geoCache): bool {
    if ($activityState !== 'all' && $event['class'] !== $activityState) return false;
    if ($activityPixel !== '' && $event['id'] !== $activityPixel) return false;
    if ($geoType !== 'all' && pixora_geo_kind((string)$event['ua']) !== $geoType) return false;
    // This filters the IP network's country, NOT the reader's country. Known proxies never pass.
    if ($geoCountry !== '' || $geoArea !== '') {
        $rec = $geoCache[(string)$event['ip']] ?? [];
        if (pixora_geo_kind((string)$event['ua']) !== 'unknown' || ($rec['status'] ?? '') !== 'ok') return false;
        if ($geoCountry !== '' && ($rec['country_code'] ?? '') !== $geoCountry) return false;
        if ($geoArea !== '') {
            $area = $geoAreas[$geoArea];
            if (($rec['country_code'] ?? '') !== $area['country_code'] || strcasecmp((string)($rec['city'] ?? ''), $area['city']) !== 0) return false;
        }
    }
    return true;
}));
usort($activityRows, static function(array $a, array $b): int {
    return strcmp($b['time'], $a['time']) ?: strcmp($b['event_id'], $a['event_id']);
});
$activityTotal = count($activityRows);
$activityPerPage = 75;
$activityPages = max(1, (int)ceil($activityTotal/$activityPerPage));
$activityPage = min($activityPage, $activityPages);
$activityVisible = array_slice($activityRows, ($activityPage - 1) * $activityPerPage, $activityPerPage);
function pixora_elapsed_after_send(array $event, array $pixels): string {
    $m = $pixels[$event['id']] ?? null;
    if (!is_array($m) || ($m['send_source'] ?? '') !== 'gmail_api' || empty($m['gmail_message_id'])) return '—';
    $sent = strtotime((string)($m['sent_at'] ?? ''));
    $hit = strtotime((string)($event['time'] ?? ''));
    if (!$sent || !$hit || $hit <= $sent) return '—';
    $seconds = $hit - $sent;
    if ($seconds < 60) return $seconds . 's later';
    if ($seconds < 3600) return floor($seconds / 60) . 'm later';
    if ($seconds < 86400) return floor($seconds / 3600) . 'h ' . floor(($seconds % 3600) / 60) . 'm later';
    return floor($seconds / 86400) . 'd later';
}
$postedView = '<input type="hidden" name="tab" value="' . pixora_e($activeTab) . '"><input type="hidden" name="state" value="' . pixora_e($activityState) . '"><input type="hidden" name="pixel" value="' . pixora_e($activityPixel) . '"><input type="hidden" name="from" value="' . pixora_e($from) . '"><input type="hidden" name="to" value="' . pixora_e($to) . '"><input type="hidden" name="q" value="' . pixora_e($q) . '">';
$postedView .= '<input type="hidden" name="kind" value="' . pixora_e($geoType) . '"><input type="hidden" name="country" value="' . pixora_e($geoCountry) . '"><input type="hidden" name="area" value="' . pixora_e($geoArea) . '">';
?><!doctype html>
<html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width, initial-scale=1"><meta name="color-scheme" content="dark"><title>Pixora · Email Tracking</title><style>
:root{--bg:#07111f;--panel:#101d30;--panel2:#15263d;--border:#263954;--text:#eaf3ff;--muted:#91a8c7;--blue:#35bbfa;--green:#61dfb3;--red:#ff8d96;--gold:#ffce79}*{box-sizing:border-box}html{color-scheme:dark}body{background:var(--bg);color:var(--text);font:14px/1.5 system-ui,-apple-system,'Segoe UI',sans-serif;margin:0}a{color:var(--blue)}.wrap{max-width:1140px;padding:26px 22px 60px;margin:auto}.top{display:flex;align-items:center;justify-content:space-between;gap:15px;flex-wrap:wrap}.brand{font-size:12px;font-weight:800;letter-spacing:.13em;color:var(--blue)}h1{font-size:27px;margin:5px 0 0;letter-spacing:-.035em}h2{font-size:18px;margin:0 0 13px}.sub{color:var(--muted);font-size:13px;margin:8px 0 22px}.panel,.card,details.group{background:var(--panel);border:1px solid var(--border);border-radius:13px}.panel{padding:19px;margin:16px 0}.cards{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:10px;margin:20px 0}.card{padding:17px}.num{font-size:28px;font-weight:800;letter-spacing:-.05em}.num.green{color:var(--green)}.num.gold{color:var(--gold)}.label{font-size:12px;color:var(--muted)}.note{color:var(--muted);font-size:12px;line-height:1.7}.warn{padding:13px 15px;border:1px solid #8d603a;background:#35251c;border-radius:11px;color:#ffe0bc;margin:15px 0}.flash{padding:13px 15px;border:1px solid #196a83;background:#0d3142;border-radius:11px;margin:15px 0}.toolbar{display:flex;align-items:center;gap:9px;flex-wrap:wrap}.toolbar form{display:flex;gap:8px;flex-wrap:wrap;align-items:center;flex:1}.pill{padding:8px 12px;color:#bbd3ee;text-decoration:none;background:#15263b;border:1px solid var(--border);border-radius:30px}.pill:hover{border-color:var(--blue)}input,button{font:inherit}input{background:#081627;color:var(--text);border:1px solid #39506c;border-radius:8px;padding:9px 11px;min-width:0}input[type=datetime-local],input[type=date]{color-scheme:dark}input[type=text],input[type=search]{width:100%}button{border:1px solid #34516e;padding:9px 12px;border-radius:8px;background:#223b57;color:var(--text);font-weight:600;cursor:pointer}button:hover{filter:brightness(1.15)}.primary{background:var(--blue);color:#031323;border-color:var(--blue)}.danger{border-color:#71434f;color:#ffc1c5;background:#331d2b}.mini{padding:6px 9px;font-size:12px}.ghost{background:none;color:var(--muted)}.split{display:flex;gap:10px;flex-wrap:wrap;align-items:center}.split>*{flex:1}.formrow{display:flex;flex-wrap:wrap;gap:10px;align-items:flex-end}.field{display:flex;flex-direction:column;gap:5px;min-width:200px;flex:1}.field label{font-size:12px;color:var(--muted)}.field input{width:100%}details.group{margin-bottom:10px;overflow:hidden}summary{cursor:pointer;padding:15px 17px;display:flex;justify-content:space-between;gap:10px;align-items:center;flex-wrap:wrap;list-style:none}summary::-webkit-details-marker{display:none}summary:hover{background:#162840}.title{font-weight:700;font-size:14px;overflow-wrap:anywhere}.statustag{font-size:11px;padding:4px 8px;border-radius:20px;background:#253750;color:#bcd1eb}.statustag.sent{background:#0c3d32;color:#95ffcf}.statustag.scheduled{background:#443417;color:#ffe4a4}.tag{border-radius:5px;border:1px solid var(--border);background:#1b2d44;padding:2px 7px;font-size:11px;color:#b6cce8}.eventtag.possible{color:#7df3bd}.eventtag.self{color:#ffa4ac}.eventtag.presend,.eventtag.unconfirmed,.eventtag.scan{color:#ffce85}.pixelbody{border-top:1px solid var(--border);padding:14px 17px}.smallgrid{display:grid;grid-template-columns:1fr 1fr;gap:12px}.snippet{width:100%;white-space:normal;overflow-wrap:anywhere;color:#8ecef4;background:#071526;padding:11px;border-radius:8px;border:1px solid var(--border);font:12px/1.55 ui-monospace,SFMono-Regular,Consolas,monospace}.event{display:flex;gap:10px;align-items:center;flex-wrap:wrap;justify-content:space-between;padding:11px 0;border-bottom:1px solid #25364a}.event:last-child{border-bottom:0}.eventleft{display:flex;gap:8px;align-items:center;flex-wrap:wrap}.muted{color:var(--muted)}.actions{display:flex;gap:7px;align-items:center;flex-wrap:wrap}.actions form{margin:0}.empty{border:1px dashed #344b69;border-radius:10px;text-align:center;color:var(--muted);padding:25px}.detailtext{font-size:12px;color:var(--muted)}.menu{display:flex;gap:8px;align-items:center}.menu form{margin:0}.miniheading{font-size:12px;color:var(--muted);text-transform:uppercase;letter-spacing:.07em;margin:12px 0 8px}form{margin:0}.hidden-form-fields{display:none}.copyok{color:var(--green)}.historybox{margin-top:19px;padding-top:15px;border-top:1px solid var(--border)}.historyhead{display:flex;gap:10px;align-items:center;justify-content:space-between;flex-wrap:wrap}.historyitem{display:flex;align-items:flex-start;gap:11px;padding:12px 0;border-bottom:1px solid #25364a}.historyitem:last-child{border-bottom:0}.historynumber{flex:0 0 26px;width:26px;height:26px;border-radius:50%;display:grid;place-items:center;background:#203a59;color:#9fdcff;font-weight:800;font-size:12px}.historydetails{min-width:0;flex:1}.historydetails .detailtext{overflow-wrap:anywhere;margin-top:5px}.historymeta{display:flex;flex-wrap:wrap;gap:7px;align-items:center}.historyactions{margin-top:9px}.historysummary{font-size:12px;color:var(--muted)}@media(max-width:850px){.cards{grid-template-columns:repeat(2,1fr)}.smallgrid{grid-template-columns:1fr}}@media(max-width:560px){.wrap{padding:18px 12px 40px}.cards{grid-template-columns:repeat(2,1fr)}.num{font-size:23px}.panel{padding:14px}.smallgrid{grid-template-columns:1fr}.field{min-width:100%}.toolbar form{flex-basis:100%}summary{align-items:flex-start}.event{align-items:flex-start}h1{font-size:23px}}

/* Clarity-focused additions: inline help, simple guide, visible breakdowns. */
.explainer{background:#11243c;border-color:#315577}.explainer-top{display:flex;justify-content:space-between;gap:12px;align-items:center}.explainer-top h2{margin:0}.steps{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:11px;margin-top:13px}.steps>div{background:#0b1a2d;border:1px solid #2a4764;padding:12px;border-radius:10px}.steps b{font-size:13px;color:#d5edff}.steps p{font-size:12px;color:#a8bdd8;margin:5px 0 0;line-height:1.5}.cards .card{position:relative}.cardtop{display:flex;align-items:center;justify-content:space-between;gap:6px}.cardtop .label{font-weight:700;color:#c9d9ec}.card .tiny{color:var(--muted);font-size:11px;line-height:1.4;margin-top:5px}.metric-tip{position:relative;display:inline-flex;align-items:center;justify-content:center;margin:0;flex:none}.metric-trigger{appearance:none;-webkit-appearance:none;display:inline-flex;align-items:center;justify-content:center;width:24px;height:24px;min-width:24px;min-height:24px;padding:0;border-radius:50%;border:1px solid #456987;background:#1d3855;color:#d1eaff;cursor:help;line-height:1}.metric-trigger svg{display:block;flex:none}.metric-trigger:hover,.metric-trigger:focus-visible{background:#2b5274;border-color:#75b7e7;color:#fff;outline:none;box-shadow:0 0 0 3px #28537c66}.metric-popover{display:none;position:absolute;right:-7px;top:calc(100% + 4px);width:min(290px,calc(100vw - 36px));z-index:60;background:#e5f2ff;color:#11253c;border:1px solid #9bb5d0;border-radius:10px;padding:12px 13px;box-shadow:0 15px 40px #000b;font:12px/1.55 system-ui,-apple-system,Segoe UI,sans-serif;text-align:left;pointer-events:auto}.metric-tip:hover .metric-popover,.metric-tip:focus-within .metric-popover{display:block}.card:has(.metric-tip:hover),.card:has(.metric-tip:focus-within){z-index:25}.event-breakdown{background:#0b1b2d;border:1px solid #294562;border-radius:9px;color:#bcd6f0;font-size:12px;padding:11px 12px;margin-bottom:11px}.event-breakdown strong{color:#eaf3ff}.statustag{white-space:nowrap}.statustag:not(.sent){color:#ffdfaa}.historybox{scroll-margin-top:14px}
@media(max-width:760px){.steps{grid-template-columns:1fr}}

/* Browser-style sections, without duplicate stacked event lists. */
.tabstrip{display:flex;align-items:flex-end;gap:6px;padding:0 9px;border-bottom:1px solid #345475;margin:20px 0 0;overflow-x:auto}
.tablink{display:inline-flex;align-items:center;gap:8px;white-space:nowrap;text-decoration:none;padding:12px 20px;color:#a5bfdc;background:#0c1829;border:1px solid #293e5c;border-bottom:0;border-radius:11px 11px 0 0;font-weight:700;position:relative;top:1px}
.tablink.active{background:var(--panel);color:#e7f7ff;border-color:#4378a6;box-shadow:inset 0 3px 0 var(--blue)}
.tablink:hover{background:#192d48;color:#fff}
.tablink .tabcount{border-radius:7px;background:#213a55;padding:2px 7px;font-size:11px;color:#bddeff}
.tabpage{background:var(--panel);border:1px solid var(--border);border-top:0;border-radius:0 0 14px 14px;padding:18px}
.tabpage>.panel{margin:0 0 16px}.tabpage>.panel:last-child{margin-bottom:0}
.activity-status{display:flex;gap:7px;flex-wrap:wrap;margin:12px 0 17px}.activity-status a{border:1px solid #35506e;border-radius:8px;padding:7px 10px;background:#132740;text-decoration:none;color:#b9d1ea;font-weight:600;font-size:12px}.activity-status a.selected{border-color:#36b9f7;background:#1c4667;color:#e6f8ff}
.activityheader{display:flex;flex-wrap:wrap;align-items:center;justify-content:space-between;gap:12px;margin-bottom:12px}.activityheader h2{margin:0}.activitylist{border:1px solid #28445d;border-radius:12px;overflow:hidden}
.activityitem{display:grid;grid-template-columns:minmax(150px,1fr) minmax(170px,.95fr) minmax(230px,1.4fr) auto;align-items:start;gap:14px;padding:15px;border-top:1px solid #263b54}.activityitem:first-child{border-top:0}.activityitem:nth-child(even){background:#11223a}.activityitem strong{font-size:13px}.activityitem .time{font-variant-numeric:tabular-nums;font-weight:800}.activityitem .dim{font-size:11px;color:var(--muted);margin-top:3px}.activityitem .statusrow{display:flex;flex-wrap:wrap;gap:5px;margin-top:5px}.activityitem .activitybuttons{display:flex;justify-content:flex-end;gap:5px;flex-wrap:wrap}.activityitem .activitybuttons button{font-size:11px;padding:6px 9px}.activityitem .labeltiny{font-size:10px;letter-spacing:.07em;color:#9cb3d0;text-transform:uppercase;margin-bottom:3px}.activityitem .uid{font-size:11px;color:#90add2;overflow-wrap:anywhere}.activityitem details{margin-top:6px}.activityitem details summary{padding:4px 0;font-size:11px;color:#97cfff;display:inline-flex;text-decoration:underline;cursor:pointer}.activityitem details .detailtext{word-break:break-all;margin-top:5px}.paging{display:flex;justify-content:space-between;align-items:center;gap:10px;margin-top:14px;flex-wrap:wrap}.paging a{display:inline-block;color:#cce9ff;padding:7px 12px;border-radius:8px;border:1px solid #395678;text-decoration:none}.paging .disabled{opacity:.45}
.filterrow{display:flex;align-items:end;gap:9px;flex-wrap:wrap}.filterrow .field{min-width:200px}.filterrow select{min-width:170px;max-width:100%;background:#091729;border:1px solid #39506c;color:#eaf3ff;padding:9px 10px;border-radius:8px}.activitynote{padding:11px 14px;border:1px solid #365779;border-radius:9px;background:#102943;color:#b9d8f4;font-size:12px;margin:10px 0 14px}
@media(max-width:800px){.activityitem{grid-template-columns:1fr 1fr;gap:10px}.activityitem .activitybuttons{justify-content:flex-start}}
@media(max-width:520px){.tabpage{padding:10px}.tablink{padding:10px 12px}.activityitem{grid-template-columns:1fr}.activityitem .activitybuttons{justify-content:flex-start}.activityheader{align-items:flex-start}}

/* Location insights: human-readable, compact. No raw user-agent/IP unless expanded. */
.intel{display:flex;flex-direction:column;gap:3px;min-width:0}.intel-label{display:flex;align-items:center;gap:6px;flex-wrap:wrap;font-weight:700;font-size:13px}.intel-geo{color:#a9c8e7;font-size:12px;line-height:1.4}.intel-sub{font-size:11px;color:#90a8c5;line-height:1.4}.intel-geo b{color:#e7f2ff}.intel details{margin-top:4px}.intel summary{color:#a5d7ff;text-decoration:none!important;border-bottom:1px dotted #5c98ba;padding:2px 0!important}.intel details .detailtext{word-break:break-word!important;line-height:1.5;border:1px solid #2b435f;padding:9px;margin-top:8px;border-radius:7px;background:#0c1c30}.geo-legend{display:flex;flex-wrap:wrap;align-items:center;gap:8px;margin:10px 0 14px;color:#b8d3ec;font-size:12px}.inteltag{display:inline-block;padding:2px 7px;border-radius:6px;border:1px solid #43617c;font-size:10px;letter-spacing:0;color:#cae1fd;background:#1b334b}.inteltag.auto{border-color:#8c6941;color:#ffdea8;background:#382b1d}.inteltag.masked{border-color:#45648e;color:#a9d5ff}.inteltag.other{border-color:#3f7a66;color:#a5edce}.activitybuttons{align-self:center}.activityitem .time{font-size:12px}.activityitem .uid{font-size:10px}.activityitem .labeltiny{font-size:10px}.activityitem .dim{font-size:11px}

/* Tabs keep all three choices visible on phone widths. */
.tabshort{display:none}
@media(max-width:560px){.tabstrip{display:grid;grid-template-columns:repeat(3,minmax(0,1fr));gap:3px;padding:0 3px;overflow:visible}.tablink{min-width:0;display:flex;justify-content:center;gap:4px;font-size:12px;padding:10px 5px}.tabshort{display:inline}.tablong,.tablink .tabcount{display:none}}
/* City / country intelligence; network-location labels are neutral and evidence-led. */
.intel-geo{font-size:14px;font-weight:760;color:#e2f4ff;margin-top:4px;line-height:1.3}
.intel-geohint{font-size:10px;color:#8eabc9;line-height:1.35;margin-top:3px}
.insight-header{display:flex;align-items:flex-start;justify-content:space-between;flex-wrap:wrap;gap:12px;margin-bottom:13px}
.insight-metrics{display:grid;grid-template-columns:repeat(4,minmax(0,1fr));gap:10px;margin:12px 0 18px}
.insight-card{border:1px solid #2e4c67;background:#0c1c31;border-radius:11px;padding:14px 15px;min-width:0}
.insight-card .big{font-size:26px;font-weight:850;letter-spacing:-.04em}
.insight-card .head{color:#a8c9e5;font-size:11px}
.insight-card .foot{color:#7997b9;font-size:11px;line-height:1.4}
.insight-grid{display:grid;grid-template-columns:1fr 1fr;gap:15px;margin:15px 0}
.insight-block{background:#0c1c30;border:1px solid #28435f;border-radius:12px;padding:15px;min-width:0}
.insight-block h3{margin:0 0 8px;font-size:15px}
.insight-row{display:flex;align-items:center;gap:9px;border-top:1px solid #243a54;padding:10px 0}
.insight-row:first-of-type{border-top:0}.insight-place{min-width:0;flex:1;font-weight:650;font-size:13px}
.insight-place small{display:block;font-size:11px;font-weight:400;color:#9dbbd6}
.insight-count{font-variant-numeric:tabular-nums;color:#c9e7ff;font-size:13px;font-weight:800;min-width:2ch;text-align:right}
.insight-row a{font-size:11px;border:1px solid #375a79;padding:5px 9px;text-decoration:none;border-radius:7px;white-space:nowrap}
.insight-row a:hover{border-color:#50b7e9}
.insight-note{margin:0 0 14px;color:#a5c2de;font-size:12px;line-height:1.6}
@media(max-width:750px){.insight-grid{grid-template-columns:1fr}.insight-metrics{grid-template-columns:repeat(2,1fr)}}
@media(max-width:390px){.insight-metrics{grid-template-columns:repeat(2,1fr)}.insight-card{padding:10px}.insight-card .big{font-size:23px}}
</style><link rel="stylesheet" href="dashboard.css?v=2"></head><body><div class="wrap">
<div class="top"><div><div class="brand">PIXORA · PRIVATE</div><h1>Email activity overview</h1></div><div class="menu"><span class="note">PKT / Asia-Karachi</span><form method="post"><input type="hidden" name="csrf" value="<?=pixora_e($csrf)?>"><input type="hidden" name="action" value="logout"><button type="submit" class="ghost">Log out</button></form></div></div>
<p class="sub">Understand when an image was fetched, where its <strong>IP network</strong> is approximately registered, and when the source is hidden. <strong>These are requests, not confirmed human email opens.</strong></p>
<?php if (!$storageOK): ?><div class="warn"><strong>Setup required:</strong> PHP cannot create or write private storage at <code><?=pixora_e(pixora_storage())?></code>. Contact Hostinger or make the parent directory writable to the PHP user. Nothing will be logged until fixed.</div><?php endif; ?>
<?php if ($flash): ?><div class="flash" role="status"><?=pixora_e($flash)?></div><?php endif; ?>
<?php if ($error): ?><div class="warn"><?=pixora_e($error)?></div><?php endif; ?>
<div class="panel" style="margin-top:14px">
 <h2>Gmail connection &amp; sent-time verification</h2>
 <?php if($gmailHealthy): ?>
 <p style="color:var(--green)"><strong>● Gmail checking successfully</strong> — <?=pixora_e((string)($gmailAuth['email']??''))?> · last check <?=pixora_e($gmailSyncStamp)?> PKT</p>
 <?php elseif($gmailConnected): ?>
 <p class="warn"><strong>● Gmail connected, but latest check failed or is old</strong> — the scheduled sync has not run successfully in the last 20 minutes. Last result: <?=pixora_e((string)($gmailSync['last_error']??'No recent successful check'))?>.</p>
 <?php else: ?>
 <p class="warn"><strong>● Setup needed:</strong> Gmail is not connected. All new image loads remain in the unverified group until Gmail confirms their Sent message.</p>
 <?php endif; ?>
 <p class="note"><a href="gmail.php">Manage Gmail read-only connection, run a test sync, and view Hostinger cron instructions →</a></p>
</div>
<div class="panel explainer" aria-label="How image tracking is counted">
 <div class="explainer-top"><h2>How your tracking works</h2><span class="tag">Simple guide</span></div>
 <div class="steps"><div><b>1 · An image loads</b><p>We save a request even when <em>you</em> open a draft.</p></div><div><b>2 · Gmail confirms Sent</b><p>Requests at or before that send time are ignored in the after-send count.</p></div><div><b>3 · After-send activity</b><p>Later requests are <em>possible</em> engagement, never confirmed recipient reads.</p></div></div>
 <p class="note" style="margin:12px 0 0">All counts below are <strong>image requests, not people or unique opens.</strong> Known automated post-send scans are counted separately. Gmail proxies also hide the reader's location.</p>
</div>
<div class="cards" aria-label="Tracking totals">
 <div class="card"><div class="cardtop"><span class="label">All image loads</span><span class="metric-tip"><button class="metric-trigger" type="button" aria-label="Help: all image loads" aria-describedby="metric-help-1"><svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.7" stroke-linecap="round"><circle cx="12" cy="6.8" r=".9" fill="currentColor" stroke="none"/><path d="M12 11v6"/></svg></button><span id="metric-help-1" class="metric-popover" role="tooltip">Every logged request for the tracking image, including draft previews, image proxies and other automated activity. Not a count of people.</span></span></div><div class="num"><?=$stats['raw']?></div><div class="tiny">Everything the server recorded</div></div>
 <div class="card"><div class="cardtop"><span class="label">After-send loads</span><span class="metric-tip"><button class="metric-trigger" type="button" aria-label="Help: after-send loads" aria-describedby="metric-help-2"><svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.7" stroke-linecap="round"><circle cx="12" cy="6.8" r=".9" fill="currentColor" stroke="none"/><path d="M12 11v6"/></svg></button><span id="metric-help-2" class="metric-popover" role="tooltip">Requests strictly after the time Gmail verified this message was sent. May include the sender, proxies, and automated requests. Not proof the recipient read it.</span></span></div><div class="num green"><?=$stats['possible']?></div><div class="tiny">Possible engagement only</div></div>
 <div class="card"><div class="cardtop"><span class="label">Send not verified</span><span class="metric-tip"><button class="metric-trigger" type="button" aria-label="Help: send not verified" aria-describedby="metric-help-3"><svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.7" stroke-linecap="round"><circle cx="12" cy="6.8" r=".9" fill="currentColor" stroke="none"/><path d="M12 11v6"/></svg></button><span id="metric-help-3" class="metric-popover" role="tooltip">Gmail has not matched the pixel to a message in Sent, or the time was entered manually. These loads are not counted as possible engagement.</span></span></div><div class="num gold"><?=$stats['unconfirmed']?></div><div class="tiny">Not counted as after-send</div></div>
 <div class="card"><div class="cardtop"><span class="label">Before-send loads</span><span class="metric-tip"><button class="metric-trigger" type="button" aria-label="Help: before-send loads" aria-describedby="metric-help-4"><svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.7" stroke-linecap="round"><circle cx="12" cy="6.8" r=".9" fill="currentColor" stroke="none"/><path d="M12 11v6"/></svg></button><span id="metric-help-4" class="metric-popover" role="tooltip">These requests occurred at or before Gmail's verified send time. Most can come from draft previews. Excluded from after-send totals.</span></span></div><div class="num"><?=$stats['presend']?></div><div class="tiny">Automatically excluded</div></div>
 <div class="card"><div class="cardtop"><span class="label">Automated after-send</span><span class="metric-tip"><button class="metric-trigger" type="button" aria-label="Help: automated scans" aria-describedby="metric-help-5"><svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.7" stroke-linecap="round"><circle cx="12" cy="6.8" r=".9" fill="currentColor" stroke="none"/><path d="M12 11v6"/></svg></button><span id="metric-help-5" class="metric-popover" role="tooltip">Identifiable sampling/scanner image loads after sending. These do not count as possible recipient activity. Other unidentified automation may still exist.</span></span></div><div class="num gold"><?=$stats['scan']?></div><div class="tiny">Excluded scanner activity</div></div>
 <div class="card"><div class="cardtop"><span class="label">Marked as mine</span><span class="metric-tip"><button class="metric-trigger" type="button" aria-label="Help: marked as mine" aria-describedby="metric-help-6"><svg aria-hidden="true" width="15" height="15" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.7" stroke-linecap="round"><circle cx="12" cy="6.8" r=".9" fill="currentColor" stroke="none"/><path d="M12 11v6"/></svg></button><span id="metric-help-6" class="metric-popover" role="tooltip">Requests you manually marked as your own. They remain in the log unless deleted, but do not count as possible engagement.</span></span></div><div class="num"><?=$stats['self']?></div><div class="tiny">Manually excluded</div></div>
</div>
<nav class="tabstrip" aria-label="Tracking dashboard sections">
<a class="tablink <?=$activeTab==='emails'?'active':''?>" href="<?=pixora_e($viewLink(['tab'=>'emails']))?>" <?=$activeTab==='emails'?'aria-current="page"':''?>>✉ Emails <span class="tabcount"><?=count($pixels)?></span></a>
<a class="tablink <?=$activeTab==='activity'?'active':''?>" href="<?=pixora_e($viewLink(['tab'=>'activity']))?>" <?=$activeTab==='activity'?'aria-current="page"':''?>>◷ <span class="tablong">Activity timeline</span><span class="tabshort">Activity</span> <span class="tabcount"><?=$stats['possible']?> after-send</span></a>
<a class="tablink <?=$activeTab==='locations'?'active':''?>" href="<?=pixora_e($viewLink(['tab'=>'locations']))?>" <?=$activeTab==='locations'?'aria-current="page"':''?>>◎ <span class="tablong">IP locations</span><span class="tabshort">Locations</span> <span class="tabcount"><?=count($geoSummary['countries'])?> countries</span></a>
</nav>
<div class="tabpage">
<?php if ($activeTab === 'emails'): ?>
<div class="panel"><h2>Create a tracking ID yourself (optional)</h2><p class="note" style="margin:-6px 0 12px">Muse-style <code>t.php?id=UNIQUE_ID</code> links register on their first request. This does <strong>not</strong> mean the email was sent. You normally do not need to create IDs here. <strong>Important:</strong> use a different ID for every sent email.</p><form method="post" class="formrow"><input type="hidden" name="csrf" value="<?=pixora_e($csrf)?>"><input type="hidden" name="action" value="create"><div class="field"><label for="label">Email / prospect label</label><input id="label" type="text" name="label" maxlength="90" required placeholder="e.g. QuickFix HSV — first outreach"></div><button class="primary" type="submit">+ Create pixel</button></form></div>
<div class="panel"><h2>Find an email or filter dates</h2><div class="toolbar"><a class="pill" href="<?=$link('','')?>">All</a><a class="pill" href="<?=$link($today,$today)?>">Today</a><a class="pill" href="<?=$link($week,$today)?>">Last 7 days</a><a class="pill" href="<?=$link($month,$today)?>">Last 30 days</a><form method="get"><input type="hidden" name="tab" value="<?=pixora_e($activeTab)?>"><input type="hidden" name="state" value="<?=pixora_e($activityState)?>"><input type="hidden" name="pixel" value="<?=pixora_e($activityPixel)?>"><input type="search" name="q" value="<?=pixora_e($q)?>" placeholder="Search pixel label or ID" style="min-width:170px;flex:2"><input type="date" name="from" value="<?=pixora_e($from)?>"><input type="date" name="to" value="<?=pixora_e($to)?>"><button type="submit">Apply</button></form></div><p class="note" style="margin-top:12px">The six totals count requests matching your current filters. <?=$possibleIds?> email ID(s) have one or more after-send requests in this view. These are not confirmed recipient opens.</p></div>
<div class="panel"><h2>Your tracked emails <span class="muted" style="font-size:13px;font-weight:400">(<?=count($validPixels)?> shown)</span></h2><p class="note" style="margin:-6px 0 13px">Click any email below to see its exact request times, what was ignored, and what happened after Gmail sent it. A newly seen tracking ID can appear here <strong>before</strong> its email is sent.</p>
<?php if (!$validPixels): ?><div class="empty">No pixels yet. Muse pixels will show up after their first image request; you can also create one manually above.</div><?php endif; ?>
<?php foreach (array_reverse($validPixels,true) as $id=>$m):
 $status = (string)($m['status'] ?? 'draft');
 $label = (string)($m['label'] ?? $id);
 $url = rtrim((string)$cfg['base_url'],'?&') . '?id=' . rawurlencode($id);
 $snippet = '<img src="' . $url . '" width="1" height="1" alt="" />';
 $sentTime = (string)($m['sent_at'] ?? '');
 $pixelEvents = $groups[$id] ?? []; // Already filtered, classified and ordered newest-first.
 $countPossible = 0; $countScan = 0; $countPresend = 0; $countUnconfirmed = 0; $countSelf = 0;
 foreach ($pixelEvents as $e) {
   if ($e['class']==='possible') $countPossible++;
   elseif ($e['class']==='scan') $countScan++;
   elseif ($e['class']==='presend') $countPresend++;
   elseif ($e['class']==='unconfirmed') $countUnconfirmed++;
   elseif ($e['class']==='self') $countSelf++;
 }
 $gmailVerified = $status==='sent' && ($m['send_source']??'')==='gmail_api' && !empty($m['gmail_message_id']);
 $stateText = $gmailVerified ? 'SENT · VERIFIED' : ($status==='sent' ? 'MANUAL · NOT VERIFIED' : ($status==='scheduled' ? 'SCHEDULED · NOT VERIFIED' : 'NOT VERIFIED SENT'));
 $lastRequestAt = $pixelEvents ? (string)$pixelEvents[0]['time'] : '';
?><details class="group"><summary><div><div class="title"><?=pixora_e($label)?></div><div class="detailtext"><?=pixora_e($id)?></div><?php if ($lastRequestAt !== ''): ?><div class="historysummary">Latest request: <?=pixora_e($lastRequestAt)?> PKT</div><?php endif; ?></div><span class="statustag <?=($gmailVerified?'sent':'')?>"><?=pixora_e($stateText)?></span><span class="tag"><?=$countPossible?> after-send · <?=count($pixelEvents)?> total</span><span class="muted">▾</span></summary><div class="pixelbody">
 <div class="event-breakdown" aria-label="Breakdown for this email"><strong>At a glance:</strong> <?=$countPossible?> other after-send · <?=$countScan?> auto scans · <?=$countPresend?> before-send · <?=$countUnconfirmed?> unverified · <?=$countSelf?> marked mine.</div>
 <div class="miniheading">Pixel URL · do not open this link to test</div><div class="snippet"><?=pixora_e($url)?></div><p style="margin:9px 0"><button type="button" class="mini" onclick="pixoraCopy(<?=pixora_e(json_encode($url,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT))?>,this)">Copy URL</button> <button type="button" class="mini" onclick="pixoraCopy(<?=pixora_e(json_encode($snippet,JSON_HEX_TAG|JSON_HEX_AMP|JSON_HEX_APOS|JSON_HEX_QUOT))?>,this)">Copy HTML snippet</button></p>
 <p class="note">Gmail won't convert plain HTML source pasted into Compose into an image. Use your existing HTML-image insertion workflow. Opening the pixel URL yourself will generate a raw request.</p>
 <div class="smallgrid" style="margin-top:15px">
 <div><div class="miniheading">Did Gmail verify this send?</div><?php if ($status==='sent'): ?><p><strong>Sent:</strong> <?=pixora_e($sentTime)?> PKT <span class="note">(<?=pixora_e($gmailVerified?'Verified by Gmail Sent':'Manual reference only — NOT trusted for counts')?>)</span></p><?php elseif ($status==='scheduled'): ?><p><strong>Scheduled:</strong> <?=pixora_e((string)($m['scheduled_at'] ?? ''))?> PKT</p><?php else: ?><p class="muted">Not verified in Gmail Sent. All requests stay unconfirmed until Gmail finds the email.</p><?php endif; ?>
 <details style="margin-top:14px"><summary style="border:1px solid var(--border);border-radius:8px;padding:9px 11px"><strong>Manual recovery controls (optional)</strong> · not required when Gmail sync works</summary>
 <form method="post" class="formrow" style="margin:10px 0"><input type="hidden" name="csrf" value="<?=pixora_e($csrf)?>"><input type="hidden" name="action" value="schedule"><input type="hidden" name="pixel_id" value="<?=pixora_e($id)?>"><div class="field"><label>Gmail schedule time (PKT)</label><input type="datetime-local" name="schedule_at" value="<?=pixora_e(pixora_form_datetime((string)($m['scheduled_at'] ?? '')))?>" required></div><button type="submit">Save schedule</button></form>
 <form method="post" class="formrow" style="margin:10px 0"><input type="hidden" name="csrf" value="<?=pixora_e($csrf)?>"><input type="hidden" name="action" value="confirm_sent"><input type="hidden" name="pixel_id" value="<?=pixora_e($id)?>"><div class="field"><label>Manual sent-time reference (PKT)</label><input type="datetime-local" name="sent_at" value="<?=pixora_e(pixora_form_datetime($sentTime))?>" required></div><button type="submit" class="primary">Save manual reference</button></form>
 <div class="actions"><form method="post" onsubmit="return confirm('Only use after Gmail actually sends this email. Save an unverified manual sent-time reference NOW?');"><input type="hidden" name="csrf" value="<?=pixora_e($csrf)?>"><input type="hidden" name="action" value="confirm_sent"><input type="hidden" name="pixel_id" value="<?=pixora_e($id)?>"><input type="hidden" name="sent_at" value="NOW"><button type="submit" class="mini">Save current time (unverified)</button></form><form method="post" onsubmit="return confirm('Reset to draft? All opens for this email will become unconfirmed.');"><input type="hidden" name="csrf" value="<?=pixora_e($csrf)?>"><input type="hidden" name="action" value="reset_draft"><input type="hidden" name="pixel_id" value="<?=pixora_e($id)?>"><button type="submit" class="mini ghost">Reset to draft</button></form></div></details>
 </div><div><div class="miniheading">Safety and limitations</div><p class="note">Only a Gmail Sent match makes after-send requests eligible. Before-send requests are always excluded. Your own Sent-folder views, automated fetching and Gmail caching can still affect eligible requests. A manually entered send time is for reference only and does not enable counting.</p><p class="note">Use Gmail’s “Ask before displaying external images” setting when reviewing drafts and Sent mail. This can reduce self-generated requests but does not guarantee that each remaining request came from the recipient.</p><p class="note" style="margin-top:12px"><strong>Delete all opens</strong> clears the recorded image requests but keeps this tracked email. <strong>Delete tracked email</strong> removes the email entry and its requests permanently, preventing this pixel ID from being automatically registered again.</p><div class="actions" style="margin-top:12px"><form method="post" onsubmit="return confirm('Clear ALL image requests for this pixel, but keep the tracked email? A private backup will be created.');"><input type="hidden" name="csrf" value="<?=pixora_e($csrf)?>"><input type="hidden" name="action" value="delete_all"><input type="hidden" name="pixel_id" value="<?=pixora_e($id)?>"><button type="submit" class="mini danger">Delete all opens</button></form><form method="post" onsubmit="return confirm('PERMANENTLY DELETE this tracked email, its pixel registration, and ALL its image requests? Backups will be saved privately. This pixel ID will be blocked from re-registering.');"><input type="hidden" name="csrf" value="<?=pixora_e($csrf)?>"><input type="hidden" name="action" value="delete_pixel"><input type="hidden" name="pixel_id" value="<?=pixora_e($id)?>"><button type="submit" class="mini danger">Delete tracked email</button></form></div></div></div>
 <div class="historybox"><div class="historyhead"><div><h3 style="margin:0;font-size:15px">Request history</h3><p class="note" style="margin:4px 0 0">See every image request with exact time, after-send delay and its classification in Activity.</p></div><a class="pill" href="<?=pixora_e($viewLink(['tab'=>'activity','pixel'=>$id,'state'=>'all','page'=>null]))?>">View this email’s timeline →</a></div></div>
</div></details><?php endforeach; ?></div>
<?php elseif ($activeTab === 'activity'): ?>
<section aria-label="Filter and review email activity">
 <div class="activityheader"><div><h2>Image request timeline</h2><p class="note" style="margin:2px 0">Newest requests first · timestamps in Pakistan time (PKT)</p></div><span class="tag"><?=$activityTotal?> matching requests</span></div>
 <div class="activitynote"><strong>After send</strong> means the image loaded after Gmail verified the send—not that a person read it. <strong>Automated scans</strong> now have their own group. Any city or country comes from the requesting <strong>IP network</strong> (approximate), not from the email reader. Gmail proxy requests conceal the original location.</div>
 <nav class="activity-status" aria-label="Filter events by when they occurred">
 <?php foreach ($activityStates as $code=>$caption): ?>
 <a class="<?=$activityState===$code?'selected':''?>" href="<?=pixora_e($viewLink(['tab'=>'activity','state'=>$code,'page'=>null]))?>" <?=$activityState===$code?'aria-current="page"':''?>><?=pixora_e($caption)?><?php if (isset($stats[$code])): ?> · <?=$stats[$code]?><?php elseif ($code==='all'): ?> · <?=$stats['raw']?><?php endif; ?></a>
 <?php endforeach; ?>
 </nav>
 <form method="get" class="filterrow" style="margin-bottom:14px">
 <input type="hidden" name="tab" value="activity"><input type="hidden" name="state" value="<?=pixora_e($activityState)?>">
 <div class="field"><label for="searchActivity">Search email or pixel ID</label><input id="searchActivity" type="search" name="q" value="<?=pixora_e($q)?>" placeholder="Email name or ID"></div>
 <div class="field"><label for="whichPixel">Tracked email</label><select name="pixel" id="whichPixel"><option value="">All tracked emails</option><?php foreach ($pixels as $pid=>$meta): ?><option value="<?=pixora_e($pid)?>" <?=$activityPixel===$pid?'selected':''?>><?=pixora_e((string)($meta['label']??$pid))?> (<?=pixora_e($pid)?>)</option><?php endforeach; ?></select></div>
 <div class="field"><label for="networkType">Network source</label><select id="networkType" name="kind"><?php foreach($geoTypes as $kind=>$caption): ?><option value="<?=pixora_e($kind)?>" <?=$geoType===$kind?'selected':''?>><?=pixora_e($caption)?></option><?php endforeach; ?></select></div>
 <div class="field"><label for="countryType">IP country</label><select id="countryType" name="country"><option value="">All IP countries</option><?php foreach($geoCountries as $code=>$countryName): ?><option value="<?=pixora_e($code)?>" <?=$geoCountry===$code?'selected':''?>><?=pixora_e($countryName)?></option><?php endforeach; ?></select></div>
 <div class="field"><label for="areaType">IP city / area</label><select id="areaType" name="area"><option value="">All cities</option><?php foreach($geoAreas as $code=>$loc): ?><option value="<?=pixora_e($code)?>" <?=$geoArea===$code?'selected':''?>><?=pixora_e($loc['label'])?></option><?php endforeach; ?></select></div>
 <div class="field"><label for="activityFrom">From (PKT)</label><input type="date" name="from" id="activityFrom" value="<?=pixora_e($from)?>"></div>
 <div class="field"><label for="activityTo">To (PKT)</label><input type="date" name="to" id="activityTo" value="<?=pixora_e($to)?>"></div>
 <button type="submit" class="primary">Apply filters</button><a class="pill" href="stats.php?tab=activity">Reset</a>
 </form>
 <?php if (!$activityVisible): ?><div class="empty">No requests match these filters. Try “All requests,” a different email, or a wider date range.</div>
 <?php else: ?>
 <div class="geo-legend"><span class="inteltag masked">Gmail proxy</span> Location hidden <span class="inteltag auto">Automated scan</span> Excluded <span class="inteltag other">IP address</span> Approx. city and country when available</div>
 <div class="activitylist" role="list">
 <?php foreach ($activityVisible as $e):
 $pid=(string)$e['id'];
 $meta=$pixels[$pid]??[];
 $label=(string)($meta['label']??$pid);
 $gmailVerified=(($meta['status']??'')==='sent' && ($meta['send_source']??'')==='gmail_api' && !empty($meta['gmail_message_id']));
 $sentAt=($gmailVerified && !empty($meta['sent_at']))?(string)$meta['sent_at']:'';
 $classText=['possible'=>'After send · source unverified','scan'=>'Automated fetch · excluded','presend'=>'Before send · excluded','unconfirmed'=>'Not verified · excluded','self'=>'Marked mine · excluded'][$e['class']];
 $intel=pixora_geo_view($e, $geoCache);
 $intelType=($intel['trust']==='automated'?'auto':($intel['trust']==='masked'?'masked':'other')); 
 ?>
 <article class="activityitem" role="listitem">
 <div><div class="labeltiny">Email</div><strong><?=pixora_e($label)?></strong><div class="uid"><?=pixora_e($pid)?></div><div class="dim">Gmail sent: <?=pixora_e($sentAt!=='' ? $sentAt.' PKT' : 'Not verified')?></div></div>
 <div><div class="labeltiny">Pixel requested at</div><div class="time"><?=pixora_e($e['time'])?> PKT</div><div class="statusrow"><span class="tag eventtag <?=pixora_e($e['class'])?>"><?=pixora_e($classText)?></span></div></div>
 <div class="intel"><div class="labeltiny">Source &amp; location</div><div class="intel-label"><span class="inteltag <?=pixora_e($intelType)?>"><?=pixora_e($intel['heading'])?></span><span class="dim"><?=pixora_e(pixora_elapsed_after_send($e,$pixels))?></span></div><div class="intel-geo"><?=pixora_e($intel['location'])?></div><div class="intel-geohint"><?=pixora_e($intel['geo_label'] ?? ($intel['trust']==='masked' ? 'Google masks the original IP location' : 'Network source only · recipient location unverified'))?></div><?php if (!empty($intel['device_hint'])): ?><div class="intel-sub">Reported: <?=pixora_e($intel['device_hint'])?></div><?php endif; ?><details><summary>Why? · Technical details</summary><div class="detailtext"><strong>Meaning:</strong> <?=pixora_e($intel['note'])?><br><strong>Recorded IP:</strong> <code><?=pixora_e($e['ip'])?></code><br><?php if (!empty($intel['network'])): ?><strong>Network operator:</strong> <?=pixora_e($intel['network'])?><br><?php endif; ?><?php if (!empty($intel['region'])): ?><strong>Approx. IP region:</strong> <?=pixora_e($intel['region'])?><br><?php endif; ?><strong>Raw User-Agent:</strong> <code><?=pixora_e($e['ua'])?></code><br><span class="muted">A User-Agent can be inaccurate or spoofed. IP locations are approximate, and Gmail/Apple privacy proxies may hide the reader.</span></div></details></div>
 <div class="activitybuttons">
 <?php if ($e['class']==='self'): ?>
 <form method="post"><?=$postedView?><input type="hidden" name="csrf" value="<?=pixora_e($csrf)?>"><input type="hidden" name="action" value="unexclude"><input type="hidden" name="pixel_id" value="<?=pixora_e($pid)?>"><input type="hidden" name="event_id" value="<?=pixora_e($e['event_id'])?>"><button type="submit">Undo self-mark</button></form>
 <?php else: ?>
 <form method="post"><?=$postedView?><input type="hidden" name="csrf" value="<?=pixora_e($csrf)?>"><input type="hidden" name="action" value="exclude"><input type="hidden" name="pixel_id" value="<?=pixora_e($pid)?>"><input type="hidden" name="event_id" value="<?=pixora_e($e['event_id'])?>"><button type="submit">Mark as mine</button></form>
 <?php endif; ?>
 <form method="post" onsubmit="return confirm('Delete this recorded request? A private backup will be created first.');"><?=$postedView?><input type="hidden" name="csrf" value="<?=pixora_e($csrf)?>"><input type="hidden" name="action" value="delete_one"><input type="hidden" name="pixel_id" value="<?=pixora_e($pid)?>"><input type="hidden" name="event_id" value="<?=pixora_e($e['event_id'])?>"><button type="submit" class="danger">Delete</button></form>
 </div></article>
 <?php endforeach; ?>
 </div>
 <?php endif; ?>
 <?php if ($activityPages>1): ?><div class="paging"><span class="note">Page <?=$activityPage?> of <?=$activityPages?> · <?=$activityTotal?> requests</span><div class="actions">
 <?php if ($activityPage>1): ?><a href="<?=pixora_e($viewLink(['tab'=>'activity','page'=>$activityPage-1]))?>">← Previous</a><?php endif; ?>
 <?php if ($activityPage<$activityPages): ?><a href="<?=pixora_e($viewLink(['tab'=>'activity','page'=>$activityPage+1]))?>">Next →</a><?php endif; ?>
 </div></div><?php endif; ?>
</section>
<?php else: ?>
<section class="locationpage" aria-label="IP location overview">
 <div class="insight-header"><div><h2 style="margin:0">IP location overview</h2><p class="note" style="margin:4px 0 0">After-send image requests only · date/search filters apply · IP locations are not confirmed human locations.</p></div><a class="pill" href="<?=pixora_e($viewLink(['tab'=>'activity','state'=>'all','page'=>null]))?>">Open request timeline →</a></div>
 <p class="activitynote"><strong>Neutral, not guessed:</strong> if an IP lookup returns Lahore, the dashboard shows <strong>Lahore, Pakistan</strong>. If it only returns Pakistan, it shows <strong>Pakistan</strong>. Gmail images fetched through Google show <strong>Location hidden</strong>. We never infer who opened a message based on country.</p>
 <div class="insight-metrics">
 <div class="insight-card"><div class="head">Requests with IP location</div><div class="big"><?=$geoSummary['known']?></div><div class="foot"><?=count($geoSummary['unique_ips'])?> distinct public IPs · not people</div></div>
 <div class="insight-card"><div class="head">Gmail proxy · hidden</div><div class="big"><?=$geoSummary['masked']?></div><div class="foot">Google masks the original location</div></div>
 <div class="insight-card"><div class="head">Location unavailable / pending</div><div class="big"><?=$geoSummary['pending']?></div><div class="foot">Unknown, unlooked-up, or provider traffic</div></div>
 <div class="insight-card"><div class="head">IP countries identified</div><div class="big"><?=count($geoSummary['countries'])?></div><div class="foot">Network locations only</div></div>
 </div>
 <div class="insight-grid">
  <div class="insight-block"><h3>Countries</h3><p class="insight-note">Counts are image requests from IP networks in each country, not client opens.</p>
   <?php if (empty($geoSummary['countries'])): ?><div class="empty">No IP countries identified yet. Gmail proxy requests cannot reveal the reader's country.</div><?php else: ?>
   <?php foreach (array_slice($geoSummary['countries'],0,30,true) as $code=>$row): ?>
    <div class="insight-row"><div class="insight-place"><?=pixora_e($row['country'])?><small><?=count($row['ips'])?> unique IP<?=count($row['ips'])===1?'':'s'?></small></div><span class="insight-count"><?=$row['requests']?></span><a href="<?=pixora_e($viewLink(['tab'=>'activity','state'=>'possible','country'=>$code,'area'=>null,'page'=>null]))?>">View requests</a></div>
   <?php endforeach; ?><?php endif; ?>
  </div>
  <div class="insight-block"><h3>Cities / areas</h3><p class="insight-note">Approximate city-level IP mapping; city may differ from the actual visitor's city.</p>
   <?php if (empty($geoSummary['cities'])): ?><div class="empty">No cities identified yet. Country-only results are still useful.</div><?php else: ?>
   <?php foreach (array_slice($geoSummary['cities'],0,30,true) as $code=>$row): ?>
    <div class="insight-row"><div class="insight-place"><?=pixora_e($row['city'].', '.$row['country'])?><small><?=count($row['ips'])?> unique IP<?=count($row['ips'])===1?'':'s'?></small></div><span class="insight-count"><?=$row['requests']?></span><a href="<?=pixora_e($viewLink(['tab'=>'activity','state'=>'possible','country'=>$row['code'],'area'=>$code,'page'=>null]))?>">View requests</a></div>
   <?php endforeach; ?><?php endif; ?>
  </div>
 </div>
 <div class="activitynote"><strong>Lookups:</strong> <?=$geoSeenLatest !== '' ? 'Last successful IP mapping: '.pixora_e($geoSeenLatest).' PKT.' : 'No successful IP location lookup recorded yet.'?> The optional <code>geo-cron.php</code> job enriches non-proxy public IPs from all recorded requests (including draft previews) using a third-party provider, then caches results privately. <strong>No live location lookup runs when you open this dashboard.</strong></div>
</section>
<?php endif; ?>
</div>
<p class="note">Private IP-location cache is stored outside public_html. Automatic lookups are optional and require the separate CLI geo-cron job; it may transmit logged public IPs from both sent and unsent activity to the geolocation provider. Geo-IP estimates describe the requesting network, not a reader or an address. Tracking and sharing IPs with a lookup provider require appropriate privacy and marketing compliance.</p>
</div><script>async function pixoraCopy(txt,btn){try{await navigator.clipboard.writeText(txt);let before=btn.textContent;btn.textContent='Copied ✓';btn.classList.add('copyok');setTimeout(()=>{btn.textContent=before;btn.classList.remove('copyok')},1800)}catch(e){alert('Copy failed. Select and copy the URL manually.')}}</script></body></html>
