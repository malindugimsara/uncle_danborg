<?php

declare(strict_types=1);

require_once __DIR__ . '/includes/config.php';

$pageMeta = [
    'title'       => 'Interactive Suit Studio | ' . SITE_NAME,
    'description' => 'Mix and match coats, shirts, waistcoats, ties, trousers, leather shoes, and watches on our live tailor mannequin before booking your bespoke fitting in Piliyandala.',
    'keywords'    => 'Suit Customizer Sri Lanka, Virtual Suit Fitting, Bespoke Suit Builder, Groom Outfit Planner, Uncle Danborg Suit Studio',
    'active'      => 'studio',
];

$coatStyles = [
    ['id' => 'single', 'name' => 'Single-Breasted', 'meta' => '2-Button Classic Notch'],
    ['id' => 'tuxedo', 'name' => 'Peak-Lapel Tux',  'meta' => '1-Button Satin Lapel'],
    ['id' => 'double', 'name' => 'Double-Breasted', 'meta' => '6x2 Sovereign Overlap'],
];

$coatColors = [
    ['name' => 'Obsidian Black',   'hex' => '#141519', 'shade' => '#0a0b0e', 'lapel' => '#1c1d24'],
    ['name' => 'Midnight Navy',    'hex' => '#192642', 'shade' => '#10182b', 'lapel' => '#213154'],
    ['name' => 'Charcoal Slate',   'hex' => '#333842', 'shade' => '#21252d', 'lapel' => '#3e4450'],
    ['name' => 'Danborg Crimson',  'hex' => '#7c1722', 'shade' => '#520d15', 'lapel' => '#911c29'],
    ['name' => 'Royal Cobalt',     'hex' => '#1e4278', 'shade' => '#132b4f', 'lapel' => '#285291'],
    ['name' => 'Forest Emerald',   'hex' => '#17382c', 'shade' => '#0d241b', 'lapel' => '#1f4939'],
    ['name' => 'Champagne Ivory',  'hex' => '#dfd5c3', 'shade' => '#bfb39e', 'lapel' => '#ebe3d4'],
    ['name' => 'Warm Camel',       'hex' => '#8d6e4c', 'shade' => '#664e34', 'lapel' => '#9f7d59'],
];

$shirtColors = [
    ['name' => 'Crisp White',      'hex' => '#f8f9fb', 'shade' => '#dce0e8'],
    ['name' => 'Soft Ivory',       'hex' => '#f4ebd9', 'shade' => '#d9ccb2'],
    ['name' => 'Sky Ice Blue',     'hex' => '#cfe2f5', 'shade' => '#acc4dc'],
    ['name' => 'Powder Blush',     'hex' => '#f0d8dc', 'shade' => '#d4b4ba'],
    ['name' => 'Jet Black',        'hex' => '#1e2027', 'shade' => '#111217'],
    ['name' => 'Steel Grey',       'hex' => '#8e95a3', 'shade' => '#6d7482'],
    ['name' => 'Champagne Gold',   'hex' => '#e8d7b4', 'shade' => '#cbb68e'],
    ['name' => 'Deep Burgundy',    'hex' => '#571520', 'shade' => '#3b0b13'],
];

$trouserColors = [
    ['name' => 'Matching Coat',    'hex' => 'match',   'shade' => 'match'],
    ['name' => 'Obsidian Black',   'hex' => '#141519', 'shade' => '#0a0b0e'],
    ['name' => 'Midnight Navy',    'hex' => '#192642', 'shade' => '#10182b'],
    ['name' => 'Charcoal Slate',   'hex' => '#333842', 'shade' => '#21252d'],
    ['name' => 'Light Ash Grey',   'hex' => '#9ea4b0', 'shade' => '#7a818e'],
    ['name' => 'Sand Khaki',       'hex' => '#c7b89e', 'shade' => '#a5957b'],
    ['name' => 'Champagne Ivory',  'hex' => '#dfd5c3', 'shade' => '#bfb39e'],
];

$vestColors = [
    ['name' => 'Matching Coat',    'hex' => 'match',   'shade' => 'match'],
    ['name' => 'Champagne Silver', 'hex' => '#c8c5be', 'shade' => '#a19d95'],
    ['name' => 'Danborg Crimson',  'hex' => '#8c1926', 'shade' => '#5f0f18'],
    ['name' => 'Obsidian Black',   'hex' => '#17181d', 'shade' => '#0c0d10'],
    ['name' => 'Poruwa Ivory',     'hex' => '#e8decb', 'shade' => '#c7bba5'],
    ['name' => 'Antique Gold',     'hex' => '#b08f49', 'shade' => '#866b30'],
];

$neckStyles = [
    ['id' => 'tie',    'name' => 'Silk Necktie'],
    ['id' => 'bowtie', 'name' => 'Bow Tie'],
    ['id' => 'none',   'name' => 'Open Collar'],
];

$tieColors = [
    ['name' => 'Crimson Silk',     'hex' => '#b91c2b', 'shade' => '#7d0f1a'],
    ['name' => 'Onyx Black',       'hex' => '#16171c', 'shade' => '#090a0d'],
    ['name' => 'Champagne Gold',   'hex' => '#c9a65b', 'shade' => '#977a39'],
    ['name' => 'Midnight Blue',    'hex' => '#1d3258', 'shade' => '#101d36'],
    ['name' => 'Silver Pewter',    'hex' => '#9fa6b2', 'shade' => '#757c88'],
    ['name' => 'Emerald Green',    'hex' => '#1b513d', 'shade' => '#0f3325'],
    ['name' => 'Dusty Rose',       'hex' => '#b4747d', 'shade' => '#854c54'],
    ['name' => 'Ivory Satin',      'hex' => '#efe7d6', 'shade' => '#cbc0aa'],
];

$squareColors = [
    ['name' => 'Crisp White',      'hex' => '#f8f9fb'],
    ['name' => 'Crimson Edge',     'hex' => '#c81e2b'],
    ['name' => 'Champagne Gold',   'hex' => '#d4b46a'],
    ['name' => 'Midnight Navy',    'hex' => '#1f355c'],
    ['name' => 'Silver Silk',      'hex' => '#bcc2cc'],
    ['name' => 'Ivory Cream',      'hex' => '#efe5d0'],
    ['name' => 'None',             'hex' => 'none'],
];

$shoeColors = [
    ['name' => 'Patent Black',     'hex' => '#131418', 'sole' => '#050507', 'highlight' => '#3b3f4b'],
    ['name' => 'Espresso Brown',   'hex' => '#432718', 'sole' => '#26140b', 'highlight' => '#6b422b'],
    ['name' => 'Cognac Tan',       'hex' => '#8b4d24', 'sole' => '#592e12', 'highlight' => '#b56c3b'],
    ['name' => 'Oxblood Cordovan', 'hex' => '#4d141b', 'sole' => '#2c090e', 'highlight' => '#782530'],
];

$watchStyles = [
    ['name' => 'Rose Gold / Black', 'bezel' => '#d19a78', 'dial' => '#14151a', 'strap' => '#1a1817'],
    ['name' => 'Silver / Navy',     'bezel' => '#c5ccd6', 'dial' => '#192a4a', 'strap' => '#262930'],
    ['name' => 'Classic Gold / Brown', 'bezel' => '#d4af57', 'dial' => '#f4efe6', 'strap' => '#4b2a19'],
    ['name' => 'Stealth Onyx',      'bezel' => '#2a2d36', 'dial' => '#0c0d10', 'strap' => '#111216'],
    ['name' => 'No Watch',          'bezel' => 'none',    'dial' => 'none',    'strap' => 'none'],
];

$skinTones = [
    ['name' => 'Fair Ivory',      'hex' => '#f1d2bd', 'shade' => '#cfa58a', 'lip' => '#c47b6e'],
    ['name' => 'Warm Wheat',      'hex' => '#dfb08c', 'shade' => '#ba855f', 'lip' => '#ad6a59'],
    ['name' => 'Golden Tan',      'hex' => '#c98f65', 'shade' => '#a16941', 'lip' => '#965445'],
    ['name' => 'Cinnamon Bronze', 'hex' => '#ae734a', 'shade' => '#86512c', 'lip' => '#7d4336'],
    ['name' => 'Caramel Brown',   'hex' => '#8d5736', 'shade' => '#663a1f', 'lip' => '#633328'],
    ['name' => 'Deep Espresso',   'hex' => '#5c3723', 'shade' => '#3d2112', 'lip' => '#45221b'],
];

$hairStyles = [
    ['id' => 'side-part', 'name' => 'Side Part',      'meta' => 'Classic Gentleman'],
    ['id' => 'quiff',     'name' => 'Textured Quiff', 'meta' => 'Volumetric Lift'],
    ['id' => 'slick',     'name' => 'Slick Back',     'meta' => 'Sleek Gala Sweep'],
    ['id' => 'crew',      'name' => 'Crew Fade',      'meta' => 'Sharp Architectural'],
    ['id' => 'wavy',      'name' => 'Wavy Crown',     'meta' => 'Natural Texture'],
    ['id' => 'bald',      'name' => 'Clean Shaven',   'meta' => 'Sculpted Scalp'],
];

$hairColors = [
    ['name' => 'Jet Black',       'hex' => '#16161a'],
    ['name' => 'Dark Espresso',   'hex' => '#2d1e17'],
    ['name' => 'Warm Chestnut',   'hex' => '#583622'],
    ['name' => 'Salt & Pepper',   'hex' => '#5b606b'],
    ['name' => 'Platinum Silver', 'hex' => '#b0b6c2'],
];

$beardStyles = [
    ['id' => 'clean',   'name' => 'Clean Shaven'],
    ['id' => 'stubble', 'name' => 'Light Stubble'],
    ['id' => 'beard',   'name' => 'Tailored Beard'],
];

$presets = [
    [
        'label'       => 'Uncle Danborg Crimson',
        'coatStyle'   => 'single',
        'coatColor'   => 'Danborg Crimson',
        'shirtColor'  => 'Crisp White',
        'trouserColor' => 'Obsidian Black',
        'hasVest'     => true,
        'vestColor'   => 'Obsidian Black',
        'neckStyle'   => 'tie',
        'tieColor'    => 'Onyx Black',
        'squareColor' => 'Crisp White',
        'shoeColor'   => 'Patent Black',
        'watchStyle'  => 'Rose Gold / Black',
    ],
    [
        'label'       => 'Black-Tie Groom',
        'coatStyle'   => 'tuxedo',
        'coatColor'   => 'Obsidian Black',
        'shirtColor'  => 'Crisp White',
        'trouserColor' => 'Matching Coat',
        'hasVest'     => false,
        'vestColor'   => 'Obsidian Black',
        'neckStyle'   => 'bowtie',
        'tieColor'    => 'Onyx Black',
        'squareColor' => 'Crisp White',
        'shoeColor'   => 'Patent Black',
        'watchStyle'  => 'Silver / Navy',
    ],
    [
        'label'       => 'Poruwa Ivory Classic',
        'coatStyle'   => 'single',
        'coatColor'   => 'Champagne Ivory',
        'shirtColor'  => 'Soft Ivory',
        'trouserColor' => 'Matching Coat',
        'hasVest'     => true,
        'vestColor'   => 'Antique Gold',
        'neckStyle'   => 'tie',
        'tieColor'    => 'Champagne Gold',
        'squareColor' => 'Champagne Gold',
        'shoeColor'   => 'Cognac Tan',
        'watchStyle'  => 'Classic Gold / Brown',
    ],
    [
        'label'       => 'Executive Navy',
        'coatStyle'   => 'double',
        'coatColor'   => 'Midnight Navy',
        'shirtColor'  => 'Sky Ice Blue',
        'trouserColor' => 'Matching Coat',
        'hasVest'     => false,
        'vestColor'   => 'Matching Coat',
        'neckStyle'   => 'tie',
        'tieColor'    => 'Crimson Silk',
        'squareColor' => 'Crisp White',
        'shoeColor'   => 'Espresso Brown',
        'watchStyle'  => 'Rose Gold / Black',
    ],
    [
        'label'       => 'Savile Charcoal',
        'coatStyle'   => 'single',
        'coatColor'   => 'Charcoal Slate',
        'shirtColor'  => 'Crisp White',
        'trouserColor' => 'Matching Coat',
        'hasVest'     => true,
        'vestColor'   => 'Champagne Silver',
        'neckStyle'   => 'tie',
        'tieColor'    => 'Midnight Blue',
        'squareColor' => 'Silver Silk',
        'shoeColor'   => 'Oxblood Cordovan',
        'watchStyle'  => 'Silver / Navy',
    ],
    [
        'label'       => 'Emerald Heritage',
        'coatStyle'   => 'single',
        'coatColor'   => 'Forest Emerald',
        'shirtColor'  => 'Soft Ivory',
        'trouserColor' => 'Matching Coat',
        'hasVest'     => true,
        'vestColor'   => 'Poruwa Ivory',
        'neckStyle'   => 'tie',
        'tieColor'    => 'Champagne Gold',
        'squareColor' => 'Ivory Cream',
        'shoeColor'   => 'Cognac Tan',
        'watchStyle'  => 'Classic Gold / Brown',
    ],
];

$coatHexByName = array_column($coatColors, 'hex', 'name');
$tieHexByName  = array_column($tieColors, 'hex', 'name');

$renderColorWheel = static function (string $control, string $defaultHex, string $label): string {
    return '<label class="studio-swatch studio-wheel-swatch" title="Pick custom ' . e(strtolower($label)) . '">'
        . '<input type="color" class="studio-wheel-input" data-color-wheel="' . e($control) . '" value="' . e($defaultHex) . '" aria-label="Custom ' . e($label) . '" />'
        . '<span class="studio-swatch-dot is-wheel"></span>'
        . '<span class="studio-wheel-plus" aria-hidden="true">+</span>'
        . '</label>';
};

require_once __DIR__ . '/includes/header.php';

$bannerConfig = [
    'breadcrumb'  => 'Suit Studio',
    'eyebrow'     => 'Virtual Atelier Fitting',
    'title'       => 'Interactive Suit Studio',
    'description' => 'Pair your coat cut, shirt tone, waistcoat, tie, leather shoes, and wristwatch on our live bespoke mannequin before your in-store fitting.',
    'bgImage'     => 'assets/images/hero/hero-2.jpg',
];
require __DIR__ . '/includes/page-banner.php';
?>

<section class="section studio-section">
    <div class="container">
        <div
            class="studio-layout"
            id="suitStudioRoot"
            data-whatsapp="<?= e(WHATSAPP_NUMBER) ?>"
            data-presets="<?= e(json_encode($presets, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) ?>">
            <!-- LEFT: LIVE LAYERED TAILOR MANNEQUIN -->
            <div class="studio-stage-card">
                <div class="studio-stage-header">
                    <div>
                        <span class="studio-stage-kicker">Bespoke Look Preview</span>
                        <h2 class="studio-stage-title" id="studioCurrentPresetLabel">Uncle Danborg Crimson</h2>
                    </div>
                    <div class="studio-stage-tools">
                        <button type="button" class="studio-tool-btn" id="studioSpinBtn" title="Auto-rotate 360° turntable">
                            <svg class="icon" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                <path d="M21 12a9 9 0 1 1-3-6.7" />
                                <polyline points="21 3 21 9 15 9" />
                            </svg>
                            <span>360° Spin</span>
                        </button>
                        <button type="button" class="studio-tool-btn" id="studioZoomBtn" title="Toggle close-up chest & collar inspection">
                            <?= svg_icon('eye', 'icon') ?>
                            <span>Close-Up</span>
                        </button>
                        <button type="button" class="studio-tool-btn" id="studioRandomBtn" title="Generate a curated combination">
                            <?= svg_icon('sparkle', 'icon') ?>
                            <span>Mix Look</span>
                        </button>
                        <button type="button" class="studio-tool-btn" id="studioResetBtn" title="Reset to default outfit">
                            <span>Reset</span>
                        </button>
                    </div>
                </div>

                <div class="studio-stage-canvas" id="studioStageCanvas">
                    <div class="studio-stage-glow" aria-hidden="true"></div>
                    <div class="studio-atelier-frame" aria-hidden="true"></div>
                    <div class="studio-stage-hud">
                        <span class="studio-angle-pill" id="studioAngleBadge">0&deg; &bull; Front View</span>
                        <span class="studio-drag-hint">Drag to rotate 360&deg;</span>
                    </div>
                    <svg
                        id="suitMannequinSvg"
                        class="studio-mannequin-svg"
                        viewBox="0 -42 420 805"
                        role="img"
                        aria-label="Live 360 degree interactive tailored suit mannequin preview">
                        <defs>
                            <pattern id="suitFabricWeave" width="6" height="6" patternUnits="userSpaceOnUse" patternTransform="rotate(45)">
                                <line x1="0" y1="0" x2="0" y2="6" stroke="#ffffff" stroke-opacity="0.035" stroke-width="1" />
                                <line x1="0" y1="0" x2="6" y2="0" stroke="#000000" stroke-opacity="0.06" stroke-width="1" />
                            </pattern>
                            <linearGradient id="suitDepthGrad" x1="0" y1="0" x2="1" y2="0">
                                <stop offset="0%" stop-color="#000000" stop-opacity="0.22" />
                                <stop offset="28%" stop-color="#ffffff" stop-opacity="0.06" />
                                <stop offset="72%" stop-color="#000000" stop-opacity="0.04" />
                                <stop offset="100%" stop-color="#000000" stop-opacity="0.26" />
                            </linearGradient>
                            <linearGradient id="satinLapelSheen" x1="0" y1="0" x2="1" y2="1">
                                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.24" />
                                <stop offset="45%" stop-color="#ffffff" stop-opacity="0.04" />
                                <stop offset="100%" stop-color="#000000" stop-opacity="0.25" />
                            </linearGradient>
                            <linearGradient id="metalStandGrad" x1="0" y1="0" x2="1" y2="0">
                                <stop offset="0%" stop-color="#2c2f36" />
                                <stop offset="45%" stop-color="#767d8a" />
                                <stop offset="100%" stop-color="#1d1f24" />
                            </linearGradient>
                            <radialGradient id="stageShadowGrad" cx="50%" cy="50%" r="50%">
                                <stop offset="0%" stop-color="#000000" stop-opacity="0.72" />
                                <stop offset="100%" stop-color="#000000" stop-opacity="0" />
                            </radialGradient>
                            <filter id="softSkinBlur" x="-25%" y="-25%" width="150%" height="150%">
                                <feGaussianBlur stdDeviation="2.6" />
                            </filter>
                            <filter id="subtleFacialShadow" x="-20%" y="-20%" width="140%" height="140%">
                                <feGaussianBlur stdDeviation="1.4" />
                            </filter>
                        </defs>
                        <g id="svgTurntableGroup"></g>
                        <g id="svgMannequinScene"></g>
                    </svg>
                </div>

                <!-- Interactive 360° Turntable Bar -->
                <div class="studio-turntable-bar">
                    <div class="studio-turntable-slider-row">
                        <span class="studio-turntable-tag">360&deg; View</span>
                        <input
                            type="range"
                            id="studioAngleRange"
                            class="studio-angle-range"
                            min="0"
                            max="359"
                            value="0"
                            aria-label="Rotate suit 360 degrees" />
                        <span class="studio-turntable-deg" id="studioAngleDeg">0&deg;</span>
                    </div>
                    <div class="studio-angle-presets">
                        <button type="button" class="studio-angle-btn is-active" data-angle="0">Front 0&deg;</button>
                        <button type="button" class="studio-angle-btn" data-angle="45">3/4 Right</button>
                        <button type="button" class="studio-angle-btn" data-angle="90">Side 90&deg;</button>
                        <button type="button" class="studio-angle-btn" data-angle="180">Back 180&deg;</button>
                        <button type="button" class="studio-angle-btn" data-angle="270">Watch Side</button>
                        <button type="button" class="studio-angle-btn" data-angle="315">3/4 Left</button>
                    </div>
                </div>

                <!-- Concise Live Spec Chips -->
                <div class="studio-live-specs" id="studioLiveSpecs">
                    <span class="studio-spec-pill" data-spec="coat">Coat: <strong>Danborg Crimson</strong></span>
                    <span class="studio-spec-pill" data-spec="shirt">Shirt: <strong>Crisp White</strong></span>
                    <span class="studio-spec-pill" data-spec="neck">Tie: <strong>Onyx Black</strong></span>
                    <span class="studio-spec-pill" data-spec="shoes">Shoes: <strong>Patent Black</strong></span>
                    <span class="studio-spec-pill" data-spec="watch">Watch: <strong>Rose Gold</strong></span>
                </div>
            </div>

            <!-- RIGHT: CUSTOMIZATION CONTROLS & BOOKING -->
            <div class="studio-controls-card">
                <!-- Curated 1-Click Presets -->
                <div class="studio-block">
                    <div class="studio-block-head">
                        <span class="studio-block-label">Signature Atelier Presets</span>
                        <span class="studio-block-hint">1-click combinations</span>
                    </div>
                    <div class="studio-presets" id="studioPresets">
                        <?php foreach ($presets as $index => $preset):
                            $presetCoatHex = $coatHexByName[$preset['coatColor']] ?? '#141519';
                            $presetTieHex  = $tieHexByName[$preset['tieColor']] ?? '#b91c2b';
                        ?>
                            <button
                                type="button"
                                class="studio-preset-btn <?= $index === 0 ? 'is-active' : '' ?>"
                                data-preset-index="<?= $index ?>">
                                <span class="studio-preset-dots" aria-hidden="true">
                                    <i style="background: <?= e($presetCoatHex) ?>;"></i>
                                    <i style="background: <?= e($presetTieHex) ?>;"></i>
                                </span>
                                <span class="studio-preset-label"><?= e($preset['label']) ?></span>
                            </button>
                        <?php endforeach; ?>
                    </div>
                </div>

                <!-- Category Tabs -->
                <div class="studio-tabs" role="tablist" aria-label="Outfit customization categories">
                    <button type="button" class="studio-tab is-active" data-tab="coat" role="tab" aria-selected="true">
                        <span class="studio-tab-num">01</span>
                        <span>Coat &amp; Cut</span>
                    </button>
                    <button type="button" class="studio-tab" data-tab="shirt" role="tab" aria-selected="false">
                        <span class="studio-tab-num">02</span>
                        <span>Shirt &amp; Vest</span>
                    </button>
                    <button type="button" class="studio-tab" data-tab="tie" role="tab" aria-selected="false">
                        <span class="studio-tab-num">03</span>
                        <span>Trousers &amp; Tie</span>
                    </button>
                    <button type="button" class="studio-tab" data-tab="accessories" role="tab" aria-selected="false">
                        <span class="studio-tab-num">04</span>
                        <span>Shoes &amp; Watch</span>
                    </button>
                </div>

                <!-- TAB 1: COAT & CUT -->
                <div class="studio-panel is-active" data-panel="coat">
                    <div class="studio-group">
                        <span class="studio-group-label">Jacket Silhouette</span>
                        <div class="studio-cut-grid">
                            <?php foreach ($coatStyles as $style): ?>
                                <button
                                    type="button"
                                    class="studio-choice-card <?= $style['id'] === 'single' ? 'is-active' : '' ?>"
                                    data-control="coatStyle"
                                    data-value="<?= e($style['id']) ?>"
                                    data-label="<?= e($style['name']) ?>">
                                    <svg class="studio-cut-icon" viewBox="0 0 36 32" fill="none" stroke="currentColor" stroke-width="1.6" stroke-linecap="round" stroke-linejoin="round" aria-hidden="true">
                                        <?php if ($style['id'] === 'single'): ?>
                                            <path d="M9 4 L5 28 H16 L18 16 L20 28 H31 L27 4 L21 4 L18 14 L15 4 Z" />
                                            <path d="M12 7 L17 15 M24 7 L19 15" />
                                            <circle cx="18" cy="20" r="0.8" fill="currentColor" />
                                            <circle cx="18" cy="25" r="0.8" fill="currentColor" />
                                        <?php elseif ($style['id'] === 'tuxedo'): ?>
                                            <path d="M9 4 L5 28 H16 L18 17 L20 28 H31 L27 4 L21 4 L18 15 L15 4 Z" />
                                            <path d="M10 6 L14 4 L18 16 L22 4 L26 6" />
                                            <circle cx="18" cy="21" r="1" fill="currentColor" />
                                        <?php else: ?>
                                            <path d="M9 4 L5 28 H31 L27 4 L21 4 L18 12 L15 4 Z" />
                                            <path d="M11 6 L18 13 L25 6" />
                                            <circle cx="14.5" cy="18" r="0.8" fill="currentColor" />
                                            <circle cx="21.5" cy="18" r="0.8" fill="currentColor" />
                                            <circle cx="14.5" cy="23" r="0.8" fill="currentColor" />
                                            <circle cx="21.5" cy="23" r="0.8" fill="currentColor" />
                                        <?php endif; ?>
                                    </svg>
                                    <strong><?= e($style['name']) ?></strong>
                                    <span><?= e($style['meta']) ?></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="studio-group">
                        <div class="studio-group-head">
                            <span class="studio-group-label">Coat Fabric Colour</span>
                            <span class="studio-selected-name" id="labelCoatColor">Danborg Crimson</span>
                        </div>
                        <div class="studio-swatches">
                            <?php foreach ($coatColors as $color): ?>
                                <button
                                    type="button"
                                    class="studio-swatch <?= $color['name'] === 'Danborg Crimson' ? 'is-active' : '' ?>"
                                    data-control="coatColor"
                                    data-name="<?= e($color['name']) ?>"
                                    data-hex="<?= e($color['hex']) ?>"
                                    data-shade="<?= e($color['shade']) ?>"
                                    data-lapel="<?= e($color['lapel']) ?>"
                                    title="<?= e($color['name']) ?>"
                                    aria-label="<?= e($color['name']) ?>">
                                    <span class="studio-swatch-dot" style="background: <?= e($color['hex']) ?>;"></span>
                                </button>
                            <?php endforeach; ?>
                            <?= $renderColorWheel('coatColor', '#7c1722', 'Coat Fabric Colour') ?>
                        </div>
                    </div>
                </div>

                <!-- TAB 2: SHIRT & WAISTCOAT -->
                <div class="studio-panel" data-panel="shirt">
                    <div class="studio-group">
                        <div class="studio-group-head">
                            <span class="studio-group-label">Dress Shirt Colour</span>
                            <span class="studio-selected-name" id="labelShirtColor">Crisp White</span>
                        </div>
                        <div class="studio-swatches">
                            <?php foreach ($shirtColors as $color): ?>
                                <button
                                    type="button"
                                    class="studio-swatch <?= $color['name'] === 'Crisp White' ? 'is-active' : '' ?>"
                                    data-control="shirtColor"
                                    data-name="<?= e($color['name']) ?>"
                                    data-hex="<?= e($color['hex']) ?>"
                                    data-shade="<?= e($color['shade']) ?>"
                                    title="<?= e($color['name']) ?>"
                                    aria-label="<?= e($color['name']) ?>">
                                    <span class="studio-swatch-dot" style="background: <?= e($color['hex']) ?>;"></span>
                                </button>
                            <?php endforeach; ?>
                            <?= $renderColorWheel('shirtColor', '#f8f9fb', 'Dress Shirt Colour') ?>
                        </div>
                    </div>

                    <div class="studio-group">
                        <div class="studio-group-head">
                            <span class="studio-group-label">3-Piece Waistcoat</span>
                            <label class="studio-toggle">
                                <input type="checkbox" id="studioVestToggle" checked />
                                <span class="studio-toggle-track"></span>
                                <span class="studio-toggle-text" id="studioVestStateText">Included</span>
                            </label>
                        </div>

                        <div id="studioVestColorWrap">
                            <div class="studio-group-head" style="margin-top: 0.5rem;">
                                <span class="studio-sub-label">Waistcoat Colour</span>
                                <span class="studio-selected-name" id="labelVestColor">Obsidian Black</span>
                            </div>
                            <div class="studio-swatches">
                                <?php foreach ($vestColors as $color): ?>
                                    <button
                                        type="button"
                                        class="studio-swatch <?= $color['name'] === 'Obsidian Black' ? 'is-active' : '' ?>"
                                        data-control="vestColor"
                                        data-name="<?= e($color['name']) ?>"
                                        data-hex="<?= e($color['hex']) ?>"
                                        title="<?= e($color['name']) ?>"
                                        aria-label="<?= e($color['name']) ?>">
                                        <span
                                            class="studio-swatch-dot <?= $color['hex'] === 'match' ? 'is-match' : '' ?>"
                                            style="<?= $color['hex'] !== 'match' ? 'background:' . e($color['hex']) . ';' : '' ?>"></span>
                                    </button>
                                <?php endforeach; ?>
                                <?= $renderColorWheel('vestColor', '#17181d', 'Waistcoat Colour') ?>
                            </div>
                        </div>
                    </div>
                </div>

                <!-- TAB 3: TROUSERS, TIE & POCKET SQUARE -->
                <div class="studio-panel" data-panel="tie">
                    <div class="studio-group">
                        <div class="studio-group-head">
                            <span class="studio-group-label">Trousers Colour</span>
                            <span class="studio-selected-name" id="labelTrouserColor">Obsidian Black</span>
                        </div>
                        <div class="studio-swatches">
                            <?php foreach ($trouserColors as $color): ?>
                                <button
                                    type="button"
                                    class="studio-swatch <?= $color['name'] === 'Obsidian Black' ? 'is-active' : '' ?>"
                                    data-control="trouserColor"
                                    data-name="<?= e($color['name']) ?>"
                                    data-hex="<?= e($color['hex']) ?>"
                                    title="<?= e($color['name']) ?>"
                                    aria-label="<?= e($color['name']) ?>">
                                    <span
                                        class="studio-swatch-dot <?= $color['hex'] === 'match' ? 'is-match' : '' ?>"
                                        style="<?= $color['hex'] !== 'match' ? 'background:' . e($color['hex']) . ';' : '' ?>"></span>
                                </button>
                            <?php endforeach; ?>
                            <?= $renderColorWheel('trouserColor', '#141519', 'Trousers Colour') ?>
                        </div>
                    </div>

                    <div class="studio-group">
                        <span class="studio-group-label">Neckwear Style</span>
                        <div class="studio-pill-row">
                            <?php foreach ($neckStyles as $style): ?>
                                <button
                                    type="button"
                                    class="studio-pill-choice <?= $style['id'] === 'tie' ? 'is-active' : '' ?>"
                                    data-control="neckStyle"
                                    data-value="<?= e($style['id']) ?>"
                                    data-label="<?= e($style['name']) ?>">
                                    <?= e($style['name']) ?>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>

                    <div class="studio-group" id="studioTieColorWrap">
                        <div class="studio-group-head">
                            <span class="studio-group-label">Tie / Bow Tie Colour</span>
                            <span class="studio-selected-name" id="labelTieColor">Onyx Black</span>
                        </div>
                        <div class="studio-swatches">
                            <?php foreach ($tieColors as $color): ?>
                                <button
                                    type="button"
                                    class="studio-swatch <?= $color['name'] === 'Onyx Black' ? 'is-active' : '' ?>"
                                    data-control="tieColor"
                                    data-name="<?= e($color['name']) ?>"
                                    data-hex="<?= e($color['hex']) ?>"
                                    title="<?= e($color['name']) ?>"
                                    aria-label="<?= e($color['name']) ?>">
                                    <span class="studio-swatch-dot" style="background: <?= e($color['hex']) ?>;"></span>
                                </button>
                            <?php endforeach; ?>
                            <?= $renderColorWheel('tieColor', '#b91c2b', 'Tie or Bow Tie Colour') ?>
                        </div>
                    </div>

                    <div class="studio-group">
                        <div class="studio-group-head">
                            <span class="studio-group-label">Pocket Square</span>
                            <span class="studio-selected-name" id="labelSquareColor">Crisp White</span>
                        </div>
                        <div class="studio-swatches">
                            <?php foreach ($squareColors as $color): ?>
                                <button
                                    type="button"
                                    class="studio-swatch <?= $color['name'] === 'Crisp White' ? 'is-active' : '' ?>"
                                    data-control="squareColor"
                                    data-name="<?= e($color['name']) ?>"
                                    data-hex="<?= e($color['hex']) ?>"
                                    title="<?= e($color['name']) ?>"
                                    aria-label="<?= e($color['name']) ?>">
                                    <span
                                        class="studio-swatch-dot <?= $color['hex'] === 'none' ? 'is-none' : '' ?>"
                                        style="<?= $color['hex'] !== 'none' ? 'background:' . e($color['hex']) . ';' : '' ?>"></span>
                                </button>
                            <?php endforeach; ?>
                            <?= $renderColorWheel('squareColor', '#f8f9fb', 'Pocket Square Colour') ?>
                        </div>
                    </div>
                </div>

                <!-- TAB 4: DRESS SHOES, BELT & WRISTWATCH -->
                <div class="studio-panel" data-panel="accessories">
                    <div class="studio-group">
                        <div class="studio-group-head">
                            <span class="studio-group-label">Dress Shoes &amp; Matching Belt</span>
                            <span class="studio-selected-name" id="labelShoeColor">Patent Black</span>
                        </div>
                        <div class="studio-swatches">
                            <?php foreach ($shoeColors as $color): ?>
                                <button
                                    type="button"
                                    class="studio-swatch <?= $color['name'] === 'Patent Black' ? 'is-active' : '' ?>"
                                    data-control="shoeColor"
                                    data-name="<?= e($color['name']) ?>"
                                    data-hex="<?= e($color['hex']) ?>"
                                    data-sole="<?= e($color['sole']) ?>"
                                    data-highlight="<?= e($color['highlight']) ?>"
                                    title="<?= e($color['name']) ?>"
                                    aria-label="<?= e($color['name']) ?>">
                                    <span class="studio-swatch-dot" style="background: <?= e($color['hex']) ?>;"></span>
                                </button>
                            <?php endforeach; ?>
                            <?= $renderColorWheel('shoeColor', '#131418', 'Dress Shoes & Belt Colour') ?>
                        </div>
                    </div>

                    <div class="studio-group">
                        <div class="studio-group-head">
                            <span class="studio-group-label">Wristwatch Finish</span>
                            <span class="studio-selected-name" id="labelWatchStyle">Rose Gold / Black</span>
                        </div>
                        <div class="studio-swatch-cards">
                            <?php foreach ($watchStyles as $watch): ?>
                                <button
                                    type="button"
                                    class="studio-watch-btn <?= $watch['name'] === 'Rose Gold / Black' ? 'is-active' : '' ?>"
                                    data-control="watchStyle"
                                    data-name="<?= e($watch['name']) ?>"
                                    data-bezel="<?= e($watch['bezel']) ?>"
                                    data-dial="<?= e($watch['dial']) ?>"
                                    data-strap="<?= e($watch['strap']) ?>">
                                    <span
                                        class="studio-watch-preview <?= $watch['bezel'] === 'none' ? 'is-none' : '' ?>"
                                        style="<?= $watch['bezel'] !== 'none' ? 'border-color:' . e($watch['bezel']) . '; background:' . e($watch['dial']) . ';' : '' ?>"></span>
                                    <span><?= e($watch['name']) ?></span>
                                </button>
                            <?php endforeach; ?>
                        </div>
                    </div>
                </div>

                <!-- LIVE SUMMARY & BOOKING CTAS -->
                <div class="studio-action-box">
                    <div class="studio-summary-wrap">
                        <div class="studio-summary-head">
                            <span class="studio-summary-label">Atelier Specification Sheet</span>
                            <button type="button" class="studio-copy-btn" id="studioCopyBtn">Copy Look</button>
                        </div>
                        <p class="studio-summary-text" id="studioSummaryText">
                            Single-Breasted Danborg Crimson coat, Crisp White shirt, Obsidian Black waistcoat, Obsidian Black trousers, Onyx Black silk necktie, Crisp White pocket square, Patent Black shoes &amp; belt, Rose Gold / Black wristwatch.
                        </p>
                    </div>

                    <div class="studio-cta-row">
                        <a
                            href="#"
                            target="_blank"
                            rel="noopener noreferrer"
                            class="btn btn-outline btn-whatsapp btn-block"
                            id="studioWhatsappBtn">
                            <?= svg_icon('whatsapp', 'btn-icon') ?>
                            <span>Send Look to WhatsApp</span>
                        </a>
                        <a
                            href="contact.php"
                            class="btn btn-primary btn-block"
                            id="studioContactBtn">
                            <?= svg_icon('calendar', 'btn-icon') ?>
                            <span>Book Fitting for This Look</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</section>

<?php
$ctaConfig = [
    'eyebrow'      => 'From Screen to Atelier',
    'title'        => 'Want to Feel These Fabrics in Person?',
    'description'  => 'Visit our Piliyandala showroom to compare imported wool blends, silk ties, and hand-lasted dress shoes with our master tailors.',
    'primaryLabel' => 'Schedule Showroom Visit',
    'primaryHref'  => 'contact.php',
];
require __DIR__ . '/includes/cta.php';
require __DIR__ . '/includes/footer.php';
?>