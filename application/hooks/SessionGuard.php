<?php

defined('BASEPATH') or exit('No direct script access allowed');

/**
 * Server-side idle session timeout enforcement.
 *
 * Registered as a post_controller_constructor hook so the session driver and
 * autoloaded helpers are guaranteed to be available. When a logged-in staff
 * member or client has been inactive longer than APP_SESSION_IDLE_TIMEOUT
 * minutes, their session is destroyed and they are redirected to sign in
 * again. AJAX requests receive a 440 status so the browser can react cleanly.
 *
 * "Activity" is measured from genuine user interaction (tracked client-side in
 * the `fnva_activity` cookie) and real page navigations, so background polling
 * (notifications, timers) does not silently keep an abandoned session alive.
 */
class SessionGuard
{
    /** @var string Session key holding the last server-observed activity time. */
    private $activityKey = '__fnva_last_activity';

    public function enforce()
    {
        if (PHP_SAPI === 'cli' || defined('STDIN') || defined('API')) {
            return;
        }

        $timeout = defined('APP_SESSION_IDLE_TIMEOUT') ? (int) APP_SESSION_IDLE_TIMEOUT : 0;
        if ($timeout <= 0) {
            return;
        }

        $ci = &get_instance();

        if (!isset($ci->session)) {
            return;
        }

        $isStaff = function_exists('is_staff_logged_in') && is_staff_logged_in();
        $isClient = function_exists('is_client_logged_in') && is_client_logged_in();

        if (!$isStaff && !$isClient) {
            return;
        }

        $now = time();
        $maxIdle = $timeout * 60;
        $isAjax = $ci->input->is_ajax_request();
        $cookieValue = isset($_COOKIE['fnva_activity']) ? (int) $_COOKIE['fnva_activity'] : 0;
        $serverValue = (int) $ci->session->userdata($this->activityKey);

        // Guard against clock skew / forged future timestamps from the cookie.
        if ($cookieValue > $now) {
            $cookieValue = 0;
        }

        $lastActivity = max($cookieValue, $serverValue);

        // First observed request in this session: start the clock now.
        if ($lastActivity === 0) {
            $ci->session->set_userdata($this->activityKey, $now);

            return;
        }

        if (($now - $lastActivity) > $maxIdle) {
            $this->expire($ci, $isClient, $isAjax);

            return;
        }

        // Only genuine page navigations extend the server-side window; background
        // AJAX (polling) must not keep an abandoned session alive on its own.
        if (!$isAjax) {
            $ci->session->set_userdata($this->activityKey, $now);
        }
    }

    private function expire(&$ci, $isClient, $isAjax)
    {
        try {
            $ci->load->model('authentication_model');

            if ($isClient) {
                $ci->authentication_model->logout(true);
            } else {
                $ci->authentication_model->logout();
            }
        } catch (\Throwable $e) {
            // Ensure the session is terminated even if the model call fails.
            $ci->session->sess_destroy();
        }

        if ($isAjax) {
            $ci->output->set_status_header(440, 'Login Time-out');
            header('X-Session-Expired: 1');
            header('Content-Type: application/json; charset=utf-8');
            echo json_encode(['session_expired' => true]);
            exit;
        }

        $target = $isClient
            ? site_url('authentication/login')
            : admin_url('authentication');

        redirect($target . '?session_expired=1');
        exit;
    }
}
