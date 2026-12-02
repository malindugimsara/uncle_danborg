<?php
/**
 * Shared Modern Bespoke CTA Panel
 * Expects optional $ctaConfig array:
 *   eyebrow, title, description, primaryLabel, primaryHref, primaryIcon, showPhone
 */
$ctaEyebrow     = $ctaConfig['eyebrow']      ?? 'Ready When You Are';
$ctaTitle       = $ctaConfig['title']        ?? 'Experience Tailored Perfection';
$ctaDescription = $ctaConfig['description']  ?? 'Visit our Piliyandala showroom or reserve a personal measurement and styling consultation with our team.';
$ctaBtnLabel    = $ctaConfig['primaryLabel'] ?? 'Book Your Appointment Today!';
$ctaBtnHref     = $ctaConfig['primaryHref']  ?? 'contact.php';
$ctaBtnIcon     = $ctaConfig['primaryIcon']  ?? 'calendar';
$ctaShowPhone   = $ctaConfig['showPhone']    ?? true;
?>
<section class="cta-band">
    <div class="container">
        <div class="cta-panel reveal">
            <div class="cta-panel-bg" aria-hidden="true"></div>

            <div class="cta-panel-content">
                <div class="cta-copy">
                    <span class="eyebrow"><?= e($ctaEyebrow) ?></span>
                    <h2><?= e($ctaTitle) ?></h2>
                    <p class="cta-desc"><?= e($ctaDescription) ?></p>

                    <div class="cta-meta-strip">
                        <span>
                            <?= svg_icon('clock', 'icon') ?>
                            <span><?= e(BUSINESS_HOURS) ?></span>
                        </span>
                        <span>
                            <?= svg_icon('map-pin', 'icon') ?>
                            <span>Piliyandala Showroom</span>
                        </span>
                    </div>
                </div>

                <div class="cta-actions-col">
                    <div class="cta-actions">
                        <a href="<?= e($ctaBtnHref) ?>" class="btn btn-primary btn-lg">
                            <?php if ($ctaBtnIcon !== 'arrow-right'): ?>
                                <?= svg_icon($ctaBtnIcon, 'btn-icon') ?>
                                <span><?= e($ctaBtnLabel) ?></span>
                            <?php else: ?>
                                <span><?= e($ctaBtnLabel) ?></span>
                                <?= svg_icon('arrow-right', 'btn-icon') ?>
                            <?php endif; ?>
                        </a>
                    </div>
                    <?php if ($ctaShowPhone): ?>
                        <span class="cta-note">
                            Or call directly: <a href="tel:<?= e(preg_replace('/\s+/', '', PHONE_PRIMARY)) ?>" class="cta-phone-link"><?= e(PHONE_PRIMARY) ?></a> &bull; Walk-ins welcome
                        </span>
                    <?php else: ?>
                        <span class="cta-note">Walk-ins welcome &bull; Personal fittings &amp; rentals available daily</span>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </div>
</section>
