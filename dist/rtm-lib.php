<?php
// rtm-lib.php — shared helpers for contact.php and download.php.
//
// Holds no secrets. The Turnstile secret lives above the web root in
// rtm-private/turnstile-secret.key (or the TURNSTILE_SECRET_KEY env var).
// Direct HTTP access to this file is denied in .htaccess.

declare(strict_types=1);

// Frontend hostnames siteverify may report. www 301s to the bare domain.
// Never add localhost here: this file ships to production.
const RTM_TURNSTILE_HOSTNAMES = ['rtmtravel.co.za'];

/**
 * Same directory download.php writes its lead CSV and signing key to:
 * rtm-private next to public_html, with a deny-all .htaccess as a backstop.
 */
function rtm_private_dir(): string
{
    static $resolved = null;
    if ($resolved !== null) {
        return $resolved;
    }
    $candidates = [
        dirname($_SERVER['DOCUMENT_ROOT'] ?? __DIR__) . '/rtm-private',
        dirname(__DIR__) . '/rtm-private',
        __DIR__ . '/rtm-private',
    ];
    foreach ($candidates as $dir) {
        if (is_dir($dir) || @mkdir($dir, 0700, true)) {
            if (is_writable($dir)) {
                $deny = $dir . '/.htaccess';
                if (!file_exists($deny)) {
                    @file_put_contents($deny, "Require all denied\n", LOCK_EX);
                }
                return $resolved = $dir;
            }
        }
    }
    return $resolved = sys_get_temp_dir();
}

/** Strip tags and every CR/LF/tab, so a value can never add mail headers. */
function rtm_clean_line($value): string
{
    return trim((string) preg_replace('/[\r\n\t]+/', ' ', strip_tags((string) $value)));
}

function rtm_turnstile_secret(): string
{
    $env = getenv('TURNSTILE_SECRET_KEY');
    if (is_string($env) && trim($env) !== '') {
        return trim($env);
    }
    $file = rtm_private_dir() . '/turnstile-secret.key';
    if (is_readable($file)) {
        return trim((string) file_get_contents($file));
    }
    return '';
}

/**
 * Canonical siteverify. True only when Cloudflare says success AND the token
 * was issued for $expectedAction on an approved hostname. Fails closed on a
 * missing secret, network error, non-2xx or non-JSON reply.
 */
function rtm_turnstile_verify($token, string $expectedAction): bool
{
    if (!is_string($token) || $token === '' || strlen($token) > 2048) {
        return false;
    }
    $secret = rtm_turnstile_secret();
    if ($secret === '') {
        error_log('rtm-lib.php: Turnstile secret missing; create rtm-private/turnstile-secret.key above public_html');
        return false;
    }

    $body = http_build_query([
        'secret'   => $secret,
        'response' => $token,
        'remoteip' => (string) ($_SERVER['REMOTE_ADDR'] ?? ''),
    ]);
    $url = 'https://challenges.cloudflare.com/turnstile/v0/siteverify';
    $raw = false;
    $status = 0;

    if (function_exists('curl_init')) {
        $ch = curl_init($url);
        curl_setopt_array($ch, [
            CURLOPT_POST           => true,
            CURLOPT_POSTFIELDS     => $body,
            CURLOPT_HTTPHEADER     => ['Content-Type: application/x-www-form-urlencoded'],
            CURLOPT_RETURNTRANSFER => true,
            CURLOPT_TIMEOUT        => 10,
        ]);
        $raw = curl_exec($ch);
        $status = (int) curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
    } else {
        $ctx = stream_context_create(['http' => [
            'method'        => 'POST',
            'header'        => "Content-Type: application/x-www-form-urlencoded\r\n",
            'content'       => $body,
            'timeout'       => 10,
            'ignore_errors' => true,
        ]]);
        $raw = @file_get_contents($url, false, $ctx);
        if (isset($http_response_header[0]) && preg_match('/\s(\d{3})\s/', $http_response_header[0], $m)) {
            $status = (int) $m[1];
        }
    }

    if ($raw === false || $status < 200 || $status >= 300) {
        error_log("rtm-lib.php: siteverify unreachable or HTTP $status");
        return false;
    }
    $result = json_decode((string) $raw, true);
    if (!is_array($result)) {
        return false;
    }
    return ($result['success'] ?? false) === true
        && ($result['action'] ?? '') === $expectedAction
        && in_array($result['hostname'] ?? '', RTM_TURNSTILE_HOSTNAMES, true);
}
