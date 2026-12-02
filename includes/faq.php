<?php
/**
 * Shared FAQ Accordion Section
 * Expects $faqConfig = [
 *   'id'       => 'faq',
 *   'eyebrow'  => 'Common Questions',
 *   'title'    => '...',
 *   'subtitle' => '...',
 *   'items'    => [ ['q' => '...', 'a' => '...'], ... ],
 *   'altBg'    => false,
 * ]
 */
$faqSectionId = $faqConfig['id']       ?? 'faq';
$faqEyebrow   = $faqConfig['eyebrow']  ?? 'Common Questions';
$faqTitle     = $faqConfig['title']    ?? 'Frequently Asked Questions';
$faqSubtitle  = $faqConfig['subtitle'] ?? '';
$faqItems     = $faqConfig['items']    ?? [];
$faqAltClass  = !empty($faqConfig['altBg']) ? ' section-alt' : '';
?>
<section class="section-pad<?= $faqAltClass ?>" id="<?= e($faqSectionId) ?>">
    <div class="container">
        <div class="section-header center reveal">
            <span class="eyebrow"><?= e($faqEyebrow) ?></span>
            <h2 class="section-title"><?= e($faqTitle) ?></h2>
            <?php if ($faqSubtitle !== ''): ?>
                <p class="section-subtitle"><?= e($faqSubtitle) ?></p>
            <?php endif; ?>
        </div>

        <div class="faq-list" id="faqAccordion">
            <?php foreach ($faqItems as $idx => $faq): ?>
                <div class="faq-item reveal <?= $idx === 0 ? 'is-open' : '' ?>">
                    <button type="button"
                            class="faq-trigger"
                            aria-expanded="<?= $idx === 0 ? 'true' : 'false' ?>">
                        <span class="faq-num"><?= sprintf('%02d', $idx + 1) ?></span>
                        <span class="faq-question"><?= e($faq['q']) ?></span>
                        <span class="faq-chevron" aria-hidden="true"><?= svg_icon('chevron-down', 'icon') ?></span>
                    </button>
                    <div class="faq-answer">
                        <p><?= e($faq['a']) ?></p>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</section>
