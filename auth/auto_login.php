<?php
/**
 * Auto Login Handler (Remember Me)
 * Include di awal login.php untuk auto-login user yang punya remember token
 */

session_start();

// Jika sudah login, redirect
if (isset($_SESSION['user_id']) && isset($_SESSION['role'])) {
    if ($_SESSION['role'] === 'admin') {
        header('Location: ../admin/dashboard.php');
    } else {
        header('Location: ../peserta/dashboard.php');
    }
    exit;
}

// Cek remember token
if (isset($_COOKIE['remember_token']) && isset($_COOKIE['remember_role'])) {
    require_once __DIR__ . '/../config/database.php';
    
    $token = $_COOKIE['remember_token'];
    $role = $_COOKIE['remember_role'];
    
    // Validasi role
    if (!in_array($role, ['admin', 'peserta'])) {
        setcookie('remember_token', '', time() - 3600, '/');
        setcookie('remember_role', '', time() - 3600, '/');
        exit;
    }
    
    try {
        $table = $role === 'admin' ? 'admin' : 'peserta';
        
        // Cari user dengan remember token
        $stmt = $pdo->prepare("SELECT * FROM {$table} WHERE remember_token IS NOT NULL AND status = 'active'");
        $stmt->execute();
        
        $user_found = false;
        while ($user = $stmt->fetch(PDO::FETCH_ASSOC)) {
            // Verify token
            if (password_verify($token, $user['remember_token'])) {
                // Token valid, set session
                $_SESSION['user_id'] = $user['id'];
                $_SESSION['role'] = $role;
                $_SESSION['nama'] = $user['nama_lengkap'];
                $_SESSION['email'] = $user['email'];
                $_SESSION['foto_profil'] = $user['foto_profil'] ?? null;
                
                if ($role === 'peserta') {
                    $_SESSION['status_peserta'] = $user['status'];
                }
                
                // Update last login
                $updateStmt = $pdo->prepare("UPDATE {$table} SET last_login = NOW() WHERE id = ?");
                $updateStmt->execute([$user['id']]);
                
                // Redirect
                if ($role === 'admin') {
                    header('Location: ../admin/dashboard.php');
                } else {
                    header('Location: ../peserta/dashboard.php');
                }
                exit;
            }
        }
        
        // Token tidak valid, hapus cookie
        if (!$user_found) {
            setcookie('remember_token', '', time() - 3600, '/');
            setcookie('remember_role', '', time() - 3600, '/');
        }
        
    } catch (PDOException $e) {
        error_log('Auto Login Error: ' . $e->getMessage());
    }
}
?>