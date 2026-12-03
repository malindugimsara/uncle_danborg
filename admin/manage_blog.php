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
    if ($_GET['msg'] == 'added') $msg = "<div class='alert alert-success alert-dismissible fade show border-0 shadow-sm'><i class='bi bi-check-circle-fill me-2'></i>Article published successfully!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    if ($_GET['msg'] == 'updated') $msg = "<div class='alert alert-success alert-dismissible fade show border-0 shadow-sm'><i class='bi bi-check-circle-fill me-2'></i>Article updated successfully!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    if ($_GET['msg'] == 'published' || $_GET['msg'] == 'unhidden') $msg = "<div class='alert alert-success alert-dismissible fade show border-0 shadow-sm'><i class='bi bi-eye-fill me-2'></i>Article published live on website!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    if ($_GET['msg'] == 'unpublished' || $_GET['msg'] == 'hidden') $msg = "<div class='alert alert-info alert-dismissible fade show border-0 shadow-sm'><i class='bi bi-eye-slash-fill me-2'></i>Article hidden from public view!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
    if ($_GET['msg'] == 'deleted') $msg = "<div class='alert alert-danger alert-dismissible fade show border-0 shadow-sm'><i class='bi bi-trash3-fill me-2'></i>Article removed from website and list!<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
}

// Uncle Danborg Style Journal Categories Mapping (shared with includes/config.php)
$cat_names = get_blog_categories();

// Helper slugify function
function slugify($text) {
    $text = preg_replace('~[^\pL\d]+~u', '-', $text);
    $text = iconv('utf-8', 'us-ascii//TRANSLIT', $text);
    $text = preg_replace('~[^-\w]+~', '', $text);
    $text = trim($text, '-');
    $text = preg_replace('~-+~', '-', $text);
    $text = strtolower($text);
    return empty($text) ? 'article-' . time() : $text;
}

// 1. Toggle Publish / Hide Status
if (isset($_GET['toggle_publish']) && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $status = (int) $_GET['toggle_publish'];
    $new_status = ($status == 1) ? 0 : 1;
    $stmt = $conn->prepare("UPDATE blog_posts SET is_published = ? WHERE id = ?");
    $stmt->execute([$new_status, $id]);

    if ((!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) === 'xmlhttprequest') || isset($_GET['ajax'])) {
        header('Content-Type: application/json');
        echo json_encode(['status' => 'success', 'new_status' => $new_status]);
        exit;
    }

    $msg_type = ($new_status == 1) ? 'unhidden' : 'hidden';
    header("Location: manage_blog.php?msg=" . $msg_type);
    exit;
}

// 2. Toggle Featured Status
if (isset($_GET['toggle_featured']) && isset($_GET['id'])) {
    $id = (int) $_GET['id'];
    $status = (int) $_GET['toggle_featured'];
    $new_status = ($status == 1) ? 0 : 1;

    $stmt = $conn->prepare("UPDATE blog_posts SET is_featured = ? WHERE id = ?");
    $stmt->execute([$new_status, $id]);

    header("Location: manage_blog.php?msg=updated");
    exit;
}

// 3. Soft-Delete Article (Preserves row in MySQL, hides from public & admin UI)
if (isset($_GET['delete'])) {
    $id = (int) $_GET['delete'];
    $delStmt = $conn->prepare("UPDATE blog_posts SET deleted_at = NOW(), is_published = 0 WHERE id = ?");
    $delStmt->execute([$id]);

    header("Location: manage_blog.php?msg=deleted");
    exit;
}

// Edit Mode Check
$edit_mode = false;
$edit_data = null;
if (isset($_GET['edit'])) {
    $edit_id = (int) $_GET['edit'];
    $stmt = $conn->prepare("SELECT * FROM blog_posts WHERE id = ?");
    $stmt->execute([$edit_id]);
    $edit_data = $stmt->fetch(PDO::FETCH_ASSOC);
    if ($edit_data) {
        $edit_mode = true;
    }
}

// Add or Update Article POST Handler
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title         = trim($_POST['title'] ?? '');
    $category_slug = trim($_POST['category_slug'] ?? 'tailoring');
    $category_name = $cat_names[$category_slug] ?? 'Tailoring Tips';
    $author_name   = trim($_POST['author_name'] ?? 'Uncle Danborg Atelier');
    $author_role   = trim($_POST['author_role'] ?? 'Tailoring & Styling Team');
    $read_time     = trim($_POST['read_time'] ?? '4 Min Read');
    $excerpt       = trim($_POST['excerpt'] ?? '');
    $content       = trim($_POST['content'] ?? '');
    $highlights_raw = trim($_POST['highlights'] ?? '');
    $highlights_arr = array_values(array_filter(
        array_map('trim', preg_split('/\r\n|\r|\n/', $highlights_raw) ?: []),
        fn(string $v): bool => $v !== ''
    ));
    $highlights_json = !empty($highlights_arr) ? json_encode($highlights_arr, JSON_UNESCAPED_UNICODE) : null;
    $is_featured   = isset($_POST['is_featured']) ? 1 : 0;
    $is_published  = isset($_POST['is_published']) ? 1 : 0;

    $slug_raw = !empty($_POST['slug']) ? trim($_POST['slug']) : $title;
    $slug = slugify($slug_raw);

    $target_dir = "../uploads/blog/";
    if (!file_exists($target_dir)) {
        @mkdir($target_dir, 0777, true);
    }

    if (isset($_POST['update_article'])) {
        $id = (int) $_POST['article_id'];

        // Retrieve existing article from DB to preserve its image and other unmodified data
        $currStmt = $conn->prepare("SELECT * FROM blog_posts WHERE id = ?");
        $currStmt->execute([$id]);
        $currArticle = $currStmt->fetch(PDO::FETCH_ASSOC);

        if (!$currArticle) {
            $msg = "<div class='alert alert-danger'>Article not found.</div>";
        } else {
            $chkStmt = $conn->prepare("SELECT id FROM blog_posts WHERE slug = ? AND id != ?");
            $chkStmt->execute([$slug, $id]);
            if ($chkStmt->fetch()) {
                $slug .= '-' . $id;
            }

            // CRITICAL: Preserve existing cover image unless a new valid image file is uploaded!
            $cover_image = !empty($currArticle['cover_image']) ? $currArticle['cover_image'] : 'assets/images/hero/hero-3.jpg';
            $allowed_exts  = ['jpg', 'jpeg', 'png', 'webp'];
            $allowed_mimes = ['image/jpeg', 'image/png', 'image/webp'];
            $upload_error  = false;

            if (isset($_FILES["image"]) && $_FILES["image"]["error"] === 0) {
                $ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
                $finfo = finfo_open(FILEINFO_MIME_TYPE);
                $mime = finfo_file($finfo, $_FILES["image"]["tmp_name"]);
                finfo_close($finfo);

                if (!in_array($ext, $allowed_exts) || !in_array($mime, $allowed_mimes)) {
                    $msg = "<div class='alert alert-danger alert-dismissible fade show border-0 shadow-sm'><i class='bi bi-exclamation-octagon-fill me-2'></i>Invalid file format! Only <strong>.jpg</strong>, <strong>.jpeg</strong>, <strong>.webp</strong>, and <strong>.png</strong> image files are accepted.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
                    $upload_error = true;
                } else {
                    $image_name = 'ud_blog_' . time() . '_' . rand(100, 999) . '.' . $ext;
                    $target_file = $target_dir . $image_name;
                    if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                        // Delete old uploaded image file if it was a user upload
                        if (!empty($currArticle['cover_image']) && strpos($currArticle['cover_image'], 'uploads/') === 0 && file_exists("../" . $currArticle['cover_image'])) {
                            @unlink("../" . $currArticle['cover_image']);
                        }
                        $cover_image = "uploads/blog/" . $image_name;
                    }
                }
            }

            if (!$upload_error) {
                $sql = "UPDATE blog_posts SET 
                        title = ?, 
                        slug = ?,
                        category = ?, 
                        category_slug = ?, 
                        author_name = ?,
                        author_role = ?,
                        read_time = ?, 
                        excerpt = ?, 
                        content = ?,
                        highlights = ?,
                        cover_image = ?,
                        is_featured = ?,
                        is_published = ?
                        WHERE id = ?";

                $stmt = $conn->prepare($sql);
                if ($stmt->execute([$title, $slug, $category_name, $category_slug, $author_name, $author_role, $read_time, $excerpt, $content, $highlights_json, $cover_image, $is_featured, $is_published, $id])) {
                    header("Location: manage_blog.php?msg=updated");
                    exit;
                } else {
                    $msg = "<div class='alert alert-danger'>Failed to update article.</div>";
                }
            }
        }
    } elseif (isset($_POST['add_article'])) {
        $chkStmt = $conn->prepare("SELECT id FROM blog_posts WHERE slug = ?");
        $chkStmt->execute([$slug]);
        if ($chkStmt->fetch()) {
            $slug .= '-' . time();
        }

        $cover_image = "assets/images/hero/hero-3.jpg";
        $allowed_exts  = ['jpg', 'jpeg', 'png', 'webp'];
        $allowed_mimes = ['image/jpeg', 'image/png', 'image/webp'];
        $upload_error  = false;

        if (isset($_FILES["image"]) && $_FILES["image"]["error"] === 0) {
            $ext = strtolower(pathinfo($_FILES["image"]["name"], PATHINFO_EXTENSION));
            $finfo = finfo_open(FILEINFO_MIME_TYPE);
            $mime = finfo_file($finfo, $_FILES["image"]["tmp_name"]);
            finfo_close($finfo);

            if (!in_array($ext, $allowed_exts) || !in_array($mime, $allowed_mimes)) {
                $msg = "<div class='alert alert-danger alert-dismissible fade show border-0 shadow-sm'><i class='bi bi-exclamation-octagon-fill me-2'></i>Invalid file format! Only <strong>.jpg</strong>, <strong>.jpeg</strong>, <strong>.webp</strong>, and <strong>.png</strong> image files are accepted.<button type='button' class='btn-close' data-bs-dismiss='alert'></button></div>";
                $upload_error = true;
            } else {
                $image_name = 'ud_blog_' . time() . '_' . rand(100, 999) . '.' . $ext;
                $target_file = $target_dir . $image_name;
                if (move_uploaded_file($_FILES["image"]["tmp_name"], $target_file)) {
                    $cover_image = "uploads/blog/" . $image_name;
                }
            }
        }

        if (!$upload_error) {
            $sql = "INSERT INTO blog_posts 
                    (title, slug, category, category_slug, author_name, author_role, read_time, cover_image, excerpt, content, highlights, is_featured, is_published, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, ?, NOW())";

            $stmt = $conn->prepare($sql);
            if ($stmt->execute([$title, $slug, $category_name, $category_slug, $author_name, $author_role, $read_time, $cover_image, $excerpt, $content, $highlights_json, $is_featured, $is_published])) {
                header("Location: manage_blog.php?msg=added");
                exit;
            } else {
                $msg = "<div class='alert alert-danger'>Database error: Failed to save article.</div>";
            }
        }
    }
}

$view         = 'active';
$count_active = 0;
$articles     = [];

try {
    $stmt         = $conn->query("SELECT * FROM blog_posts WHERE deleted_at IS NULL ORDER BY id ASC");
    $articles     = $stmt ? $stmt->fetchAll(PDO::FETCH_ASSOC) : [];
    $count_active = count($articles);
} catch (PDOException $e) {
    $articles = [];
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Style Journal | Uncle Danborg Tailoring</title>

    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Cinzel:wght@600;700&family=Plus+Jakarta+Sans:wght@400;500;600;700;800&family=Poppins:wght@400;500;600;700;800&display=swap" rel="stylesheet">

    <!-- CSS Dependencies -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link rel="stylesheet" href="admin.css?v=<?php echo filemtime(__DIR__ . '/admin.css'); ?>">

    <!-- Summernote Rich Text Editor CSS -->
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.css">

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
                            Manage Style Journal
                        </h2>
                        <p class="text-muted m-0" style="font-size: 14px;">Publish bespoke tailoring guides, rental advice, and menswear care articles for Uncle Danborg.</p>
                    </div>
                    <div class="d-flex gap-2">
                        <a href="../blog.php" target="_blank" class="btn btn-outline-light btn-sm rounded-pill px-3 d-inline-flex align-items-center">
                            <i class="bi bi-globe2 me-1"></i> View Live Blog
                        </a>
                        <?php if (!$edit_mode && $view === 'active'): ?>
                        <?php $composerOpen = ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($msg)) || isset($_GET['compose']); ?>
                        <button type="button" class="btn-ca-primary" id="toggleComposerBtn" onclick="toggleBlogComposer()">
                            <i class="bi <?php echo $composerOpen ? 'bi-dash-lg' : 'bi-plus-lg'; ?>" id="toggleComposerIcon"></i>
                            <span id="toggleComposerText"><?php echo $composerOpen ? 'Close Composer' : 'Write New Article'; ?></span>
                        </button>
                        <?php endif; ?>
                    </div>
                </div>

                <?php echo $msg; ?>

                <?php if ($view === 'active' || $edit_mode): ?>
                <?php $showFormInitially = $edit_mode || ($_SERVER['REQUEST_METHOD'] === 'POST' && !empty($msg)) || isset($_GET['compose']); ?>
                <!-- Editorial Article Form Card (Add / Edit) -->
                <div class="article-form-card <?php echo $showFormInitially ? '' : 'd-none'; ?>" id="form-section">
                    <div class="article-form-header">
                        <div class="d-flex align-items-center gap-3">
                            <div class="form-header-icon">
                                <i class="bi <?php echo $edit_mode ? 'bi-pencil-square' : 'bi-journal-plus'; ?>"></i>
                            </div>
                            <div>
                                <h3 class="form-header-title">
                                    <?php echo $edit_mode ? 'Edit Article #' . sprintf('%02d', $edit_data['id']) : 'Publish New Style Journal Article'; ?>
                                </h3>
                                <p class="form-header-subtitle">
                                    <?php echo $edit_mode ? 'Refine your tailoring guide, metadata, category, or spotlight status.' : 'Fill out the 4 quick steps below to publish a new article on your Style Journal.'; ?>
                                </p>
                            </div>
                        </div>
                        <?php if ($edit_mode): ?>
                            <a href="manage_blog.php" class="btn-cancel-edit">
                                <i class="bi bi-x-circle"></i> Cancel Edit
                            </a>
                        <?php else: ?>
                            <button type="button" class="btn-cancel-edit" onclick="toggleBlogComposer(false)">
                                <i class="bi bi-x-circle"></i> Close Composer
                            </button>
                        <?php endif; ?>
                    </div>

                    <form action="manage_blog.php" method="POST" enctype="multipart/form-data">
                        <?php if ($edit_mode): ?>
                            <input type="hidden" name="article_id" value="<?php echo $edit_data['id']; ?>">
                            <input type="hidden" name="existing_cover_image" value="<?php echo htmlspecialchars($edit_data['cover_image'] ?? ''); ?>">
                        <?php endif; ?>

                        <!-- Section 1: Core Article Information -->
                        <div class="form-section-box">
                            <div class="form-section-title">
                                <span class="step-badge">01</span>
                                <span>Article Identity &amp; Headline</span>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-7">
                                    <label class="form-label-custom">
                                        <i class="bi bi-fonts"></i> Article Title *
                                    </label>
                                    <input type="text" name="title" class="form-control form-control-luxury" placeholder="e.g. How to Choose the Right Wedding Suit for Sri Lanka's Climate"
                                        value="<?php echo htmlspecialchars($edit_data['title'] ?? ''); ?>" required>
                                </div>
                                <div class="col-md-5">
                                    <label class="form-label-custom">
                                        <i class="bi bi-link-45deg"></i> Custom SEO URL Slug (Optional)
                                    </label>
                                    <div class="slug-preview-box">
                                        <span class="slug-prefix">URL Slug:</span>
                                        <input type="text" name="slug" class="form-control slug-input" placeholder="auto-generated-from-title"
                                            value="<?php echo htmlspecialchars($edit_data['slug'] ?? ''); ?>">
                                    </div>
                                    <small class="text-muted d-block mt-2" style="font-size: 11.5px;">Leave empty to automatically build a clean URL from the title.</small>
                                </div>
                            </div>
                        </div>

                        <!-- Section 2: Taxonomy, Author & Metadata -->
                        <div class="form-section-box">
                            <div class="form-section-title">
                                <span class="step-badge">02</span>
                                <span>Category, Author &amp; Read Time</span>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-4">
                                    <label class="form-label-custom">
                                        <i class="bi bi-folder2-open"></i> Journal Category *
                                    </label>
                                    <select name="category_slug" class="form-select form-control-luxury" required>
                                        <?php
                                        $selected_cat = $edit_data['category_slug'] ?? 'tailoring';
                                        foreach ($cat_names as $slug => $cname):
                                        ?>
                                            <option value="<?php echo $slug; ?>" <?php echo ($selected_cat === $slug) ? 'selected' : ''; ?>>
                                                <?php echo $cname; ?>
                                            </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label-custom">
                                        <i class="bi bi-person-badge"></i> Author / Desk Name
                                    </label>
                                    <input type="text" name="author_name" class="form-control form-control-luxury" placeholder="e.g. Uncle Danborg Atelier"
                                        value="<?php echo htmlspecialchars($edit_data['author_name'] ?? 'Uncle Danborg Atelier'); ?>">
                                </div>

                                <div class="col-md-4">
                                    <label class="form-label-custom">
                                        <i class="bi bi-clock-history"></i> Estimated Read Time
                                    </label>
                                    <input type="text" name="read_time" class="form-control form-control-luxury" placeholder="e.g. 4 min read"
                                        value="<?php echo htmlspecialchars($edit_data['read_time'] ?? '4 min read'); ?>" required>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label-custom">
                                        <i class="bi bi-briefcase"></i> Author Title / Division
                                    </label>
                                    <input type="text" name="author_role" class="form-control form-control-luxury" placeholder="e.g. Tailoring &amp; Styling Team"
                                        value="<?php echo htmlspecialchars($edit_data['author_role'] ?? 'Tailoring & Styling Team'); ?>">
                                </div>
                            </div>
                        </div>

                        <!-- Section 3: Visual Cover & Media -->
                        <div class="form-section-box">
                            <div class="form-section-title">
                                <span class="step-badge">03</span>
                                <span>Editorial Cover Image</span>
                            </div>

                            <div class="cover-upload-box">
                                <div class="d-flex justify-content-between align-items-center flex-wrap gap-2 mb-2">
                                    <label class="form-label-custom mb-0">
                                        <i class="bi bi-cloud-arrow-up"></i> Upload High-Resolution Cover Image
                                    </label>
                                    <div class="d-flex align-items-center gap-1">
                                        <span class="text-muted small me-1">Allowed formats:</span>
                                        <span class="format-badge">.JPG</span>
                                        <span class="format-badge">.PNG</span>
                                        <span class="format-badge">.WEBP</span>
                                    </div>
                                </div>
                                <input type="file" name="image" id="coverImageInput" class="form-control form-control-luxury" accept=".jpg,.jpeg,.png,.webp" onchange="previewCoverImage(this)">
                                <div class="small text-muted mt-2" style="font-size: 12px;">
                                    <i class="bi bi-info-circle me-1"></i> Recommended: 16:9 landscape aspect ratio (1200x675px or 1920x1080px). Only JPG, PNG, and WEBP files are accepted.
                                </div>

                                <!-- Live Upload Preview Container -->
                                <div id="coverPreviewContainer" class="cover-preview-frame <?php echo ($edit_mode && !empty($edit_data['cover_image'])) ? '' : 'd-none'; ?>">
                                    <img id="coverPreviewImg" src="<?php echo ($edit_mode && !empty($edit_data['cover_image'])) ? '../' . htmlspecialchars($edit_data['cover_image']) : ''; ?>" class="cover-preview-img" alt="Cover Preview" onerror="this.src='../assets/images/logos/logo.jpg'">
                                    <div>
                                        <div class="fw-bold small text-light" id="coverPreviewFilename">
                                            <?php echo ($edit_mode && !empty($edit_data['cover_image'])) ? basename($edit_data['cover_image']) : 'Selected Image Preview'; ?>
                                        </div>
                                        <span class="badge bg-danger-subtle text-danger small mt-1">Ready for display</span>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <!-- Section 4: Summary & Full Article Content -->
                        <div class="form-section-box">
                            <div class="form-section-title">
                                <span class="step-badge">04</span>
                                <span>Summary, Article Content &amp; Key Takeaways</span>
                            </div>

                            <div class="row g-3">
                                <div class="col-md-12">
                                    <label class="form-label-custom">
                                        <i class="bi bi-card-text"></i> Short Excerpt (Meta Description &amp; Card Summary) *
                                    </label>
                                    <textarea name="excerpt" class="form-control form-control-luxury" rows="2" placeholder="Concise 1-2 sentence summary shown on blog cards and previews..." required><?php echo htmlspecialchars($edit_data['excerpt'] ?? ''); ?></textarea>
                                </div>

                                <div class="col-md-12">
                                    <div class="d-flex justify-content-between align-items-center mb-2 flex-wrap gap-1">
                                        <label class="form-label-custom mb-0">
                                            <i class="bi bi-pen"></i> Full Article Content (Rich Text Editor) *
                                        </label>
                                        <span class="text-muted small" style="font-size: 11.5px;">
                                            <i class="bi bi-check2-circle text-danger me-1"></i>Headings, Bullet Lists, Blockquotes &amp; Formatting supported
                                        </span>
                                    </div>
                                    <textarea name="content" id="articleContentEditor" class="form-control" rows="12" placeholder="Write your full tailoring or styling guide here..." required><?php echo htmlspecialchars($edit_data['content'] ?? ''); ?></textarea>
                                </div>

                                <div class="col-md-12">
                                    <label class="form-label-custom">
                                        <i class="bi bi-scissors"></i> Key Atelier Takeaways (Optional — one takeaway per line)
                                    </label>
                                    <?php
                                    $highlightsText = '';
                                    if (!empty($edit_data['highlights'])) {
                                        $decodedH = json_decode((string) $edit_data['highlights'], true);
                                        $highlightsText = is_array($decodedH) ? implode("\n", $decodedH) : (string) $edit_data['highlights'];
                                    }
                                    ?>
                                    <textarea name="highlights" class="form-control form-control-luxury" rows="3" placeholder="e.g. Choose lightweight tropical wool for airflow.&#10;Schedule your first fitting 3–4 weeks ahead."><?php echo htmlspecialchars($highlightsText); ?></textarea>
                                </div>
                            </div>
                        </div>

                        <!-- Section 5: Visibility Controls & Action Button -->
                        <div class="form-action-bar">
                            <div class="d-flex align-items-center gap-4 flex-wrap">
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_featured" id="is_featured" value="1" <?php echo (!empty($edit_data['is_featured'])) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="is_featured" style="font-size: 13.5px; color: #e4e4e7;">
                                        <i class="bi bi-star-fill text-warning me-1"></i> Spotlight Featured Article
                                    </label>
                                </div>
                                <div class="form-check form-switch">
                                    <input class="form-check-input" type="checkbox" name="is_published" id="is_published" value="1" <?php echo (!isset($edit_data) || !empty($edit_data['is_published'])) ? 'checked' : ''; ?>>
                                    <label class="form-check-label fw-semibold" for="is_published" style="font-size: 13.5px; color: #e4e4e7;">
                                        <i class="bi bi-eye-fill text-danger me-1"></i> Published (Live on Website)
                                    </label>
                                </div>
                            </div>

                            <div>
                                <?php if ($edit_mode): ?>
                                    <button type="submit" name="update_article" class="btn-publish-luxury">
                                        <i class="bi bi-floppy2-fill"></i> Update Article #<?php echo sprintf('%02d', $edit_data['id']); ?>
                                    </button>
                                <?php else: ?>
                                    <button type="submit" name="add_article" class="btn-publish-luxury">
                                        <i class="bi bi-send-fill"></i> Publish Article
                                    </button>
                                <?php endif; ?>
                            </div>
                        </div>
                    </form>
                </div>
                <?php endif; ?>

                <!-- Articles Table Card -->
                <div class="custom-card">
                    <div class="card-custom-header">
                        <div class="card-custom-title">
                            <i class="bi bi-journal-richtext" style="color: #C81E2B;"></i>
                            <span>Style Journal Articles</span>
                            <span class="count-pill"><?php echo $count_active; ?></span>
                        </div>
                    </div>
                    <div class="table-responsive">
                        <table id="blogTable" class="table table-hover align-middle">
                            <thead class="table-light">
                                <tr>
                                    <th style="width: 75px; text-align: center;">ID</th>
                                    <th style="width: 90px;">Cover</th>
                                    <th>Title &amp; Summary</th>
                                    <th>Category</th>
                                    <th>Read Time</th>
                                    <th style="width: 115px;">Status</th>
                                    <th style="width: 150px;" class="text-end">Actions</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php if (empty($articles)): ?>
                                    <tr>
                                        <td colspan="7" class="text-center py-5 text-muted">
                                            <i class="bi bi-journal-text fs-2 d-block mb-2 text-danger"></i>
                                            No blog articles published yet. Write your first style guide above!
                                        </td>
                                    </tr>
                                <?php else: ?>
                                    <?php foreach ($articles as $idx => $art): ?>
                                        <?php $displayNo = $idx + 1; ?>
                                        <tr>
                                            <td class="text-center" data-order="<?php echo $displayNo; ?>">
                                                <span class="badge-article-id">#<?php echo sprintf('%02d', $displayNo); ?></span>
                                            </td>
                                            <td>
                                                <img src="../<?php echo htmlspecialchars($art['cover_image']); ?>" 
                                                     alt="Cover" 
                                                     style="width: 74px; height: 46px; object-fit: cover; border-radius: 8px; border: 1px solid rgba(255, 255, 255, 0.14);"
                                                     onerror="this.src='../assets/images/logos/logo.jpg'">
                                            </td>
                                            <td>
                                                <div class="d-flex align-items-center gap-2 mb-1">
                                                    <?php if (!empty($art['is_featured'])): ?>
                                                        <span class="badge bg-warning text-dark"><i class="bi bi-star-fill me-1"></i>Spotlight</span>
                                                    <?php endif; ?>
                                                    <a href="../post.php?slug=<?php echo urlencode($art['slug']); ?>" target="_blank" class="fw-bold text-light text-decoration-none">
                                                        <?php echo htmlspecialchars($art['title']); ?>
                                                    </a>
                                                </div>
                                                <small class="text-muted d-block text-truncate" style="max-width: 480px;">
                                                    <?php echo htmlspecialchars($art['excerpt']); ?>
                                                </small>
                                                <small class="text-muted" style="font-size: 11px;">
                                                    <i class="bi bi-calendar3 me-1"></i><?php echo date('M d, Y', strtotime($art['created_at'])); ?> &middot; 
                                                    <i class="bi bi-person-fill me-1"></i><?php echo htmlspecialchars($art['author_name']); ?>
                                                </small>
                                            </td>
                                            <td>
                                                <span class="badge-service">
                                                    <?php echo htmlspecialchars($art['category']); ?>
                                                </span>
                                            </td>
                                            <td><span class="text-muted small"><?php echo htmlspecialchars($art['read_time']); ?></span></td>
                                            <td>
                                                <?php if ($art['is_published'] == 1): ?>
                                                    <a href="manage_blog.php?toggle_publish=1&id=<?php echo $art['id']; ?>" class="badge-published text-decoration-none" data-active-text="Published" data-inactive-text="Hidden" title="Click to Hide">
                                                        <i class="bi bi-eye-fill me-1"></i> Published
                                                    </a>
                                                <?php else: ?>
                                                    <a href="manage_blog.php?toggle_publish=0&id=<?php echo $art['id']; ?>" class="badge-hidden text-decoration-none" data-active-text="Published" data-inactive-text="Hidden" title="Click to Publish">
                                                        <i class="bi bi-eye-slash-fill me-1"></i> Hidden
                                                    </a>
                                                <?php endif; ?>
                                            </td>
                                            <td class="text-end">
                                                <div class="d-flex align-items-center justify-content-end gap-1">
                                                    <a href="../post.php?slug=<?php echo urlencode($art['slug']); ?>" target="_blank" class="btn-action btn-action-view" title="Preview Article">
                                                        <i class="bi bi-box-arrow-up-right"></i>
                                                    </a>
                                                    <a href="manage_blog.php?edit=<?php echo $art['id']; ?>#form-section" class="btn-action btn-action-edit" title="Edit Article">
                                                        <i class="bi bi-pencil-square"></i>
                                                    </a>
                                                    <a href="manage_blog.php?toggle_publish=<?php echo $art['is_published']; ?>&id=<?php echo $art['id']; ?>" class="btn-action <?php echo ($art['is_published'] == 1) ? 'btn-action-hide' : 'btn-action-publish'; ?>" title="<?php echo ($art['is_published'] == 1) ? 'Hide Article' : 'Publish Article'; ?>">
                                                        <i class="bi bi-<?php echo ($art['is_published'] == 1) ? 'eye-slash' : 'eye'; ?>"></i>
                                                    </a>
                                                    <a href="manage_blog.php?delete=<?php echo $art['id']; ?>" class="btn-action btn-action-delete" data-item-name="<?php echo htmlspecialchars($art['title']); ?>" title="Delete Article">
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

    <!-- Summernote Rich Text Editor JS -->
    <script src="https://cdn.jsdelivr.net/npm/summernote@0.8.20/dist/summernote-lite.min.js"></script>

    <!-- Core Admin Interaction Engine -->
    <script src="admin.js"></script>

    <script>
        $(document).ready(function () {
            // Initialize Summernote Rich Text Editor
            if ($('#articleContentEditor').length) {
                $('#articleContentEditor').summernote({
                    placeholder: '<p>Compose your tailoring guide or styling tips here. Add headings, paragraphs, bullet points, or blockquotes...</p>',
                    tabsize: 2,
                    height: 380,
                    minHeight: 260,
                    toolbar: [
                        ['style', ['style']],
                        ['font', ['bold', 'italic', 'underline', 'strikethrough', 'clear']],
                        ['fontname', ['fontname']],
                        ['color', ['color']],
                        ['para', ['ul', 'ol', 'paragraph']],
                        ['table', ['table']],
                        ['insert', ['link', 'picture', 'hr']],
                        ['view', ['fullscreen', 'codeview', 'help']]
                    ],
                    styleTags: [
                        'p',
                        { title: 'Blockquote', tag: 'blockquote', className: 'blockquote', value: 'blockquote' },
                        'pre', 'h2', 'h3', 'h4', 'h5', 'h6'
                    ]
                });

                // Ensure Summernote HTML is synchronized to textarea before form submission
                $('form').on('submit', function () {
                    var htmlContent = $('#articleContentEditor').summernote('code');
                    $('#articleContentEditor').val(htmlContent);
                });
            }

            // Initialize DataTables
            if ($('#blogTable tbody tr').length > 1 || $('#blogTable tbody tr td').length > 1) {
                $('#blogTable').DataTable({
                    order: [[0, 'asc']],
                    pageLength: 10,
                    lengthMenu: [[10, 25, 50, -1], [10, 25, 50, "All"]],
                    language: {
                        search: "_INPUT_",
                        searchPlaceholder: "Search articles...",
                        lengthMenu: "Show _MENU_ articles",
                        info: "Showing _START_ to _END_ of _TOTAL_ articles",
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

        // Toggle collapsible Article Composer card
        function toggleBlogComposer(forceState) {
            var card = document.getElementById('form-section');
            var icon = document.getElementById('toggleComposerIcon');
            var label = document.getElementById('toggleComposerText');
            if (!card) return;

            var willShow = typeof forceState === 'boolean' ? forceState : card.classList.contains('d-none');
            card.classList.toggle('d-none', !willShow);

            if (icon) {
                icon.className = willShow ? 'bi bi-dash-lg' : 'bi bi-plus-lg';
            }
            if (label) {
                label.textContent = willShow ? 'Close Composer' : 'Write New Article';
            }
            if (willShow) {
                card.scrollIntoView({ behavior: 'smooth', block: 'start' });
            }
        }

        // Live cover image upload preview
        function previewCoverImage(input) {
            if (input.files && input.files[0]) {
                var reader = new FileReader();
                reader.onload = function(e) {
                    $('#coverPreviewImg').attr('src', e.target.result);
                    $('#coverPreviewFilename').text(input.files[0].name);
                    $('#coverPreviewContainer').removeClass('d-none').addClass('d-flex');
                };
                reader.readAsDataURL(input.files[0]);
            }
        }
    </script>
</body>

</html>