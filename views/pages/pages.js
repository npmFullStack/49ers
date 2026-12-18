/**
 * Pages script.
 * Behaviour for Home, Sign In, Sign Up, Menu Items, Add Item and Categories.
 * Each init function exits early when its elements aren't on the page.
 */
(function () {
    'use strict';

    /* =====================================
       HOME: NOW SERVING BOARD (random tickets)
       ===================================== */
    function initNowServingBoard() {
        const nowServingEl = document.getElementById('nowServingNumber');
        const preparingEl = document.getElementById('preparingNumber');

        if (!nowServingEl && !preparingEl) return;

        // Generate a random 5-digit number (10000–99999)
        function randomTicket() {
            return String(Math.floor(Math.random() * 90000) + 10000);
        }

        if (nowServingEl) {
            nowServingEl.textContent = randomTicket();
        }

        if (preparingEl) {
            preparingEl.textContent = randomTicket();
        }
    }

    /* =====================================
       HOME: MENU CATEGORIES + ADD TO ORDER
       ===================================== */
    function initMenu() {
        const buttons = document.querySelectorAll('[role="tab"][data-category]');
        const cards = document.querySelectorAll('#menuGrid [data-category]');

        if (!buttons.length || !cards.length) return;

        // Filter by category
        buttons.forEach(function (btn) {
            btn.addEventListener('click', function () {
                const category = btn.dataset.category;

                buttons.forEach(function (b) {
                    const active = b === btn;
                    b.classList.toggle('active', active);
                    b.setAttribute('aria-selected', String(active));
                });

                cards.forEach(function (card) {
                    const show = category === 'all' || card.dataset.category === category;
                    card.hidden = !show;
                });
            });
        });

        // Add to Order -> ask the guest to sign in / sign up first
        document.querySelectorAll('[data-item-name]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                if (window.AuthModal) {
                    window.AuthModal.open(btn.dataset.itemName);
                }
            });
        });
    }

    /* =====================================
       SIGN IN / SIGN UP: PASSWORD SHOW/HIDE
       ===================================== */
    function initPasswordToggles() {
        document.querySelectorAll('[data-toggle-password]').forEach(function (btn) {
            btn.addEventListener('click', function () {
                const input = document.getElementById(btn.dataset.togglePassword);
                if (!input) return;

                const show = input.type === 'password';
                input.type = show ? 'text' : 'password';

                const icon = btn.querySelector('i');
                if (icon) {
                    icon.classList.toggle('fa-eye', !show);
                    icon.classList.toggle('fa-eye-slash', show);
                }

                btn.setAttribute('aria-label', show ? 'Hide password' : 'Show password');
            });
        });
    }

    /* =====================================
       SIGN IN / SIGN UP: FORM VALIDATION
       ===================================== */
    var EMAIL_PATTERN = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
    var MIN_PASSWORD_LENGTH = 8;

    function showError(input, message) {
        var errorEl = document.querySelector('[data-error-for="' + input.id + '"]');

        // A custom select keeps its value in a hidden input; the trigger is what the person sees.
        // The upload box is what turns red for a file input.
        var select = input.closest('.select');
        var field = select ? select.querySelector('.select-trigger') : input;
        var box = input.closest('.upload') || field;

        box.classList.toggle('is-invalid', Boolean(message));
        field.setAttribute('aria-invalid', message ? 'true' : 'false');
        if (errorEl) errorEl.textContent = message || '';
    }

    function validateField(form, input) {
        var value = input.value.trim();
        var label = input.dataset.label || 'This field';

        if (input.required && value === '') {
            return label + ' is required.';
        }

        if (input.type === 'email' && value !== '' && !EMAIL_PATTERN.test(value)) {
            return 'Enter a valid email address.';
        }

        // Only enforce length on sign up; sign in just checks it's filled
        if (input.dataset.minLength && value.length < MIN_PASSWORD_LENGTH) {
            return 'Password must be at least ' + MIN_PASSWORD_LENGTH + ' characters.';
        }

        if (input.dataset.matches) {
            var other = form.querySelector('#' + input.dataset.matches);
            if (other && input.value !== other.value) {
                return 'Passwords do not match.';
            }
        }

        return '';
    }

    function initAuthForms() {
        document.querySelectorAll('[data-auth-form]').forEach(function (form) {
            var inputs = Array.prototype.slice.call(form.querySelectorAll('.form-input'));

            // Clear an error as soon as the person starts fixing it
            inputs.forEach(function (input) {
                input.addEventListener('input', function () {
                    if (input.classList.contains('is-invalid')) {
                        showError(input, validateField(form, input));
                    }
                });

                input.addEventListener('blur', function () {
                    if (input.value !== '') {
                        showError(input, validateField(form, input));
                    }
                });
            });

            form.addEventListener('submit', function (e) {
                var firstInvalid = null;

                inputs.forEach(function (input) {
                    var message = validateField(form, input);
                    showError(input, message);
                    if (message && !firstInvalid) firstInvalid = input;
                });

                if (firstInvalid) {
                    e.preventDefault();
                    firstInvalid.focus();
                }
            });
        });
    }

    /* =====================================
       MENU ITEMS: SEARCH + CATEGORY FILTER
       ===================================== */
    function initMenuItemsTable() {
        const search = document.getElementById('menuItemSearch');
        const category = document.getElementById('menuItemCategory');
        const rows = document.querySelectorAll('#menuItemsTable tbody tr');
        const empty = document.getElementById('menuItemsEmpty');

        if (!search || !category || !rows.length) return;

        function applyFilters() {
            const term = search.value.trim().toLowerCase();
            const selected = category.value;
            let visible = 0;

            rows.forEach(function (row) {
                const matchesName = row.dataset.name.indexOf(term) !== -1;
                const matchesCategory = selected === 'all' || row.dataset.category === selected;
                const show = matchesName && matchesCategory;

                row.hidden = !show;
                if (show) visible++;
            });

            if (empty) empty.hidden = visible !== 0;
        }

        search.addEventListener('input', applyFilters);
        category.addEventListener('change', applyFilters);
    }

    /* =====================================
       ADD ITEM: IMAGE PREVIEW + VALIDATION
       ===================================== */
    var MAX_IMAGE_BYTES = 2 * 1024 * 1024;
    var IMAGE_TYPES = ['image/png', 'image/jpeg', 'image/webp'];

    function validateItemField(input) {
        if (input.type === 'file') {
            var file = input.files && input.files[0];
            if (!file) return 'Choose an image for this item.';
            if (IMAGE_TYPES.indexOf(file.type) === -1) return 'Use a PNG, JPG or WebP image.';
            if (file.size > MAX_IMAGE_BYTES) return 'Image must be 2 MB or smaller.';
            return '';
        }

        var value = input.value.trim();
        var label = input.dataset.label || 'This field';

        if (value === '') {
            return input.dataset.requiredMessage || label + ' is required.';
        }

        if (input.name === 'price') {
            var price = Number(value);
            if (!isFinite(price) || price <= 0) return 'Enter a price greater than 0.';
        }

        return '';
    }

    function focusTarget(input) {
        var select = input.closest('.select');
        return select ? select.querySelector('.select-trigger') : input;
    }

    function initItemForm() {
        var form = document.getElementById('itemForm');
        if (!form) return;

        var fields = Array.prototype.slice.call(form.querySelectorAll('[data-validate]'));
        var fileInput = document.getElementById('itemImage');
        var upload = fileInput.closest('.upload');
        var preview = document.getElementById('itemImagePreview');
        var objectUrl = null;

        function showPreview(file) {
            if (objectUrl) URL.revokeObjectURL(objectUrl);
            objectUrl = null;

            if (!file || file.type.indexOf('image/') !== 0) {
                preview.hidden = true;
                preview.removeAttribute('src');
                upload.classList.remove('has-image');
                return;
            }

            objectUrl = URL.createObjectURL(file);
            preview.src = objectUrl;
            preview.hidden = false;
            upload.classList.add('has-image');
        }

        fields.forEach(function (field) {
            var isChoice = field.type === 'file' || field.type === 'hidden';

            if (isChoice) {
                // File picker and custom select both report through "change"
                field.addEventListener('change', function () {
                    if (field.type === 'file') showPreview(field.files[0]);
                    showError(field, validateItemField(field));
                });
                return;
            }

            field.addEventListener('input', function () {
                if (field.classList.contains('is-invalid')) {
                    showError(field, validateItemField(field));
                }
            });

            field.addEventListener('blur', function () {
                if (field.value !== '') showError(field, validateItemField(field));
            });
        });

        // Highlight the box while a file is dragged over it
        ['dragenter', 'dragover'].forEach(function (name) {
            upload.addEventListener(name, function () {
                upload.classList.add('is-dragover');
            });
        });
        ['dragleave', 'drop'].forEach(function (name) {
            upload.addEventListener(name, function () {
                upload.classList.remove('is-dragover');
            });
        });

        form.addEventListener('submit', function (e) {
            var firstInvalid = null;

            fields.forEach(function (field) {
                var message = validateItemField(field);
                showError(field, message);
                if (message && !firstInvalid) firstInvalid = field;
            });

            if (firstInvalid) {
                e.preventDefault();
                focusTarget(firstInvalid).focus();
            }
        });
    }

    /* =====================================
       CATEGORIES: ADD / EDIT / DELETE
       The forms post normally; this only handles validation
       and switching a row between view, edit and delete modes.
       ===================================== */
    function categoryNames(exceptRow) {
        var names = [];
        document.querySelectorAll('#categoryList [data-mode]').forEach(function (row) {
            if (row !== exceptRow) names.push(row.dataset.name.toLowerCase());
        });
        return names;
    }

    function validateCategoryName(input, exceptRow) {
        var value = input.value.trim();

        if (value === '') return 'Category name is required.';

        if (categoryNames(exceptRow).indexOf(value.toLowerCase()) !== -1) {
            return 'A category named "' + value + '" already exists.';
        }

        return '';
    }

    function setCategoryMode(row, mode) {
        // Each pane (view / edit / delete) is marked with data-pane
        row.querySelectorAll('[data-pane]').forEach(function (pane) {
            pane.hidden = pane.dataset.pane !== mode;
        });
        row.dataset.mode = mode;

        if (mode === 'edit') {
            var input = row.querySelector('[data-pane="edit"] input[name="name"]');
            input.value = row.dataset.name;
            showError(input, '');
            input.focus();
            input.select();
        } else if (mode === 'delete') {
            row.querySelector('[data-pane="delete"] [data-action="cancel"]').focus();
        } else if (row._opener) {
            row._opener.focus();
        }
    }

    function initCategories() {
        var addForm = document.getElementById('categoryAddForm');
        var list = document.getElementById('categoryList');

        if (!addForm && !list) return;

        if (addForm) {
            var addInput = document.getElementById('newCategoryName');

            addInput.addEventListener('input', function () {
                if (addInput.classList.contains('is-invalid')) {
                    showError(addInput, validateCategoryName(addInput));
                }
            });

            addForm.addEventListener('submit', function (e) {
                var message = validateCategoryName(addInput);
                showError(addInput, message);
                if (message) {
                    e.preventDefault();
                    addInput.focus();
                }
            });
        }

        if (!list) return;

        list.addEventListener('click', function (e) {
            var btn = e.target.closest('[data-action]');
            if (!btn) return;

            var row = btn.closest('[data-mode]');
            var action = btn.dataset.action;

            if (action === 'edit' || action === 'delete') {
                // One row open at a time
                list.querySelectorAll('[data-mode]').forEach(function (other) {
                    if (other !== row && other.dataset.mode !== 'view') setCategoryMode(other, 'view');
                });
                row._opener = btn;
                setCategoryMode(row, action);
            } else if (action === 'cancel') {
                setCategoryMode(row, 'view');
            }
        });

        list.addEventListener('input', function (e) {
            var input = e.target;
            if (input.matches('[data-pane="edit"] input[name="name"]') && input.classList.contains('is-invalid')) {
                showError(input, validateCategoryName(input, input.closest('[data-mode]')));
            }
        });

        list.addEventListener('submit', function (e) {
            var form = e.target;
            if (form.dataset.pane !== 'edit') return;

            var input = form.querySelector('input[name="name"]');
            var message = validateCategoryName(input, form.closest('[data-mode]'));
            showError(input, message);

            if (message) {
                e.preventDefault();
                input.focus();
            }
        });

        list.addEventListener('keydown', function (e) {
            if (e.key !== 'Escape') return;

            var row = e.target.closest('[data-mode]');
            if (row && row.dataset.mode !== 'view') setCategoryMode(row, 'view');
        });
    }

    /* =====================================
       INIT ON DOM READY
       ===================================== */
    document.addEventListener('DOMContentLoaded', function () {
        initNowServingBoard();
        initMenu();
        initPasswordToggles();
        initAuthForms();
        initMenuItemsTable();
        initItemForm();
        initCategories();
    });
})();