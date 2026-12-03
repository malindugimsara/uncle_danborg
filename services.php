<?php
$pageMeta = [
    'title'       => 'Tailoring, Clothes Rental & Accessories for Sale | Uncle Danborg Services',
    'description' => 'Explore Uncle Danborg Tailoring’s services: custom tailoring, clothes rental, and an exclusive collection of clothes and accessories for sale. Book your service today!',
    'keywords'    => 'tailoring services, rent clothes, buy clothes, accessories for sale, wedding suits, formal wear rental, custom design outfits, professional tailoring',
    'active'      => 'services',
];
require_once __DIR__ . '/includes/header.php';

$services = get_main_services();

$guarantees = [
    [
        'icon'  => 'shield',
        'title' => 'Rental Fit Adjustments',
        'desc'  => 'Minor sleeve & trouser adjustments included with every rental.',
    ],
    [
        'icon'  => 'sparkle',
        'title' => 'Premium Suiting Cloth',
        'desc'  => 'Breathable tropical wools, linens & structured event fabrics.',
    ],
    [
        'icon'  => 'hanger',
        'title' => 'Steam-Pressed Ready',
        'desc'  => 'Sanitized, lint-checked & garment-bagged before pickup.',
    ],
    [
        'icon'  => 'clock',
        'title' => 'Open 7 Days Weekly',
        'desc'  => 'Convenient Piliyandala showroom hours from 8:30 AM – 8:30 PM.',
    ],
];

$processSteps = [
    [
        'step'  => '01',
        'icon'  => 'sparkle',
        'title' => 'Consultation & Fabric',
        'desc'  => 'Choose suiting cloth, lapel cut, lining, and styling with our advisors.',
    ],
    [
        'step'  => '02',
        'icon'  => 'ruler',
        'title' => 'Precision Measuring',
        'desc'  => 'Over 15 individual posture and silhouette measurements captured.',
    ],
    [
        'step'  => '03',
        'icon'  => 'scissors',
        'title' => 'Bespoke Trial Fitting',
        'desc'  => 'In-studio fitting check to refine shoulder drape and trouser break.',
    ],
    [
        'step'  => '04',
        'icon'  => 'check',
        'title' => 'Final Press & Pickup',
        'desc'  => 'Hand-finished detailing, steam press, and protective garment cover.',
    ],
];

$occasionPackages = [
    [
        'icon'  => 'users',
        'badge' => 'Weddings',
        'title' => 'Groom & Best Men',
        'desc'  => 'Coordinated tuxedos, three-piece suits, and matching ties for your wedding party—tailored or rented.',
        'items' => ['Custom Groom Suit or Tuxedo', 'Best Men Coordinated Rentals', 'Matching Bow Ties & Pocket Squares'],
    ],
    [
        'icon'  => 'briefcase',
        'badge' => 'Business',
        'title' => 'Corporate & Executive',
        'desc'  => 'Sharp office blazers, breathable formal trousers, and crisp shirts built for Sri Lankan climate comfort.',
        'items' => ['Structured Office Blazers', 'Tailored Formal Shirts & Trousers', 'Team & Corporate Uniforms'],
    ],
    [
        'icon'  => 'sparkle',
        'badge' => 'Celebrations',
        'title' => 'Homecoming & Party Wear',
        'desc'  => 'Standout dinner jackets, evening gowns, and express garment alterations for special celebrations.',
        'items' => ['Evening Gowns & Dinner Jackets', 'Ready-to-Wear Suits & Belts', 'Express Garment Alterations'],
    ],
];

$faqs = [
    [
        'q' => 'How early should I order a custom wedding suit?',
        'a' => 'We recommend booking your first measurement session 3 to 4 weeks before your wedding date so there is plenty of time for fabric selection, trial fitting, and final finishing.',
    ],
    [
        'q' => 'Are minor size adjustments included with clothes rentals?',
        'a' => 'Yes. Every suit, tuxedo, or formal rental includes complimentary minor sleeve and trouser length adjustments before pickup.',
    ],
    [
        'q' => 'Can I bring my own suiting fabric for custom tailoring?',
        'a' => 'Certainly. You can choose from our curated in-store fabrics or bring your own material—our master tailors will measure and craft it to your preferred cut.',
    ],
    [
        'q' => 'Do you offer coordinated packages for groomsmen and groups?',
        'a' => 'Yes. Whether you prefer matching rentals or custom-tailored suits for your best men and family, visit our Piliyandala showroom or message us for a group package.',
    ],
];

$bannerConfig = [
    'breadcrumb'  => 'Services',
    'eyebrow'     => 'Our Expertise',
    'title'       => 'Services Tailored to Every Occasion',
    'description' => 'From one-of-a-kind custom garments to ready-to-rent formalwear and sharp accessories, every service is delivered with precision and care.',
    'bgImage'     => 'assets/images/hero/hero-2.jpg',
];
require __DIR__ . '/includes/page-banner.php';
?>

<!-- Services Overview Section -->
<section class="section-pad">
    <div class="container split-grid reveal">
        <div>
            <span class="eyebrow">Services Overview</span>
            <h2 class="section-title">Three Complete Wardrobe Solutions Under One Roof</h2>
            <p class="section-subtitle">
                Whether preparing for a wedding, stepping into an executive boardroom, or refreshing your formal essentials, Uncle Danborg Tailoring provides dedicated consultation, crisp silhouettes, and reliable turnaround.
            </p>
            <ul class="icon-list">
                <li>
                    <?= svg_icon('scissors', 'icon') ?>
                    <span>Custom-measured outfits &amp; meticulous alterations</span>
                </li>
                <li>
                    <?= svg_icon('hanger', 'icon') ?>
                    <span>Hygienically pressed formal &amp; wedding rentals</span>
                </li>
                <li>
                    <?= svg_icon('tie', 'icon') ?>
                    <span>Curated suits, dresses, leather belts &amp; silk ties for sale</span>
                </li>
            </ul>
        </div>
        <div class="split-media">
            <img src="assets/images/services/service_overview.webp" alt="Master tailor marking suiting fabric at Uncle Danborg workshop">
            <div class="split-media-badge">Tailoring &bull; Rental &bull; Retail</div>
        </div>
    </div>
</section>

<!-- Craftsmanship & Rental Guarantees Strip -->
<section class="guarantees-band" aria-label="Service Guarantees">
    <div class="container">
        <div class="guarantees-grid">
            <?php foreach ($guarantees as $item): ?>
                <div class="guarantee-item reveal">
                    <div class="guarantee-icon">
                        <?= svg_icon($item['icon'], 'icon') ?>
                    </div>
                    <div>
                        <h3><?= e($item['title']) ?></h3>
                        <p><?= e($item['desc']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Service Details Section -->
<section class="section-pad section-alt">
    <div class="container">
        <?php foreach ($services as $index => $svc): ?>
            <div id="<?= e($svc['id']) ?>" class="split-grid service-detail-row <?= $index % 2 === 1 ? 'reverse' : '' ?> reveal">
                <div>
                    <div class="icon-badge">
                        <?= svg_icon($svc['icon'], 'icon') ?>
                    </div>
                    <span class="eyebrow"><?= e($svc['subtitle']) ?></span>
                    <h2 class="section-title"><?= e($svc['title']) ?></h2>
                    <p class="section-subtitle"><?= e($svc['summary']) ?></p>

                    <ul class="icon-list">
                        <?php foreach ($svc['items'] as $bullet): ?>
                            <li>
                                <?= svg_icon('check', 'icon') ?>
                                <span><?= e($bullet) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>

                    <a href="contact.php" class="btn btn-primary">
                        <?= svg_icon('calendar', 'btn-icon') ?>
                        <span>Inquire About <?= e($svc['title']) ?></span>
                    </a>
                </div>

                <div class="split-media">
                    <img src="<?= e($svc['image']) ?>" alt="<?= e($svc['title']) ?> at Uncle Danborg">
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<!-- 4-Step Tailoring Process Section -->
<section class="section-pad">
    <div class="container">
        <div class="section-header center reveal">
            <span class="eyebrow">How It Works</span>
            <h2 class="section-title">From Fabric Selection to Final Fit</h2>
            <p class="section-subtitle">
                A simple, guided 4-step studio process designed for effortless comfort and unmistakable poise.
            </p>
        </div>

        <div class="process-timeline" id="processTimeline">
            <div class="process-rail" aria-hidden="true">
                <span class="process-rail-fill"></span>
            </div>

            <div class="process-grid">
                <?php foreach ($processSteps as $idx => $step): ?>
                    <div class="process-step" style="--step-idx: <?= $idx ?>;">
                        <div class="process-pill">Step <?= e($step['step']) ?></div>
                        <span class="process-stem" aria-hidden="true"></span>
                        <article class="process-card">
                            <div class="process-top">
                                <span class="process-step-num"><?= e($step['step']) ?></span>
                                <span class="process-icon"><?= svg_icon($step['icon'], 'icon') ?></span>
                            </div>
                            <h3><?= e($step['title']) ?></h3>
                            <p><?= e($step['desc']) ?></p>
                        </article>
                    </div>
                <?php endforeach; ?>
            </div>
        </div>
    </div>
</section>

<!-- Occasions & Group Packages Section -->
<section class="section-pad section-alt">
    <div class="container">
        <div class="section-header center reveal">
            <span class="eyebrow">Tailored For Every Milestone</span>
            <h2 class="section-title">Occasions &amp; Group Packages</h2>
            <p class="section-subtitle">
                Whether dressing a full wedding party or upgrading your executive wardrobe, we prepare cohesive ensembles on schedule.
            </p>
        </div>

        <div class="cards-grid-3">
            <?php foreach ($occasionPackages as $pkg): ?>
                <article class="occasion-card reveal">
                    <div class="occasion-head">
                        <div class="icon-badge">
                            <?= svg_icon($pkg['icon'], 'icon') ?>
                        </div>
                        <span class="occasion-badge"><?= e($pkg['badge']) ?></span>
                    </div>
                    <h3><?= e($pkg['title']) ?></h3>
                    <p><?= e($pkg['desc']) ?></p>
                    <ul class="icon-list occasion-list">
                        <?php foreach ($pkg['items'] as $item): ?>
                            <li>
                                <?= svg_icon('check', 'icon') ?>
                                <span><?= e($item) ?></span>
                            </li>
                        <?php endforeach; ?>
                    </ul>
                    <div class="service-card-foot">
                        <a href="contact.php" class="card-link">
                            <span>Request Package</span>
                            <?= svg_icon('arrow-right', 'icon') ?>
                        </a>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Quick Services FAQ Section -->
<?php
$faqConfig = [
    'id'       => 'faq',
    'eyebrow'  => 'Common Questions',
    'title'    => 'Tailoring & Rental FAQs',
    'subtitle' => 'Quick answers about lead times, fitting adjustments, and group bookings at our Piliyandala studio.',
    'items'    => $faqs,
    'altBg'    => false,
];
require __DIR__ . '/includes/faq.php';
?>

<!-- CTA Section -->
<?php
$ctaConfig = [
    'eyebrow'      => 'Need Guidance?',
    'title'        => 'Let Us Help You Choose the Right Fit',
    'description'  => 'Speak with our tailoring specialists about fabrics, rental availability, or custom event packages.',
    'primaryLabel' => 'Contact Us for More Info.',
    'primaryHref'  => 'contact.php',
    'primaryIcon'  => 'mail',
    'showPhone'    => true,
];
require __DIR__ . '/includes/cta.php';
?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
