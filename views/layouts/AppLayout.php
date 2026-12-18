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

    <!-- Layout CSS (base, header, footer) -->
    <link rel="stylesheet" href="/views/layouts/layouts.css">

    <!-- Pages CSS (Home, Sign In, Sign Up) -->
    <link rel="stylesheet" href="/views/pages/pages.css">
</head>
<body>
    <!-- Header -->
    <header class="app-header">
        <a href="/" class="logo">
            <img src="/assets/images/logo.png" alt="49ers logo" class="logo-img">
            <span>49ers</span>
        </a>

        <button class="menu-toggle" id="menuToggle" aria-label="Toggle menu" aria-expanded="false">
            <i class="fa-solid fa-bars"></i>
        </button>

        <nav class="auth-buttons" id="authButtons">
            <?php if (is_logged_in()): ?>
                <?php if (auth()->isAdmin()): ?>
                    <a href="/dashboard" class="btn btn-outline">
                        <i class="fa-solid fa-gauge-high"></i>
                        Dashboard
                    </a>
                <?php endif; ?>
                <a href="/signout" class="btn btn-primary">
                    <i class="fa-solid fa-right-from-bracket"></i>
                    Sign Out
                </a>
            <?php else: ?>
                <a href="/signin" class="btn btn-outline">
                    <i class="fa-solid fa-right-to-bracket"></i>
                    Sign In
                </a>
                <a href="/signup" class="btn btn-primary">
                    <i class="fa-solid fa-user-plus"></i>
                    Sign Up
                </a>
            <?php endif; ?>
        </nav>
    </header>

    <!-- Main Content -->
    <main>
        <?php include __DIR__ . '/../components/Alert.php'; ?>
        <?= $content ?? '' ?>
    </main>

    <!-- Footer -->
    <footer class="app-footer">
        Developed by <span class="accent">Jihyo Patlunag</span>
    </footer>

    <!-- Layout JS -->
    <script src="/views/layouts/layouts.js"></script>

    <!-- Pages JS -->
    <script src="/views/pages/pages.js"></script>
</body>
</html>