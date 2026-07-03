<?php
/**
 * admin/dashboard.php
 * AI-Solutions — Admin Dashboard
 * Full inquiry management: view, filter, status update, delete
 */

require_once __DIR__ . '/../includes/auth.php';
require_once __DIR__ . '/../config/db.php';

$pdo = getDBConnection();

// ----------------------------------------------------------------
// Handle POST: Status Update
// ----------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'update_status') {
    $inquiry_id = (int) ($_POST['inquiry_id'] ?? 0);
    $new_status = trim($_POST['status'] ?? '');

    $allowed_statuses = ['new', 'read', 'resolved'];

    if ($inquiry_id > 0 && in_array($new_status, $allowed_statuses, true)) {
        try {
            $stmt = $pdo->prepare(
                "UPDATE contact_inquiries SET status = :status WHERE id = :id"
            );
            $stmt->execute([
                ':status' => $new_status,
                ':id'     => $inquiry_id,
            ]);
        } catch (PDOException $e) {
            // error_log($e->getMessage());
        }
    }

    // Redirect to prevent form resubmission
    $redirect_filter = isset($_POST['current_filter']) ? htmlspecialchars($_POST['current_filter']) : 'all';
    header("Location: dashboard.php?status={$redirect_filter}&updated=1");
    exit();
}

// ----------------------------------------------------------------
// Handle POST: Delete Inquiry
// ----------------------------------------------------------------
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action']) && $_POST['action'] === 'delete' && is_numeric($_POST['delete_id'] ?? '')) {
    $delete_id = (int) $_POST['delete_id'];

    if ($delete_id > 0) {
        try {
            $stmt = $pdo->prepare("DELETE FROM contact_inquiries WHERE id = :id");
            $stmt->execute([':id' => $delete_id]);
        } catch (PDOException $e) {
            // error_log($e->getMessage());
        }
    }

    $redirect_filter = isset($_POST['current_filter']) ? htmlspecialchars($_POST['current_filter']) : 'all';
    header("Location: dashboard.php?status={$redirect_filter}&deleted=1");
    exit();
}

// ----------------------------------------------------------------
// Fetch Stats
// ----------------------------------------------------------------
try {
    // Total inquiries
    $stmt_total = $pdo->query("SELECT COUNT(*) AS total FROM contact_inquiries");
    $total_inquiries = (int) $stmt_total->fetch()['total'];

    // New / unread inquiries
    $stmt_new = $pdo->prepare("SELECT COUNT(*) AS cnt FROM contact_inquiries WHERE status = 'new'");
    $stmt_new->execute();
    $new_inquiries = (int) $stmt_new->fetch()['cnt'];

    // Total feedback
    $stmt_fb = $pdo->query("SELECT COUNT(*) AS cnt FROM feedback");
    $total_feedback = (int) $stmt_fb->fetch()['cnt'];

    // Average rating (rounded to 1 decimal)
    $stmt_avg = $pdo->query("SELECT ROUND(AVG(rating)::numeric, 1) AS avg_rating FROM feedback");
    $avg_rating_row = $stmt_avg->fetch();
    $avg_rating = $avg_rating_row['avg_rating'] ?? 'N/A';

} catch (PDOException $e) {
    $total_inquiries = $new_inquiries = $total_feedback = 0;
    $avg_rating = 'N/A';
}

// ----------------------------------------------------------------
// Fetch Inquiries (optionally filtered by status)
// ----------------------------------------------------------------
$current_filter = $_GET['status'] ?? 'all';
$allowed_filter = ['all', 'new', 'read', 'resolved'];

if (!in_array($current_filter, $allowed_filter, true)) {
    $current_filter = 'all';
}

try {
    if ($current_filter === 'all') {
        $stmt_inq = $pdo->query(
            "SELECT id, full_name, email, phone, company_name, country,
                    job_title, job_details, submitted_at, status
             FROM contact_inquiries
             ORDER BY submitted_at DESC"
        );
    } else {
        $stmt_inq = $pdo->prepare(
            "SELECT id, full_name, email, phone, company_name, country,
                    job_title, job_details, submitted_at, status
             FROM contact_inquiries
             WHERE status = :status
             ORDER BY submitted_at DESC"
        );
        $stmt_inq->execute([':status' => $current_filter]);
    }
    $inquiries = $stmt_inq->fetchAll();

} catch (PDOException $e) {
    $inquiries = [];
}

// Flash messages
$flash_updated = isset($_GET['updated']);
$flash_deleted = isset($_GET['deleted']);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>/* Theme: apply before paint */
    (function(){var t=localStorage.getItem('ai-solutions-theme');if(t==='light')document.documentElement.setAttribute('data-theme','light');else document.documentElement.removeAttribute('data-theme');}());
    </script>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard | AI-Solutions</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/AI-Solutions-Website/css/admin.css">
    
</head>
<body>

<!-- ============================================================
     TOP NAVBAR
     ============================================================ -->
<nav class="admin-topbar">
    <div class="nav-inner">

        <!-- Brand / Logo -->
        <a href="/AI-Solutions-Website/admin/dashboard.php" class="admin-brand">
            <img src="/AI-Solutions-Website/images/logo.jpg"
                 alt="AI-Solutions Logo"
                 style="height: 40px; width:auto; object-fit:contain; border-radius:5px;"
                 loading="eager">
            <!-- <span class="admin-badge">Admin</span> -->
             <div class="brand-text">
    <span class="brand-name">AI-Solutions</span>
    <small class="brand-subtitle">Admin Panel</small>
</div>
        </a>

        <div class="nav-divider"></div>

        <!-- Nav Links -->
        <div class="admin-nav-links">
            <a href="/AI-Solutions-Website/admin/dashboard.php" class="admin-nav-link active">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </div>

        <!-- ? Right Controls -->

        <div class="admin-right-controls">

            <!-- Administrator -->
            <div class="admin-user-pill d-none d-md-flex">

                <div class="admin-avatar">
                    <?php echo strtoupper(substr($_SESSION['admin_username'], 0, 2)); ?>
                </div>

                <div class="admin-user-info">
                    <span class="admin-role">Administrator</span>
                    <small class="admin-status">
                        <i class="bi bi-circle-fill"></i> Online
                    </small>
                </div>

            </div>

            <!-- Visit Website -->
            <a href="/AI-Solutions-Website/index.php"
            target="_blank"
            class="btn-topbar btn-topbar-view">

                <i class="bi bi-globe2"></i>
                <span>Visit Website</span>

            </a>

            <!-- Logout -->
            <a href="/AI-Solutions-Website/admin/logout.php"
            class="btn-topbar btn-topbar-logout">

                <i class="bi bi-box-arrow-right"></i>
                <span>Logout</span>

            </a>

        </div>
    </div>
</nav>

<!-- ============================================================
     MAIN CONTENT
     ============================================================ -->
<div class="admin-body">

    <!-- Page Title -->
    <div class="d-flex align-items-start justify-content-between mb-4">
        <div>
            <h4 class="admin-page-title">
                <i class="bi bi-speedometer2 me-2" style="color:#d4a847;"></i>Dashboard
            </h4>
            <p class="admin-page-subtitle">Manage website content, customer inquiries, feedback, newsletters, and platform activity from one centralized dashboard.</p>
        </div>
        <div style="font-size:0.82rem; color:#94a3b8; white-space:nowrap; padding-top:4px;">
            <i class="bi bi-calendar3 me-1"></i><?php echo date('l, j F Y'); ?>
        </div>
    </div>

    <!-- Flash Messages -->
    <?php if ($flash_updated): ?>
    <div class="admin-alert admin-alert-success" role="alert">
        <i class="bi bi-check-circle-fill"></i>
        <div>Inquiry status updated successfully.</div>
        <button type="button" onclick="this.parentElement.remove()" style="margin-left:auto; background:none; border:none; cursor:pointer; color:inherit; font-size:1.1rem;">×</button>
    </div>
    <?php endif; ?>

    <?php if ($flash_deleted): ?>
    <div class="admin-alert admin-alert-warning" role="alert">
        <i class="bi bi-trash-fill"></i>
        <div>Inquiry deleted successfully.</div>
        <button type="button" onclick="this.parentElement.remove()" style="margin-left:auto; background:none; border:none; cursor:pointer; color:inherit; font-size:1.1rem;">×</button>
    </div>
    <?php endif; ?>

    <!-- ============================================================
         STATS ROW
         ============================================================ -->
    <div class="row g-3 mb-4">

        <!-- Total Inquiries -->
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-card-icon" style="background:rgba(37,99,235,0.1);">
                        <i class="bi bi-envelope-fill" style="color:#2563eb;"></i>
                    </div>
                    <div>
                        <div class="stat-card-value"><?php echo number_format($total_inquiries); ?></div>
                        <div class="stat-card-label">Total Inquiries</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- New / Unread -->
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-card-icon" style="background:rgba(234,179,8,0.1);">
                        <i class="bi bi-bell-fill" style="color:#d97706;"></i>
                    </div>
                    <div>
                        <div class="stat-card-value"><?php echo number_format($new_inquiries); ?></div>
                        <div class="stat-card-label">New / Unread</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Total Feedback -->
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-card-icon" style="background:rgba(16,185,129,0.1);">
                        <i class="bi bi-chat-square-dots-fill" style="color:#059669;"></i>
                    </div>
                    <div>
                        <div class="stat-card-value"><?php echo number_format($total_feedback); ?></div>
                        <div class="stat-card-label">Feedback Received</div>
                    </div>
                </div>
            </div>
        </div>

        <!-- Average Rating -->
        <div class="col-6 col-lg-3">
            <div class="stat-card">
                <div class="d-flex align-items-center gap-3">
                    <div class="stat-card-icon" style="background:rgba(6,182,212,0.1);">
                        <i class="bi bi-star-fill" style="color:#0891b2;"></i>
                    </div>
                    <div>
                        <div class="stat-card-value"><?php echo htmlspecialchars($avg_rating); ?></div>
                        <div class="stat-card-label">Average Rating</div>
                    </div>
                </div>
            </div>
        </div>

    </div><!-- /.row stats -->

    <!-- ============================================================
         Website Management
         ============================================================ -->
    <div class="mb-4">
        <div class="d-flex align-items-center gap-2 mb-3">
            <i class="bi bi-lightning-charge-fill" style="color:#d4a847;"></i>
            <h6 class="section-heading mb-0">Website Management</h6>
        </div>
        <div class="row g-3">

            <?php
            $actions = [
                ['icon'=>'bi-newspaper',      'color'=>'#6366f1', 'title'=>'Articles',         'sub'=>'Manage blog articles',    'href'=>'/AI-Solutions-Website/admin/articles.php',         'btn'=>'Manage'],
                ['icon'=>'bi-calendar-event', 'color'=>'#0ea5e9', 'title'=>'Events',           'sub'=>'Manage events',           'href'=>'/AI-Solutions-Website/admin/events.php',            'btn'=>'Manage'],
                ['icon'=>'bi-images',         'color'=>'#10b981', 'title'=>'Gallery',          'sub'=>'Upload gallery images',   'href'=>'/AI-Solutions-Website/admin/gallery.php',           'btn'=>'Manage'],
                ['icon'=>'bi-calendar-check', 'color'=>'#8b5cf6', 'title'=>'Demo Requests',    'sub'=>'View demo bookings',      'href'=>'/AI-Solutions-Website/admin/demo_requests.php',     'btn'=>'Manage'],
                ['icon'=>'bi-briefcase',      'color'=>'#f59e0b', 'title'=>'Projects',         'sub'=>'Manage past projects',    'href'=>'/AI-Solutions-Website/admin/projects.php',          'btn'=>'Manage'],
                ['icon'=>'bi-envelope-heart', 'color'=>'#f43f5e', 'title'=>'Newsletter',       'sub'=>'View subscribers',        'href'=>'/AI-Solutions-Website/admin/newsletter.php',        'btn'=>'Manage'],
                ['icon'=>'bi-lock',           'color'=>'#d4a847', 'title'=>'Change Password',  'sub'=>'Update admin password',   'href'=>'/AI-Solutions-Website/admin/change_password.php',   'btn'=>'Manage'],
                ['icon'=>'bi-download',       'color'=>'#64748b', 'title'=>'Export CSV',       'sub'=>'Download inquiries CSV',  'href'=>'/AI-Solutions-Website/admin/export_inquiries.php',  'btn'=>'Download'],
            ];
            foreach ($actions as $a):
            ?>
            <div class="col-6 col-md-3">
                <div class="action-card">
                    <div class="action-card-icon">
                        <i class="bi <?php echo $a['icon']; ?>" style="color:<?php echo $a['color']; ?>;"></i>
                    </div>
                    <div class="action-card-title"><?php echo $a['title']; ?></div>
                    <div class="action-card-sub"><?php echo $a['sub']; ?></div>
                    <a href="<?php echo $a['href']; ?>" class="action-card-btn"><?php echo $a['btn']; ?></a>
                </div>
            </div>
            <?php endforeach; ?>

        </div>
    </div>

    <!-- ============================================================
         INQUIRIES TABLE
         ============================================================ -->
    <div class="table-card">

        <!-- Table Header: Title + Filter Buttons -->
        <div class="table-card-header">
            <div>
                <div class="table-card-title">Contact Inquiries</div>
                <div class="table-card-count">
                    <?php echo count($inquiries); ?> record(s)
                    <?php echo $current_filter !== 'all' ? ' &mdash; filtered by <strong style="color:#f0f4f8;">' . htmlspecialchars(ucfirst($current_filter)) . '</strong>' : ''; ?>
                </div>
            </div>
            <!-- Filter Buttons -->
            <div class="d-flex flex-wrap gap-2">
                <?php
                $filters = [
                    'all'      => ['label'=>'All',      'ia'=>'background:#f0f4f8; color:#0a0f1e; border-color:#f0f4f8;',      'na'=>'background:rgba(255,255,255,0.05); color:#64748b; border:1.5px solid rgba(255,255,255,0.1);'],
                    'new'      => ['label'=>'New',      'ia'=>'background:#eab308; color:#0a0f1e; border-color:#eab308;',      'na'=>'background:rgba(234,179,8,0.08); color:#fde68a; border:1.5px solid rgba(234,179,8,0.2);'],
                    'read'     => ['label'=>'Read',     'ia'=>'background:#06b6d4; color:#0a0f1e; border-color:#06b6d4;',     'na'=>'background:rgba(6,182,212,0.08); color:#a5f3fc; border:1.5px solid rgba(6,182,212,0.2);'],
                    'resolved' => ['label'=>'Resolved', 'ia'=>'background:#22c55e; color:#0a0f1e; border-color:#22c55e;', 'na'=>'background:rgba(34,197,94,0.08); color:#86efac; border:1.5px solid rgba(34,197,94,0.2);'],
                ];
                foreach ($filters as $fkey => $fval):
                    $is_active = ($current_filter === $fkey);
                ?>
                <a href="/AI-Solutions-Website/admin/dashboard.php?status=<?php echo $fkey; ?>"
                   class="filter-btn btn"
                   style="<?php echo $is_active ? $fval['ia'] : $fval['na']; ?>">
                    <?php echo htmlspecialchars($fval['label']); ?>
                </a>
                <?php endforeach; ?>
            </div>
        </div>

        <!-- Table -->
        <div class="table-responsive">
            <table class="table table-hover mb-0" id="inquiriesTable">
                <thead>
                    <tr>
                        <th style="width:48px;">#</th>
                        <th>Name</th>
                        <th>Email</th>
                        <th>Company</th>
                        <th>Country</th>
                        <th>Job Title</th>
                        <th>Date</th>
                        <th>Status</th>
                        <th style="width:90px;">Actions</th>
                    </tr>
                </thead>
                <tbody>

                    <?php if (empty($inquiries)): ?>
                    <tr>
                        <td colspan="9" class="text-center py-5" style="color:#94a3b8;">
                            <i class="bi bi-inbox" style="font-size:2.5rem; display:block; margin-bottom:8px; opacity:0.35;"></i>
                            No inquiries found for this filter.
                        </td>
                    </tr>
                    <?php else: ?>

                    <?php foreach ($inquiries as $inq):
                        $formatted_date = date('j M Y', strtotime($inq['submitted_at']));
                        $initials = strtoupper(substr($inq['full_name'], 0, 2));
                        // Deterministic avatar color based on name
                        $avatar_colors = [
                            ['#2563eb','#06b6d4'], ['#7c3aed','#a78bfa'],
                            ['#059669','#34d399'], ['#dc2626','#f87171'],
                            ['#d97706','#fbbf24'], ['#db2777','#f472b6'],
                        ];
                        $color_pair = $avatar_colors[crc32($inq['full_name']) % count($avatar_colors)];
                    ?>
                    <tr>
                        <td><span class="row-id"><?php echo (int) $inq['id']; ?></span></td>

                        <td>
                            <div class="name-cell">
                                <div class="name-avatar"
                                     style="background:linear-gradient(135deg,<?php echo $color_pair[0]; ?>,<?php echo $color_pair[1]; ?>);">
                                    <?php echo $initials; ?>
                                </div>
                                <span class="name-text"><?php echo htmlspecialchars($inq['full_name']); ?></span>
                            </div>
                        </td>

                        <td>
                            <a href="mailto:<?php echo htmlspecialchars($inq['email']); ?>"
                               class="email-link">
                                <?php echo htmlspecialchars($inq['email']); ?>
                            </a>
                        </td>

                        <td class="tbl-muted"><?php echo htmlspecialchars($inq['company_name'] ?: '—'); ?></td>

                        <td class="tbl-muted"><?php echo htmlspecialchars($inq['country'] ?: '—'); ?></td>

                        <td class="tbl-muted"><?php echo htmlspecialchars($inq['job_title'] ?: '—'); ?></td>

                        <td class="tbl-muted" style="white-space:nowrap;"><?php echo htmlspecialchars($formatted_date); ?></td>

                        <td>
                            <?php
                            $status_cls = ['new'=>'status-new','read'=>'status-read','resolved'=>'status-resolved'][$inq['status']] ?? 'status-new';
                            ?>
                            <span class="status-badge <?php echo $status_cls; ?>">
                                <?php echo htmlspecialchars(ucfirst($inq['status'])); ?>
                            </span>
                        </td>

                        <td>
                            <div class="d-flex align-items-center gap-1">
                                <!-- View -->
                                <button class="tbl-btn tbl-btn-view"
                                        data-bs-toggle="modal"
                                        data-bs-target="#viewInquiryModal"
                                        title="View full inquiry"
                                        data-id="<?php echo (int) $inq['id']; ?>"
                                        data-name="<?php echo htmlspecialchars($inq['full_name']); ?>"
                                        data-email="<?php echo htmlspecialchars($inq['email']); ?>"
                                        data-phone="<?php echo htmlspecialchars($inq['phone'] ?? ''); ?>"
                                        data-company="<?php echo htmlspecialchars($inq['company_name'] ?? ''); ?>"
                                        data-country="<?php echo htmlspecialchars($inq['country'] ?? ''); ?>"
                                        data-jobtitle="<?php echo htmlspecialchars($inq['job_title'] ?? ''); ?>"
                                        data-jobdetails="<?php echo htmlspecialchars($inq['job_details']); ?>"
                                        data-date="<?php echo htmlspecialchars($formatted_date); ?>"
                                        data-status="<?php echo htmlspecialchars($inq['status']); ?>">
                                    <i class="bi bi-eye-fill"></i>
                                </button>

                                <!-- Delete -->
                                <form method="POST" action="dashboard.php" style="display:inline;"
                                      onsubmit="return confirm('Permanently delete this inquiry?');">
                                    <input type="hidden" name="action" value="delete">
                                    <input type="hidden" name="delete_id" value="<?php echo (int) $inq['id']; ?>">
                                    <input type="hidden" name="current_filter" value="<?php echo htmlspecialchars($current_filter); ?>">
                                    <button type="submit" class="tbl-btn tbl-btn-delete" title="Delete inquiry">
                                        <i class="bi bi-trash-fill"></i>
                                    </button>
                                </form>
                            </div>
                        </td>

                    </tr>
                    <?php endforeach; ?>

                    <?php endif; ?>

                </tbody>
            </table>
        </div><!-- /.table-responsive -->

    </div><!-- /.table-card -->

</div><!-- /.admin-body -->

<!-- ============================================================
     VIEW INQUIRY MODAL
     ============================================================ -->
<div class="modal fade" id="viewInquiryModal" tabindex="-1"
     aria-labelledby="viewInquiryModalLabel" aria-hidden="true">
    <div class="modal-dialog modal-lg modal-dialog-centered modal-dialog-scrollable">
        <div class="modal-content">

            <!-- Modal Header -->
            <div class="modal-header">
                <h5 class="modal-title text-white fw-bold" id="viewInquiryModalLabel">
                    <i class="bi bi-envelope-open-fill me-2" style="color:#d4a847;"></i>Inquiry Details
                    <span class="badge ms-2" style="background:#d4a847; color:#0f172a; font-size:0.7rem;" id="modal-id-badge">#</span>
                </h5>
                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>

            <!-- Modal Body -->
            <div class="modal-body">

                <!-- Contact Info Grid -->
                <div class="row g-3 mb-4">
                    <div class="col-md-6">
                        <label class="form-label">Full Name</label>
                        <p class="fw-semibold mb-0" id="modal-name">—</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Email Address</label>
                        <p class="mb-0"><a href="#" id="modal-email-link" class="email-link">—</a></p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Phone</label>
                        <p class="mb-0" id="modal-phone">—</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Company</label>
                        <p class="mb-0" id="modal-company">—</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Country</label>
                        <p class="mb-0" id="modal-country">—</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Job Title</label>
                        <p class="mb-0" id="modal-jobtitle">—</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Submitted</label>
                        <p class="mb-0" id="modal-date">—</p>
                    </div>
                    <div class="col-md-6">
                        <label class="form-label">Current Status</label>
                        <p class="mb-0"><span class="status-badge" id="modal-status-badge">—</span></p>
                    </div>
                </div>

                <!-- Job Details -->
                <div class="mb-4">
                    <label class="form-label small fw-semibold text-uppercase" style="letter-spacing:0.5px; color:#94a3b8;">Project / Job Details</label>
                    <div class="modal-job-details" id="modal-jobdetails">—</div>
                </div>

                <!-- Status Update Form -->
                <div class="modal-status-box">
                    <h6 class="fw-bold mb-3" style="color:#d4a847;">
                        <i class="bi bi-arrow-repeat me-2"></i>Update Status
                    </h6>
                    <form method="POST" action="/AI-Solutions-Website/admin/dashboard.php" id="statusUpdateForm">
                        <input type="hidden" name="action" value="update_status">
                        <input type="hidden" name="inquiry_id" id="modal-inquiry-id" value="">
                        <input type="hidden" name="current_filter" value="<?php echo htmlspecialchars($current_filter); ?>">
                        <div class="d-flex align-items-center gap-3">
                            <select class="form-select" name="status" id="modal-status-select" style="max-width:200px;">
                                <option value="new">?? New</option>
                                <option value="read">?? Read</option>
                                <option value="resolved">?? Resolved</option>
                            </select>
                            <button type="submit" class="btn-admin btn-admin-add">
                                <i class="bi bi-check-circle-fill"></i>Update
                            </button>
                        </div>
                    </form>
                </div>

            </div><!-- /.modal-body -->

            <!-- Modal Footer -->
            <div class="modal-footer">
                <button type="button" class="btn-admin btn-admin-back" data-bs-dismiss="modal">
                    <i class="bi bi-x-lg"></i>Close
                </button>
            </div>

        </div><!-- /.modal-content -->
    </div>
</div>
<!-- END MODAL -->

<!-- Bootstrap JS -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"
        integrity="sha384-C6RzsynM9kWDrMNeT87bh95OGNyZPhcTNXj1NW7RuBCsyN/o0jlpcV8Qyq46cDfL"
        crossorigin="anonymous"></script>

<script>
/**
 * Populate the View Inquiry Modal from data-* attributes
 * on the Eye button that triggered the modal.
 */
document.addEventListener('DOMContentLoaded', function () {

    var viewModal = document.getElementById('viewInquiryModal');

    viewModal.addEventListener('show.bs.modal', function (event) {
        var btn = event.relatedTarget;

        // Read all data attributes from the button
        var id         = btn.getAttribute('data-id')         || '—';
        var name       = btn.getAttribute('data-name')       || '—';
        var email      = btn.getAttribute('data-email')      || '—';
        var phone      = btn.getAttribute('data-phone')      || '—';
        var company    = btn.getAttribute('data-company')    || '—';
        var country    = btn.getAttribute('data-country')    || '—';
        var jobtitle   = btn.getAttribute('data-jobtitle')   || '—';
        var jobdetails = btn.getAttribute('data-jobdetails') || '—';
        var date       = btn.getAttribute('data-date')       || '—';
        var status     = btn.getAttribute('data-status')     || 'new';

        // Populate modal fields
        document.getElementById('modal-id-badge').textContent   = '#' + id;
        document.getElementById('modal-name').textContent       = name;
        document.getElementById('modal-phone').textContent      = phone || '—';
        document.getElementById('modal-company').textContent    = company || '—';
        document.getElementById('modal-country').textContent    = country || '—';
        document.getElementById('modal-jobtitle').textContent   = jobtitle || '—';
        document.getElementById('modal-jobdetails').textContent = jobdetails;
        document.getElementById('modal-date').textContent       = date;

        // Email as link
        var emailEl = document.getElementById('modal-email-link');
        emailEl.textContent = email;
        emailEl.href        = 'mailto:' + email;

        // Status badge
        var statusBadge = document.getElementById('modal-status-badge');
        var statusMap   = {
            'new':      { cls: 'status-badge status-new',      label: 'New' },
            'read':     { cls: 'status-badge status-read',     label: 'Read' },
            'resolved': { cls: 'status-badge status-resolved', label: 'Resolved' }
        };
        var statusInfo = statusMap[status] || { cls: 'status-badge', label: status };
        statusBadge.className   = statusInfo.cls;
        statusBadge.textContent = statusInfo.label;

        // Populate status update form
        document.getElementById('modal-inquiry-id').value    = id;
        document.getElementById('modal-status-select').value = status;
    });

});
</script>

    <script src="/AI-Solutions-Website/js/script.js"></script>
</body>
</html>
