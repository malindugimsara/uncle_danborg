<?php
/**
 * Shared Document Head & Navigation Bar
 * Expects $pageMeta = ['title', 'description', 'keywords', 'active']
 */
require_once __DIR__ . '/config.php';

$pageTitle       = $pageMeta['title']       ?? 'Uncle Danborg Tailoring | Expert Tailoring, Clothes Rental & Accessories';
$pageDescription = $pageMeta['description'] ?? 'Discover custom tailoring, clothes rental services, and a range of stylish clothes and accessories at Uncle Danborg Tailoring (Pvt) Ltd.';
$pageKeywords    = $pageMeta['keywords']    ?? 'tailoring services, clothes rental, custom tailoring, Uncle Danborg';
$activePage      = $pageMeta['active']      ?? 'home';

$navLinks = [
    'home'     => ['label' => 'Home',        'href' => 'index.php'],
    'services' => ['label' => 'Services',    'href' => 'services.php'],
    'studio'   => ['label' => 'Suit Studio', 'href' => 'suit-studio.php'],
    'about'    => ['label' => 'About Us',    'href' => 'about.php'],
    'gallery'  => ['label' => 'Gallery',     'href' => 'gallery.php'],
    'blog'     => ['label' => 'Blog',        'href' => 'blog.php'],
    'contact'  => ['label' => 'Contact Us',  'href' => 'contact.php'],
];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= e($pageTitle) ?></title>
    <meta name="description" content="<?= e($pageDescription) ?>">
    <meta name="keywords" content="<?= e($pageKeywords) ?>">
    <meta property="og:title" content="<?= e($pageTitle) ?>">
    <meta property="og:description" content="<?= e($pageDescription) ?>">
    <meta property="og:type" content="website">
    <meta name="theme-color" content="#09090b">
    <link rel="icon" href="favicon.ico" sizes="any">
    <link rel="icon" type="image/png" sizes="180x180" href="assets/images/logos/favicon.png">
    <link rel="apple-touch-icon" href="assets/images/logos/favicon.png">

    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cormorant+Garamond:ital,wght@0,600;0,700;1,600&family=Great+Vibes&family=Plus+Jakarta+Sans:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="assets/css/style.css?v=<?= filemtime(__DIR__ . '/../assets/css/style.css') ?>">
</head>
<body>
    <header class="site-header" id="siteHeader">
        <div class="container nav-inner">
            <a href="index.php" class="brand-link" aria-label="Uncle Danborg 1st Selection Home">
                <span class="brand-badge">
                    <img src="assets/images/logos/logo-nav.png" alt="Uncle Danborg 1st Selection" class="brand-logo">
                </span>
            </a>

            <nav class="main-nav" aria-label="Primary Navigation">
                <ul class="nav-list">
                    <?php foreach ($navLinks as $key => $item): ?>
                        <li>
                            <a href="<?= e($item['href']) ?>"
                               class="nav-link <?= $activePage === $key ? 'is-active' : '' ?>">
                                <?= e($item['label']) ?>
                            </a>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </nav>

            <div class="nav-actions">
                <div class="nav-socials" aria-label="Social Media">
                    <?php foreach (get_social_links() as $soc): ?>
                        <a href="<?= e($soc['url']) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="nav-social-btn"
                           aria-label="Uncle Danborg on <?= e($soc['label']) ?>">
                            <?= svg_icon($soc['icon'], 'nav-social-icon') ?>
                        </a>
                    <?php endforeach; ?>
                </div>
                <a href="contact.php" class="btn btn-primary btn-sm">
                    <?= svg_icon('calendar', 'btn-icon') ?>
                    <span>Book Fitting</span>
                </a>
                <button type="button" class="nav-toggle" id="navToggle" aria-label="Toggle Menu" aria-expanded="false" aria-controls="mobileDrawer">
                    <span></span>
                    <span></span>
                    <span></span>
                </button>
            </div>
        </div>

        <div class="mobile-drawer" id="mobileDrawer" aria-hidden="true">
            <ul class="mobile-nav-list">
                <?php foreach ($navLinks as $key => $item): ?>
                    <li>
                        <a href="<?= e($item['href']) ?>"
                           class="mobile-nav-link <?= $activePage === $key ? 'is-active' : '' ?>">
                            <?= e($item['label']) ?>
                        </a>
                    </li>
                <?php endforeach; ?>
            </ul>
            <div class="mobile-drawer-meta">
                <a href="tel:<?= e(preg_replace('/\s+/', '', PHONE_PRIMARY)) ?>" class="btn btn-outline btn-block">
                    <?= svg_icon('phone', 'btn-icon') ?>
                    <span><?= e(PHONE_PRIMARY) ?></span>
                </a>
                <a href="contact.php" class="btn btn-primary btn-block">
                    <?= svg_icon('calendar', 'btn-icon') ?>
                    <span>Book Your Appointment</span>
                </a>
                <div class="mobile-socials" aria-label="Social Media">
                    <?php foreach (get_social_links() as $soc): ?>
                        <a href="<?= e($soc['url']) ?>"
                           target="_blank"
                           rel="noopener noreferrer"
                           class="nav-social-btn"
                           aria-label="Uncle Danborg on <?= e($soc['label']) ?>">
                            <?= svg_icon($soc['icon'], 'nav-social-icon') ?>
                        </a>
                    <?php endforeach; ?>
                </div>
            </div>
        </div>
    </header>
    <main>
