<?php
/**
 * admin/project_edit.php
 * AI-Solutions Admin — Edit Project
 */
require_once '../includes/auth.php';
require_once '../config/db.php';

$pdo = getDBConnection();
$id  = isset($_GET['id']) && is_numeric($_GET['id']) ? (int)$_GET['id'] : 0;
if ($id <= 0) { header('Location: projects.php'); exit(); }

$project = null;
try { $stmt = $pdo->prepare("SELECT * FROM projects WHERE id=:id LIMIT 1"); $stmt->execute([':id'=>$id]); $project = $stmt->fetch(); } catch (PDOException $e) {}
if (!$project) { header('Location: projects.php'); exit(); }

$error_messages = [];
$form_data      = $project;

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $title       = trim(htmlspecialchars($_POST['title']        ?? ''));
    $industry    = trim(htmlspecialchars($_POST['industry']     ?? ''));
    $solution    = trim(htmlspecialchars($_POST['solution_used']?? ''));
    $outcome     = trim(htmlspecialchars($_POST['outcome']      ?? ''));
    $year        = (int)($_POST['year'] ?? 0);
    $is_featured = isset($_POST['is_featured']);

    $form_data = ['title'=>$title,'industry'=>$industry,'solution_used'=>$solution,'outcome'=>$outcome,'year'=>$year,'is_featured'=>$is_featured];

    if (empty($title))    $error_messages[] = 'Title is required.';
    if (empty($industry)) $error_messages[] = 'Industry is required.';
    if (empty($solution)) $error_messages[] = 'Solution Used is required.';
    if (empty($outcome))  $error_messages[] = 'Outcome is required.';
    if ($year < 2010 || $year > 2030) $error_messages[] = 'Year must be between 2010 and 2030.';

    if (empty($error_messages)) {
        try {
            $stmt = $pdo->prepare("UPDATE projects SET title=:title,industry=:industry,solution_used=:solution,outcome=:outcome,year=:year,is_featured=:featured WHERE id=:id");
            $stmt->execute([':title'=>$title,':industry'=>$industry,':solution'=>$solution,':outcome'=>$outcome,':year'=>$year,':featured'=>$is_featured?'true':'false',':id'=>$id]);
            header('Location: projects.php?updated=1'); exit();
        } catch (PDOException $e) { $error_messages[] = 'Database error.'; }
    }
}
$short = strlen($project['title']) > 50 ? substr($project['title'],0,50).'…' : $project['title'];
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>/* Theme: apply before paint */
    (function(){var t=localStorage.getItem('ai-solutions-theme');if(t==='light')document.documentElement.setAttribute('data-theme','light');else document.documentElement.removeAttribute('data-theme');}());
    </script>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Edit Project | AI-Solutions Admin</title>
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
        <a href="projects.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to Projects</a>
        <h4 class="fw-800 mb-0" style="font-weight:800;color:#f0f4f8;"><i class="bi bi-pencil-fill me-2 text-primary"></i>Edit: <?php echo htmlspecialchars($short); ?></h4>
    </div>
    <?php if (!empty($error_messages)): ?><div class="alert alert-danger mb-4"><i class="bi bi-exclamation-triangle-fill me-2"></i><strong>Please fix:</strong><ul class="mb-0 mt-2 ps-3"><?php foreach ($error_messages as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul></div><?php endif; ?>
    <div class="card border-0 shadow-sm" style="border-radius:16px;overflow:hidden;">
        <div class="card-section-header"><h5 class="text-white fw-bold mb-0"><i class="bi bi-kanban me-2"></i>Project Details</h5></div>
        <div class="card-body p-4">
            <form method="POST" action="project_edit.php?id=<?php echo $id; ?>" novalidate>
                <div class="row g-3 mb-3">
                    <div class="col-md-8"><label class="form-label fw-semibold">Title <span class="text-danger">*</span></label><input type="text" class="form-control" name="title" maxlength="255" required value="<?php echo htmlspecialchars($form_data['title']??''); ?>"></div>
                    <div class="col-md-4"><label class="form-label fw-semibold">Year <span class="text-danger">*</span></label><input type="number" class="form-control" name="year" min="2010" max="2030" required value="<?php echo (int)($form_data['year']??date('Y')); ?>"></div>
                </div>
                <div class="row g-3 mb-3">
                    <div class="col-md-6"><label class="form-label fw-semibold">Industry <span class="text-danger">*</span></label><input type="text" class="form-control" name="industry" maxlength="150" required value="<?php echo htmlspecialchars($form_data['industry']??''); ?>"></div>
                    <div class="col-md-6"><label class="form-label fw-semibold">Solution Used <span class="text-danger">*</span></label><input type="text" class="form-control" name="solution_used" maxlength="200" required value="<?php echo htmlspecialchars($form_data['solution_used']??''); ?>"></div>
                </div>
                <div class="mb-3"><label class="form-label fw-semibold">Outcome <span class="text-danger">*</span></label><textarea class="form-control" name="outcome" rows="5" required><?php echo htmlspecialchars($form_data['outcome']??''); ?></textarea></div>
                <div class="mb-4">
                    <div class="form-check form-switch">
                        <input class="form-check-input" type="checkbox" role="switch" id="is_featured" name="is_featured" <?php echo $form_data['is_featured']?'checked':''; ?>>
                        <label class="form-check-label fw-semibold" for="is_featured">Mark as Featured Project</label>
                    </div>
                </div>
                <div class="d-flex gap-2">
                    <button type="submit" class="btn btn-primary px-5 py-2 fw-semibold"><i class="bi bi-save-fill me-2"></i>Save Changes</button>
                    <a href="projects.php" class="btn btn-outline-secondary px-4 py-2">Cancel</a>
                </div>
            </form>
        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
    <script src="/AI-Solutions-Website/js/script.js"></script>
</body>
</html>
