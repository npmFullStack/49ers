<?php
/**
 * Global helper functions used by index.php, the controllers and the views.
 */

/* ---------- Config + output ---------- */

/** Read a config value with dot notation: config('db.host'). */
function config(string $key, mixed $default = null): mixed
{
    static $config = null;
    $config ??= require BASE_PATH . '/config/config.php';

    $value = $config;
    foreach (explode('.', $key) as $part) {
        if (!is_array($value) || !array_key_exists($part, $value)) {
            return $default;
        }
        $value = $value[$part];
    }
    return $value;
}

/** Escape a value for safe HTML output. */
function e(?string $value): string
{
    return htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
}

/** Send a redirect and stop the script. */
function redirect(string $path): never
{
    header('Location: ' . $path);
    exit;
}

/* ---------- Flash messages (survive exactly one redirect) ---------- */

function flash_set(string $key, mixed $value): void
{
    $_SESSION['_flash_next'][$key] = $value;
}

function flash_get(string $key, mixed $default = null): mixed
{
    return $_SESSION['_flash_now'][$key] ?? $default;
}

function flash_rotate(): void
{
    $_SESSION['_flash_now']  = $_SESSION['_flash_next'] ?? [];
    $_SESSION['_flash_next'] = [];
}

/** Value the person typed before a failed submit. */
function old(string $field): string
{
    return (string) (flash_get('old', [])[$field] ?? '');
}

/** Validation message for a field, or '' when there is none. */
function error(string $field): string
{
    return (string) (flash_get('errors', [])[$field] ?? '');
}

/* ---------- CSRF ---------- */

function csrf_token(): string
{
    return $_SESSION['_csrf'] ??= bin2hex(random_bytes(32));
}

function csrf_field(): string
{
    return '<input type="hidden" name="_csrf" value="' . e(csrf_token()) . '">';
}

function verify_csrf(): bool
{
    $sent = $_POST['_csrf'] ?? '';
    return is_string($sent) && hash_equals(csrf_token(), $sent);
}

/* ---------- Authentication ---------- */

function auth(): Auth
{
    static $auth = null;
    return $auth ??= new Auth();
}

function is_logged_in(): bool
{
    return auth()->check();
}

function current_user(): ?array
{
    return auth()->user();
}

/** Where a person lands right after signing in or signing up. */
function home_path_for(?array $user): string
{
    return ($user['role'] ?? '') === 'admin' ? '/dashboard' : '/order';
}

function require_login(): void
{
    if (!is_logged_in()) {
        flash_set('error', 'Please sign in to continue.');
        redirect('/signin');
    }
}

function require_guest(): void
{
    if (is_logged_in()) {
        redirect(home_path_for(current_user()));
    }
}

function require_admin(): void
{
    require_login();
    if (!auth()->isAdmin()) {
        http_response_code(403);
        echo '403 Forbidden';
        exit;
    }
}
