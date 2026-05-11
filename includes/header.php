<?php
require_once __DIR__ . '/functions.php';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= $pageTitle ?? 'DriveElite — Premium Car Rental' ?></title>
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link href="https://fonts.googleapis.com/css2?family=Bebas+Neue&family=DM+Sans:ital,opsz,wght@0,9..40,300;0,9..40,400;0,9..40,500;0,9..40,700;1,9..40,300&family=Space+Mono:wght@400;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
    <?= $extraCss ?? '' ?>
</head>
<body>

<!-- NAVBAR -->
<nav class="navbar" id="navbar">
    <a href="index.php" class="nav-logo">
        <span class="logo-icon">◈</span>
        DriveElite
    </a>
    <div class="nav-links">
        <a href="index.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'index.php' ? 'active' : '' ?>">Home</a>
        <a href="cars.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'cars.php' ? 'active' : '' ?>">Fleet</a>
        <a href="about.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'about.php' ? 'active' : '' ?>">About</a>
        <a href="contact.php" class="nav-link <?= basename($_SERVER['PHP_SELF']) === 'contact.php' ? 'active' : '' ?>">Contact</a>
    </div>
    <div class="nav-actions">
        <?php if (isLoggedIn()): ?>
            <?php if (isAdmin()): ?>
                <a href="/car-rental/admin/dashboard.php" class="btn-nav-secondary">Admin Panel</a>
            <?php endif; ?>
            <a href="profile.php" class="btn-nav-primary">
                <i class="fa fa-user"></i> <?= htmlspecialchars($_SESSION['user']['name']) ?>
            </a>
            <a href="logout.php" class="nav-link">Logout</a>
        <?php else: ?>
            <a href="login.php" class="btn-nav-secondary">Login</a>
            <a href="register.php" class="btn-nav-primary">Get Started</a>
        <?php endif; ?>
    </div>
    <button class="hamburger" id="hamburger" aria-label="Menu">
        <span></span><span></span><span></span>
    </button>
</nav>

<!-- MOBILE MENU -->
<div class="mobile-menu" id="mobileMenu">
    <a href="index.php">Home</a>
    <a href="cars.php">Fleet</a>
    <a href="about.php">About</a>
    <a href="contact.php">Contact</a>
    <?php if (isLoggedIn()): ?>
        <a href="profile.php">My Profile</a>
        <a href="logout.php">Logout</a>
    <?php else: ?>
        <a href="/login.php">Login</a>
        <a href="/register.php">Register</a>
    <?php endif; ?>
</div>

<!-- FLASH MESSAGES -->
<?php $flash = getFlash(); if ($flash): ?>
<div class="flash flash-<?= $flash['type'] ?>" id="flashMsg">
    <i class="fa fa-<?= $flash['type'] === 'success' ? 'check-circle' : 'exclamation-circle' ?>"></i>
    <?= htmlspecialchars($flash['message']) ?>
    <button onclick="this.parentElement.remove()" class="flash-close">×</button>
</div>
<?php endif; ?>
