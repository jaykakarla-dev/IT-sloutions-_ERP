<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php
/**
 * Idle-session timeout UX for authenticated staff.
 *
 * Tracks genuine user interaction, warns before the server-side idle timeout
 * (SessionGuard) expires, and signs the user out on inactivity. The shared
 * `fnva_activity` cookie keeps every open tab and the server in sync.
 */
$fnva_idle_timeout = defined('APP_SESSION_IDLE_TIMEOUT') ? (int) APP_SESSION_IDLE_TIMEOUT : 0;
$fnva_idle_warn = defined('APP_SESSION_IDLE_WARN') ? (int) APP_SESSION_IDLE_WARN : 60;
$fnva_logout_url = isset($fnva_logout_url) && $fnva_logout_url !== ''
    ? $fnva_logout_url
    : admin_url('authentication/logout');

if ($fnva_idle_timeout > 0):
    ?>
    <div id="fnva-idle-modal" class="fnva-idle-modal" role="dialog" aria-modal="true" aria-labelledby="fnva-idle-title"
        aria-describedby="fnva-idle-desc" hidden>
        <div class="fnva-idle-dialog" role="document">
            <div class="fnva-idle-icon" aria-hidden="true">
                <svg viewBox="0 0 24 24" fill="none">
                    <circle cx="12" cy="12" r="9" stroke="currentColor" stroke-width="1.7" />
                    <path d="M12 7.5V12l3 2" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                        stroke-linejoin="round" />
                </svg>
            </div>
            <h2 id="fnva-idle-title">Still there?</h2>
            <p id="fnva-idle-desc">
                For your security you'll be signed out in
                <strong><span id="fnva-idle-countdown">60</span>s</strong>
                due to inactivity.
            </p>
            <div class="fnva-idle-actions">
                <button type="button" id="fnva-idle-logout" class="fnva-idle-btn fnva-idle-btn-ghost">Log out</button>
                <button type="button" id="fnva-idle-stay" class="fnva-idle-btn fnva-idle-btn-primary">Stay signed
                    in</button>
            </div>
        </div>
    </div>

    <style>
        .fnva-idle-modal {
            position: fixed;
            inset: 0;
            z-index: 999999;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
            background: rgba(6, 8, 12, .62);
            -webkit-backdrop-filter: blur(4px);
            backdrop-filter: blur(4px);
            animation: fnva-idle-fade .2s ease-out both;
        }

        .fnva-idle-modal[hidden] {
            display: none;
        }

        .fnva-idle-dialog {
            width: 100%;
            max-width: 380px;
            padding: 28px 26px 24px;
            text-align: center;
            color: #f4f6f8;
            background: #15181e;
            border: 1px solid rgba(255, 255, 255, .1);
            border-radius: 18px;
            box-shadow: 0 28px 72px rgba(0, 0, 0, .55);
            animation: fnva-idle-pop .24s cubic-bezier(.2, .8, .2, 1) both;
        }

        .fnva-idle-icon {
            width: 54px;
            height: 54px;
            display: grid;
            place-items: center;
            margin: 0 auto 14px;
            color: #ed1c24;
            background: rgba(237, 28, 36, .12);
            border-radius: 50%;
        }

        .fnva-idle-icon svg {
            width: 28px;
            height: 28px;
        }

        .fnva-idle-dialog h2 {
            margin: 0 0 8px;
            font-size: 20px;
            font-weight: 700;
            color: #fff;
        }

        .fnva-idle-dialog p {
            margin: 0 0 22px;
            font-size: 14px;
            line-height: 1.55;
            color: #aab2bf;
        }

        .fnva-idle-dialog p strong {
            color: #ff5a60;
        }

        .fnva-idle-actions {
            display: flex;
            gap: 10px;
        }

        .fnva-idle-btn {
            flex: 1;
            min-height: 44px;
            padding: 10px 16px;
            border-radius: 11px;
            font-size: 14px;
            font-weight: 650;
            cursor: pointer;
            transition: background-color .18s ease, border-color .18s ease, transform .18s ease, color .18s ease;
        }

        .fnva-idle-btn:active {
            transform: translateY(1px);
        }

        .fnva-idle-btn-ghost {
            color: #c0c7d2;
            background: transparent;
            border: 1px solid rgba(255, 255, 255, .16);
        }

        .fnva-idle-btn-ghost:hover {
            color: #fff;
            border-color: rgba(255, 255, 255, .3);
        }

        .fnva-idle-btn-primary {
            color: #fff;
            background: linear-gradient(135deg, #f2262d, #d80f18);
            border: 1px solid rgba(255, 255, 255, .12);
            box-shadow: 0 10px 22px rgba(237, 28, 36, .26);
        }

        .fnva-idle-btn-primary:hover {
            background: linear-gradient(135deg, #ff373e, #e41720);
        }

        .fnva-idle-btn:focus-visible {
            outline: 2px solid #fff;
            outline-offset: 2px;
        }

        @keyframes fnva-idle-fade {
            from {
                opacity: 0;
            }

            to {
                opacity: 1;
            }
        }

        @keyframes fnva-idle-pop {
            from {
                opacity: 0;
                transform: translateY(10px) scale(.97);
            }

            to {
                opacity: 1;
                transform: translateY(0) scale(1);
            }
        }

        @media (prefers-reduced-motion: reduce) {

            .fnva-idle-modal,
            .fnva-idle-dialog {
                animation: none;
            }
        }
    </style>

    <script>
        (function () {
            'use strict';

            var TIMEOUT_MS = <?= $fnva_idle_timeout * 60 * 1000; ?>;
            var WARN_MS = <?= max(5, $fnva_idle_warn) * 1000; ?>;
            var LOGOUT_URL = <?= json_encode($fnva_logout_url . (strpos($fnva_logout_url, '?') === false ? '?' : '&') . 'session_expired=1'); ?>;
            var COOKIE = 'fnva_activity';
            var THROTTLE_MS = 15000;

            var modal = document.getElementById('fnva-idle-modal');
            var countdownEl = document.getElementById('fnva-idle-countdown');
            var stayBtn = document.getElementById('fnva-idle-stay');
            var logoutBtn = document.getElementById('fnva-idle-logout');
            if (!modal || !TIMEOUT_MS) {
                return;
            }

            var secureFlag = location.protocol === 'https:' ? '; secure' : '';
            var lastWrite = 0;
            var warning = false;

            function nowSec() {
                return Math.floor(Date.now() / 1000);
            }

            function writeActivity(force) {
                var t = Date.now();
                if (!force && (t - lastWrite) < THROTTLE_MS) {
                    return;
                }
                lastWrite = t;
                document.cookie = COOKIE + '=' + nowSec() + '; path=/; samesite=Lax; max-age=' +
                    Math.ceil(TIMEOUT_MS / 1000 + 120) + secureFlag;
            }

            function readActivity() {
                var match = document.cookie.match(/(?:^|;\s*)fnva_activity=(\d+)/);
                return match ? parseInt(match[1], 10) * 1000 : Date.now();
            }

            function expireNow() {
                window.location.href = LOGOUT_URL;
            }

            function showWarning() {
                if (warning) {
                    return;
                }
                warning = true;
                modal.hidden = false;
                if (stayBtn) {
                    stayBtn.focus();
                }
            }

            function hideWarning() {
                if (!warning) {
                    return;
                }
                warning = false;
                modal.hidden = true;
            }

            function onActivity() {
                // While the warning is visible, only an explicit choice resets it.
                if (warning) {
                    return;
                }
                writeActivity(false);
            }

            function tick() {
                var remaining = TIMEOUT_MS - (Date.now() - readActivity());
                if (remaining <= 0) {
                    expireNow();
                    return;
                }
                if (remaining <= WARN_MS) {
                    showWarning();
                    if (countdownEl) {
                        countdownEl.textContent = Math.ceil(remaining / 1000);
                    }
                } else {
                    hideWarning();
                }
            }

            ['mousemove', 'mousedown', 'keydown', 'touchstart', 'scroll', 'click'].forEach(function (evt) {
                window.addEventListener(evt, onActivity, { passive: true });
            });

            if (stayBtn) {
                stayBtn.addEventListener('click', function () {
                    writeActivity(true);
                    hideWarning();
                });
            }
            if (logoutBtn) {
                logoutBtn.addEventListener('click', expireNow);
            }
            document.addEventListener('keydown', function (e) {
                if (warning && e.key === 'Escape') {
                    writeActivity(true);
                    hideWarning();
                }
            });

            writeActivity(true);
            setInterval(tick, 1000);
        }());
    </script>
<?php endif; ?>