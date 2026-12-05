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

$presets = [
    [
        'label'       => 'Uncle Danborg Crimson',
        'coatStyle'   => 'single',
        'coatColor'   => 'Danborg Crimson',
        'shirtColor'  => 'Crisp White',
        'trouserColor'=> 'Obsidian Black',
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
        'trouserColor'=> 'Matching Coat',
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
        'trouserColor'=> 'Matching Coat',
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
        'trouserColor'=> 'Matching Coat',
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
        'trouserColor'=> 'Matching Coat',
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
        'trouserColor'=> 'Matching Coat',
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
            data-presets="<?= e(json_encode($presets, JSON_UNESCAPED_SLASHES | JSON_UNESCAPED_UNICODE)) ?>"
        >
            <!-- LEFT: LIVE LAYERED TAILOR MANNEQUIN -->
            <div class="studio-stage-card">
                <div class="studio-stage-header">
                    <div>
                        <span class="studio-stage-kicker">Bespoke Look Preview</span>
                        <h2 class="studio-stage-title" id="studioCurrentPresetLabel">Uncle Danborg Crimson</h2>
                    </div>
                    <div class="studio-stage-tools">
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
                    <svg
                        id="suitMannequinSvg"
                        class="studio-mannequin-svg"
                        viewBox="0 0 420 760"
                        role="img"
                        aria-label="Live interactive tailored suit mannequin preview"
                    >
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
                                <stop offset="0%" stop-color="#ffffff" stop-opacity="0.22" />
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
                        </defs>

                        <!-- Floor & Mannequin Stand -->
                        <ellipse cx="210" cy="726" rx="135" ry="18" fill="url(#stageShadowGrad)" />
                        <rect x="206" y="455" width="8" height="252" rx="3" fill="url(#metalStandGrad)" opacity="0.55" />
                        <ellipse cx="210" cy="712" rx="58" ry="8" fill="#18191e" stroke="#484d58" stroke-width="1.5" />

                        <!-- Dress Shoes (Layer 1) -->
                        <g id="svgShoesGroup">
                            <!-- Left Shoe -->
                            <path id="svgShoeLeft" d="M138 666 L184 666 L185 696 C185 707 154 712 126 708 C115 706 114 696 124 686 Z" fill="#131418" />
                            <path id="svgShoeSoleLeft" d="M117 703 C128 711 162 712 185 704 L185 710 C162 717 126 716 117 708 Z" fill="#050507" />
                            <path id="svgShoeSheenLeft" d="M126 690 C138 684 156 684 168 688" fill="none" stroke="#3b3f4b" stroke-width="2" stroke-linecap="round" opacity="0.65" />

                            <!-- Right Shoe -->
                            <path id="svgShoeRight" d="M236 666 L282 666 L296 686 C306 696 305 706 294 708 C266 712 235 707 235 696 Z" fill="#131418" />
                            <path id="svgShoeSoleRight" d="M235 704 C258 712 292 711 303 703 L303 708 C294 716 258 717 235 710 Z" fill="#050507" />
                            <path id="svgShoeSheenRight" d="M252 688 C264 684 282 684 294 690" fill="none" stroke="#3b3f4b" stroke-width="2" stroke-linecap="round" opacity="0.65" />
                        </g>

                        <!-- Trousers (Layer 2) -->
                        <g id="svgTrousersGroup">
                            <path id="svgTrouserLeft" d="M138 358 L210 358 L206 472 L187 678 L137 676 L133 470 Z" fill="#141519" />
                            <path id="svgTrouserRight" d="M210 358 L282 358 L287 470 L283 676 L233 678 L214 472 Z" fill="#141519" />
                            <!-- Shading & Press Creases -->
                            <path d="M138 358 L210 358 L206 472 L187 678 L137 676 L133 470 Z" fill="url(#suitDepthGrad)" pointer-events="none" />
                            <path d="M210 358 L282 358 L287 470 L283 676 L233 678 L214 472 Z" fill="url(#suitDepthGrad)" pointer-events="none" />
                            <line x1="163" y1="395" x2="162" y2="672" stroke="#ffffff" stroke-opacity="0.09" stroke-width="1.3" />
                            <line x1="257" y1="395" x2="258" y2="672" stroke="#ffffff" stroke-opacity="0.09" stroke-width="1.3" />
                            <line x1="137" y1="673" x2="187" y2="675" stroke="#000000" stroke-opacity="0.35" stroke-width="2" />
                            <line x1="233" y1="675" x2="283" y2="673" stroke="#000000" stroke-opacity="0.35" stroke-width="2" />
                        </g>

                        <!-- Leather Belt & Buckle (Layer 3) -->
                        <g id="svgBeltGroup">
                            <rect id="svgBeltStrap" x="137" y="346" width="146" height="16" rx="2" fill="#131418" stroke="#000000" stroke-opacity="0.35" />
                            <rect id="svgBeltLoopL" x="163" y="345" width="7" height="18" rx="1.5" fill="#1c1d23" />
                            <rect id="svgBeltLoopR" x="250" y="345" width="7" height="18" rx="1.5" fill="#1c1d23" />
                            <rect id="svgBeltBuckle" x="197" y="344" width="26" height="20" rx="3" fill="none" stroke="#c9cdd6" stroke-width="3" />
                            <line id="svgBeltProng" x1="210" y1="354" x2="221" y2="354" stroke="#c9cdd6" stroke-width="2.2" />
                        </g>

                        <!-- Tailor's Mannequin Neck Finial & Shoulders (Layer 4) -->
                        <g id="svgDummyNeckGroup">
                            <!-- Brass Finial Cap -->
                            <ellipse cx="210" cy="40" rx="22" ry="6" fill="#9c7b43" />
                            <path d="M188 40 L188 54 C188 59 232 59 232 54 L232 40 Z" fill="#6f5327" />
                            <ellipse cx="210" cy="40" rx="14" ry="4" fill="#cfb076" />
                            <!-- Linen Mannequin Neck -->
                            <path d="M182 54 L238 54 L245 106 L175 106 Z" fill="#c9bfa9" />
                            <path d="M182 54 L238 54 L245 106 L175 106 Z" fill="url(#suitDepthGrad)" />
                        </g>

                        <!-- Shirt Body, Collar & Visible Cuffs (Layer 5) -->
                        <g id="svgShirtGroup">
                            <path id="svgShirtBody" d="M174 96 L246 96 L258 348 L162 348 Z" fill="#f8f9fb" />
                            <!-- Shirt Placket & Micro Buttons -->
                            <line x1="210" y1="126" x2="210" y2="346" stroke="#000000" stroke-opacity="0.12" stroke-width="1.5" />
                            <circle cx="210" cy="148" r="2.2" fill="#d1d5de" />
                            <circle cx="210" cy="184" r="2.2" fill="#d1d5de" />
                            <circle cx="210" cy="220" r="2.2" fill="#d1d5de" />
                            <circle cx="210" cy="256" r="2.2" fill="#d1d5de" />
                            <!-- Shirt Collar Leaves -->
                            <path id="svgShirtCollarL" d="M181 95 L209 116 L186 135 L168 112 Z" fill="#f8f9fb" stroke="#000000" stroke-opacity="0.15" />
                            <path id="svgShirtCollarR" d="M239 95 L211 116 L234 135 L252 112 Z" fill="#f8f9fb" stroke="#000000" stroke-opacity="0.15" />
                            <!-- Shirt Cuffs peeking from sleeves -->
                            <path id="svgCuffLeft" d="M84 374 L117 379 L115 397 L82 392 Z" fill="#f8f9fb" stroke="#000000" stroke-opacity="0.14" />
                            <path id="svgCuffRight" d="M303 379 L336 374 L338 392 L305 397 Z" fill="#f8f9fb" stroke="#000000" stroke-opacity="0.14" />
                        </g>

                        <!-- Wristwatch on Viewer-Right / Left Wrist Cuff (Layer 6) -->
                        <g id="svgWatchGroup">
                            <rect id="svgWatchStrap" x="303" y="381" width="35" height="9" rx="2" transform="rotate(-7 320 385)" fill="#1a1817" />
                            <circle id="svgWatchBezel" cx="321" cy="385" r="10.5" fill="#d19a78" stroke="#000000" stroke-opacity="0.35" stroke-width="1" />
                            <circle id="svgWatchDial" cx="321" cy="385" r="7.5" fill="#14151a" />
                            <line x1="321" y1="385" x2="321" y2="380" stroke="#ffffff" stroke-opacity="0.85" stroke-width="1.2" stroke-linecap="round" />
                            <line x1="321" y1="385" x2="325" y2="386" stroke="#ffffff" stroke-opacity="0.85" stroke-width="1.1" stroke-linecap="round" />
                        </g>

                        <!-- Neckwear (Layer 7: Silk Necktie or Bow Tie) -->
                        <g id="svgNecktieGroup">
                            <path id="svgTieKnot" d="M202 114 L218 114 L215 130 L205 130 Z" fill="#b91c2b" />
                            <path id="svgTieBlade" d="M205 130 L215 130 L220 282 L210 296 L200 282 Z" fill="#b91c2b" />
                            <path d="M205 130 L210 130 L210 296 L200 282 Z" fill="#000000" fill-opacity="0.16" />
                            <line x1="204" y1="127" x2="216" y2="127" stroke="#000000" stroke-opacity="0.22" stroke-width="1" />
                        </g>

                        <g id="svgBowtieGroup" style="display: none;">
                            <path id="svgBowLeft" d="M206 116 L181 106 C177 113 177 123 181 128 L206 120 Z" fill="#16171c" />
                            <path id="svgBowRight" d="M214 116 L239 106 C243 113 243 123 239 128 L214 120 Z" fill="#16171c" />
                            <rect id="svgBowKnot" x="204" y="112" width="12" height="12" rx="3" fill="#16171c" stroke="#ffffff" stroke-opacity="0.18" stroke-width="0.8" />
                        </g>

                        <!-- Waistcoat / 3-Piece Vest (Layer 8) -->
                        <g id="svgWaistcoatGroup">
                            <path
                                id="svgWaistcoatBody"
                                d="M161 124 L182 115 L210 202 L238 115 L259 124 L268 352 L219 352 L210 335 L201 352 L152 352 Z"
                                fill="#17181d"
                            />
                            <path d="M161 124 L182 115 L210 202 L238 115 L259 124 L268 352 L219 352 L210 335 L201 352 L152 352 Z" fill="url(#suitDepthGrad)" />
                            <line x1="210" y1="202" x2="210" y2="335" stroke="#000000" stroke-opacity="0.35" stroke-width="1.5" />
                            <circle cx="210" cy="222" r="3" fill="#2d3039" stroke="#ffffff" stroke-opacity="0.22" />
                            <circle cx="210" cy="250" r="3" fill="#2d3039" stroke="#ffffff" stroke-opacity="0.22" />
                            <circle cx="210" cy="278" r="3" fill="#2d3039" stroke="#ffffff" stroke-opacity="0.22" />
                            <circle cx="210" cy="306" r="3" fill="#2d3039" stroke="#ffffff" stroke-opacity="0.22" />
                        </g>

                        <!-- Bespoke Coat / Jacket (Layer 9) -->
                        <g id="svgCoatGroup">
                            <!-- Outer Sleeves -->
                            <path id="svgSleeveLeft" d="M114 128 C96 144 82 252 80 374 L120 381 L138 228 Z" fill="#7c1722" />
                            <path id="svgSleeveRight" d="M306 128 C324 144 338 252 340 374 L300 381 L282 228 Z" fill="#7c1722" />
                            <path d="M114 128 C96 144 82 252 80 374 L120 381 L138 228 Z" fill="url(#suitDepthGrad)" pointer-events="none" />
                            <path d="M306 128 C324 144 338 252 340 374 L300 381 L282 228 Z" fill="url(#suitDepthGrad)" pointer-events="none" />

                            <!-- Coat Torso Panels (Single-Breasted / Tuxedo Base) -->
                            <path id="svgCoatLeft" d="M114 128 C132 110 158 100 176 98 L210 245 L210 426 L186 436 L121 428 L135 224 Z" fill="#7c1722" />
                            <path id="svgCoatRight" d="M306 128 C288 110 262 100 244 98 L210 245 L210 426 L234 436 L299 428 L285 224 Z" fill="#7c1722" />

                            <!-- Double-Breasted Overlap Front (Toggled only in double-breasted mode) -->
                            <path id="svgCoatOverlap" d="M188 210 L238 210 L244 434 L188 434 Z" fill="#7c1722" style="display: none;" />

                            <!-- Shading Overlays & Fine Wool Texture -->
                            <path d="M114 128 C132 110 158 100 176 98 L210 245 L210 426 L186 436 L121 428 L135 224 Z" fill="url(#suitFabricWeave)" pointer-events="none" />
                            <path d="M306 128 C288 110 262 100 244 98 L210 245 L210 426 L234 436 L299 428 L285 224 Z" fill="url(#suitFabricWeave)" pointer-events="none" />
                            <path d="M114 128 C132 110 158 100 176 98 L210 245 L210 426 L186 436 L121 428 L135 224 Z" fill="url(#suitDepthGrad)" pointer-events="none" />
                            <path d="M306 128 C288 110 262 100 244 98 L210 245 L210 426 L234 436 L299 428 L285 224 Z" fill="url(#suitDepthGrad)" pointer-events="none" />

                            <!-- Tailored Waist Darts & Kissing Sleeve Cuff Buttons -->
                            <line x1="158" y1="215" x2="155" y2="314" stroke="#000000" stroke-opacity="0.18" stroke-width="1.2" />
                            <line x1="262" y1="215" x2="265" y2="314" stroke="#000000" stroke-opacity="0.18" stroke-width="1.2" />
                            <circle cx="88" cy="346" r="2.1" fill="#18191e" stroke="#ffffff" stroke-opacity="0.22" />
                            <circle cx="87" cy="355" r="2.1" fill="#18191e" stroke="#ffffff" stroke-opacity="0.22" />
                            <circle cx="86" cy="364" r="2.1" fill="#18191e" stroke="#ffffff" stroke-opacity="0.22" />
                            <circle cx="332" cy="346" r="2.1" fill="#18191e" stroke="#ffffff" stroke-opacity="0.22" />
                            <circle cx="333" cy="355" r="2.1" fill="#18191e" stroke="#ffffff" stroke-opacity="0.22" />
                            <circle cx="334" cy="364" r="2.1" fill="#18191e" stroke="#ffffff" stroke-opacity="0.22" />

                            <!-- Coat Lapels (Notch vs Peak Satin) -->
                            <path id="svgLapelLeft" d="M176 98 L149 144 L166 154 L154 166 L210 245 L186 112 Z" fill="#911c29" />
                            <path id="svgLapelRight" d="M244 98 L271 144 L254 154 L266 166 L210 245 L234 112 Z" fill="#911c29" />
                            <path id="svgLapelSatinOverlay" d="" fill="url(#satinLapelSheen)" style="display: none;" pointer-events="none" />

                            <!-- Breast Welt Pocket & Lower Flap Pockets -->
                            <path d="M241 196 L276 202 L274 209 L239 203 Z" fill="#000000" fill-opacity="0.28" />
                            <path d="M137 318 L184 323 L183 331 L136 326 Z" fill="#000000" fill-opacity="0.24" />
                            <path d="M236 323 L283 318 L284 326 L237 331 Z" fill="#000000" fill-opacity="0.24" />

                            <!-- Coat Center Vent & Stitch Line -->
                            <line x1="210" y1="245" x2="210" y2="426" stroke="#000000" stroke-opacity="0.3" stroke-width="1.6" />

                            <!-- Pocket Square (Layer 10 inside Coat Welt Pocket) -->
                            <path id="svgPocketSquare" d="M244 196 L252 178 L263 187 L271 180 L274 201 Z" fill="#f8f9fb" stroke="#000000" stroke-opacity="0.14" stroke-width="0.8" />

                            <!-- Jacket Buttons per Cut -->
                            <g id="svgCoatButtonsSingle">
                                <circle cx="204" cy="256" r="4.5" fill="#18191e" stroke="#ffffff" stroke-opacity="0.26" />
                                <circle cx="204" cy="306" r="4.5" fill="#18191e" stroke="#ffffff" stroke-opacity="0.26" />
                            </g>
                            <g id="svgCoatButtonsTux" style="display: none;">
                                <circle cx="204" cy="264" r="5" fill="#111216" stroke="#ffffff" stroke-opacity="0.3" />
                            </g>
                            <g id="svgCoatButtonsDouble" style="display: none;">
                                <circle cx="188" cy="236" r="4.2" fill="#18191e" stroke="#ffffff" stroke-opacity="0.28" />
                                <circle cx="232" cy="236" r="4.2" fill="#18191e" stroke="#ffffff" stroke-opacity="0.28" />
                                <circle cx="188" cy="280" r="4.2" fill="#18191e" stroke="#ffffff" stroke-opacity="0.28" />
                                <circle cx="232" cy="280" r="4.2" fill="#18191e" stroke="#ffffff" stroke-opacity="0.28" />
                                <circle cx="188" cy="324" r="4.2" fill="#18191e" stroke="#ffffff" stroke-opacity="0.28" />
                                <circle cx="232" cy="324" r="4.2" fill="#18191e" stroke="#ffffff" stroke-opacity="0.28" />
                            </g>
                        </g>
                    </svg>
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
                                data-preset-index="<?= $index ?>"
                            >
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
                                    data-label="<?= e($style['name']) ?>"
                                >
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
                                            <circle cx="14.5" cy="18" r="0.8" fill="currentColor" /><circle cx="21.5" cy="18" r="0.8" fill="currentColor" />
                                            <circle cx="14.5" cy="23" r="0.8" fill="currentColor" /><circle cx="21.5" cy="23" r="0.8" fill="currentColor" />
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
                                    aria-label="<?= e($color['name']) ?>"
                                >
                                    <span class="studio-swatch-dot" style="background: <?= e($color['hex']) ?>;"></span>
                                </button>
                            <?php endforeach; ?>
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
                                    aria-label="<?= e($color['name']) ?>"
                                >
                                    <span class="studio-swatch-dot" style="background: <?= e($color['hex']) ?>;"></span>
                                </button>
                            <?php endforeach; ?>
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
                                        aria-label="<?= e($color['name']) ?>"
                                    >
                                        <span
                                            class="studio-swatch-dot <?= $color['hex'] === 'match' ? 'is-match' : '' ?>"
                                            style="<?= $color['hex'] !== 'match' ? 'background:' . e($color['hex']) . ';' : '' ?>"
                                        ></span>
                                    </button>
                                <?php endforeach; ?>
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
                                    aria-label="<?= e($color['name']) ?>"
                                >
                                    <span
                                        class="studio-swatch-dot <?= $color['hex'] === 'match' ? 'is-match' : '' ?>"
                                        style="<?= $color['hex'] !== 'match' ? 'background:' . e($color['hex']) . ';' : '' ?>"
                                    ></span>
                                </button>
                            <?php endforeach; ?>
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
                                    data-label="<?= e($style['name']) ?>"
                                >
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
                                    aria-label="<?= e($color['name']) ?>"
                                >
                                    <span class="studio-swatch-dot" style="background: <?= e($color['hex']) ?>;"></span>
                                </button>
                            <?php endforeach; ?>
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
                                    aria-label="<?= e($color['name']) ?>"
                                >
                                    <span
                                        class="studio-swatch-dot <?= $color['hex'] === 'none' ? 'is-none' : '' ?>"
                                        style="<?= $color['hex'] !== 'none' ? 'background:' . e($color['hex']) . ';' : '' ?>"
                                    ></span>
                                </button>
                            <?php endforeach; ?>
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
                                    aria-label="<?= e($color['name']) ?>"
                                >
                                    <span class="studio-swatch-dot" style="background: <?= e($color['hex']) ?>;"></span>
                                </button>
                            <?php endforeach; ?>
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
                                    data-strap="<?= e($watch['strap']) ?>"
                                >
                                    <span
                                        class="studio-watch-preview <?= $watch['bezel'] === 'none' ? 'is-none' : '' ?>"
                                        style="<?= $watch['bezel'] !== 'none' ? 'border-color:' . e($watch['bezel']) . '; background:' . e($watch['dial']) . ';' : '' ?>"
                                    ></span>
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
                            id="studioWhatsappBtn"
                        >
                            <?= svg_icon('whatsapp', 'btn-icon') ?>
                            <span>Send Look to WhatsApp</span>
                        </a>
                        <a
                            href="contact.php"
                            class="btn btn-primary btn-block"
                            id="studioContactBtn"
                        >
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
