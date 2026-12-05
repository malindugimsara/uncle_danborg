    </main>

    <footer class="site-footer">
        <div class="container">
            <div class="footer-grid">
                <div class="footer-brand">
                    <a href="index.php" class="brand-link footer-logo-wrap" aria-label="Uncle Danborg 1st Selection Home">
                        <span class="brand-badge">
                            <img src="assets/images/logos/logo-nav.png" alt="Uncle Danborg 1st Selection" class="brand-logo">
                        </span>
                    </a>
                    <p class="footer-tagline">&ldquo;<?= e(BRAND_TAGLINE) ?>&rdquo;</p>
                    <p class="footer-desc">
                        Bespoke tailoring, curated formal rentals, and fine menswear &amp; accessories in Piliyandala, Sri Lanka.
                    </p>
                    <div class="footer-status-pill">
                        <span class="status-dot" aria-hidden="true"></span>
                        <span>Open Daily &bull; 8:30 AM – 8:30 PM</span>
                    </div>
                </div>

                <div class="footer-col">
                    <h3 class="footer-heading">Navigation</h3>
                    <ul class="footer-links">
                        <li><a href="index.php">Home</a></li>
                        <li><a href="services.php">Services</a></li>
                        <li><a href="suit-studio.php">Suit Studio</a></li>
                        <li><a href="about.php">About Us</a></li>
                        <li><a href="gallery.php">Gallery</a></li>
                        <li><a href="blog.php">Blog</a></li>
                        <li><a href="contact.php">Contact Us</a></li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3 class="footer-heading">Showroom &amp; Contact</h3>
                    <ul class="footer-contact-list">
                        <li>
                            <span class="footer-icon-box"><?= svg_icon('map-pin', 'footer-icon') ?></span>
                            <span>
                                <?= e(BUSINESS_ADDRESS) ?>
                                <a href="contact.php#map" class="footer-inline-link">
                                    <span>View Map</span>
                                    <?= svg_icon('arrow-up-right', 'icon') ?>
                                </a>
                            </span>
                        </li>
                        <li>
                            <span class="footer-icon-box"><?= svg_icon('phone', 'footer-icon') ?></span>
                            <span>
                                <a href="tel:<?= e(preg_replace('/\s+/', '', PHONE_PRIMARY)) ?>"><?= e(PHONE_PRIMARY) ?></a>
                                <br>
                                <a href="tel:<?= e(preg_replace('/\s+/', '', PHONE_SECONDARY)) ?>"><?= e(PHONE_SECONDARY) ?></a>
                            </span>
                        </li>
                        <li>
                            <span class="footer-icon-box"><?= svg_icon('clock', 'footer-icon') ?></span>
                            <span><?= e(BUSINESS_HOURS) ?></span>
                        </li>
                    </ul>
                </div>

                <div class="footer-col">
                    <h3 class="footer-heading">Follow Our Studio</h3>
                    <p class="footer-social-note">See our latest bespoke fittings, wedding suits, and new arrivals.</p>
                    <div class="social-cards">
                        <?php foreach (get_social_links() as $soc): ?>
                            <a href="<?= e($soc['url']) ?>" target="_blank" rel="noopener noreferrer" class="social-pill" aria-label="Uncle Danborg on <?= e($soc['label']) ?>">
                                <?= svg_icon($soc['icon'], 'social-icon') ?>
                                <span><?= e($soc['label']) ?></span>
                                <?= svg_icon('arrow-up-right', 'social-arrow') ?>
                            </a>
                        <?php endforeach; ?>
                    </div>
                </div>
            </div>

            <div class="footer-bottom">
                <p>&copy; <?= date('Y') ?> <?= e(SITE_NAME) ?>. All rights reserved.</p>
                <div class="footer-bottom-right">
                    <span class="footer-credit">Uncle Danborg &mdash; <span class="accent-red">1st</span> Selection</span>
                    <div class="footer-dev">
                        <span class="footer-dev-label">Developed by</span>
                        <a href="https://beespoint.com" target="_blank" rel="noopener noreferrer" class="footer-dev-link" aria-label="BeesPoint">
                            <img src="assets/images/logos/beespoint-logo.png" alt="BeesPoint - Forward to excellence" class="footer-dev-logo">
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </footer>

    <!-- Lightbox Modal (used by Gallery & Home Previews, supports multi-photo events) -->
    <div class="lightbox" id="lightbox" aria-hidden="true" role="dialog" aria-label="Image Preview">
        <button type="button" class="lightbox-close" id="lightboxClose" aria-label="Close Preview">
            <svg viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2.2" stroke-linecap="round" stroke-linejoin="round" width="18" height="18" aria-hidden="true">
                <line x1="18" y1="6" x2="6" y2="18"></line>
                <line x1="6" y1="6" x2="18" y2="18"></line>
            </svg>
        </button>
        <div class="lightbox-body">
            <div class="lightbox-stage" id="lightboxStage">
                <button type="button" class="lightbox-nav lightbox-prev" id="lightboxPrev" aria-label="Previous photo">&lsaquo;</button>
                <img src="" alt="" id="lightboxImg">
                <button type="button" class="lightbox-nav lightbox-next" id="lightboxNext" aria-label="Next photo">&rsaquo;</button>
                <span class="lightbox-counter" id="lightboxCounter">1 / 1</span>
            </div>
            <div class="lightbox-meta">
                <span class="lightbox-badge" id="lightboxBadge"></span>
                <h4 id="lightboxTitle"></h4>
                <p id="lightboxCaption"></p>
            </div>
            <div class="lightbox-thumbs" id="lightboxThumbs" aria-label="Event photographs"></div>
        </div>
    </div>

    <script src="assets/js/main.js?v=<?= filemtime(__DIR__ . '/../assets/js/main.js') ?>"></script>
<?php if (($pageMeta['active'] ?? $activePage ?? '') === 'studio'): ?>
    <script src="assets/js/suit-studio.js?v=<?= filemtime(__DIR__ . '/../assets/js/suit-studio.js') ?>"></script>
<?php endif; ?>
</body>
</html>
