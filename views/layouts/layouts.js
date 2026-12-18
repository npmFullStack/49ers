/**
 * Layout script (AppLayout.php).
 * Behaviour for the shared header, footer and anchor links.
 */
(function () {
    'use strict';

    /* =====================================
       MOBILE MENU TOGGLE
       ===================================== */
    function initMobileMenu() {
        const menuToggle = document.getElementById('menuToggle');
        const authButtons = document.getElementById('authButtons');

        if (!menuToggle || !authButtons) return;

        const icon = menuToggle.querySelector('i');

        function setOpen(isOpen) {
            authButtons.classList.toggle('active', isOpen);

            if (icon) {
                icon.classList.toggle('fa-bars', !isOpen);
                icon.classList.toggle('fa-xmark', isOpen);
            }

            menuToggle.setAttribute('aria-expanded', String(isOpen));
        }

        menuToggle.addEventListener('click', function () {
            setOpen(!authButtons.classList.contains('active'));
        });

        // Close menu when a nav link is clicked
        authButtons.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                setOpen(false);
            });
        });

        // Close menu when clicking outside
        document.addEventListener('click', function (event) {
            const clickedInside =
                authButtons.contains(event.target) ||
                menuToggle.contains(event.target);

            if (!clickedInside && authButtons.classList.contains('active')) {
                setOpen(false);
            }
        });
    }

    /* =====================================
       SMOOTH SCROLL FOR ANCHOR LINKS
       ===================================== */
    function initSmoothScroll() {
        document.querySelectorAll('a[href^="#"]').forEach(function (anchor) {
            anchor.addEventListener('click', function (e) {
                const targetId = this.getAttribute('href');
                if (targetId === '#' || targetId.length < 2) return;

                const target = document.querySelector(targetId);
                if (target) {
                    e.preventDefault();
                    target.scrollIntoView({ behavior: 'smooth', block: 'start' });
                }
            });
        });
    }

    /* =====================================
       FOOTER YEAR (optional helper)
       ===================================== */
    function initFooterYear() {
        const yearEl = document.getElementById('footerYear');
        if (yearEl) {
            yearEl.textContent = new Date().getFullYear();
        }
    }

    /* =====================================
       MAIN LAYOUT: SIDEBAR TOGGLE
       Desktop: minimize / maximize (icons only)
       Mobile: slide-in drawer
       ===================================== */
    function initSidebar() {
        const toggle = document.getElementById('sidebarToggle');
        const sidebar = document.getElementById('sidebar');
        const backdrop = document.getElementById('sidebarBackdrop');

        if (!toggle || !sidebar) return;

        const body = document.body;
        const mobileQuery = window.matchMedia('(max-width: 768px)');
        const STORAGE_KEY = 'sidebarCollapsed';

        function isMobile() {
            return mobileQuery.matches;
        }

        function syncAria() {
            const expanded = isMobile()
                ? body.classList.contains('sidebar-open')
                : !body.classList.contains('sidebar-collapsed');
            toggle.setAttribute('aria-expanded', String(expanded));
        }

        function closeDrawer() {
            body.classList.remove('sidebar-open');
            syncAria();
        }

        // Restore the last desktop state
        try {
            if (localStorage.getItem(STORAGE_KEY) === '1') {
                body.classList.add('sidebar-collapsed');
            }
        } catch (err) { /* storage unavailable */ }

        toggle.addEventListener('click', function () {
            if (isMobile()) {
                body.classList.toggle('sidebar-open');
            } else {
                const collapsed = body.classList.toggle('sidebar-collapsed');
                try {
                    localStorage.setItem(STORAGE_KEY, collapsed ? '1' : '0');
                } catch (err) { /* storage unavailable */ }
            }
            syncAria();
        });

        if (backdrop) backdrop.addEventListener('click', closeDrawer);

        // Close the drawer after choosing a link on mobile
        sidebar.querySelectorAll('a').forEach(function (link) {
            link.addEventListener('click', function () {
                if (isMobile()) closeDrawer();
            });
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && isMobile()) closeDrawer();
        });

        // Reset the drawer when resizing between mobile and desktop
        mobileQuery.addEventListener('change', closeDrawer);

        syncAria();
    }

    /* =====================================
       MAIN LAYOUT: NOTIFICATION MENU
       ===================================== */
    function initNotifications() {
        const toggle = document.getElementById('notifToggle');
        const menu = document.getElementById('notifMenu');

        if (!toggle || !menu) return;

        const badge = document.getElementById('notifBadge');
        const markRead = document.getElementById('notifMarkRead');
        const empty = document.getElementById('notifEmpty');

        function updateBadge() {
            const unread = menu.querySelectorAll('.notif-item.unread').length;
            if (!badge) return;
            badge.textContent = unread > 9 ? '9+' : String(unread);
            badge.hidden = unread === 0;
        }

        function setOpen(isOpen) {
            menu.hidden = !isOpen;
            toggle.setAttribute('aria-expanded', String(isOpen));
        }

        toggle.addEventListener('click', function () {
            setOpen(menu.hidden);
        });

        if (markRead) {
            markRead.addEventListener('click', function () {
                menu.querySelectorAll('.notif-item.unread').forEach(function (item) {
                    item.classList.remove('unread');
                });
                updateBadge();
            });
        }

        // Close when clicking outside
        document.addEventListener('click', function (e) {
            if (menu.hidden) return;
            if (!menu.contains(e.target) && !toggle.contains(e.target)) {
                setOpen(false);
            }
        });

        // Close on Escape and return focus to the bell
        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape' && !menu.hidden) {
                setOpen(false);
                toggle.focus();
            }
        });

        if (empty && menu.querySelectorAll('.notif-item').length === 0) {
            empty.hidden = false;
        }

        updateBadge();
    }

    /* =====================================
       INIT ON DOM READY
       ===================================== */
    document.addEventListener('DOMContentLoaded', function () {
        initMobileMenu();
        initSmoothScroll();
        initFooterYear();
        initSidebar();
        initNotifications();
    });
})();