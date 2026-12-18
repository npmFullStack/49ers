<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Let the built-in PHP server serve real files directly (CSS, JS, images)
if ($uri !== '/' && file_exists(__DIR__ . $uri)) {
    return false;
}

// Layout used by each page: 'AppLayout' (public) or 'MainLayout' (sidebar app)
$layout = 'AppLayout';

switch ($uri) {
    case '/':
    case '/home':
        $page = 'Home';
        break;
    case '/signin':
        $page = 'SignIn';
        break;
    case '/signup':
        $page = 'SignUp';
        break;
    case '/dashboard':
        $page   = 'Dashboard';
        $layout = 'MainLayout';
        break;
    case '/menu-items':
        $page   = 'MenuItems';
        $layout = 'MainLayout';
        break;
    case '/menu-items/new':
        $page   = 'NewItem';
        $layout = 'MainLayout';
        break;
    case '/menu-items/categories':
        $page   = 'Category';
        $layout = 'MainLayout';
        break;
    case '/signout':
        // Placeholder until real authentication exists
        header('Location: /signin');
        exit;
    default:
        http_response_code(404);
        echo "404 Not Found";
        exit;
}

$pageFile = __DIR__ . "/views/pages/{$page}.php";
if (!file_exists($pageFile)) {
    http_response_code(404);
    echo "Page file missing: views/pages/{$page}.php";
    exit;
}

ob_start();
require $pageFile;
$content = ob_get_clean();

require __DIR__ . "/views/layouts/{$layout}.php";