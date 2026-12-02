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

$reviews = [
    [
        'name'     => 'Kasun & Dilani Perera',
        'occasion' => 'Colombo',
        'service'  => 'Wedding Tuxedo',
        'photo'    => 'assets/images/customers/customer-1.jpg',
        'quote'    => 'The fit on my wedding tuxedo was sharp from the first trial. Attention to shoulder drape and timely delivery made our big day effortless.',
    ],
    [
        'name'     => 'Roshan Jayawardena',
        'occasion' => 'Piliyandala',
        'service'  => 'Custom 3-Piece Suit',
        'photo'    => 'assets/images/gallery/tailored-suit.jpg',
        'quote'    => 'Clean stitching, quality suiting fabric, and honest advice on styling. Truly the 1st Selection for bespoke menswear.',
    ],
    [
        'name'     => 'Nadeesha Fernando',
        'occasion' => 'Maharagama',
        'service'  => 'Evening Wear Rental',
        'photo'    => 'assets/images/gallery/formal-dress.jpg',
        'quote'    => 'Rented an evening outfit at short notice—immaculate condition, tailored adjustments included, and warm, professional service.',
    ],
    [
        'name'     => 'Shehan Wickramasinghe',
        'occasion' => 'Moratuwa',
        'service'  => 'Groom & Best Men',
        'photo'    => 'assets/images/gallery/rental-suit.jpg',
        'quote'    => 'Outfitted myself and four groomsmen in matching dinner jackets. Every suit was pressed, sized accurately, and looked crisp in photos.',
    ],
    [
        'name'     => 'Dinesh Karunaratne',
        'occasion' => 'Mount Lavinia',
        'service'  => 'Corporate Blazers',
        'photo'    => 'assets/images/services/tailoring.jpg',
        'quote'    => 'Had two office blazers and trousers tailored—breathable fabric, neat lining, and a structured cut that stays comfortable all day.',
    ],
];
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
            <img src="assets/images/about-story.jpg" alt="Senior tailor inspecting a bespoke black jacket at Uncle Danborg workshop">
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
                <div class="reviews-rating-score">4.9<span>/5</span></div>
                <div>
                    <div class="stars" aria-label="5 out of 5 stars">
                        <?php for ($i = 0; $i < 5; $i++): ?>
                            <?= svg_icon('star', 'icon') ?>
                        <?php endfor; ?>
                    </div>
                    <span class="reviews-rating-meta">Client Satisfaction &bull; 5 Featured Reviews</span>
                </div>
            </div>
        </div>

        <div class="reviews-carousel reveal" id="reviewsCarousel">
            <div class="reviews-viewport">
                <div class="reviews-track">
                    <?php foreach ($reviews as $index => $review): ?>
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
                                <div class="stars" aria-label="5 out of 5 stars">
                                    <?php for ($i = 0; $i < 5; $i++): ?>
                                        <?= svg_icon('star', 'icon') ?>
                                    <?php endfor; ?>
                                </div>
                                <p class="review-quote">&ldquo;<?= e($review['quote']) ?>&rdquo;</p>
                                <div class="review-author">
                                    <img src="<?= e($review['photo']) ?>" alt="<?= e($review['name']) ?>" class="review-avatar">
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
                        <div class="gp-slide">
                            <article class="gp-card"
                                     data-lightbox
                                     data-src="<?= e($item['image']) ?>"
                                     data-label="<?= e($item['label']) ?>"
                                     data-title="<?= e($item['title']) ?>"
                                     data-caption="<?= e($item['caption']) ?>">
                                <div class="gp-card-media">
                                    <img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>" class="gp-thumb">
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
                                        <span>View Photo</span>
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
