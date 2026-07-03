<?php
/**
 * admin/login.php
 * AI-Solutions — Admin Panel Login (improved 100vh design)
 */
session_start();

if (isset($_SESSION['admin_logged_in']) && $_SESSION['admin_logged_in'] === true) {
    header('Location: dashboard.php');
    exit();
}

require_once __DIR__ . '/../config/db.php';

$error_message = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $username = trim($_POST['username'] ?? '');
    $password = $_POST['password'] ?? '';

    if (empty($username) || empty($password)) {
        $error_message = 'Please enter both username and password.';
    } else {
        try {
            $pdo  = getDBConnection();
            $stmt = $pdo->prepare(
                "SELECT id, username, password_hash
                 FROM   admin_users
                 WHERE  username = :username
                 LIMIT  1"
            );
            $stmt->execute([':username' => $username]);
            $admin = $stmt->fetch();

            if ($admin && password_verify($password, $admin['password_hash'])) {
                session_regenerate_id(true);
                $_SESSION['admin_logged_in'] = true;
                $_SESSION['admin_username']  = $admin['username'];
                $_SESSION['admin_id']        = $admin['id'];
                header('Location: dashboard.php');
                exit();
            } else {
                $error_message = 'Invalid username or password.';
            }
        } catch (PDOException $e) {
            $error_message = 'Server error. Please try again later.';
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
    <title>Admin Login | AI-Solutions</title>
    <meta name="robots" content="noindex, nofollow">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700;800&display=swap" rel="stylesheet">
    <style>
        /* ── Reset & Base ─────────────────────────────────────── */
        *, *::before, *::after { box-sizing: border-box; margin: 0; padding: 0; }
        html, body {
            height: 100%;
            overflow: hidden;  /* enforces 100vh — no scroll */
        }
        body {
            background: #080c14;
            font-family: 'Inter', sans-serif;
            display: flex;
            align-items: center;
            justify-content: center;
            min-height: 100vh;
            /* Subtle radial glow at top */
            background-image:
                radial-gradient(ellipse 70% 40% at 50% -5%,  rgba(212,168,71,0.1) 0%, transparent 65%),
                radial-gradient(ellipse 40% 30% at 80% 90%,  rgba(37,99,235,0.05) 0%, transparent 60%);
        }

        /* ── Floating grid background ─────────────────────────── */
        body::before {
            content: '';
            position: fixed; inset: 0;
            background-image:
                linear-gradient(rgba(212,168,71,0.03) 1px, transparent 1px),
                linear-gradient(90deg, rgba(212,168,71,0.03) 1px, transparent 1px);
            background-size: 48px 48px;
            pointer-events: none;
        }

        /* ── Card ─────────────────────────────────────────────── */
        .login-wrap {
            position: relative;
            width: 100%;
            max-width: 400px;
            padding: 16px;
            z-index: 1;
        }
        .login-card {
            background: #0d1220;
            border: 1px solid rgba(212,168,71,0.2);
            border-radius: 20px;
            overflow: hidden;
            box-shadow:
                0 0 0 1px rgba(255,255,255,0.03),
                0 24px 64px rgba(0,0,0,0.55),
                0 0 80px rgba(212,168,71,0.05);
        }

        /* ── Header ───────────────────────────────────────────── */
        .login-header {
            background: linear-gradient(160deg, #0f172a 0%, #111827 100%);
            padding: 24px 28px 18px;
            text-align: center;
            border-bottom: 1px solid rgba(212,168,71,0.1);
        }
        .login-header img {
            height: 52px; width: auto;
            border-radius: 10px;
            display: block;
            margin: 0 auto 12px;
            box-shadow: 0 4px 20px rgba(212,168,71,0.2);
        }
        .login-header h1 {
            color: #f0f4f8;
            font-size: 1.3rem;
            font-weight: 750;
            letter-spacing: -0.3px;
            margin-bottom: 2px;
        }
        .login-header p {
            color: #64748b;
            font-size: 0.78rem;
            letter-spacing: 0.5px;
        }

        /* ── Body ─────────────────────────────────────────────── */
        .login-body { padding: 22px 28px 20px; }

        /* ── Alert ────────────────────────────────────────────── */
        .login-alert {
            background: rgba(239,68,68,0.1);
            border: 1px solid rgba(239,68,68,0.25);
            border-radius: 10px;
            color: #fca5a5;
            font-size: 0.82rem;
            padding: 10px 14px;
            margin-bottom: 16px;
            display: flex;
            align-items: center;
            gap: 9px;
        }

        /* ── Form Labels ──────────────────────────────────────── */
        .field-label {
            display: block;
            color: #94a3b8;
            font-size: 0.75rem;
            font-weight: 600;
            letter-spacing: 0.5px;
            text-transform: uppercase;
            margin-bottom: 6px;
        }

        /* ── Input Group ──────────────────────────────────────── */
        .input-row {
            position: relative;
            display: flex;
            align-items: center;
            background: rgba(255,255,255,0.04);
            border: 1px solid rgba(255,255,255,0.09);
            border-radius: 10px;
            transition: border-color .2s, box-shadow .2s;
            overflow: hidden;
        }
        .input-row:focus-within {
            border-color: #d4a847;
            box-shadow: 0 0 0 3px rgba(212,168,71,0.12);
            background: rgba(255,255,255,0.06);
        }
        .input-icon {
            color: rgba(255,255,255,0.25);
            font-size: 0.85rem;
            padding: 0 12px;
            flex-shrink: 0;
        }
        .input-row input {
            flex: 1;
            background: none;
            border: none;
            outline: none;
            color: #f0f4f8;
            font-size: 0.88rem;
            font-family: 'Inter', sans-serif;
            padding: 10px 10px 10px 0;
        }
        .input-row input::placeholder { color: rgba(255,255,255,0.2); }
        .toggle-eye {
            background: none;
            border: none;
            color: rgba(255,255,255,0.25);
            cursor: pointer;
            padding: 0 12px;
            font-size: 0.9rem;
            transition: color .2s;
        }
        .toggle-eye:hover { color: #d4a847; }

        /* ── Forgot link ──────────────────────────────────────── */
        .forgot-link {
            display: block;
            text-align: right;
            font-size: 0.75rem;
            color: #64748b;
            text-decoration: none;
            margin-top: 6px;
            transition: color .2s;
        }
        .forgot-link:hover { color: #d4a847; }

        /* ── Submit Button ────────────────────────────────────── */
        .btn-login {
            width: 100%;
            background: linear-gradient(135deg, #d4a847, #b8912f);
            color: #0a0f1e;
            border: none;
            border-radius: 10px;
            padding: 11px;
            font-weight: 700;
            font-size: 0.92rem;
            font-family: 'Inter', sans-serif;
            cursor: pointer;
            transition: opacity .2s, transform .1s;
            letter-spacing: 0.2px;
            margin-top: 18px;
            display: flex;
            align-items: center;
            justify-content: center;
            gap: 8px;
        }
        .btn-login:hover  { opacity: .88; }
        .btn-login:active { transform: scale(.98); }

        /* ── Footer links ─────────────────────────────────────── */
        .login-footer {
            text-align: center;
            padding: 12px 28px 16px;
            border-top: 1px solid rgba(255,255,255,0.05);
        }
        .login-footer a {
            color: rgba(255,255,255,0.28);
            font-size: 0.78rem;
            text-decoration: none;
            transition: color .2s;
        }
        .login-footer a:hover { color: #d4a847; }

        /* ── Divider ──────────────────────────────────────────── */
        .divider {
            display: inline-block;
            color: rgba(255,255,255,0.1);
            margin: 0 8px;
            font-size: 0.7rem;
        }

        /* ── Responsive ───────────────────────────────────────── */
        @media (max-height: 560px) {
            .login-header { padding: 14px 28px 12px; }
            .login-header img { height: 38px; margin-bottom: 8px; }
            .login-body { padding: 16px 28px 14px; }
        }
    </style>
</head>
<body>

<div class="login-wrap">
    <div class="login-card">

        <!-- ── Header ── -->
        <div class="login-header">
            <img src="/AI-Solutions-Website/images/logo.jpg" alt="AI-Solutions Logo" loading="eager">
            <h1>AI-Solutions</h1>
            <p>ADMIN PANEL LOGIN</p>
        </div>

        <!-- ── Body ── -->
        <div class="login-body">

            <!-- Error Alert -->
            <?php if (!empty($error_message)): ?>
            <div class="login-alert" role="alert">
                <i class="bi bi-shield-exclamation" style="flex-shrink:0;font-size:1rem;"></i>
                <span><?php echo htmlspecialchars($error_message); ?></span>
            </div>
            <?php endif; ?>

            <!-- Login Form -->
            <form method="POST" action="/AI-Solutions-Website/admin/login.php" novalidate id="loginForm">

                <!-- Username -->
                <div style="margin-bottom:14px;">
                    <label for="username" class="field-label">Username</label>
                    <div class="input-row">
                        <i class="bi bi-person-fill input-icon"></i>
                        <input type="text" id="username" name="username"
                               placeholder="Enter username"
                               value="<?php echo htmlspecialchars($_POST['username'] ?? ''); ?>"
                               required autocomplete="username">
                    </div>
                </div>

                <!-- Password -->
                <div>
                    <label for="password" class="field-label">Password</label>
                    <div class="input-row">
                        <i class="bi bi-lock-fill input-icon"></i>
                        <input type="password" id="password" name="password"
                               placeholder="Enter password"
                               required autocomplete="current-password">
                        <button type="button" class="toggle-eye" id="togglePw" title="Show/hide password">
                            <i class="bi bi-eye-fill" id="eyeIcon"></i>
                        </button>
                    </div>
                    <a href="/AI-Solutions-Website/admin/forgot_password.php" class="forgot-link">
                        Forgot password?
                    </a>
                </div>

                <!-- Submit -->
                <button type="submit" class="btn-login" id="loginBtn">
                    <i class="bi bi-box-arrow-in-right"></i>
                    Sign In to Admin
                </button>

            </form>
        </div>

        <!-- ── Footer ── -->
        <div class="login-footer">
            <a href="/AI-Solutions-Website/index.php">
                <i class="bi bi-arrow-left me-1"></i>Back to Website
            </a>
            <span class="divider">•</span>
            <a href="/AI-Solutions-Website/admin/forgot_password.php">
                Reset Password
            </a>
        </div>

    </div>
</div>

<script>
// Password toggle
document.getElementById('togglePw').addEventListener('click', function () {
    var inp  = document.getElementById('password');
    var icon = document.getElementById('eyeIcon');
    if (inp.type === 'password') {
        inp.type = 'text';
        icon.className = 'bi bi-eye-slash-fill';
    } else {
        inp.type = 'password';
        icon.className = 'bi bi-eye-fill';
    }
});

// Loading state on submit
document.getElementById('loginForm').addEventListener('submit', function () {
    var btn = document.getElementById('loginBtn');
    btn.innerHTML = '<i class="bi bi-hourglass-split"></i> Signing in…';
    btn.style.opacity = '0.7';
    btn.disabled = true;
});
</script>

    <script src="/AI-Solutions-Website/js/script.js"></script>
</body>
</html>
