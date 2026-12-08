<?php
session_start();

$pageMeta = [
    'title'       => 'Contact Uncle Danborg Tailoring | Book Your Service Today',
    'description' => 'Get in touch with Uncle Danborg Tailoring (Pvt) Ltd for tailoring services, clothes rental, and accessories. Reach us via phone, email, or our convenient contact form.',
    'keywords'    => 'contact Uncle Danborg, book tailoring, inquire clothes rental, email tailor, tailoring appointment, rent clothes inquiry, tailoring services contact',
    'active'      => 'contact',
];
require_once __DIR__ . '/includes/config.php';

if (empty($_SESSION['csrf_token'])) {
    $_SESSION['csrf_token'] = bin2hex(random_bytes(24));
}

$formState = [
    'name'    => '',
    'email'   => '',
    'phone'   => '',
    'message' => '',
];
$errors = [];
$successMessage = '';

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'GET' && !empty($_GET['look'])) {
    $lookSummary = trim((string) $_GET['look']);
    if ($lookSummary !== '') {
        if (function_exists('mb_substr')) {
            $lookSummary = mb_substr($lookSummary, 0, 900);
        } else {
            $lookSummary = substr($lookSummary, 0, 900);
        }
        $formState['message'] = "Hello Uncle Danborg, I would like to book a fitting / inquire about this Suit Studio look:\n" . $lookSummary;
    }
}

if (($_SERVER['REQUEST_METHOD'] ?? 'GET') === 'POST') {
    $postedToken = $_POST['csrf_token'] ?? '';
    if (!hash_equals($_SESSION['csrf_token'], $postedToken)) {
        $errors[] = 'Your session expired. Please refresh the page and submit again.';
    } else {
        $formState['name']    = trim((string) ($_POST['name'] ?? ''));
        $formState['email']   = trim((string) ($_POST['email'] ?? ''));
        $formState['phone']   = trim((string) ($_POST['phone'] ?? ''));
        $formState['message'] = trim((string) ($_POST['message'] ?? ''));

        if ($formState['name'] === '') {
            $errors[] = 'Please enter your name.';
        }
        if ($formState['email'] === '' || !filter_var($formState['email'], FILTER_VALIDATE_EMAIL)) {
            $errors[] = 'Please enter a valid email address.';
        }
        if ($formState['phone'] === '') {
            $errors[] = 'Please enter your phone number.';
        }
        if ($formState['message'] === '') {
            $errors[] = 'Please enter your message or appointment inquiry.';
        }

        if (empty($errors)) {
            $pdo = get_db_connection();
            if ($pdo !== null) {
                try {
                    $stmt = $pdo->prepare(
                        "INSERT INTO contact_messages (name, email, phone, mobile, service, subject, message)
                         VALUES (:name, :email, :phone, :mobile, :service, :subject, :message)"
                    );
                    $stmt->execute([
                        ':name'    => $formState['name'],
                        ':email'   => $formState['email'],
                        ':phone'   => $formState['phone'],
                        ':mobile'  => $formState['phone'],
                        ':service' => 'Tailoring / Rental Inquiry',
                        ':subject' => 'Website Inquiry - ' . $formState['name'],
                        ':message' => $formState['message'],
                    ]);
                } catch (PDOException $e) {
                    error_log('Uncle Danborg contact insert error: ' . $e->getMessage());
                }
            }

            // Email sending can be enabled in .env (ENABLE_MAIL_DISPATCH=true)
            if (ENABLE_MAIL_DISPATCH) {
                $safeName  = preg_replace('/[\r\n]+/', ' ', $formState['name']);
                $safeEmail = preg_replace('/[\r\n]+/', '', $formState['email']);
                $subject   = 'New Website Inquiry - ' . $safeName;
                $body      = "Name: {$formState['name']}\nEmail: {$formState['email']}\nPhone: {$formState['phone']}\n\nMessage:\n{$formState['message']}";
                $headers   = "From: noreply@uncledanborg.lk\r\nReply-To: {$safeEmail}\r\nContent-Type: text/plain; charset=UTF-8";
                @mail(CONTACT_EMAIL, $subject, $body, $headers);
            }

            $successMessage = 'Thank you, ' . e($formState['name']) . '! Your inquiry has been received. For immediate assistance, feel free to call us on ' . e(PHONE_PRIMARY) . '.';
            $formState = ['name' => '', 'email' => '', 'phone' => '', 'message' => ''];
        }
    }
}

require_once __DIR__ . '/includes/header.php';

$bannerConfig = [
    'breadcrumb'  => 'Contact Us',
    'eyebrow'     => 'Get In Touch',
    'title'       => 'Contact Uncle Danborg',
    'description' => 'Book a fitting, check rental availability, or visit our Piliyandala showroom—open seven days a week.',
    'bgImage'     => 'assets/images/hero/hero-1.jpg',
];
require __DIR__ . '/includes/page-banner.php';
?>

<!-- Contact Form & Direct Contact Info Section -->
<section class="section-pad">
    <div class="container contact-grid">
        <div class="contact-card reveal">
            <div class="contact-card-head">
                <span class="eyebrow">Send an Inquiry</span>
                <h2 class="section-title">Book Your Service</h2>
            </div>

            <?php if ($successMessage !== ''): ?>
                <div class="alert alert-success" role="status"><?= $successMessage ?></div>
            <?php endif; ?>

            <?php if (!empty($errors)): ?>
                <div class="alert alert-error" role="alert">
                    <?php foreach ($errors as $err): ?>
                        <div>&bull; <?= e($err) ?></div>
                    <?php endforeach; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="contact.php" novalidate>
                <input type="hidden" name="csrf_token" value="<?= e($_SESSION['csrf_token']) ?>">

                <div class="form-group">
                    <label for="name" class="form-label">Name *</label>
                    <input type="text" id="name" name="name" class="form-control"
                           placeholder="Your full name"
                           value="<?= e($formState['name']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="email" class="form-label">Email *</label>
                    <input type="email" id="email" name="email" class="form-control"
                           placeholder="you@example.com"
                           value="<?= e($formState['email']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="phone" class="form-label">Phone Number *</label>
                    <input type="tel" id="phone" name="phone" class="form-control"
                           placeholder="+94 77 123 4567"
                           value="<?= e($formState['phone']) ?>" required>
                </div>

                <div class="form-group">
                    <label for="message" class="form-label">Message *</label>
                    <textarea id="message" name="message" class="form-control"
                              placeholder="Tell us about your tailoring, rental, or accessory requirements and preferred date..."
                              required><?= e($formState['message']) ?></textarea>
                </div>

                <button type="submit" class="btn btn-primary btn-lg btn-block">
                    <?= svg_icon('mail', 'btn-icon') ?>
                    <span>Send Inquiry</span>
                </button>
            </form>
        </div>

        <div class="reveal">
            <div class="direct-head">
                <div>
                    <span class="eyebrow">Direct Contact</span>
                    <h2 class="section-title">Visit or Call Us</h2>
                </div>
                <div class="footer-status-pill" style="margin-top: 0;">
                    <span class="status-dot" aria-hidden="true"></span>
                    <span>Open Daily &bull; 8:30 AM – 8:30 PM</span>
                </div>
            </div>

            <div class="direct-info-list">
                <div class="direct-info-item">
                    <div class="icon-badge"><?= svg_icon('phone', 'icon') ?></div>
                    <div>
                        <h4>Phone</h4>
                        <p>
                            <a href="tel:<?= e(preg_replace('/\s+/', '', PHONE_PRIMARY)) ?>"><?= e(PHONE_PRIMARY) ?></a><br>
                            <a href="tel:<?= e(preg_replace('/\s+/', '', PHONE_SECONDARY)) ?>"><?= e(PHONE_SECONDARY) ?></a>
                        </p>
                    </div>
                </div>

                <div class="direct-info-item">
                    <div class="icon-badge"><?= svg_icon('mail', 'icon') ?></div>
                    <div>
                        <h4>Email</h4>
                        <p><a href="mailto:<?= e(CONTACT_EMAIL) ?>"><?= e(CONTACT_EMAIL) ?></a></p>
                    </div>
                </div>

                <div class="direct-info-item">
                    <div class="icon-badge"><?= svg_icon('map-pin', 'icon') ?></div>
                    <div>
                        <h4>Physical Address</h4>
                        <p><?= e(BUSINESS_ADDRESS) ?></p>
                    </div>
                </div>

                <div class="direct-info-item">
                    <div class="icon-badge"><?= svg_icon('clock', 'icon') ?></div>
                    <div>
                        <h4>Business Hours</h4>
                        <p><?= e(BUSINESS_HOURS) ?></p>
                    </div>
                </div>
            </div>

            <!-- #1: WhatsApp Quick Inquiry Box -->
            <div class="whatsapp-box">
                <div class="whatsapp-box-info">
                    <strong>Quick WhatsApp Consultation</strong>
                    <span>Share suit reference photos, measurements, or rental dates directly.</span>
                </div>
                <a href="https://wa.me/<?= e(WHATSAPP_NUMBER) ?>?text=<?= rawurlencode('Hello Uncle Danborg, I would like to inquire about tailoring or clothes rental.') ?>"
                   target="_blank"
                   rel="noopener noreferrer"
                   class="btn btn-outline btn-whatsapp btn-block">
                    <?= svg_icon('whatsapp', 'btn-icon') ?>
                    <span>Chat on WhatsApp</span>
                </a>
            </div>
        </div>
    </div>
</section>

<!-- Embedded Google Map & Showroom Visit Strip (#3) -->
<section class="section-pad section-alt" id="map">
    <div class="container reveal">
        <div class="map-header">
            <div>
                <span class="eyebrow">Find Our Showroom</span>
                <h2 class="section-title">Visit Us in Piliyandala</h2>
                <p class="section-subtitle"><?= e(BUSINESS_ADDRESS) ?></p>
            </div>
            <a href="<?= e(GOOGLE_MAPS_LINK) ?>"
               target="_blank"
               rel="noopener noreferrer"
               class="btn btn-primary btn-sm">
                <?= svg_icon('map-pin', 'btn-icon') ?>
                <span>Open in Google Maps</span>
            </a>
        </div>

        <div class="visit-strip">
            <div class="visit-item">
                <div class="icon-badge"><?= svg_icon('map-pin', 'icon') ?></div>
                <div>
                    <h3>Main Road Access</h3>
                    <p>Located directly along Moratuwa – Piliyandala Road for easy arrival.</p>
                </div>
            </div>
            <div class="visit-item">
                <div class="icon-badge"><?= svg_icon('calendar', 'icon') ?></div>
                <div>
                    <h3>Walk-Ins &amp; Bookings</h3>
                    <p>Drop in for quick rentals or book a private groom fitting session.</p>
                </div>
            </div>
            <div class="visit-item">
                <div class="icon-badge"><?= svg_icon('clock', 'icon') ?></div>
                <div>
                    <h3>Open 7 Days Weekly</h3>
                    <p>Available Monday to Sunday from 8:30 AM until 8:30 PM.</p>
                </div>
            </div>
        </div>

        <div class="showroom-map-grid">
            <article class="showroom-photo-card"
                     data-lightbox
                     data-src="assets/images/about/piliyandala-showroom.webp"
                     data-label="Showroom Exterior"
                     data-title="Uncle Danborg Piliyandala Showroom"
                     data-caption="<?= e(BUSINESS_ADDRESS) ?> — Open Daily 8:30 AM – 8:30 PM">
                <img src="assets/images/about/piliyandala-showroom.webp"
                     alt="Uncle Danborg Tailoring (Pvt) Ltd Piliyandala Showroom Night Exterior"
                     class="showroom-photo">
                <div class="showroom-photo-badge">
                    <?= svg_icon('map-pin', 'icon') ?>
                    <span>Piliyandala Showroom &bull; View Exterior</span>
                </div>
            </article>

            <div class="map-wrap">
                <iframe
                    class="map-frame"
                    title="Uncle Danborg Tailoring Location on Google Maps"
                    src="<?= e(GOOGLE_MAPS_EMBED) ?>"
                    loading="lazy"
                    referrerpolicy="no-referrer-when-downgrade"
                    allowfullscreen>
                </iframe>
            </div>
        </div>
    </div>
</section>

<!-- Contact & Booking FAQ Section -->
<?php
$faqConfig = [
    'id'       => 'faq',
    'eyebrow'  => 'Booking & Showroom Help',
    'title'    => 'Visiting & Inquiry FAQs',
    'subtitle' => 'Helpful answers before you submit an inquiry, book a measurement session, or visit our showroom.',
    'altBg'    => false,
    'items'    => [
        [
            'q' => 'Do I need an appointment before visiting the showroom?',
            'a' => 'Walk-ins are welcome every day between 8:30 AM and 8:30 PM. For wedding suits or group rental fittings, messaging us in advance guarantees dedicated time with our lead cutter.',
        ],
        [
            'q' => 'How quickly do you reply to contact form or WhatsApp inquiries?',
            'a' => 'WhatsApp messages and phone calls are answered directly during showroom hours (8:30 AM – 8:30 PM daily), and form inquiries are reviewed within the same business day.',
        ],
        [
            'q' => 'What should I bring for a custom suit measurement session?',
            'a' => 'Simply bring any style reference photos you like and, if possible, the dress shoes you plan to wear so we can measure the exact trouser break.',
        ],
        [
            'q' => 'How do clothes rental pickups and returns work?',
            'a' => 'Your rented suit or formal outfit is steam-pressed and adjusted to your fit before pickup, and can be returned directly to our Piliyandala showroom after your event.',
        ],
    ],
];
require __DIR__ . '/includes/faq.php';
?>

<!-- CTA Section -->
<?php
$ctaConfig = [
    'eyebrow'      => 'Instant Assistance',
    'title'        => 'Prefer to Speak With Us Directly?',
    'description'  => 'Our showroom team is available every day from 8:30 AM to 8:30 PM to answer sizing, rental, and booking questions.',
    'primaryLabel' => 'Call Us Now!',
    'primaryHref'  => 'tel:' . preg_replace('/\s+/', '', PHONE_PRIMARY),
    'primaryIcon'  => 'phone',
    'showPhone'    => false,
];
require __DIR__ . '/includes/cta.php';
?>

<?php require_once __DIR__ . '/includes/footer.php'; ?>
