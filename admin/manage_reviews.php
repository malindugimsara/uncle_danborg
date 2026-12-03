<?php
session_start();
require_once '../db.php';

// Security check
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    header("Location: login.php");
    exit;
}

$msg = '';
if (isset($_GET['msg'])) {
    $alerts = [
        'added'             => ['success', 'bi-check-circle-fill', 'Customer review added successfully!'],
        'updated'           => ['success', 'bi-check-circle-fill', 'Customer review updated successfully!'],
        'published'         => ['success', 'bi-eye-fill', 'Review published live on the website!'],
        'unhidden'          => ['success', 'bi-eye-fill', 'Review published live on the website!'],
        'unpublished'       => ['info', 'bi-eye-slash-fill', 'Review hidden from public view!'],
        'hidden'            => ['info', 'bi-eye-slash-fill', 'Review hidden from public view!'],
        'deleted'           => ['danger', 'bi-trash3-fill', 'Review removed from website and list!'],
    ];
    if (isset($alerts[$_GET['msg']])) {
        [$type, $icon, $text] = $alerts[$_GET['msg']];
        $msg = "<div class='alert alert-{$type} alert-dismissible fade show border-0 shadow-sm'><i class='bi {$icon} me-2'></i>{$text}<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }
}

// 1. Toggle Publish / Hide Status (supports AJAX + regular redirect)
if (isset($_GET['toggle_publish']) && isset($_GET['id'])) {
    $id        = (int) $_GET['id'];
    $status    = (int) $_GET['toggle_publish'];
    $newStatus = ($status === 1) ? 0 : 1;

    $stmt = $conn->prepare("UPDATE reviews SET is_published = ? WHERE id = ?");
    $stmt->execute([$newStatus, $id]);

    if ((!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') || isset($_GET['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'new_status' => $newStatus]);
        exit;
    }

    header("Location: manage_reviews.php?msg=" . ($newStatus === 1 ? 'unhidden' : 'hidden'));
    exit;
}

// 2. Soft-Delete Review (Preserves row in MySQL, hides from public & admin UI)
if (isset($_GET['delete'])) {
    $id   = (int) $_GET['delete'];
    $stmt = $conn->prepare("UPDATE reviews SET deleted_at = NOW(), is_published = 0 WHERE id = ?");
    $stmt->execute([$id]);
    header("Location: manage_reviews.php?msg=deleted");
    exit;
}

// Edit Mode Check
$edit_mode = false;
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    $stmt    = $conn->prepare("SELECT * FROM reviews WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($edit_data) {
        $edit_mode = true;
    }
}

// Add / Update POST Handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name         = trim((string) ($_POST['name'] ?? ''));
    $occasion     = trim((string) ($_POST['occasion'] ?? ''));
    $service      = trim((string) ($_POST['service'] ?? ''));
    $rating       = max(1, min(5, (int) ($_POST['rating'] ?? 5)));
    $quote        = trim((string) ($_POST['quote'] ?? ''));
    $is_featured  = isset($_POST['is_featured']) ? 1 : 0;
    $is_published = isset($_POST['is_published']) ? 1 : 0;

    if ($name === '' || $occasion === '' || $service === '' || $quote === '') {
        $msg = "<div class='alert alert-danger alert-dismissible fade show border-0 shadow-sm'><i class='bi bi-exclamation-triangle-fill me-2'></i>Please fill in Client Name, Location/Occasion, Service Tag, and Review Quote.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } elseif (isset($_POST['update_review'])) {
        $id       = (int) ($_POST['review_id'] ?? 0);
        $currStmt = $conn->prepare("SELECT id FROM reviews WHERE id = ?");
        $currStmt->execute([$id]);

        if (!$currStmt->fetch()) {
            $msg = "<div class='alert alert-danger'>Review record not found.</div>";
        } else {
            $upd = $conn->prepare(
                "UPDATE reviews
                 SET name = ?, occasion = ?, service = ?, rating = ?, quote = ?, is_featured = ?, is_published = ?
                 WHERE id = ?"
            );
            if ($upd->execute([$name, $occasion, $service, $rating, $quote, $is_featured, $is_published, $id])) {
                header("Location: manage_reviews.php?msg=updated");
                exit;
            }
            $msg = "<div class='alert alert-danger'>Failed to update review record.</div>";
        }
    } elseif (isset($_POST['add_review'])) {
        $ins = $conn->prepare(
            "INSERT INTO reviews (name, occasion, service, rating, quote, is_featured, is_published, created_at)
             VALUES (?, ?, ?, ?, ?, ?, ?, NOW())"
        );
        if ($ins->execute([$name, $occasion, $service, $rating, $quote, $is_featured, $is_published])) {
            header("Location: manage_reviews.php?msg=added");
            exit;
        }
        $msg = "<div class='alert alert-danger'>Database error: Failed to add review.</div>";
    }
}

$view         = 'active';
$count_active = 0;
$reviews      = [];

try {
    $stmt         = $conn->query("SELECT * FROM reviews WHERE deleted_at IS NULL ORDER BY is_featured DESC, id ASC");
    $reviews      = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    $count_active = count($reviews);
} catch (PDOException $e) {
    $reviews = [];
}

$servicePresets = [
    'Wedding Tuxedo',
    'Custom 3-Piece Suit',
    'Evening Wear Rental',
    'Groom & Best Men',
    'Corporate Blazers',
    'Bespoke Trousers & Shirts',
    'Accessories Styling',
];
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Client Reviews | Uncle Danborg Tailoring</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS Dependencies -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="admin.css?v=<?php echo filemtime(__DIR__ . '/admin.css'); ?>">

    <!-- DataTables CSS Dependencies -->
    <link rel="stylesheet" href="https://cdn.datatables.net/1.13.7/css/dataTables.bootstrap5.min.css">
    <link rel="stylesheet" href="https://cdn.datatables.net/responsive/2.5.0/css/responsive.bootstrap5.min.css">

    <!-- Favicon -->
    <link rel="shortcut icon" type="image/x-icon" href="../favicon.ico">
</head>

<body>

    <div class="container-fluid p-0">
        <div class="row g-0">
            <!-- Sidebar Component -->
            <?php include 'sidebar.php'; ?>

            <!-- Main Content Area -->
            <div class="col-lg-10 col-md-9 main-content">
                <?php include 'topbar.php'; ?>

                <div class="d-flex justify-content-between align-items-center mb-4 flex-wrap gap-2">
                    <div>
                        <h2 style="color: #f8fafc; font-weight: 800; margin: 0; font-size: 26px; letter-spacing: -0.5px;">
                            Manage Client Reviews
                        </h2>
                        <p class="text-muted m-0" style="font-size: 14px;">Curate verified groom, wedding party, and tailoring testimonials displayed on the homepage.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="../index.php#reviewsCarousel" target="_blank" class="btn btn-outline-light btn-sm rounded-pill px-3 d-inline-flex align-items-center">
                            <i class="bi bi-globe2 me-1"></i> View Live Reviews
                        </a>
                        <?php if (!$edit_mode && $view === 'active'): ?>
                        <?php $composerOpen = ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($msg)) || isset($_GET['compose']); ?>
                        <button type="button" class="btn-ca-primary" id="toggleReviewComposerBtn" onclick="toggleReviewComposer()">
                            <i class="bi <?php echo $composerOpen ? 'bi-dash-lg' : 'bi-plus-lg'; ?>" id="toggleReviewComposerIcon"></i>
                            <span id="toggleReviewComposerText"><?php echo $composerOpen ? 'Close Form' : 'Add New Review'; ?></span>
                        </button>
                        <?php endif; ?>
                    </div>
                </div>

                <?php echo $msg; ?>

                <?php if ($view === 'active' || $edit_mode): ?>
                <?php $showFormInitially = $edit_mode || ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($msg)) || isset($_GET['compose']); ?>
                <!-- Review Form Card (Add / Edit) -->
                <div class="article-form-card <?php echo $showFormInitially ? '' : 'd-none'; ?>" id="review-form-section">
                    <div class="article-form-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="form-header-icon">
                                <i class="bi <?php echo $edit_mode ? 'bi-pencil-square' : 'bi-star-fill'; ?>"></i>
                            </div>
                            <div>
                                <h3 class="form-header-title">
                                    <?php echo $edit_mode ? 'Edit Client Review #' . sprintf('%02d', $edit_data['id']) : 'Add New Client Testimonial'; ?>
                                </h3>
                                <p class="form-header-subtitle">
                                    <?php echo $edit_mode ? 'Update client quote, star rating, or service tag.' : 'Add a verified fitting story or testimonial to showcase on the Uncle Danborg homepage.'; ?>
                                </p>
                            </div>
                        </div>
                        <?php if ($edit_mode): ?>
                            <a href="manage_reviews.php" class="btn-cancel-edit">
                                <i class="bi bi-x-circle"></i> Cancel Edit
                            </a>
                        <?php else: ?>
                            <button type="button" class="btn-cancel-edit" onclick="toggleReviewComposer(false)">
                                <i class="bi bi-x-circle"></i> Close Form
                            </button>
                        <?php endif; ?>
                    </div>

                    <form action="manage_reviews.php" method="POST">
                        <?php if ($edit_mode): ?>
                            <input type="hidden" name="review_id" value="<?php echo (int) $edit_data['id']; ?>">
                        <?php endif; ?>

                        <!-- Step 01: Client & Service Details -->
                        <div class="form-section-box">
                            <div class="form-section-title">
                                <span class="step-badge">01</span>
                                <span>Client &amp; Service Details</span>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label-custom">
                                        <i class="bi bi-person-fill"></i> Client Name *
                                    </label>
                                    <input type="text" name="name" class="form-control form-control-luxury" placeholder="e.g. Kasun &amp; Dilani Perera"
                                        value="<?php echo htmlspecialchars($edit_data['name'] ?? ($_POST['name'] ?? '')); ?>" required>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label-custom">
                                        <i class="bi bi-geo-alt-fill"></i> City / Occasion *
                                    </label>
                                    <input type="text" name="occasion" class="form-control form-control-luxury" placeholder="e.g. Colombo / Piliyandala"
                                        value="<?php echo htmlspecialchars($edit_data['occasion'] ?? ($_POST['occasion'] ?? '')); ?>" required>
                                </div>

                                <div class="col-md-3">
                                    <label class="form-label-custom">
                                        <i class="bi bi-tag-fill"></i> Service Tag *
                                    </label>
                                    <input type="text" name="service" list="reviewServicePresets" class="form-control form-control-luxury" placeholder="e.g. Wedding Tuxedo"
                                        value="<?php echo htmlspecialchars($edit_data['service'] ?? ($_POST['service'] ?? '')); ?>" required>
                                    <datalist id="reviewServicePresets">
                                        <?php foreach ($servicePresets as $preset): ?>
                                            <option value="<?php echo htmlspecialchars($preset); ?>">
                                        <?php endforeach; ?>
                                    </datalist>
                                </div>

                                <div class="col-md-2">
                                    <label class="form-label-custom">
                                        <i class="bi bi-star-fill"></i> Star Rating *
                                    </label>
                                    <?php $selRating = (int) ($edit_data['rating'] ?? ($_POST['rating'] ?? 5)); ?>
                                    <select name="rating" class="form-select form-control-luxury" required>
                                        <option value="5" <?php echo ($selRating === 5) ? 'selected' : ''; ?>>5 Stars</option>
                                        <option value="4" <?php echo ($selRating === 4) ? 'selected' : ''; ?>>4 Stars</option>
                                        <option value="3" <?php echo ($selRating === 3) ? 'selected' : ''; ?>>3 Stars</option>
                                        <option value="2" <?php echo ($selRating === 2) ? 'selected' : ''; ?>>2 Stars</option>
                                        <option value="1" <?php echo ($selRating === 1) ? 'selected' : ''; ?>>1 Star</option>
                                    </select>
                                </div>
                            </div>
                        </div>

                        <!-- Step 02: Quote & Visibility -->
                        <div class="form-section-box">
                            <div class="form-section-title">
                                <span class="step-badge">02</span>
                                <span>Testimonial Quote &amp; Display Settings</span>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label-custom">
                                        <i class="bi bi-chat-quote-fill"></i> Client Quote / Review Message *
                                    </label>
                                    <textarea name="quote" class="form-control form-control-luxury" rows="3" placeholder="Enter the client's testimonial quote (without surrounding quotation marks)..." required><?php echo htmlspecialchars($edit_data['quote'] ?? ($_POST['quote'] ?? '')); ?></textarea>
                                </div>
                            </div>
                        </div>

                        <div class="form-action-bar">
                            <div class="d-flex align-items-center gap-4 flex-wrap">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_featured" id="review_is_featured" value="1" <?php echo (!empty($edit_data['is_featured'])) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="review_is_featured" style="font-size: 13.5px; color: #e4e4e7;">
                                        <i class="bi bi-star-fill text-warning me-1"></i> Pin Featured Review First
                                    </label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_published" id="review_is_published" value="1" <?php echo (!isset($edit_data) || !empty($edit_data['is_published'])) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="review_is_published" style="font-size: 13.5px; color: #e4e4e7;">
                                        <i class="bi bi-eye-fill text-danger me-1"></i> Published (Live on Homepage)
                                    </label>
                                </div>
                            </div>

                            <div>
                                <?php if ($edit_mode): ?>
                                    <button type="submit" name="update_review" class="btn-publish-luxury">
                                        <i class="bi bi-floppy2-fill"></i> Update Review #<?php echo sprintf('%02d', $edit_data['id']); ?>
                                    </button>
                                <?php else: ?>
                                    <button type="submit" name="add_review" class="btn-publish-luxury">
                                        <i class="bi bi-send-fill"></i> Save Client Review
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
                <?php endif; ?>

                <!-- Reviews Table Card -->
                <div class="custom-card">
                    <div class="card-custom-header">
                        <div class="card-custom-title">
                            <i class="bi bi-star-fill" style="color: #C81E2B;"></i>
                            <span>Client Reviews</span>
                            <span class="count-pill"><?php echo $count_active; ?></span>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="reviewsTable" class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 75px; text-align: center;">ID</th>
                                    <th>Client &amp; Testimonial</th>
                                    <th>Service</th>
                                    <th style="width: 115px;">Rating</th>
                                    <th style="width: 115px;">Status</th>
                                    <th style="width: 150px;" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($reviews)): ?>
                                    <tr>
                                        <td colspan="6" class="text-center py-5 text-muted">
                                            <i class="bi bi-star fs-2 d-block mb-2 text-danger"></i>
                                            No client reviews added yet. Click "Add New Review" above to create one!
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($reviews as $idx => $rev): ?>
                                        <?php $displayNo = $idx + 1; ?>
                                        <tr>
                                            <td class="text-center" data-order="<?php echo $displayNo; ?>">
                                                <span class="badge-article-id">#<?php echo sprintf('%02d', $displayNo); ?></span>
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                                    <?php if (!empty($rev['is_featured'])): ?>
                                                        <span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i>Featured</span>
                                                    <?php endif; ?>
                                                    <strong class="text-light"><?php echo htmlspecialchars($rev['name']); ?></strong>
                                                    <span class="text-muted small">&bull; <?php echo htmlspecialchars($rev['occasion']); ?></span>
                                                </div>
                                                <small class="text-muted d-block" style="max-width: 560px; line-height: 1.5;">
                                                    &ldquo;<?php echo htmlspecialchars($rev['quote']); ?>&rdquo;
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge-service">
                                                    <?php echo htmlspecialchars($rev['service']); ?>
                                                </span>
                                            </td>
                                            <td data-order="<?php echo (int) $rev['rating']; ?>">
                                                <span class="text-warning" style="letter-spacing: 1px; font-size: 13px;" title="<?php echo (int) $rev['rating']; ?> out of 5">
                                                    <?php
                                                    $stars = max(1, min(5, (int) $rev['rating']));
                                                    echo str_repeat('<i class="bi bi-star-fill"></i>', $stars);
                                                    echo str_repeat('<i class="bi bi-star text-secondary"></i>', 5 - $stars);
                                                    ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ((int) $rev['is_published'] === 1): ?>
                                                    <a href="manage_reviews.php?toggle_publish=1&id=<?php echo (int) $rev['id']; ?>" class="badge-published text-decoration-none" data-active-text="Published" data-inactive-text="Hidden" title="Click to Hide">
                                                        <i class="bi bi-eye-fill me-1"></i> Published
                                                    </a>
                                                <?php else: ?>
                                                    <a href="manage_reviews.php?toggle_publish=0&id=<?php echo (int) $rev['id']; ?>" class="badge-hidden text-decoration-none" data-active-text="Published" data-inactive-text="Hidden" title="Click to Publish">
                                                        <i class="bi bi-eye-slash-fill me-1"></i> Hidden
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <div class="d-flex align-items-center justify-content-end gap-1">
                                                    <a href="manage_reviews.php?edit=<?php echo (int) $rev['id']; ?>#review-form-section" class="btn-action btn-action-edit" title="Edit Review">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <a href="manage_reviews.php?toggle_publish=<?php echo (int) $rev['is_published']; ?>&id=<?php echo (int) $rev['id']; ?>" class="btn-action <?php echo ((int) $rev['is_published'] === 1) ? 'btn-action-hide' : 'btn-action-publish'; ?>" title="<?php echo ((int) $rev['is_published'] === 1) ? 'Hide Review' : 'Publish Review'; ?>">
                                                        <i class="bi bi-<?php echo ((int) $rev['is_published'] === 1) ? 'eye-slash' : 'eye'; ?>"></i>
                                                    </a>
                                                    <a href="manage_reviews.php?delete=<?php echo (int) $rev['id']; ?>" class="btn-action btn-action-delete" data-item-name="Review from <?php echo htmlspecialchars($rev['name']); ?>" title="Delete Review">
                                                        <i class="bi bi-trash3-fill"></i>
                                                    </a>
                                                </div>
                                            </td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php endif; ?>
                            </tbody>
                        </table>
                    </div>
                </div>

            </div>
        </div>
    </div>

    <!-- JS Dependencies -->
    <script src="https://code.jquery.com/jquery-3.7.1.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/jquery.dataTables.min.js"></script>
    <script src="https://cdn.datatables.net/1.13.7/js/dataTables.bootstrap5.min.js"></script>

    <!-- Core Admin Interaction Engine -->
    <script src="admin.js"></script>

    <script>
        $(document).ready(function () {
            if ($('#reviewsTable tbody tr').length > 1 || $('#reviewsTable tbody tr td').length > 1) {
                $('#reviewsTable').DataTable({
                    order: [[0, 'asc']],
                    pageLength: 10,
                    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
                    columnDefs: [
                        { orderable: false, targets: [5] }
                    ],
                    language: {
                        search: "_INPUT_",
                        searchPlaceholder: "Search reviews...",
                        lengthMenu: "Show _MENU_ reviews",
                        info: "Showing _START_ to _END_ of _TOTAL_ reviews",
                        paginate: {
                            first: '<i class="bi bi-chevron-double-left"></i>',
                            previous: '<i class="bi bi-chevron-left"></i>',
                            next: '<i class="bi bi-chevron-right"></i>',
                            last: '<i class="bi bi-chevron-double-right"></i>'
                        }
                    }
                });
            }
        });

        function toggleReviewComposer(forceState) {
            var card = document.getElementById('review-form-section');
            var icon = document.getElementById('toggleReviewComposerIcon');
            var label = document.getElementById('toggleReviewComposerText');
            if (!card) return;

            var willShow = typeof forceState === 'boolean' ? forceState : card.classList.contains('d-none');
            card.classList.toggle('d-none', !willShow);

            if (icon) {
                icon.className = willShow ? 'bi bi-dash-lg' : 'bi bi-plus-lg';
            }
            if (label) {
                label.textContent = willShow ? 'Close Form' : 'Add New Review';
            }
            if (willShow) {
                card.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }
    </script>
</body>

</html>
