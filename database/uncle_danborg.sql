-- Uncle Danborg Tailoring (Pvt) Ltd - Production MySQL Dump
-- Generated: 2026-12-08 14:59:24 (Asia/Colombo)

SET SQL_MODE = "NO_AUTO_VALUE_ON_ZERO";
SET NAMES utf8mb4;
SET FOREIGN_KEY_CHECKS = 0;

-- --------------------------------------------------------
-- Table structure for `admins`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `admins`;
CREATE TABLE `admins` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `username` varchar(80) NOT NULL,
  `email` varchar(160) NOT NULL,
  `password` varchar(255) NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `username` (`username`),
  UNIQUE KEY `email` (`email`)
) ENGINE=InnoDB AUTO_INCREMENT=2 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `admins` (`id`, `username`, `email`, `password`, `created_at`) VALUES
('1', 'admin', 'admin@uncledanborg.lk', '$2y$10$QorXO5H/Az1c3/HNm7MVYuRW1R0oGdlmyGXLzrTtsR16RWoccQm/.', '2026-12-02 10:49:19');

-- --------------------------------------------------------
-- Table structure for `blog_posts`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `blog_posts`;
CREATE TABLE `blog_posts` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `title` varchar(255) NOT NULL,
  `slug` varchar(255) NOT NULL,
  `category` varchar(100) NOT NULL,
  `category_slug` varchar(100) NOT NULL,
  `author_name` varchar(120) NOT NULL DEFAULT 'Uncle Danborg Atelier',
  `author_role` varchar(150) NOT NULL DEFAULT 'Tailoring & Styling Team',
  `read_time` varchar(50) NOT NULL DEFAULT '4 min read',
  `cover_image` varchar(255) NOT NULL DEFAULT 'assets/images/hero/hero-3.jpg',
  `excerpt` text NOT NULL,
  `content` longtext NOT NULL,
  `highlights` text DEFAULT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  UNIQUE KEY `slug` (`slug`),
  KEY `idx_blog_status` (`is_published`,`deleted_at`),
  KEY `idx_blog_category` (`category_slug`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `blog_posts` (`id`, `title`, `slug`, `category`, `category_slug`, `author_name`, `author_role`, `read_time`, `cover_image`, `excerpt`, `content`, `highlights`, `is_featured`, `is_published`, `deleted_at`, `created_at`, `updated_at`) VALUES
('1', 'How to Choose the Right Wedding Suit for Sri Lanka’s Climate', 'groom-wedding-suit-guide-sri-lanka', 'Tailoring Tips', 'tailoring', 'Uncle Danborg Atelier', 'Tailoring & Styling Team', '4 min read', 'uploads/blog/ud_blog_1796197910_540.webp', 'Discover breathable suiting fabrics, half-canvas structure, and sharp cuts that keep grooms comfortable from morning Poruwa to evening reception.', '<p>Sri Lankan weddings bring long hours, warm outdoor photography, and lively evening receptions. Selecting a fabric that breathes while holding a crisp silhouette is the foundation of looking composed all day.</p>\r\n<p>Lightweight tropical wool and fine wool-blend cloths resist creasing better than pure linen while staying far cooler than heavy synthetic weaves. Pair your cloth with a half-lined or breathable interior so air circulates naturally during ceremonies.</p>\r\n<p>At Uncle Danborg Tailoring in Piliyandala, our cutters balance structured shoulder lines with comfortable armhole depth—giving you full freedom to greet guests and dance without losing that sharp tailored drape.</p>', '[\"Choose lightweight tropical wool or wool-silk blends for airflow.\",\"Opt for breathable Bemberg or half-lined jacket interiors.\",\"Schedule your first measurement 3–4 weeks ahead of the big day.\"]', '1', '1', NULL, '2025-12-02 10:00:00', '2026-12-02 13:21:50'),
('2', 'Custom Tailoring vs. Suit Rental: Which Fits Your Occasion?', 'rent-vs-tailor-formal-wear', 'Rental Guide', 'rental', 'Uncle Danborg Styling', 'Tailoring & Styling Team', '3 min read', 'uploads/blog/ud_blog_1796197938_778.webp', 'Deciding between commissioning a bespoke three-piece suit or renting a luxury tuxedo? Here is how to pick the smartest option for your event.', '<p>Not every event calls for a brand-new custom commission—and not every wardrobe milestone should rely on a rental. Knowing when to tailor versus when to rent saves both time and budget.</p>\r\n<p>If you are the groom, a senior executive, or someone building a versatile wardrobe, bespoke tailoring is an investment you will wear for years across weddings, boardrooms, and celebrations.</p>\r\n<p>For black-tie dinners, homecoming guests, or coordinating four to six groomsmen on a tight timeline, our curated rental collection delivers freshly pressed tuxedos and dinner jackets adjusted to your measurements before pickup.</p>', '[\"Bespoke tailoring is ideal for grooms, executives, and repeat wear.\",\"Rentals shine for one-night galas, best men groups, and destination guests.\",\"Minor sleeve and trouser adjustments are included with every rental.\"]', '0', '1', NULL, '2025-11-26 10:00:00', '2026-12-02 13:22:18'),
('3', 'Mastering Ties, Pocket Squares & Belts for Evening Events', 'red-black-accessories-pairing', 'Style & Care', 'style', 'Uncle Danborg Styling', 'Tailoring & Styling Team', '3 min read', 'uploads/blog/ud_blog_1796197954_793.webp', 'Subtle crimson silk accents, full-grain black leather belts, and folded pocket squares transform a classic dark suit into a signature look.', '<p>The difference between a good suit and an unforgettable ensemble lies in the final ten percent: the tie weave, the fold of a pocket square, and a clean leather belt buckle.</p>\r\n<p>Instead of buying boxed tie-and-pocket-square sets with identical patterns, pair a textured crimson silk tie with a solid charcoal or crisp white linen pocket square edged in red.</p>\r\n<p>Always align your belt finish with your footwear—matte or polished black leather for midnight tuxedos and formal suits—and visit our Piliyandala accessory counter to test combinations against your jacket under natural light.</p>', '[\"Complement—never identically match—your tie and pocket square.\",\"Match belt leather finish directly with your dress shoes.\",\"Keep collar gaps tight with a clean Four-in-Hand or Half-Windsor knot.\"]', '0', '1', NULL, '2025-11-19 10:00:00', '2026-12-02 13:22:34'),
('4', '5 Fit Checks Every Gentleman Should Know Before Final Pickup', 'three-piece-suit-fit-checklist', 'Tailoring Tips', 'tailoring', 'Master Tailor Desk', 'Tailoring & Styling Team', '5 min read', 'uploads/blog/ud_blog_1796197963_687.webp', 'From collar hug and shoulder seam alignment to sleeve cuff reveal and trouser break, learn what defines true bespoke perfection.', '<p>Even the finest suiting cloth falls flat if proportions are slightly off. During your trial fitting, knowing five simple checkpoints helps you evaluate your garment like a seasoned tailor.</p>\r\n<p>First, inspect the shoulders and collar: the jacket collar should hug your shirt collar cleanly without bowing outward, and the shoulder seam should end right where your shoulder bone curves downward.</p>\r\n<p>Second, check your sleeve and trouser length while wearing your actual dress shoes. Showing about half an inch of shirt cuff and keeping a clean slight trouser break creates a tall, athletic line in every photograph.</p>', '[\"Collar should sit flush against your shirt with zero gap at the neck.\",\"Show roughly 1 cm of crisp shirt cuff below the jacket sleeve.\",\"Trousers look sharpest with a slight single break over dress shoes.\"]', '0', '1', NULL, '2025-11-12 10:00:00', '2026-12-02 13:22:43'),
('5', 'Coordinating Groom & Best Men Outfits Effortlessly', 'best-men-group-styling-tips', 'Wedding Style', 'wedding', 'Uncle Danborg Atelier', 'Tailoring & Styling Team', '4 min read', 'uploads/blog/ud_blog_1796197974_709.webp', 'How to let the groom stand out as the focal point while keeping groomsmen unified, tailored, and camera-ready.', '<p>Coordinating an entire wedding party can feel overwhelming when groomsmen have different heights, builds, and schedules. A unified color palette paired with subtle hierarchy makes the whole group look sharp.</p>\r\n<p>Let the groom stand out cleanly—for instance, wearing a three-piece bespoke tuxedo or shawl-lapel dinner jacket while best men wear coordinated two-piece charcoal or black suits with matching crimson ties.</p>\r\n<p>Bring your group into our Piliyandala showroom together or book staggered slots during our 7-day schedule so every jacket sleeve and trouser hem finishes cleanly on the same week.</p>', '[\"Distinguish the groom with a waistcoat, peak lapel, or bow tie.\",\"Book group measurements together at least 2–3 weeks early.\",\"Standardize shoe color and pocket square folds across the party.\"]', '0', '1', NULL, '2025-11-04 10:00:00', '2026-12-02 13:22:54'),
('6', 'How to Store and Press Your Suit Between Celebrations', 'caring-for-wool-suits-humid-weather', 'Style & Care', 'style', 'Master Tailor Desk', 'Tailoring & Styling Team', '3 min read', 'uploads/blog/ud_blog_1796197983_848.webp', 'Protect natural fibers from humidity, avoid shiny iron marks, and keep tailored lapels crisp year after year.', '<p>Tailored suits rarely wear out from wearing—they lose shape from poor hangers and over-frequent dry cleaning. A few simple habits preserve canvas structure and fabric sheen for years.</p>\r\n<p>After an event, brush your suit lightly with a soft garment brush and hang it on a wide-shouldered wooden hanger in an airy room for 24 hours so natural moisture evaporates before storage.</p>\r\n<p>Avoid pressing suit lapels flat with a hot home iron. Gentle steaming restores crispness without crushing the lapel roll—and whenever you need refreshing or minor restyling, drop by Uncle Danborg for professional care.</p>', '[\"Always hang jackets on wide contoured wooden hangers.\",\"Use gentle steam rather than direct dry-iron heat on wool.\",\"Air out suits for 24 hours before zipping inside breathable garment bags.\"]', '0', '1', NULL, '2025-10-25 10:00:00', '2026-12-02 13:23:03');

-- --------------------------------------------------------
-- Table structure for `contact_messages`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `contact_messages`;
CREATE TABLE `contact_messages` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `email` varchar(160) NOT NULL,
  `phone` varchar(40) NOT NULL,
  `mobile` varchar(40) DEFAULT NULL,
  `whatsapp` varchar(40) DEFAULT NULL,
  `service` varchar(120) NOT NULL DEFAULT 'General Inquiry',
  `subject` varchar(180) DEFAULT NULL,
  `message` text NOT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `deleted_at` timestamp NULL DEFAULT NULL,
  PRIMARY KEY (`id`),
  KEY `idx_contact_deleted` (`deleted_at`)
) ENGINE=InnoDB DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

-- --------------------------------------------------------
-- Table structure for `gallery_items`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `gallery_items`;
CREATE TABLE `gallery_items` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `section_type` enum('lookbook','highlight') NOT NULL DEFAULT 'lookbook',
  `category` varchar(60) NOT NULL DEFAULT 'tailoring',
  `label` varchar(100) NOT NULL,
  `title` varchar(200) NOT NULL,
  `caption` text NOT NULL,
  `cover_image` varchar(255) NOT NULL DEFAULT 'assets/images/hero/hero-3.jpg',
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_gallery_status` (`section_type`,`is_published`,`deleted_at`)
) ENGINE=InnoDB AUTO_INCREMENT=25 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `gallery_items` (`id`, `section_type`, `category`, `label`, `title`, `caption`, `cover_image`, `is_featured`, `is_published`, `deleted_at`, `created_at`, `updated_at`) VALUES
('12', 'highlight', 'highlight', 'Client Feature', 'Colombo Wedding Highlight: Elegant Beige Suit', 'A celebration of love and tailored elegance. The groom looks dapper in a custom-fit beige suit with a matching bow tie and a white rose boutonnière, perfectly complementing the bride’s intricately embroidered lace wedding gown. A truly timeless and sophisticated look crafted for their special day.', 'uploads/gallery/ud_gal_1796276532_3454.jpeg', '0', '1', NULL, '2026-12-03 11:12:12', NULL),
('13', 'highlight', 'highlight', 'Client Feature', 'Classic Black Tailored Wedding Suit', 'Timeless sophistication crafted for the big day. The groom stands sharp in a custom-tailored black suit paired with a crisp white dress shirt, black tie, white pocket square, and a fresh white rose boutonnière—a clean, structured silhouette designed for an unforgettable wedding celebration.', 'uploads/gallery/ud_gal_1796277209_1035.jpeg', '0', '1', NULL, '2026-12-03 11:23:29', NULL),
('14', 'highlight', 'highlight', 'Client Feature', 'Pristine White Traditional Groom Attire', 'Heritage elegance tailored to perfection. The groom wears a crisp, custom-fitted white Sri Lankan traditional jacket with clean side vents and structured shoulders, paired seamlessly with a matching white sarong—a refined, timeless ensemble crafted for a memorable wedding celebration.', 'uploads/gallery/ud_gal_1796277330_6262.jpeg', '0', '1', NULL, '2026-12-03 11:25:30', NULL),
('15', 'highlight', 'highlight', 'Client Feature', 'Bespoke Taupe Double-Breasted Wedding Suit', 'Modern tailoring with distinctive architectural detail. The groom wears a custom-fitted warm taupe double-breasted suit featuring a unique buttoned cross-lapel strap, peak lapels, and dark contrast buttons, styled with a crisp dress shirt, patterned dark tie, white pocket square, and a fresh white rose boutonnière.', 'uploads/gallery/ud_gal_1796277406_6951.jpeg', '0', '1', NULL, '2026-12-03 11:26:12', '2026-12-03 11:26:46'),
('16', 'highlight', 'highlight', 'Client Feature', 'Bespoke Taupe Double-Breasted Wedding Suit', 'Modern tailoring with distinctive architectural detail. The groom wears a custom-fitted warm taupe double-breasted suit featuring a unique buttoned cross-lapel strap, peak lapels, and dark contrast buttons, styled with a crisp dress shirt, patterned dark tie, white pocket square, and a fresh white rose boutonnière.', 'uploads/gallery/ud_gal_1796277452_6176.jpeg', '0', '1', NULL, '2026-12-03 11:27:32', NULL),
('17', 'lookbook', 'tailoring', 'Tailored Outfits', 'Bespoke Black & Silver Jacquard Bandhgala Suit', 'Statement formalwear tailored for a prestigious award night. Styled in an intricately patterned black and silver floral jacquard bandhgala jacket with a structured mandarin collar and matching fabric-covered buttons, paired with sharp black formal trousers for a distinguished red-carpet presence.', 'uploads/gallery/ud_gal_1796277564_2237.jpeg', '0', '1', NULL, '2026-12-03 11:29:24', '2026-12-03 11:37:39'),
('18', 'lookbook', 'tailoring', 'Tailored Outfits', 'Embroidered White Sri Lankan Traditional Jacket & Sarong', 'Refined cultural elegance tailored to perfection. Crafted from subtly textured white fabric with delicate tonal embroidery, this bespoke Sri Lankan traditional jacket features a crisp mandarin collar and neat front button detailing, paired with a matching bordered white sarong for a timeless, distinguished look', 'uploads/gallery/ud_gal_1796277725_6531.jpeg', '0', '1', NULL, '2026-12-03 11:32:05', NULL),
('19', 'lookbook', 'tailoring', 'Tailored Outfits', 'Embroidered Black Velvet Bandhgala Jacket', 'Intricate craftsmanship meets regal evening wear. Tailored from rich black velvet with detailed metallic silver and gold embroidery, ornate cuff borders, a structured mandarin collar, and vintage-style buttons—designed for a bold, distinguished statement.', 'uploads/gallery/ud_gal_1796277756_3228.jpeg', '0', '1', NULL, '2026-12-03 11:32:36', NULL),
('20', 'highlight', 'highlight', 'Client Feature', 'Pastel Sky-Blue Blazer & Crisp White Trousers', 'Effortless smart-casual tailoring for a pre-wedding shoot. Styled in a custom-fitted pastel sky-blue single-breasted blazer accented with a subtle lapel pin, paired with an open-collar crisp white dress shirt and tailored white trousers for a fresh, modern look.', 'uploads/gallery/ud_gal_1796277906_9079.jpeg', '0', '1', NULL, '2026-12-03 11:35:06', NULL),
('21', 'highlight', 'highlight', 'Client Feature', 'Ornate Black & Silver Jacquard Bandhgala Wedding Jacket', 'Regal craftsmanship tailored for a grand wedding celebration. The groom wears a bespoke black and silver floral jacquard bandhgala jacket featuring a structured mandarin collar and intricate brocade detailing, paired with classic black formal trousers for a sharp, distinguished look.', 'uploads/gallery/ud_gal_1796278033_1246.jpeg', '0', '1', NULL, '2026-12-03 11:37:14', NULL),
('22', 'highlight', 'highlight', 'Client Feature', 'Textured Black Jacquard Bandhgala Wedding Jacket', 'Refined evening elegance tailored for a grand wedding celebration. The groom wears a custom-fitted black jacquard bandhgala jacket featuring a subtle geometric weave texture and a structured mandarin collar—a sleek, modern statement piece crafted for a sharp, distinguished silhouette.', 'uploads/gallery/ud_gal_1796278171_4708.jpeg', '0', '1', NULL, '2026-12-03 11:39:31', NULL),
('23', 'highlight', 'highlight', 'Client Feature', 'Royal Maroon Velvet Kandyan Nilame Attire', 'Regal heritage craftsmanship for a traditional Sri Lankan wedding. The groom is dressed in a richly embroidered deep maroon velvet Kandyan Nilame jacket featuring intricate silver and gold motifs, paired with a layered gold-striped white tuppottiya, traditional headgear, ceremonial Kastane sword, and ornate gold accessories.', 'uploads/gallery/ud_gal_1796278497_7702.jpeg', '0', '1', NULL, '2026-12-03 11:44:57', NULL),
('24', 'highlight', 'highlight', 'Client Feature', 'Embroidered Ivory & Taupe Traditional Groom Jacket', 'Contemporary heritage tailoring crafted for a distinguished wedding look. The groom wears a custom-fitted ivory embroidered Sri Lankan traditional jacket featuring a unique contrast taupe front placket, decorative metallic buttons, and structured mandarin collar accents, paired seamlessly with a matching taupe sarong.', 'uploads/gallery/ud_gal_1796278586_4912.jpeg', '0', '1', NULL, '2026-12-03 11:46:26', NULL);

-- --------------------------------------------------------
-- Table structure for `gallery_images`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `gallery_images`;
CREATE TABLE `gallery_images` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `gallery_item_id` int(10) unsigned NOT NULL,
  `image_path` varchar(255) NOT NULL,
  `sort_order` int(10) unsigned NOT NULL DEFAULT 0,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_gallery_item` (`gallery_item_id`),
  CONSTRAINT `fk_gallery_images_item` FOREIGN KEY (`gallery_item_id`) REFERENCES `gallery_items` (`id`) ON DELETE CASCADE
) ENGINE=InnoDB AUTO_INCREMENT=6 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `gallery_images` (`id`, `gallery_item_id`, `image_path`, `sort_order`, `created_at`) VALUES
('1', '16', 'uploads/gallery/ud_gal_1796277452_1202.jpeg', '1', '2026-12-03 11:27:32'),
('2', '16', 'uploads/gallery/ud_gal_1796277452_8019.jpeg', '2', '2026-12-03 11:27:32'),
('3', '16', 'uploads/gallery/ud_gal_1796277452_1960.jpeg', '3', '2026-12-03 11:27:32'),
('4', '17', 'uploads/gallery/ud_gal_1796277564_4740.jpeg', '1', '2026-12-03 11:29:24'),
('5', '21', 'uploads/gallery/ud_gal_1796278034_8138.jpeg', '1', '2026-12-03 11:37:14');

-- --------------------------------------------------------
-- Table structure for `reviews`
-- --------------------------------------------------------

DROP TABLE IF EXISTS `reviews`;
CREATE TABLE `reviews` (
  `id` int(10) unsigned NOT NULL AUTO_INCREMENT,
  `name` varchar(120) NOT NULL,
  `occasion` varchar(120) NOT NULL,
  `service` varchar(120) NOT NULL,
  `rating` tinyint(3) unsigned NOT NULL DEFAULT 5,
  `photo` varchar(255) NOT NULL DEFAULT 'assets/images/customers/customer-1.jpg',
  `quote` text NOT NULL,
  `is_featured` tinyint(1) NOT NULL DEFAULT 0,
  `is_published` tinyint(1) NOT NULL DEFAULT 1,
  `deleted_at` timestamp NULL DEFAULT NULL,
  `created_at` timestamp NOT NULL DEFAULT current_timestamp(),
  `updated_at` timestamp NULL DEFAULT NULL ON UPDATE current_timestamp(),
  PRIMARY KEY (`id`),
  KEY `idx_reviews_status` (`is_published`,`deleted_at`)
) ENGINE=InnoDB AUTO_INCREMENT=7 DEFAULT CHARSET=utf8mb4 COLLATE=utf8mb4_unicode_ci;

INSERT INTO `reviews` (`id`, `name`, `occasion`, `service`, `rating`, `photo`, `quote`, `is_featured`, `is_published`, `deleted_at`, `created_at`, `updated_at`) VALUES
('1', 'Kasun & Dilani Perera', 'Colombo', 'Wedding Tuxedo', '5', 'assets/images/customers/customer-1.jpg', 'The fit on my wedding tuxedo was sharp from the first trial. Attention to shoulder drape and timely delivery made our big day effortless.', '1', '1', NULL, '2026-12-02 11:29:00', NULL),
('2', 'Roshan Jayawardena', 'Piliyandala', 'Custom 3-Piece Suit', '5', 'assets/images/gallery/tailored-suit.jpg', 'Clean stitching, quality suiting fabric, and honest advice on styling. Truly the 1st Selection for bespoke menswear.', '0', '1', NULL, '2026-12-02 11:29:00', NULL),
('3', 'Nadeesha Fernando', 'Maharagama', 'Evening Wear Rental', '5', 'assets/images/gallery/formal-dress.jpg', 'Rented an evening outfit at short notice—immaculate condition, tailored adjustments included, and warm, professional service.', '0', '1', NULL, '2026-12-02 11:29:00', NULL),
('4', 'Shehan Wickramasinghe', 'Moratuwa', 'Groom & Best Men', '5', 'assets/images/gallery/rental-suit.jpg', 'Outfitted myself and four groomsmen in matching dinner jackets. Every suit was pressed, sized accurately, and looked crisp in photos.', '0', '1', NULL, '2026-12-02 11:29:00', NULL),
('5', 'Dinesh Karunaratne', 'Mount Lavinia', 'Corporate Blazers', '5', 'assets/images/services/tailoring.webp', 'Had two office blazers and trousers tailored—breathable fabric, neat lining, and a structured cut that stays comfortable all day.', '0', '1', NULL, '2026-12-02 11:29:00', '2026-12-08 14:59:24');

SET FOREIGN_KEY_CHECKS = 1;
