<?php
/**
 * admin/change_password.php
 * AI-Solutions Admin — Change Admin Password
 */

require_once '../includes/auth.php';
require_once '../config/db.php';

$success_message = '';
$error_messages  = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $current_password  = $_POST['current_password']  ?? '';
    $new_password      = $_POST['new_password']      ?? '';
    $confirm_password  = $_POST['confirm_password']  ?? '';

    // Validate
    if (empty($current_password))  $error_messages[] = 'Current password is required.';
    if (empty($new_password))      $error_messages[] = 'New password is required.';
    if (strlen($new_password) < 8) $error_messages[] = 'New password must be at least 8 characters long.';
    if ($new_password !== $confirm_password) $error_messages[] = 'New password and confirmation do not match.';

    if (empty($error_messages)) {
        try {
            $pdo  = getDBConnection();
            $stmt = $pdo->prepare("SELECT id, password_hash FROM admin_users WHERE id = :id LIMIT 1");
            $stmt->execute([':id' => $_SESSION['admin_id']]);
            $admin = $stmt->fetch();

            if (!$admin || !password_verify($current_password, $admin['password_hash'])) {
                $error_messages[] = 'Your current password is incorrect.';
            } else {
                $new_hash = password_hash($new_password, PASSWORD_BCRYPT);
                $pdo->prepare("UPDATE admin_users SET password_hash = :hash WHERE id = :id")
                    ->execute([':hash' => $new_hash, ':id' => $_SESSION['admin_id']]);
                $success_message = 'Password changed successfully! Your account is now secured with the new password.';
            }
        } catch (PDOException $e) {
            $error_messages[] = 'A database error occurred. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <script>/* Theme: apply before paint */
    (function(){var t=localStorage.getItem('ai-solutions-theme');if(t==='light')document.documentElement.setAttribute('data-theme','light');else document.documentElement.removeAttribute('data-theme');}());
    </script>
    <meta charset="UTF-8"><meta name="viewport" content="width=device-width,initial-scale=1.0">
    <title>Change Password | AI-Solutions Admin</title>
    <meta name="robots" content="noindex,nofollow">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/AI-Solutions-Website/css/admin.css">
</head>
<body>
<?php require_once __DIR__ . '/../includes/admin_navbar.php'; ?>

<div class="admin-body">
    <div class="d-flex align-items-center gap-3 mb-4">
        <a href="dashboard.php" class="btn-admin btn-admin-back"><i class="bi bi-arrow-left me-1"></i>Back to Dashboard</a>
        <h4 class="fw-800 mb-0"><i class="bi bi-shield-lock-fill me-2 text-primary"></i>Change Password</h4>
    </div>

    <div class="row justify-content-center">
        <div class="col-md-7 col-lg-5">

    <?php if (!empty($success_message)): ?>
    <div class="admin-alert admin-alert-success">
        <i class="bi bi-check-circle-fill"></i>
        <div><strong>Password Changed!</strong> <?php echo htmlspecialchars($success_message); ?></div>
        <button type="button" class="admin-alert-close" onclick="this.parentElement.remove()">&times;</button>
    </div>
    <?php endif; ?>

    <?php if (!empty($error_messages)): ?>
    <div class="admin-alert admin-alert-danger">
        <i class="bi bi-exclamation-triangle-fill"></i>
        <div>
            <strong>Please fix the following:</strong>
            <ul class="mb-0 mt-1 ps-3"><?php foreach ($error_messages as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?></ul>
        </div>
        <button type="button" class="admin-alert-close" onclick="this.parentElement.remove()">&times;</button>
    </div>
    <?php endif; ?>

            <!-- Password Card -->
            <div class="upload-card">
                <div class="upload-card-header">
                    <i class="bi bi-key-fill" style="color:#d4a847;font-size:1.2rem;"></i>
                    <h5>Update Your Password</h5>
                    <small style="color:#64748b;margin-left:auto;">Min. 8 characters</small>
                </div>
                <div class="upload-card-body">
                    <form method="POST" action="change_password.php" novalidate>

                        <div class="mb-4">
                            <label for="current_password" class="form-label">Current Password <span style="color:#ef4444;">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:#0d1220;border-color:rgba(255,255,255,0.1);color:#64748b;"><i class="bi bi-lock"></i></span>
                                <input type="password" class="form-control" id="current_password" name="current_password" required autocomplete="current-password">
                                <button class="btn" type="button" id="toggleCurrent" tabindex="-1" style="background:#0d1220;border-color:rgba(255,255,255,0.1);color:#64748b;">
                                    <i class="bi bi-eye" id="eyeCurrent"></i>
                                </button>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="new_password" class="form-label">New Password <span style="color:#ef4444;">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:#0d1220;border-color:rgba(255,255,255,0.1);color:#64748b;"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" id="new_password" name="new_password" required autocomplete="new-password" minlength="8">
                                <button class="btn" type="button" id="toggleNew" tabindex="-1" style="background:#0d1220;border-color:rgba(255,255,255,0.1);color:#64748b;">
                                    <i class="bi bi-eye" id="eyeNew"></i>
                                </button>
                            </div>
                            <div class="mt-2">
                                <div class="progress" style="height:4px;border-radius:2px;background:rgba(255,255,255,0.08);">
                                    <div class="progress-bar" id="strengthBar" role="progressbar" style="width:0%;transition:width .3s ease,background .3s ease;"></div>
                                </div>
                                <div id="strengthLabel" style="font-size:0.75rem;margin-top:4px;"></div>
                            </div>
                        </div>

                        <div class="mb-4">
                            <label for="confirm_password" class="form-label">Confirm New Password <span style="color:#ef4444;">*</span></label>
                            <div class="input-group">
                                <span class="input-group-text" style="background:#0d1220;border-color:rgba(255,255,255,0.1);color:#64748b;"><i class="bi bi-lock-fill"></i></span>
                                <input type="password" class="form-control" id="confirm_password" name="confirm_password" required autocomplete="new-password">
                            </div>
                            <div id="matchHint" style="font-size:0.75rem;margin-top:4px;"></div>
                        </div>

                        <!-- Security Tips -->
                        <div style="background:rgba(212,168,71,0.07);border:1px solid rgba(212,168,71,0.2);border-radius:10px;padding:14px;margin-bottom:20px;">
                            <h6 style="color:#d4a847;font-size:0.82rem;font-weight:700;margin-bottom:8px;">
                                <i class="bi bi-shield-check me-1"></i>Password Tips
                            </h6>
                            <ul style="color:#94a3b8;font-size:0.8rem;margin:0;padding-left:16px;">
                                <li>At least 8 characters long</li>
                                <li>Mix uppercase, lowercase, numbers &amp; symbols</li>
                                <li>Do not reuse passwords from other sites</li>
                            </ul>
                        </div>

                        <button type="submit" class="btn-upload">
                            <i class="bi bi-shield-lock-fill"></i>Change Password
                        </button>

                    </form>
                </div>
            </div>
        </div>
    </div>
</div>
</div>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/js/bootstrap.bundle.min.js"></script>
<script>
// Toggle password visibility
function togglePw(inputId, iconId) {
    var inp = document.getElementById(inputId);
    var ico = document.getElementById(iconId);
    if (inp.type === 'password') { inp.type = 'text'; ico.className = 'bi bi-eye-slash'; }
    else { inp.type = 'password'; ico.className = 'bi bi-eye'; }
}
document.getElementById('toggleCurrent').addEventListener('click', function() { togglePw('current_password','eyeCurrent'); });
document.getElementById('toggleNew').addEventListener('click', function() { togglePw('new_password','eyeNew'); });

// Password strength meter
document.getElementById('new_password').addEventListener('input', function() {
    var pw = this.value;
    var strength = 0;
    if (pw.length >= 8)              strength++;
    if (/[A-Z]/.test(pw))            strength++;
    if (/[0-9]/.test(pw))            strength++;
    if (/[^a-zA-Z0-9]/.test(pw))    strength++;

    var bar    = document.getElementById('strengthBar');
    var label  = document.getElementById('strengthLabel');
    var levels = ['','Weak','Fair','Good','Strong'];
    var colours= ['','#ef4444','#f59e0b','#10b981','#2563eb'];

    bar.style.width     = (strength * 25) + '%';
    bar.style.background= colours[strength] || '';
    label.textContent   = pw.length === 0 ? '' : (levels[strength] || '');
    label.style.color   = colours[strength] || '';
});

// Confirm match hint
document.getElementById('confirm_password').addEventListener('input', function() {
    var hint = document.getElementById('matchHint');
    if (this.value === '') { hint.textContent = ''; return; }
    if (this.value === document.getElementById('new_password').value) {
        hint.textContent = '✓ Passwords match'; hint.style.color = '#10b981';
    } else {
        hint.textContent = '✗ Passwords do not match'; hint.style.color = '#ef4444';
    }
});
</script>
    <script src="/AI-Solutions-Website/js/script.js"></script>
</body>
</html>
