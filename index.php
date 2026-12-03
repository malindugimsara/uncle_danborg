<?php
$pageMeta = [
    'title'       => 'Uncle Danborg Tailoring | Expert Tailoring, Clothes Rental & Accessories',
    'description' => 'Discover custom tailoring, clothes rental services, and a range of stylish clothes and accessories at Uncle Danborg Tailoring (Pvt) Ltd. Tailored perfection for every occasion.',
    'keywords'    => 'tailoring services, clothes rental, custom tailoring, rent wedding outfits, sell accessories, Uncle Danborg, bespoke tailoring, buy suits, tailoring shop',
    'active'      => 'home',
];
require_once __DIR__ . '/includes/header.php';

$services = get_main_services();
$galleryPreview = array_slice(get_gallery_items(), 0, 6);
$reviews = get_customer_reviews();
$reviewCount = count($reviews);
$avgReviewScore = $reviewCount > 0
    ? array_sum(array_map(static fn(array $r): int => (int) ($r['rating'] ?? 5), $reviews)) / $reviewCount
    : 5.0;
?>

<!-- Hero 3-Slide Banner -->
<section class="hero-slider" id="heroSlider" aria-label="Featured Tailoring Showcase">
    <div class="hero-slides">
        <div class="hero-slide is-active">
            <img src="assets/images/hero/hero-1.jpg" alt="Master tailor fitting a custom black wedding suit in Sri Lanka">
        </div>
        <div class="hero-slide">
            <img src="assets/images/hero/hero-2.jpg" alt="Uncle Danborg dark boutique showroom with tailored suits and tuxedos">
        </div>
        <div class="hero-slide">
            <img src="assets/images/hero/hero-3.jpg" alt="Artisan chalking dark wool suiting fabric with shears and measuring tape">
        </div>
    </div>
    <div class="hero-overlay"></div>

    <div class="container hero-content">
        <div class="hero-inner">
            <span class="hero-badge">Uncle Danborg &bull; 1st Selection</span>
            <h1 class="hero-title"><?= e(BRAND_TAGLINE) ?></h1>
            <p class="hero-lead">
                Custom bespoke tailoring, curated formal &amp; wedding rentals, and refined menswear &amp; accessories in Piliyandala.
            </p>
            <div class="hero-cta-group">
                <a href="contact.php" class="btn btn-primary btn-lg">
                    <?= svg_icon('phone', 'btn-icon') ?>
                    <span>Contact Us</span>
                </a>
                <a href="services.php" class="btn btn-outline btn-lg">
                    <span>Explore Services</span>
                    <?= svg_icon('arrow-right', 'btn-icon') ?>
                </a>
            </div>

            <div class="hero-highlights">
                <div class="hero-stat-item">
                    <?= svg_icon('scissors', 'icon') ?>
                    <span>Custom Bespoke Fit</span>
                </div>
                <div class="hero-stat-item">
                    <?= svg_icon('hanger', 'icon') ?>
                    <span>Wedding &amp; Gala Rentals</span>
                </div>
                <div class="hero-stat-item">
                    <?= svg_icon('clock', 'icon') ?>
                    <span>Open 7 Days a Week</span>
                </div>
            </div>
        </div>
    </div>

    <div class="hero-controls">
        <div class="container hero-controls-inner">
            <div class="hero-dots" role="tablist" aria-label="Slide navigation">
                <button type="button" class="hero-dot is-active" aria-label="Slide 1"></button>
                <button type="button" class="hero-dot" aria-label="Slide 2"></button>
                <button type="button" class="hero-dot" aria-label="Slide 3"></button>
            </div>
            <div class="hero-arrows">
                <button type="button" class="hero-arrow" data-hero-prev aria-label="Previous slide">&lsaquo;</button>
                <button type="button" class="hero-arrow" data-hero-next aria-label="Next slide">&rsaquo;</button>
            </div>
        </div>
    </div>
</section>

<!-- Intro Section -->
<section class="section-pad">
    <div class="container split-grid reveal">
        <div>
            <span class="eyebrow">Welcome to <span class="eyebrow-brand"><span class="eyebrow-uncle">Uncle</span> <span class="eyebrow-danborg">Danborg</span></span></span>
            <h2 class="section-title">Craftsmanship Built Around Your Presence</h2>
            <p class="section-subtitle">
                At Uncle Danborg Tailoring (Pvt) Ltd, every stitch reflects precision, comfort, and timeless Sri Lankan elegance. Whether commissioning a custom wedding suit, renting formal attire, or choosing finishing accessories, we dress you with confidence.
            </p>
            <ul class="icon-list">
                <li>
                    <?= svg_icon('ruler', 'icon') ?>
                    <span>Individual measurements &amp; multi-stage fitting checks</span>
                </li>
                <li>
                    <?= svg_icon('sparkle', 'icon') ?>
                    <span>Curated suiting fabrics, tuxedos, and formal accessories</span>
                </li>
                <li>
                    <?= svg_icon('map-pin', 'icon') ?>
                    <span>Conveniently located on Moratuwa – Piliyandala Road</span>
                </li>
            </ul>
            <a href="about.php" class="btn btn-outline">
                <span>Discover Our Story</span>
                <?= svg_icon('arrow-right', 'btn-icon') ?>
            </a>
        </div>

        <div class="split-media">
            <img src="assets/images/about-story.webp" alt="Senior tailor inspecting a bespoke black jacket at Uncle Danborg workshop">
            <div class="split-media-badge">1st Selection Tailoring Studio &bull; Piliyandala</div>
        </div>
    </div>
</section>

<!-- Count-Up Stats Strip -->
<section class="stats-band" aria-label="Uncle Danborg Key Figures">
    <div class="stats-bg" aria-hidden="true"></div>
    <div class="container stats-container">
        <div class="stats-grid">
            <div class="stat-item reveal">
                <div class="stat-value">
                    <span class="stat-number" data-count="15">0</span><span class="stat-suffix">+</span>
                </div>
                <div class="stat-label">Years of Craftsmanship</div>
            </div>

            <span class="stat-divider" aria-hidden="true"></span>

            <div class="stat-item reveal">
                <div class="stat-value">
                    <span class="stat-number" data-count="2500">0</span><span class="stat-suffix">+</span>
                </div>
                <div class="stat-label">Bespoke Outfits Tailored</div>
            </div>

            <span class="stat-divider" aria-hidden="true"></span>

            <div class="stat-item reveal">
                <div class="stat-value">
                    <span class="stat-number" data-count="850">0</span><span class="stat-suffix">+</span>
                </div>
                <div class="stat-label">Weddings &amp; Events Styled</div>
            </div>

            <span class="stat-divider" aria-hidden="true"></span>

            <div class="stat-item reveal">
                <div class="stat-value">
                    <span class="stat-number" data-count="7">0</span><span class="stat-suffix"> Days</span>
                </div>
                <div class="stat-label">Open Every Week</div>
            </div>
        </div>
    </div>
</section>

<!-- Main Services Section -->
<section class="section-pad section-alt">
    <div class="container">
        <div class="section-header center reveal">
            <span class="eyebrow">What We Offer</span>
            <h2 class="section-title">Our Core Services</h2>
            <p class="section-subtitle">
                Three dedicated pillars designed to cover every formal milestone—from custom-cut garments to ready-to-wear styling.
            </p>
        </div>

        <div class="cards-grid-3">
            <?php foreach ($services as $index => $svc): ?>
                <article class="service-card reveal">
                    <div class="service-card-media">
                        <img src="<?= e($svc['image']) ?>" alt="<?= e($svc['title']) ?>" class="service-card-img">
                        <span class="service-card-num"><?= sprintf('%02d', $index + 1) ?></span>
                    </div>
                    <div class="service-card-body">
                        <div class="icon-badge service-float-icon">
                            <?= svg_icon($svc['icon'], 'icon') ?>
                        </div>
                        <h3><?= e($svc['title']) ?></h3>
                        <div class="service-sub"><?= e($svc['subtitle']) ?></div>
                        <p><?= e($svc['summary']) ?></p>
                        <?php if (!empty($svc['tags'])): ?>
                            <ul class="service-tags" aria-label="Service highlights">
                                <?php foreach ($svc['tags'] as $tag): ?>
                                    <li><?= e($tag) ?></li>
                                <?php endforeach; ?>
                            </ul>
                        <?php endif; ?>
                        <div class="service-card-foot">
                            <a href="services.php#<?= e($svc['id']) ?>" class="card-link">
                                <span>View Details</span>
                                <?= svg_icon('arrow-right', 'icon') ?>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Customer Reviews Section -->
<section class="section-pad reviews-section">
    <div class="container">
        <div class="reviews-header reveal">
            <div>
                <span class="eyebrow">Client Stories</span>
                <h2 class="section-title">Trusted by Sri Lankan Grooms &amp; Professionals</h2>
                <p class="section-subtitle">
                    Real words from clients who chose Uncle Danborg for weddings, corporate events, and everyday tailoring.
                </p>
            </div>

            <div class="reviews-rating-box">
                <div class="reviews-rating-score"><?= number_format($avgReviewScore, 1) ?><span>/5</span></div>
                <div>
                    <div class="stars" aria-label="<?= number_format($avgReviewScore, 1) ?> out of 5 stars">
                        <?php for ($i = 0; $i < 5; $i++): ?>
                            <?= svg_icon('star', 'icon') ?>
                        <?php endfor; ?>
                    </div>
                    <span class="reviews-rating-meta">Client Satisfaction &bull; <?= $reviewCount ?> Featured Review<?= $reviewCount === 1 ? '' : 's' ?></span>
                </div>
            </div>
        </div>

        <div class="reviews-carousel reveal" id="reviewsCarousel">
            <div class="reviews-viewport">
                <div class="reviews-track">
                    <?php foreach ($reviews as $index => $review): ?>
                        <?php $ratingStars = max(1, min(5, (int) ($review['rating'] ?? 5))); ?>
                        <div class="review-slide">
                            <article class="review-card">
                                <span class="review-quote-mark" aria-hidden="true">&ldquo;</span>
                                <div class="review-ticket-head">
                                    <span class="review-fitting-no">
                                        <?= svg_icon('scissors', 'icon') ?>
                                        <span>Fitting No. <?= sprintf('%02d', $index + 1) ?></span>
                                    </span>
                                    <span class="review-tag"><?= e($review['service']) ?></span>
                                </div>
                                <div class="stars" aria-label="<?= $ratingStars ?> out of 5 stars">
                                    <?php for ($i = 0; $i < $ratingStars; $i++): ?>
                                        <?= svg_icon('star', 'icon') ?>
                                    <?php endfor; ?>
                                </div>
                                <p class="review-quote">&ldquo;<?= e($review['quote']) ?>&rdquo;</p>
                                <div class="review-author">
                                    <span class="review-avatar review-avatar-initial" aria-hidden="true">
                                        <?= e(strtoupper(substr(trim($review['name']), 0, 1))) ?>
                                    </span>
                                    <div>
                                        <strong><?= e($review['name']) ?></strong>
                                        <span><?= e($review['occasion']) ?></span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="reviews-controls">
                <div class="reviews-dots" role="tablist" aria-label="Review pages"></div>
                <div class="reviews-arrows">
                    <button type="button" class="reviews-arrow" data-reviews-prev aria-label="Previous reviews">&lsaquo;</button>
                    <button type="button" class="reviews-arrow" data-reviews-next aria-label="Next reviews">&rsaquo;</button>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Fabrics & Craftsmanship Strip -->
<?php
$craftHighlights = [
    ['icon' => 'sparkle',  'label' => 'Tropical & Super 120s Wool'],
    ['icon' => 'scissors', 'label' => 'Half-Canvas Jacket Structure'],
    ['icon' => 'tie',      'label' => 'Bespoke Wedding Tuxedos'],
    ['icon' => 'check',    'label' => 'Breathable Bemberg Linings'],
    ['icon' => 'hanger',   'label' => 'Curated Black-Tie Rentals'],
    ['icon' => 'ruler',    'label' => 'Express Fitting Adjustments'],
    ['icon' => 'tie',      'label' => 'Silk Ties & Pocket Squares'],
    ['icon' => 'sparkle',  'label' => '1st Selection Piliyandala Atelier'],
];
?>
<section class="craft-strip-band" aria-label="Fabrics and Craftsmanship Highlights">
    <div class="craft-marquee-viewport">
        <div class="craft-marquee-track">
            <?php for ($loop = 0; $loop < 2; $loop++): ?>
                <div class="craft-marquee-group"<?= $loop === 1 ? ' aria-hidden="true"' : '' ?>>
                    <?php foreach ($craftHighlights as $item): ?>
                        <span class="craft-strip-item">
                            <?= svg_icon($item['icon'], 'craft-strip-icon') ?>
                            <span><?= e($item['label']) ?></span>
                        </span>
                        <span class="craft-strip-sep" aria-hidden="true">&diams;</span>
                    <?php endforeach; ?>
                </div>
            <?php endfor; ?>
        </div>
    </div>
</section>

<!-- Photo Gallery Preview Section -->
<section class="section-pad section-alt">
    <div class="container">
        <div class="gp-header reveal">
            <div class="gp-header-title">
                <span class="eyebrow">Lookbook</span>
                <h2 class="section-title gp-title">Recent Creations <span>&amp; Collections.</span></h2>
            </div>

            <p class="gp-header-desc">
                A glimpse into our bespoke suits, formal rental attire, and signature red-and-black accessories.
            </p>

            <div class="gp-arrows">
                <button type="button" class="gp-arrow" data-gp-prev aria-label="Previous lookbook creations">&lsaquo;</button>
                <button type="button" class="gp-arrow" data-gp-next aria-label="Next lookbook creations">&rsaquo;</button>
            </div>
        </div>

        <div class="gp-carousel reveal" id="galleryCarousel">
            <div class="gp-viewport">
                <div class="gp-track">
                    <?php foreach ($galleryPreview as $index => $item): ?>
                        <?php $previewImages = $item['images'] ?? [$item['image']]; ?>
                        <div class="gp-slide">
                            <article class="gp-card"
                                     data-lightbox
                                     data-src="<?= e($item['image']) ?>"
                                     data-images="<?= e(json_encode($previewImages, JSON_UNESCAPED_SLASHES)) ?>"
                                     data-label="<?= e($item['label']) ?>"
                                     data-title="<?= e($item['title']) ?>"
                                     data-caption="<?= e($item['caption']) ?>">
                                <div class="gp-card-media">
                                    <img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>" class="gp-thumb">
                                    <?php if (count($previewImages) > 1): ?>
                                        <span class="gallery-multi-badge"><?= count($previewImages) ?> Photos</span>
                                    <?php endif; ?>
                                    <div class="gp-date-badge">
                                        <strong><?= sprintf('%02d', $index + 1) ?></strong>
                                        <span>LOOK</span>
                                    </div>
                                </div>

                                <div class="gp-card-body">
                                    <div class="gp-meta">
                                        <span class="gp-cat-pill"><?= e($item['label']) ?></span>
                                        <span class="gp-by">By Uncle Danborg</span>
                                    </div>

                                    <h3><?= e($item['title']) ?></h3>
                                    <p><?= e($item['caption']) ?></p>

                                    <div class="gp-card-action">
                                        <span><?= count($previewImages) > 1 ? 'View ' . count($previewImages) . ' Photos' : 'View Photo' ?></span>
                                        <span class="gp-circle-arrow" aria-hidden="true">
                                            <?= svg_icon('arrow-up-right', 'icon') ?>
                                        </span>
                                    </div>
                                </div>
                            </article>
                        </div>
                    <?php endforeach; ?>
                </div>
            </div>

            <div class="gp-controls">
                <div class="gp-dots" role="tablist" aria-label="Gallery preview pages"></div>
                <a href="gallery.php" class="btn btn-outline">
                    <span>Explore Full Gallery</span>
                    <?= svg_icon('arrow-right', 'btn-icon') ?>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<?php
$ctaConfig = [
    'eyebrow'      => 'Ready When You Are',
    'title'        => 'Experience Tailored Perfection',
    'description'  => 'Visit our Piliyandala showroom or reserve a personal measurement and styling consultation with our team.',
    'primaryLabel' => 'Book Your Appointment Today!',
    'primaryHref'  => 'contact.php',
    'primaryIcon'  => 'calendar',
    'showPhone'    => true,
];
require __DIR__ . '/includes/cta.php';
?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
