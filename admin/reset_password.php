<?php
/**
 * admin/reset_password.php
 * AI-Solutions — Admin Password Reset Form (token validation + new password)
 */
session_start();
require_once __DIR__ . '/../config/db.php';

$token       = trim($_GET['token'] ?? $_POST['token'] ?? '');
$message     = '';
$messageType = ''; // 'success' | 'error'
$tokenValid  = false;
$adminId     = null;

// ── Validate token ────────────────────────────────────────────────
if (empty($token)) {
    $message     = 'Invalid or missing reset token.';
    $messageType = 'error';
} else {
    try {
        $pdo       = getDBConnection();
        $tokenHash = hash('sha256', $token);

        $stmt = $pdo->prepare("
            SELECT prt.id, prt.admin_id, prt.expires_at, prt.used, au.username
            FROM   password_reset_tokens prt
            JOIN   admin_users au ON au.id = prt.admin_id
            WHERE  prt.token_hash = :hash
            LIMIT  1
        ");
        $stmt->execute([':hash' => $tokenHash]);
        $row = $stmt->fetch();

        if (!$row) {
            $message     = 'This reset link is invalid or has already been used.';
            $messageType = 'error';
        } elseif ($row['used']) {
            $message     = 'This reset link has already been used. Please request a new one.';
            $messageType = 'error';
        } elseif (new DateTime() > new DateTime($row['expires_at'])) {
            $message     = 'This reset link has expired (valid for 1 hour). Please request a new one.';
            $messageType = 'error';
        } else {
            $tokenValid = true;
            $adminId    = $row['admin_id'];
        }
    } catch (\PDOException $e) {
        $message     = 'A server error occurred. Please try again.';
        $messageType = 'error';
        error_log('Reset token DB error: ' . $e->getMessage());
    }
}

// ── Handle new password submission ────────────────────────────────
$errors = [];
if ($_SERVER['REQUEST_METHOD'] === 'POST' && $tokenValid) {
    $newPassword     = $_POST['new_password']     ?? '';
    $confirmPassword = $_POST['confirm_password'] ?? '';

    if (strlen($newPassword) < 8)              $errors[] = 'Password must be at least 8 characters.';
    if ($newPassword !== $confirmPassword)      $errors[] = 'Passwords do not match.';
    if (!preg_match('/[A-Z]/', $newPassword))   $errors[] = 'Include at least one uppercase letter.';
    if (!preg_match('/[0-9]/', $newPassword))   $errors[] = 'Include at least one number.';

    if (empty($errors)) {
        try {
            $pdo      = getDBConnection();
            $newHash  = password_hash($newPassword, PASSWORD_BCRYPT);

            // Update password
            $pdo->prepare("UPDATE admin_users SET password_hash = :hash WHERE id = :id")
                ->execute([':hash' => $newHash, ':id' => $adminId]);

            // Mark token as used
            $pdo->prepare("UPDATE password_reset_tokens SET used = 1 WHERE token_hash = :hash")
                ->execute([':hash' => hash('sha256', $token)]);

            $message     = 'Password reset successfully! You can now log in with your new password.';
            $messageType = 'success';
            $tokenValid  = false; // hide form

        } catch (\PDOException $e) {
            $errors[] = 'Database error. Please try again.';
            error_log('Reset password error: ' . $e->getMessage());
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
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password | AI-Solutions Admin</title>
    <meta name="robots" content="noindex,nofollow">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        *,*::before,*::after{box-sizing:border-box;}
        html,body{height:100%;margin:0;padding:0;}
        body{
            background:#080c14;
            font-family:'Inter',sans-serif;
            display:flex;align-items:center;justify-content:center;
            min-height:100vh;
            background-image:radial-gradient(ellipse 80% 50% at 50% -10%, rgba(212,168,71,0.08) 0%, transparent 60%);
        }
        .card-wrap{ width:100%;max-width:420px;padding:20px; }
        .reset-card{
            background:#0d1220;
            border:1px solid rgba(212,168,71,0.18);
            border-radius:18px;overflow:hidden;
            box-shadow:0 20px 60px rgba(0,0,0,0.5);
        }
        .reset-header{
            background:linear-gradient(135deg,#0f172a,#111827);
            padding:26px 32px 18px;text-align:center;
            border-bottom:1px solid rgba(212,168,71,0.1);
        }
        .reset-body{ padding:26px 32px 22px; }
        .form-label{ color:#94a3b8;font-size:0.78rem;font-weight:600;letter-spacing:0.5px;text-transform:uppercase;margin-bottom:6px; }
        .input-wrap{ position:relative; }
        .input-wrap .icon{
            position:absolute;left:12px;top:50%;transform:translateY(-50%);
            color:rgba(255,255,255,0.3);font-size:0.85rem;pointer-events:none;
        }
        .input-wrap input{
            width:100%;
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.1);
            border-radius:10px;
            color:#f0f4f8;
            padding:11px 42px 11px 36px;
            font-size:0.9rem;font-family:'Inter',sans-serif;
            outline:none;transition:all .2s;
        }
        .input-wrap input:focus{
            background:rgba(255,255,255,0.08);
            border-color:#d4a847;
            box-shadow:0 0 0 3px rgba(212,168,71,0.15);
        }
        .input-wrap input::placeholder{ color:rgba(255,255,255,0.2); }
        .toggle-pw{
            position:absolute;right:12px;top:50%;transform:translateY(-50%);
            background:none;border:none;color:rgba(255,255,255,0.35);
            cursor:pointer;padding:0;font-size:0.9rem;transition:color .2s;
        }
        .toggle-pw:hover{ color:#d4a847; }
        /* Strength bar */
        .strength-bar{ height:3px;border-radius:2px;background:rgba(255,255,255,0.07);margin-top:6px;overflow:hidden; }
        .strength-fill{ height:100%;border-radius:2px;width:0%;transition:width .3s,background .3s; }
        .strength-label{ font-size:0.72rem;color:#64748b;margin-top:3px; }
        /* Buttons */
        .btn-submit{
            width:100%;background:linear-gradient(135deg,#d4a847,#b8912f);
            color:#0a0f1e;border:none;border-radius:10px;
            padding:12px;font-weight:700;font-size:0.95rem;
            cursor:pointer;transition:opacity .2s,transform .1s;
        }
        .btn-submit:hover{ opacity:.9; }
        .btn-submit:active{ transform:scale(.98); }
        /* Alerts */
        .msg-success{
            background:rgba(16,185,129,0.1);border:1px solid rgba(16,185,129,0.25);
            color:#6ee7b7;border-radius:10px;padding:13px 16px;
            font-size:0.84rem;margin-bottom:16px;display:flex;gap:10px;
        }
        .msg-error{
            background:rgba(239,68,68,0.1);border:1px solid rgba(239,68,68,0.25);
            color:#fca5a5;border-radius:10px;padding:13px 16px;
            font-size:0.84rem;margin-bottom:16px;display:flex;gap:10px;
        }
        .err-list{ color:#fca5a5;font-size:0.82rem;margin:0 0 14px;padding-left:16px;list-style:disc; }
        .back-link{
            display:block;text-align:center;color:rgba(255,255,255,0.3);
            font-size:0.82rem;text-decoration:none;margin-top:16px;transition:color .2s;
        }
        .back-link:hover{ color:#d4a847; }
        .tips{ background:rgba(212,168,71,0.06);border:1px solid rgba(212,168,71,0.15);
               border-radius:8px;padding:11px 14px;font-size:0.78rem;color:#94a3b8;margin-bottom:18px; }
        .tips li{ margin-bottom:2px; }
    </style>
</head>
<body>
<div class="card-wrap">
    <div class="reset-card">

        <!-- Header -->
        <div class="reset-header">
            <img src="/AI-Solutions-Website/images/logo.jpg" alt="AI-Solutions"
                 style="height:46px;width:auto;border-radius:9px;display:block;margin:0 auto 12px;">
            <h2 style="color:#f0f4f8;font-weight:700;font-size:1.2rem;margin:0 0 3px;">Set New Password</h2>
            <p style="color:#64748b;font-size:0.78rem;margin:0;">AI-Solutions Admin Panel</p>
        </div>

        <!-- Body -->
        <div class="reset-body">

            <?php if ($messageType === 'success'): ?>
            <div class="msg-success">
                <i class="bi bi-check-circle-fill" style="flex-shrink:0;margin-top:1px;"></i>
                <span><?php echo htmlspecialchars($message); ?></span>
            </div>
            <a href="login.php" class="btn-submit" style="display:block;text-align:center;text-decoration:none;padding:12px;">
                <i class="bi bi-box-arrow-in-right me-2"></i>Go to Login
            </a>

            <?php elseif ($messageType === 'error' && !$tokenValid): ?>
            <div class="msg-error">
                <i class="bi bi-exclamation-triangle-fill" style="flex-shrink:0;margin-top:1px;"></i>
                <span><?php echo htmlspecialchars($message); ?></span>
            </div>
            <a href="forgot_password.php" class="btn-submit" style="display:block;text-align:center;text-decoration:none;padding:12px;">
                <i class="bi bi-envelope me-2"></i>Request New Link
            </a>

            <?php else: ?>
            <?php if (!empty($errors)): ?>
            <ul class="err-list">
                <?php foreach ($errors as $e): ?><li><?php echo htmlspecialchars($e); ?></li><?php endforeach; ?>
            </ul>
            <?php endif; ?>

            <div class="tips">
                <strong style="color:#d4a847;font-size:0.78rem;">Password Requirements:</strong>
                <ul style="margin:6px 0 0;padding-left:14px;">
                    <li>At least 8 characters</li>
                    <li>At least one uppercase letter</li>
                    <li>At least one number</li>
                </ul>
            </div>

            <form method="POST" action="reset_password.php" novalidate>
                <input type="hidden" name="token" value="<?php echo htmlspecialchars($token); ?>">

                <!-- New Password -->
                <div class="mb-3">
                    <label class="form-label">New Password</label>
                    <div class="input-wrap">
                        <i class="bi bi-lock-fill icon"></i>
                        <input type="password" id="new_password" name="new_password"
                               placeholder="Enter new password" required autocomplete="new-password">
                        <button type="button" class="toggle-pw" onclick="togglePw('new_password','icon1')">
                            <i class="bi bi-eye-fill" id="icon1"></i>
                        </button>
                    </div>
                    <div class="strength-bar"><div class="strength-fill" id="strengthFill"></div></div>
                    <div class="strength-label" id="strengthLabel"></div>
                </div>

                <!-- Confirm Password -->
                <div class="mb-4">
                    <label class="form-label">Confirm Password</label>
                    <div class="input-wrap">
                        <i class="bi bi-lock icon"></i>
                        <input type="password" id="confirm_password" name="confirm_password"
                               placeholder="Re-enter new password" required autocomplete="new-password">
                        <button type="button" class="toggle-pw" onclick="togglePw('confirm_password','icon2')">
                            <i class="bi bi-eye-fill" id="icon2"></i>
                        </button>
                    </div>
                    <div class="strength-label" id="matchHint"></div>
                </div>

                <button type="submit" class="btn-submit">
                    <i class="bi bi-shield-lock-fill me-2"></i>Reset Password
                </button>
            </form>
            <?php endif; ?>

            <a href="login.php" class="back-link">
                <i class="bi bi-arrow-left me-1"></i>Back to Login
            </a>
        </div>
    </div>
</div>
<script>
function togglePw(inputId, iconId) {
    var inp = document.getElementById(inputId);
    var ico = document.getElementById(iconId);
    if (inp.type === 'password') { inp.type = 'text'; ico.className = 'bi bi-eye-slash-fill'; }
    else { inp.type = 'password'; ico.className = 'bi bi-eye-fill'; }
}
var pwInput = document.getElementById('new_password');
if (pwInput) {
    pwInput.addEventListener('input', function() {
        var v = this.value, s = 0;
        if (v.length >= 8) s++;
        if (/[A-Z]/.test(v)) s++;
        if (/[0-9]/.test(v)) s++;
        if (/[^a-zA-Z0-9]/.test(v)) s++;
        var fill   = document.getElementById('strengthFill');
        var label  = document.getElementById('strengthLabel');
        var colors = ['','#ef4444','#f59e0b','#22c55e','#d4a847'];
        var labels = ['','Weak','Fair','Good','Strong'];
        fill.style.width      = (s * 25) + '%';
        fill.style.background = colors[s] || '';
        label.textContent     = v.length ? (labels[s] || '') : '';
        label.style.color     = colors[s] || '#64748b';
    });
}
var cfm = document.getElementById('confirm_password');
if (cfm) {
    cfm.addEventListener('input', function() {
        var hint = document.getElementById('matchHint');
        if (!this.value) { hint.textContent = ''; return; }
        var match = this.value === document.getElementById('new_password').value;
        hint.textContent  = match ? '✓ Passwords match' : '✗ Passwords do not match';
        hint.style.color  = match ? '#22c55e' : '#ef4444';
    });
}
</script>
    <script src="/AI-Solutions-Website/js/script.js"></script>
</body>
</html>
