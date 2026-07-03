<?php
/**
 * admin/article_edit.php
 * AI-Solutions Admin — Edit Article
 */

require_once '../includes/auth.php';
require_once '../config/db.php';

$pdo = getDBConnection();

// Validate ID
$id = 0;
if (isset($_GET['id']) && is_numeric($_GET['id'])) {
    $id = (int) $_GET['id'];
}
if ($id <= 0) { header('Location: articles.php'); exit(); }

// Fetch existing article
$article = null;
try {
    $stmt = $pdo->prepare("SELECT * FROM articles WHERE id = :id LIMIT 1");
    $stmt->execute([':id' => $id]);
    $article = $stmt->fetch();
} catch (PDOException $e) {}
if (!$article) { header('Location: articles.php'); exit(); }

$error_messages = [];
$form_data      = $article; // Pre-populate with DB values

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title          = trim(htmlspecialchars($_POST['title']          ?? ''));
    $category       = trim(htmlspecialchars($_POST['category']       ?? ''));
    $author         = trim(htmlspecialchars($_POST['author']         ?? ''));
    $published_date = trim($_POST['published_date'] ?? '');
    $excerpt        = trim(htmlspecialchars($_POST['excerpt']        ?? ''));
    $content        = trim(htmlspecialchars($_POST['content']        ?? ''));
    $is_published   = isset($_POST['is_published']) ? true : false;

    $form_data = compact('title','category','author','published_date','excerpt','content','is_published');

    if (empty($title))          $error_messages[] = 'Title is required.';
    if (empty($category))       $error_messages[] = 'Category is required.';
    if (empty($author))         $error_messages[] = 'Author is required.';
    if (empty($published_date)) $error_messages[] = 'Published date is required.';
    if (empty($excerpt))        $error_messages[] = 'Excerpt is required.';
    if (empty($content))        $error_messages[] = 'Content is required.';

    if (empty($error_messages)) {
        try {
            $stmt = $pdo->prepare(
                "UPDATE articles SET title=:title, category=:category, excerpt=:excerpt,
                 content=:content, author=:author, published_date=:published_date,
                 is_published=:is_published WHERE id=:id"
            );
            $stmt->execute([
                ':title'          => $title,
                ':category'       => $category,
                ':excerpt'        => $excerpt,
                ':content'        => $content,
                ':author'         => $author,
                ':published_date' => $published_date,
                ':is_published'   => $is_published ? 'true' : 'false',
                ':id'             => $id,
            ]);
            header('Location: articles.php?updated=1');
            exit();
        } catch (PDOException $e) {
            $error_messages[] = 'Database error. Please try again.';
        }
    }
}

$categories = ['AI','Innovation','Technology','Virtual Assistant','Prototyping','Digital'];
$short_title = strlen($article['title']) > 50 ? substr($article['title'], 0, 50) . '…' : $article['title'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>/* Theme: apply before paint */
    (function(){var t=localStorage.getItem('ai-solutions-theme');if(t==='light')document.documentElement.setAttribute('data-theme','light');else document.documentElement.removeAttribute('data-theme');}());
    </script>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Edit Article | AI-Solutions Admin</title>
    <meta name="robots" content="noindex,nofollow">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/AI-Solutions-Website/css/admin.css">
</head>
<body>
<?php require_once __DIR__ . '/../includes/admin_navbar.php'; ?>

<div class="container-fluid px-4 py-4">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="articles.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to Articles</a>
        <h4 class="fw-800 mb-0" style="font-weight:800;color:#f0f4f8;">
            <i class="bi bi-pencil-fill me-2 text-primary"></i>Edit: <?php echo htmlspecialchars($short_title); ?>
        </h4>
    </div>

    <?php if (!empty($error_messages)): ?>
    <div class="alert alert-danger mb-4">
        <i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Please fix the following:</strong>
        <ul class="mb-0 mt-2 ps-3"><?php foreach ($error_messages as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul>
    </div>
    <?php endif; ?>

    <div class="card border-0 shadow-sm" style="border-radius:16px;overflow:hidden;">
        <div class="card-section-header">
            <h5 class="text-white fw-bold mb-0"><i class="bi bi-newspaper me-2"></i>Article Details</h5>
        </div>
        <div class="card-body p-4">
            <form method="POST" action="article_edit.php?id=<?php echo $id; ?>" novalidate>

                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Title <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="title" maxlength="255" required
                               value="<?php echo htmlspecialchars($form_data['title'] ?? ''); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Category <span class="text-danger">*</span></label>
                        <select class="form-select" name="category" required>
                            <option value="">Select category...</option>
                            <?php foreach ($categories as $c): ?>
                            <option value="<?php echo $c; ?>" <?php echo (($form_data['category'] ?? '') === $c) ? 'selected' : ''; ?>><?php echo $c; ?></option>
                            <?php endforeach; ?>
                        </select>
                    </div>
                </div>

                <div class="row g-3 mb-3">
                    <div class="col-md-8">
                        <label class="form-label fw-semibold">Author <span class="text-danger">*</span></label>
                        <input type="text" class="form-control" name="author" maxlength="100" required
                               value="<?php echo htmlspecialchars($form_data['author'] ?? ''); ?>">
                    </div>
                    <div class="col-md-4">
                        <label class="form-label fw-semibold">Published Date <span class="text-danger">*</span></label>
                        <input type="date" class="form-control" name="published_date" required
                               value="<?php echo htmlspecialchars(is_string($form_data['published_date']) ? substr($form_data['published_date'], 0, 10) : ''); ?>">
                    </div>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Excerpt <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="excerpt" rows="3" required><?php echo htmlspecialchars($form_data['excerpt'] ?? ''); ?></textarea>
                </div>

                <div class="mb-3">
                    <label class="form-label fw-semibold">Full Content <span class="text-danger">*</span></label>
                    <textarea class="form-control" name="content" rows="12" required><?php echo htmlspecialchars($form_data['content'] ?? ''); ?></textarea>
                </div>

                <div class="mb-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_published" name="is_published"
                               <?php echo ($form_data['is_published'] ?? false) ? 'checked' : ''; ?>>
                        <label class="form-check-label fw-semibold" for="is_published">Published <span class="text-muted fw-normal">(visible on website)</span></label>
                    </div>
                </div>

                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-5 py-2 fw-semibold">
                        <i class="bi bi-save-fill me-2"></i>Save Changes
                    </button>
                    <a href="articles.php" class="btn btn-outline-secondary px-4 py-2">Cancel</a>
                </div>

            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/AI-Solutions-Website/js/script.js"></script>
</body>
</html>
