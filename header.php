<?php
require_once __DIR__ . '/db.php';

$currentUser = current_user();
$activePage = $activePage ?? 'home';
$pageTitle = $pageTitle ?? 'RHU SAN ISDIDRO PREGNANT HEALTHCARE BOOKING MANAGEMENT SYSTEM';
$extraHead = $extraHead ?? '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <meta name="description" content="RHU San Isidro Pregnancy Healthcare Booking">
    <title><?= htmlspecialchars($pageTitle) ?></title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css" rel="stylesheet">
    <?= $extraHead ?>
</head>
<body>
<header class="site-header sticky-top">
    <nav class="navbar navbar-expand-lg">
        <div class="container-fluid px-3 px-lg-4">
            <a class="navbar-brand d-flex align-items-center gap-2" href="<?= asset_path('index.php') ?>">
                <img src="<?= asset_path('assets/icons/logo (2).png') ?>" class="brand-logo" alt="RHU San Isidro logo">
                <span>
                    <strong>RHU SAN ISDIDRO PREGNANT HEALTHCARE BOOKING MANAGEMENT SYSTEM</strong>
                    <small>Pregnant Healthcare Booking</small>
                </span>
            </a>

            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#mainNav" aria-label="Toggle navigation">
                <span class="navbar-toggler-icon"></span>
            </button>

            <div class="collapse navbar-collapse" id="mainNav">
                <ul class="navbar-nav mx-auto">
                    <li class="nav-item"><a class="nav-link <?= $activePage === 'home' ? 'active' : '' ?>" href="<?= asset_path('pages/home.php') ?>">Home</a></li>
                    <li class="nav-item"><a class="nav-link <?= $activePage === 'resources' ? 'active' : '' ?>" href="<?= asset_path('pages/Health_Resources.php') ?>">Health Resources</a></li>
                    <li class="nav-item"><a class="nav-link <?= $activePage === 'contact' ? 'active' : '' ?>" href="<?= asset_path('pages/contact.php') ?>">Contact</a></li>
                    <li class="nav-item"><a class="nav-link <?= $activePage === 'info' ? 'active' : '' ?>" href="<?= asset_path('pages/information.php') ?>">Info</a></li>
                </ul>

                <div class="d-flex align-items-center gap-3">
                    <a href="<?= asset_path('pages/Booking.php') ?>" class="btn btn-book">Book Now</a>
                    <?php if ($currentUser): ?>
                        <span class="profile-text"><?= htmlspecialchars($currentUser['first_name']) ?> <?= htmlspecialchars($currentUser['last_name']) ?></span>
                        <a href="<?= asset_path('pages/Log-in.php?action=logout') ?>" class="btn btn-sm btn-outline-light">Logout</a>
                    <?php else: ?>
                        <a href="<?= asset_path('pages/Log-in.php') ?>" class="btn btn-book">Log In</a>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>
</header>




