<?php
/**
 * admin/newsletter.php
 * AI-Solutions Admin — Newsletter Subscribers Manager
 */

require_once '../includes/auth.php';
require_once '../config/db.php';

$pdo = getDBConnection();

// Handle GET deactivate
if (isset($_GET['deactivate']) && is_numeric($_GET['deactivate'])) {
    try { $pdo->prepare("UPDATE newsletter_subscribers SET is_active=false WHERE id=:id")->execute([':id'=>(int)$_GET['deactivate']]); } catch (PDOException $e) {}
    header('Location: newsletter.php?deactivated=1'); exit();
}

// Handle GET delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try { $pdo->prepare("DELETE FROM newsletter_subscribers WHERE id=:id")->execute([':id'=>(int)$_GET['delete']]); } catch (PDOException $e) {}
    header('Location: newsletter.php?deleted=1'); exit();
}

// Stats
$total_count  = 0;
$active_count = 0;
try {
    $total_count  = (int)$pdo->query("SELECT COUNT(*) FROM newsletter_subscribers")->fetchColumn();
    $active_count = (int)$pdo->query("SELECT COUNT(*) FROM newsletter_subscribers WHERE is_active=true")->fetchColumn();
} catch (PDOException $e) {}

// Fetch all
$subscribers = [];
try { $subscribers = $pdo->query("SELECT * FROM newsletter_subscribers ORDER BY subscribed_at DESC")->fetchAll(); } catch (PDOException $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>/* Theme: apply before paint */
    (function(){var t=localStorage.getItem('ai-solutions-theme');if(t==='light')document.documentElement.setAttribute('data-theme','light');else document.documentElement.removeAttribute('data-theme');}());
    </script>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Newsletter Subscribers | AI-Solutions Admin</title>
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
        <div><h4 class="fw-800 mb-1" style="font-weight:800;color:#f0f4f8;"><i class="bi bi-envelope-check me-2 text-primary"></i>Newsletter Subscribers</h4><p class="text-muted mb-0 small">Manage and export your newsletter subscriber list.</p></div>
        <div class="d-flex gap-2">
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Dashboard</a>
            <a href="export_newsletter.php" class="btn btn-success btn-sm px-3"><i class="bi bi-download me-1"></i>Export CSV</a>
        </div>
    </div>

    <?php if (isset($_GET['deactivated'])): ?><div class="alert alert-warning alert-dismissible fade show d-flex gap-2 mb-4"><i class="bi bi-toggle-off"></i><div>Subscriber deactivated.</div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?><div class="alert alert-danger alert-dismissible fade show d-flex gap-2 mb-4"><i class="bi bi-trash-fill"></i><div>Subscriber deleted.</div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

    <!-- Stats -->
    <div class="row g-4 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-card-icon" style="background:rgba(37,99,235,.1);"><i class="bi bi-people-fill text-primary"></i></div>
                    <div><div class="fw-800 text-light" style="font-size:1.8rem;font-weight:800;line-height:1.1;"><?php echo number_format($total_count); ?></div><div class="text-muted small">Total Subscribers</div></div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-card-icon" style="background:rgba(16,185,129,.1);"><i class="bi bi-person-check-fill text-success"></i></div>
                    <div><div class="fw-800 text-light" style="font-size:1.8rem;font-weight:800;line-height:1.1;"><?php echo number_format($active_count); ?></div><div class="text-muted small">Active Subscribers</div></div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-card">
        <div class="p-4 border-bottom"><h5 class="fw-bold mb-0" style="color:#f0f4f8;">All Subscribers</h5><span class="text-muted small"><?php echo count($subscribers); ?> record(s)</span></div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead><tr><th>#</th><th>Email</th><th>Subscribed Date</th><th>Status</th><th>Actions</th></tr></thead>
                <tbody>
                <?php if (empty($subscribers)): ?>
                    <tr><td colspan="5" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-2 opacity-30"></i>No subscribers yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($subscribers as $sub): ?>
                    <tr>
                        <td class="fw-semibold text-muted"><?php echo (int)$sub['id']; ?></td>
                        <td><a href="mailto:<?php echo htmlspecialchars($sub['email']); ?>" class="text-primary text-decoration-none"><?php echo htmlspecialchars($sub['email']); ?></a></td>
                        <td class="text-muted small"><?php echo date('j M Y', strtotime($sub['subscribed_at'])); ?></td>
                        <td><?php if ($sub['is_active']): ?><span class="badge bg-success px-2 py-1" style="font-size:.75rem;">Active</span><?php else: ?><span class="badge bg-danger px-2 py-1" style="font-size:.75rem;">Inactive</span><?php endif; ?></td>
                        <td>
                            <div class="d-flex gap-1">
                                <?php if ($sub['is_active']): ?>
                                <a href="newsletter.php?deactivate=<?php echo (int)$sub['id']; ?>" class="btn btn-sm btn-outline-warning" title="Deactivate" onclick="return confirm('Deactivate this subscriber?');"><i class="bi bi-toggle-off"></i></a>
                                <?php endif; ?>
                                <a href="newsletter.php?delete=<?php echo (int)$sub['id']; ?>" class="btn btn-sm btn-outline-danger" title="Delete" onclick="return confirm('Delete this subscriber permanently?');"><i class="bi bi-trash-fill"></i></a>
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
