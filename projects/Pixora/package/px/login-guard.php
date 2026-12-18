<?php
// Pixora pixel tracker — per-IP dashboard login guard.
// Second layer on top of the existing session lockout in stats.php:
// 5 failed logins from one IP block that IP for 15 minutes, even with
// cleared cookies. IPs are stored hashed, never raw.
if (realpath((string)($_SERVER['SCRIPT_FILENAME'] ?? '')) === __FILE__) {
    http_response_code(403);
    exit;
}
require_once __DIR__ . '/lib.php';

function pixora_login_guard_key(): string
{
    $ip = (string)($_SERVER['REMOTE_ADDR'] ?? '');
    if ($ip === '') {
        return '';
    }
    return hash('sha256', $ip);
}

function pixora_login_guard_blocked(): bool
{
    $key = pixora_login_guard_key();
    if ($key === '') {
        return false;
    }
    $all = pixora_read_json('login_attempts.json');
    $rec = $all[$key] ?? null;
    if (!is_array($rec)) {
        return false;
    }
    return (int)($rec['blocked_until'] ?? 0) > time();
}

function pixora_login_guard_prune(array $all, int $now): array
{
    foreach ($all as $k => $rec) {
        if (!is_array($rec)) {
            unset($all[$k]);
            continue;
        }
        $blockedUntil = (int)($rec['blocked_until'] ?? 0);
        $last = (int)($rec['last'] ?? 0);
        if ($blockedUntil <= $now && $last > 0 && $last < $now - 86400) {
            unset($all[$k]);
        }
    }
    return $all;
}

function pixora_login_guard_record_failure(): void
{
    $key = pixora_login_guard_key();
    if ($key === '') {
        return;
    }
    $now = time();
    pixora_change_json('login_attempts.json', static function (array $all) use ($key, $now): array {
        $all = pixora_login_guard_prune($all, $now);
        $rec = is_array($all[$key] ?? null) ? $all[$key] : ['count' => 0, 'blocked_until' => 0, 'last' => 0];
        $count = (int)($rec['count'] ?? 0) + 1;
        $blockedUntil = (int)($rec['blocked_until'] ?? 0);
        if ($count >= 5) {
            $blockedUntil = $now + 900;
            $count = 0;
        }
        $all[$key] = ['count' => $count, 'blocked_until' => $blockedUntil, 'last' => $now];
        return $all;
    });
    @chmod(pixora_path('login_attempts.json'), 0600);
}

function pixora_login_guard_record_success(): void
{
    $key = pixora_login_guard_key();
    if ($key === '') {
        return;
    }
    pixora_change_json('login_attempts.json', static function (array $all) use ($key): array {
        unset($all[$key]);
        return $all;
    });
    @chmod(pixora_path('login_attempts.json'), 0600);
}
