<?php
$uri = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH);

// Let the built-in PHP server serve real static files (CSS, JS, images).
// Source files must never be reachable directly: every page goes through this router.
if ($uri !== '/' && is_file(__DIR__ . $uri)) {
    if (preg_match('/\.(php|sql|md)$/i', $uri)) {
        http_response_code(404);
        echo '404 Not Found';
        exit;
    }
    return false;
}

require __DIR__ . '/includes/bootstrap.php';
require_once __DIR__ . '/controllers/OrderController.php';

$method = $_SERVER['REQUEST_METHOD'];
$auth   = new AuthController();

// Pages only an admin may open
$adminRoutes = [
    '/dashboard',
    '/menu-items',
    '/menu-items/new',
    '/menu-items/categories',
    '/orders',
    '/reports',
];

// Layout used by each page: 'AppLayout' (public / guests) or 'MainLayout' (signed-in app)
$layout = 'AppLayout';

switch ($uri) {
    /* ---- Public pages (AppLayout) ---- */
    case '/':
    case '/home':
        $page = 'Home';
        break;

    case '/signin':
        require_guest();
        if ($method === 'POST') {
            $auth->login();      // redirects, never returns
        }
        $page = 'SignIn';
        break;

    case '/signup':
        require_guest();
        if ($method === 'POST') {
            $auth->register();   // redirects, never returns
        }
        $page = 'SignUp';
        break;

    case '/signout':
        $auth->logout();
        break;

    /* ---- Customer (kiosk) pages (MainLayout, login required) ---- */
    case '/order':
        $page   = 'Order';
        $layout = 'MainLayout';
        break;

    case '/order/checkout':
        if ($method !== 'POST') {
            redirect('/order');
        }
        (new OrderController())->checkout();   // redirects, never returns
        break;

    case '/my-orders':
        $page   = 'MyOrders';
        $layout = 'MainLayout';
        break;

    /* ---- Admin pages (MainLayout, admin required) ---- */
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

    case '/orders':
        $page   = 'Orders';
        $layout = 'MainLayout';
        break;

    case '/reports':
        $page   = 'Reports';
        $layout = 'MainLayout';
        break;

    default:
        http_response_code(404);
        echo '404 Not Found';
        exit;
}

// Everything in the sidebar app needs a signed-in user; admin pages need an admin.
if ($layout === 'MainLayout') {
    in_array($uri, $adminRoutes, true) ? require_admin() : require_login();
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