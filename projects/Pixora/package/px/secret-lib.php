<?php
// Pixora pixel tracker — secret storage helper.
// Encrypts token JSON files at rest (gmail_auth.json, gmail_client.json).
// Dual-read: plaintext JSON written before this helper existed is still
// accepted; every new write is encrypted. Key lives in a separate
// owner-only file in the private folder, never in the JSON itself.
if (realpath((string)($_SERVER['SCRIPT_FILENAME'] ?? '')) === __FILE__) {
    http_response_code(403);
    exit;
}
require_once __DIR__ . '/lib.php';

function pixora_secret_key(): ?string
{
    $path = pixora_path('secret.key');
    if (is_file($path)) {
        $raw = @file_get_contents($path);
        if (is_string($raw)) {
            $key = base64_decode(trim($raw), true);
            if (is_string($key) && strlen($key) === 32) {
                return $key;
            }
        }
        return null;
    }
    try {
        $key = random_bytes(32);
    } catch (Throwable $e) {
        return null;
    }
    $fh = @fopen($path, 'x');
    if ($fh === false) {
        // Another process created it first — read theirs.
        for ($i = 0; $i < 5; $i++) {
            $raw = @file_get_contents($path);
            if (is_string($raw) && trim($raw) !== '') {
                $existing = base64_decode(trim($raw), true);
                if (is_string($existing) && strlen($existing) === 32) {
                    return $existing;
                }
            }
            usleep(100000);
        }
        return null;
    }
    fwrite($fh, base64_encode($key) . "\n");
    fflush($fh);
    fclose($fh);
    @chmod($path, 0600);
    return $key;
}

function pixora_secret_encrypt(array $data): ?array
{
    $key = pixora_secret_key();
    if ($key === null) {
        return null;
    }
    $plain = json_encode($data);
    if (!is_string($plain)) {
        return null;
    }
    if (function_exists('sodium_crypto_secretbox')) {
        try {
            $nonce = random_bytes(SODIUM_CRYPTO_SECRETBOX_NONCEBYTES);
        } catch (Throwable $e) {
            return null;
        }
        $ct = sodium_crypto_secretbox($plain, $nonce, $key);
        return [
            '_pixora_enc' => 1,
            'alg' => 'sodium',
            'nonce' => base64_encode($nonce),
            'ct' => base64_encode($ct),
        ];
    }
    if (function_exists('openssl_encrypt')) {
        try {
            $iv = random_bytes(12);
        } catch (Throwable $e) {
            return null;
        }
        $tag = '';
        $ct = openssl_encrypt($plain, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $iv, $tag);
        if (!is_string($ct)) {
            return null;
        }
        return [
            '_pixora_enc' => 1,
            'alg' => 'aes-256-gcm',
            'nonce' => base64_encode($iv),
            'tag' => base64_encode($tag),
            'ct' => base64_encode($ct),
        ];
    }
    return null;
}

function pixora_secret_decrypt(array $envelope): ?array
{
    $key = pixora_secret_key();
    if ($key === null) {
        return null;
    }
    $nonce = base64_decode((string)($envelope['nonce'] ?? ''), true);
    $ct = base64_decode((string)($envelope['ct'] ?? ''), true);
    if (!is_string($nonce) || !is_string($ct)) {
        return null;
    }
    $plain = null;
    if (($envelope['alg'] ?? '') === 'sodium' && function_exists('sodium_crypto_secretbox_open')) {
        $plain = sodium_crypto_secretbox_open($ct, $nonce, $key);
    } elseif (($envelope['alg'] ?? '') === 'aes-256-gcm' && function_exists('openssl_decrypt')) {
        $tag = base64_decode((string)($envelope['tag'] ?? ''), true);
        if (!is_string($tag)) {
            return null;
        }
        $plain = openssl_decrypt($ct, 'aes-256-gcm', $key, OPENSSL_RAW_DATA, $nonce, $tag);
    }
    if (!is_string($plain)) {
        return null;
    }
    $data = json_decode($plain, true);
    return is_array($data) ? $data : null;
}

function pixora_secret_read(string $file): array
{
    $raw = pixora_read_json($file);
    if (empty($raw['_pixora_enc'])) {
        return $raw;
    }
    $data = pixora_secret_decrypt($raw);
    return is_array($data) ? $data : [];
}

function pixora_secret_change(string $file, callable $mutator): bool
{
    $path = pixora_path($file);
    $fh = @fopen($path, 'c+');
    if ($fh === false) {
        return false;
    }
    if (!flock($fh, LOCK_EX)) {
        fclose($fh);
        return false;
    }
    $contents = stream_get_contents($fh);
    $raw = is_string($contents) && trim($contents) !== ''
        ? json_decode($contents, true)
        : [];
    if (!is_array($raw)) {
        $raw = [];
    }
    if (!empty($raw['_pixora_enc'])) {
        $current = pixora_secret_decrypt($raw);
        if (!is_array($current)) {
            // Never overwrite tokens we cannot decrypt.
            flock($fh, LOCK_UN);
            fclose($fh);
            return false;
        }
    } else {
        $current = $raw;
    }
    $next = $mutator($current);
    if (!is_array($next)) {
        flock($fh, LOCK_UN);
        fclose($fh);
        return false;
    }
    $envelope = pixora_secret_encrypt($next);
    if (!is_array($envelope)) {
        flock($fh, LOCK_UN);
        fclose($fh);
        return false;
    }
    $json = json_encode($envelope);
    if (!is_string($json)) {
        flock($fh, LOCK_UN);
        fclose($fh);
        return false;
    }
    rewind($fh);
    ftruncate($fh, 0);
    fwrite($fh, $json);
    fflush($fh);
    flock($fh, LOCK_UN);
    fclose($fh);
    @chmod($path, 0600);
    return true;
}
