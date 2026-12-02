<?php
require_once __DIR__ . '/includes/config.php';

$slug = trim((string) ($_GET['slug'] ?? ''));
$allPosts = get_blog_posts();
$post = $slug !== '' ? get_blog_post($slug) : ($allPosts[0] ?? null);

if ($post === null) {
    $post = $allPosts[0] ?? null;
}

$pageMeta = [
    'title'       => ($post ? $post['title'] : 'Style Journal') . ' | Uncle Danborg Blog',
    'description' => $post['excerpt'] ?? 'Tailoring tips and styling insights from Uncle Danborg Tailoring (Pvt) Ltd.',
    'keywords'    => 'Uncle Danborg blog, ' . ($post['categoryName'] ?? 'tailoring') . ', bespoke menswear Sri Lanka',
    'active'      => 'blog',
];
require_once __DIR__ . '/includes/header.php';

$relatedPosts = array_values(array_filter(
    $allPosts,
    fn(array $item): bool => $post && $item['slug'] !== $post['slug']
));
$relatedPosts = array_slice($relatedPosts, 0, 2);

$bannerConfig = [
    'breadcrumb'  => 'Blog',
    'eyebrow'     => $post['categoryName'] ?? 'Journal',
    'title'       => $post['title'] ?? 'Style Journal',
    'description' => ($post['dateDay'] ?? '') . ' ' . ($post['dateMonth'] ?? '') . ' • ' . ($post['readTime'] ?? '') . ' • By ' . ($post['author'] ?? 'Uncle Danborg'),
    'bgImage'     => $post['image'] ?? 'assets/images/hero/hero-3.jpg',
];
require __DIR__ . '/includes/page-banner.php';
?>

<?php if ($post): ?>
<article class="section-pad">
    <div class="container post-container">
        <div class="post-hero-media reveal">
            <img src="<?= e($post['image']) ?>" alt="<?= e($post['title']) ?>">
        </div>

        <div class="post-content reveal">
            <?php if (!empty($post['contentHtml'])): ?>
                <?= sanitize_blog_html($post['contentHtml']) ?>
            <?php else: ?>
                <?php foreach ($post['content'] as $paragraph): ?>
                    <p><?= e($paragraph) ?></p>
                <?php endforeach; ?>
            <?php endif; ?>
        </div>

        <?php if (!empty($post['highlights'])): ?>
            <aside class="post-takeaways reveal" aria-label="Key Tailoring Takeaways">
                <div class="post-takeaways-head">
                    <?= svg_icon('scissors', 'icon') ?>
                    <span>Key Atelier Takeaways</span>
                </div>
                <ul class="icon-list" style="margin: 0;">
                    <?php foreach ($post['highlights'] as $tip): ?>
                        <li>
                            <?= svg_icon('check', 'icon') ?>
                            <span><?= e($tip) ?></span>
                        </li>
                    <?php endforeach; ?>
                </ul>
            </aside>
        <?php endif; ?>

        <div class="post-nav-bar reveal">
            <a href="blog.php" class="btn btn-outline">
                <span>Back to All Articles</span>
                <?= svg_icon('arrow-right', 'btn-icon') ?>
            </a>
            <a href="contact.php" class="btn btn-primary">
                <?= svg_icon('calendar', 'btn-icon') ?>
                <span>Book a Fitting</span>
            </a>
        </div>
    </div>
</article>
<?php endif; ?>

<?php if (!empty($relatedPosts)): ?>
<section class="section-pad section-alt">
    <div class="container">
        <div class="section-header center reveal">
            <span class="eyebrow">Keep Reading</span>
            <h2 class="section-title">More From Our Style Journal</h2>
        </div>

        <div class="blog-grid blog-grid-2">
            <?php foreach ($relatedPosts as $rel): ?>
                <article class="blog-card reveal">
                    <a href="post.php?slug=<?= urlencode($rel['slug']) ?>" class="blog-card-media">
                        <img src="<?= e($rel['image']) ?>" alt="<?= e($rel['title']) ?>" class="blog-card-img">
                        <div class="gp-date-badge">
                            <strong><?= e($rel['dateDay']) ?></strong>
                            <span><?= e($rel['dateMonth']) ?></span>
                        </div>
                    </a>

                    <div class="blog-card-body">
                        <div class="blog-meta-row">
                            <span class="gp-cat-pill"><?= e($rel['categoryName']) ?></span>
                            <span class="blog-read-time"><?= e($rel['readTime']) ?></span>
                        </div>

                        <h3>
                            <a href="post.php?slug=<?= urlencode($rel['slug']) ?>">
                                <?= e($rel['title']) ?>
                            </a>
                        </h3>
                        <p><?= e($rel['excerpt']) ?></p>

                        <div class="blog-card-foot">
                            <span class="blog-author-by">By <?= e($rel['author']) ?></span>
                            <a href="post.php?slug=<?= urlencode($rel['slug']) ?>" class="blog-read-link">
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
<?php endif; ?>

<!-- CTA Section -->
<?php
$ctaConfig = [
    'eyebrow'      => 'Visit Our Studio',
    'title'        => 'Ready for Your Own Custom Fit?',
    'description'  => 'Drop into our Piliyandala showroom or reserve your consultation online.',
    'primaryLabel' => 'Book Your Appointment Today!',
    'primaryHref'  => 'contact.php',
    'primaryIcon'  => 'calendar',
    'showPhone'    => true,
];
require __DIR__ . '/includes/cta.php';
?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
