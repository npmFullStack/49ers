<?php
declare(strict_types=1);

/**
 * Loaded once from index.php: constants, class autoloader,
 * helper functions and the session.
 */
define('BASE_PATH', dirname(__DIR__));

// Loads classes from /classes, /models and /controllers on demand.
spl_autoload_register(function (string $class): void {
    $dirs = ['classes', 'models', 'controllers'];

    foreach ($dirs as $dir) {
        $file = BASE_PATH . '/' . $dir . '/' . $class . '.php';
        if (is_file($file)) {
            require_once $file;
            return;
        }
    }

    // Legacy filename fallback: class MenuItem lives in MenuItems.php
    $legacy = BASE_PATH . '/models/' . $class . 's.php';
    if (is_file($legacy)) {
        require_once $legacy;
    }
});

require_once __DIR__ . '/functions.php';

if (session_status() === PHP_SESSION_NONE) {
    session_set_cookie_params([
        'lifetime' => 0,
        'path'     => '/',
        'secure'   => !empty($_SERVER['HTTPS']),
        'httponly' => true,
        'samesite' => 'Lax',
    ]);
    session_start();
}

// Messages flashed by the previous request become readable now.
flash_rotate();