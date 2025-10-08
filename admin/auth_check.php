<?php
/**
 * Admin Authentication Check
 * Include di setiap halaman admin
 * Path: /admin/auth_check.php
 */

// Include fungsi yang diperlukan
require_once __DIR__ . '/../functions/fungsi_auth.php';
require_once __DIR__ . '/../functions/fungsi_helper.php';
require_once __DIR__ . '/../config/database.php';

// Require admin role (otomatis cek login dan role)
require_admin();

// Cek session timeout
check_session_timeout();

// Get user data
$user_id = get_user_id();
$user_name = get_user_name();
$user_email = get_user_email();
$user_foto = get_user_avatar('admin', $user_id);

// Verifikasi user masih ada dan aktif di database
try {
    $admin = db_query_single(
        "SELECT id, nama_lengkap, email, status, foto_profil, nip, jabatan 
         FROM admin WHERE id = ?",
        [$user_id]
    );
    
    if (!$admin) {
        logout_user();
        set_flash('error', 'Akun tidak ditemukan!');
        redirect('../auth/login.php');
    }
    
    if ($admin['status'] !== 'active') {
        logout_user();
        set_flash('error', 'Akun Anda tidak aktif!');
        redirect('../auth/login.php');
    }
    
    // Update session dengan data terbaru
    $_SESSION['nama'] = $admin['nama_lengkap'];
    $_SESSION['email'] = $admin['email'];
    $_SESSION['nip'] = $admin['nip'] ?? null;
    $_SESSION['jabatan'] = $admin['jabatan'] ?? null;
    
    // Update variabel
    $user_name = $admin['nama_lengkap'];
    $user_email = $admin['email'];
    
} catch (Exception $e) {
    error_log('Admin Auth Check Error: ' . $e->getMessage());
}

// Helper functions untuk backward compatibility
if (!function_exists('get_admin_name')) {
    function get_admin_name() {
        return get_user_name();
    }
}

if (!function_exists('get_admin_foto')) {
    function get_admin_foto() {
        return get_user_avatar('admin');
    }
}
?>