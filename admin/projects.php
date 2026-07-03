<?php
/**
 * admin/projects.php
 * AI-Solutions Admin — Manage Projects CRUD
 */

require_once '../includes/auth.php';
require_once '../config/db.php';

$pdo = getDBConnection();

if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try { $pdo->prepare("DELETE FROM projects WHERE id=:id")->execute([':id'=>(int)$_GET['delete']]); } catch (PDOException $e) {}
    header('Location: projects.php?deleted=1'); exit();
}
if (isset($_GET['toggle']) && is_numeric($_GET['toggle'])) {
    try { $pdo->prepare("UPDATE projects SET is_featured = NOT is_featured WHERE id=:id")->execute([':id'=>(int)$_GET['toggle']]); } catch (PDOException $e) {}
    header('Location: projects.php?toggled=1'); exit();
}

$projects = [];
try { $projects = $pdo->query("SELECT * FROM projects ORDER BY created_at DESC")->fetchAll(); } catch (PDOException $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>/* Theme: apply before paint */
    (function(){var t=localStorage.getItem('ai-solutions-theme');if(t==='light')document.documentElement.setAttribute('data-theme','light');else document.documentElement.removeAttribute('data-theme');}());
    </script>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Manage Projects | AI-Solutions Admin</title>
    <meta name="robots" content="noindex,nofollow">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/AI-Solutions-Website/css/admin.css">
</head>
<body>
<?php require_once __DIR__ . '/../includes/admin_navbar.php'; ?>
<div class="container-fluid px-4 py-4">
    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div><h4 class="fw-800 mb-1" style="font-weight:800;color:#f0f4f8;"><i class="bi bi-kanban me-2 text-primary"></i>Manage Projects</h4><p class="text-muted mb-0 small">Add, edit and feature client projects.</p></div>
        <div class="d-flex gap-2">
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Dashboard</a>
            <a href="project_add.php" class="btn btn-success btn-sm px-3"><i class="bi bi-plus-lg me-1"></i>Add Project</a>
        </div>
    </div>
    <?php if (isset($_GET['added'])): ?><div class="alert alert-success alert-dismissible fade show d-flex gap-2 mb-4"><i class="bi bi-check-circle-fill"></i><div>Project added.</div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <?php if (isset($_GET['updated'])): ?><div class="alert alert-info alert-dismissible fade show d-flex gap-2 mb-4"><i class="bi bi-pencil-fill"></i><div>Project updated.</div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?><div class="alert alert-warning alert-dismissible fade show d-flex gap-2 mb-4"><i class="bi bi-trash-fill"></i><div>Project deleted.</div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <?php if (isset($_GET['toggled'])): ?><div class="alert alert-secondary alert-dismissible fade show d-flex gap-2 mb-4"><i class="bi bi-star-fill"></i><div>Featured status updated.</div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

    <div class="table-card">
        <div class="p-4 border-bottom"><h5 class="fw-bold mb-0" style="color:#f0f4f8;">All Projects</h5><span class="text-muted small"><?php echo count($projects); ?> record(s)</span></div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>#</th><th>Title</th><th>Industry</th><th>Solution</th><th>Year</th><th>Featured</th><th>Actions</th></tr></thead>
                <tbody>
                <?php if (empty($projects)): ?>
                    <tr><td colspan="7" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-2 opacity-30"></i>No projects yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($projects as $p): ?>
                    <tr>
                        <td class="fw-semibold text-muted"><?php echo (int)$p['id']; ?></td>
                        <td><span class="text-trunc fw-semibold"><?php echo htmlspecialchars($p['title']); ?></span></td>
                        <td><span class="badge bg-primary bg-opacity-10 text-primary px-2 py-1"><?php echo htmlspecialchars($p['industry']); ?></span></td>
                        <td class="text-muted small"><span class="text-trunc"><?php echo htmlspecialchars($p['solution_used']); ?></span></td>
                        <td class="text-muted small"><?php echo (int)$p['year']; ?></td>
                        <td>
                            <a href="projects.php?toggle=<?php echo (int)$p['id']; ?>" title="Toggle Featured">
                                <i class="bi bi-star<?php echo $p['is_featured'] ? '-fill text-warning' : ' text-muted'; ?> fs-5"></i>
                            </a>
                        </td>
                        <td>
                            <div class="d-flex gap-1">
                                <a href="project_edit.php?id=<?php echo (int)$p['id']; ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                <a href="projects.php?delete=<?php echo (int)$p['id']; ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Delete this project?');"><i class="bi bi-trash-fill"></i></a>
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
