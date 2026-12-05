<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php $isRTL = (is_rtl() ? 'true' : 'false'); ?>

<!DOCTYPE html>
<html lang="<?= e($locale); ?>" dir="<?= ($isRTL == 'true') ? 'rtl' : 'ltr' ?>">

<head>
    <meta http-equiv="Content-Type" content="text/html; charset=utf-8" />
    <meta http-equiv="X-UA-Compatible" content="IE=edge">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, viewport-fit=cover" />
    <meta name="theme-color" content="#f3f5f8">
    <style id="falconova-critical-boot">
        html.fn-ui-booting body {
            visibility: hidden !important;
        }
    </style>
    <script>
        (function () {
            var root = document.documentElement;
            root.classList.add('fn-ui-booting');
            window.falconovaUiBootTimer = window.setTimeout(function () {
                root.classList.remove('fn-ui-booting');
            }, 2500);
            try {
                var theme = localStorage.getItem('falconova-theme');
                var sidebar = localStorage.getItem('falconova-sidebar');
                root.setAttribute('data-theme', theme || (window.matchMedia('(prefers-color-scheme: dark)').matches ? 'dark' : 'light'));
                root.setAttribute('data-sidebar', sidebar === 'compact' ? 'compact' : 'expanded');
            } catch (error) {
                root.setAttribute('data-theme', 'light');
                root.setAttribute('data-sidebar', 'expanded');
            }
        }());
    </script>

    <title>
        <?= $title ?? get_option('companyname'); ?>
    </title>

    <?= app_compile_css(); ?>
    <?php render_admin_js_variables(); ?>

    <script>
        var totalUnreadNotifications = <?= e($current_user->total_unread_notifications); ?>,
            proposalsTemplates = <?= json_encode(get_proposal_templates()); ?>,
            contractsTemplates = <?= json_encode(get_contract_templates()); ?>,
            billingAndShippingFields = ['billing_street', 'billing_city', 'billing_state', 'billing_zip',
                'billing_country',
                'shipping_street', 'shipping_city', 'shipping_state', 'shipping_zip', 'shipping_country'
            ],
            isRTL = '<?= e($isRTL); ?>',
            taskid, taskTrackingStatsData, taskAttachmentDropzone, taskCommentAttachmentDropzone, newsFeedDropzone,
            expensePreviewDropzone, taskTrackingChart, cfh_popover_templates = {},
            _table_api;
    </script>
    <?php app_admin_head(); ?>
</head>

<body <?= admin_body_class($bodyclass ?? ''); ?>>
    <?php hooks()->do_action('after_body_start'); ?>