<?php
// One-time Gmail OAuth setup (read-only). Requires private dashboard login to start.
declare(strict_types=1);
require __DIR__ . '/gmail-alert-lib.php';
require_once __DIR__ . '/secret-lib.php';
@ini_set('display_errors', '0');
header('Cache-Control: private, no-store, max-age=0');
header('Referrer-Policy: no-referrer');
header('X-Content-Type-Options: nosniff');
header('X-Frame-Options: DENY');
header("Content-Security-Policy: default-src 'none'; base-uri 'none'; form-action 'self'; frame-ancestors 'none'; style-src 'self' 'unsafe-inline'");

// OAuth redirect from Google: validate a single-use state kept OUTSIDE the web root.
// Cannot rely on the Strict SameSite dashboard cookie on a cross-site callback.
if (isset($_GET['code']) || isset($_GET['error'])) {
    $state = (string)($_GET['state'] ?? '');
    $valid = false;
    if ($state !== '' && strlen($state) <= 128) {
        pixora_change_json('gmail_oauth_pending.json', static function(array $pending) use ($state, &$valid): array {
            if (!empty($pending['hash']) && !empty($pending['expires_at'])
                && (int)$pending['expires_at'] >= time()
                && hash_equals((string)$pending['hash'], hash('sha256', $state))) {
                $valid = true;
                return []; // consume only a valid state; invalid requests must not disrupt setup
            }
            return $pending;
        });
    }
    if (!$valid) { http_response_code(403); exit('Invalid or expired Google authorization. Return to the tracker and try again.'); }
    if (isset($_GET['error'])) { header('Location: gmail.php?result=cancelled', true, 303); exit; }
    try {
        $client = pixora_secret_read('gmail_client.json');
        if (empty($client['client_id']) || empty($client['client_secret'])) throw new RuntimeException('Google client configuration missing.');
        $res = pixora_gmail_http('https://oauth2.googleapis.com/token', [
            'client_id'=>(string)$client['client_id'], 'client_secret'=>(string)$client['client_secret'],
            'code'=>(string)$_GET['code'], 'grant_type'=>'authorization_code', 'redirect_uri'=>PIXORA_GMAIL_REDIRECT,
        ]);
        if (empty($res['refresh_token']) || empty($res['access_token'])) {
            throw new RuntimeException('Google did not issue an offline refresh token. Reconnect using the Connect button.');
        }
        $profile = pixora_gmail_http('https://gmail.googleapis.com/gmail/v1/users/me/profile', null, (string)$res['access_token']);
        $email = (string)($profile['emailAddress'] ?? '');
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) throw new RuntimeException('Cannot verify the connected Gmail account.');
        $old = pixora_secret_read('gmail_auth.json');
        if (!pixora_secret_change('gmail_auth.json', static function(array $unused) use ($res, $email): array {
            return ['email'=>$email, 'refresh_token'=>(string)$res['refresh_token'],
                'access_token'=>(string)$res['access_token'], 'expires_at'=>time()+(int)($res['expires_in']??3600),
                'connected_at'=>date('Y-m-d H:i:s')];
        })) throw new RuntimeException('Could not safely store Gmail authorization.');
        if (($old['email'] ?? '') !== $email) pixora_change_json('gmail_seen.json', static fn(array $d): array => []);
        pixora_gmail_set_status(['status'=>'connected', 'last_error'=>'']);
        header('Location: gmail.php?result=connected', true, 303); exit;
    } catch (Throwable $e) {
        pixora_gmail_set_status(['status'=>'error', 'last_error'=>substr($e->getMessage(),0,250)]);
        header('Location: gmail.php?result=error', true, 303); exit;
    }
}

$secure = (!empty($_SERVER['HTTPS']) && $_SERVER['HTTPS'] !== 'off') || (($_SERVER['HTTP_X_FORWARDED_PROTO']??'') === 'https');
ini_set('session.use_strict_mode', '1');
session_name('PIXORA_ADMIN');
session_set_cookie_params(['lifetime'=>0,'path'=>'/px/','secure'=>$secure,'httponly'=>true,'samesite'=>'Strict']);
session_start();
if (empty($_SESSION['authenticated'])) { header('Location: stats.php', true, 303); exit; }
if (empty($_SESSION['csrf'])) $_SESSION['csrf']=bin2hex(random_bytes(20));
$csrf = $_SESSION['csrf'];
// Clicking a normal link is more robust than submitting the OAuth-start POST
// on hosting configurations that interfere with POST redirects.
if (empty($_SESSION['gmail_connect_nonce'])) {
    $_SESSION['gmail_connect_nonce'] = bin2hex(random_bytes(18));
}
function pixora_start_gmail_authorization(): void {
    $client = pixora_secret_read('gmail_client.json');
    if (empty($client['client_id']) || empty($client['client_secret'])) {
        throw new RuntimeException('Save your Google Client ID and Secret first.');
    }
    $state = bin2hex(random_bytes(24));
    if (!pixora_change_json('gmail_oauth_pending.json', static fn(array $unused): array => [
        'hash'=>hash('sha256', $state), 'expires_at'=>time()+600
    ])) throw new RuntimeException('Could not save the authorization request. Check private storage permissions.');
    $url = 'https://accounts.google.com/o/oauth2/v2/auth?' . http_build_query([
        'client_id'=>$client['client_id'],
        'redirect_uri'=>PIXORA_GMAIL_REDIRECT,
        'response_type'=>'code',
        'scope'=>PIXORA_GMAIL_SCOPE,
        'access_type'=>'offline',
        'prompt'=>'consent',
        'include_granted_scopes'=>'false',
        'state'=>$state,
    ], '', '&', PHP_QUERY_RFC3986);
    header('Location: ' . $url, true, 302);
    exit;
}
$error = '';
if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && isset($_GET['start_connect'])) {
    try {
        $provided = (string)$_GET['start_connect'];
        if (!hash_equals((string)$_SESSION['gmail_connect_nonce'], $provided)) {
            throw new RuntimeException('This connect link expired. Refresh this page and click Connect again.');
        }
        unset($_SESSION['gmail_connect_nonce']);
        pixora_start_gmail_authorization();
    } catch (Throwable $e) { $error = $e->getMessage(); }
}

if (($_SERVER['REQUEST_METHOD']??'GET')==='POST') {
    if (!hash_equals($csrf, (string)($_POST['csrf'] ?? ''))) { http_response_code(403); $error='Refresh and retry (security token expired).'; }
    else {
        $action = (string)($_POST['action'] ?? '');
        try {
            if ($action === 'save_client') {
                $id=trim((string)($_POST['client_id']??''));
                $secret=trim((string)($_POST['client_secret']??''));
                if (strlen($id)>250 || !preg_match('/^[A-Za-z0-9._-]+\.apps\.googleusercontent\.com$/D',$id)) throw new RuntimeException('Enter your Web Application OAuth Client ID ending in .apps.googleusercontent.com.');
                if (strlen($secret)<10 || strlen($secret)>250 || preg_match('/[\r\n]/',$secret)) throw new RuntimeException('Enter a valid Google OAuth client secret.');
                if (!pixora_secret_change('gmail_client.json', static fn(array $unused): array => ['client_id'=>$id,'client_secret'=>$secret])) throw new RuntimeException('Unable to save private Google credentials.');
                header('Location: gmail.php?result=saved', true, 303); exit;
            }
            if ($action === 'test_alert') {
                $ok = pixora_alert_test_email();
                header('Location: gmail.php?result=' . ($ok ? 'test_accepted' : 'test_failed'), true, 303); exit;
            }
            if ($action === 'disconnect') {
                // Remove local access. For complete revocation use Google Account > Third-party access.
                if (!pixora_secret_change('gmail_auth.json', static fn(array $unused): array => [])) throw new RuntimeException('Could not clear local token.');
                header('Location: gmail.php?result=disconnected', true, 303); exit;
            }
            if ($action === 'sync_now') {
                $result=pixora_gmail_sync();
                header('Location: gmail.php?result=sync', true, 303); exit;
            }
            throw new RuntimeException('Unknown action.');
        } catch (Throwable $e) { $error=$e->getMessage(); }
    }
}
$client=pixora_secret_read('gmail_client.json');
$auth=pixora_secret_read('gmail_auth.json');
$status=pixora_read_json('gmail_sync.json');
$alertStatus=pixora_read_json('gmail_alert_state.json');
$alertTest=pixora_read_json('gmail_alert_test.json');
$connected=pixora_gmail_connected();
$result=(string)($_GET['result']??'');
?><!doctype html><html lang="en"><head><meta charset="utf-8"><meta name="viewport" content="width=device-width,initial-scale=1"><title>Pixora · Gmail Auto Sync</title><style>
*{box-sizing:border-box}body{background:#07111f;color:#eaf3ff;font:14px/1.6 system-ui,-apple-system,Segoe UI,sans-serif;margin:0;padding:24px}.wrap{max-width:780px;margin:auto}h1{font-size:28px;margin:12px 0}h2{font-size:18px;margin:0 0 10px}a{color:#40c3ff}p,li{color:#a8bbd4}.panel{border:1px solid #253c59;background:#111f33;border-radius:15px;padding:22px;margin:15px 0}label{display:block;font-size:12px;color:#bbd0ea;margin:12px 0 5px}input{display:block;background:#071526;border:1px solid #3c5779;color:white;font:inherit;border-radius:9px;padding:11px;width:100%}button{background:#37bcfa;color:#03101e;border:0;padding:11px 15px;border-radius:9px;font-weight:750;cursor:pointer;margin-top:13px}.danger{background:#40212c;color:#ffc4c4;border:1px solid #7c4955}.info{color:#89e9bc}.note{font-size:12px;color:#91a8c7}.warn{background:#402923;color:#ffd9b5;border:1px solid #87604a;padding:12px;border-radius:9px}.ok{background:#153c32;color:#b0ffe0;padding:12px;border:1px solid #2e7358;border-radius:9px}.code{background:#061324;color:#9bd7ff;border:1px solid #304866;border-radius:9px;padding:12px;word-wrap:break-word;font-family:monospace}.row{display:flex;align-items:center;gap:14px;flex-wrap:wrap}.row form{margin:0}a.oauth-button{display:inline-block;background:#37bcfa;color:#03101e;text-decoration:none;padding:11px 15px;border-radius:9px;font-weight:750;margin-top:13px}a.oauth-button:hover{background:#78d5ff}strong{color:#f0f7ff}</style><link rel="stylesheet" href="dashboard.css?v=2"></head><body><div class="wrap">
<p><a href="stats.php">← Back to tracker dashboard</a></p><h1>Gmail automatic send detection</h1>
<p>Connect the Gmail account you use to schedule your Muse-generated emails. The sync checks <strong>Sent mail only</strong>, finds your unique <code>t.php?id=...</code> pixel in the message, and records the actual Gmail send timestamp. No sending permissions are requested.</p>
<?php if($error):?><div class="warn"><?=pixora_e($error)?></div><?php endif;?>
<?php if($result==='connected'):?><div class="ok">Google account connected. Set up Hostinger's cron once, then send times will sync automatically.</div><?php elseif($result==='saved'):?><div class="ok">Google credentials saved securely outside public_html.</div><?php elseif($result==='sync'):?><div class="ok">Manual test finished. Check the sync status below.</div><?php elseif($result==='error'):?><div class="warn">Connection failed: <?=pixora_e((string)($status['last_error']??'Unknown error'))?></div><?php elseif($result==='disconnected'):?><div class="warn">Gmail disconnected. Automatic send detection has stopped.</div><?php elseif($result==='test_accepted'):?><div class="ok">Test alert handed to the server mail system. Check Gmail inbox and spam; delivery is not guaranteed until it arrives.</div><?php elseif($result==='test_failed'):?><div class="warn">Test email was not accepted by the server mail system. PHP mail may need SMTP setup.</div><?php elseif($result==='cancelled'):?><div class="warn">Google authorization cancelled. No connection was made.</div><?php endif;?>
<div class="panel"><h2>Connection status</h2><?php if($connected):?><p class="info">Connected: <strong><?=pixora_e((string)($auth['email']??''))?></strong></p><div class="row"><form method="post"><input type="hidden" name="csrf" value="<?=pixora_e($csrf)?>"><input type="hidden" name="action" value="sync_now"><button>Run test sync now</button></form><form method="post" onsubmit="return confirm('Stop Gmail auto-sync and delete its stored authorization?');"><input type="hidden" name="csrf" value="<?=pixora_e($csrf)?>"><input type="hidden" name="action" value="disconnect"><button class="danger">Disconnect</button></form></div><?php else:?><p>Not connected. Until Gmail is connected, new pixels remain unconfirmed.</p><?php endif;?><p class="note">Last successful check: <?=pixora_e((string)($status['last_success']??'None yet'))?> PKT. Last status: <?=pixora_e((string)($status['status']??'Never run'))?>.</p><?php if(!empty($status['last_error'])):?><div class="warn">Last error: <?=pixora_e((string)$status['last_error'])?></div><?php endif;?></div>
<div class="panel"><h2>One-time Google setup</h2><ol><li>Open <a href="https://console.cloud.google.com/" rel="noreferrer">Google Cloud Console</a>; create/select a project and enable <strong>Gmail API</strong>.</li><li>Go to <strong>Google Auth Platform</strong>, configure your app and add your Gmail account as a test user if prompted.</li><li>Create an OAuth Client with application type <strong>Web application</strong>.</li><li>Add the following EXACT <strong>Authorized redirect URI</strong>:</li></ol><div class="code"><?=pixora_e(PIXORA_GMAIL_REDIRECT)?></div><form method="post"><input type="hidden" name="csrf" value="<?=pixora_e($csrf)?>"><input type="hidden" name="action" value="save_client"><label>OAuth Client ID</label><input name="client_id" value="<?=pixora_e((string)($client['client_id']??''))?>" autocomplete="off" required><label>OAuth Client Secret (stored privately; not redisplayed)</label><input type="password" name="client_secret" autocomplete="off" required><button>Save Google credentials</button></form>
<?php if(!empty($client['client_id'])):?><div style="margin-top:10px"><a class="oauth-button" href="gmail.php?start_connect=<?=pixora_e((string)$_SESSION['gmail_connect_nonce'])?>">Connect Gmail (read-only) →</a><p class="note">Opens Google's permission screen in this tab. If you see an error, it will be displayed above.</p></div><?php endif;?><p class="note">This uses the restricted Gmail read-only OAuth scope. Depending on Google's app settings, verification may be required. External apps left in Testing mode have refresh tokens that generally expire after 7 days; for sustained automatic syncing, this requires a compliant long-lived production authorization.</p></div>
<div class="panel"><h2>One-time Hostinger cron</h2><p>Hostinger hPanel → Websites → Dashboard → <strong>Cron Jobs</strong> → PHP job. Point it to the full filesystem path of:</p><div class="code">public_html/px/gmail-cron.php</div><p>Run every <strong>5 minutes</strong> (or 15 if that's the minimum allowed by your hosting). It must execute using the PHP CLI; do not use a public URL. The script refuses web requests and only sends notification emails if the monitoring feature detects a problem or recovery.</p><p class="note">Hostinger's cron schedule uses UTC, but the tracker displays send times in PKT automatically.</p></div>
<div class="panel"><h2>Automatic sync failure alerts</h2>
<p>This monitor emails <strong><ALERT_EMAIL></strong> if Gmail authorization fails, sync stops, or the last successful check is more than 20 minutes old. It also sends a recovery notice when sync resumes.</p>
<p class="note">Last alert check: <?=pixora_e(!empty($alertStatus['last_checked_at']) ? date('Y-m-d H:i:s',(int)$alertStatus['last_checked_at']).' PKT' : 'Never')?>.
Observed: <?=pixora_e((string)($alertStatus['observed_kind']??'Not yet checked'))?>.
Last alert accepted by PHP: <?=pixora_e(!empty($alertStatus['last_alert_at']) ? date('Y-m-d H:i:s',(int)$alertStatus['last_alert_at']).' PKT' : 'None')?>.</p>
<form method="post"><input type="hidden" name="csrf" value="<?=pixora_e($csrf)?>"><input type="hidden" name="action" value="test_alert"><button type="submit">Send a test alert to Gmail</button></form>
<?php if (!empty($alertTest['time'])): ?><p class="note">Latest test: <?=pixora_e((string)$alertTest['time'])?> PKT · Server accepted: <?=!empty($alertTest['accepted_by_php_mail'])?'Yes':'No'?>.</p><?php endif; ?>
<p class="note">Hostinger PHP mail may be filtered or blocked. A successful test means PHP accepted the message, not that Gmail delivered it. Confirm receipt (including Spam) before relying on notifications.</p>
<p>Set up one additional <strong>PHP cron every 10 minutes</strong> in Hostinger, pointing to:</p><div class="code">public_html/px/gmail-alert-cron.php</div>
<p class="note">This independent watcher can detect a stopped Gmail sync cron. It cannot alert you if all hosting cron jobs or the entire server stop; use an external uptime monitor for that case.</p>
</div>
<div class="panel"><h2>What stays manual?</h2><p>Only scheduling emails using Gmail's own Schedule send (as you requested), plus this one-time Gmail/Hostinger connection. You may optionally mark accidental self-opens; Gmail proxy caching still prevents perfect human-open identification. Reconnection may be needed if Google revokes or expires authorization.</p></div>
</div></body></html>
