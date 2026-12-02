<?php
/**
 * Rang Vilas — Shared Document Head, Desktop/Mobile Header, and Mobile Drawer Navigation.
 *
 * Expected page variables before including:
 * - $pageTitle (string)
 * - $pageDescription (string)
 * - $currentPage (string: 'home' | 'about' | 'stay' | 'gallery' | 'discover-bundi' | 'contact')
 */

require_once __DIR__ . '/nav.php';

$pageTitle = $pageTitle ?? 'Rang Vilas — Boutique Heritage Residence in Bundi, Rajasthan';
$pageDescription = $pageDescription ?? 'Rang Vilas is a 10-room heritage residence in Bundi, Rajasthan offering Superior, Deluxe, and Suites stays rooted in living Rajasthani craft.';
$currentPage = $currentPage ?? 'home';
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">

    <!-- Google Fonts: Elsie, Antic Didone, Manrope -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Antic+Didone&family=Elsie:wght@400;900&family=Manrope:wght@400;500;600;700&display=swap" rel="stylesheet">

    <!-- Bootstrap 5 CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-QWTKZyjpPEjISv5WaRU9OFeRpok6YctnYmDr5pNlyT2bRjXh0JMhjY6hW+ALEwIH" crossorigin="anonymous">

    <!-- Rang Vilas V2.6 Stylesheet -->
    <link rel="stylesheet" href="assets/css/style.css">
</head>
<body class="rv-body" data-page="<?= e($currentPage) ?>">
    <header class="rv-header">
        <!-- Desktop Header (V2.6 102px) -->
        <div class="rv-header-desktop d-none d-lg-flex">
            <div class="rv-header-row">
                <nav class="rv-nav-left" aria-label="Primary Navigation Left">
                    <?php foreach ($navLeft as $item): ?>
                        <a href="<?= e($item['href']) ?>"
                           class="rv-nav-link<?= $currentPage === $item['slug'] ? ' is-active' : '' ?>"
                           <?= $currentPage === $item['slug'] ? 'aria-current="page"' : '' ?>>
                            <?= e($item['label']) ?>
                        </a>
                    <?php endforeach; ?>
                </nav>

                <a href="index.php" class="rv-brand-lockup" aria-label="Rang Vilas Homepage">
                    <img src="<?= e($siteMeta['wordmark']) ?>" alt="Rang Vilas" class="rv-wordmark-img" width="192" height="64">
                    <span class="rv-brand-sub"><?= e($siteMeta['tagline']) ?></span>
                </a>

                <nav class="rv-nav-right" aria-label="Primary Navigation Right">
                    <?php foreach ($navRight as $item): ?>
                        <a href="<?= e($item['href']) ?>"
                           class="rv-nav-link<?= $currentPage === $item['slug'] ? ' is-active' : '' ?>"
                           <?= $currentPage === $item['slug'] ? 'aria-current="page"' : '' ?>>
                            <?= e($item['label']) ?>
                        </a>
                    <?php endforeach; ?>
                    <a href="contact.php#enquiry-form" class="rv-btn rv-btn-primary rv-btn-header">BOOK YOUR STAY</a>
                </nav>
            </div>
        </div>

        <!-- Mobile Header (V2.6 72px) -->
        <div class="rv-header-mobile d-flex d-lg-none">
            <button type="button"
                    class="rv-menu-btn"
                    aria-label="Open menu"
                    aria-expanded="false"
                    aria-controls="rvMobileMenu"
                    data-bs-toggle="offcanvas"
                    data-bs-target="#rvMobileMenu">
                <span class="rv-menu-line rv-menu-line-top"></span>
                <span class="rv-menu-line rv-menu-line-bottom"></span>
            </button>

            <a href="index.php" class="rv-mobile-brand" aria-label="Rang Vilas Homepage">
                <img src="<?= e($siteMeta['wordmark']) ?>" alt="Rang Vilas" class="rv-mobile-wordmark" width="138" height="46">
                <span class="rv-mobile-brand-sub"><?= e($siteMeta['tagline']) ?></span>
            </a>

            <a href="contact.php#enquiry-form" class="rv-btn rv-btn-primary rv-btn-mobile-book">BOOK STAY</a>
        </div>
    </header>

    <!-- Mobile Navigation Offcanvas Drawer -->
    <div class="offcanvas offcanvas-start rv-offcanvas" tabindex="-1" id="rvMobileMenu" aria-labelledby="rvMobileMenuLabel">
        <div class="offcanvas-header rv-offcanvas-header">
            <a href="index.php" class="rv-mobile-brand" id="rvMobileMenuLabel">
                <img src="<?= e($siteMeta['wordmark']) ?>" alt="Rang Vilas" width="138" height="46">
                <span class="rv-mobile-brand-sub"><?= e($siteMeta['tagline']) ?></span>
            </a>
            <button type="button" class="btn-close rv-offcanvas-close" data-bs-dismiss="offcanvas" aria-label="Close navigation menu"></button>
        </div>
        <div class="offcanvas-body rv-offcanvas-body">
            <nav class="rv-drawer-nav" aria-label="Mobile Navigation">
                <a href="index.php" class="rv-drawer-link<?= $currentPage === 'home' ? ' is-active' : '' ?>">Home</a>
                <?php foreach ($navAll as $item): ?>
                    <a href="<?= e($item['href']) ?>" class="rv-drawer-link<?= $currentPage === $item['slug'] ? ' is-active' : '' ?>">
                        <?= e($item['label']) ?>
                    </a>
                <?php endforeach; ?>
            </nav>

            <div class="rv-drawer-actions">
                <a href="contact.php#enquiry-form" class="rv-btn rv-btn-primary w-100">BOOK YOUR STAY</a>
                <a href="<?= e(rv_whatsapp_url()) ?>" target="_blank" rel="noopener noreferrer" class="rv-btn rv-btn-whatsapp w-100">
                    ENQUIRE ON WHATSAPP
                </a>
                <div class="rv-drawer-contact">
                    <span class="rv-eyebrow">PERSONAL RESERVATIONS</span>
                    <a href="tel:<?= e($contacts['primaryPhoneTel']) ?>" class="rv-drawer-meta"><?= e($contacts['primaryPhone']) ?></a>
                    <a href="mailto:<?= e($contacts['email']) ?>" class="rv-drawer-meta"><?= e($contacts['email']) ?></a>
                </div>
            </div>
        </div>
    </div>

    <main id="mainContent">
