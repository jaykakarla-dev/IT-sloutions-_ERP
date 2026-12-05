<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $this->load->view('authentication/includes/head.php'); ?>
<style>
    :root {
        color-scheme: dark;
        --login-bg: #07090d;
        --login-surface: rgba(16, 19, 25, .94);
        --login-surface-deep: #0b0e13;
        --login-surface-hover: #11151c;
        --login-border: rgba(255, 255, 255, .1);
        --login-border-strong: rgba(255, 255, 255, .16);
        --login-accent: #ed1c24;
        --login-accent-hover: #ff343b;
        --login-text: #f7f8fb;
        --login-muted: #9aa4b3;
        --login-muted-strong: #c0c6d0;
        --login-error: #ff6b70;
        --login-ease: cubic-bezier(.2, .8, .2, 1);
    }

    html {
        min-height: 100%;
        background: var(--login-bg);
    }

    body.falconova-login {
        position: relative;
        isolation: isolate;
        min-height: 100vh;
        min-height: 100dvh;
        margin: 0;
        display: grid;
        place-items: center;
        overflow-x: hidden;
        color: var(--login-text);
        background:
            radial-gradient(circle at 50% -12%, rgba(237, 28, 36, .15), transparent 34rem),
            radial-gradient(circle at 8% 88%, rgba(77, 89, 118, .13), transparent 28rem),
            radial-gradient(circle at 96% 72%, rgba(237, 28, 36, .06), transparent 24rem),
            var(--login-bg);
        -webkit-font-smoothing: antialiased;
        text-rendering: optimizeLegibility;
    }

    body.falconova-login::before {
        position: fixed;
        inset: 0;
        z-index: -2;
        content: "";
        pointer-events: none;
        background-image:
            linear-gradient(rgba(255, 255, 255, .026) 1px, transparent 1px),
            linear-gradient(90deg, rgba(255, 255, 255, .026) 1px, transparent 1px);
        background-size: 52px 52px;
        -webkit-mask-image: radial-gradient(ellipse 72% 68% at 50% 45%, #000 24%, transparent 82%);
        mask-image: radial-gradient(ellipse 72% 68% at 50% 45%, #000 24%, transparent 82%);
    }

    body.falconova-login::after {
        position: fixed;
        inset: 0;
        z-index: -1;
        content: "";
        pointer-events: none;
        background:
            linear-gradient(90deg, transparent, rgba(255, 255, 255, .045), transparent) 50% 18% / min(76vw, 980px) 1px no-repeat,
            radial-gradient(circle, rgba(255, 255, 255, .3) 0 1px, transparent 1.5px) 0 0 / 88px 88px;
        opacity: .34;
    }

    .login-shell {
        position: relative;
        z-index: 1;
        width: 100%;
        max-width: 446px;
        padding:
            max(28px, env(safe-area-inset-top)) max(18px, env(safe-area-inset-right)) max(28px, env(safe-area-inset-bottom)) max(18px, env(safe-area-inset-left));
    }

    .login-shell::before {
        position: absolute;
        top: 12%;
        right: 0;
        left: 0;
        z-index: -1;
        height: 62%;
        content: "";
        pointer-events: none;
        background: radial-gradient(ellipse, rgba(237, 28, 36, .1), transparent 66%);
        filter: blur(24px);
    }

    .login-brand {
        min-height: 72px;
        display: flex;
        align-items: center;
        justify-content: center;
        margin: 0 0 18px;
        animation: login-rise .4s var(--login-ease) both;
    }

    .login-brand-logo {
        max-width: min(270px, 76vw);
        display: inline-flex;
        align-items: center;
        justify-content: center;
        padding: 0;
    }

    .login-brand-logo img {
        width: auto;
        height: auto;
        max-width: 100%;
        max-height: 84px;
        display: block;
        object-fit: contain;
        filter: drop-shadow(0 10px 28px rgba(0, 0, 0, .34));
    }

    .login-card {
        position: relative;
        padding: 34px;
        overflow: hidden;
        color: var(--login-text);
        background: var(--login-surface);
        border: 1px solid var(--login-border);
        border-radius: 24px;
        box-shadow:
            0 32px 90px rgba(0, 0, 0, .52),
            0 1px 0 rgba(255, 255, 255, .05) inset;
        -webkit-backdrop-filter: blur(22px) saturate(120%);
        backdrop-filter: blur(22px) saturate(120%);
        animation: login-rise .44s .04s var(--login-ease) both;
    }

    .login-card::before {
        position: absolute;
        inset: 0 14% auto;
        height: 1px;
        content: "";
        background: linear-gradient(90deg, transparent, rgba(237, 28, 36, .82), transparent);
        box-shadow: 0 0 26px rgba(237, 28, 36, .38);
        pointer-events: none;
    }

    .login-card::after {
        position: absolute;
        top: -110px;
        right: -120px;
        width: 230px;
        height: 230px;
        content: "";
        background: radial-gradient(circle, rgba(237, 28, 36, .08), transparent 68%);
        pointer-events: none;
    }

    .login-heading {
        position: relative;
        z-index: 1;
        margin-bottom: 28px;
        text-align: center;
    }

    .login-heading::before {
        width: 32px;
        height: 3px;
        display: block;
        margin: 0 auto 18px;
        content: "";
        background: var(--login-accent);
        border-radius: 99px;
        box-shadow: 0 0 18px rgba(237, 28, 36, .36);
    }

    .login-heading h1 {
        margin: 0 0 8px;
        color: var(--login-text);
        font-size: clamp(26px, 7vw, 31px);
        font-weight: 750;
        line-height: 1.18;
        letter-spacing: -.035em;
    }

    .login-heading p {
        max-width: 300px;
        margin: 0 auto;
        color: var(--login-muted);
        font-size: 14px;
        line-height: 1.6;
    }

    .falconova-login .form-group {
        position: relative;
        z-index: 1;
        margin-bottom: 19px;
    }

    .falconova-login .control-label {
        display: inline-block;
        margin-bottom: 8px;
        color: var(--login-muted-strong);
        font-size: 13px;
        font-weight: 650;
        line-height: 1.4;
        letter-spacing: .012em;
    }

    .login-input {
        position: relative;
    }

    .falconova-login .form-control {
        width: 100%;
        height: 52px;
        padding: 11px 15px;
        color: var(--login-text);
        caret-color: var(--login-accent);
        background: var(--login-surface-deep);
        border: 1px solid var(--login-border);
        border-radius: 12px;
        box-shadow: 0 1px 0 rgba(255, 255, 255, .025) inset;
        font-size: 16px;
        line-height: 1.4;
        transition:
            color 180ms ease,
            background-color 180ms ease,
            border-color 180ms ease,
            box-shadow 180ms ease;
    }

    .falconova-login .form-control::placeholder {
        color: #697383;
        opacity: 1;
    }

    .falconova-login .form-control:hover {
        background: var(--login-surface-hover);
        border-color: var(--login-border-strong);
    }

    .falconova-login .form-control:focus {
        color: var(--login-text);
        background: #0d1117;
        border-color: var(--login-accent);
        outline: 0;
        box-shadow:
            0 0 0 4px rgba(237, 28, 36, .13),
            0 8px 26px rgba(0, 0, 0, .2);
    }

    .falconova-login .form-control:-webkit-autofill,
    .falconova-login .form-control:-webkit-autofill:hover,
    .falconova-login .form-control:-webkit-autofill:focus {
        -webkit-text-fill-color: var(--login-text);
        -webkit-box-shadow: 0 0 0 1000px var(--login-surface-deep) inset;
        border-color: var(--login-border-strong);
        caret-color: var(--login-text);
        transition: background-color 9999s ease-out;
    }

    .login-input-password .form-control {
        padding-right: 58px;
    }

    [dir="rtl"] .login-input-password .form-control {
        padding-right: 15px;
        padding-left: 58px;
    }

    .password-toggle {
        position: absolute;
        top: 4px;
        right: 4px;
        width: 44px;
        height: 44px;
        display: grid;
        place-items: center;
        padding: 0;
        color: #8993a3;
        background: transparent;
        border: 0;
        border-radius: 9px;
        cursor: pointer;
        touch-action: manipulation;
        transition: color 180ms ease, background-color 180ms ease;
    }

    [dir="rtl"] .password-toggle {
        right: auto;
        left: 4px;
    }

    .password-toggle:hover {
        color: var(--login-text);
        background: rgba(255, 255, 255, .055);
    }

    .password-toggle:active {
        color: var(--login-accent-hover);
        background: rgba(237, 28, 36, .1);
    }

    .password-toggle:focus-visible {
        color: var(--login-text);
        outline: 2px solid var(--login-accent);
        outline-offset: 1px;
    }

    .password-toggle svg {
        width: 20px;
        height: 20px;
        display: block;
    }

    .password-eye-hide {
        display: none !important;
    }

    .password-toggle[aria-pressed="true"] .password-eye-show {
        display: none !important;
    }

    .password-toggle[aria-pressed="true"] .password-eye-hide {
        display: block !important;
    }

    .login-options {
        position: relative;
        z-index: 1;
        min-height: 44px;
        display: flex;
        align-items: center;
        justify-content: space-between;
        gap: 16px;
        margin: 0 0 20px;
    }

    .falconova-login .checkbox {
        min-height: 44px;
        display: flex;
        align-items: center;
        margin: 0;
        padding: 0;
    }

    .falconova-login .checkbox input[type="checkbox"] {
        position: static;
        width: 18px;
        height: 18px;
        flex: 0 0 18px;
        margin: 0 9px 0 0;
        accent-color: var(--login-accent);
        cursor: pointer;
    }

    [dir="rtl"] .falconova-login .checkbox input[type="checkbox"] {
        margin: 0 0 0 9px;
    }

    .falconova-login .checkbox label {
        min-height: 44px;
        display: flex;
        align-items: center;
        margin: 0;
        padding: 0;
        color: var(--login-muted-strong);
        font-size: 14px;
        font-weight: 500;
        line-height: 1.4;
        cursor: pointer;
    }

    .login-forgot {
        min-height: 44px;
        display: inline-flex;
        align-items: center;
        color: var(--login-muted-strong);
        font-size: 14px;
        font-weight: 650;
        line-height: 1.4;
        white-space: nowrap;
        border-radius: 7px;
        transition: color 180ms ease;
    }

    .login-forgot:hover,
    .login-forgot:focus {
        color: var(--login-accent-hover);
        text-decoration: none;
    }

    .login-forgot:focus-visible {
        outline: 2px solid var(--login-accent);
        outline-offset: 3px;
    }

    .falconova-login .login-submit {
        position: relative;
        z-index: 1;
        width: 100%;
        min-height: 52px;
        margin: 0;
        overflow: hidden;
        color: #fff;
        background: linear-gradient(135deg, #f2262d 0%, #d80f18 100%);
        border: 1px solid rgba(255, 255, 255, .12);
        border-radius: 12px;
        box-shadow:
            0 12px 28px rgba(237, 28, 36, .22),
            0 1px 0 rgba(255, 255, 255, .18) inset;
        font-size: 15px;
        font-weight: 700;
        line-height: 1.4;
        letter-spacing: .01em;
        cursor: pointer;
        touch-action: manipulation;
        transition:
            background-color 180ms ease,
            border-color 180ms ease,
            box-shadow 180ms ease,
            transform 180ms var(--login-ease);
    }

    .falconova-login .login-submit:hover,
    .falconova-login .login-submit:focus {
        color: #fff;
        background: linear-gradient(135deg, #ff373e 0%, #e41720 100%);
        border-color: rgba(255, 255, 255, .22);
        box-shadow:
            0 16px 34px rgba(237, 28, 36, .29),
            0 1px 0 rgba(255, 255, 255, .2) inset;
        transform: translateY(-1px);
    }

    .falconova-login .login-submit:active {
        color: #fff;
        transform: translateY(0);
        box-shadow: 0 7px 18px rgba(237, 28, 36, .2);
    }

    .falconova-login .login-submit:focus-visible {
        outline: 2px solid #fff;
        outline-offset: 3px;
    }

    .falconova-login .login-submit:disabled {
        cursor: wait;
        opacity: .65;
        transform: none;
    }

    .login-security {
        position: relative;
        z-index: 1;
        display: flex;
        align-items: center;
        justify-content: center;
        gap: 7px;
        margin-top: 19px;
        color: #7f8998;
        font-size: 12px;
        font-weight: 500;
        line-height: 1.45;
        letter-spacing: .012em;
    }

    .login-security svg {
        width: 15px;
        height: 15px;
        flex: 0 0 15px;
        color: #a4adba;
    }

    .falconova-login .alert {
        position: relative;
        z-index: 1;
        margin: 0 0 18px;
        padding: 12px 14px;
        color: #ffd5d7;
        background: rgba(237, 28, 36, .1);
        border: 1px solid rgba(255, 82, 88, .24);
        border-radius: 11px;
        font-size: 13px;
        line-height: 1.5;
        text-align: left !important;
    }

    [dir="rtl"] .falconova-login .alert {
        text-align: right !important;
    }

    .falconova-login .g-recaptcha {
        position: relative;
        z-index: 1;
        margin-bottom: 14px;
        transform-origin: top left;
    }

    [dir="rtl"] .falconova-login .g-recaptcha {
        transform-origin: top right;
    }

    @keyframes login-rise {
        from {
            opacity: 0;
            transform: translateY(12px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @media (max-width: 520px) {
        body.falconova-login {
            place-items: start center;
        }

        body.falconova-login::before {
            background-size: 40px 40px;
        }

        .login-shell {
            max-width: 430px;
            padding-top: max(20px, env(safe-area-inset-top));
            padding-right: max(14px, env(safe-area-inset-right));
            padding-bottom: max(20px, env(safe-area-inset-bottom));
            padding-left: max(14px, env(safe-area-inset-left));
        }

        .login-brand {
            min-height: 62px;
            margin-bottom: 14px;
        }

        .login-brand-logo {
            max-width: min(250px, 76vw);
        }

        .login-brand-logo img {
            max-height: 72px;
        }

        .login-card {
            padding: 28px 24px;
            border-radius: 21px;
        }

        .login-heading {
            margin-bottom: 24px;
        }
    }

    @media (max-width: 350px) {
        .login-shell {
            padding-right: max(10px, env(safe-area-inset-right));
            padding-left: max(10px, env(safe-area-inset-left));
        }

        .login-card {
            padding: 22px 20px;
            border-radius: 19px;
        }

        .login-heading h1 {
            font-size: 25px;
        }

        .login-options {
            gap: 8px;
        }

        .falconova-login .checkbox label,
        .login-forgot {
            font-size: 13px;
        }

        .falconova-login .g-recaptcha {
            width: 126.5%;
            margin-bottom: -2px;
            transform: scale(.79);
        }
    }

    @media (max-height: 680px) {
        .login-shell {
            padding-top: max(8px, env(safe-area-inset-top));
            padding-bottom: max(8px, env(safe-area-inset-bottom));
        }

        .login-brand {
            min-height: 44px;
            margin-bottom: 6px;
        }

        .login-brand-logo img {
            max-height: 48px;
        }

        .login-card {
            padding-top: 20px;
            padding-bottom: 20px;
        }

        .login-heading {
            margin-bottom: 16px;
        }

        .login-heading::before {
            margin-bottom: 11px;
        }

        .falconova-login .form-group {
            margin-bottom: 12px;
        }

        .login-options {
            margin-bottom: 9px;
        }

        .login-security {
            margin-top: 10px;
        }
    }

    @media (orientation: landscape) and (max-height: 520px) {
        body.falconova-login {
            place-items: start center;
        }

        .login-shell {
            max-width: 480px;
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .login-brand,
        .login-card {
            animation: none;
        }

        .falconova-login *,
        .falconova-login *::before,
        .falconova-login *::after {
            scroll-behavior: auto !important;
            transition-duration: .01ms !important;
            animation-duration: .01ms !important;
            animation-iteration-count: 1 !important;
        }
    }

    @supports not ((backdrop-filter: blur(1px)) or (-webkit-backdrop-filter: blur(1px))) {
        .login-card {
            background: #101319;
        }
    }

    /* ---- Ultra-premium card micro-interactions & entrance choreography ---- */

    /* Staggered entrance for every key element inside the login panel. */
    .login-brand,
    .login-heading,
    .falconova-login .form-group,
    .falconova-login .g-recaptcha,
    .login-options,
    .falconova-login .login-submit,
    .login-security {
        animation: login-reveal .62s var(--login-ease) both;
    }

    .login-brand {
        animation-delay: .02s;
    }

    .login-heading {
        animation-delay: .1s;
    }

    .falconova-login .form-group:nth-of-type(1) {
        animation-delay: .18s;
    }

    .falconova-login .form-group:nth-of-type(2) {
        animation-delay: .26s;
    }

    .falconova-login .g-recaptcha {
        animation-delay: .32s;
    }

    .login-options {
        animation-delay: .34s;
    }

    .falconova-login .login-submit {
        animation-delay: .42s;
    }

    .login-security {
        animation-delay: .5s;
    }

    @keyframes login-reveal {
        from {
            opacity: 0;
            transform: translate3d(0, 16px, 0);
            filter: blur(6px);
        }

        to {
            opacity: 1;
            transform: translate3d(0, 0, 0);
            filter: blur(0);
        }
    }

    /* Animated accent bar in the heading. */
    .login-heading::before {
        transform-origin: center;
        animation: login-accent-grow .7s .24s var(--login-ease) both;
    }

    @keyframes login-accent-grow {
        from {
            width: 0;
            opacity: 0;
        }

        to {
            width: 32px;
            opacity: 1;
        }
    }

    /* Leading field icons + animated focus treatment. */
    .login-input-icon .login-field-icon {
        position: absolute;
        top: 50%;
        left: 15px;
        width: 20px;
        height: 20px;
        margin-top: -10px;
        color: #6c7686;
        pointer-events: none;
        transition: color .22s var(--login-ease), transform .22s var(--login-ease);
    }

    [dir="rtl"] .login-input-icon .login-field-icon {
        right: 15px;
        left: auto;
    }

    .falconova-login .login-input-icon .form-control {
        padding-left: 46px;
    }

    [dir="rtl"] .falconova-login .login-input-icon .form-control {
        padding-right: 46px;
        padding-left: 15px;
    }

    .falconova-login .login-input-password.login-input-icon .form-control {
        padding-right: 58px;
    }

    [dir="rtl"] .falconova-login .login-input-password.login-input-icon .form-control {
        padding-right: 46px;
        padding-left: 58px;
    }

    .login-input-icon:focus-within .login-field-icon {
        color: var(--login-accent);
        transform: scale(1.06);
    }

    /* Soft animated glow ring that breathes while a field is focused. */
    .login-input::after {
        position: absolute;
        inset: -1px;
        content: "";
        border-radius: 13px;
        opacity: 0;
        pointer-events: none;
        box-shadow: 0 0 0 1px rgba(237, 28, 36, .55), 0 0 22px rgba(237, 28, 36, .25);
        transition: opacity .28s var(--login-ease);
    }

    .login-input:focus-within::after {
        opacity: 1;
        animation: login-focus-pulse 2.4s ease-in-out infinite;
    }

    @keyframes login-focus-pulse {

        0%,
        100% {
            box-shadow: 0 0 0 1px rgba(237, 28, 36, .5), 0 0 18px rgba(237, 28, 36, .2);
        }

        50% {
            box-shadow: 0 0 0 1px rgba(237, 28, 36, .7), 0 0 28px rgba(237, 28, 36, .32);
        }
    }

    /* Caps Lock hint. */
    .login-caps-hint {
        display: flex;
        align-items: center;
        gap: 6px;
        margin: 9px 2px 0;
        color: #ffb4b7;
        font-size: 12px;
        font-weight: 600;
        line-height: 1.3;
        animation: login-reveal .3s var(--login-ease) both;
    }

    .login-caps-hint[hidden] {
        display: none;
    }

    .login-caps-hint svg {
        width: 14px;
        height: 14px;
        flex: 0 0 14px;
    }

    /* Custom animated checkbox. */
    .falconova-login .checkbox input[type="checkbox"] {
        position: relative;
        appearance: none;
        -webkit-appearance: none;
        width: 19px;
        height: 19px;
        flex: 0 0 19px;
        background: var(--login-surface-deep);
        border: 1.6px solid var(--login-border-strong);
        border-radius: 6px;
        transition: background-color .2s var(--login-ease), border-color .2s var(--login-ease), box-shadow .2s var(--login-ease);
    }

    .falconova-login .checkbox input[type="checkbox"]::after {
        position: absolute;
        top: 2px;
        left: 6px;
        width: 5px;
        height: 9px;
        content: "";
        border: solid #fff;
        border-width: 0 2px 2px 0;
        opacity: 0;
        transform: rotate(45deg) scale(.4);
        transition: opacity .18s var(--login-ease), transform .2s var(--login-ease);
    }

    .falconova-login .checkbox input[type="checkbox"]:hover {
        border-color: var(--login-accent);
    }

    .falconova-login .checkbox input[type="checkbox"]:checked {
        background: linear-gradient(135deg, #f2262d, #d80f18);
        border-color: transparent;
        box-shadow: 0 4px 12px rgba(237, 28, 36, .3);
    }

    .falconova-login .checkbox input[type="checkbox"]:checked::after {
        opacity: 1;
        transform: rotate(45deg) scale(1);
    }

    .falconova-login .checkbox input[type="checkbox"]:focus-visible {
        outline: 2px solid var(--login-accent);
        outline-offset: 2px;
    }

    /* Premium submit button: light sweep, press feedback, loading spinner. */
    .falconova-login .login-submit {
        display: inline-flex;
        align-items: center;
        justify-content: center;
        gap: 10px;
    }

    .falconova-login .login-submit::before {
        position: absolute;
        top: 0;
        left: -60%;
        width: 45%;
        height: 100%;
        content: "";
        background: linear-gradient(100deg, transparent, rgba(255, 255, 255, .38), transparent);
        transform: skewX(-18deg);
        pointer-events: none;
    }

    .falconova-login .login-submit:hover::before {
        animation: login-sweep .85s var(--login-ease);
    }

    @keyframes login-sweep {
        from {
            left: -60%;
        }

        to {
            left: 130%;
        }
    }

    .login-submit-spinner {
        width: 18px;
        height: 18px;
        display: none;
        border: 2px solid rgba(255, 255, 255, .4);
        border-top-color: #fff;
        border-radius: 50%;
    }

    .falconova-login .login-submit.is-loading {
        cursor: progress;
        pointer-events: none;
    }

    .falconova-login .login-submit.is-loading .login-submit-label {
        opacity: .85;
    }

    .falconova-login .login-submit.is-loading .login-submit-spinner {
        display: inline-block;
        animation: login-spin .7s linear infinite;
    }

    @keyframes login-spin {
        to {
            transform: rotate(360deg);
        }
    }

    /* Security badge subtle pulse. */
    .login-security svg {
        animation: login-shield-pulse 3.4s ease-in-out infinite;
    }

    @keyframes login-shield-pulse {

        0%,
        100% {
            color: #a4adba;
        }

        50% {
            color: var(--login-accent);
        }
    }

    @media (prefers-reduced-motion: reduce) {

        .login-brand,
        .login-heading,
        .falconova-login .form-group,
        .falconova-login .g-recaptcha,
        .login-options,
        .falconova-login .login-submit,
        .login-security,
        .login-heading::before,
        .login-caps-hint,
        .login-input:focus-within::after,
        .login-security svg,
        .falconova-login .login-submit:hover::before {
            animation: none !important;
        }

        .login-heading::before {
            width: 32px;
            opacity: 1;
        }
    }

    /* Canvas-driven cinematic background scene. */
    body.falconova-login::before,
    body.falconova-login::after {
        content: none;
        animation: none;
    }

    .login-motion-scene {
        position: fixed;
        inset: 0;
        z-index: 0;
        overflow: hidden;
        pointer-events: none;
        contain: strict;
    }

    .login-motion-canvas {
        position: absolute;
        inset: 0;
        display: block;
        width: 100%;
        height: 100%;
    }

    /* Vignette + brand glow layered above the canvas for depth. */
    .login-motion-scene::after {
        position: absolute;
        inset: 0;
        content: "";
        pointer-events: none;
        background:
            radial-gradient(circle at 50% -8%, rgba(237, 28, 36, .16), transparent 42%),
            radial-gradient(circle at 6% 92%, rgba(72, 88, 122, .12), transparent 34%),
            radial-gradient(ellipse 120% 90% at 50% 50%, transparent 52%, rgba(6, 8, 12, .72) 100%);
    }

    .login-brand {
        min-height: 92px;
        margin-bottom: 20px;
    }

    .login-brand-logo {
        max-width: min(340px, 82vw);
    }

    .login-brand-logo img {
        max-height: 108px;
    }

    @media (max-width: 520px) {
        .login-brand {
            min-height: 78px;
            margin-bottom: 16px;
        }

        .login-brand-logo {
            max-width: min(300px, 82vw);
        }

        .login-brand-logo img {
            max-height: 92px;
        }
    }

    @media (max-height: 680px) {
        .login-brand {
            min-height: 56px;
            margin-bottom: 8px;
        }

        .login-brand-logo img {
            max-height: 64px;
        }
    }
</style>

<body class="falconova-login login_admin">
    <div class="login-motion-scene" aria-hidden="true">
        <canvas class="login-motion-canvas" id="login-motion-canvas"></canvas>
    </div>
    <main class="login-shell">
        <div class="login-brand" aria-label="<?= e(get_option('companyname')); ?>">
            <?php get_company_logo('', 'login-brand-logo'); ?>
        </div>

        <section class="login-card" aria-labelledby="login-title">
            <header class="login-heading">
                <h1 id="login-title">
                    <?= _l('admin_auth_login_heading'); ?>
                </h1>
                <p>Enter your staff credentials to continue securely.</p>
            </header>

            <?php $this->load->view('authentication/includes/alerts'); ?>
            <?= form_open($this->uri->uri_string(), ['id' => 'admin-login-form']); ?>
            <?= validation_errors('<div class="alert alert-danger text-center" role="alert">', '</div>'); ?>
            <?php hooks()->do_action('after_admin_login_form_start'); ?>

            <div class="form-group">
                <label for="email" class="control-label">
                    <?= _l('admin_auth_login_email'); ?>
                </label>
                <div class="login-input login-input-icon">
                    <svg class="login-field-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none">
                        <rect x="3" y="5" width="18" height="14" rx="3" stroke="currentColor" stroke-width="1.7" />
                        <path d="m4 7 8 5.5L20 7" stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                            stroke-linejoin="round" />
                    </svg>
                    <input type="email" id="email" name="email" class="form-control" value="<?= set_value('email'); ?>"
                        autocomplete="username" inputmode="email" placeholder="name@company.com" required autofocus>
                </div>
            </div>

            <div class="form-group">
                <label for="password" class="control-label">
                    <?= _l('admin_auth_login_password'); ?>
                </label>
                <div class="login-input login-input-icon login-input-password">
                    <svg class="login-field-icon" aria-hidden="true" viewBox="0 0 24 24" fill="none">
                        <rect x="4.5" y="10.5" width="15" height="9.5" rx="2.4" stroke="currentColor"
                            stroke-width="1.7" />
                        <path d="M8 10.5V8a4 4 0 0 1 8 0v2.5" stroke="currentColor" stroke-width="1.7"
                            stroke-linecap="round" />
                    </svg>
                    <input type="password" id="password" name="password" class="form-control"
                        autocomplete="current-password" placeholder="Enter your password" required
                        aria-describedby="password-caps-hint">
                    <button type="button" id="password-toggle" class="password-toggle" aria-controls="password"
                        aria-pressed="false" aria-label="Show password" title="Show password">
                        <svg class="password-eye-show" aria-hidden="true" viewBox="0 0 24 24" fill="none">
                            <path d="M2.8 12s3.2-5.5 9.2-5.5 9.2 5.5 9.2 5.5-3.2 5.5-9.2 5.5S2.8 12 2.8 12Z"
                                stroke="currentColor" stroke-width="1.7" stroke-linejoin="round" />
                            <circle cx="12" cy="12" r="2.5" stroke="currentColor" stroke-width="1.7" />
                        </svg>
                        <svg class="password-eye-hide" aria-hidden="true" viewBox="0 0 24 24" fill="none">
                            <path
                                d="M3 3 21 21M10.6 6.6c.5-.1.9-.1 1.4-.1 6 0 9.2 5.5 9.2 5.5a15.8 15.8 0 0 1-2.6 3.2M6.3 7.3A16.3 16.3 0 0 0 2.8 12s3.2 5.5 9.2 5.5c1.4 0 2.6-.3 3.7-.7M9.9 9.9a3 3 0 0 0 4.2 4.2"
                                stroke="currentColor" stroke-width="1.7" stroke-linecap="round"
                                stroke-linejoin="round" />
                        </svg>
                    </button>
                </div>
                <p id="password-caps-hint" class="login-caps-hint" role="status" hidden>
                    <svg aria-hidden="true" viewBox="0 0 24 24" fill="none">
                        <path d="M12 4 4 12h4v4h8v-4h4L12 4Z" stroke="currentColor" stroke-width="1.6"
                            stroke-linejoin="round" />
                    </svg>
                    Caps Lock is on
                </p>
            </div>

            <?php if (show_recaptcha()) { ?>
                <div class="g-recaptcha tw-mb-4" data-sitekey="<?= get_option('recaptcha_site_key'); ?>"></div>
            <?php } ?>

            <div class="login-options">
                <div class="checkbox checkbox-inline">
                    <input type="checkbox" value="1" id="remember" name="remember">
                    <label for="remember">
                        <?= _l('admin_auth_login_remember_me'); ?>
                    </label>
                </div>
                <a href="<?= admin_url('authentication/forgot_password'); ?>" class="login-forgot">
                    <?= _l('admin_auth_login_fp'); ?>
                </a>
            </div>

            <button type="submit" class="btn btn-primary btn-block login-submit">
                <span class="login-submit-label"><?= _l('admin_auth_login_button'); ?></span>
                <span class="login-submit-spinner" aria-hidden="true"></span>
            </button>

            <?php hooks()->do_action('before_admin_login_form_close'); ?>
            <?= form_close(); ?>

            <div class="login-security">
                <svg aria-hidden="true" viewBox="0 0 24 24" fill="none">
                    <path d="M12 3.5 19 7v5c0 4.4-3 7.4-7 8.5C8 19.4 5 16.4 5 12V7l7-3.5Z" stroke="currentColor"
                        stroke-width="1.7" stroke-linejoin="round" />
                </svg>
                Secure staff access
            </div>
        </section>
    </main>


    <script>
        (function () {
            'use strict';

            var canvas = document.getElementById('login-motion-canvas');
            if (!canvas || !canvas.getContext) {
                return;
            }

            var reduceMotion = window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)');
            var ctx = canvas.getContext('2d', { alpha: true });
            var width = 0;
            var height = 0;
            var dpr = 1;
            var nodes = [];
            var horizontalBeams = [];
            var verticalBeams = [];
            var rafId = null;
            var lastTime = 0;
            var running = false;

            var GRID = 46;          // background lattice spacing (px)
            var LINK_DISTANCE = 148; // max distance to connect nodes (px)
            var WHITE = '237, 240, 245';
            var RED = '237, 28, 36';

            function rand(min, max) {
                return min + Math.random() * (max - min);
            }

            function buildScene() {
                nodes = [];
                horizontalBeams = [];
                verticalBeams = [];

                // Star-web nodes: density scales with viewport area, capped for performance.
                var area = width * height;
                var count = Math.max(28, Math.min(96, Math.round(area / 22000)));
                for (var i = 0; i < count; i++) {
                    var isRed = Math.random() < 0.24;
                    nodes.push({
                        x: rand(0, width),
                        y: rand(0, height),
                        vx: rand(-10, 10),   // px per second
                        vy: rand(-10, 10),
                        r: rand(0.7, 1.9),
                        red: isRed,
                        pulse: rand(0, Math.PI * 2)
                    });
                }

                // Horizontal beams glide left -> right along grid rows.
                var rows = Math.max(2, Math.round(height / 230));
                for (var h = 0; h < rows; h++) {
                    horizontalBeams.push({
                        y: rand(height * 0.08, height * 0.92),
                        x: rand(-width, 0),
                        len: rand(width * 0.28, width * 0.52),
                        speed: rand(60, 120),
                        red: Math.random() < 0.5
                    });
                }

                // Vertical beams glide top -> bottom along grid columns.
                var cols = Math.max(2, Math.round(width / 320));
                for (var v = 0; v < cols; v++) {
                    verticalBeams.push({
                        x: rand(width * 0.08, width * 0.92),
                        y: rand(-height, 0),
                        len: rand(height * 0.24, height * 0.5),
                        speed: rand(55, 110),
                        red: Math.random() < 0.5
                    });
                }
            }

            function resize() {
                dpr = Math.min(window.devicePixelRatio || 1, 2);
                width = canvas.clientWidth;
                height = canvas.clientHeight;
                canvas.width = Math.max(1, Math.round(width * dpr));
                canvas.height = Math.max(1, Math.round(height * dpr));
                ctx.setTransform(dpr, 0, 0, dpr, 0, 0);
                buildScene();
            }

            function drawLattice() {
                ctx.lineWidth = 1;
                ctx.strokeStyle = 'rgba(' + WHITE + ', 0.03)';
                ctx.beginPath();
                for (var x = (width % GRID) / 2; x <= width; x += GRID) {
                    ctx.moveTo(Math.round(x) + 0.5, 0);
                    ctx.lineTo(Math.round(x) + 0.5, height);
                }
                for (var y = (height % GRID) / 2; y <= height; y += GRID) {
                    ctx.moveTo(0, Math.round(y) + 0.5);
                    ctx.lineTo(width, Math.round(y) + 0.5);
                }
                ctx.stroke();
            }

            function drawBeams(dt) {
                var i;
                // Horizontal (moving only along X).
                for (i = 0; i < horizontalBeams.length; i++) {
                    var hb = horizontalBeams[i];
                    hb.x += hb.speed * dt;
                    if (hb.x - hb.len > width) {
                        hb.x = -rand(hb.len, hb.len + width * 0.4);
                        hb.y = rand(height * 0.08, height * 0.92);
                        hb.speed = rand(60, 120);
                        hb.red = Math.random() < 0.5;
                    }
                    var hg = ctx.createLinearGradient(hb.x - hb.len, hb.y, hb.x, hb.y);
                    var hc = hb.red ? RED : WHITE;
                    hg.addColorStop(0, 'rgba(' + hc + ', 0)');
                    hg.addColorStop(0.72, 'rgba(' + hc + ', ' + (hb.red ? 0.28 : 0.2) + ')');
                    hg.addColorStop(1, 'rgba(' + hc + ', 0)');
                    ctx.strokeStyle = hg;
                    ctx.lineWidth = hb.red ? 1.4 : 1;
                    ctx.beginPath();
                    ctx.moveTo(hb.x - hb.len, Math.round(hb.y) + 0.5);
                    ctx.lineTo(hb.x, Math.round(hb.y) + 0.5);
                    ctx.stroke();
                }
                // Vertical (moving only along Y).
                for (i = 0; i < verticalBeams.length; i++) {
                    var vb = verticalBeams[i];
                    vb.y += vb.speed * dt;
                    if (vb.y - vb.len > height) {
                        vb.y = -rand(vb.len, vb.len + height * 0.4);
                        vb.x = rand(width * 0.08, width * 0.92);
                        vb.speed = rand(55, 110);
                        vb.red = Math.random() < 0.5;
                    }
                    var vg = ctx.createLinearGradient(vb.x, vb.y - vb.len, vb.x, vb.y);
                    var vc = vb.red ? RED : WHITE;
                    vg.addColorStop(0, 'rgba(' + vc + ', 0)');
                    vg.addColorStop(0.72, 'rgba(' + vc + ', ' + (vb.red ? 0.26 : 0.18) + ')');
                    vg.addColorStop(1, 'rgba(' + vc + ', 0)');
                    ctx.strokeStyle = vg;
                    ctx.lineWidth = vb.red ? 1.4 : 1;
                    ctx.beginPath();
                    ctx.moveTo(Math.round(vb.x) + 0.5, vb.y - vb.len);
                    ctx.lineTo(Math.round(vb.x) + 0.5, vb.y);
                    ctx.stroke();
                }
            }

            function drawStarWeb(dt, time) {
                var i, j;
                for (i = 0; i < nodes.length; i++) {
                    var n = nodes[i];
                    n.x += n.vx * dt;
                    n.y += n.vy * dt;
                    if (n.x < -20) { n.x = width + 20; }
                    else if (n.x > width + 20) { n.x = -20; }
                    if (n.y < -20) { n.y = height + 20; }
                    else if (n.y > height + 20) { n.y = -20; }
                }
                // Connecting web lines.
                for (i = 0; i < nodes.length; i++) {
                    var a = nodes[i];
                    for (j = i + 1; j < nodes.length; j++) {
                        var b = nodes[j];
                        var dx = a.x - b.x;
                        var dy = a.y - b.y;
                        var dist = Math.sqrt(dx * dx + dy * dy);
                        if (dist < LINK_DISTANCE) {
                            var alpha = (1 - dist / LINK_DISTANCE) * 0.32;
                            var linkRed = a.red || b.red;
                            ctx.strokeStyle = 'rgba(' + (linkRed ? RED : WHITE) + ', ' + alpha.toFixed(3) + ')';
                            ctx.lineWidth = 1;
                            ctx.beginPath();
                            ctx.moveTo(a.x, a.y);
                            ctx.lineTo(b.x, b.y);
                            ctx.stroke();
                        }
                    }
                }
                // Star points with a soft twinkle.
                for (i = 0; i < nodes.length; i++) {
                    var s = nodes[i];
                    var twinkle = 0.6 + 0.4 * Math.sin(time * 0.0016 + s.pulse);
                    var color = s.red ? RED : WHITE;
                    ctx.fillStyle = 'rgba(' + color + ', ' + (twinkle * (s.red ? 0.85 : 0.7)).toFixed(3) + ')';
                    ctx.beginPath();
                    ctx.arc(s.x, s.y, s.r, 0, Math.PI * 2);
                    ctx.fill();
                }
            }

            function frame(time) {
                if (!running) {
                    return;
                }
                var dt = lastTime ? Math.min((time - lastTime) / 1000, 0.05) : 0.016;
                lastTime = time;
                ctx.clearRect(0, 0, width, height);
                drawLattice();
                drawBeams(dt);
                drawStarWeb(dt, time);
                rafId = window.requestAnimationFrame(frame);
            }

            function start() {
                if (running) {
                    return;
                }
                running = true;
                lastTime = 0;
                rafId = window.requestAnimationFrame(frame);
            }

            function stop() {
                running = false;
                if (rafId) {
                    window.cancelAnimationFrame(rafId);
                    rafId = null;
                }
            }

            function renderStaticFrame() {
                ctx.clearRect(0, 0, width, height);
                drawLattice();
                drawStarWeb(0, 0);
            }

            var resizeTimer = null;
            function onResize() {
                if (resizeTimer) {
                    window.clearTimeout(resizeTimer);
                }
                resizeTimer = window.setTimeout(function () {
                    resize();
                    if (reduceMotion && reduceMotion.matches) {
                        renderStaticFrame();
                    }
                }, 160);
            }

            function applyMotionPreference() {
                if (reduceMotion && reduceMotion.matches) {
                    stop();
                    renderStaticFrame();
                } else if (!document.hidden) {
                    start();
                }
            }

            resize();

            if (reduceMotion) {
                var onPrefChange = function () { applyMotionPreference(); };
                if (reduceMotion.addEventListener) {
                    reduceMotion.addEventListener('change', onPrefChange);
                } else if (reduceMotion.addListener) {
                    reduceMotion.addListener(onPrefChange);
                }
            }

            window.addEventListener('resize', onResize, { passive: true });
            document.addEventListener('visibilitychange', function () {
                if (document.hidden) {
                    stop();
                } else {
                    applyMotionPreference();
                }
            });

            applyMotionPreference();
        }());

        (function () {
            'use strict';
            var password = document.getElementById('password');
            var toggle = document.getElementById('password-toggle');
            if (!password || !toggle) {
                return;
            }
            toggle.addEventListener('click', function () {
                var showPassword = password.type === 'password';
                password.type = showPassword ? 'text' : 'password';
                toggle.setAttribute('aria-pressed', showPassword ? 'true' : 'false');
                toggle.setAttribute('aria-label', showPassword ? 'Hide password' : 'Show password');
                toggle.setAttribute('title', showPassword ? 'Hide password' : 'Show password');
                password.focus({ preventScroll: true });
                var cursorPosition = password.value.length;
                password.setSelectionRange(cursorPosition, cursorPosition);
            });

            // Caps Lock awareness for the password field.
            var capsHint = document.getElementById('password-caps-hint');
            if (capsHint) {
                var updateCaps = function (event) {
                    if (typeof event.getModifierState !== 'function') {
                        return;
                    }
                    var capsOn = event.getModifierState('CapsLock');
                    capsHint.hidden = !capsOn;
                };
                password.addEventListener('keydown', updateCaps);
                password.addEventListener('keyup', updateCaps);
                password.addEventListener('blur', function () { capsHint.hidden = true; });
            }
        }());

        (function () {
            'use strict';
            // Submit feedback: show a spinner while the credentials are verified.
            var form = document.getElementById('admin-login-form');
            var button = form ? form.querySelector('.login-submit') : null;
            if (!form || !button) {
                return;
            }
            form.addEventListener('submit', function () {
                if (typeof form.checkValidity === 'function' && !form.checkValidity()) {
                    return;
                }
                button.classList.add('is-loading');
                button.setAttribute('aria-busy', 'true');
            });
        }());
    </script>
</body>

</html>