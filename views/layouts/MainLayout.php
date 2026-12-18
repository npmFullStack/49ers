<?php
// Current path, used to highlight the active sidebar link.
$currentPath = rtrim(parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH), '/') ?: '/';

$isAdmin = auth()->isAdmin();

// Admin sees the management pages; customer sees the kiosk-style ordering flow.
if ($isAdmin) {
    $mainNav = [
        ['label' => 'Dashboard',  'href' => '/dashboard',  'icon' => 'fa-gauge-high'],
        ['label' => 'Menu Items', 'href' => '/menu-items', 'icon' => 'fa-burger'],
        ['label' => 'Orders',     'href' => '/orders',     'icon' => 'fa-receipt'],
        ['label' => 'Reports',    'href' => '/reports',    'icon' => 'fa-chart-line'],
    ];
} else {
    $mainNav = [
        ['label' => 'Order',      'href' => '/order',      'icon' => 'fa-utensils'],
        ['label' => 'My Orders',  'href' => '/my-orders',  'icon' => 'fa-bag-shopping'],
    ];
}

$bottomNav = [
    ['label' => 'Settings',  'href' => '/settings', 'icon' => 'fa-gear'],
    ['label' => 'Sign Out',  'href' => '/signout',  'icon' => 'fa-right-from-bracket', 'class' => 'sidebar-link--danger'],
];

// Renders one sidebar link.
$renderLink = function (array $link) use ($currentPath) {
    $isActive = $currentPath === $link['href'];
    $classes  = 'sidebar-link'
        . ($isActive ? ' active' : '')
        . (isset($link['class']) ? ' ' . $link['class'] : '');
    ?>
    <li>
        <a href="<?= htmlspecialchars($link['href']) ?>"
           class="<?= $classes ?>"
           title="<?= htmlspecialchars($link['label']) ?>"
           <?= $isActive ? 'aria-current="page"' : '' ?>>
            <i class="fa-solid <?= htmlspecialchars($link['icon']) ?> sidebar-icon"></i>
            <span class="sidebar-label"><?= htmlspecialchars($link['label']) ?></span>
        </a>
    </li>
    <?php
};
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= htmlspecialchars($title ?? '49ers') ?></title>

    <!-- Poppins Font -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Layout CSS (base, header, sidebar, notifications) -->
    <link rel="stylesheet" href="/views/layouts/layouts.css">

    <!-- Pages CSS (Dashboard, Menu Items, ...) -->
    <link rel="stylesheet" href="/views/pages/pages.css">
</head>
<body class="has-sidebar">
    <!-- Header -->
    <header class="main-header">
        <div class="main-header-left">
            <button type="button" class="sidebar-toggle" id="sidebarToggle"
                    aria-label="Toggle sidebar" aria-controls="sidebar" aria-expanded="true">
                <i class="fa-solid fa-bars"></i>
            </button>

            <a href="<?= $isAdmin ? '/dashboard' : '/order' ?>" class="logo">
                <img src="/assets/images/logo.png" alt="49ers logo" class="logo-img">
                <span>49ers</span>
            </a>
        </div>

        <div class="main-header-right">
            <div class="notif-wrap">
                <button type="button" class="notif-toggle" id="notifToggle"
                        aria-label="Notifications" aria-haspopup="true"
                        aria-expanded="false" aria-controls="notifMenu">
                    <i class="fa-solid fa-bell"></i>
                    <span class="notif-badge" id="notifBadge" hidden>0</span>
                </button>

                <?php include __DIR__ . '/../components/NotificationMenu.php'; ?>
            </div>
        </div>
    </header>

    <div class="app-body">
        <!-- Sidebar -->
        <aside class="sidebar" id="sidebar" aria-label="Main navigation">
            <nav class="sidebar-nav">
                <ul class="sidebar-list">
                    <?php foreach ($mainNav as $link) $renderLink($link); ?>
                </ul>

                <ul class="sidebar-list sidebar-list--bottom">
                    <?php foreach ($bottomNav as $link) $renderLink($link); ?>
                </ul>
            </nav>
        </aside>

        <div class="sidebar-backdrop" id="sidebarBackdrop"></div>

        <!-- Main Content -->
        <main class="app-main">
            <?php include __DIR__ . '/../components/Alert.php'; ?>
            <?= $content ?? '' ?>
        </main>
    </div>

    <!-- Layout JS -->
    <script src="/views/layouts/layouts.js"></script>

    <!-- Pages JS -->
    <script src="/views/pages/pages.js"></script>
</body>
</html>