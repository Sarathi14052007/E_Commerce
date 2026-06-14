<?php
require_once __DIR__ . '/db.php';
require_once __DIR__ . '/cart.php';
require_once __DIR__ . '/auth.php';
initCart();
initAuth();
$cartCount = getCartCount();
$currentPage = basename($_SERVER['PHP_SELF'], '.php');
$user = currentUser();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? htmlspecialchars($pageTitle) . ' — ' : '' ?><?= SITE_NAME ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Playfair+Display:ital,wght@0,400;0,600;0,700;0,800;1,400;1,700&family=Crimson+Text:ital,wght@0,400;0,600;0,700;1,400&family=Josefin+Sans:wght@300;400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
    <header class="site-header">
        <div class="container header-inner">
            <a href="index.php" class="logo">
                <div class="logo-ornament">⚜</div>
                <div class="logo-text">
                    <span class="logo-name"><?= SITE_NAME ?></span>
                    <span class="logo-tagline"><?= SITE_TAGLINE ?></span>
                </div>
            </a>
            <nav class="main-nav">
                <a href="index.php" class="<?= $currentPage === 'index' ? 'active' : '' ?>">Home</a>
                <a href="products.php" class="<?= $currentPage === 'products' ? 'active' : '' ?>">Collection</a>
                <a href="cart.php" class="cart-link <?= $currentPage === 'cart' ? 'active' : '' ?>">
                    Cart <span class="cart-badge" id="cart-count"><?= $cartCount ?></span>
                </a>
                <?php if ($user && $user['role'] === 'admin'): ?>
                <a href="admin.php" class="<?= $currentPage === 'admin' ? 'active' : '' ?>">Admin</a>
                <?php endif; ?>
                <?php if ($user): ?>
                <span class="nav-user">Hello, <?= htmlspecialchars($user['username']) ?></span>
                <a href="logout.php" class="nav-logout">Logout</a>
                <?php else: ?>
                <a href="login.php" class="<?= $currentPage === 'login' ? 'active' : '' ?>">Sign In</a>
                <?php endif; ?>
            </nav>
            <button class="nav-toggle" id="nav-toggle" aria-label="Toggle menu">
                <span></span><span></span><span></span>
            </button>
        </div>
    </header>
    <main>
