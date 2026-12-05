<?php defined('BASEPATH') or exit('No direct script access allowed'); ?>
<?php init_head(); ?>
<style id="fnva-dashboard-modern">
    /*
     * Falconova CRM - Dashboard redesign
     * Design system: "Soft UI Evolution" (UI/UX Pro Max)
     *   - Falconova brand red #ED1C24 on near-black + light neutrals
     *   - Fira Sans typography, soft layered shadows, 200-300ms transitions
     *   - Motion: staggered scale+rise entrance with gentle overshoot (back.out)
     * Everything is scoped to the dashboard content surface so the sidebar,
     * top navbar and all app logic remain untouched. Fully visible without JS.
     */
    #wrapper .content {
        /* Dashboard tokens inherit the global theme so light/dark stay synchronized. */
        --fnva-primary: var(--fn-brand);
        --fnva-secondary: #F04438;
        --fnva-accent: var(--fn-text);
        --fnva-bg: var(--fn-bg);
        --fnva-surface: var(--fn-surface);
        --fnva-fg: var(--fn-text);
        --fnva-muted-fg: var(--fn-muted);
        --fnva-muted: var(--fn-surface-soft);
        --fnva-border: var(--fn-border);
        --fnva-danger: #DC2626;
        --fnva-amber: #D97706;
        --fnva-violet: #7C3AED;
        --fnva-radius: 18px;
        --fnva-radius-sm: 12px;
        --fnva-shadow-sm: var(--fn-shadow-sm);
        --fnva-shadow-md: var(--fn-shadow-md);
        --fnva-shadow-lg: var(--fn-shadow-lg);
        --fnva-ease: cubic-bezier(.22, .61, .36, 1);
        --fnva-ease-back: cubic-bezier(.34, 1.42, .64, 1);
        font-family: Inter, -apple-system, BlinkMacSystemFont, 'Segoe UI', Roboto, Helvetica, Arial, sans-serif;
        color: var(--fnva-fg);
    }

    /* Dashboard surface background */
    #wrapper .content {
        background:
            radial-gradient(1200px 420px at 100% -8%, rgba(237, 28, 36, .06), transparent 60%),
            radial-gradient(900px 380px at -5% 0%, rgba(17, 17, 17, .04), transparent 55%),
            var(--fnva-bg);
        padding-bottom: 28px;
    }

    #wrapper .content h1,
    #wrapper .content h2,
    #wrapper .content h3,
    #wrapper .content h4,
    #wrapper .content h5,
    #wrapper .content .bold,
    #wrapper .content strong {
        font-family: 'Fira Sans', sans-serif;
        letter-spacing: -.01em;
    }

    /* ---------- Quick actions command bar ---------- */
    #wrapper .content .fnva-actions {
        display: flex;
        align-items: center;
        gap: 16px;
        flex-wrap: wrap;
        margin: 0 0 20px;
        padding: 14px 16px;
        background: var(--fnva-surface);
        border: 1px solid var(--fnva-border);
        border-radius: var(--fnva-radius);
        box-shadow: var(--fnva-shadow-sm);
    }

    #wrapper .content .fnva-actions-label {
        font-size: 11px;
        font-weight: 700;
        text-transform: uppercase;
        letter-spacing: .12em;
        color: var(--fnva-muted-fg);
        padding-left: 4px;
    }

    #wrapper .content .fnva-actions-list {
        display: flex;
        gap: 10px;
        flex-wrap: wrap;
    }

    #wrapper .content .fnva-action {
        display: inline-flex;
        align-items: center;
        gap: 8px;
        padding: 9px 15px;
        border-radius: 12px;
        font-size: 13.5px;
        font-weight: 600;
        color: var(--fnva-fg);
        background: var(--fnva-muted);
        border: 1px solid var(--fnva-border);
        text-decoration: none;
        transition: transform .18s var(--fnva-ease-back), box-shadow .18s ease, background-color .18s ease, color .18s ease, border-color .18s ease;
    }

    #wrapper .content .fnva-action .fnva-action-icon {
        width: 18px;
        height: 18px;
        color: var(--fnva-primary);
        transition: color .18s ease, transform .18s var(--fnva-ease-back);
    }

    #wrapper .content .fnva-action:hover {
        transform: translateY(-2px);
        background: var(--fnva-primary);
        border-color: var(--fnva-primary);
        color: #fff;
        box-shadow: 0 10px 22px -10px rgba(237, 28, 36, .55);
    }

    #wrapper .content .fnva-action:hover .fnva-action-icon {
        color: #fff;
        transform: scale(1.08);
    }

    /* KPI count-up: keep numbers steady while animating */
    #wrapper .content .fnva-counting {
        font-variant-numeric: tabular-nums;
    }

    /* ---------- Cards ---------- */
    #wrapper .content .panel_s {
        background: var(--fnva-surface);
        border: 1px solid var(--fnva-border);
        border-radius: var(--fnva-radius);
        box-shadow: var(--fnva-shadow-sm);
        transition: transform .28s var(--fnva-ease), box-shadow .28s ease, border-color .28s ease;
    }

    #wrapper .content .panel_s:hover {
        transform: translateY(-5px);
        box-shadow: var(--fnva-shadow-lg);
        border-color: rgba(237, 28, 36, .30);
    }

    #wrapper .content .panel_s .panel-heading,
    #wrapper .content .panel_s .panel-body {
        border-radius: var(--fnva-radius);
    }

    /* Panel/section titles */
    #wrapper .content .panel_s .panel-title,
    #wrapper .content ._dashboard_heading,
    #wrapper .content .panel-full-width-heading>h4 {
        font-weight: 600;
        color: var(--fnva-fg);
    }

    /* ---------- Top KPI stat cards ---------- */
    #wrapper .content .top_stats_wrapper {
        position: relative;
        overflow: hidden;
        background: var(--fnva-surface);
        border: 1px solid var(--fnva-border);
        border-radius: var(--fnva-radius);
        box-shadow: var(--fnva-shadow-sm);
        padding: 18px 18px 16px;
        transition: transform .28s var(--fnva-ease-back), box-shadow .28s ease;
    }

    #wrapper .content .top_stats_wrapper::before {
        content: "";
        position: absolute;
        inset: 0 0 auto 0;
        height: 4px;
        background: linear-gradient(90deg, var(--fnva-primary), var(--fnva-secondary));
        transform: scaleX(0);
        transform-origin: left;
        transition: transform .35s var(--fnva-ease);
    }

    #wrapper .content .top_stats_wrapper:hover {
        transform: translateY(-6px);
        box-shadow: var(--fnva-shadow-lg);
    }

    #wrapper .content .top_stats_wrapper:hover::before {
        transform: scaleX(1);
    }

    /* Per-KPI accent colouring */
    #wrapper .content .quick-stats-leads .top_stats_wrapper::before {
        background: linear-gradient(90deg, var(--fnva-amber), #F59E0B);
    }

    #wrapper .content .quick-stats-projects .top_stats_wrapper::before {
        background: linear-gradient(90deg, var(--fnva-violet), #A855F7);
    }

    #wrapper .content .quick-stats-tasks .top_stats_wrapper::before {
        background: linear-gradient(90deg, var(--fnva-accent), #10B981);
    }

    /* ---------- Progress bars ---------- */
    #wrapper .content .progress {
        background-color: var(--fnva-muted);
        border-radius: 999px;
        overflow: hidden;
    }

    #wrapper .content .progress-bar {
        border-radius: 999px;
        transition: width 1.1s var(--fnva-ease);
    }

    /* ---------- Tables ---------- */
    #wrapper .content .table>thead>tr>th {
        border-bottom: 1px solid var(--fnva-border);
        color: var(--fnva-muted-fg);
        font-size: 12px;
        font-weight: 600;
        text-transform: uppercase;
        letter-spacing: .04em;
    }

    #wrapper .content .table>tbody>tr {
        transition: background-color .18s ease;
    }

    #wrapper .content .table>tbody>tr:hover {
        background-color: var(--fnva-muted);
    }

    /* ---------- Buttons & interactive ---------- */
    #wrapper .content .btn {
        border-radius: 10px;
        transition: transform .16s ease, box-shadow .16s ease, background-color .16s ease, color .16s ease, filter .16s ease;
    }

    #wrapper .content .btn:hover {
        transform: translateY(-1px);
        filter: saturate(1.05);
    }

    #wrapper .content .btn-primary {
        background-color: var(--fnva-primary);
        border-color: var(--fnva-primary);
    }

    #wrapper .content a {
        transition: color .16s ease;
    }

    /* Accessible focus rings */
    #wrapper .content a:focus-visible,
    #wrapper .content .btn:focus-visible,
    #wrapper .content button:focus-visible {
        outline: 2px solid var(--fnva-primary);
        outline-offset: 2px;
        border-radius: 8px;
    }

    /* ---------- Entrance motion (scroll-reveal, gated behind .fnva-anim) ----------
     * Hidden = opacity:0 only. Motion runs via the .fnva-reveal keyframe, which JS
     * removes on animationend and swaps for .fnva-shown. That means the resting
     * state carries NO transform, so :hover lift keeps working after entrance.
     */
    #wrapper.fnva-anim .content .fnva-actions,
    #wrapper.fnva-anim .content .top_stats_wrapper,
    #wrapper.fnva-anim .content .panel_s {
        opacity: 0;
    }

    #wrapper.fnva-anim .content .fnva-reveal {
        animation: fnvaRise .55s var(--fnva-ease-back) both;
    }

    #wrapper.fnva-anim .content .fnva-shown {
        opacity: 1;
    }

    @keyframes fnvaRise {
        from {
            opacity: 0;
            transform: translateY(18px) scale(.96);
        }

        to {
            opacity: 1;
            transform: none;
        }
    }

    /* ---------- Accessibility: reduced motion ---------- */
    @media (prefers-reduced-motion: reduce) {

        #wrapper.fnva-anim .content .fnva-actions,
        #wrapper.fnva-anim .content .top_stats_wrapper,
        #wrapper.fnva-anim .content .panel_s {
            animation: none !important;
            opacity: 1 !important;
            transform: none !important;
        }

        #wrapper .content .panel_s:hover,
        #wrapper .content .top_stats_wrapper:hover,
        #wrapper .content .fnva-action:hover {
            transform: none;
        }

        #wrapper .content .top_stats_wrapper::before {
            transition: none;
        }
    }
</style>
<link rel="stylesheet"
    href="<?php echo base_url('assets/css/dashboard-pro.css') . '?v=' . filemtime(FCPATH . 'assets/css/dashboard-pro.css'); ?>">
<div id="wrapper">
    <div class="screen-options-area"></div>
    <div class="screen-options-btn">
        <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.5" stroke="currentColor"
            class="tw-w-5 tw-h-5 ltr:tw-mr-1 rtl:tw-ml-1">
            <path stroke-linecap="round" stroke-linejoin="round"
                d="M9.594 3.94c.09-.542.56-.94 1.11-.94h2.593c.55 0 1.02.398 1.11.94l.213 1.281c.063.374.313.686.645.87.074.04.147.083.22.127.324.196.72.257 1.075.124l1.217-.456a1.125 1.125 0 011.37.49l1.296 2.247a1.125 1.125 0 01-.26 1.431l-1.003.827c-.293.24-.438.613-.431.992a6.759 6.759 0 010 .255c-.007.378.138.75.43.99l1.005.828c.424.35.534.954.26 1.43l-1.298 2.247a1.125 1.125 0 01-1.369.491l-1.217-.456c-.355-.133-.75-.072-1.076.124a6.57 6.57 0 01-.22.128c-.331.183-.581.495-.644.869l-.213 1.28c-.09.543-.56.941-1.11.941h-2.594c-.55 0-1.02-.398-1.11-.94l-.213-1.281c-.062-.374-.312-.686-.644-.87a6.52 6.52 0 01-.22-.127c-.325-.196-.72-.257-1.076-.124l-1.217.456a1.125 1.125 0 01-1.369-.49l-1.297-2.247a1.125 1.125 0 01.26-1.431l1.004-.827c.292-.24.437-.613.43-.992a6.932 6.932 0 010-.255c.007-.378-.138-.75-.43-.99l-1.004-.828a1.125 1.125 0 01-.26-1.43l1.297-2.247a1.125 1.125 0 011.37-.491l1.216.456c.356.133.751.072 1.076-.124.072-.044.146-.087.22-.128.332-.183.582-.495.644-.869l.214-1.281z" />
            <path stroke-linecap="round" stroke-linejoin="round" d="M15 12a3 3 0 11-6 0 3 3 0 016 0z" />
        </svg>

        <?= _l('dashboard_options'); ?>
    </div>
    <div class="content">
        <div class="row">
            <?php $this->load->view('admin/includes/alerts'); ?>

            <?php hooks()->do_action('before_start_render_dashboard_content'); ?>

            <div class="clearfix"></div>

            <?php
            // Permission-aware quick actions.
            $fnva_actions = [];
            if (function_exists('staff_can')) {
                if (staff_can('create', 'invoices')) {
                    $fnva_actions[] = ['url' => admin_url('invoices/invoice'), 'label' => 'New Invoice', 'icon' => 'M19 7.5v9A2.25 2.25 0 0116.75 18.75h-9.5A2.25 2.25 0 015 16.5v-9A2.25 2.25 0 017.25 5.25h9.5A2.25 2.25 0 0119 7.5zM9 9.75h6M9 12.75h6M9 15.75h3'];
                }
                if (staff_can('create', 'estimates')) {
                    $fnva_actions[] = ['url' => admin_url('estimates/estimate'), 'label' => 'New Estimate', 'icon' => 'M9 12.75L11.25 15 15 9.75M21 12a9 9 0 11-18 0 9 9 0 0118 0z'];
                }
                if (staff_can('create', 'customers')) {
                    $fnva_actions[] = ['url' => admin_url('clients/client'), 'label' => 'New Customer', 'icon' => 'M18 7.5v3m0 0v3m0-3h3m-3 0h-3m-2.25-4.125a3.375 3.375 0 11-6.75 0 3.375 3.375 0 016.75 0zM3 19.235v-.11a6.375 6.375 0 0112.75 0v.109A12.318 12.318 0 019.374 21c-2.331 0-4.512-.645-6.374-1.766z'];
                }
                if (staff_can('create', 'projects')) {
                    $fnva_actions[] = ['url' => admin_url('projects/project'), 'label' => 'New Project', 'icon' => 'M2.25 12.75V12A2.25 2.25 0 014.5 9.75h15A2.25 2.25 0 0121.75 12v.75m-8.69-6.44l-2.12-2.12a1.5 1.5 0 00-1.061-.44H4.5A2.25 2.25 0 002.25 6v12a2.25 2.25 0 002.25 2.25h15A2.25 2.25 0 0021.75 18V9a2.25 2.25 0 00-2.25-2.25h-5.379a1.5 1.5 0 01-1.06-.44z'];
                }
                if (staff_can('view', 'leads') || staff_can('view_own', 'leads')) {
                    $fnva_actions[] = ['url' => admin_url('leads'), 'label' => 'Leads', 'icon' => 'M15.042 21.672L13.684 16.6m0 0l-2.51 2.225.569-9.47 5.227 7.917-3.286-.672zm-7.518-.267A8.25 8.25 0 1120.25 10.5M8.288 14.212A5.25 5.25 0 1117.25 10.5'];
                }
            }
            ?>
            <?php if (!empty($fnva_actions)) { ?>
                <div class="col-md-12">
                    <div class="fnva-actions">
                        <span class="fnva-actions-label">Quick actions</span>
                        <div class="fnva-actions-list">
                            <?php foreach ($fnva_actions as $act) {
                                $fnva_short_label = preg_replace('/^New\s+/i', '', $act['label']); ?>
                                <a href="<?php echo $act['url']; ?>" class="fnva-action"
                                    aria-label="<?php echo html_escape($act['label']); ?>">
                                    <svg xmlns="http://www.w3.org/2000/svg" fill="none" viewBox="0 0 24 24" stroke-width="1.6"
                                        stroke="currentColor" class="fnva-action-icon">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="<?php echo $act['icon']; ?>" />
                                    </svg>
                                    <span class="fnva-action-label"
                                        data-short-label="<?php echo html_escape($fnva_short_label); ?>">
                                        <?php echo html_escape($act['label']); ?>
                                    </span>
                                </a>
                            <?php } ?>
                        </div>
                    </div>
                </div>
            <?php } ?>

            <div class="col-md-12 mtop20" data-container="top-12">
                <?php render_dashboard_widgets('top-12'); ?>
            </div>

            <?php hooks()->do_action('after_dashboard_top_container'); ?>

            <div class="col-md-6" data-container="middle-left-6">
                <?php render_dashboard_widgets('middle-left-6'); ?>
            </div>
            <div class="col-md-6" data-container="middle-right-6">
                <?php render_dashboard_widgets('middle-right-6'); ?>
            </div>

            <?php hooks()->do_action('after_dashboard_half_container'); ?>

            <div class="col-md-8" data-container="left-8">
                <?php render_dashboard_widgets('left-8'); ?>
            </div>
            <div class="col-md-4" data-container="right-4">
                <?php render_dashboard_widgets('right-4'); ?>
            </div>

            <div class="clearfix"></div>

            <div class="col-md-4" data-container="bottom-left-4">
                <?php render_dashboard_widgets('bottom-left-4'); ?>
            </div>
            <div class="col-md-4" data-container="bottom-middle-4">
                <?php render_dashboard_widgets('bottom-middle-4'); ?>
            </div>
            <div class="col-md-4" data-container="bottom-right-4">
                <?php render_dashboard_widgets('bottom-right-4'); ?>
            </div>

            <?php hooks()->do_action('after_dashboard'); ?>
        </div>
    </div>
</div>
<script>
    app.calendarIDs = '<?= json_encode($google_ids_calendars); ?>';
</script>
<?php init_tail(); ?>
<?php $this->load->view('admin/utilities/calendar_template'); ?>
<?php $this->load->view('admin/dashboard/dashboard_js'); ?>
<script>
    /* Falconova dashboard advanced motion: scroll-reveal + KPI count-up.
       Progressive enhancement — fully fail-safe (content visible without JS). */
    (function () {
        try {
            var wrapper = document.getElementById('wrapper');
            if (!wrapper) { return; }

            var content = wrapper.querySelector('.content');
            if (!content) { return; }

            var prefersReduced = window.matchMedia &&
                window.matchMedia('(prefers-reduced-motion: reduce)').matches;

            // If motion is off or IntersectionObserver is unavailable, leave
            // everything fully visible (we never add the .fnva-anim gate).
            var canAnimate = !prefersReduced && ('IntersectionObserver' in window);

            if (canAnimate) {
                wrapper.classList.add('fnva-anim');

                var targets = content.querySelectorAll(
                    '.fnva-actions, .top_stats_wrapper, .panel_s');

                // When an element finishes animating, drop the animation class and
                // mark it shown — leaving no lingering transform so :hover still works.
                var onEnd = function (e) {
                    var el = e.currentTarget;
                    el.classList.remove('fnva-reveal');
                    el.classList.add('fnva-shown');
                    el.style.animationDelay = '';
                    el.removeEventListener('animationend', onEnd);
                };

                var io = new IntersectionObserver(function (entries) {
                    entries.forEach(function (en) {
                        if (en.isIntersecting) {
                            var el = en.target;
                            el.addEventListener('animationend', onEnd);
                            el.classList.add('fnva-reveal');
                            io.unobserve(el);
                        }
                    });
                }, { threshold: 0.06, rootMargin: '0px 0px -32px 0px' });

                Array.prototype.forEach.call(targets, function (el, i) {
                    // Gentle stagger for the first on-screen batch.
                    el.style.animationDelay = Math.min(i * 45, 360) + 'ms';
                    io.observe(el);
                });
            }

            // KPI count-up — animates only clean, standalone integer values.
            var countCards = content.querySelectorAll('.top_stats_wrapper');
            Array.prototype.forEach.call(countCards, function (card) {
                var nodes = card.querySelectorAll('span, h1, h2, h3, h4, b, strong');
                Array.prototype.forEach.call(nodes, function (node) {
                    if (node.children.length) { return; }
                    var txt = (node.textContent || '').trim();
                    if (!/^\d{1,7}$/.test(txt)) { return; }
                    var target = parseInt(txt, 10);
                    if (target <= 0) { return; }
                    if (prefersReduced) { return; }

                    node.classList.add('fnva-counting');
                    var duration = 900;
                    var startTs = null;
                    var stepFn = function (ts) {
                        if (startTs === null) { startTs = ts; }
                        var p = Math.min((ts - startTs) / duration, 1);
                        var eased = 1 - Math.pow(1 - p, 3);
                        node.textContent = Math.round(eased * target).toString();
                        if (p < 1) {
                            requestAnimationFrame(stepFn);
                        } else {
                            node.textContent = target.toString();
                        }
                    };
                    requestAnimationFrame(stepFn);
                });
            });
        } catch (e) {
            // Never let motion polish break the dashboard.
        }
    })();
</script>
</body>

</html>