<?php
/**
 * Process Login - SIMPLIFIED VERSION
 * Menggunakan fungsi login_user() dari fungsi_auth.php
 */

// Start session
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include functions
require_once __DIR__ . '/../functions/fungsi_auth.php';
require_once __DIR__ . '/../functions/fungsi_helper.php';
require_once __DIR__ . '/../config/database.php';

// Redirect jika bukan POST request
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    redirect('login.php');
}

// Ambil data dari form
$email = trim($_POST['email'] ?? '');
$password = $_POST['password'] ?? '';
$role = strtolower(trim($_POST['role'] ?? ''));
$remember = isset($_POST['remember']);

// Validasi input dasar
if (empty($email) || empty($password) || empty($role)) {
    set_flash('error', 'Semua field harus diisi!');
    redirect('login.php');
}

// Validasi email format
if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    set_flash('error', 'Format email tidak valid!');
    redirect('login.php');
}

// Validasi role
if (!in_array($role, ['admin', 'peserta'], true)) {
    set_flash('error', 'Pilih role yang valid!');
    redirect('login.php');
}

try {
    // Tentukan tabel berdasarkan role
    $table = ($role === 'admin') ? 'admin' : 'peserta';
    
    // Cek user di database sesuai role
    $stmt = $pdo->prepare("SELECT * FROM {$table} WHERE email = :email LIMIT 1");
    $stmt->execute([':email' => $email]);
    $user = $stmt->fetch(PDO::FETCH_ASSOC);
    
    // User tidak ditemukan
    if (!$user) {
        set_flash('error', "Email tidak terdaftar sebagai {$role}!");
        redirect('login.php');
    }
    
    // Verifikasi password
    if (!password_verify($password, $user['password'])) {
        set_flash('error', 'Password salah!');
        redirect('login.php');
    }
    
    // Cek status user
    if ($role === 'admin') {
        if ($user['status'] !== 'active') {
            set_flash('error', 'Akun admin tidak aktif!');
            redirect('login.php');
        }
    } else {
        // Untuk peserta, izinkan status: active, pending, approved
        $allowed_status = ['active', 'pending', 'approved'];
        if (!in_array($user['status'], $allowed_status, true)) {
            set_flash('error', 'Akun Anda tidak aktif atau telah dinonaktifkan!');
            redirect('login.php');
        }
    }
    
    // === LOGIN BERHASIL ===
    // Regenerate session untuk keamanan
    session_regenerate_id(true);
    
    // Set session data
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['role'] = $role;
    $_SESSION['nama'] = $user['nama_lengkap'];
    $_SESSION['email'] = $user['email'];
    $_SESSION['login_time'] = time();
    
    // Data tambahan untuk admin
    if ($role === 'admin') {
        $_SESSION['nip'] = $user['nip'] ?? null;
        $_SESSION['jabatan'] = $user['jabatan'] ?? null;
    }
    
    // Data tambahan untuk peserta
    if ($role === 'peserta') {
        $_SESSION['nim'] = $user['nim'] ?? null;
        $_SESSION['universitas'] = $user['universitas'] ?? null;
        $_SESSION['status_peserta'] = $user['status'];
        
        // Cek status pengajuan peserta
        $stmt_pengajuan = $pdo->prepare("
            SELECT id, status_pengajuan 
            FROM pengajuan 
            WHERE peserta_id = :peserta_id 
            ORDER BY created_at DESC 
            LIMIT 1
        ");
        $stmt_pengajuan->execute([':peserta_id' => $user['id']]);
        $pengajuan = $stmt_pengajuan->fetch(PDO::FETCH_ASSOC);
        
        if ($pengajuan) {
            $_SESSION['pengajuan_id'] = $pengajuan['id'];
            $_SESSION['status_pengajuan'] = $pengajuan['status_pengajuan'];
        } else {
            $_SESSION['status_pengajuan'] = 'belum_ada';
        }
    }
    
    // Update last login
    $stmt_update = $pdo->prepare("UPDATE {$table} SET last_login = NOW() WHERE id = :id");
    $stmt_update->execute([':id' => $user['id']]);
    
    // Log activity
    try {
        $stmt_log = $pdo->prepare("
            INSERT INTO log_activity 
            (user_id, role, action, module, ip_address, user_agent, created_at) 
            VALUES (:user_id, :role, 'Login ke sistem', 'authentication', :ip, :ua, NOW())
        ");
        $stmt_log->execute([
            ':user_id' => $user['id'],
            ':role' => $role,
            ':ip' => $_SERVER['REMOTE_ADDR'] ?? 'Unknown',
            ':ua' => substr($_SERVER['HTTP_USER_AGENT'] ?? 'Unknown', 0, 255)
        ]);
    } catch (PDOException $e) {
        error_log('Log Activity Error: ' . $e->getMessage());
    }
    
    // Remember me functionality
    if ($remember) {
        $token = bin2hex(random_bytes(32));
        $expiry = time() + (86400 * 30); // 30 hari
        
        // Set cookies
        setcookie('remember_token', $token, [
            'expires' => $expiry,
            'path' => '/',
            'secure' => false, // Set true jika HTTPS
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        
        setcookie('remember_role', $role, [
            'expires' => $expiry,
            'path' => '/',
            'secure' => false,
            'httponly' => true,
            'samesite' => 'Lax'
        ]);
        
        // Simpan hashed token ke database
        $hashed_token = password_hash($token, PASSWORD_DEFAULT);
        $stmt_token = $pdo->prepare("UPDATE {$table} SET remember_token = :token WHERE id = :id");
        $stmt_token->execute([
            ':token' => $hashed_token,
            ':id' => $user['id']
        ]);
    }
    
    // Set success message
    set_flash('success', 'Login berhasil! Selamat datang, ' . htmlspecialchars($user['nama_lengkap']));
    
    // Tentukan redirect URL
    $redirect_url = ($role === 'admin') ? '../admin/dashboard.php' : '../peserta/dashboard.php';
    
    // Redirect
    redirect($redirect_url);
    
} catch (PDOException $e) {
    // Log error
    error_log('Login Error: ' . $e->getMessage());
    
    set_flash('error', 'Terjadi kesalahan sistem. Silakan coba lagi.');
    redirect('login.php');
}
?>