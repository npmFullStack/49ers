<?php
$title = 'Sign Up — 49ers';
?>

<section class="section section--soft section--center">
    <div class="card card--lg card-body card-body--xl mw-sm">
        <div class="auth-logo row row--center mb-lg">
            <img src="/assets/images/logo.png" alt="49ers logo">
        </div>

        <h1 class="title title--sm text-center mb-xs">Create your account</h1>
        <p class="text-muted text-center mb-xl">Sign up to order your food straight from your phone.</p>

        <form class="stack" action="/signup" method="post" data-auth-form novalidate>
            <?= csrf_field() ?>
            <div class="form-row">
                <div class="form-group">
                    <label class="form-label" for="firstname">First name</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-user input-icon"></i>
                        <input class="form-input<?= error('firstname') ? ' is-invalid' : '' ?>" type="text" id="firstname" name="firstname" value="<?= e(old('firstname')) ?>"
                               placeholder="Juan" autocomplete="given-name"
                               data-label="First name" required>
                    </div>
                    <p class="form-error" data-error-for="firstname" role="alert"><?= e(error('firstname')) ?></p>
                </div>

                <div class="form-group">
                    <label class="form-label" for="lastname">Last name</label>
                    <div class="input-wrap">
                        <i class="fa-solid fa-user input-icon"></i>
                        <input class="form-input<?= error('lastname') ? ' is-invalid' : '' ?>" type="text" id="lastname" name="lastname" value="<?= e(old('lastname')) ?>"
                               placeholder="Dela Cruz" autocomplete="family-name"
                               data-label="Last name" required>
                    </div>
                    <p class="form-error" data-error-for="lastname" role="alert"><?= e(error('lastname')) ?></p>
                </div>
            </div>

            <div class="form-group">
                <label class="form-label" for="email">Email</label>
                <div class="input-wrap">
                    <i class="fa-solid fa-envelope input-icon"></i>
                    <input class="form-input<?= error('email') ? ' is-invalid' : '' ?>" type="email" id="email" name="email" value="<?= e(old('email')) ?>"
                           placeholder="you@example.com" autocomplete="email"
                           data-label="Email" required>
                </div>
                <p class="form-error" data-error-for="email" role="alert"><?= e(error('email')) ?></p>
            </div>

            <div class="form-group">
                <label class="form-label" for="password">Password</label>
                <div class="input-wrap input-wrap--password">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <input class="form-input<?= error('password') ? ' is-invalid' : '' ?>" type="password" id="password" name="password"
                           placeholder="At least 8 characters" autocomplete="new-password"
                           data-label="Password" data-min-length="8" required>
                    <button type="button" class="icon-btn icon-btn--inset" data-toggle-password="password"
                            aria-label="Show password">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                <p class="form-error" data-error-for="password" role="alert"><?= e(error('password')) ?></p>
            </div>

            <div class="form-group">
                <label class="form-label" for="confirm_password">Confirm password</label>
                <div class="input-wrap input-wrap--password">
                    <i class="fa-solid fa-lock input-icon"></i>
                    <input class="form-input<?= error('confirm_password') ? ' is-invalid' : '' ?>" type="password" id="confirm_password" name="confirm_password"
                           placeholder="Re-enter your password" autocomplete="new-password"
                           data-label="Confirm password" data-matches="password" required>
                    <button type="button" class="icon-btn icon-btn--inset" data-toggle-password="confirm_password"
                            aria-label="Show password">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                <p class="form-error" data-error-for="confirm_password" role="alert"><?= e(error('confirm_password')) ?></p>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block mt-sm">
                <i class="fa-solid fa-user-plus"></i> Create Account
            </button>
        </form>

        <p class="text-center text-muted mt-lg">
            Already have an account? <a class="link-strong" href="/signin">Sign in</a>
        </p>
    </div>
</section>