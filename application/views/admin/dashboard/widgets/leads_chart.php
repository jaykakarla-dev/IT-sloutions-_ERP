<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="widget<?php if (!is_staff_member()) {
    echo ' hide';
} ?>" id="widget-<?php echo create_widget_id(); ?>" data-name="<?php echo e(_l('s_chart', _l('leads'))); ?>">
    <?php if (is_staff_member()) { ?>
        <div class="panel_s fnva-chart-panel">
            <div class="panel-body">
                <div class="widget-dragger" aria-hidden="true"></div>
                <div class="fnva-chart-header">
                    <span class="fnva-chart-icon" aria-hidden="true">
                        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7"
                            stroke="currentColor">
                            <path stroke-linecap="round" stroke-linejoin="round"
                                d="M3 13.5l4.5-4.5 4 4L21 4.5M16.5 4.5H21V9" />
                        </svg>
                    </span>
                    <h3 class="fnva-chart-heading"><?php echo _l('home_lead_overview'); ?></h3>
                </div>
                <div class="fnva-donut-stage">
                    <canvas class="chart" id="leads_status_stats" role="img"
                        aria-label="<?php echo e(_l('home_lead_overview')); ?>"></canvas>
                </div>
            </div>
        </div>
    <?php } ?>
</div>