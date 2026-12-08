<?php
$pageMeta = [
    'title'       => 'Tailoring Creations Gallery | Uncle Danborg Tailoring',
    'description' => 'Browse Uncle Danborg Tailoring’s gallery of bespoke outfits, rental clothes, and stylish accessories. See what we can create for you!',
    'keywords'    => 'tailored suits gallery, wedding outfits, bespoke tailoring photos, clothing rental showcase, formal wear, accessories for sale',
    'active'      => 'gallery',
];
require_once __DIR__ . '/includes/header.php';

$galleryItems = get_gallery_items('lookbook');
$customerHighlights = get_gallery_items('highlight');

$bannerConfig = [
    'breadcrumb'  => 'Gallery',
    'eyebrow'     => 'Portfolio',
    'title'       => 'Tailoring Creations Gallery',
    'description' => 'Explore our bespoke outfits, formal rental collections, and accessories. Click any photograph to inspect details up close.',
    'bgImage'     => 'assets/images/gallery/tailored-suit.jpg',
];
require __DIR__ . '/includes/page-banner.php';
?>

<!-- Categorized Gallery Section -->
<section class="section-pad" id="lookbook">
    <div class="container">
        <div class="filter-bar" role="group" aria-label="Filter gallery by category">
            <button type="button" class="filter-btn is-active" data-filter="all">All Creations</button>
            <button type="button" class="filter-btn" data-filter="tailoring">Tailored Outfits</button>
            <button type="button" class="filter-btn" data-filter="rental">Clothes for Rent</button>
            <button type="button" class="filter-btn" data-filter="accessories">Accessories</button>
        </div>

        <div class="gallery-grid">
            <?php if (empty($galleryItems)): ?>
                <p class="section-subtitle" style="grid-column: 1 / -1; text-align: center;">
                    New bespoke creations are being added soon. Visit our Piliyandala showroom to explore our latest collection.
                </p>
            <?php endif; ?>
            <?php foreach ($galleryItems as $item): ?>
                <?php $itemImages = $item['images'] ?? [$item['image']]; ?>
                <article class="gallery-card reveal"
                         data-category="<?= e($item['category']) ?>"
                         data-lightbox
                         data-src="<?= e($item['image']) ?>"
                         data-images="<?= e(json_encode($itemImages, JSON_UNESCAPED_SLASHES)) ?>"
                         data-label="<?= e($item['label']) ?>"
                         data-title="<?= e($item['title']) ?>"
                         data-caption="<?= e($item['caption']) ?>">
                    <?php if (count($itemImages) > 1): ?>
                        <span class="gallery-multi-badge"><?= count($itemImages) ?> Photos</span>
                    <?php endif; ?>
                    <img src="<?= e($item['image']) ?>" alt="<?= e($item['title']) ?>" class="gallery-thumb">
                    <div class="gallery-caption">
                        <span class="gallery-cat"><?= e($item['label']) ?></span>
                        <h3><?= e($item['title']) ?></h3>
                        <p><?= e($item['caption']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- Customer Highlights Section -->
<section class="section-pad section-alt" id="highlights">
    <div class="container">
        <div class="section-header center reveal">
            <span class="eyebrow">Client Showcase</span>
            <h2 class="section-title">Customer Highlights</h2>
            <p class="section-subtitle">
                Moments featuring clients wearing Uncle Danborg creations—shared proudly with permission.
            </p>
        </div>

        <div class="cards-grid-3">
            <?php if (empty($customerHighlights)): ?>
                <p class="section-subtitle" style="grid-column: 1 / -1; text-align: center;">
                    Client highlights will be featured here soon.
                </p>
            <?php endif; ?>
            <?php foreach ($customerHighlights as $highlight): ?>
                <?php $highlightImages = $highlight['images'] ?? [$highlight['image']]; ?>
                <article class="gallery-card reveal"
                         data-lightbox
                         data-src="<?= e($highlight['image']) ?>"
                         data-images="<?= e(json_encode($highlightImages, JSON_UNESCAPED_SLASHES)) ?>"
                         data-label="<?= e($highlight['label'] ?? 'Customer Highlight') ?>"
                         data-title="<?= e($highlight['title']) ?>"
                         data-caption="<?= e($highlight['caption']) ?>">
                    <?php if (count($highlightImages) > 1): ?>
                        <span class="gallery-multi-badge"><?= count($highlightImages) ?> Photos</span>
                    <?php endif; ?>
                    <img src="<?= e($highlight['image']) ?>" alt="<?= e($highlight['title']) ?>" class="gallery-thumb">
                    <div class="gallery-caption">
                        <span class="gallery-cat"><?= e($highlight['label'] ?? 'Client Feature') ?></span>
                        <h3><?= e($highlight['title']) ?></h3>
                        <p><?= e($highlight['caption']) ?></p>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<?php
$ctaConfig = [
    'eyebrow'      => 'Your Turn',
    'title'        => 'Like What You See? Let’s Craft Yours',
    'description'  => 'Bring your inspiration or consult our tailors in-store to customize your fit, fabric, and accessories.',
    'primaryLabel' => 'Book Your Appointment Today!',
    'primaryHref'  => 'contact.php',
    'primaryIcon'  => 'calendar',
    'showPhone'    => true,
];
require __DIR__ . '/includes/cta.php';
?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
