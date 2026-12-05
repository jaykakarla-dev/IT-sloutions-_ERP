<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<script>
    var weekly_payments_statistics;
    var monthly_payments_statistics;
    var user_dashboard_visibility = <?php echo $user_dashboard_visibility; ?>;
    $(function () {
        $("[data-container]").sortable({
            connectWith: "[data-container]",
            helper: 'clone',
            handle: '.widget-dragger',
            tolerance: 'pointer',
            forcePlaceholderSize: true,
            placeholder: 'placeholder-dashboard-widgets',
            start: function (event, ui) {
                $("body,#wrapper").addClass('noscroll');
                $('body').find('[data-container]').css('min-height', '20px');
            },
            stop: function (event, ui) {
                $("body,#wrapper").removeClass('noscroll');
                $('body').find('[data-container]').removeAttr('style');
            },
            update: function (event, ui) {
                if (this === ui.item.parent()[0]) {
                    var data = {};
                    $.each($("[data-container]"), function () {
                        var cId = $(this).attr('data-container');
                        data[cId] = $(this).sortable('toArray');
                        if (data[cId].length == 0) {
                            data[cId] = 'empty';
                        }
                    });
                    $.post(admin_url + 'staff/save_dashboard_widgets_order', data, "json");
                }
            }
        });

        // Read more for dashboard todo items
        $('.read-more').readmore({
            collapsedHeight: 150,
            moreLink: "<a href=\"#\"><?php echo _l('read_more'); ?></a>",
            lessLink: "<a href=\"#\"><?php echo _l('show_less'); ?></a>",
        });

        $('body').on('click', '#viewWidgetableArea', function (e) {
            e.preventDefault();

            if (!$(this).hasClass('preview')) {
                $(this).html("<?php echo _l('hide_widgetable_area'); ?>");
                $('[data-container]').append(
                    '<div class="placeholder-dashboard-widgets pl-preview"></div>');
            } else {
                $(this).html("<?php echo _l('view_widgetable_area'); ?>");
                $('[data-container]').find('.pl-preview').remove();
            }

            $('[data-container]').toggleClass('preview-widgets');
            $(this).toggleClass('preview');
        });

        var $widgets = $('.widget');
        var widgetsOptionsHTML = '';
        widgetsOptionsHTML += '<div id="dashboard-options">';
        widgetsOptionsHTML +=
            "<div class=\"tw-flex tw-space-x-4 tw-items-center\"><h4 class='tw-font-medium tw-text-neutral-600 tw-text-lg'><i class='fa-regular fa-circle-question' data-toggle='tooltip' data-placement=\"bottom\" data-title=\"<?php echo _l('widgets_visibility_help_text'); ?>\"></i> <?php echo _l('widgets'); ?></h4><a href=\"<?php echo admin_url('staff/reset_dashboard'); ?>\" class=\"tw-text-sm\"><?php echo _l('reset_dashboard'); ?></a>";

        widgetsOptionsHTML +=
            ' <a href=\"#\" id="viewWidgetableArea" class=\"tw-text-sm\"><?php echo _l('view_widgetable_area'); ?></a></div>';

        $.each($widgets, function () {
            var widget = $(this);
            var widgetOptionsHTML = '';
            if (widget.data('name') && widget.html().trim().length > 0) {
                widgetOptionsHTML += '<div class="checkbox">';
                var wID = widget.attr('id');
                wID = wID.split('widget-');
                wID = wID[wID.length - 1];
                var checked = ' ';
                var db_result = $.grep(user_dashboard_visibility, function (e) {
                    return e.id == wID;
                });
                if (db_result.length >= 0) {
                    // no options saved or really visible
                    if (typeof (db_result[0]) == 'undefined' || db_result[0]['visible'] == 1) {
                        checked = ' checked ';
                    }
                }
                widgetOptionsHTML += '<input type="checkbox" class="widget-visibility" value="' + wID +
                    '"' + checked + 'id="widget_option_' + wID + '" name="dashboard_widgets[' + wID + ']">';
                widgetOptionsHTML += '<label for="widget_option_' + wID + '">' + widget.data('name') +
                    '</label>';
                widgetOptionsHTML += '</div>';
            }
            widgetsOptionsHTML += widgetOptionsHTML;
        });

        $('.screen-options-area').append(widgetsOptionsHTML);
        $('body').find('#dashboard-options input.widget-visibility').on('change', function () {
            if ($(this).prop('checked') == false) {
                $('#widget-' + $(this).val()).addClass('hide');
            } else {
                $('#widget-' + $(this).val()).removeClass('hide');
            }

            var data = {};
            var options = $('#dashboard-options input[type="checkbox"]').map(function () {
                return {
                    id: this.value,
                    visible: this.checked ? 1 : 0
                };
            }).get();

            data.widgets = options;
            /*
                    if (typeof(csrfData) !== 'undefined') {
                        data[csrfData['token_name']] = csrfData['hash'];
                    }
            */
            $.post(admin_url + 'staff/save_dashboard_widgets_visibility', data).fail(function (data) {
                // Demo usage, prevent multiple alerts
                if ($('body').find('.float-alert').length == 0) {
                    alert_float('danger', data.responseText);
                }
            });
        });

        var tickets_chart_departments = $('#tickets-awaiting-reply-by-department');
        var tickets_chart_status = $('#tickets-awaiting-reply-by-status');
        var leads_chart = $('#leads_status_stats');
        var projects_chart = $('#projects_status_stats');
        var falconova_dashboard_charts = [];
        var falconova_reduced_motion = window.matchMedia &&
            window.matchMedia('(prefers-reduced-motion: reduce)').matches;

        function falconova_chart_theme() {
            var dark = document.documentElement.getAttribute('data-theme') === 'dark';
            return {
                text: dark ? '#c9ced7' : '#667085',
                surface: dark ? '#15181e' : '#ffffff',
                tooltip: dark ? '#f6f7f9' : '#101216',
                tooltipText: dark ? '#101216' : '#ffffff'
            };
        }

        if (typeof Chart !== 'undefined' && !Chart.falconovaCenterPluginRegistered) {
            Chart.pluginService.register({
                beforeDraw: function (chart) {
                    if (!chart.config.options.falconovaCenterText || chart.config.type !== 'doughnut') {
                        return;
                    }

                    var meta = chart.getDatasetMeta(0);
                    if (!meta || !meta.data || !meta.data.length || !meta.data[0]._model) {
                        return;
                    }

                    var values = chart.config.data.datasets[0].data || [];
                    var total = values.reduce(function (sum, value) {
                        var number = Number(value);
                        return sum + (isNaN(number) ? 0 : number);
                    }, 0);
                    var model = meta.data[0]._model;
                    var theme = falconova_chart_theme();
                    var radius = Math.max(model.innerRadius || 36, 36);
                    var ctx = chart.chart.ctx;

                    ctx.save();
                    ctx.textAlign = 'center';
                    ctx.textBaseline = 'middle';
                    ctx.fillStyle = theme.tooltip;
                    ctx.font = '700 ' + Math.max(20, Math.round(radius * .42)) + 'px Inter, sans-serif';
                    ctx.fillText(total.toLocaleString(), model.x, model.y - 6);
                    ctx.fillStyle = theme.text;
                    ctx.font = '600 10px Inter, sans-serif';
                    ctx.fillText(chart.config.options.falconovaCenterLabel.toUpperCase(), model.x, model.y + 17);
                    ctx.restore();
                }
            });
            Chart.falconovaCenterPluginRegistered = true;
        }

        function falconova_doughnut_options(onClick) {
            var theme = falconova_chart_theme();
            var options = {
                responsive: true,
                maintainAspectRatio: false,
                cutoutPercentage: 76,
                falconovaCenterText: true,
                falconovaCenterLabel: <?php echo json_encode(_l('total')); ?>,
                animation: {
                    duration: falconova_reduced_motion ? 0 : 720,
                    easing: 'easeOutQuart',
                    animateRotate: !falconova_reduced_motion,
                    animateScale: false
                },
                hover: {
                    mode: 'nearest',
                    intersect: true,
                    animationDuration: falconova_reduced_motion ? 0 : 160
                },
                legend: {
                    display: true,
                    position: 'bottom',
                    labels: {
                        fontColor: theme.text,
                        fontFamily: 'Inter, sans-serif',
                        fontSize: 11,
                        usePointStyle: true,
                        boxWidth: 8,
                        padding: 16
                    }
                },
                tooltips: {
                    backgroundColor: theme.tooltip,
                    titleFontColor: theme.tooltipText,
                    bodyFontColor: theme.tooltipText,
                    titleFontFamily: 'Inter, sans-serif',
                    bodyFontFamily: 'Inter, sans-serif',
                    cornerRadius: 10,
                    xPadding: 12,
                    yPadding: 10,
                    displayColors: true,
                    callbacks: {
                        label: function (item, data) {
                            var label = data.labels[item.index] || '';
                            var value = data.datasets[item.datasetIndex].data[item.index];
                            return ' ' + label + ': ' + value;
                        }
                    }
                }
            };

            if (typeof onClick === 'function') {
                options.onClick = onClick;
            }

            return options;
        }

        function falconova_create_doughnut($canvas, data, onClick) {
            if (!$canvas.length) {
                return null;
            }

            var theme = falconova_chart_theme();
            $.each(data.datasets || [], function (_, dataset) {
                dataset.borderColor = theme.surface;
                dataset.hoverBorderColor = theme.surface;
                dataset.borderWidth = 3;
                dataset.hoverBorderWidth = 3;
            });

            var chart = new Chart($canvas[0], {
                type: 'doughnut',
                data: data,
                options: falconova_doughnut_options(onClick)
            });
            falconova_dashboard_charts.push(chart);
            return chart;
        }

        falconova_create_doughnut(
            tickets_chart_departments,
            <?php echo $tickets_awaiting_reply_by_department; ?>
        );
        falconova_create_doughnut(
            tickets_chart_status,
            <?php echo $tickets_reply_by_status; ?>,
            function (evt) { onChartClickRedirect(evt, this); }
        );
        falconova_create_doughnut(
            leads_chart,
            <?php echo $leads_status_stats; ?>,
            function (evt) { onChartClickRedirect(evt, this); }
        );
        falconova_create_doughnut(
            projects_chart,
            <?php echo $projects_status_stats; ?>,
            function (evt) { onChartClickRedirect(evt, this); }
        );

        $('[data-container]').on('sortstop.falconovaCharts', function () {
            window.setTimeout(function () {
                $.each(falconova_dashboard_charts, function (_, chart) { chart.resize(); });
            }, 80);
        });

        var falconova_chart_resize_timer;
        $(window).on('resize.falconovaCharts', function () {
            window.clearTimeout(falconova_chart_resize_timer);
            falconova_chart_resize_timer = window.setTimeout(function () {
                $.each(falconova_dashboard_charts, function (_, chart) { chart.resize(); });
            }, 140);
        });

        if ('MutationObserver' in window) {
            new MutationObserver(function () {
                var theme = falconova_chart_theme();
                $.each(falconova_dashboard_charts, function (_, chart) {
                    chart.options.legend.labels.fontColor = theme.text;
                    $.each(chart.data.datasets || [], function (__, dataset) {
                        dataset.borderColor = theme.surface;
                        dataset.hoverBorderColor = theme.surface;
                    });
                    chart.update(0);
                });
            }).observe(document.documentElement, {
                attributes: true,
                attributeFilter: ['data-theme']
            });
        }

        if ($(window).width() < 500) {
            // Fix for small devices weekly payment statistics
            $('#payment-statistics').attr('height', '250');
        }

        fix_user_data_widget_tabs();
        $(window).on('resize', function () {
            $('.horizontal-scrollable-tabs ul.nav-tabs-horizontal').removeAttr('style');
            fix_user_data_widget_tabs();
        });
        // Payments statistics
        init_weekly_payment_statistics(<?php echo $weekly_payment_stats; ?>);

        $('select[name="currency"]').on('change', function () {
            let $activeChart = $('#Payment-chart-name').data('active-chart');

            if (typeof (weekly_payments_statistics) !== 'undefined') {
                weekly_payments_statistics.destroy();
            }

            if (typeof (monthly_payments_statistics) !== 'undefined') {
                monthly_payments_statistics.destroy();
            }

            if ($activeChart == 'weekly') {
                init_weekly_payment_statistics();
            } else if ($activeChart == 'monthly') {
                init_monthly_payment_statistics();
            }

        });
    });

    function fix_user_data_widget_tabs() {
        if ((app.browser != 'firefox' &&
            isRTL == 'false' && is_mobile()) || (app.browser == 'firefox' &&
                isRTL == 'false' && is_mobile())) {
            $('.horizontal-scrollable-tabs ul.nav-tabs-horizontal').css('margin-bottom', '26px');
        }
    }

    function falconova_payment_chart_options() {
        var dark = document.documentElement.getAttribute('data-theme') === 'dark';
        var text = dark ? '#aeb6c3' : '#6e7685';
        var grid = dark ? 'rgba(255,255,255,.07)' : 'rgba(16,18,22,.065)';
        var tooltip = dark ? '#f6f7f9' : '#101216';
        var tooltipText = dark ? '#101216' : '#ffffff';

        return {
            responsive: true,
            maintainAspectRatio: true,
            animation: {
                duration: window.matchMedia && window.matchMedia('(prefers-reduced-motion: reduce)').matches ? 0 : 650,
                easing: 'easeOutQuart'
            },
            legend: { display: false },
            tooltips: {
                backgroundColor: tooltip,
                titleFontColor: tooltipText,
                bodyFontColor: tooltipText,
                titleFontFamily: 'Inter, sans-serif',
                bodyFontFamily: 'Inter, sans-serif',
                cornerRadius: 10,
                xPadding: 12,
                yPadding: 10
            },
            scales: {
                xAxes: [{
                    gridLines: { display: false, drawBorder: false },
                    ticks: { fontColor: text, fontFamily: 'Inter, sans-serif', fontSize: 10 }
                }],
                yAxes: [{
                    gridLines: { color: grid, drawBorder: false, zeroLineColor: grid },
                    ticks: {
                        beginAtZero: true,
                        fontColor: text,
                        fontFamily: 'Inter, sans-serif',
                        fontSize: 10,
                        padding: 8
                    }
                }]
            }
        };
    }

    function falconova_prepare_payment_data(data) {
        $.each(data.datasets || [], function (index, dataset) {
            if (!dataset.backgroundColor) {
                dataset.backgroundColor = index === 0 ? 'rgba(237,28,36,.86)' : 'rgba(17,24,39,.74)';
            }
            dataset.borderWidth = 0;
            dataset.hoverBackgroundColor = index === 0 ? '#ed1c24' : '#111827';
            dataset.barPercentage = .68;
            dataset.categoryPercentage = .72;
        });
        return data;
    }

    function init_weekly_payment_statistics(data) {
        if ($('#payment-statistics').length > 0) {
            if (typeof (weekly_payments_statistics) !== 'undefined') {
                weekly_payments_statistics.destroy();
            }

            if (typeof (data) == 'undefined') {
                var currency = $('select[name="currency"]').val();
                $.get(admin_url + 'dashboard/weekly_payments_statistics/' + currency, function (response) {
                    weekly_payments_statistics = new Chart($('#payment-statistics')[0], {
                        type: 'bar',
                        data: falconova_prepare_payment_data(response),
                        options: falconova_payment_chart_options()
                    });
                }, 'json');
            } else {
                weekly_payments_statistics = new Chart($('#payment-statistics')[0], {
                    type: 'bar',
                    data: falconova_prepare_payment_data(data),
                    options: falconova_payment_chart_options()
                });
            }
        }
    }

    function init_monthly_payment_statistics() {
        if ($('#payment-statistics').length > 0) {
            if (typeof (monthly_payments_statistics) !== 'undefined') {
                monthly_payments_statistics.destroy();
            }

            var currency = $('select[name="currency"]').val();
            $.get(admin_url + 'dashboard/monthly_payments_statistics/' + currency, function (response) {
                monthly_payments_statistics = new Chart($('#payment-statistics')[0], {
                    type: 'bar',
                    data: falconova_prepare_payment_data(response),
                    options: falconova_payment_chart_options()
                });
            }, 'json');
        }
    }

    function update_payment_statistics(el) {
        var type = $(el).data('type');
        var $chartNameWrapper = $('#Payment-chart-name');
        $chartNameWrapper.data('active-chart', type);
        $chartNameWrapper.text($(el).text());

        if (typeof (weekly_payments_statistics) !== 'undefined') {
            weekly_payments_statistics.destroy();
        }
        if (typeof (monthly_payments_statistics) !== 'undefined') {
            monthly_payments_statistics.destroy();
        }

        if (type == 'weekly') {
            init_weekly_payment_statistics();
        } else if (type == 'monthly') {
            init_monthly_payment_statistics();
        }
    }

    function update_tickets_report_table(el) {
        var $el = $(el);
        var type = $el.data('type')
        $('#tickets-report-mode-name').text($el.text())

        $('#tickets-report-table-wrapper').load(admin_url + 'dashboard/ticket_widget/' + type, function (data) {
            $('.table-ticket-reports').dataTable().fnDestroy()
            initDataTableInline('.table-ticket-reports')
        });
        return false
    }
</script>