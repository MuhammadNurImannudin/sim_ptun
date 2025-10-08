<?php
/**
 * Admin Index - Landing Page
 * Redirect to dashboard
 */

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include auth functions
require_once __DIR__ . '/../functions/fungsi_auth.php';
require_once __DIR__ . '/../functions/fungsi_helper.php';

// Check if user is admin
if (!is_logged_in()) {
    redirect('../auth/login.php');
}

if (get_user_role() !== 'admin') {
    redirect('../peserta/dashboard.php');
}

// Redirect to dashboard
redirect('dashboard.php');
?>