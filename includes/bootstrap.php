<?php
declare(strict_types=1);

/**
 * Loaded once from index.php: constants, class autoloader,
 * helper functions and the session.
 */
define('BASE_PATH', dirname(__DIR__));

// Loads classes/ClassName.php on demand.
spl_autoload_register(function (string $class): void {
    $file = BASE_PATH . '/classes/' . $class . '.php';
    if (is_file($file)) {
        require_once $file;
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
