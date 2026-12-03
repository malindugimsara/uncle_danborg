<?php

/**
 * Uncle Danborg Tailoring (Pvt) Ltd - Site Configuration & Shared Content
 *
 * Update contact email, team members, customer reviews, or gallery items here.
 * Replacing generated photos with real shop photos only requires swapping the
 * image files inside assets/images/ (or updating paths below).
 */

/**
 * Load key=value pairs from the project .env file into $_ENV / getenv (once).
 */
function load_env_file(string $path): void
{
    static $loaded = false;
    if ($loaded || !is_file($path) || !is_readable($path)) {
        return;
    }
    $loaded = true;

    $lines = file($path, FILE_IGNORE_NEW_LINES | FILE_SKIP_EMPTY_LINES);
    if ($lines === false) {
        return;
    }

    foreach ($lines as $line) {
        $trimmed = trim($line);
        if ($trimmed === '' || str_starts_with($trimmed, '#') || !str_contains($trimmed, '=')) {
            continue;
        }
        [$name, $value] = explode('=', $trimmed, 2);
        $name  = trim($name);
        $value = trim($value);
        if (
            strlen($value) >= 2 &&
            (($value[0] === '"' && $value[-1] === '"') || ($value[0] === "'" && $value[-1] === "'"))
        ) {
            $value = substr($value, 1, -1);
        }
        if ($name !== '' && !array_key_exists($name, $_ENV)) {
            $_ENV[$name]    = $value;
            $_SERVER[$name] = $value;
            putenv("$name=$value");
        }
    }
}

load_env_file(dirname(__DIR__) . '/.env');

/**
 * Read an environment variable with boolean string normalization and default fallback.
 */
function env(string $key, mixed $default = null): mixed
{
    $val = $_ENV[$key] ?? $_SERVER[$key] ?? getenv($key);
    if ($val === false || $val === null || $val === '') {
        return $default;
    }
    $lower = strtolower((string) $val);
    return match ($lower) {
        'true', '(true)'   => true,
        'false', '(false)' => false,
        'null', '(null)'   => null,
        default            => $val,
    };
}

/**
 * Shared category map for both public blog filtering and the CMS blog manager.
 */
function get_blog_categories(): array
{
    return [
        'tailoring' => 'Tailoring Tips',
        'rental'    => 'Rental Guide',
        'wedding'   => 'Wedding Style',
        'style'     => 'Style & Care',
    ];
}

/**
 * Shared gallery category map for public filtering and CMS gallery manager.
 */
function get_gallery_categories(): array
{
    return [
        'tailoring'   => 'Tailored Outfits',
        'rental'      => 'Clothes for Rent',
        'accessories' => 'Accessories',
        'highlight'   => 'Client Feature',
    ];
}

/**
 * Lazily obtain a shared PDO connection for public pages, returning null on failure
 * so static fallback content keeps rendering if MySQL is temporarily unavailable.
 */
function get_db_connection(): ?PDO
{
    static $pdo = null;
    static $attempted = false;

    if ($attempted) {
        return $pdo;
    }
    $attempted = true;

    $host   = (string) env('DB_HOST', 'localhost');
    $dbname = (string) env('DB_NAME', 'uncle_danborg');
    $user   = (string) env('DB_USER', 'root');
    $pass   = (string) env('DB_PASS', '');

    try {
        $pdo = new PDO(
            "mysql:host={$host};dbname={$dbname};charset=utf8mb4",
            $user,
            $pass,
            [
                PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
                PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
            ]
        );
    } catch (PDOException $e) {
        error_log('Uncle Danborg DB Connection Error: ' . $e->getMessage());
        $pdo = null;
    }

    return $pdo;
}

define('SITE_NAME', 'Uncle Danborg Tailoring (Pvt) Ltd');
define('BRAND_SHORT', 'Uncle Danborg');
define('BRAND_TAGLINE', 'Tailored Perfection, Every Time.');

// Verified business details (update anytime)
define('BUSINESS_ADDRESS', '140 Moratuwa - Piliyandala Rd, Piliyandala, Sri Lanka');
define('PHONE_PRIMARY', '+94 11 260 6360');
define('PHONE_SECONDARY', '+94 77 056 9675');
define('WHATSAPP_NUMBER', '94770569675');
define('BUSINESS_HOURS', 'Mon – Sun: 8:30 AM – 8:30 PM');

// TODO: Set your official business email address when ready to wire SMTP/mail()
define('CONTACT_EMAIL', 'info@uncledanborg.lk');
define('ENABLE_MAIL_DISPATCH', false);

// Official Social Media Links
define('SOCIAL_FACEBOOK', 'https://web.facebook.com/p/Uncle-Danborg-100090188502076/?_rdc=1&_rdr#');
define('SOCIAL_INSTAGRAM', 'https://www.instagram.com/uncle_danborg/');
define('SOCIAL_TIKTOK', 'https://www.tiktok.com/@uncledanborg/video/7648890560970837269');

// Google Maps Embed & Direct Links for Piliyandala location
define('GOOGLE_MAPS_EMBED', 'https://www.google.com/maps?q=140+Moratuwa+-+Piliyandala+Rd,+Piliyandala,+Sri+Lanka&output=embed');
define('GOOGLE_MAPS_LINK', 'https://maps.google.com/?q=140+Moratuwa+-+Piliyandala+Rd,+Piliyandala,+Sri+Lanka');

/**
 * Shared social media profiles used across header and footer.
 */
function get_social_links(): array
{
    return [
        ['icon' => 'facebook',  'label' => 'Facebook',  'url' => SOCIAL_FACEBOOK],
        ['icon' => 'instagram', 'label' => 'Instagram', 'url' => SOCIAL_INSTAGRAM],
        ['icon' => 'tiktok',    'label' => 'TikTok',    'url' => SOCIAL_TIKTOK],
    ];
}

/**
 * Helper to safely escape HTML output.
 */
function e(string $value): string
{
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}

/**
 * Reusable inline SVG icons so UI stays clean and icon-driven without heavy icon fonts.
 */
function svg_icon(string $name, string $class = 'icon'): string
{
    $icons = [
        'scissors' => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="6" cy="6" r="3"/><circle cx="6" cy="18" r="3"/><line x1="20" y1="4" x2="8.12" y2="15.88"/><line x1="14.47" y1="14.48" x2="20" y2="20"/><line x1="8.12" y1="8.12" x2="12" y2="12"/></svg>',
        'hanger'   => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 6a2 2 0 1 0-2-2c0 1.02.5 1.5 2 2v1.5"/><path d="M12 7.5 3.6 13.8A2 2 0 0 0 4.8 17h14.4a2 2 0 0 0 1.2-3.2L12 7.5Z"/></svg>',
        'tie'      => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="m9 3 3 3 3-3H9Z"/><path d="m10.5 6-1.5 11 3 4 3-4-1.5-11h-3Z"/></svg>',
        'ruler'    => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M21.3 15.3a2.4 2.4 0 0 1 0 3.4l-2.6 2.6a2.4 2.4 0 0 1-3.4 0L2.7 8.7a2.4 2.4 0 0 1 0-3.4l2.6-2.6a2.4 2.4 0 0 1 3.4 0Z"/><path d="m14.5 12.5 2-2"/><path d="m11.5 9.5 2-2"/><path d="m8.5 6.5 2-2"/><path d="m17.5 15.5 2-2"/></svg>',
        'sparkle'  => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="m12 3-1.9 5.8a2 2 0 0 1-1.3 1.3L3 12l5.8 1.9a2 2 0 0 1 1.3 1.3L12 21l1.9-5.8a2 2 0 0 1 1.3-1.3L21 12l-5.8-1.9a2 2 0 0 1-1.3-1.3L12 3Z"/></svg>',
        'check'    => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="20 6 9 17 4 12"/></svg>',
        'phone'    => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M22 16.92v3a2 2 0 0 1-2.18 2 19.79 19.79 0 0 1-8.63-3.07 19.5 19.5 0 0 1-6-6 19.79 19.79 0 0 1-3.07-8.67A2 2 0 0 1 4.11 2h3a2 2 0 0 1 2 1.72 12.84 12.84 0 0 0 .7 2.81 2 2 0 0 1-.45 2.11L8.09 9.91a16 16 0 0 0 6 6l1.27-1.27a2 2 0 0 1 2.11-.45 12.84 12.84 0 0 0 2.81.7A2 2 0 0 1 22 16.92Z"/></svg>',
        'mail'     => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="16" x="2" y="4" rx="2"/><path d="m22 7-8.97 5.7a1.94 1.94 0 0 1-2.06 0L2 7"/></svg>',
        'map-pin'  => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M20 10c0 6-8 12-8 12s-8-6-8-12a8 8 0 0 1 16 0Z"/><circle cx="12" cy="10" r="3"/></svg>',
        'clock'    => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><polyline points="12 6 12 12 16 14"/></svg>',
        'calendar' => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="18" height="18" x="3" y="4" rx="2" ry="2"/><line x1="16" y1="2" x2="16" y2="6"/><line x1="8" y1="2" x2="8" y2="6"/><line x1="3" y1="10" x2="21" y2="10"/></svg>',
        'arrow-right' => '<svg class="' . $class . ' icon-arrow" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><line x1="5" y1="12" x2="19" y2="12"/><polyline points="12 5 19 12 12 19"/></svg>',
        'arrow-up-right' => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><line x1="7" y1="17" x2="17" y2="7"/><polyline points="7 7 17 7 17 17"/></svg>',
        'star'     => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="currentColor"><polygon points="12 2 15.09 8.26 22 9.27 17 14.14 18.18 21.02 12 17.77 5.82 21.02 7 14.14 2 9.27 8.91 8.26 12 2"/></svg>',
        'target'   => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><circle cx="12" cy="12" r="10"/><circle cx="12" cy="12" r="6"/><circle cx="12" cy="12" r="2"/></svg>',
        'eye'      => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M2 12s3-7 10-7 10 7 10 7-3 7-10 7-10-7-10-7Z"/><circle cx="12" cy="12" r="3"/></svg>',
        'shield'   => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M12 22s8-4 8-10V5l-8-3-8 3v7c0 6 8 10 8 10Z"/><path d="m9 12 2 2 4-4"/></svg>',
        'users'    => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M16 21v-2a4 4 0 0 0-4-4H6a4 4 0 0 0-4 4v2"/><circle cx="9" cy="7" r="4"/><path d="M22 21v-2a4 4 0 0 0-3-3.87"/><path d="M16 3.13a4 4 0 0 1 0 7.75"/></svg>',
        'briefcase' => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="14" x="2" y="7" rx="2" ry="2"/><path d="M16 21V5a2 2 0 0 0-2-2h-4a2 2 0 0 0-2 2v16"/></svg>',
        'chevron-down' => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2" stroke-linecap="round" stroke-linejoin="round"><polyline points="6 9 12 15 18 9"/></svg>',
        'whatsapp' => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><path d="M21 11.5a8.38 8.38 0 0 1-.9 3.8 8.5 8.5 0 0 1-7.6 4.7 8.38 8.38 0 0 1-3.8-.9L3 21l1.9-5.7a8.38 8.38 0 0 1-.9-3.8 8.5 8.5 0 0 1 4.7-7.6 8.38 8.38 0 0 1 3.8-.9h.5a8.48 8.48 0 0 1 8 8v.5Z"/></svg>',
        'facebook' => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="currentColor"><path d="M14 13.5h2.5l1-4H14v-2c0-1.03 0-2 2-2h1.5V2.14c-.326-.043-1.557-.14-2.857-.14C11.928 2 10 3.657 10 6.7v2.8H7v4h3V22h4v-8.5Z"/></svg>',
        'instagram' => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="1.75" stroke-linecap="round" stroke-linejoin="round"><rect width="20" height="20" x="2" y="2" rx="5" ry="5"/><path d="M16 11.37A4 4 0 1 1 12.63 8 4 4 0 0 1 16 11.37Z"/><line x1="17.5" y1="6.5" x2="17.51" y2="6.5"/></svg>',
        'tiktok'   => '<svg class="' . $class . '" viewBox="0 0 24 24" fill="currentColor"><path d="M19.59 6.69a4.83 4.83 0 0 1-3.77-4.25V2h-3.45v13.67a2.89 2.89 0 0 1-2.88 2.5 2.89 2.89 0 0 1-2.89-2.89 2.89 2.89 0 0 1 2.89-2.89c.28 0 .54.04.79.1V9.01a6.27 6.27 0 0 0-.79-.05 6.34 6.34 0 0 0-6.34 6.34 6.34 6.34 0 0 0 6.34 6.34 6.34 6.34 0 0 0 6.34-6.34V8.75a8.18 8.18 0 0 0 4.76 1.52V6.82a4.84 4.84 0 0 1-1-.13Z"/></svg>',
    ];

    $svg = $icons[$name] ?? '';
    if ($svg !== '' && str_contains($class, 'btn-icon')) {
        return '<span class="btn-icon-box" aria-hidden="true">' . $svg . '</span>';
    }

    return $svg;
}

/**
 * Shared service summaries (used on Home & Services pages).
 */
function get_main_services(): array
{
    return [
        [
            'id'       => 'tailoring',
            'icon'     => 'scissors',
            'title'    => 'Tailoring',
            'subtitle' => 'Custom outfits & alterations',
            'summary'  => 'Precision-measured wedding suits, office blazers, traditional attire, and expert garment alterations crafted for an effortless fit.',
            'image'    => 'assets/images/services/tailoring.webp',
            'tags'     => ['Custom Suits', 'Blazers', 'Alterations'],
            'items'    => [
                'Bespoke 2-Piece & 3-Piece Wedding Suits',
                'Custom Blazers, Trousers & Formal Shirts',
                'Precision Garment Alterations & Restyling',
            ],
        ],
        [
            'id'       => 'rental',
            'icon'     => 'hanger',
            'title'    => 'Clothes Rental',
            'subtitle' => 'Formal, wedding, and party wear',
            'summary'  => 'Immaculately maintained tuxedos, wedding attire, and evening wear ready to rent for Sri Lankan celebrations and corporate galas.',
            'image'    => 'assets/images/services/rental.webp',
            'tags'     => ['Tuxedos', 'Wedding Wear', 'Party Outfits'],
            'items'    => [
                'Groom & Best Man Tuxedos and Formal Suits',
                'Wedding Dresses & Evening Party Wear',
                'Event & Corporate Gala Outfit Rentals',
            ],
        ],
        [
            'id'       => 'accessories',
            'icon'     => 'tie',
            'title'    => 'Clothes & Accessories for Sale',
            'subtitle' => 'Suits, dresses, ties, and more',
            'summary'  => 'Ready-to-wear suits, dresses, and refined finishing touches—silk ties, leather belts, bow ties, and pocket squares.',
            'image'    => 'assets/images/services/accessories.jpg',
            'tags'     => ['Suits & Dresses', 'Silk Ties', 'Leather Belts'],
            'items'    => [
                'Ready-to-Wear Tailored Suits & Dresses',
                'Silk Neckties, Bow Ties & Pocket Squares',
                'Genuine Leather Belts & Formal Accents',
            ],
        ],
    ];
}

/**
 * Default lookbook creations used for seeding and offline fallback.
 */
function get_default_gallery_items(): array
{
    return [
        [
            'category' => 'tailoring',
            'label'    => 'Tailored Outfits',
            'title'    => 'Midnight Black Bespoke Tuxedo',
            'caption'  => 'Custom-fitted wool tuxedo with satin peak lapels and crimson silk pocket square.',
            'image'    => 'assets/images/gallery/tailored-suit.jpg',
            'images'   => ['assets/images/gallery/tailored-suit.jpg'],
        ],
        [
            'category' => 'tailoring',
            'label'    => 'Tailored Outfits',
            'title'    => 'Master Atelier Fitting',
            'caption'  => 'Hand-measured shoulder structure and silhouette shaping at our Piliyandala studio.',
            'image'    => 'assets/images/services/tailoring.webp',
            'images'   => ['assets/images/services/tailoring.webp'],
        ],
        [
            'category' => 'tailoring',
            'label'    => 'Tailored Outfits',
            'title'    => 'Artisan Chalk & Cut',
            'caption'  => 'Every pattern drafted individually for balanced drape and all-day comfort.',
            'image'    => 'assets/images/hero/hero-3.jpg',
            'images'   => ['assets/images/hero/hero-3.jpg'],
        ],
        [
            'category' => 'rental',
            'label'    => 'Clothes for Rent',
            'title'    => 'Crimson & Black Dinner Jacket',
            'caption'  => 'Statement formal rental jacket tailored for receptions and black-tie evenings.',
            'image'    => 'assets/images/gallery/rental-suit.jpg',
            'images'   => ['assets/images/gallery/rental-suit.jpg'],
        ],
        [
            'category' => 'rental',
            'label'    => 'Clothes for Rent',
            'title'    => 'Evening Gown Collection',
            'caption'  => 'Deep crimson and black formal wear available for weddings and special occasions.',
            'image'    => 'assets/images/gallery/formal-dress.jpg',
            'images'   => ['assets/images/gallery/formal-dress.jpg'],
        ],
        [
            'category' => 'rental',
            'label'    => 'Clothes for Rent',
            'title'    => 'Curated Wedding Rack',
            'caption'  => 'Freshly pressed tuxedos, blazers, and gowns sized and adjusted before pickup.',
            'image'    => 'assets/images/services/rental.webp',
            'images'   => ['assets/images/services/rental.webp'],
        ],
        [
            'category' => 'accessories',
            'label'    => 'Accessories',
            'title'    => 'Signature Red & Black Essentials',
            'caption'  => 'Silk neckties, bow ties, pocket squares, and full-grain leather dress belts.',
            'image'    => 'assets/images/services/accessories.jpg',
            'images'   => ['assets/images/services/accessories.jpg'],
        ],
        [
            'category' => 'accessories',
            'label'    => 'Accessories',
            'title'    => 'Showroom Suit & Tie Pairings',
            'caption'  => 'Complete ready-to-wear ensembles paired with coordinated accessories in-store.',
            'image'    => 'assets/images/hero/hero-2.jpg',
            'images'   => ['assets/images/hero/hero-2.jpg'],
        ],
    ];
}

/**
 * Default customer highlights used for seeding and offline fallback.
 */
function get_default_customer_highlights(): array
{
    return [
        [
            'category' => 'highlight',
            'label'    => 'Client Feature',
            'title'    => 'Wedding Reception Elegance',
            'caption'  => 'Custom black tuxedo tailored for a Colombo wedding celebration (shared with permission).',
            'image'    => 'assets/images/customers/customer-1.jpg',
            'images'   => ['assets/images/customers/customer-1.jpg'],
        ],
        [
            'category' => 'highlight',
            'label'    => 'Client Feature',
            'title'    => 'Evening Groom Portrait',
            'caption'  => 'Midnight-black bespoke suit paired with a crimson pocket square.',
            'image'    => 'assets/images/gallery/tailored-suit.jpg',
            'images'   => ['assets/images/gallery/tailored-suit.jpg'],
        ],
        [
            'category' => 'highlight',
            'label'    => 'Client Feature',
            'title'    => 'Signature Red & Black Gown',
            'caption'  => 'Tailored formal evening attire styled for a grand Sri Lankan gala.',
            'image'    => 'assets/images/gallery/formal-dress.jpg',
            'images'   => ['assets/images/gallery/formal-dress.jpg'],
        ],
    ];
}

/**
 * Portfolio & Gallery items fetched from MySQL with multi-image event support.
 */
function get_gallery_items(string $sectionType = 'lookbook'): array
{
    $pdo = get_db_connection();
    if ($pdo !== null) {
        try {
            $stmt = $pdo->prepare(
                "SELECT id, section_type, category, label, title, caption, cover_image, is_featured
                 FROM gallery_items
                 WHERE section_type = :section AND is_published = 1 AND deleted_at IS NULL
                 ORDER BY is_featured DESC, id ASC"
            );
            $stmt->execute([':section' => $sectionType]);
            $rows = $stmt->fetchAll();

            $extraMap = [];
            if (!empty($rows)) {
                $ids = array_map(static fn(array $r): int => (int) $r['id'], $rows);
                $placeholders = implode(',', array_fill(0, count($ids), '?'));
                $imgStmt = $pdo->prepare(
                    "SELECT gallery_item_id, image_path
                     FROM gallery_images
                     WHERE gallery_item_id IN ($placeholders)
                     ORDER BY sort_order ASC, id ASC"
                );
                $imgStmt->execute($ids);
                foreach ($imgStmt->fetchAll() as $imgRow) {
                    $gid = (int) $imgRow['gallery_item_id'];
                    $extraMap[$gid][] = ltrim((string) $imgRow['image_path'], '/');
                }
            }

            return array_map(static function (array $row) use ($extraMap): array {
                $gid   = (int) $row['id'];
                $cover = ltrim((string) ($row['cover_image'] ?? 'assets/images/hero/hero-3.jpg'), '/');
                $allImages = array_values(array_unique(array_merge([$cover], $extraMap[$gid] ?? [])));

                return [
                    'id'          => $gid,
                    'category'    => (string) ($row['category'] ?? 'tailoring'),
                    'label'       => (string) ($row['label'] ?? 'Tailored Outfits'),
                    'title'       => (string) ($row['title'] ?? ''),
                    'caption'     => (string) ($row['caption'] ?? ''),
                    'image'       => $cover,
                    'images'      => $allImages,
                    'is_featured' => !empty($row['is_featured']),
                ];
            }, $rows);
        } catch (PDOException $e) {
            error_log('Uncle Danborg get_gallery_items Error: ' . $e->getMessage());
        }
    }

    return $sectionType === 'highlight' ? get_default_customer_highlights() : get_default_gallery_items();
}

/**
 * Default editorial articles used for initial database seeding and offline fallback.
 */
function get_default_blog_posts(): array
{
    return [
        [
            'slug'         => 'groom-wedding-suit-guide-sri-lanka',
            'category'     => 'tailoring',
            'categoryName' => 'Tailoring Tips',
            'dateDay'      => '02',
            'dateMonth'    => 'DEC',
            'readTime'     => '4 min read',
            'author'       => 'Uncle Danborg Atelier',
            'title'        => 'How to Choose the Right Wedding Suit for Sri Lanka’s Climate',
            'excerpt'      => 'Discover breathable suiting fabrics, half-canvas structure, and sharp cuts that keep grooms comfortable from morning Poruwa to evening reception.',
            'image'        => 'assets/images/hero/hero-1.jpg',
            'highlights'   => [
                'Choose lightweight tropical wool or wool-silk blends for airflow.',
                'Opt for breathable Bemberg or half-lined jacket interiors.',
                'Schedule your first measurement 3–4 weeks ahead of the big day.',
            ],
            'content'      => [
                'Sri Lankan weddings bring long hours, warm outdoor photography, and lively evening receptions. Selecting a fabric that breathes while holding a crisp silhouette is the foundation of looking composed all day.',
                'Lightweight tropical wool and fine wool-blend cloths resist creasing better than pure linen while staying far cooler than heavy synthetic weaves. Pair your cloth with a half-lined or breathable interior so air circulates naturally during ceremonies.',
                'At Uncle Danborg Tailoring in Piliyandala, our cutters balance structured shoulder lines with comfortable armhole depth—giving you full freedom to greet guests and dance without losing that sharp tailored drape.',
            ],
        ],
        [
            'slug'         => 'rent-vs-tailor-formal-wear',
            'category'     => 'rental',
            'categoryName' => 'Rental Guide',
            'dateDay'      => '26',
            'dateMonth'    => 'NOV',
            'readTime'     => '3 min read',
            'author'       => 'Uncle Danborg Styling',
            'title'        => 'Custom Tailoring vs. Suit Rental: Which Fits Your Occasion?',
            'excerpt'      => 'Deciding between commissioning a bespoke three-piece suit or renting a luxury tuxedo? Here is how to pick the smartest option for your event.',
            'image'        => 'assets/images/services/rental.webp',
            'highlights'   => [
                'Bespoke tailoring is ideal for grooms, executives, and repeat wear.',
                'Rentals shine for one-night galas, best men groups, and destination guests.',
                'Minor sleeve and trouser adjustments are included with every rental.',
            ],
            'content'      => [
                'Not every event calls for a brand-new custom commission—and not every wardrobe milestone should rely on a rental. Knowing when to tailor versus when to rent saves both time and budget.',
                'If you are the groom, a senior executive, or someone building a versatile wardrobe, bespoke tailoring is an investment you will wear for years across weddings, boardrooms, and celebrations.',
                'For black-tie dinners, homecoming guests, or coordinating four to six groomsmen on a tight timeline, our curated rental collection delivers freshly pressed tuxedos and dinner jackets adjusted to your measurements before pickup.',
            ],
        ],
        [
            'slug'         => 'red-black-accessories-pairing',
            'category'     => 'style',
            'categoryName' => 'Style & Care',
            'dateDay'      => '19',
            'dateMonth'    => 'NOV',
            'readTime'     => '3 min read',
            'author'       => 'Uncle Danborg Styling',
            'title'        => 'Mastering Ties, Pocket Squares & Belts for Evening Events',
            'excerpt'      => 'Subtle crimson silk accents, full-grain black leather belts, and folded pocket squares transform a classic dark suit into a signature look.',
            'image'        => 'assets/images/services/accessories.jpg',
            'highlights'   => [
                'Complement—never identically match—your tie and pocket square.',
                'Match belt leather finish directly with your dress shoes.',
                'Keep collar gaps tight with a clean Four-in-Hand or Half-Windsor knot.',
            ],
            'content'      => [
                'The difference between a good suit and an unforgettable ensemble lies in the final ten percent: the tie weave, the fold of a pocket square, and a clean leather belt buckle.',
                'Instead of buying boxed tie-and-pocket-square sets with identical patterns, pair a textured crimson silk tie with a solid charcoal or crisp white linen pocket square edged in red.',
                'Always align your belt finish with your footwear—matte or polished black leather for midnight tuxedos and formal suits—and visit our Piliyandala accessory counter to test combinations against your jacket under natural light.',
            ],
        ],
        [
            'slug'         => 'three-piece-suit-fit-checklist',
            'category'     => 'tailoring',
            'categoryName' => 'Tailoring Tips',
            'dateDay'      => '12',
            'dateMonth'    => 'NOV',
            'readTime'     => '5 min read',
            'author'       => 'Master Tailor Desk',
            'title'        => '5 Fit Checks Every Gentleman Should Know Before Final Pickup',
            'excerpt'      => 'From collar hug and shoulder seam alignment to sleeve cuff reveal and trouser break, learn what defines true bespoke perfection.',
            'image'        => 'assets/images/services/tailoring.webp',
            'highlights'   => [
                'Collar should sit flush against your shirt with zero gap at the neck.',
                'Show roughly 1 cm of crisp shirt cuff below the jacket sleeve.',
                'Trousers look sharpest with a slight single break over dress shoes.',
            ],
            'content'      => [
                'Even the finest suiting cloth falls flat if proportions are slightly off. During your trial fitting, knowing five simple checkpoints helps you evaluate your garment like a seasoned tailor.',
                'First, inspect the shoulders and collar: the jacket collar should hug your shirt collar cleanly without bowing outward, and the shoulder seam should end right where your shoulder bone curves downward.',
                'Second, check your sleeve and trouser length while wearing your actual dress shoes. Showing about half an inch of shirt cuff and keeping a clean slight trouser break creates a tall, athletic line in every photograph.',
            ],
        ],
        [
            'slug'         => 'best-men-group-styling-tips',
            'category'     => 'wedding',
            'categoryName' => 'Wedding Style',
            'dateDay'      => '04',
            'dateMonth'    => 'NOV',
            'readTime'     => '4 min read',
            'author'       => 'Uncle Danborg Atelier',
            'title'        => 'Coordinating Groom & Best Men Outfits Effortlessly',
            'excerpt'      => 'How to let the groom stand out as the focal point while keeping groomsmen unified, tailored, and camera-ready.',
            'image'        => 'assets/images/customers/customer-1.jpg',
            'highlights'   => [
                'Distinguish the groom with a waistcoat, peak lapel, or bow tie.',
                'Book group measurements together at least 2–3 weeks early.',
                'Standardize shoe color and pocket square folds across the party.',
            ],
            'content'      => [
                'Coordinating an entire wedding party can feel overwhelming when groomsmen have different heights, builds, and schedules. A unified color palette paired with subtle hierarchy makes the whole group look sharp.',
                'Let the groom stand out cleanly—for instance, wearing a three-piece bespoke tuxedo or shawl-lapel dinner jacket while best men wear coordinated two-piece charcoal or black suits with matching crimson ties.',
                'Bring your group into our Piliyandala showroom together or book staggered slots during our 7-day schedule so every jacket sleeve and trouser hem finishes cleanly on the same week.',
            ],
        ],
        [
            'slug'         => 'caring-for-wool-suits-humid-weather',
            'category'     => 'style',
            'categoryName' => 'Style & Care',
            'dateDay'      => '25',
            'dateMonth'    => 'OCT',
            'readTime'     => '3 min read',
            'author'       => 'Master Tailor Desk',
            'title'        => 'How to Store and Press Your Suit Between Celebrations',
            'excerpt'      => 'Protect natural fibers from humidity, avoid shiny iron marks, and keep tailored lapels crisp year after year.',
            'image'        => 'assets/images/hero/hero-3.jpg',
            'highlights'   => [
                'Always hang jackets on wide contoured wooden hangers.',
                'Use gentle steam rather than direct dry-iron heat on wool.',
                'Air out suits for 24 hours before zipping inside breathable garment bags.',
            ],
            'content'      => [
                'Tailored suits rarely wear out from wearing—they lose shape from poor hangers and over-frequent dry cleaning. A few simple habits preserve canvas structure and fabric sheen for years.',
                'After an event, brush your suit lightly with a soft garment brush and hang it on a wide-shouldered wooden hanger in an airy room for 24 hours so natural moisture evaporates before storage.',
                'Avoid pressing suit lapels flat with a hot home iron. Gentle steaming restores crispness without crushing the lapel roll—and whenever you need refreshing or minor restyling, drop by Uncle Danborg for professional care.',
            ],
        ],
    ];
}

/**
 * Normalize a blog_posts database row into the template shape used by blog.php & post.php.
 */
function format_blog_row(array $row): array
{
    $timestamp = !empty($row['created_at']) ? strtotime((string) $row['created_at']) : time();
    if ($timestamp === false) {
        $timestamp = time();
    }

    $highlights = [];
    if (!empty($row['highlights'])) {
        $decoded = json_decode((string) $row['highlights'], true);
        if (is_array($decoded)) {
            $highlights = array_values(array_filter(array_map('trim', $decoded), fn(string $v): bool => $v !== ''));
        } else {
            $lines = preg_split('/\r\n|\r|\n/', (string) $row['highlights']) ?: [];
            $highlights = array_values(array_filter(array_map('trim', $lines), fn(string $v): bool => $v !== ''));
        }
    }

    $rawContent = trim((string) ($row['content'] ?? ''));
    $hasHtml    = $rawContent !== '' && preg_match('/<\s*(p|h[1-6]|ul|ol|li|div|br|strong|em|blockquote)\b/i', $rawContent) === 1;

    return [
        'id'           => (int) ($row['id'] ?? 0),
        'slug'         => (string) ($row['slug'] ?? ''),
        'category'     => (string) ($row['category_slug'] ?? 'tailoring'),
        'categoryName' => (string) ($row['category'] ?? 'Tailoring Tips'),
        'dateDay'      => date('d', $timestamp),
        'dateMonth'    => strtoupper(date('M', $timestamp)),
        'readTime'     => (string) ($row['read_time'] ?? '4 min read'),
        'author'       => (string) ($row['author_name'] ?? 'Uncle Danborg Atelier'),
        'authorRole'   => (string) ($row['author_role'] ?? 'Master Tailoring Team'),
        'title'        => (string) ($row['title'] ?? ''),
        'excerpt'      => (string) ($row['excerpt'] ?? ''),
        'image'        => ltrim((string) ($row['cover_image'] ?? 'assets/images/hero/hero-3.jpg'), '/'),
        'highlights'   => $highlights,
        'contentHtml'  => $hasHtml ? $rawContent : '',
        'content'      => $hasHtml ? [] : (preg_split('/\R{2,}/', $rawContent) ?: ($rawContent !== '' ? [$rawContent] : [])),
        'isFeatured'   => !empty($row['is_featured']),
    ];
}

/**
 * Tailoring & Style Journal articles fetched from MySQL (with safe static fallback).
 */
function get_blog_posts(): array
{
    $pdo = get_db_connection();
    if ($pdo !== null) {
        try {
            $stmt = $pdo->query(
                "SELECT id, title, slug, category, category_slug, author_name, author_role, read_time, cover_image, excerpt, content, highlights, is_featured, created_at
                 FROM blog_posts
                 WHERE is_published = 1 AND deleted_at IS NULL
                 ORDER BY is_featured DESC, created_at DESC, id DESC"
            );
            $rows = $stmt->fetchAll();
            return array_map('format_blog_row', $rows);
        } catch (PDOException $e) {
            error_log('Uncle Danborg get_blog_posts Error: ' . $e->getMessage());
        }
    }

    return get_default_blog_posts();
}

/**
 * Sanitize Summernote HTML output for public blog rendering (allows rich typography while blocking scripts/handlers).
 */
function sanitize_blog_html(string $html): string
{
    $allowed = '<p><br><b><strong><i><em><u><s><ul><ol><li><h2><h3><h4><h5><h6><blockquote><a><img><hr><table><thead><tbody><tr><th><td><span><div>';
    $clean   = strip_tags($html, $allowed);
    $clean   = preg_replace('/\s+on[a-z]+\s*=\s*(?:"[^"]*"|\'[^\']*\'|[^\s>]+)/i', '', $clean) ?? $clean;
    $clean   = preg_replace('/\s+(href|src)\s*=\s*(["\'])\s*javascript:[^"\']*\2/i', ' $1="#"', $clean) ?? $clean;
    return $clean;
}

/**
 * Look up a single published blog post by slug.
 */
function get_blog_post(string $slug): ?array
{
    $pdo = get_db_connection();
    if ($pdo !== null) {
        try {
            $stmt = $pdo->prepare(
                "SELECT id, title, slug, category, category_slug, author_name, author_role, read_time, cover_image, excerpt, content, highlights, is_featured, created_at
                 FROM blog_posts
                 WHERE slug = :slug AND is_published = 1 AND deleted_at IS NULL
                 LIMIT 1"
            );
            $stmt->execute([':slug' => $slug]);
            $row = $stmt->fetch();
            return $row ? format_blog_row($row) : null;
        } catch (PDOException $e) {
            error_log('Uncle Danborg get_blog_post Error: ' . $e->getMessage());
        }
    }

    foreach (get_default_blog_posts() as $post) {
        if ($post['slug'] === $slug) {
            return $post;
        }
    }
    return null;
}

/**
 * Default client reviews used for database seeding and offline fallback.
 */
function get_default_reviews(): array
{
    return [
        [
            'name'     => 'Kasun & Dilani Perera',
            'occasion' => 'Colombo',
            'service'  => 'Wedding Tuxedo',
            'rating'   => 5,
            'photo'    => 'assets/images/customers/customer-1.jpg',
            'quote'    => 'The fit on my wedding tuxedo was sharp from the first trial. Attention to shoulder drape and timely delivery made our big day effortless.',
        ],
        [
            'name'     => 'Roshan Jayawardena',
            'occasion' => 'Piliyandala',
            'service'  => 'Custom 3-Piece Suit',
            'rating'   => 5,
            'photo'    => 'assets/images/gallery/tailored-suit.jpg',
            'quote'    => 'Clean stitching, quality suiting fabric, and honest advice on styling. Truly the 1st Selection for bespoke menswear.',
        ],
        [
            'name'     => 'Nadeesha Fernando',
            'occasion' => 'Maharagama',
            'service'  => 'Evening Wear Rental',
            'rating'   => 5,
            'photo'    => 'assets/images/gallery/formal-dress.jpg',
            'quote'    => 'Rented an evening outfit at short notice—immaculate condition, tailored adjustments included, and warm, professional service.',
        ],
        [
            'name'     => 'Shehan Wickramasinghe',
            'occasion' => 'Moratuwa',
            'service'  => 'Groom & Best Men',
            'rating'   => 5,
            'photo'    => 'assets/images/gallery/rental-suit.jpg',
            'quote'    => 'Outfitted myself and four groomsmen in matching dinner jackets. Every suit was pressed, sized accurately, and looked crisp in photos.',
        ],
        [
            'name'     => 'Dinesh Karunaratne',
            'occasion' => 'Mount Lavinia',
            'service'  => 'Corporate Blazers',
            'rating'   => 5,
            'photo'    => 'assets/images/services/tailoring.webp',
            'quote'    => 'Had two office blazers and trousers tailored—breathable fabric, neat lining, and a structured cut that stays comfortable all day.',
        ],
    ];
}

/**
 * Fetch published customer reviews from MySQL (with static fallback if DB unavailable).
 */
function get_customer_reviews(): array
{
    $pdo = get_db_connection();
    if ($pdo !== null) {
        try {
            $stmt = $pdo->query(
                "SELECT id, name, occasion, service, rating, photo, quote, is_featured, created_at
                 FROM reviews
                 WHERE is_published = 1 AND deleted_at IS NULL
                 ORDER BY is_featured DESC, id ASC"
            );
            $rows = $stmt->fetchAll();
            return array_map(static function (array $row): array {
                return [
                    'id'          => (int) ($row['id'] ?? 0),
                    'name'        => (string) ($row['name'] ?? ''),
                    'occasion'    => (string) ($row['occasion'] ?? ''),
                    'service'     => (string) ($row['service'] ?? 'Custom Tailoring'),
                    'rating'      => max(1, min(5, (int) ($row['rating'] ?? 5))),
                    'photo'       => ltrim((string) ($row['photo'] ?? 'assets/images/customers/customer-1.jpg'), '/'),
                    'quote'       => (string) ($row['quote'] ?? ''),
                    'is_featured' => !empty($row['is_featured']),
                ];
            }, $rows);
        } catch (PDOException $e) {
            error_log('Uncle Danborg get_customer_reviews Error: ' . $e->getMessage());
        }
    }

    return get_default_reviews();
}
