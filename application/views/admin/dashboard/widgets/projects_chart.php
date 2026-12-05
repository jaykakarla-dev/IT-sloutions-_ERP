<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="widget" id="widget-<?php echo create_widget_id(); ?>" data-name="<?php echo _l('projects_chart'); ?>">
    <div class="panel_s fnva-chart-panel">
        <div class="panel-body">
            <div class="widget-dragger" aria-hidden="true"></div>
            <div class="fnva-chart-header">
                <span class="fnva-chart-icon" aria-hidden="true">
                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.7"
                        stroke="currentColor">
                        <path stroke-linecap="round" stroke-linejoin="round"
                            d="M4.5 19.5h15M6.75 16.5V12m5.25 4.5V7.5m5.25 9V4.5" />
                    </svg>
                </span>
                <h3 class="fnva-chart-heading"><?php echo _l('home_stats_by_project_status'); ?></h3>
            </div>
            <div class="fnva-donut-stage">
                <canvas class="chart" id="projects_status_stats" role="img"
                    aria-label="<?php echo e(_l('home_stats_by_project_status')); ?>"></canvas>
            </div>
        </div>
    </div>
</div>