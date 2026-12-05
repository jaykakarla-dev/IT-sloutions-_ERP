<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<div class="row mtop15">
    <div class="col-md-6">
        <h4 class="tw-font-semibold tw-text-base tw-mt-0 tw-mb-4">
            <?= _l('project_overview'); ?>
        </h4>
        <div class="tw-flex tw-space-x-4">
            <p class="bold">
                <?= _l('project'); ?>
            </p>
            <p><?= _l('the_number_sign'); ?><?= e($project->id); ?>
            </p>
        </div>
        <?php if ($project->settings->view_finance_overview == 1) { ?>
            <div class="project-billing-type tw-flex tw-space-x-4">
                <p class="bold">
                    <?= _l('project_billing_type'); ?>
                </p>
                <p>
                    <?php
                    if ($project->billing_type == 1) {
                        $type_name = 'project_billing_type_fixed_cost';
                    } elseif ($project->billing_type == 2) {
                        $type_name = 'project_billing_type_project_hours';
                    } else {
                        $type_name = 'project_billing_type_project_task_hours';
                    }
                    echo e(_l($type_name));
                    ?>
                </p>
            </div>
        <?php } ?>
        <?php if (($project->billing_type == 1 || $project->billing_type == 2) && $project->settings->view_finance_overview == 1) {
            echo '<div class="project-cost tw-flex tw-space-x-4">';
            if ($project->billing_type == 1) {
                echo '<p class="bold">' . _l('project_total_cost') . '</p>';
                echo '<p>' . e(app_format_money($project->project_cost, $currency)) . '</p>';
            } else {
                echo '<p class="bold">' . _l('project_rate_per_hour') . '</p>';
                echo '<p>' . e(app_format_money($project->project_rate_per_hour, $currency)) . '</p>';
            }
            echo '</div>';
        } ?>
        <div class="tw-flex tw-space-x-4">
            <p class="bold">
                <?= _l('project_status'); ?>
            </p>
            <p><?= e($project_status['name']); ?>
            </p>
        </div>
        <div class="tw-flex tw-space-x-4">
            <p class="bold">
                <?= _l('project_start_date'); ?>
            </p>
            <p><?= e(_d($project->start_date)); ?></p>
        </div>
        <?php if ($project->deadline) { ?>
            <div class="tw-flex tw-space-x-4">
                <p class="bold">
                    <?= _l('project_deadline'); ?>
                </p>
                <p><?= e(_d($project->deadline)); ?></p>
            </div>
        <?php } ?>
        <?php if ($project->date_finished) { ?>
            <div class="text-success tw-flex tw-space-x-4">
                <p class="bold">
                    <?= _l('project_completed_date'); ?>
                </p>
                <p><?= e(_dt($project->date_finished)); ?></p>
            </div>
        <?php } ?>
        <?php if ($project->billing_type == 1 && $project->settings->view_task_total_logged_time == 1) { ?>
            <div class="project-total-logged-hours tw-flex tw-space-x-4">
                <p class="bold">
                    <?= _l('project_overview_total_logged_hours'); ?>
                </p>
                <p><?= e(seconds_to_time_format($this->projects_model->total_logged_time($project->id))); ?>
                </p>
            </div>
        <?php } ?>
        <?php $custom_fields = get_custom_fields('projects', ['show_on_client_portal' => 1]); ?>
        <?php foreach ($custom_fields as $field) { ?>
            <?php $value = get_custom_field_value($project->id, $field['id'], 'projects');
            if ($value == '') {
                continue;
            } ?>
            <div class="tw-flex tw-space-x-4">
                <p class="bold">
                    <?= e(ucfirst($field['name'])); ?>
                </p>
                <p><?= $value; ?></p>
            </div>
        <?php } ?>
    </div>
    <div class="col-md-6">
        <div
            class="tw-rounded-md tw-border tw-border-solid tw-border-neutral-100 tw-bg-neutral-50 tw-py-2 tw-px-3 tw-mb-3">
            <div class="row">
                <div class="col-md-9">
                    <p class="project-info tw-mb-2 tw-font-medium tw-tracking-tight">
                        <?= _l('project_progress_text'); ?>
                        <span class="tw-text-neutral-500"><?= e($progress); ?>%</span>
                    </p>
                </div>
                <div class="col-md-3 text-right">
                    <i class="fa-solid fa-bars-progress text-muted" aria-hidden="true"></i>
                </div>
            </div>
            <div class="progress tw-my-0 progress-bar-mini">
                <div class="progress-bar progress-bar-success no-percent-text not-dynamic" role="progressbar"
                    aria-valuenow="<?= e($progress); ?>" aria-valuemin="0" aria-valuemax="100" style="width: 0%"
                    data-percent="<?= e($progress); ?>">
                </div>
            </div>
        </div>
        <?php if ($project->settings->view_tasks == 1) { ?>
            <div class="project-progress-bars tw-mb-3">
                <div class="tw-rounded-md tw-border tw-border-solid tw-border-neutral-100 tw-bg-neutral-50 tw-py-2 tw-px-3">
                    <div class="row">
                        <div class="col-md-9">
                            <p class="bold text-dark font-medium tw-mb-0">
                                <span dir="ltr"><?= e($tasks_not_completed); ?>
                                    /
                                    <?= e($total_tasks); ?></span>
                                <?= _l('project_open_tasks'); ?>
                            </p>
                            <p class="tw-text-neutral-600 tw-font-medium">
                                <?= e($tasks_not_completed_progress); ?>%
                            </p>
                        </div>
                        <div class="col-md-3 text-right">
                            <i class="fa-regular fa-check-circle <?= $tasks_not_completed_progress >= 100 ? 'text-success' : 'text-muted'; ?>"
                                aria-hidden="true"></i>
                        </div>
                        <div class="col-md-12">
                            <div class="progress tw-my-0 progress-bar-mini">
                                <div class="progress-bar progress-bar-success no-percent-text not-dynamic"
                                    role="progressbar" aria-valuenow="<?= e($tasks_not_completed_progress); ?>"
                                    aria-valuemin="0" aria-valuemax="100" style="width: 0%"
                                    data-percent="<?= e($tasks_not_completed_progress); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
        <?php if ($project->deadline) { ?>
            <div class="project-progress-bars">
                <div class="tw-rounded-md tw-border tw-border-solid tw-border-neutral-100 tw-bg-neutral-50 tw-py-2 tw-px-3">
                    <div class="row">
                        <div class="col-md-9">
                            <p class="bold text-dark font-medium tw-mb-0">
                                <span dir="ltr"><?= e($project_days_left); ?>
                                    /
                                    <?= e($project_total_days); ?></span>
                                <?= _l('project_days_left'); ?>
                            </p>
                            <p class="tw-text-neutral-600 tw-font-medium">
                                <?= e($project_time_left_percent); ?>%
                            </p>
                        </div>
                        <div class="col-md-3 text-right">
                            <i class="fa-regular fa-calendar-check <?= $project_time_left_percent >= 100 ? 'text-success' : 'text-muted'; ?>"
                                aria-hidden="true"></i>
                        </div>
                        <div class="col-md-12">
                            <div class="progress tw-my-0 progress-bar-mini">
                                <div class="progress-bar<?= $project_time_left_percent == 0 ? ' progress-bar-warning ' : ' progress-bar-success '; ?>no-percent-text not-dynamic"
                                    role="progressbar" aria-valuenow="<?= e($project_time_left_percent); ?>"
                                    aria-valuemin="0" aria-valuemax="100" style="width: 0%"
                                    data-percent="<?= e($project_time_left_percent); ?>">
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        <?php } ?>
    </div>

    <div class="clearfix"></div>
    <?php if ($project->settings->view_finance_overview == 1) { ?>
        <div class="col-md-12 project-overview-column">
            <div class="row">
                <div class="col-md-12">
                    <hr />
                    <?php
                    if ($project->billing_type == 3 || $project->billing_type == 2) { ?>
                        <div class="row">
                            <div class="col-md-3">
                                <?php $data = $this->projects_model->total_logged_time_by_billing_type($project->id); ?>
                                <p class="tw-mb-0 text-muted">
                                    <?= _l('project_overview_logged_hours'); ?>
                                    <span class="bold"><?= e($data['logged_time']); ?></span>
                                </p>
                                <p class="tw-font-medium tw-text-neutral-600 tw-mb-0">
                                    <?= e(app_format_money($data['total_money'], $currency)); ?>
                                </p>
                            </div>
                            <div class="col-md-3">
                                <?php $data = $this->projects_model->data_billable_time($project->id); ?>
                                <p class="text-info tw-mb-0">
                                    <?= _l('project_overview_billable_hours'); ?>
                                    <span class="bold"><?= e($data['logged_time']) ?></span>
                                </p>
                                <p class="tw-font-medium tw-text-neutral-600 tw-mb-0">
                                    <?= e(app_format_money($data['total_money'], $currency)); ?>
                                </p>
                            </div>
                            <div class="col-md-3">
                                <?php $data = $this->projects_model->data_billed_time($project->id); ?>
                                <p class="text-success tw-mb-0">
                                    <?= _l('project_overview_billed_hours'); ?>
                                    <span class="bold"><?= e($data['logged_time']); ?></span>
                                </p>
                                <p class="tw-font-medium tw-text-neutral-600 tw-mb-0">
                                    <?= e(app_format_money($data['total_money'], $currency)); ?>
                                </p>
                            </div>
                            <div class="col-md-3">
                                <?php $data = $this->projects_model->data_unbilled_time($project->id); ?>
                                <p class="text-danger tw-mb-0">
                                    <?= _l('project_overview_unbilled_hours'); ?>
                                    <span class="bold"><?= e($data['logged_time']); ?></span>
                                </p>
                                <p class="tw-font-medium tw-text-neutral-600 tw-mb-0">
                                    <?= e(app_format_money($data['total_money'], $currency)); ?>
                                </p>
                            </div>
                        </div>
                        <hr />
                    <?php } ?>
                </div>
            </div>
            <?php if ($project->settings->available_features['project_expenses'] == 1) { ?>
                <div class="row">
                    <div class="col-md-3">
                        <p class="text-muted tw-mb-0">
                            <?= _l('project_overview_expenses'); ?></span>
                        </p>
                        <p class="tw-font-medium tw-font-neutral-500 tw-mb-0">
                            <?= e(app_format_money(sum_from_table(db_prefix() . 'expenses', ['where' => ['project_id' => $project->id], 'field' => 'amount']), $currency)); ?>
                        </p>
                    </div>
                    <div class="col-md-3">
                        <p class="text-info tw-mb-0">
                            <?= _l('project_overview_expenses_billable'); ?></span>
                        </p>
                        <p class="tw-font-medium tw-font-neutral-500 tw-mb-0">
                            <?= e(app_format_money(sum_from_table(db_prefix() . 'expenses', ['where' => ['project_id' => $project->id, 'billable' => 1], 'field' => 'amount']), $currency)); ?>
                        </p>
                    </div>
                    <div class="col-md-3">
                        <p class="text-success tw-mb-0">
                            <?= _l('project_overview_expenses_billed'); ?></span>
                        </p>
                        <p class="tw-font-medium tw-font-neutral-500 tw-mb-0">
                            <?= e(app_format_money(sum_from_table(db_prefix() . 'expenses', ['where' => ['project_id' => $project->id, 'invoiceid !=' => 'NULL', 'billable' => 1], 'field' => 'amount']), $currency)); ?>
                        </p>
                    </div>
                    <div class="col-md-3">
                        <p class="text-danger tw-mb-0">
                            <?= _l('project_overview_expenses_unbilled'); ?></span>
                        </p>
                        <p class="tw-font-medium tw-font-neutral-500 tw-mb-0">
                            <?= e(app_format_money(sum_from_table(db_prefix() . 'expenses', ['where' => ['project_id' => $project->id, 'invoiceid IS NULL', 'billable' => 1], 'field' => 'amount']), $currency)); ?>
                        </p>
                    </div>
                </div>
            <?php } ?>
        </div>
    <?php } ?>
    <?php
    $fnva_scopes = [
        'all' => $this->projects_model->get_time_insights($project->id),
        'me' => $this->projects_model->get_time_insights($project->id, get_staff_user_id()),
    ];

    if ($fnva_scopes['all']['total_seconds'] > 0) {
        // Build a JS-friendly payload for both scopes (no-reload toggling).
        $fnva_payload = [];
        foreach ($fnva_scopes as $fnva_key => $fnva_ins) {
            $fnva_series_js = [];
            foreach ($fnva_ins['series'] as $fnva_day => $fnva_seconds) {
                $fnva_series_js[] = [
                    'label' => date('j/n', strtotime($fnva_day)),
                    'title' => _d($fnva_day) . ': ' . seconds_to_time_format($fnva_seconds),
                    'seconds' => (int) $fnva_seconds,
                ];
            }

            $fnva_span = ($fnva_ins['first_day'] && $fnva_ins['last_day'])
                ? (int) round((strtotime($fnva_ins['last_day']) - strtotime($fnva_ins['first_day'])) / 86400) + 1
                : $fnva_ins['days_worked'];

            $fnva_payload[$fnva_key] = [
                'cards' => [
                    'total' => seconds_to_time_format($fnva_ins['total_seconds']),
                    'days' => $fnva_ins['days_worked'] . ' ' . _l('days'),
                    'avg' => seconds_to_time_format($fnva_ins['avg_per_day']),
                    'today' => seconds_to_time_format($fnva_ins['today_seconds']),
                    'week' => seconds_to_time_format($fnva_ins['week_seconds']),
                    'month' => seconds_to_time_format($fnva_ins['month_seconds']),
                ],
                'series' => $fnva_series_js,
                'footer' => $fnva_ins['first_day']
                    ? ('Tracked from ' . _d($fnva_ins['first_day']) . ' to ' . _d($fnva_ins['last_day'])
                        . ' (' . $fnva_span . ' calendar days, ' . $fnva_ins['days_worked'] . ' active).')
                    : '',
            ];
        }

        $fnva_default = $fnva_payload['all'];
        $fnva_export_url = admin_url('projects/export_time_insights/' . $project->id);
        $fnva_card_defs = [
            'total' => ['Total time', 'text-dark'],
            'days' => ['Days worked', 'text-dark'],
            'avg' => ['Avg / working day', 'text-info'],
            'today' => ['Today', 'text-success'],
            'week' => ['This week', 'text-dark'],
            'month' => ['This month', 'text-dark'],
        ];
        ?>
        <div class="col-md-12 fnva-time-insights" data-export-url="<?= e($fnva_export_url); ?>">
            <hr />
            <div class="fnva-insights-head">
                <h4 class="tw-font-semibold tw-text-base tw-mt-0 tw-mb-0">
                    <i class="fa-regular fa-clock tw-mr-1"></i> Time insights
                </h4>
                <div class="fnva-insights-tools">
                    <div class="fnva-scope btn-group" role="group" aria-label="Time scope">
                        <button type="button" class="btn btn-default btn-xs fnva-scope-btn active"
                            data-scope="all">Everyone</button>
                        <button type="button" class="btn btn-default btn-xs fnva-scope-btn" data-scope="me">Only me</button>
                    </div>
                    <a href="<?= e($fnva_export_url); ?>?scope=all" id="fnva-export" class="btn btn-default btn-xs">
                        <i class="fa fa-download tw-mr-1"></i> Export CSV
                    </a>
                </div>
            </div>
            <div class="row">
                <?php foreach ($fnva_card_defs as $fnva_ckey => $fnva_cdef) { ?>
                    <div class="col-xs-6 col-sm-4 col-md-2 tw-mb-3">
                        <div
                            class="tw-h-full tw-rounded-md tw-border tw-border-solid tw-border-neutral-100 tw-bg-neutral-50 tw-py-2 tw-px-3">
                            <p class="text-muted tw-mb-1 tw-text-xs tw-uppercase tw-tracking-wide"><?= e($fnva_cdef[0]); ?></p>
                            <p class="bold tw-mb-0 <?= e($fnva_cdef[1]); ?>" id="fnva-v-<?= e($fnva_ckey); ?>">
                                <?= e($fnva_default['cards'][$fnva_ckey]); ?></p>
                        </div>
                    </div>
                <?php } ?>
            </div>
            <div class="tw-rounded-md tw-border tw-border-solid tw-border-neutral-100 tw-bg-neutral-50 tw-py-3 tw-px-3">
                <p class="text-muted tw-mb-3 tw-text-xs tw-uppercase tw-tracking-wide">
                    Daily hours &middot; last 14 days
                </p>
                <div class="fnva-daybars" id="fnva-daybars" role="img" aria-label="Daily logged hours for the last 14 days">
                    <?php
                    $fnva_max = 1;
                    foreach ($fnva_default['series'] as $fnva_pt) {
                        $fnva_max = max($fnva_max, $fnva_pt['seconds']);
                    }
                    foreach ($fnva_default['series'] as $fnva_pt) {
                        $fnva_pct = (int) round(($fnva_pt['seconds'] / $fnva_max) * 100);
                        $fnva_h = $fnva_pt['seconds'] > 0 ? max($fnva_pct, 4) : 0; ?>
                        <div class="fnva-daybar" title="<?= e($fnva_pt['title']); ?>">
                            <div class="fnva-daybar-track">
                                <div class="fnva-daybar-fill<?= $fnva_pt['seconds'] > 0 ? '' : ' is-empty'; ?>"
                                    style="height: <?= e($fnva_h); ?>%"></div>
                            </div>
                            <span class="fnva-daybar-label"><?= e($fnva_pt['label']); ?></span>
                        </div>
                    <?php } ?>
                </div>
            </div>
            <p class="text-muted tw-mt-2 tw-mb-0 tw-text-xs" id="fnva-insight-footer"><?= e($fnva_default['footer']); ?></p>
        </div>
        <style>
            .fnva-insights-head {
                display: flex;
                align-items: center;
                justify-content: space-between;
                flex-wrap: wrap;
                gap: 10px;
                margin-bottom: 16px;
            }

            .fnva-insights-tools {
                display: flex;
                align-items: center;
                gap: 8px;
            }

            .fnva-scope-btn.active {
                color: #fff;
                background: #ed1c24;
                border-color: #ed1c24;
            }

            .fnva-daybars {
                display: flex;
                align-items: flex-end;
                gap: 6px;
                height: 132px;
            }

            .fnva-daybar {
                display: flex;
                flex: 1 1 0;
                flex-direction: column;
                align-items: center;
                min-width: 0;
            }

            .fnva-daybar-track {
                width: 100%;
                max-width: 34px;
                height: 104px;
                display: flex;
                align-items: flex-end;
                justify-content: center;
                background: rgba(148, 163, 184, .16);
                border-radius: 6px;
                overflow: hidden;
            }

            .fnva-daybar-fill {
                width: 100%;
                min-height: 3px;
                background: linear-gradient(180deg, #ff4b52, #ed1c24);
                border-radius: 6px 6px 0 0;
                transition: height .5s cubic-bezier(.2, .8, .2, 1);
            }

            .fnva-daybar-fill.is-empty {
                background: transparent;
            }

            .fnva-daybar-label {
                margin-top: 6px;
                color: #94a3b8;
                font-size: 10px;
                white-space: nowrap;
            }

            @media (prefers-reduced-motion: reduce) {
                .fnva-daybar-fill {
                    transition: none;
                }
            }
        </style>
        <script>
            (function () {
                'use strict';
                var DATA = <?= json_encode($fnva_payload); ?>;
                var root = document.querySelector('.fnva-time-insights');
                if (!root || !DATA) {
                    return;
                }
                var exportBase = root.getAttribute('data-export-url');
                var exportLink = document.getElementById('fnva-export');
                var barsWrap = document.getElementById('fnva-daybars');
                var footer = document.getElementById('fnva-insight-footer');
                var cardKeys = ['total', 'days', 'avg', 'today', 'week', 'month'];

                function escapeHtml(str) {
                    return String(str).replace(/[&<>"']/g, function (c) {
                        return { '&': '&amp;', '<': '&lt;', '>': '&gt;', '"': '&quot;', "'": '&#39;' }[c];
                    });
                }

                function render(scope) {
                    var d = DATA[scope];
                    if (!d) {
                        return;
                    }
                    cardKeys.forEach(function (k) {
                        var el = document.getElementById('fnva-v-' + k);
                        if (el) {
                            el.textContent = d.cards[k];
                        }
                    });

                    var max = 1;
                    d.series.forEach(function (pt) { max = Math.max(max, pt.seconds); });
                    var html = '';
                    d.series.forEach(function (pt) {
                        var pct = Math.round((pt.seconds / max) * 100);
                        var h = pt.seconds > 0 ? Math.max(pct, 4) : 0;
                        html += '<div class="fnva-daybar" title="' + escapeHtml(pt.title) + '">' +
                            '<div class="fnva-daybar-track"><div class="fnva-daybar-fill' +
                            (pt.seconds > 0 ? '' : ' is-empty') + '" style="height:' + h + '%"></div></div>' +
                            '<span class="fnva-daybar-label">' + escapeHtml(pt.label) + '</span></div>';
                    });
                    if (barsWrap) {
                        barsWrap.innerHTML = html;
                    }
                    if (footer) {
                        footer.textContent = d.footer;
                    }
                    if (exportLink && exportBase) {
                        exportLink.href = exportBase + '?scope=' + scope;
                    }
                }

                root.querySelectorAll('.fnva-scope-btn').forEach(function (btn) {
                    btn.addEventListener('click', function () {
                        root.querySelectorAll('.fnva-scope-btn').forEach(function (b) {
                            b.classList.remove('active');
                        });
                        btn.classList.add('active');
                        render(btn.getAttribute('data-scope'));
                    });
                });
            }());
        </script>
    <?php } ?>
    <div class="col-md-12">
        <hr />
    </div>
    <div class="clearfix"></div>
    <div class="col-md-12">
        <h4 class="tw-font-semibold tw-text-base tw-mt-0 tw-mb-4">
            <?= _l('project_description'); ?>
        </h4>
        <div class="tc-content project-description tw-text-neutral-600">
            <?php if (empty($project->description)) { ?>
                <p class="text-center tw-mb-0">
                    <?= _l('no_description_project'); ?>
                </p>
            <?php } ?>
            <?= check_for_links($project->description); ?>
        </div>
    </div>
</div>