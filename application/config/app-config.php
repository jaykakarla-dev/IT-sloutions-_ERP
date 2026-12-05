<?php

defined('BASEPATH') or exit('No direct script access allowed');

/*
 * --------------------------------------------------------------------------
 * Environment-aware application configuration
 * --------------------------------------------------------------------------
 * Values are read from environment variables when present (e.g. set in
 * Dokploy / Docker), and fall back to safe local-development defaults so the
 * app keeps running out of the box on a local XAMPP setup.
 *
 * NEVER hardcode production secrets in this file. Set them as environment
 * variables in your deployment platform instead.
 */

if (!function_exists('fnva_env')) {
    /**
     * Read an environment variable with a fallback, normalizing "true"/"false".
     *
     * @param string $key
     * @param mixed  $default
     * @return mixed
     */
    function fnva_env($key, $default = null)
    {
        $val = getenv($key);
        if ($val === false || $val === '') {
            return $default;
        }
        $lower = strtolower(trim($val));
        if ($lower === 'true') {
            return true;
        }
        if ($lower === 'false') {
            return false;
        }
        return $val;
    }
}

/*
 * Base Site URL - WITH a trailing slash, e.g. https://sales.falconova.com/
 */
define('APP_BASE_URL', fnva_env('APP_BASE_URL', 'http://localhost:8000/'));

/*
 * Encryption Key
 * IMPORTANT: Must stay consistent for the lifetime of an installation,
 * otherwise previously encrypted data becomes unreadable. Override it in
 * production via the APP_ENC_KEY environment variable.
 */
$encryptionKey = fnva_env('APP_ENC_KEY', '');
if (!is_string($encryptionKey) || strlen($encryptionKey) < 32) {
    throw new RuntimeException('Set APP_ENC_KEY to a persistent secret of at least 32 characters.');
}
define('APP_ENC_KEY', $encryptionKey);

/*
 * Database credentials
 */
define('APP_DB_HOSTNAME', fnva_env('APP_DB_HOSTNAME', 'localhost'));
define('APP_DB_USERNAME', fnva_env('APP_DB_USERNAME', 'root'));
define('APP_DB_PASSWORD', fnva_env('APP_DB_PASSWORD', ''));
define('APP_DB_NAME', fnva_env('APP_DB_NAME', 'sales_falconova'));

/*
 * @since 2.3.0 Database charset / collation
 */
define('APP_DB_CHARSET', fnva_env('APP_DB_CHARSET', 'utf8mb4'));
define('APP_DB_COLLATION', fnva_env('APP_DB_COLLATION', 'utf8mb4_unicode_ci'));
// Retaining every SQL statement increases memory on query-heavy CRM pages.
// Keep it off in production; enable temporarily only when profiling.
define('APP_DB_SAVE_QUERIES', fnva_env('APP_DB_SAVE_QUERIES', ENVIRONMENT !== 'production'));

/*
 * Session handler.
 * Use "files" (default) or "database". For "files" the save path must be
 * writable by the web server.
 */
define('SESS_DRIVER', fnva_env('SESS_DRIVER', 'files'));
define('SESS_SAVE_PATH', fnva_env('SESS_SAVE_PATH', __DIR__ . '/../../temp/sessions'));
define('APP_SESSION_COOKIE_SAME_SITE', fnva_env('APP_SESSION_COOKIE_SAME_SITE', 'Lax'));

/*
 * Enables CSRF Protection
 */
define('APP_CSRF_PROTECTION', fnva_env('APP_CSRF_PROTECTION', true));

/*
 * --------------------------------------------------------------------------
 * Advanced security hardening
 * --------------------------------------------------------------------------
 * All flags below are safe to toggle via environment variables. They default
 * to secure values and degrade gracefully on local HTTP development.
 */

// Detect HTTPS, including behind a TLS-terminating reverse proxy (Dokploy/Docker).
if (!defined('APP_IS_HTTPS')) {
    $__fnva_is_https = (isset($_SERVER['HTTPS']) && strtolower((string) $_SERVER['HTTPS']) === 'on')
        || (isset($_SERVER['HTTP_X_FORWARDED_PROTO']) && strtolower((string) $_SERVER['HTTP_X_FORWARDED_PROTO']) === 'https')
        || (isset($_SERVER['SERVER_PORT']) && (int) $_SERVER['SERVER_PORT'] === 443);
    define('APP_IS_HTTPS', $__fnva_is_https);
}

// Send hardened HTTP response headers (X-Frame-Options, nosniff, Referrer-Policy, etc.).
define('APP_SECURITY_HEADERS', fnva_env('APP_SECURITY_HEADERS', true));

// Emit HTTP Strict Transport Security. Only ever sent over HTTPS connections.
define('APP_HSTS', fnva_env('APP_HSTS', true));

// Harden cookies: block JavaScript access and require HTTPS in secure contexts.
define('APP_COOKIE_HTTPONLY', fnva_env('APP_COOKIE_HTTPONLY', true));
define('APP_COOKIE_SECURE', fnva_env('APP_COOKIE_SECURE', APP_IS_HTTPS));

// Idle session timeout in MINUTES (0 disables). Users are warned before expiry
// and are automatically signed out after this period of inactivity.
define('APP_SESSION_IDLE_TIMEOUT', (int) fnva_env('APP_SESSION_IDLE_TIMEOUT', 30));

// How many SECONDS before idle expiry the "still there?" warning is shown.
define('APP_SESSION_IDLE_WARN', (int) fnva_env('APP_SESSION_IDLE_WARN', 60));
