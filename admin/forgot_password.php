<?php
/**
 * admin/forgot_password.php
 * AI-Solutions — Admin Password Reset Request
 */
session_start();
require_once __DIR__ . '/../config/db.php';
require_once __DIR__ . '/../includes/mailer.php';

$message     = '';
$messageType = ''; // 'success' | 'error'

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $email = trim($_POST['email'] ?? '');

    if (empty($email) || !filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message     = 'Please enter a valid email address.';
        $messageType = 'error';
    } else {
        try {
            $pdo  = getDBConnection();
            $stmt = $pdo->prepare("SELECT id, username FROM admin_users WHERE email = :email LIMIT 1");
            $stmt->execute([':email' => $email]);
            $admin = $stmt->fetch();

            if ($admin) {
                // Generate secure random token
                $rawToken  = bin2hex(random_bytes(32));           // 64-char hex
                $tokenHash = hash('sha256', $rawToken);           // store hash only
                $expires   = date('Y-m-d H:i:s', time() + 3600); // 1 hour

                // Delete any existing unused tokens for this admin
                $pdo->prepare("DELETE FROM password_reset_tokens WHERE admin_id = :id AND used = 0")
                    ->execute([':id' => $admin['id']]);

                // Insert new token
                $pdo->prepare(
                    "INSERT INTO password_reset_tokens (admin_id, token_hash, expires_at)
                     VALUES (:admin_id, :token_hash, :expires_at)"
                )->execute([
                    ':admin_id'   => $admin['id'],
                    ':token_hash' => $tokenHash,
                    ':expires_at' => $expires,
                ]);

                // Build reset URL  (raw token goes in URL, hash stored in DB)
                $resetUrl = 'http://' . $_SERVER['HTTP_HOST']
                    . '/AI-Solutions-Website/admin/reset_password.php?token=' . urlencode($rawToken);

                // Send email via PHPMailer
                $mail = createMailer();
                $mail->addAddress($email, $admin['username']);
                $mail->Subject = 'AI-Solutions Admin — Password Reset Request';
                $mail->Body    = '
<!DOCTYPE html>
<html>
<head>
    <script>/* Theme: apply before paint */
    (function(){var t=localStorage.getItem('ai-solutions-theme');if(t==='light')document.documentElement.setAttribute('data-theme','light');else document.documentElement.removeAttribute('data-theme');}());
    </script><meta charset="UTF-8"></head>
<body style="margin:0;padding:0;background:#080c14;font-family:Inter,sans-serif;">
  <table width="100%" cellpadding="0" cellspacing="0">
    <tr><td align="center" style="padding:40px 20px;">
      <table width="480" cellpadding="0" cellspacing="0"
             style="background:#0d1220;border:1px solid rgba(212,168,71,0.2);border-radius:16px;overflow:hidden;">
        <!-- Header -->
        <tr>
          <td style="background:linear-gradient(135deg,#0f172a,#1a2340);padding:32px 40px;text-align:center;border-bottom:1px solid rgba(212,168,71,0.15);">
            <img src="http://' . $_SERVER['HTTP_HOST'] . '/AI-Solutions-Website/images/logo.jpg"
                 alt="AI-Solutions" width="52" height="52"
                 style="border-radius:10px;display:block;margin:0 auto 16px;">
            <h1 style="color:#f0f4f8;font-size:22px;margin:0 0 4px;font-weight:700;">Password Reset</h1>
            <p style="color:#64748b;font-size:13px;margin:0;">AI-Solutions Admin Panel</p>
          </td>
        </tr>
        <!-- Body -->
        <tr>
          <td style="padding:36px 40px;">
            <p style="color:#cbd5e1;font-size:15px;margin:0 0 12px;">Hello <strong style="color:#f0f4f8;">' . htmlspecialchars($admin['username']) . '</strong>,</p>
            <p style="color:#94a3b8;font-size:14px;line-height:1.7;margin:0 0 28px;">
              We received a request to reset the password for your admin account.
              Click the button below to set a new password. This link expires in <strong style="color:#d4a847;">1 hour</strong>.
            </p>
            <div style="text-align:center;margin-bottom:28px;">
              <a href="' . $resetUrl . '"
                 style="display:inline-block;background:linear-gradient(135deg,#d4a847,#b8912f);
                        color:#0a0f1e;text-decoration:none;font-weight:700;font-size:15px;
                        padding:14px 36px;border-radius:10px;letter-spacing:0.3px;">
                🔑 Reset My Password
              </a>
            </div>
            <p style="color:#64748b;font-size:12px;line-height:1.6;margin:0;">
              If you did not request this, you can safely ignore this email —
              your password will not change.<br><br>
              Or copy this link into your browser:<br>
              <span style="color:#d4a847;word-break:break-all;">' . $resetUrl . '</span>
            </p>
          </td>
        </tr>
        <!-- Footer -->
        <tr>
          <td style="background:#080c14;padding:20px 40px;text-align:center;border-top:1px solid rgba(255,255,255,0.06);">
            <p style="color:#374151;font-size:11px;margin:0;">
              © ' . date('Y') . ' AI-Solutions Ltd · Tinkune, Kathmandu, Nepal
            </p>
          </td>
        </tr>
      </table>
    </td></tr>
  </table>
    <script src="/AI-Solutions-Website/js/script.js"></script>
</body>
</html>';

                $mail->AltBody = "Hello {$admin['username']},\n\nReset your password here: {$resetUrl}\n\nThis link expires in 1 hour.\n\nIf you didn't request this, ignore this email.";
                $mail->send();
            }
            // Always show success — prevents email enumeration
            $message     = 'If that email address is registered, a password reset link has been sent. Check your inbox (and spam folder).';
            $messageType = 'success';

        } catch (\PHPMailer\PHPMailer\Exception $e) {
            $message     = 'SMTP Error: ' . $e->getMessage();
            $messageType = 'error';
            error_log('PHPMailer error: ' . $e->getMessage());
        } catch (\Exception $e) {
            $message     = 'Error: ' . $e->getMessage();
            $messageType = 'error';
            error_log('General error: ' . $e->getMessage());
        } catch (\PDOException $e) {
            $message     = 'Database error: ' . $e->getMessage();
            $messageType = 'error';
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
    <title>Forgot Password | AI-Solutions Admin</title>
    <meta name="robots" content="noindex,nofollow">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.2/dist/css/bootstrap.min.css">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="/AI-Solutions-Website/css/style.css">
    <style>
        *,*::before,*::after{box-sizing:border-box;}
        html,body{height:100%;margin:0;padding:0;}
        body{
            background:#080c14;
            font-family:'Inter',sans-serif;
            display:flex;align-items:center;justify-content:center;
            min-height:100vh;
            background-image: radial-gradient(ellipse 80% 50% at 50% -10%, rgba(212,168,71,0.08) 0%, transparent 60%);
        }
        .card-wrap{
            width:100%;max-width:420px;padding:20px;
        }
        .forgot-card{
            background:#0d1220;
            border:1px solid rgba(212,168,71,0.18);
            border-radius:18px;
            overflow:hidden;
            box-shadow:0 20px 60px rgba(0,0,0,0.5);
        }
        .forgot-header{
            background:linear-gradient(135deg,#0f172a,#111827);
            padding:28px 32px 20px;
            text-align:center;
            border-bottom:1px solid rgba(212,168,71,0.1);
        }
        .forgot-body{ padding:28px 32px 24px; }
        .form-control{
            background:rgba(255,255,255,0.05);
            border:1px solid rgba(255,255,255,0.1);
            border-radius:10px;
            color:#f0f4f8;
            padding:11px 14px;
            font-size:0.9rem;
            transition:all .2s;
        }
        .form-control:focus{
            background:rgba(255,255,255,0.08);
            border-color:#d4a847;
            color:#f0f4f8;
            box-shadow:0 0 0 3px rgba(212,168,71,0.15);
        }
        .form-control::placeholder{ color:rgba(255,255,255,0.25); }
        .form-label{ color:#94a3b8;font-size:0.8rem;font-weight:600;letter-spacing:0.5px;text-transform:uppercase;margin-bottom:6px; }
        .btn-reset{
            width:100%;
            background:linear-gradient(135deg,#d4a847,#b8912f);
            color:#0a0f1e;
            border:none;
            border-radius:10px;
            padding:12px;
            font-weight:700;
            font-size:0.95rem;
            cursor:pointer;
            transition:opacity .2s,transform .1s;
            letter-spacing:0.2px;
        }
        .btn-reset:hover{ opacity:.9; }
        .btn-reset:active{ transform:scale(.98); }
        .msg-success{
            background:rgba(16,185,129,0.1);
            border:1px solid rgba(16,185,129,0.25);
            color:#6ee7b7;
            border-radius:10px;
            padding:13px 16px;
            font-size:0.85rem;
            margin-bottom:18px;
            display:flex;align-items:flex-start;gap:10px;
        }
        .msg-error{
            background:rgba(239,68,68,0.1);
            border:1px solid rgba(239,68,68,0.25);
            color:#fca5a5;
            border-radius:10px;
            padding:13px 16px;
            font-size:0.85rem;
            margin-bottom:18px;
            display:flex;align-items:flex-start;gap:10px;
        }
        .back-link{
            display:block;text-align:center;
            color:rgba(255,255,255,0.35);
            font-size:0.82rem;
            text-decoration:none;
            margin-top:18px;
            transition:color .2s;
        }
        .back-link:hover{ color:#d4a847; }
    </style>
</head>
<body>
<div class="card-wrap">
    <div class="forgot-card">

        <!-- Header -->
        <div class="forgot-header">
            <img src="/AI-Solutions-Website/images/logo.jpg" alt="AI-Solutions"
                 style="height:50px;width:auto;border-radius:10px;margin-bottom:14px;display:block;margin-left:auto;margin-right:auto;">
            <h2 style="color:#f0f4f8;font-weight:700;font-size:1.25rem;margin:0 0 4px;">Forgot Password?</h2>
            <p style="color:#64748b;font-size:0.8rem;margin:0;">Enter your admin email to receive a reset link</p>
        </div>

        <!-- Body -->
        <div class="forgot-body">

            <?php if ($messageType === 'success'): ?>
            <div class="msg-success">
                <i class="bi bi-check-circle-fill" style="font-size:1rem;flex-shrink:0;margin-top:1px;"></i>
                <span><?php echo htmlspecialchars($message); ?></span>
            </div>
            <?php elseif ($messageType === 'error'): ?>
            <div class="msg-error">
                <i class="bi bi-exclamation-triangle-fill" style="font-size:1rem;flex-shrink:0;margin-top:1px;"></i>
                <span><?php echo htmlspecialchars($message); ?></span>
            </div>
            <?php endif; ?>

            <?php if ($messageType !== 'success'): ?>
            <form method="POST" action="forgot_password.php" novalidate>
                <div class="mb-3">
                    <label for="email" class="form-label">Admin Email Address</label>
                    <input type="email" class="form-control" id="email" name="email"
                           placeholder="nabrajmadai21@gmail.com"
                           value="<?php echo htmlspecialchars($_POST['email'] ?? ''); ?>"
                           required autocomplete="email">
                </div>
                <button type="submit" class="btn-reset">
                    <i class="bi bi-envelope-fill me-2"></i>Send Reset Link
                </button>
            </form>
            <?php endif; ?>

            <a href="login.php" class="back-link">
                <i class="bi bi-arrow-left me-1"></i>Back to Login
            </a>
        </div>
    </div>
</div>
    <script src="/AI-Solutions-Website/js/script.js"></script>
</body>
</html>
