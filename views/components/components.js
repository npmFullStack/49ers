/**
 * Reusable components script.
 *  - Auth modal:  AuthModal.open('Classic Burger');
 *  - Select:      markup comes from components/Select.php, behaviour is wired up here.
 *
 * Safe to load more than once (Modal.php and Select.php both include it).
 */
(function () {
    'use strict';

    if (window.__componentsLoaded) return;
    window.__componentsLoaded = true;

    /* =====================================
       AUTH MODAL
       ===================================== */
    var overlay, itemEl, lastFocused;

    function open(itemName) {
        if (!overlay) return;

        lastFocused = document.activeElement;
        if (itemEl) itemEl.textContent = itemName || 'this item';

        overlay.hidden = false;
        document.body.classList.add('modal-open');

        // Next frame so the transition runs
        requestAnimationFrame(function () {
            overlay.classList.add('show');
            var firstAction = overlay.querySelector('.modal-actions a');
            if (firstAction) firstAction.focus();
        });
    }

    function close() {
        if (!overlay || overlay.hidden) return;

        overlay.classList.remove('show');
        document.body.classList.remove('modal-open');

        setTimeout(function () {
            overlay.hidden = true;
        }, 200);

        if (lastFocused && lastFocused.focus) lastFocused.focus();
    }

    function initAuthModal() {
        overlay = document.getElementById('authModal');
        if (!overlay) return;

        itemEl = document.getElementById('authModalItem');

        var closeBtn = document.getElementById('authModalClose');
        var laterBtn = document.getElementById('authModalLater');

        if (closeBtn) closeBtn.addEventListener('click', close);
        if (laterBtn) laterBtn.addEventListener('click', close);

        // Click on the dark backdrop closes it
        overlay.addEventListener('click', function (e) {
            if (e.target === overlay) close();
        });

        document.addEventListener('keydown', function (e) {
            if (e.key === 'Escape') close();
        });
    }

    window.AuthModal = { open: open, close: close };

    /* =====================================
       SELECT
       Keyboard: Arrow keys / Home / End to move, Enter or Space to pick,
       Escape to close, or type a letter to jump to an option.
       ===================================== */
    function setupSelect(root) {
        var input = root.querySelector('input[type="hidden"]');
        var trigger = root.querySelector('.select-trigger');
        var valueEl = root.querySelector('.select-value');
        var menu = root.querySelector('.select-menu');
        var options = Array.prototype.slice.call(menu.querySelectorAll('[role="option"]'));
        var placeholder = root.dataset.placeholder || '';
        var activeIndex = -1;

        function isOpen() {
            return !menu.hidden;
        }

        function selectedIndex() {
            for (var i = 0; i < options.length; i++) {
                if (options[i].dataset.value === input.value) return i;
            }
            return -1;
        }

        function setActive(index) {
            if (!options.length) return;
            activeIndex = Math.max(0, Math.min(index, options.length - 1));

            options.forEach(function (opt, i) {
                opt.classList.toggle('is-active', i === activeIndex);
            });

            trigger.setAttribute('aria-activedescendant', options[activeIndex].id);
            options[activeIndex].scrollIntoView({ block: 'nearest' });
        }

        function openMenu() {
            if (isOpen() || !options.length) return;

            // Only one menu open at a time
            document.querySelectorAll('.select.is-open').forEach(function (other) {
                if (other !== root) other.dispatchEvent(new CustomEvent('select:close'));
            });

            menu.hidden = false;
            root.classList.add('is-open');
            trigger.setAttribute('aria-expanded', 'true');

            var current = selectedIndex();
            setActive(current === -1 ? 0 : current);
        }

        function closeMenu() {
            if (!isOpen()) return;

            menu.hidden = true;
            root.classList.remove('is-open');
            trigger.setAttribute('aria-expanded', 'false');
            trigger.removeAttribute('aria-activedescendant');
        }

        function choose(index) {
            var opt = options[index];
            if (!opt) return;

            var changed = input.value !== opt.dataset.value;

            input.value = opt.dataset.value;
            valueEl.textContent = opt.querySelector('span').textContent;
            trigger.classList.remove('is-placeholder');

            options.forEach(function (o, i) {
                o.setAttribute('aria-selected', String(i === index));
            });

            closeMenu();
            trigger.focus();

            if (changed) {
                input.dispatchEvent(new Event('change', { bubbles: true }));
            }
        }

        // Jump to the next option that starts with the typed letter
        function typeahead(char) {
            var letter = char.toLowerCase();
            for (var step = 1; step <= options.length; step++) {
                var i = (activeIndex + step) % options.length;
                var text = options[i].querySelector('span').textContent.trim().toLowerCase();
                if (text.charAt(0) === letter) {
                    setActive(i);
                    return;
                }
            }
        }

        trigger.addEventListener('click', function () {
            if (isOpen()) closeMenu();
            else openMenu();
        });

        trigger.addEventListener('keydown', function (e) {
            var key = e.key;

            if (!isOpen()) {
                if (key === 'ArrowDown' || key === 'ArrowUp' || key === 'Enter' || key === ' ') {
                    e.preventDefault();
                    openMenu();
                }
                return;
            }

            if (key === 'ArrowDown') {
                e.preventDefault();
                setActive(activeIndex + 1);
            } else if (key === 'ArrowUp') {
                e.preventDefault();
                setActive(activeIndex - 1);
            } else if (key === 'Home') {
                e.preventDefault();
                setActive(0);
            } else if (key === 'End') {
                e.preventDefault();
                setActive(options.length - 1);
            } else if (key === 'Enter' || key === ' ') {
                e.preventDefault();
                choose(activeIndex);
            } else if (key === 'Escape') {
                e.preventDefault();
                closeMenu();
            } else if (key === 'Tab') {
                closeMenu();
            } else if (key.length === 1 && !e.ctrlKey && !e.metaKey && !e.altKey) {
                typeahead(key);
            }
        });

        // Keep focus on the trigger while the mouse works the list
        menu.addEventListener('mousedown', function (e) {
            e.preventDefault();
        });

        menu.addEventListener('click', function (e) {
            var opt = e.target.closest('[role="option"]');
            if (opt) choose(options.indexOf(opt));
        });

        menu.addEventListener('mousemove', function (e) {
            var opt = e.target.closest('[role="option"]');
            if (opt) {
                var i = options.indexOf(opt);
                if (i !== activeIndex) setActive(i);
            }
        });

        root.addEventListener('select:close', closeMenu);

        document.addEventListener('click', function (e) {
            if (!root.contains(e.target)) closeMenu();
        });

        // Nothing chosen yet: make sure the placeholder is what shows
        if (input.value === '' && placeholder) {
            valueEl.textContent = placeholder;
            trigger.classList.add('is-placeholder');
        }
    }

    function initSelects() {
        document.querySelectorAll('[data-select]').forEach(setupSelect);
    }

    /* =====================================
       INIT
       ===================================== */
    function init() {
        initAuthModal();
        initSelects();
    }

    if (document.readyState === 'loading') {
        document.addEventListener('DOMContentLoaded', init);
    } else {
        init();
    }
})();