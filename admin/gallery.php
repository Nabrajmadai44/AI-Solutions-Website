<?php
/**
 * admin/gallery.php
 * AI-Solutions Admin — Manage Gallery (Upload + Delete)
 */

require_once '../includes/auth.php';
require_once '../config/db.php';

$pdo          = getDBConnection();
$upload_error = '';
$upload_ok    = false;

// ----------------------------------------------------------------
// Handle POST: Image Upload
// ----------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title    = trim(htmlspecialchars($_POST['title']    ?? ''));
    $category = trim(htmlspecialchars($_POST['category'] ?? ''));

    if (empty($title)) {
        $upload_error = 'Image title is required.';
    } elseif (!isset($_FILES['gallery_image']) || $_FILES['gallery_image']['error'] !== UPLOAD_ERR_OK) {
        $upload_error = 'Please select a valid image file to upload.';
    } else {
        $file     = $_FILES['gallery_image'];
        $allowed  = ['jpg', 'jpeg', 'png', 'webp'];
        $ext      = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));

        if (!in_array($ext, $allowed, true)) {
            $upload_error = 'Invalid file type. Allowed types: JPG, JPEG, PNG, WEBP.';
        } elseif ($file['size'] > 5242880) {
            $upload_error = 'File size exceeds the 5MB limit.';
        } else {
            $safe_name  = preg_replace('/[^a-zA-Z0-9._-]/', '_', basename($file['name']));
            $filename   = uniqid() . '_' . $safe_name;
            $uploadDir = dirname(__DIR__) . '/images/gallery/';

            if (!is_dir($uploadDir)) {
                mkdir($uploadDir, 0755, true);
            }

            if (move_uploaded_file($file['tmp_name'], $uploadDir . $filename)) {
                $imagePath = 'images/gallery/' . $filename;
                try {
                    $stmt = $pdo->prepare(
                        "INSERT INTO gallery_images (title, category, image_path)
                         VALUES (:title, :category, :image_path)"
                    );
                    $stmt->execute([
                        ':title'      => $title,
                        ':category'   => $category,
                        ':image_path' => $imagePath,
                    ]);
                    header('Location: gallery.php?uploaded=1');
                    exit();
                } catch (PDOException $e) {
                    $upload_error = 'Database error saving image record.';
                    @unlink($uploadDir . $filename);
                }
            } else {
                $upload_error = 'Failed to move uploaded file. Check directory permissions.';
            }
        }
    }
}

// ----------------------------------------------------------------
// Handle GET: Delete Image
// ----------------------------------------------------------------
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $del_id = (int) $_GET['delete'];
    try {
        $stmt = $pdo->prepare("SELECT image_path FROM gallery_images WHERE id = :id LIMIT 1");
        $stmt->execute([':id' => $del_id]);
        $img = $stmt->fetch();
        if ($img) {
            $full_path = dirname(__DIR__) . '/' . $img['image_path'];
            if (file_exists($full_path)) { @unlink($full_path); }
            $stmt2 = $pdo->prepare("DELETE FROM gallery_images WHERE id = :id");
            $stmt2->execute([':id' => $del_id]);
        }
    } catch (PDOException $e) {}
    header('Location: gallery.php?deleted=1');
    exit();
}

// Fetch all images
$images = [];
try {
    $stmt   = $pdo->query("SELECT * FROM gallery_images ORDER BY uploaded_at DESC");
    $images = $stmt->fetchAll();
} catch (PDOException $e) {}

$categories = ['Events', 'Projects', 'Team'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>/* Theme: apply before paint */
    (function(){var t=localStorage.getItem('ai-solutions-theme');if(t==='light')document.documentElement.setAttribute('data-theme','light');else document.documentElement.removeAttribute('data-theme');}());
    </script>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Manage Gallery | AI-Solutions Admin</title>
    <meta name="robots" content="noindex,nofollow">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/AI-Solutions-Website/css/admin.css">
</head>
<body>

<!-- Navbar -->
<?php require_once __DIR__ . '/../includes/admin_navbar.php'; ?>

<div class="container-fluid px-4 py-4">

    <!-- Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h4 class="fw-800 mb-1" style="font-weight:800;color:#f0f4f8;"><i class="bi bi-images me-2 text-primary"></i>Manage Gallery</h4>
            <p class="text-muted mb-0 small">Upload and manage gallery images for the website.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to Dashboard</a>
    </div>

    <!-- Flash Messages -->
    <?php if (isset($_GET['uploaded'])): ?>
    <div class="alert alert-success alert-dismissible fade show d-flex gap-2 mb-4"><i class="bi bi-check-circle-fill"></i><div>Image uploaded successfully.</div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif (isset($_GET['deleted'])): ?>
    <div class="alert alert-warning alert-dismissible fade show d-flex gap-2 mb-4"><i class="bi bi-trash-fill"></i><div>Image deleted.</div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>
    <?php if (!empty($upload_error)): ?>
    <div class="alert alert-danger alert-dismissible fade show d-flex gap-2 mb-4"><i class="bi bi-exclamation-triangle-fill"></i><div><?php echo htmlspecialchars($upload_error); ?></div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <!-- Upload Form -->
    <div class="card border-0 shadow-sm mb-4" style="border-radius:16px;overflow:hidden;">
        <div class="card-section-header">
            <h5 class="text-white fw-bold mb-0"><i class="bi bi-cloud-upload me-2"></i>Upload New Image</h5>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="gallery.php" enctype="multipart/form-data" novalidate>
                <div class="row g-3 align-items-end">
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Image Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" required placeholder="e.g. AI Demo Day 2026 — Stage">
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                        <select class="form-select" name="category" required>
                            <?php foreach ($categories as $c): ?>
                            <option value="<?php echo $c; ?>"><?php echo $c; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                    <div class="col-md-3">
                        <label class="form-label fw-semibold">Image File <span class="text-danger">*</span></label>
                        <input type="file" class="form-control" name="gallery_image" accept="image/*" required>
                        <div class="form-text">JPG, PNG or WEBP. Max 5MB.</div>
                    </div>
                    <div class="col-md-2">
                        <button type="submit" class="btn btn-primary w-100 py-2 fw-semibold">
                            <i class="bi bi-upload me-2"></i>Upload
                        </button>
                    </div>
                </div>
            </form>
        </div>
    </div>

    <!-- Image Grid -->
    <div class="card border-0 shadow-sm" style="border-radius:16px;overflow:hidden;">
        <div class="p-4 border-bottom d-flex align-items-center justify-content-between">
            <div>
                <h5 class="fw-bold mb-0" style="color:#f0f4f8;">Gallery Images</h5>
                <span class="text-muted small"><?php echo count($images); ?> image(s)</span>
            </div>
        </div>
        <div class="p-4">
            <?php if (empty($images)): ?>
            <div class="text-center py-5 text-muted">
                <i class="bi bi-images fs-1 d-block mb-3 opacity-30"></i>
                <p>No images uploaded yet. Use the form above to add your first image.</p>
            </div>
            <?php else: ?>
            <div class="row g-3">
                <?php foreach ($images as $img):
                    $full_path = dirname(__DIR__) . '/' . $img['image_path'];
                    $file_exists   = file_exists($full_path);
                    $date_fmt      = date('j M Y', strtotime($img['uploaded_at']));
                    $cat_gradients = [
                        'Events'   => 'linear-gradient(135deg,#1e3a8a,#2563eb)',
                        'Projects' => 'linear-gradient(135deg,#065f46,#10b981)',
                        'Team'     => 'linear-gradient(135deg,#4c1d95,#7c3aed)',
                    ];
                    $grad = $cat_gradients[$img['category']] ?? 'linear-gradient(135deg,#374151,#6b7280)';
                ?>
                <div class="col-lg-3 col-md-4 col-sm-6">
                    <div class="img-card">
                        <?php if ($file_exists): ?>
                        <img src="/AI-Solutions-Website/<?= htmlspecialchars($img['image_path']) ?>"
                             alt="<?php echo htmlspecialchars($img['title']); ?>"
                             class="gallery-thumb">
                        <?php else: ?>
                        <div class="gallery-placeholder" style="background:<?php echo $grad; ?>;">
                            <i class="bi bi-image"></i>
                        </div>
                        <?php endif; ?>
                        <div class="p-3">
                            <div class="fw-semibold mb-1" style="font-size:.88rem;"><?php echo htmlspecialchars($img['title']); ?></div>
                            <div class="d-flex align-items-center justify-content-between">
                                <div class="d-flex align-items-center gap-2">
                                    <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1" style="font-size:.7rem;"><?php echo htmlspecialchars($img['category']); ?></span>
                                    <span class="text-muted" style="font-size:.72rem;"><?php echo $date_fmt; ?></span>
                                </div>
                                <a href="gallery.php?delete=<?php echo (int)$img['id']; ?>"
                                   class="btn btn-outline-danger btn-sm" style="padding:.2rem .5rem;"
                                   onclick="return confirm('Delete this image permanently?');" title="Delete">
                                    <i class="bi bi-trash-fill" style="font-size:.75rem;"></i>
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
                <?php endforeach; ?>
            </div>
            <?php endif; ?>
        </div>
    </div>

</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/AI-Solutions-Website/js/script.js"></script>
</body>
</html>
