<?php
$title = 'Sign In — 49ers';
?>

<section class="section section--soft section--center">
    <div class="card card--lg card-body card-body--xl mw-xs">
        <div class="auth-logo row row--center mb-lg">
            <img src="/assets/images/logo.png" alt="49ers logo">
        </div>

        <h1 class="title title--sm text-center mb-xs">Sign in to your account</h1>
        <p class="text-muted text-center mb-xl">Welcome back! Enter your details to continue.</p>

        <form class="stack" action="/signin" method="post" data-auth-form novalidate>
            <?= csrf_field() ?>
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
                           placeholder="Enter your password" autocomplete="current-password"
                           data-label="Password" required>
                    <button type="button" class="icon-btn icon-btn--inset" data-toggle-password="password"
                            aria-label="Show password">
                        <i class="fa-solid fa-eye"></i>
                    </button>
                </div>
                <p class="form-error" data-error-for="password" role="alert"><?= e(error('password')) ?></p>
            </div>

            <button type="submit" class="btn btn-primary btn-lg btn-block mt-sm">
                <i class="fa-solid fa-right-to-bracket"></i> Sign In
            </button>
        </form>

        <p class="text-center text-muted mt-lg">
            Don't have an account? <a class="link-strong" href="/signup">Sign Up</a>
        </p>
    </div>
</section>