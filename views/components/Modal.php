<!-- Sign in / Sign up prompt modal -->
<link rel="stylesheet" href="/views/components/components.css">

<div class="modal-overlay" id="authModal" hidden>
    <div class="modal-box" role="dialog" aria-modal="true" aria-labelledby="authModalTitle">
        <button type="button" class="modal-close" id="authModalClose" aria-label="Close">
            <i class="fa-solid fa-xmark"></i>
        </button>

        <div class="modal-icon">
            <i class="fa-solid fa-bag-shopping"></i>
        </div>

        <h3 class="modal-title" id="authModalTitle">Sign in to start your order</h3>
        <p class="modal-text">
            Sign in or create an account first to add
            <strong id="authModalItem">this item</strong> to your order.
        </p>

        <div class="modal-actions">
            <a href="/signin" class="btn btn-primary btn-block">
                <i class="fa-solid fa-right-to-bracket"></i> Sign In
            </a>
            <a href="/signup" class="btn btn-outline btn-block">
                <i class="fa-solid fa-user-plus"></i> Create Account
            </a>
        </div>

        <button type="button" class="modal-later" id="authModalLater">Maybe later</button>
    </div>
</div>

<script src="/views/components/components.js" defer></script>