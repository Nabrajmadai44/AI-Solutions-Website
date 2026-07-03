<?php
/**
 * includes/admin_navbar.php
 * Shared Admin Navbar — dark gold theme
 * Matches dashboard.php navbar exactly.
 */
?>
<nav class="admin-topbar">
    <div class="nav-inner">

        <!-- Brand / Logo -->
        <a href="/AI-Solutions-Website/admin/dashboard.php" class="admin-brand">
            <img src="/AI-Solutions-Website/images/logo.jpg"
                 alt="AI-Solutions Logo"
                 style="height:40px; width:auto; object-fit:contain; border-radius:5px;"
                 loading="eager">
            <div class="brand-text">
                <span class="brand-name">AI-Solutions</span>
                <small class="brand-subtitle">Admin Panel</small>
            </div>
        </a>

        <div class="nav-divider"></div>

        <!-- Nav Links -->
        <div class="admin-nav-links">
            <a href="/AI-Solutions-Website/admin/dashboard.php" class="admin-nav-link">
                <i class="bi bi-speedometer2"></i>
                <span>Dashboard</span>
            </a>
        </div>

        <!-- Right Controls -->
        <div class="admin-right-controls">

            <!-- Administrator pill -->
            <div class="admin-user-pill d-none d-md-flex">
                <div class="admin-avatar">
                    <?php echo strtoupper(substr($_SESSION['admin_username'] ?? 'AD', 0, 2)); ?>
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
               class="btn-topbar btn-topbar-view d-none d-sm-flex">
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
