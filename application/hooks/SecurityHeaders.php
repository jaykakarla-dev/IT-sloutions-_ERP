<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Sends hardened HTTP response headers on every web request.
 *
 * Registered as a pre_system hook so the headers apply to the whole
 * application regardless of the controller that handles the request.
 * Header emission is controlled by the APP_SECURITY_HEADERS constant and
 * degrades gracefully on CLI and local HTTP development.
 */
class SecurityHeaders
{
    public function send()
    {
        // Never touch headers on CLI (cron, migrations, queue workers).
        if (PHP_SAPI === 'cli' || defined('STDIN')) {
            return;
        }

        if (!defined('APP_SECURITY_HEADERS') || !APP_SECURITY_HEADERS) {
            return;
        }

        if (headers_sent()) {
            return;
        }

        // Reduce fingerprinting surface.
        header_remove('X-Powered-By');

        // Prevent MIME type sniffing.
        header('X-Content-Type-Options: nosniff');

        // Only allow this site to frame its own pages (PDF previews, etc.).
        header('X-Frame-Options: SAMEORIGIN');

        // Limit how much referrer information leaks to other origins.
        header('Referrer-Policy: strict-origin-when-cross-origin');

        // Disable powerful browser features the CRM does not use.
        header('Permissions-Policy: geolocation=(), microphone=(), camera=()');

        // Block legacy cross-domain policy files (Flash/PDF plugins).
        header('X-Permitted-Cross-Domain-Policies: none');

        // Enforce HTTPS for a year (and subdomains) once served over TLS.
        if (defined('APP_IS_HTTPS') && APP_IS_HTTPS && defined('APP_HSTS') && APP_HSTS) {
            header('Strict-Transport-Security: max-age=31536000; includeSubDomains');
        }
    }
}
