(function () {
    "use strict";
    var root = document.documentElement;
    var themeKey = "falconova-theme";
    var sidebarKey = "falconova-sidebar";
    var colorScheme = window.matchMedia("(prefers-color-scheme: dark)");

    function readStorage(key) {
        try { return localStorage.getItem(key); } catch (error) { return null; }
    }

    function writeStorage(key, value) {
        try { localStorage.setItem(key, value); } catch (error) { /* Storage may be disabled. */ }
    }

    function applyTheme(theme, persist) {
        root.setAttribute("data-theme", theme);
        var isDark = theme === "dark";
        document.querySelectorAll(".fn-theme-toggle").forEach(function (button) {
            var label = "Switch to " + (isDark ? "light" : "dark") + " mode";
            button.setAttribute("aria-label", label);
            button.setAttribute("title", label);
            button.setAttribute("aria-pressed", isDark ? "true" : "false");
        });
        var meta = document.querySelector('meta[name="theme-color"]');
        if (meta) { meta.setAttribute("content", isDark ? "#0d0f13" : "#f3f5f8"); }
        if (persist) { writeStorage(themeKey, theme); }
    }

    var sidebarResizeTimer;

    function notifySidebarLayout(mode) {
        window.clearTimeout(sidebarResizeTimer);
        sidebarResizeTimer = window.setTimeout(function () {
            window.dispatchEvent(new Event("resize"));
            document.dispatchEvent(new CustomEvent("falconova:sidebarchange", {
                detail: { mode: mode }
            }));
        }, 260);
    }

    function applySidebar(mode, persist) {
        mode = mode === "compact" ? "compact" : "expanded";
        root.setAttribute("data-sidebar", mode);

        if (document.body && window.innerWidth > 768) {
            document.body.classList.remove("hide-sidebar", "show-sidebar");
        }

        document.querySelectorAll(".fn-sidebar-collapse, .hide-menu").forEach(function (button) {
            var expanded = mode === "expanded";
            button.setAttribute("aria-expanded", expanded ? "true" : "false");
            button.setAttribute("aria-pressed", expanded ? "false" : "true");
            button.setAttribute("aria-label", expanded ? "Collapse sidebar" : "Expand sidebar");
            button.setAttribute("title", expanded ? "Collapse sidebar" : "Expand sidebar");
        });

        document.querySelectorAll("#side-menu > li > a").forEach(function (link) {
            var label = link.querySelector(".menu-text");
            if (mode === "compact" && label) {
                link.setAttribute("title", label.textContent.trim());
            } else if (link.hasAttribute("data-fn-title")) {
                link.removeAttribute("title");
            }
            link.setAttribute("data-fn-title", "true");
        });

        if (persist) { writeStorage(sidebarKey, mode); }
        notifySidebarLayout(mode);
    }

    function toggleSidebar() {
        applySidebar(root.getAttribute("data-sidebar") === "compact" ? "expanded" : "compact", true);
    }

    function filterMenu(query) {
        var normalized = query.trim().toLowerCase();
        document.querySelectorAll("#side-menu > li").forEach(function (item) {
            var matches = !normalized || item.textContent.toLowerCase().indexOf(normalized) !== -1;
            item.classList.toggle("fn-menu-filtered", !matches);
        });
    }

    document.addEventListener("DOMContentLoaded", function () {
        applyTheme(root.getAttribute("data-theme") || "light", false);
        applySidebar(root.getAttribute("data-sidebar") || "expanded", false);

        document.querySelectorAll(".fn-theme-toggle").forEach(function (button) {
            button.addEventListener("click", function () {
                applyTheme(root.getAttribute("data-theme") === "dark" ? "light" : "dark", true);
            });
        });

        document.querySelectorAll(".fn-sidebar-collapse").forEach(function (button) {
            button.addEventListener("click", toggleSidebar);
        });

        // Perfex's header toggle previously used separate body classes. On desktop,
        // route it through the same persisted sidebar state so menu and content
        // always animate together. Mobile keeps the native drawer behavior.
        document.addEventListener("click", function (event) {
            var button = event.target.closest && event.target.closest(".hide-menu");
            if (!button || window.innerWidth <= 768) { return; }
            event.preventDefault();
            event.stopImmediatePropagation();
            toggleSidebar();
        }, true);

        var search = document.getElementById("fn-sidebar-search");
        if (search) {
            search.addEventListener("input", function () { filterMenu(search.value); });
            document.addEventListener("keydown", function (event) {
                var target = event.target;
                var isTyping = target && /^(INPUT|TEXTAREA|SELECT)$/.test(target.tagName);
                if (event.key === "/" && !isTyping && window.innerWidth > 768) {
                    event.preventDefault();
                    if (root.getAttribute("data-sidebar") === "compact") {
                        applySidebar("expanded", true);
                    }
                    search.focus();
                }
            });
        }

        window.addEventListener("resize", function () {
            if (window.innerWidth > 768 && document.body) {
                document.body.classList.remove("hide-sidebar", "show-sidebar");
            }
        });

        window.clearTimeout(window.falconovaUiBootTimer);
        root.classList.remove("fn-ui-booting");
        root.classList.add("fn-ui-ready");
        window.requestAnimationFrame(function () { root.classList.add("fn-theme-ready"); });
    });

    var systemThemeChanged = function (event) {
        if (!readStorage(themeKey)) { applyTheme(event.matches ? "dark" : "light", false); }
    };
    if (colorScheme.addEventListener) { colorScheme.addEventListener("change", systemThemeChanged); }
    else if (colorScheme.addListener) { colorScheme.addListener(systemThemeChanged); }
}());


// Compact-sidebar flyouts live outside the scroll container to avoid clipping.
(function () {
    "use strict";
    var root = document.documentElement;
    var flyout = null;
    var closeTimer = null;

    function isCompact() {
        return root.getAttribute("data-sidebar") === "compact" && window.innerWidth > 768;
    }

    function bodyZoom() {
        var value = parseFloat(window.getComputedStyle(document.body).zoom);
        return value > 0 ? value : 1;
    }

    function cancelClose() {
        window.clearTimeout(closeTimer);
    }

    function closeFlyout(immediate) {
        cancelClose();
        if (!flyout) { return; }
        flyout.classList.remove("is-visible");
        var current = flyout;
        flyout = null;
        window.setTimeout(function () {
            if (current.parentNode) { current.parentNode.removeChild(current); }
        }, immediate ? 0 : 170);
    }

    function scheduleClose() {
        cancelClose();
        closeTimer = window.setTimeout(function () { closeFlyout(false); }, 110);
    }

    function directChild(item, selector) {
        for (var i = 0; i < item.children.length; i += 1) {
            if (item.children[i].matches(selector)) { return item.children[i]; }
        }
        return null;
    }

    function positionFlyout(item) {
        if (!flyout) { return; }
        var zoom = bodyZoom();
        var rect = item.getBoundingClientRect();
        var rtl = document.documentElement.getAttribute("dir") === "rtl";
        var viewportWidth = window.innerWidth / zoom;
        var viewportHeight = window.innerHeight / zoom;
        var top = rect.top / zoom;
        var left = rtl
            ? (rect.left / zoom) - flyout.offsetWidth - 10
            : (rect.right / zoom) + 10;
        top = Math.max(10, Math.min(top, viewportHeight - flyout.offsetHeight - 10));
        left = Math.max(10, Math.min(left, viewportWidth - flyout.offsetWidth - 10));
        flyout.style.top = top + "px";
        flyout.style.left = left + "px";
    }

    function openFlyout(item) {
        if (!isCompact()) { return; }
        cancelClose();
        closeFlyout(true);
        var link = directChild(item, "a");
        if (!link) { return; }
        var labelNode = link.querySelector(".menu-text");
        var label = labelNode ? labelNode.textContent.trim() : link.textContent.trim();
        var submenu = directChild(item, ".nav-second-level");
        flyout = document.createElement("div");
        flyout.className = "fn-sidebar-flyout";
        flyout.setAttribute("role", "navigation");
        flyout.setAttribute("aria-label", label);

        if (submenu) {
            var title = document.createElement("div");
            title.className = "fn-sidebar-flyout-title";
            title.textContent = label;
            flyout.appendChild(title);
            var clone = submenu.cloneNode(true);
            clone.classList.remove("collapse", "in");
            clone.setAttribute("aria-expanded", "true");
            flyout.appendChild(clone);
        } else {
            var clonedLink = document.createElement("a");
            clonedLink.className = "fn-sidebar-flyout-link";
            clonedLink.href = link.getAttribute("href") || "#";
            clonedLink.textContent = label;
            if (link.getAttribute("target")) { clonedLink.target = link.getAttribute("target"); }
            flyout.appendChild(clonedLink);
        }

        flyout.addEventListener("mouseenter", cancelClose);
        flyout.addEventListener("mouseleave", scheduleClose);
        document.body.appendChild(flyout);
        positionFlyout(item);
        window.requestAnimationFrame(function () {
            if (flyout) { flyout.classList.add("is-visible"); }
        });
    }

    function prepareItems() {
        document.querySelectorAll("#side-menu > li").forEach(function (item) {
            var link = directChild(item, "a");
            if (link) {
                var labelNode = link.querySelector(".menu-text");
                var label = labelNode ? labelNode.textContent.trim() : link.textContent.trim();
                link.removeAttribute("title");
                if (label && !link.getAttribute("aria-label")) {
                    link.setAttribute("aria-label", label);
                }
            }
            if (item.getAttribute("data-fn-flyout") === "true") { return; }
            item.setAttribute("data-fn-flyout", "true");
            item.addEventListener("mouseenter", function () { openFlyout(item); });
            item.addEventListener("mouseleave", scheduleClose);
            item.addEventListener("focusin", function () { openFlyout(item); });
            item.addEventListener("focusout", scheduleClose);
        });
    }

    document.addEventListener("DOMContentLoaded", prepareItems);
    document.addEventListener("falconova:sidebarchange", function (event) {
        prepareItems();
        if (!event.detail || event.detail.mode !== "compact") { closeFlyout(true); }
    });
    document.addEventListener("keydown", function (event) {
        if (event.key === "Escape") { closeFlyout(true); }
    });
    window.addEventListener("resize", function () { closeFlyout(true); });
    window.addEventListener("scroll", function () { closeFlyout(true); }, true);
}());


// Keep responsive shell state based on viewport width, not device user-agent.
(function () {
    "use strict";
    var phoneQuery = window.matchMedia("(max-width: 768px)");

    function syncResponsiveShell() {
        if (!document.body) { return; }
        var isPhoneLayout = phoneQuery.matches;
        document.body.classList.toggle("page-small", isPhoneLayout);
        if (!isPhoneLayout) {
            document.body.classList.remove("hide-sidebar", "show-sidebar");
        }
    }

    document.addEventListener("DOMContentLoaded", syncResponsiveShell);
    window.addEventListener("load", syncResponsiveShell);
    window.addEventListener("resize", syncResponsiveShell);
    if (phoneQuery.addEventListener) {
        phoneQuery.addEventListener("change", syncResponsiveShell);
    } else if (phoneQuery.addListener) {
        phoneQuery.addListener(syncResponsiveShell);
    }
}());


// Setup (customizer) shell coordinator. Desktop reserves layout space for the
// docked panel; mobile uses an accessible modal drawer above a closed main menu.
(function () {
    "use strict";
    var phoneQuery = window.matchMedia("(max-width: 768px)");
    var backdrop = null;
    var observer = null;
    var opener = null;
    var wasOpen = false;
    var resizeTimer = null;

    function isPhone() {
        return phoneQuery.matches;
    }

    function panel() {
        return document.getElementById("setup-menu-wrapper");
    }

    function isPanelOpen() {
        var wrapper = panel();
        return !!wrapper && wrapper.classList.contains("display-block") &&
            !wrapper.classList.contains("fadeOutLeft") &&
            !wrapper.classList.contains("fadeOutRight");
    }

    function ensureBackdrop() {
        if (backdrop) { return backdrop; }
        backdrop = document.getElementById("fn-setup-backdrop");
        if (!backdrop) {
            backdrop = document.createElement("div");
            backdrop.id = "fn-setup-backdrop";
            backdrop.setAttribute("aria-hidden", "true");
            document.body.appendChild(backdrop);
        }
        backdrop.addEventListener("click", closeCustomizer);
        return backdrop;
    }

    function requestShellResize() {
        window.clearTimeout(resizeTimer);
        resizeTimer = window.setTimeout(function () {
            window.dispatchEvent(new Event("resize"));
        }, 250);
    }

    function setOpenState(open) {
        var wrapper = panel();
        if (!wrapper || !document.body) { return; }
        var stateChanged = wasOpen !== open;

        document.body.classList.toggle("fn-setup-open", open);
        wrapper.setAttribute("aria-hidden", open ? "false" : "true");

        var appShell = document.getElementById("wrapper");
        var primaryMenu = document.getElementById("menu");
        if (open && isPhone()) {
            document.body.classList.remove("show-sidebar");
            wrapper.setAttribute("role", "dialog");
            wrapper.setAttribute("aria-modal", "true");
            ensureBackdrop().classList.add("fn-visible");
            if (appShell) {
                appShell.setAttribute("aria-hidden", "true");
                if ("inert" in appShell) { appShell.inert = true; }
            }
            if (primaryMenu) { primaryMenu.setAttribute("aria-hidden", "true"); }
        } else {
            wrapper.setAttribute("role", "navigation");
            wrapper.removeAttribute("aria-modal");
            if (backdrop) { backdrop.classList.remove("fn-visible"); }
            if (appShell) {
                appShell.removeAttribute("aria-hidden");
                if ("inert" in appShell) { appShell.inert = false; }
            }
            if (primaryMenu) { primaryMenu.removeAttribute("aria-hidden"); }
        }

        if (open && !wasOpen && isPhone()) {
            window.setTimeout(function () {
                var closeButton = wrapper.querySelector(".close-customizer");
                if (closeButton) {
                    closeButton.setAttribute("tabindex", "0");
                    closeButton.focus();
                }
            }, 60);
        } else if (!open && wasOpen) {
            var focusTarget = isPhone()
                ? document.querySelector(".mobile-menu-toggle, .hide-menu")
                : opener;
            if (focusTarget && document.contains(focusTarget)) { focusTarget.focus(); }
        }

        wasOpen = open;
        if (stateChanged) { requestShellResize(); }
    }

    function syncFromPanel() {
        setOpenState(isPanelOpen());
    }

    function closeCustomizer() {
        var wrapper = panel();
        if (!wrapper || !isPanelOpen()) {
            setOpenState(false);
            return;
        }

        var closer = wrapper.querySelector(".close-customizer");
        if (closer) {
            closer.click();
        } else {
            wrapper.classList.remove("display-block", "fadeInLeft", "fadeInRight");
            wrapper.classList.add(document.documentElement.dir === "rtl" ? "fadeOutRight" : "fadeOutLeft");
        }
        setOpenState(false);
    }

    function trapMobileFocus(event) {
        var wrapper = panel();
        if (event.key !== "Tab" || !isPhone() || !isPanelOpen() || !wrapper) { return; }
        var focusable = wrapper.querySelectorAll(
            'a[href], button:not([disabled]), input:not([disabled]), select:not([disabled]), [tabindex]:not([tabindex="-1"])'
        );
        if (!focusable.length) { return; }
        var first = focusable[0];
        var last = focusable[focusable.length - 1];
        if (event.shiftKey && document.activeElement === first) {
            event.preventDefault();
            last.focus();
        } else if (!event.shiftKey && document.activeElement === last) {
            event.preventDefault();
            first.focus();
        }
    }

    document.addEventListener("DOMContentLoaded", function () {
        ensureBackdrop();
        var wrapper = panel();
        if (!wrapper) { return; }

        observer = new MutationObserver(syncFromPanel);
        observer.observe(wrapper, { attributes: true, attributeFilter: ["class"] });
        syncFromPanel();

        document.addEventListener("click", function (event) {
            if (!event.target.closest) { return; }
            var openButton = event.target.closest(".open-customizer");
            if (openButton) {
                opener = openButton;
                // Perfex updates the panel classes in its target handler first.
                window.setTimeout(syncFromPanel, 0);
            } else if (event.target.closest(".close-customizer")) {
                window.setTimeout(syncFromPanel, 0);
            }
        });

        document.addEventListener("keydown", function (event) {
            if (event.key === "Escape" && isPanelOpen()) {
                event.preventDefault();
                closeCustomizer();
                return;
            }
            trapMobileFocus(event);
        });
    });

    function onViewportChange() {
        syncFromPanel();
    }
    window.addEventListener("resize", onViewportChange);
    if (phoneQuery.addEventListener) {
        phoneQuery.addEventListener("change", onViewportChange);
    } else if (phoneQuery.addListener) {
        phoneQuery.addListener(onViewportChange);
    }
}());