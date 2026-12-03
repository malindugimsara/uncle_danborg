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
        'added'       => ['success', 'bi-check-circle-fill', 'Gallery item published successfully!'],
        'updated'     => ['success', 'bi-check-circle-fill', 'Gallery item updated successfully!'],
        'published'   => ['success', 'bi-eye-fill', 'Gallery item published live on the website!'],
        'unhidden'    => ['success', 'bi-eye-fill', 'Gallery item published live on the website!'],
        'unpublished' => ['info', 'bi-eye-slash-fill', 'Gallery item hidden from public view!'],
        'hidden'      => ['info', 'bi-eye-slash-fill', 'Gallery item hidden from public view!'],
        'deleted'     => ['danger', 'bi-trash3-fill', 'Gallery item removed from website and list!'],
    ];
    if (isset($alerts[$_GET['msg']])) {
        [$type, $icon, $text] = $alerts[$_GET['msg']];
        $msg = "<div class='alert alert-{$type} alert-dismissible fade show border-0 shadow-sm'><i class='bi {$icon} me-2'></i>{$text}<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    }
}

$cat_names = get_gallery_categories();

/**
 * Validate and store a single uploaded gallery image under uploads/gallery/.
 */
function uploadGalleryImageFile(array $file, ?string &$errorMsg = null): ?string
{
    if (($file['error'] ?? UPLOAD_ERR_NO_FILE) !== UPLOAD_ERR_OK) {
        return null;
    }

    $ext          = strtolower(pathinfo((string) ($file['name'] ?? ''), PATHINFO_EXTENSION));
    $allowedExts  = ['jpg', 'jpeg', 'png', 'webp'];
    $allowedMimes = ['image/jpeg', 'image/png', 'image/webp'];

    $finfo = finfo_open(FILEINFO_MIME_TYPE);
    $mime  = $finfo ? finfo_file($finfo, $file['tmp_name']) : '';
    if ($finfo) {
        finfo_close($finfo);
    }

    if (!in_array($ext, $allowedExts, true) || !in_array($mime, $allowedMimes, true)) {
        $errorMsg = 'Only .jpg, .jpeg, .png, and .webp image files are accepted.';
        return null;
    }

    $targetDir = '../uploads/gallery/';
    if (!is_dir($targetDir)) {
        @mkdir($targetDir, 0777, true);
    }

    $fileName = 'ud_gal_' . time() . '_' . rand(1000, 9999) . '.' . $ext;
    if (move_uploaded_file($file['tmp_name'], $targetDir . $fileName)) {
        return 'uploads/gallery/' . $fileName;
    }

    $errorMsg = 'Failed to save uploaded image.';
    return null;
}

/**
 * Normalize PHP multi-file $_FILES array into a list of single-file arrays.
 */
function normalizeMultiUploadFiles(?array $files): array
{
    if (empty($files) || !isset($files['name']) || !is_array($files['name'])) {
        return [];
    }

    $normalized = [];
    foreach ($files['name'] as $idx => $name) {
        if (($files['error'][$idx] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_NO_FILE) {
            continue;
        }
        $normalized[] = [
            'name'     => $name,
            'type'     => $files['type'][$idx] ?? '',
            'tmp_name' => $files['tmp_name'][$idx] ?? '',
            'error'    => $files['error'][$idx] ?? UPLOAD_ERR_NO_FILE,
            'size'     => $files['size'][$idx] ?? 0,
        ];
    }
    return $normalized;
}

// 1. Toggle Publish / Hide Status (supports AJAX + regular redirect)
if (isset($_GET['toggle_publish']) && isset($_GET['id'])) {
    $id        = (int) $_GET['id'];
    $status    = (int) $_GET['toggle_publish'];
    $newStatus = ($status === 1) ? 0 : 1;

    $stmt = $conn->prepare("UPDATE gallery_items SET is_published = ? WHERE id = ?");
    $stmt->execute([$newStatus, $id]);

    if ((!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') || isset($_GET['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'new_status' => $newStatus]);
        exit;
    }

    header("Location: manage_gallery.php?msg=" . ($newStatus === 1 ? 'unhidden' : 'hidden'));
    exit;
}

// 2. Soft-Delete Gallery Item (Preserves row & photos in MySQL, hides from public & admin UI)
if (isset($_GET['delete'])) {
    $id   = (int) $_GET['delete'];
    $stmt = $conn->prepare("UPDATE gallery_items SET deleted_at = NOW(), is_published = 0 WHERE id = ?");
    $stmt->execute([$id]);

    header("Location: manage_gallery.php?msg=deleted");
    exit;
}

// Edit Mode Check
$edit_mode        = false;
$edit_data        = null;
$edit_extra_imgs  = [];
if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    $stmt    = $conn->prepare("SELECT * FROM gallery_items WHERE id = ? AND deleted_at IS NULL");
    $stmt->execute([$edit_id]);
    $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($edit_data) {
        $edit_mode = true;
        $imgStmt   = $conn->prepare("SELECT id, image_path, sort_order FROM gallery_images WHERE gallery_item_id = ? ORDER BY sort_order ASC, id ASC");
        $imgStmt->execute([$edit_id]);
        $edit_extra_imgs = $imgStmt->fetchAll(PDO::FETCH_ASSOC);
    }
}

// Add / Update POST Handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $section_type = ($_POST['section_type'] ?? 'lookbook') === 'highlight' ? 'highlight' : 'lookbook';
    $category     = trim((string) ($_POST['category'] ?? 'tailoring'));
    if ($section_type === 'highlight') {
        $category = 'highlight';
    }
    $label        = $cat_names[$category] ?? 'Tailored Outfits';
    $title        = trim((string) ($_POST['title'] ?? ''));
    $caption      = trim((string) ($_POST['caption'] ?? ''));
    $is_featured  = isset($_POST['is_featured']) ? 1 : 0;
    $is_published = isset($_POST['is_published']) ? 1 : 0;

    if ($title === '' || $caption === '') {
        $msg = "<div class='alert alert-danger alert-dismissible fade show border-0 shadow-sm'><i class='bi bi-exclamation-triangle-fill me-2'></i>Please enter both Title and Caption.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    } elseif (isset($_POST['update_gallery'])) {
        $id       = (int) ($_POST['gallery_id'] ?? 0);
        $currStmt = $conn->prepare("SELECT * FROM gallery_items WHERE id = ?");
        $currStmt->execute([$id]);
        $curr = $currStmt->fetch(PDO::FETCH_ASSOC);

        if (!$curr) {
            $msg = "<div class='alert alert-danger'>Gallery item not found.</div>";
        } else {
            $coverImage = !empty($curr['cover_image']) ? $curr['cover_image'] : 'assets/images/hero/hero-3.jpg';
            $uploadErr  = null;

            if (isset($_FILES['cover_image']) && ($_FILES['cover_image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
                $uploaded = uploadGalleryImageFile($_FILES['cover_image'], $uploadErr);
                if ($uploaded !== null) {
                    $coverImage = $uploaded;
                }
            }

            if ($uploadErr !== null) {
                $msg = "<div class='alert alert-danger alert-dismissible fade show border-0 shadow-sm'><i class='bi bi-exclamation-octagon-fill me-2'></i>{$uploadErr}<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
            } else {
                $upd = $conn->prepare(
                    "UPDATE gallery_items
                     SET section_type = ?, category = ?, label = ?, title = ?, caption = ?, cover_image = ?, is_featured = ?, is_published = ?
                     WHERE id = ?"
                );
                $upd->execute([$section_type, $category, $label, $title, $caption, $coverImage, $is_featured, $is_published, $id]);

                // Remove unchecked / selected extra images
                if (!empty($_POST['remove_extra_ids']) && is_array($_POST['remove_extra_ids'])) {
                    $removeIds = array_values(array_filter(array_map('intval', $_POST['remove_extra_ids']), fn(int $v): bool => $v > 0));
                    if (!empty($removeIds)) {
                        $inPh = implode(',', array_fill(0, count($removeIds), '?'));
                        $delImg = $conn->prepare("DELETE FROM gallery_images WHERE gallery_item_id = ? AND id IN ($inPh)");
                        $delImg->execute(array_merge([$id], $removeIds));
                    }
                }

                // Append newly uploaded event images
                $extraFiles = normalizeMultiUploadFiles($_FILES['extra_images'] ?? null);
                if (!empty($extraFiles)) {
                    $maxOrder = (int) $conn->query("SELECT COALESCE(MAX(sort_order), 0) FROM gallery_images WHERE gallery_item_id = {$id}")->fetchColumn();
                    $insExtra = $conn->prepare("INSERT INTO gallery_images (gallery_item_id, image_path, sort_order) VALUES (?, ?, ?)");
                    foreach ($extraFiles as $extraFile) {
                        $extraErr = null;
                        $path = uploadGalleryImageFile($extraFile, $extraErr);
                        if ($path !== null) {
                            $maxOrder++;
                            $insExtra->execute([$id, $path, $maxOrder]);
                        }
                    }
                }

                header("Location: manage_gallery.php?msg=updated");
                exit;
            }
        }
    } elseif (isset($_POST['add_gallery'])) {
        $coverImage = 'assets/images/hero/hero-3.jpg';
        $uploadErr  = null;

        if (isset($_FILES['cover_image']) && ($_FILES['cover_image']['error'] ?? UPLOAD_ERR_NO_FILE) === UPLOAD_ERR_OK) {
            $uploaded = uploadGalleryImageFile($_FILES['cover_image'], $uploadErr);
            if ($uploaded !== null) {
                $coverImage = $uploaded;
            }
        }

        if ($uploadErr !== null) {
            $msg = "<div class='alert alert-danger alert-dismissible fade show border-0 shadow-sm'><i class='bi bi-exclamation-octagon-fill me-2'></i>{$uploadErr}<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
        } else {
            $ins = $conn->prepare(
                "INSERT INTO gallery_items (section_type, category, label, title, caption, cover_image, is_featured, is_published, created_at)
                 VALUES (?, ?, ?, ?, ?, ?, ?, ?, NOW())"
            );
            $ins->execute([$section_type, $category, $label, $title, $caption, $coverImage, $is_featured, $is_published]);
            $newId = (int) $conn->lastInsertId();

            $extraFiles = normalizeMultiUploadFiles($_FILES['extra_images'] ?? null);
            if ($newId > 0 && !empty($extraFiles)) {
                $order = 1;
                $insExtra = $conn->prepare("INSERT INTO gallery_images (gallery_item_id, image_path, sort_order) VALUES (?, ?, ?)");
                foreach ($extraFiles as $extraFile) {
                    $extraErr = null;
                    $path = uploadGalleryImageFile($extraFile, $extraErr);
                    if ($path !== null) {
                        $insExtra->execute([$newId, $path, $order++]);
                    }
                }
            }

            header("Location: manage_gallery.php?msg=added");
            exit;
        }
    }
}

$items        = [];
$count_active = 0;

try {
    $stmt = $conn->query(
        "SELECT gi.*,
                (SELECT COUNT(*) FROM gallery_images gimg WHERE gimg.gallery_item_id = gi.id) AS extra_count
         FROM gallery_items gi
         WHERE gi.deleted_at IS NULL
         ORDER BY gi.section_type ASC, gi.is_featured DESC, gi.id ASC"
    );
    $items        = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    $count_active = count($items);
} catch (PDOException $e) {
    $items = [];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Gallery &amp; Events | Uncle Danborg Tailoring</title>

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
                            Manage Gallery &amp; Events
                        </h2>
                        <p class="text-muted m-0" style="font-size: 14px;">Upload single creations or multi-photo wedding &amp; fitting event albums for your Lookbook and Client Highlights.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="../gallery.php" target="_blank" class="btn btn-outline-light btn-sm rounded-pill px-3 d-inline-flex align-items-center">
                            <i class="bi bi-globe2 me-1"></i> View Live Gallery
                        </a>
                        <?php if (!$edit_mode): ?>
                        <?php $composerOpen = ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($msg)) || isset($_GET['compose']); ?>
                        <button type="button" class="btn-ca-primary" id="toggleGalleryComposerBtn" onclick="toggleGalleryComposer()">
                            <i class="bi <?php echo $composerOpen ? 'bi-dash-lg' : 'bi-plus-lg'; ?>" id="toggleGalleryComposerIcon"></i>
                            <span id="toggleGalleryComposerText"><?php echo $composerOpen ? 'Close Form' : 'Add Gallery Item'; ?></span>
                        </button>
                        <?php endif; ?>
                    </div>
                </div>

                <?php echo $msg; ?>

                <?php $showFormInitially = $edit_mode || ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($msg)) || isset($_GET['compose']); ?>
                <!-- Gallery Form Card (Add / Edit) -->
                <div class="article-form-card <?php echo $showFormInitially ? '' : 'd-none'; ?>" id="gallery-form-section">
                    <div class="article-form-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="form-header-icon">
                                <i class="bi <?php echo $edit_mode ? 'bi-pencil-square' : 'bi-images'; ?>"></i>
                            </div>
                            <div>
                                <h3 class="form-header-title">
                                    <?php echo $edit_mode ? 'Edit Gallery Item #' . sprintf('%02d', $edit_data['id']) : 'Add New Gallery Item / Event Album'; ?>
                                </h3>
                                <p class="form-header-subtitle">
                                    <?php echo $edit_mode ? 'Update event details, cover photo, or attach additional event photographs.' : 'Add a single lookbook creation or upload multiple photos for a wedding / fitting event.'; ?>
                                </p>
                            </div>
                        </div>
                        <?php if ($edit_mode): ?>
                            <a href="manage_gallery.php" class="btn-cancel-edit">
                                <i class="bi bi-x-circle"></i> Cancel Edit
                            </a>
                        <?php else: ?>
                            <button type="button" class="btn-cancel-edit" onclick="toggleGalleryComposer(false)">
                                <i class="bi bi-x-circle"></i> Close Form
                            </button>
                        <?php endif; ?>
                    </div>

                    <form action="manage_gallery.php" method="POST" enctype="multipart/form-data">
                        <?php if ($edit_mode): ?>
                            <input type="hidden" name="gallery_id" value="<?php echo (int) $edit_data['id']; ?>">
                        <?php endif; ?>

                        <!-- Step 01: Item / Event Details -->
                        <div class="form-section-box">
                            <div class="form-section-title">
                                <span class="step-badge">01</span>
                                <span>Gallery Section, Category &amp; Title</span>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label-custom">
                                        <i class="bi bi-layout-wtf"></i> Gallery Section *
                                    </label>
                                    <?php $selSection = $edit_data['section_type'] ?? ($_POST['section_type'] ?? 'lookbook'); ?>
                                    <select name="section_type" id="gallerySectionSelect" class="form-select form-control-luxury" required onchange="syncGalleryCategorySelect()">
                                        <option value="lookbook" <?php echo ($selSection === 'lookbook') ? 'selected' : ''; ?>>Lookbook Creations (Filterable Grid &amp; Home)</option>
                                        <option value="highlight" <?php echo ($selSection === 'highlight') ? 'selected' : ''; ?>>Customer Highlights (Client Showcase)</option>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label-custom">
                                        <i class="bi bi-tag-fill"></i> Category *
                                    </label>
                                    <?php $selCat = $edit_data['category'] ?? ($_POST['category'] ?? 'tailoring'); ?>
                                    <select name="category" id="galleryCategorySelect" class="form-select form-control-luxury" required>
                                        <?php foreach ($cat_names as $cKey => $cLabel): ?>
                                            <option value="<?php echo htmlspecialchars($cKey); ?>" <?php echo ($selCat === $cKey) ? 'selected' : ''; ?>>
                                                <?php echo htmlspecialchars($cLabel); ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label-custom">
                                        <i class="bi bi-fonts"></i> Item / Event Title *
                                    </label>
                                    <input type="text" name="title" class="form-control form-control-luxury" placeholder="e.g. Colombo Groom &amp; Groomsmen Fitting"
                                        value="<?php echo htmlspecialchars($edit_data['title'] ?? ($_POST['title'] ?? '')); ?>" required>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label-custom">
                                        <i class="bi bi-card-text"></i> Short Caption / Event Description *
                                    </label>
                                    <textarea name="caption" class="form-control form-control-luxury" rows="2" placeholder="Describe the outfit, fabric, or event details..." required><?php echo htmlspecialchars($edit_data['caption'] ?? ($_POST['caption'] ?? '')); ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Step 02: Cover Photo & Multi-Image Event Photos -->
                        <div class="form-section-box">
                            <div class="form-section-title">
                                <span class="step-badge">02</span>
                                <span>Cover Photo &amp; Additional Event Photos</span>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-6">
                                    <div class="cover-upload-box h-100">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                            <label class="form-label-custom mb-0">
                                                <i class="bi bi-image"></i> Main Cover Photo
                                            </label>
                                            <span class="format-badge">Primary Card Image</span>
                                        </div>
                                        <input type="file" name="cover_image" class="form-control form-control-luxury" accept=".jpg,.jpeg,.png,.webp" onchange="previewMainGalleryCover(this)">
                                        <div class="small text-muted mt-2" style="font-size: 12px;">
                                            Shown on the gallery grid card and first in the lightbox.
                                        </div>
                                        <div id="galleryCoverPreviewBox" class="cover-preview-frame <?php echo ($edit_mode && !empty($edit_data['cover_image'])) ? '' : 'd-none'; ?>">
                                            <img id="galleryCoverPreviewImg" src="<?php echo ($edit_mode && !empty($edit_data['cover_image'])) ? '../' . htmlspecialchars($edit_data['cover_image']) : ''; ?>" class="cover-preview-img" alt="Cover Preview" onerror="this.src='../assets/images/logos/logo.jpg'">
                                            <div>
                                                <div class="fw-bold small text-light" id="galleryCoverPreviewName">
                                                    <?php echo ($edit_mode && !empty($edit_data['cover_image'])) ? basename($edit_data['cover_image']) : 'Selected Cover'; ?>
                                                </div>
                                                <span class="badge bg-danger-subtle text-danger small mt-1">Cover Photo</span>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="col-md-6">
                                    <div class="cover-upload-box h-100">
                                        <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                            <label class="form-label-custom mb-0">
                                                <i class="bi bi-images"></i> Extra Event Photos (Multiple Allowed)
                                            </label>
                                            <span class="format-badge">Optional Album</span>
                                        </div>
                                        <input type="file" name="extra_images[]" class="form-control form-control-luxury" accept=".jpg,.jpeg,.png,.webp" multiple onchange="previewExtraGalleryPhotos(this)">
                                        <div class="small text-muted mt-2" style="font-size: 12px;">
                                            Select multiple photos (Hold <strong>Ctrl</strong> / <strong>Cmd</strong>). Clicking this card on the site will display all photos in a swipeable gallery!
                                        </div>
                                        <div id="extraImagesPreviewList" class="d-flex flex-wrap gap-2 mt-3 d-none"></div>
                                    </div>
                                </div>

                                <?php if ($edit_mode && !empty($edit_extra_imgs)): ?>
                                    <div class="col-12">
                                        <div class="p-3 rounded-3" style="background: #0d1118; border: 1px solid #2e394d;">
                                            <div class="small fw-bold text-light mb-2">
                                                <i class="bi bi-collection me-1 text-danger"></i> Existing Extra Event Photos (Check any to remove)
                                            </div>
                                            <div class="d-flex flex-wrap gap-3">
                                                <?php foreach ($edit_extra_imgs as $exImg): ?>
                                                    <label class="d-flex flex-column align-items-center gap-1 p-2 rounded-2" style="background: #161d2b; border: 1px solid #2a3548; cursor: pointer;">
                                                        <img src="../<?php echo htmlspecialchars($exImg['image_path']); ?>" alt="Extra" style="width: 86px; height: 60px; object-fit: cover; border-radius: 6px;">
                                                        <span class="small text-muted d-inline-flex align-items-center gap-1 mt-1" style="font-size: 11px;">
                                                            <input type="checkbox" name="remove_extra_ids[]" value="<?php echo (int) $exImg['id']; ?>" class="form-check-input m-0">
                                                            Remove
                                                        </span>
                                                    </label>
                                                <?php endforeach; ?>
                                            </div>
                                        </div>
                                    </div>
                                <?php endif; ?>
                            </div>
                        </div>

                        <div class="form-action-bar">
                            <div class="d-flex align-items-center gap-4 flex-wrap">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_featured" id="gal_is_featured" value="1" <?php echo (!empty($edit_data['is_featured'])) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="gal_is_featured" style="font-size: 13.5px; color: #e4e4e7;">
                                        <i class="bi bi-star-fill text-warning me-1"></i> Feature First on Lookbook
                                    </label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_published" id="gal_is_published" value="1" <?php echo (!isset($edit_data) || !empty($edit_data['is_published'])) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="gal_is_published" style="font-size: 13.5px; color: #e4e4e7;">
                                        <i class="bi bi-eye-fill text-danger me-1"></i> Published (Live on Website)
                                    </label>
                                </div>
                            </div>

                            <div>
                                <?php if ($edit_mode): ?>
                                    <button type="submit" name="update_gallery" class="btn-publish-luxury">
                                        <i class="bi bi-floppy2-fill"></i> Update Gallery Item #<?php echo sprintf('%02d', $edit_data['id']); ?>
                                    </button>
                                <?php else: ?>
                                    <button type="submit" name="add_gallery" class="btn-publish-luxury">
                                        <i class="bi bi-send-fill"></i> Save Gallery Item
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>

                <!-- Gallery Items Table Card -->
                <div class="custom-card">
                    <div class="card-custom-header">
                        <div class="card-custom-title">
                            <i class="bi bi-images" style="color: #C81E2B;"></i>
                            <span>Gallery &amp; Event Items</span>
                            <span class="count-pill"><?php echo $count_active; ?></span>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="galleryTable" class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 75px; text-align: center;">ID</th>
                                    <th style="width: 105px;">Cover</th>
                                    <th>Title &amp; Caption</th>
                                    <th>Section / Category</th>
                                    <th style="width: 110px;">Photos</th>
                                    <th style="width: 115px;">Status</th>
                                    <th style="width: 150px;" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($items)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <i class="bi bi-images fs-2 d-block mb-2 text-danger"></i>
                                            No gallery items added yet. Click "Add Gallery Item" above to create one!
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($items as $idx => $item): ?>
                                        <?php
                                        $displayNo   = $idx + 1;
                                        $totalPhotos = 1 + (int) ($item['extra_count'] ?? 0);
                                        ?>
                                        <tr>
                                            <td class="text-center" data-order="<?php echo $displayNo; ?>">
                                                <span class="badge-article-id">#<?php echo sprintf('%02d', $displayNo); ?></span>
                                            </td>
                                            <td>
                                                <img src="../<?php echo htmlspecialchars($item['cover_image']); ?>"
                                                     alt="<?php echo htmlspecialchars($item['title']); ?>"
                                                     style="width: 78px; height: 50px; object-fit: cover; border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.14);"
                                                     onerror="this.src='../assets/images/logos/logo.jpg'">
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2 mb-1 flex-wrap">
                                                    <?php if (!empty($item['is_featured'])): ?>
                                                        <span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i>Featured</span>
                                                    <?php endif; ?>
                                                    <strong class="text-light"><?php echo htmlspecialchars($item['title']); ?></strong>
                                                </div>
                                                <small class="text-muted d-block" style="max-width: 460px; line-height: 1.45;">
                                                    <?php echo htmlspecialchars($item['caption']); ?>
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge-service">
                                                    <?php echo htmlspecialchars($item['label']); ?>
                                                </span>
                                                <small class="d-block text-muted mt-1" style="font-size: 11px;">
                                                    <?php echo $item['section_type'] === 'highlight' ? 'Customer Highlights' : 'Lookbook Grid'; ?>
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge rounded-pill" style="background: #1d2536; color: #e2e8f0; border: 1px solid #303c52; font-size: 11.5px;">
                                                    <i class="bi bi-images me-1 text-danger"></i>
                                                    <?php echo $totalPhotos; ?> <?php echo $totalPhotos === 1 ? 'Photo' : 'Photos'; ?>
                                                </span>
                                            </td>
                                            <td>
                                                <?php if ((int) $item['is_published'] === 1): ?>
                                                    <a href="manage_gallery.php?toggle_publish=1&id=<?php echo (int) $item['id']; ?>" class="badge-published text-decoration-none" data-active-text="Published" data-inactive-text="Hidden" title="Click to Hide">
                                                        <i class="bi bi-eye-fill me-1"></i> Published
                                                    </a>
                                                <?php else: ?>
                                                    <a href="manage_gallery.php?toggle_publish=0&id=<?php echo (int) $item['id']; ?>" class="badge-hidden text-decoration-none" data-active-text="Published" data-inactive-text="Hidden" title="Click to Publish">
                                                        <i class="bi bi-eye-slash-fill me-1"></i> Hidden
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <div class="d-flex align-items-center justify-content-end gap-1">
                                                    <a href="../gallery.php" target="_blank" class="btn-action btn-action-view" title="View on Site">
                                                        <i class="bi bi-box-arrow-up-right"></i>
                                                    </a>
                                                    <a href="manage_gallery.php?edit=<?php echo (int) $item['id']; ?>#gallery-form-section" class="btn-action btn-action-edit" title="Edit Item">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <a href="manage_gallery.php?toggle_publish=<?php echo (int) $item['is_published']; ?>&id=<?php echo (int) $item['id']; ?>" class="btn-action <?php echo ((int) $item['is_published'] === 1) ? 'btn-action-hide' : 'btn-action-publish'; ?>" title="<?php echo ((int) $item['is_published'] === 1) ? 'Hide Item' : 'Publish Item'; ?>">
                                                        <i class="bi bi-<?php echo ((int) $item['is_published'] === 1) ? 'eye-slash' : 'eye'; ?>"></i>
                                                    </a>
                                                    <a href="manage_gallery.php?delete=<?php echo (int) $item['id']; ?>" class="btn-action btn-action-delete" data-item-name="<?php echo htmlspecialchars($item['title']); ?>" title="Delete Item">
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
            if ($('#galleryTable tbody tr').length > 1 || $('#galleryTable tbody tr td').length > 1) {
                $('#galleryTable').DataTable({
                    order: [[0, 'asc']],
                    pageLength: 10,
                    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
                    columnDefs: [
                        { orderable: false, targets: [1, 6] }
                    ],
                    language: {
                        search: "_INPUT_",
                        searchPlaceholder: "Search gallery items...",
                        lengthMenu: "Show _MENU_ items",
                        info: "Showing _START_ to _END_ of _TOTAL_ items",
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

        function toggleGalleryComposer(forceState) {
            var card = document.getElementById('gallery-form-section');
            var icon = document.getElementById('toggleGalleryComposerIcon');
            var label = document.getElementById('toggleGalleryComposerText');
            if (!card) return;

            var willShow = typeof forceState === 'boolean' ? forceState : card.classList.contains('d-none');
            card.classList.toggle('d-none', !willShow);

            if (icon) icon.className = willShow ? 'bi bi-dash-lg' : 'bi bi-plus-lg';
            if (label) label.textContent = willShow ? 'Close Form' : 'Add Gallery Item';
            if (willShow) card.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        function syncGalleryCategorySelect() {
            var section = document.getElementById('gallerySectionSelect');
            var cat = document.getElementById('galleryCategorySelect');
            if (!section || !cat) return;
            if (section.value === 'highlight') {
                cat.value = 'highlight';
            } else if (cat.value === 'highlight') {
                cat.value = 'tailoring';
            }
        }

        function previewMainGalleryCover(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    $('#galleryCoverPreviewImg').attr('src', e.target.result);
                    $('#galleryCoverPreviewName').text(input.files[0].name);
                    $('#galleryCoverPreviewBox').removeClass('d-none').addClass('d-flex');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }

        function previewExtraGalleryPhotos(input) {
            var box = $('#extraImagesPreviewList');
            box.empty();
            if (!input.files || !input.files.length) {
                box.addClass('d-none');
                return;
            }
            box.removeClass('d-none');
            Array.from(input.files).forEach(function (file) {
                var reader = new FileReader();
                reader.onload = function (e) {
                    box.append('<img src="' + e.target.result + '" style="width:64px;height:48px;object-fit:cover;border-radius:6px;border:1px solid #303c52;">');
                };
                reader.readAsDataURL(file);
            });
        }
    </script>
</body>

</html>
