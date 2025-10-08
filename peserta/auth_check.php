<?php
/**
 * Peserta Authentication Check
 * Include di setiap halaman peserta
 * Path: /peserta/auth_check.php
 */

// Include fungsi yang diperlukan
require_once __DIR__ . '/../functions/fungsi_auth.php';
require_once __DIR__ . '/../functions/fungsi_helper.php';
require_once __DIR__ . '/../config/database.php';

// Require peserta role (otomatis cek login dan role)
require_peserta();

// Cek session timeout
check_session_timeout();

// Get user data
$user_id = get_user_id();
$user_name = get_user_name();
$user_email = get_user_email();
$user_foto = get_user_avatar('peserta', $user_id);

// Verifikasi user masih ada di database
try {
    $peserta = db_query_single(
        "SELECT id, nama_lengkap, email, status, foto_profil, nim, universitas 
         FROM peserta WHERE id = ?",
        [$user_id]
    );
    
    if (!$peserta) {
        logout_user();
        set_flash('error', 'Akun tidak ditemukan!');
        redirect('../auth/login.php');
    }
    
    // Cek status peserta (allow: active, pending, approved)
    $allowed_status = ['active', 'pending', 'approved'];
    if (!in_array($peserta['status'], $allowed_status)) {
        logout_user();
        set_flash('error', 'Akun Anda tidak aktif atau telah dinonaktifkan!');
        redirect('../auth/login.php');
    }
    
    // Update session dengan data terbaru
    $_SESSION['nama'] = $peserta['nama_lengkap'];
    $_SESSION['email'] = $peserta['email'];
    $_SESSION['nim'] = $peserta['nim'] ?? null;
    $_SESSION['universitas'] = $peserta['universitas'] ?? null;
    $_SESSION['status_peserta'] = $peserta['status'];
    
    // Update variabel
    $user_name = $peserta['nama_lengkap'];
    $user_email = $peserta['email'];
    $user_nim = $peserta['nim'] ?? '-';
    $user_universitas = $peserta['universitas'] ?? '-';
    
    // Cek status pengajuan terbaru
    $pengajuan = db_query_single(
        "SELECT id, status_pengajuan 
         FROM pengajuan 
         WHERE peserta_id = ? 
         ORDER BY created_at DESC 
         LIMIT 1",
        [$user_id]
    );
    
    if ($pengajuan) {
        $_SESSION['pengajuan_id'] = $pengajuan['id'];
        $_SESSION['status_pengajuan'] = $pengajuan['status_pengajuan'];
        $status_pengajuan = $pengajuan['status_pengajuan'];
    } else {
        $_SESSION['status_pengajuan'] = 'belum_ada';
        $status_pengajuan = 'belum_ada';
    }
    
} catch (Exception $e) {
    error_log('Peserta Auth Check Error: ' . $e->getMessage());
    
    // Set default values
    $user_nim = $_SESSION['nim'] ?? '-';
    $user_universitas = $_SESSION['universitas'] ?? '-';
    $status_pengajuan = $_SESSION['status_pengajuan'] ?? 'belum_ada';
}

// Helper functions untuk backward compatibility
if (!function_exists('get_peserta_name')) {
    function get_peserta_name() {
        return get_user_name();
    }
}

if (!function_exists('get_peserta_foto')) {
    function get_peserta_foto() {
        return get_user_avatar('peserta');
    }
}

if (!function_exists('get_peserta_nim')) {
    function get_peserta_nim() {
        return $_SESSION['nim'] ?? '-';
    }
}

if (!function_exists('get_status_pengajuan')) {
    function get_status_pengajuan() {
        return $_SESSION['status_pengajuan'] ?? 'belum_ada';
    }
}
?>