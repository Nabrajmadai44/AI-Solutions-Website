<?php
/**
 * admin/events.php
 * AI-Solutions Admin — Manage Events (CRUD list)
 */

require_once '../includes/auth.php';
require_once '../config/db.php';

$pdo = getDBConnection();

// Handle GET delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM events WHERE id = :id");
        $stmt->execute([':id' => (int)$_GET['delete']]);
    } catch (PDOException $e) {}
    header('Location: events.php?deleted=1');
    exit();
}

// Fetch all events
$events = [];
try {
    $stmt   = $pdo->query("SELECT * FROM events ORDER BY event_date DESC");
    $events = $stmt->fetchAll();
} catch (PDOException $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>/* Theme: apply before paint */
    (function(){var t=localStorage.getItem('ai-solutions-theme');if(t==='light')document.documentElement.setAttribute('data-theme','light');else document.documentElement.removeAttribute('data-theme');}());
    </script>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Manage Events | AI-Solutions Admin</title>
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
        <div>
            <h4 class="fw-800 mb-1" style="font-weight:800;color:#f0f4f8;"><i class="bi bi-calendar-event me-2 text-primary"></i>Manage Events</h4>
            <p class="text-muted mb-0 small">Create, edit and manage website events.</p>
        </div>
        <div class="d-flex gap-2">
            <a href="dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to Dashboard</a>
            <a href="event_add.php" class="btn btn-success btn-sm px-3"><i class="bi bi-plus-lg me-1"></i>Add New Event</a>
        </div>
    </div>

    <?php if (isset($_GET['added'])): ?>
    <div class="alert alert-success alert-dismissible fade show d-flex gap-2 mb-4"><i class="bi bi-check-circle-fill"></i><div>Event added successfully.</div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif (isset($_GET['updated'])): ?>
    <div class="alert alert-info alert-dismissible fade show d-flex gap-2 mb-4"><i class="bi bi-pencil-fill"></i><div>Event updated.</div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php elseif (isset($_GET['deleted'])): ?>
    <div class="alert alert-warning alert-dismissible fade show d-flex gap-2 mb-4"><i class="bi bi-trash-fill"></i><div>Event deleted.</div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div>
    <?php endif; ?>

    <div class="table-card">
        <div class="p-4 border-bottom d-flex align-items-center justify-content-between">
            <div>
                <h5 class="fw-bold mb-0" style="color:#f0f4f8;">All Events</h5>
                <span class="text-muted small"><?php echo count($events); ?> record(s)</span>
            </div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr>
                        <th>#</th>
                        <th>Title</th>
                        <th>Date</th>
                        <th>Location</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                <?php if (empty($events)): ?>
                    <tr><td colspan="6" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-2 opacity-30"></i>No events found.</td></tr>
                <?php else: ?>
                    <?php foreach ($events as $ev): ?>
                    <tr>
                        <td class="fw-semibold text-muted"><?php echo (int)$ev['id']; ?></td>
                        <td><span class="text-trunc fw-semibold" title="<?php echo htmlspecialchars($ev['title']); ?>"><?php echo htmlspecialchars($ev['title']); ?></span></td>
                        <td class="text-muted small" style="white-space:nowrap;"><?php echo date('j M Y', strtotime($ev['event_date'])); ?></td>
                        <td class="text-muted small"><span class="text-trunc" style="max-width:180px;" title="<?php echo htmlspecialchars($ev['location']); ?>"><?php echo htmlspecialchars($ev['location']); ?></span></td>
                        <td>
                            <?php if ($ev['is_upcoming']): ?>
                            <span class="badge bg-primary px-2 py-1" style="font-size:.75rem;">Upcoming</span>
                            <?php else: ?>
                            <span class="badge bg-secondary px-2 py-1" style="font-size:.75rem;">Completed</span>
                            <?php endif; ?>
                        </td>
                        <td>
                            <div class="d-flex align-items-center gap-1">
                                <a href="event_edit.php?id=<?php echo (int)$ev['id']; ?>" class="btn btn-sm btn-outline-primary" title="Edit"><i class="bi bi-pencil-fill"></i></a>
                                <a href="events.php?delete=<?php echo (int)$ev['id']; ?>" class="btn btn-sm btn-outline-danger" title="Delete"
                                   onclick="return confirm('Delete this event permanently?');"><i class="bi bi-trash-fill"></i></a>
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
