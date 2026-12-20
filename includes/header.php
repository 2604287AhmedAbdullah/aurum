<?php
require_once __DIR__ . '/db.php';
$currentPage = basename($_SERVER['PHP_SELF']);
$flash = getFlash();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= isset($pageTitle) ? e($pageTitle) . ' | ' : '' ?>Aurum Fine Jewelry</title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,400;0,500;0,600;0,700;1,400&family=Montserrat:wght@300;400;500;600&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body>
<header class="site-header">
    <div class="container nav-wrap">
        <a href="index.php" class="brand">AURUM<span>FINE JEWELRY</span></a>

        <button class="menu-toggle" id="menuToggle" aria-label="Toggle Menu">&#9776;</button>

        <nav class="main-nav" id="mainNav">
            <a href="index.php" class="<?= $currentPage === 'index.php' ? 'active' : '' ?>">Home</a>
            <a href="about.php" class="<?= $currentPage === 'about.php' ? 'active' : '' ?>">About Us</a>
            <a href="shop.php" class="<?= $currentPage === 'shop.php' ? 'active' : '' ?>">
                Shop <span class="cart-pill" id="navCartCount">0</span>
            </a>
            <a href="gallery.php" class="<?= $currentPage === 'gallery.php' ? 'active' : '' ?>">Gallery</a>
            <a href="contact.php" class="<?= $currentPage === 'contact.php' ? 'active' : '' ?>">Contact</a>

            <?php if (isAdmin()): ?>
                <a href="admin.php" class="<?= $currentPage === 'admin.php' ? 'active' : '' ?>">Admin</a>
            <?php endif; ?>

            <?php if (isLoggedIn()): ?>
                <span class="nav-user">Hi, <?= e($_SESSION['user']['name']) ?></span>
                <a href="logout.php" class="btn btn-sm btn-outline">Logout</a>
            <?php else: ?>
                <a href="login.php" class="<?= $currentPage === 'login.php' ? 'active' : '' ?>">Login</a>
                <a href="register.php" class="btn btn-sm">Register</a>
            <?php endif; ?>
        </nav>
    </div>
</header>

<main class="main-content">
    <?php if ($flash): ?>
        <div class="container">
            <div class="alert alert-<?= e($flash['type']) ?>">
                <?= e($flash['message']) ?>
            </div>
        </div>
    <?php endif; ?>
