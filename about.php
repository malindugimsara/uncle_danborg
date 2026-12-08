<?php
$pageMeta = [
    'title'       => 'About Uncle Danborg Tailoring | Trusted Tailoring Experts',
    'description' => 'Learn about Uncle Danborg Tailoring (Pvt) Ltd, our rich history, dedication to quality craftsmanship, and passion for creating unique, stylish garments.',
    'keywords'    => 'about Uncle Danborg, tailoring company, bespoke tailoring, professional tailors, trusted tailoring services, custom outfit creators, tailoring history',
    'active'      => 'about',
];
require_once __DIR__ . '/includes/header.php';

$coreValues = [
    [
        'icon'  => 'scissors',
        'title' => 'Hand-Drafted Fit',
        'desc'  => 'Every jacket and trouser pattern is cut to your exact posture—never rushed off a generic template.',
    ],
    [
        'icon'  => 'sparkle',
        'title' => 'Honest Fabric Advice',
        'desc'  => 'We help you pick breathable wools, linens, and blends suited to Sri Lankan weddings and climate.',
    ],
    [
        'icon'  => 'clock',
        'title' => 'On-Time Delivery',
        'desc'  => 'Clear trial schedules and dependable finishing so your outfit is ready well before your event.',
    ],
    [
        'icon'  => 'shield',
        'title' => 'Complete Event Care',
        'desc'  => 'From bespoke tailoring to rentals and accessories, we handle adjustments and steam-pressing in-house.',
    ],
];

$craftPillars = [
    [
        'num'   => '01',
        'icon'  => 'hanger',
        'title' => 'Fabric & Textile Curation',
        'desc'  => 'Hand-picked black, charcoal, and crimson suiting cloths alongside curated rental tuxedos and gowns.',
        'image' => 'assets/images/hero/hero-2.jpg',
    ],
    [
        'num'   => '02',
        'icon'  => 'ruler',
        'title' => 'Chalking & Precision Cutting',
        'desc'  => 'Traditional hand-chalking, balanced seam allowances, and clean shoulder structuring on our cutting table.',
        'image' => 'assets/images/hero/hero-3.jpg',
    ],
    [
        'num'   => '03',
        'icon'  => 'tie',
        'title' => 'Finishing & Accessories',
        'desc'  => 'Fine stitching paired with silk neckties, bow ties, pocket squares, and leather belts for a complete look.',
        'image' => 'assets/images/services/accessories.jpg',
    ],
];

$bannerConfig = [
    'breadcrumb'  => 'About Us',
    'eyebrow'     => 'Who We Are',
    'title'       => 'Trusted Craftsmanship, Red & Black Identity',
    'description' => 'Uncle Danborg Tailoring (Pvt) Ltd is built on one promise: making every client feel composed, confident, and impeccably dressed.',
    'bgImage'     => 'assets/images/about-story.webp',
];
require __DIR__ . '/includes/page-banner.php';
?>

<!-- Business Story Section -->
<section class="section-pad" id="story">
    <div class="container split-grid reveal">
        <div>
            <span class="eyebrow">Our Story</span>
            <h2 class="section-title">Precision Tailoring Rooted in Piliyandala</h2>
            <p class="section-subtitle">
                From our showroom along Moratuwa – Piliyandala Road, Uncle Danborg Tailoring (Pvt) Ltd has earned a loyal following across Colombo for sharp formalwear, reliable event rentals, and honest craftsmanship.
            </p>
            <p class="section-subtitle">
                Known as <strong>1st Selection</strong>, our atelier blends time-honored hand-cutting techniques with modern Sri Lankan styling—ensuring every lapel, seam, and trouser break matches your physique.
            </p>
            <ul class="icon-list">
                <li>
                    <?= svg_icon('check', 'icon') ?>
                    <span>Dedicated in-house cutting, stitching, and finishing</span>
                </li>
                <li>
                    <?= svg_icon('check', 'icon') ?>
                    <span>Personal styling for grooms, families, and corporate teams</span>
                </li>
            </ul>
        </div>
        <div class="split-media">
            <img src="assets/images/about/about_story.webp" alt="Master tailor taking measurements at Uncle Danborg Piliyandala studio">
            <div class="split-media-badge">Uncle Danborg Tailoring (Pvt) Ltd</div>
        </div>
    </div>
</section>

<!-- Core Values Section (#1: The 1st Selection Standard) -->
<section class="section-pad section-alt">
    <div class="container">
        <div class="section-header center reveal">
            <span class="eyebrow">Why Clients Trust Us</span>
            <h2 class="section-title">The 1st Selection Standard</h2>
            <p class="section-subtitle">
                Four guiding commitments behind every custom suit, rental ensemble, and finishing detail.
            </p>
        </div>

        <div class="values-grid">
            <?php foreach ($coreValues as $val): ?>
                <article class="value-card reveal">
                    <div class="icon-badge">
                        <?= svg_icon($val['icon'], 'icon') ?>
                    </div>
                    <h3><?= e($val['title']) ?></h3>
                    <p><?= e($val['desc']) ?></p>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Mission & Vision Section (Option 3: Interactive Tab Switcher + Side Photo) -->
<section class="section-pad" id="mission">
    <div class="container">
        <div class="purpose-showcase reveal" id="purposeTabs">
            <div class="purpose-left">
                <span class="eyebrow">Our Purpose</span>
                <h2 class="section-title">Mission &amp; Vision</h2>

                <div class="purpose-tablist" role="tablist" aria-label="Mission and Vision">
                    <button type="button"
                            class="purpose-tab is-active"
                            role="tab"
                            aria-selected="true"
                            aria-controls="panel-mission"
                            data-purpose-tab="mission">
                        <?= svg_icon('target', 'icon') ?>
                        <span>Our Mission</span>
                    </button>
                    <button type="button"
                            class="purpose-tab"
                            role="tab"
                            aria-selected="false"
                            aria-controls="panel-vision"
                            data-purpose-tab="vision">
                        <?= svg_icon('eye', 'icon') ?>
                        <span>Our Vision</span>
                    </button>
                </div>

                <div class="purpose-panels">
                    <div id="panel-mission" class="purpose-panel is-active" role="tabpanel">
                        <span class="purpose-num">01 / MISSION</span>
                        <p class="purpose-lead">
                            To deliver custom tailoring, immaculate outfit rentals, and curated accessories with consistent fit, transparent service, and genuine attention to every customer’s occasion.
                        </p>
                        <ul class="icon-list purpose-points">
                            <li>
                                <?= svg_icon('check', 'icon') ?>
                                <span>Precision-measured garments shaped to your posture</span>
                            </li>
                            <li>
                                <?= svg_icon('check', 'icon') ?>
                                <span>Hygienically maintained formal rentals with minor fit adjustments</span>
                            </li>
                            <li>
                                <?= svg_icon('check', 'icon') ?>
                                <span>Honest, welcoming guidance from fabric choice to final pickup</span>
                            </li>
                        </ul>
                    </div>

                    <div id="panel-vision" class="purpose-panel" role="tabpanel" hidden>
                        <span class="purpose-num">02 / VISION</span>
                        <p class="purpose-lead">
                            To be Sri Lanka’s most trusted 1st Selection destination for bespoke menswear and formal attire—celebrated for modern elegance, lasting quality, and welcoming craftsmanship.
                        </p>
                        <ul class="icon-list purpose-points">
                            <li>
                                <?= svg_icon('check', 'icon') ?>
                                <span>Setting the benchmark for Sri Lankan bespoke &amp; wedding attire</span>
                            </li>
                            <li>
                                <?= svg_icon('check', 'icon') ?>
                                <span>Preserving traditional hand-cutting alongside modern silhouettes</span>
                            </li>
                            <li>
                                <?= svg_icon('check', 'icon') ?>
                                <span>Earning lifelong client trust across every family milestone</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>

            <div class="purpose-media">
                <img src="assets/images/mission.webp"
                     alt="Master tailor inspecting hand-stitched lapel and crimson lining at Uncle Danborg"
                     class="purpose-img is-active"
                     data-purpose-img="mission">
                <img src="assets/images/vision.webp"
                     alt="Confident Sri Lankan gentleman in a tailored black three-piece suit and crimson tie"
                     class="purpose-img"
                     data-purpose-img="vision">
                <div class="purpose-media-caption">
                    <span class="purpose-caption-dot" aria-hidden="true"></span>
                    <span>Uncle Danborg &bull; 1st Selection Atelier</span>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Atelier Craft Pillars Section (#2: Inside Our Piliyandala Atelier) -->
<section class="section-pad section-alt">
    <div class="container">
        <div class="section-header center reveal">
            <span class="eyebrow">Craftsmanship</span>
            <h2 class="section-title">Inside Our Piliyandala Atelier</h2>
            <p class="section-subtitle">
                From selecting the right weave to final steam-pressing, every garment passes through three dedicated stages.
            </p>
        </div>

        <div class="cards-grid-3">
            <?php foreach ($craftPillars as $pillar): ?>
                <article class="craft-card reveal">
                    <div class="craft-media">
                        <img src="<?= e($pillar['image']) ?>" alt="<?= e($pillar['title']) ?>" class="craft-img">
                        <span class="service-card-num"><?= e($pillar['num']) ?></span>
                    </div>
                    <div class="craft-body">
                        <div class="icon-badge service-float-icon">
                            <?= svg_icon($pillar['icon'], 'icon') ?>
                        </div>
                        <h3><?= e($pillar['title']) ?></h3>
                        <p><?= e($pillar['desc']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- About FAQ Section -->
<?php
$faqConfig = [
    'id'       => 'faq',
    'eyebrow'  => 'Common Questions',
    'title'    => 'Frequently Asked Questions',
    'subtitle' => 'Everything you need to know about our Piliyandala atelier, craftsmanship, fittings, and services.',
    'altBg'    => false,
    'items'    => [
        [
            'q' => 'What sets Uncle Danborg Tailoring ("1st Selection") apart from regular tailors?',
            'a' => 'Every garment is hand-chalked, cut, stitched, and steam-pressed in-house at our Piliyandala atelier—never outsourced. We draft each pattern to your exact posture and help you choose breathable fabrics suited to Sri Lanka’s climate.',
        ],
        [
            'q' => 'Do you offer both custom tailoring and formalwear rentals?',
            'a' => 'Yes. Under one roof we craft bespoke suits, shirts, and blazers alongside a curated collection of wedding tuxedos, formal suits, and matching accessories available for hire.',
        ],
        [
            'q' => 'Can I preview suit colors and combinations before visiting the showroom?',
            'a' => 'Absolutely. Try our interactive 360° Suit Studio right on our website to mix and match jacket colors, lapels, waistcoats, shirts, ties, and shoes, then send your finished look directly to us via WhatsApp or the booking form.',
        ],
        [
            'q' => 'How many fittings are needed for a bespoke suit?',
            'a' => 'Most custom suits require two visits after your initial measurement session: a trial fitting to fine-tune the shoulders, waist shape, and trouser break, followed by your final steam-pressed collection.',
        ],
        [
            'q' => 'Where is your showroom located and when are you open?',
            'a' => 'Our showroom is located along Moratuwa – Piliyandala Road in Piliyandala and is open daily from 8:30 AM to 8:30 PM. Walk-ins are always welcome, and advance appointments are available for weddings and group fittings.',
        ],
    ],
];
require __DIR__ . '/includes/faq.php';
?>

<!-- CTA Section -->
<?php
$ctaConfig = [
    'eyebrow'      => 'Explore What We Craft',
    'title'        => 'Discover Tailoring, Rentals & Accessories',
    'description'  => 'See how we can prepare your outfit for your next wedding, corporate milestone, or celebration.',
    'primaryLabel' => 'Learn More About Our Services.',
    'primaryHref'  => 'services.php',
    'primaryIcon'  => 'arrow-right',
    'showPhone'    => true,
];
require __DIR__ . '/includes/cta.php';
?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
