<?php
/**
 * Shared Inner Page Banner (Atmospheric Photo Blend + Breadcrumb)
 * Expects $bannerConfig = [
 *   'breadcrumb'  => 'Services',
 *   'eyebrow'     => 'Our Expertise',
 *   'title'       => '...',
 *   'description' => '...',
 *   'bgImage'     => 'assets/images/hero/hero-2.jpg',
 * ]
 */
$bCrumb = $bannerConfig['breadcrumb']  ?? '';
$bEye   = $bannerConfig['eyebrow']     ?? '';
$bTitle = $bannerConfig['title']       ?? '';
$bDesc  = $bannerConfig['description'] ?? '';
$bImg   = $bannerConfig['bgImage']     ?? 'assets/images/hero/hero-2.jpg';
?>
<section class="page-banner">
    <div class="page-banner-bg" style="background-image: url('<?= e($bImg) ?>');" aria-hidden="true"></div>
    <div class="container page-banner-container">
        <div class="page-banner-copy">
            <nav class="breadcrumb" aria-label="Breadcrumb">
                <a href="index.php">Home</a>
                <span class="breadcrumb-sep" aria-hidden="true">/</span>
                <span class="breadcrumb-current"><?= e($bCrumb) ?></span>
            </nav>

            <span class="eyebrow"><?= e($bEye) ?></span>
            <h1 class="page-banner-title"><?= e($bTitle) ?></h1>
            <p class="page-banner-desc"><?= e($bDesc) ?></p>
        </div>
    </div>
</section>
