<?php
/**
 * admin/demo_requests.php
 * AI-Solutions Admin — Manage Demo Requests
 */

require_once '../includes/auth.php';
require_once '../config/db.php';

$pdo = getDBConnection();

// Handle POST status update
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $req_id     = (int)($_POST['request_id'] ?? 0);
    $new_status = trim($_POST['status'] ?? '');
    $allowed    = ['new','read','resolved'];
    if ($req_id > 0 && in_array($new_status, $allowed, true)) {
        try {
            $stmt = $pdo->prepare("UPDATE demo_requests SET status = :status WHERE id = :id");
            $stmt->execute([':status' => $new_status, ':id' => $req_id]);
        } catch (PDOException $e) {}
    }
    header('Location: demo_requests.php?updated=1');
    exit();
}

// Handle GET delete
if (isset($_GET['delete']) && is_numeric($_GET['delete'])) {
    try {
        $stmt = $pdo->prepare("DELETE FROM demo_requests WHERE id = :id");
        $stmt->execute([':id' => (int)$_GET['delete']]);
    } catch (PDOException $e) {}
    header('Location: demo_requests.php?deleted=1');
    exit();
}

// Stats
$total_requests = 0;
$new_requests   = 0;
try {
    $total_requests = (int)$pdo->query("SELECT COUNT(*) FROM demo_requests")->fetchColumn();
    $new_requests   = (int)$pdo->prepare("SELECT COUNT(*) FROM demo_requests WHERE status='new'")->execute() ?
                      (int)$pdo->query("SELECT COUNT(*) FROM demo_requests WHERE status='new'")->fetchColumn() : 0;
} catch (PDOException $e) {}

// Fetch all
$requests = [];
try {
    $stmt     = $pdo->query("SELECT * FROM demo_requests ORDER BY submitted_at DESC");
    $requests = $stmt->fetchAll();
} catch (PDOException $e) {}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>/* Theme: apply before paint */
    (function(){var t=localStorage.getItem('ai-solutions-theme');if(t==='light')document.documentElement.setAttribute('data-theme','light');else document.documentElement.removeAttribute('data-theme');}());
    </script>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Demo Requests | AI-Solutions Admin</title>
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

    <div class="d-flex flex-wrap align-items-center justify-content-between gap-3 mb-4">
        <div>
            <h4 class="fw-800 mb-1" style="font-weight:800;color:#f0f4f8;"><i class="bi bi-calendar-check me-2 text-primary"></i>Demo Requests</h4>
            <p class="text-muted mb-0 small">Review and manage all demo booking requests.</p>
        </div>
        <a href="dashboard.php" class="btn btn-outline-secondary btn-sm"><i class="bi bi-arrow-left me-1"></i>Back to Dashboard</a>
    </div>

    <?php if (isset($_GET['updated'])): ?><div class="alert alert-success alert-dismissible fade show d-flex gap-2 mb-4"><i class="bi bi-check-circle-fill"></i><div>Status updated.</div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>
    <?php if (isset($_GET['deleted'])): ?><div class="alert alert-warning alert-dismissible fade show d-flex gap-2 mb-4"><i class="bi bi-trash-fill"></i><div>Request deleted.</div><button type="button" class="btn-close" data-bs-dismiss="alert"></button></div><?php endif; ?>

    <!-- Stats -->
    <div class="row g-4 mb-4">
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-card-icon" style="background:rgba(37,99,235,.1);"><i class="bi bi-calendar2-check-fill text-primary"></i></div>
                    <div>
                        <div class="fw-800 text-light" style="font-size:1.8rem;font-weight:800;line-height:1.1;"><?php echo number_format($total_requests); ?></div>
                        <div class="text-muted small">Total Requests</div>
                    </div>
                </div>
            </div>
        </div>
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-card-icon" style="background:rgba(234,179,8,.1);"><i class="bi bi-bell-fill text-warning"></i></div>
                    <div>
                        <div class="fw-800 text-light" style="font-size:1.8rem;font-weight:800;line-height:1.1;"><?php echo number_format($new_requests); ?></div>
                        <div class="text-muted small">New / Pending</div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Table -->
    <div class="table-card">
        <div class="p-4 border-bottom d-flex align-items-center justify-content-between">
            <div><h5 class="fw-bold mb-0" style="color:#f0f4f8;">All Demo Requests</h5><span class="text-muted small"><?php echo count($requests); ?> record(s)</span></div>
        </div>
        <div class="table-responsive">
            <table class="table table-hover mb-0">
                <thead>
                    <tr><th>#</th><th>Name</th><th>Email</th><th>Company</th><th>Interest</th><th>Preferred Date</th><th>Submitted</th><th>Status</th><th>Actions</th></tr>
                </thead>
                <tbody>
                <?php if (empty($requests)): ?>
                    <tr><td colspan="9" class="text-center py-5 text-muted"><i class="bi bi-inbox fs-1 d-block mb-2 opacity-30"></i>No demo requests yet.</td></tr>
                <?php else: ?>
                    <?php foreach ($requests as $req):
                        $badge_map = ['new' => 'warning','read' => 'info','resolved' => 'success'];
                        $badge_cls = $badge_map[$req['status']] ?? 'secondary';
                        $pref_date = !empty($req['preferred_date']) ? date('j M Y', strtotime($req['preferred_date'])) : '—';
                        $sub_date  = date('j M Y', strtotime($req['submitted_at']));
                    ?>
                    <tr>
                        <td class="fw-semibold text-muted"><?php echo (int)$req['id']; ?></td>
                        <td>
                            <div class="d-flex align-items-center gap-2">
                                <div style="width:30px;height:30px;border-radius:50%;background:linear-gradient(135deg,#2563eb,#06b6d4);display:flex;align-items:center;justify-content:center;font-size:.68rem;font-weight:700;color:#fff;flex-shrink:0;">
                                    <?php echo strtoupper(substr($req['full_name'],0,2)); ?>
                                </div>
                                <span class="fw-semibold" style="font-size:.87rem;"><?php echo htmlspecialchars($req['full_name']); ?></span>
                            </div>
                        </td>
                        <td><a href="mailto:<?php echo htmlspecialchars($req['email']); ?>" class="text-primary text-decoration-none small"><?php echo htmlspecialchars($req['email']); ?></a></td>
                        <td class="text-muted small"><?php echo htmlspecialchars($req['company_name'] ?? '—'); ?></td>
                        <td class="text-muted small"><span class="text-trunc"><?php echo htmlspecialchars($req['interest']); ?></span></td>
                        <td class="text-muted small"><?php echo $pref_date; ?></td>
                        <td class="text-muted small" style="white-space:nowrap;"><?php echo $sub_date; ?></td>
                        <td><span class="badge bg-<?php echo $badge_cls; ?> px-2 py-1" style="font-size:.75rem;"><?php echo htmlspecialchars(ucfirst($req['status'])); ?></span></td>
                        <td>
                            <div class="d-flex gap-1">
                                <button class="btn btn-sm btn-outline-primary" data-bs-toggle="modal" data-bs-target="#viewDemoModal"
                                    data-id="<?php echo (int)$req['id']; ?>"
                                    data-name="<?php echo htmlspecialchars($req['full_name']); ?>"
                                    data-email="<?php echo htmlspecialchars($req['email']); ?>"
                                    data-phone="<?php echo htmlspecialchars($req['phone'] ?? ''); ?>"
                                    data-company="<?php echo htmlspecialchars($req['company_name'] ?? ''); ?>"
                                    data-country="<?php echo htmlspecialchars($req['country'] ?? ''); ?>"
                                    data-interest="<?php echo htmlspecialchars($req['interest']); ?>"
                                    data-prefdate="<?php echo htmlspecialchars($pref_date); ?>"
                                    data-message="<?php echo htmlspecialchars($req['message'] ?? ''); ?>"
                                    data-submitted="<?php echo htmlspecialchars($sub_date); ?>"
                                    data-status="<?php echo htmlspecialchars($req['status']); ?>"
                                    title="View"><i class="bi bi-eye-fill"></i></button>
                                <a href="demo_requests.php?delete=<?php echo (int)$req['id']; ?>" class="btn btn-sm btn-outline-danger" title="Delete"
                                   onclick="return confirm('Delete this demo request?');"><i class="bi bi-trash-fill"></i></a>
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

<!-- View Modal -->
<div class="modal fade" id="viewDemoModal" tabindex="-1" aria-labelledby="viewDemoModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content border-0 shadow-lg" style="border-radius:20px;overflow:hidden;">
            <div class="modal-header" style="background:linear-gradient(135deg,#0a0f1e,#141c2e);border:none;">
                <h5 class="modal-title text-white fw-bold" id="viewDemoModalLabel">
                    <i class="bi bi-calendar-check-fill me-2 text-primary"></i>Demo Request Details
                    <span class="badge bg-primary ms-2" style="font-size:.7rem;" id="demo-modal-id">#</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal"></button>
            </div>
            <div class="modal-body p-4">
                <div class="row g-3 mb-4">
                    <div class="col-md-6"><label class="form-label small fw-semibold text-muted text-uppercase" style="letter-spacing:.5px;">Full Name</label><p class="fw-semibold mb-0" id="dm-name">—</p></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold text-muted text-uppercase" style="letter-spacing:.5px;">Email</label><p class="mb-0"><a href="#" id="dm-email-link" class="text-primary text-decoration-none">—</a></p></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold text-muted text-uppercase" style="letter-spacing:.5px;">Phone</label><p class="mb-0" id="dm-phone">—</p></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold text-muted text-uppercase" style="letter-spacing:.5px;">Company</label><p class="mb-0" id="dm-company">—</p></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold text-muted text-uppercase" style="letter-spacing:.5px;">Country</label><p class="mb-0" id="dm-country">—</p></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold text-muted text-uppercase" style="letter-spacing:.5px;">Interest</label><p class="mb-0" id="dm-interest">—</p></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold text-muted text-uppercase" style="letter-spacing:.5px;">Preferred Date</label><p class="mb-0" id="dm-prefdate">—</p></div>
                    <div class="col-md-6"><label class="form-label small fw-semibold text-muted text-uppercase" style="letter-spacing:.5px;">Submitted</label><p class="mb-0" id="dm-submitted">—</p></div>
                    <div class="col-12"><label class="form-label small fw-semibold text-muted text-uppercase" style="letter-spacing:.5px;">Status</label><p class="mb-0"><span class="badge" id="dm-status-badge">—</span></p></div>
                </div>
                <div class="mb-4">
                    <label class="form-label small fw-semibold text-muted text-uppercase" style="letter-spacing:.5px;">Additional Message</label>
                    <div class="p-3 rounded-3" style="background:#f8fafc;border:1px solid #e2e8f0;font-size:.9rem;line-height:1.75;" id="dm-message">—</div>
                </div>
                <div class="p-3 rounded-3" style="background:#f0f9ff;border:1px solid #bae6fd;">
                    <h6 class="fw-bold mb-3 text-primary"><i class="bi bi-arrow-repeat me-2"></i>Update Status</h6>
                    <form method="POST" action="demo_requests.php">
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="request_id" id="dm-request-id" value="">
                        <div class="d-flex gap-3 align-items-center">
                            <select class="form-select" name="status" id="dm-status-select" style="max-width:200px;">
                                <option value="new">🟡 New</option>
                                <option value="read">🔵 Read</option>
                                <option value="resolved">🟢 Resolved</option>
                            </select>
                            <button type="submit" class="btn btn-primary fw-semibold px-4"><i class="bi bi-check-circle-fill me-2"></i>Update</button>
                        </div>
                    </form>
                </div>
            </div>
            <div class="modal-footer" style="background:#f8fafc;">
                <button type="button" class="btn btn-outline-secondary" data-bs-dismiss="modal"><i class="bi bi-x-lg me-1"></i>Close</button>
            </div>
        </div>
    </div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.getElementById('viewDemoModal').addEventListener('show.bs.modal', function(event) {
    var btn = event.relatedTarget;
    var statusMap = {new:{cls:'bg-warning text-dark',label:'New'},read:{cls:'bg-info text-white',label:'Read'},resolved:{cls:'bg-success text-white',label:'Resolved'}};
    var status = btn.getAttribute('data-status') || 'new';
    var si = statusMap[status] || {cls:'bg-secondary',label:status};

    document.getElementById('demo-modal-id').textContent   = '#' + btn.getAttribute('data-id');
    document.getElementById('dm-name').textContent         = btn.getAttribute('data-name') || '—';
    document.getElementById('dm-phone').textContent        = btn.getAttribute('data-phone') || '—';
    document.getElementById('dm-company').textContent      = btn.getAttribute('data-company') || '—';
    document.getElementById('dm-country').textContent      = btn.getAttribute('data-country') || '—';
    document.getElementById('dm-interest').textContent     = btn.getAttribute('data-interest') || '—';
    document.getElementById('dm-prefdate').textContent     = btn.getAttribute('data-prefdate') || '—';
    document.getElementById('dm-submitted').textContent    = btn.getAttribute('data-submitted') || '—';
    document.getElementById('dm-message').textContent      = btn.getAttribute('data-message') || '—';
    document.getElementById('dm-request-id').value         = btn.getAttribute('data-id');
    document.getElementById('dm-status-select').value      = status;

    var emailEl = document.getElementById('dm-email-link');
    emailEl.textContent = btn.getAttribute('data-email') || '—';
    emailEl.href = 'mailto:' + (btn.getAttribute('data-email') || '');

    var badge = document.getElementById('dm-status-badge');
    badge.className = 'badge ' + si.cls;
    badge.textContent = si.label;
});
</script>
    <script src="/AI-Solutions-Website/js/script.js"></script>
</body>
</html>
