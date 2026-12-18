<?php
// Shows one-time success / error messages set with flash_set().
$alerts = array_filter([
    'success' => flash_get('success'),
    'error'   => flash_get('error'),
]);
if (!$alerts) return;
?>
<style>
    .toast-stack {
        position: fixed;
        top: calc(var(--header-height, 72px) + var(--space-md));
        right: var(--space-md);
        z-index: 3000;
        display: flex;
        flex-direction: column;
        gap: var(--space-sm);
        width: min(360px, calc(100vw - 2 * var(--space-md)));
        pointer-events: none;
    }

    .toast {
        pointer-events: auto;
        display: flex;
        align-items: flex-start;
        gap: var(--space-sm);
        padding: 0.85rem 1rem;
        border: 1px solid;
        border-radius: var(--radius-md);
        box-shadow: var(--shadow-lg);
        font-size: 0.92rem;
        line-height: 1.45;
        animation: toast-in 0.25s ease;
    }

    .toast.is-leaving {
        animation: toast-out 0.2s ease forwards;
    }

    .toast--success {
        background: #EAF6EE;
        border-color: var(--color-success);
        color: #1d6a36;
    }

    .toast--error {
        background: #FCEDEC;
        border-color: var(--color-danger);
        color: var(--color-danger);
    }

    .toast-icon {
        flex: 0 0 auto;
        margin-top: 2px;
        font-size: 1rem;
    }

    .toast-body { flex: 1; min-width: 0; overflow-wrap: anywhere; }

    .toast-close {
        flex: 0 0 auto;
        display: inline-flex;
        align-items: center;
        justify-content: center;
        width: 26px;
        height: 26px;
        margin: -2px -4px 0 0;
        border: none;
        border-radius: 50%;
        background: none;
        color: inherit;
        opacity: 0.65;
        font-size: 0.85rem;
        cursor: pointer;
        transition: opacity 0.15s ease, background-color 0.15s ease;
    }

    .toast-close:hover {
        opacity: 1;
        background-color: rgba(0, 0, 0, 0.06);
    }

    @keyframes toast-in {
        from { opacity: 0; transform: translateX(16px); }
        to   { opacity: 1; transform: translateX(0); }
    }

    @keyframes toast-out {
        from { opacity: 1; transform: translateX(0); }
        to   { opacity: 0; transform: translateX(16px); }
    }

    @media (prefers-reduced-motion: reduce) {
        .toast, .toast.is-leaving { animation: none; }
    }
</style>

<div class="toast-stack" id="toastStack" aria-live="polite">
    <?php foreach ($alerts as $type => $message): ?>
        <div class="toast toast--<?= e($type) ?>" role="<?= $type === 'error' ? 'alert' : 'status' ?>">
            <i class="fa-solid <?= $type === 'error' ? 'fa-circle-exclamation' : 'fa-circle-check' ?> toast-icon" aria-hidden="true"></i>
            <div class="toast-body"><?= e((string) $message) ?></div>
            <button type="button" class="toast-close" aria-label="Dismiss notification">
                <i class="fa-solid fa-xmark" aria-hidden="true"></i>
            </button>
        </div>
    <?php endforeach; ?>
</div>

<script>
(function () {
    var stack = document.getElementById('toastStack');
    if (!stack) return;

    function dismiss(toast) {
        if (!toast || toast.classList.contains('is-leaving')) return;
        toast.classList.add('is-leaving');
        setTimeout(function () {
            toast.remove();
            if (!stack.querySelector('.toast')) stack.remove();
        }, 200);
    }

    stack.addEventListener('click', function (e) {
        var btn = e.target.closest('.toast-close');
        if (btn) dismiss(btn.closest('.toast'));
    });

    // Auto-dismiss after 6 seconds
    stack.querySelectorAll('.toast').forEach(function (toast) {
        setTimeout(function () { dismiss(toast); }, 6000);
    });
})();
</script>