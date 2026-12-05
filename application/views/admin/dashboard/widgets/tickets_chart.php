<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="widget" id="widget-<?php echo create_widget_id(); ?>">
    <?php if ((get_option('access_tickets_to_none_staff_members') == 1 && !is_staff_member() || is_staff_member()) && (count($tickets_reply_by_status_no_json['datasets'][0]['data']) > 0 || count($tickets_awaiting_reply_by_department_no_json['datasets'][0]['data']) > 0)) { ?>
        <div class="panel_s fnva-chart-panel">
            <div class="panel-body">
                <div class="widget-dragger" aria-hidden="true"></div>
                <div class="fnva-chart-header">
                    <span class="fnva-chart-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M8.625 9.75h6.75m-6.75 3h4.5M21 12a8.25 8.25 0 01-9.72 8.12 8.25 8.25 0 01-3.18-1.3L3 20.25l1.43-4.29A8.25 8.25 0 1121 12z" />
                        </svg>
                    </span>
                    <h3 class="fnva-chart-heading"><?php echo _l('home_tickets_awaiting_reply_by_status'); ?></h3>
                </div>
                <div class="fnva-ticket-chart-grid">
                    <section class="fnva-ticket-chart-section">
                        <h4 class="fnva-ticket-chart-title"><?php echo _l('home_tickets_awaiting_reply_by_status'); ?></h4>
                        <div class="fnva-donut-stage">
                            <canvas id="tickets-awaiting-reply-by-status" role="img"
                                aria-label="<?php echo e(_l('home_tickets_awaiting_reply_by_status')); ?>"></canvas>
                        </div>
                    </section>
                    <section class="fnva-ticket-chart-section">
                        <h4 class="fnva-ticket-chart-title"><?php echo _l('home_tickets_awaiting_reply_by_department'); ?>
                        </h4>
                        <div class="fnva-donut-stage">
                            <canvas id="tickets-awaiting-reply-by-department" role="img"
                                aria-label="<?php echo e(_l('home_tickets_awaiting_reply_by_department')); ?>"></canvas>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    <?php } ?>
</div>