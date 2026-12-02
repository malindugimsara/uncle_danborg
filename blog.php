<?php
$pageMeta = [
    'title'       => 'Tailoring & Style Journal | Uncle Danborg Blog',
    'description' => 'Read expert tailoring guides, wedding suit styling tips, clothes rental advice, and menswear care articles from Uncle Danborg Tailoring (Pvt) Ltd.',
    'keywords'    => 'tailoring blog Sri Lanka, wedding suit tips, menswear guide, suit rental advice, Uncle Danborg journal, bespoke tailoring tips',
    'active'      => 'blog',
];
require_once __DIR__ . '/includes/header.php';

$posts = get_blog_posts();
$featuredPost = $posts[0] ?? null;

$bannerConfig = [
    'breadcrumb'  => 'Blog',
    'eyebrow'     => 'Style & Craft Journal',
    'title'       => 'Notes From Our Tailoring Studio',
    'description' => 'Practical guides on bespoke suiting, wedding rentals, fabrics for Sri Lankan celebrations, and wardrobe care.',
    'bgImage'     => 'assets/images/hero/hero-3.jpg',
];
require __DIR__ . '/includes/page-banner.php';
?>

<?php if ($featuredPost): ?>
<!-- Featured Article Spotlight -->
<section class="section-pad">
    <div class="container">
        <article class="blog-featured reveal">
            <a href="post.php?slug=<?= urlencode($featuredPost['slug']) ?>" class="blog-featured-media">
                <img src="<?= e($featuredPost['image']) ?>" alt="<?= e($featuredPost['title']) ?>">
                <div class="gp-date-badge">
                    <strong><?= e($featuredPost['dateDay']) ?></strong>
                    <span><?= e($featuredPost['dateMonth']) ?></span>
                </div>
            </a>

            <div class="blog-featured-body">
                <div class="blog-meta-row">
                    <span class="blog-featured-tag">Featured</span>
                    <span class="gp-cat-pill"><?= e($featuredPost['categoryName']) ?></span>
                    <span class="blog-read-time"><?= e($featuredPost['readTime']) ?></span>
                </div>

                <h2>
                    <a href="post.php?slug=<?= urlencode($featuredPost['slug']) ?>">
                        <?= e($featuredPost['title']) ?>
                    </a>
                </h2>
                <p><?= e($featuredPost['excerpt']) ?></p>

                <div class="blog-featured-foot">
                    <a href="post.php?slug=<?= urlencode($featuredPost['slug']) ?>" class="btn btn-primary">
                        <span>Read Full Article</span>
                        <?= svg_icon('arrow-right', 'btn-icon') ?>
                    </a>
                    <span class="blog-author-by">By <?= e($featuredPost['author']) ?></span>
                </div>
            </div>
        </article>
    </div>
</section>
<?php endif; ?>

<!-- Filterable Articles Grid -->
<section class="section-pad section-alt">
    <div class="container">
        <div class="section-header center reveal">
            <span class="eyebrow">All Articles</span>
            <h2 class="section-title">Tailoring Guides &amp; Styling Tips</h2>
            <p class="section-subtitle">
                Browse practical advice curated by our master tailors and showroom advisors in Piliyandala.
            </p>
        </div>

        <div class="filter-bar" role="group" aria-label="Filter articles by topic">
            <button type="button" class="filter-btn is-active" data-filter="all">All Articles</button>
            <button type="button" class="filter-btn" data-filter="tailoring">Tailoring Tips</button>
            <button type="button" class="filter-btn" data-filter="rental">Rental Guide</button>
            <button type="button" class="filter-btn" data-filter="wedding">Wedding Style</button>
            <button type="button" class="filter-btn" data-filter="style">Style &amp; Care</button>
        </div>

        <div class="blog-grid">
            <?php foreach ($posts as $post): ?>
                <article class="blog-card reveal" data-category="<?= e($post['category']) ?>">
                    <a href="post.php?slug=<?= urlencode($post['slug']) ?>" class="blog-card-media">
                        <img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>" class="blog-card-img">
                        <div class="gp-date-badge">
                            <strong><?= e($post['dateDay']) ?></strong>
                            <span><?= e($post['dateMonth']) ?></span>
                        </div>
                    </a>

                    <div class="blog-card-body">
                        <div class="blog-meta-row">
                            <span class="gp-cat-pill"><?= e($post['categoryName']) ?></span>
                            <span class="blog-read-time"><?= e($post['readTime']) ?></span>
                        </div>

                        <h3>
                            <a href="post.php?slug=<?= urlencode($post['slug']) ?>">
                                <?= e($post['title']) ?>
                            </a>
                        </h3>
                        <p><?= e($post['excerpt']) ?></p>

                        <div class="blog-card-foot">
                            <span class="blog-author-by">By <?= e($post['author']) ?></span>
                            <a href="post.php?slug=<?= urlencode($post['slug']) ?>" class="blog-read-link" aria-label="Read <?= e($post['title']) ?>">
                                <span>Read More</span>
                                <span class="gp-circle-arrow" aria-hidden="true">
                                    <?= svg_icon('arrow-up-right', 'icon') ?>
                                </span>
                            </a>
                        </div>
                    </div>
                </article>
            <?php endforeach; ?>
        </div>
    </div>
</section>

<!-- CTA Section -->
<?php
$ctaConfig = [
    'eyebrow'      => 'Personalized Advice',
    'title'        => 'Need Styling Advice for Your Event?',
    'description'  => 'Visit our Piliyandala showroom to explore fabrics, compare custom tailoring vs. rental options, and get measured in person.',
    'primaryLabel' => 'Book Your Appointment Today!',
    'primaryHref'  => 'contact.php',
    'primaryIcon'  => 'calendar',
    'showPhone'    => true,
];
require __DIR__ . '/includes/cta.php';
?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
