<?php
/**
 * admin/articles.php
 * AI-Solutions Admin — Manage Articles (CRUD list)
 */

require_once '../includes/auth.php';
require_once '../config/db.php';

$pdo = getDBConnection();

// Handle GET delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    $del_id = (int) $_GET['delete'];
    try {
        $stmt = $pdo->prepare("DELETE FROM articles WHERE id = :id");
        $stmt->execute([':id' => $del_id]);
    } catch (PDOException $e) {}
    header('Location: articles.php?deleted=1');
    exit();
}

// Handle GET toggle publish
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    $tog_id = (int) $_GET['toggle'];
    try {
        $stmt = $pdo->prepare("UPDATE articles SET is_published = NOT is_published WHERE id = :id");
        $stmt->execute([':id' => $tog_id]);
    } catch (PDOException $e) {}
    header('Location: articles.php?toggled=1');
    exit();
}

// Fetch all articles
$articles = [];
try {
    $stmt = $pdo->query("SELECT id, title, category, author, published_date, is_published FROM articles ORDER BY created_at DESC");
    $articles = $stmt->fetchAll();
} catch (PDOException $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>/* Theme: apply before paint */
    (function(){var t=localStorage.getItem('ai-solutions-theme');if(t==='light')document.documentElement.setAttribute('data-theme','light');else document.documentElement.removeAttribute('data-theme');}());
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Articles | AI-Solutions Admin</title>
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

    <!-- Page Header -->
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h4 class="fw-800 mb-1" style="font-weight:800;color:#f0f4f8;">
                <i class="bi bi-newspaper me-2 text-primary"></i>Manage Articles
            </h4>
            <p class="text-muted mb-0 small">Create, edit and manage website articles.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm">
                <i class="bi bi-arrow-left me-1"></i>Back to Dashboard
            </a>
            <a href="article_add.php" class="btn btn-success btn-sm px-3">
                <i class="bi bi-plus-lg me-1"></i>Add New Article
            </a>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if (isset($_GET['added'])): ?>
    <div class="alert alert-success alert-dismissible fade show d-flex gap-2 mb-4" role="alert">
        <i class="bi bi-check-circle-fill"></i><div>Article added successfully.</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php elseif (isset($_GET['updated'])): ?>
    <div class="alert alert-info alert-dismissible fade show d-flex gap-2 mb-4" role="alert">
        <i class="bi bi-pencil-fill"></i><div>Article updated successfully.</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php elseif (isset($_GET['deleted'])): ?>
    <div class="alert alert-warning alert-dismissible fade show d-flex gap-2 mb-4" role="alert">
        <i class="bi bi-trash-fill"></i><div>Article deleted.</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php elseif (isset($_GET['toggled'])): ?>
    <div class="alert alert-secondary alert-dismissible fade show d-flex gap-2 mb-4" role="alert">
        <i class="bi bi-toggle-on"></i><div>Article publish status updated.</div>
        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
    </div>
    <?php endif; ?>

    <!-- Table Card -->
    <div class="table-card">
        <div class="p-4 border-bottom d-flex align-items-center justify-content-between">
            <div>
                <h5 class="fw-bold mb-0" style="color:#f0f4f8;">All Articles</h5>
                <span class="text-muted small"><?php echo count($articles); ?> record(s)</span>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Category</th>
                        <th>Author</th>
                        <th>Published Date</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($articles)): ?>
                    <tr>
                        <td colspan="7" class="text-center py-5 text-muted">
                            <i class="bi bi-inbox fs-1 d-block mb-2 opacity-30"></i>No articles found.
                        </td>
                    </tr>
                <?php else: ?>
                    <?php foreach ($articles as $art):
                        $date_fmt = date('j M Y', strtotime($art['published_date']));
                    ?>
                    <tr>
                        <td class="fw-semibold text-muted"><?php echo (int)$art['id']; ?></td>
                        <td>
                            <span class="text-trunc fw-semibold" title="<?php echo htmlspecialchars($art['title']); ?>">
                                <?php echo htmlspecialchars($art['title']); ?>
                            </span>
                        </td>
                        <td>
                            <span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1">
                                <?php echo htmlspecialchars($art['category']); ?>
                            </span>
                        </td>
                        <td class="text-muted small"><?php echo htmlspecialchars($art['author']); ?></td>
                        <td class="text-muted small" style="white-space:nowrap;"><?php echo $date_fmt; ?></td>
                        <td>
                            <?php if ($art['is_published']): ?>
                            <span class="badge bg-success px-2 py-1" style="font-size:.75rem;">Published</span>
                            <?php else: ?>
                            <span class="badge bg-danger px-2 py-1" style="font-size:.75rem;">Unpublished</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-1">
                                <a href="article_edit.php?id=<?php echo (int)$art['id']; ?>" class="btn btn-sm btn-outline-primary" title="Edit">
                                    <i class="bi bi-pencil-fill"></i>
                                </a>
                                <a href="articles.php?toggle=<?php echo (int)$art['id']; ?>" class="btn btn-sm btn-outline-warning" title="Toggle Published">
                                    <i class="bi bi-toggle-<?php echo $art['is_published'] ? 'on' : 'off'; ?>"></i>
                                </a>
                                <a href="articles.php?delete=<?php echo (int)$art['id']; ?>" class="btn btn-sm btn-outline-danger" title="Delete"
                                   onclick="return confirm('Delete this article permanently?');">
                                    <i class="bi bi-trash-fill"></i>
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/AI-Solutions-Website/js/script.js"></script>
</body>
</html>
