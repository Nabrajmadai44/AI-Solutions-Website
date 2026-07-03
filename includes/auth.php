<?php
/**
 * includes/auth.php
 * Admin Authentication Guard
 * Include at the top of every admin page (after session_start if needed).
 * Redirects unauthenticated users to the login page immediately.
 */

// Start session if not already started
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Check if admin is logged in
if (!isset($_SESSION['admin_logged_in']) || $_SESSION['admin_logged_in'] !== true) {
    // Redirect to login page — adjust path if file is in a subdirectory
    header('Location: login.php');
    exit();
}
