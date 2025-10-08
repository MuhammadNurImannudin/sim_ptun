<?php
/**
 * Logout
 * Path: /auth/logout.php
 */

session_start();

// Include database untuk hapus remember token
require_once __DIR__ . '/../config/database.php';

// Simpan role untuk tahu tabel mana yang harus diupdate
$user_id = $_SESSION['user_id'] ?? null;
$role = $_SESSION['role'] ?? null;

// Hapus remember token dari database
if ($user_id && $role && isset($pdo)) {
    try {
        $table = ($role === 'admin') ? 'admin' : 'peserta';
        $stmt = $pdo->prepare("UPDATE {$table} SET remember_token = NULL WHERE id = :id");
        $stmt->execute([':id' => $user_id]);
    } catch (PDOException $e) {
        error_log('Logout Error: ' . $e->getMessage());
    }
}

// Hapus semua session
$_SESSION = array();

// Hapus cookie session
if (isset($_COOKIE[session_name()])) {
    setcookie(session_name(), '', time() - 3600, '/');
}

// Hapus remember token cookies
if (isset($_COOKIE['remember_token'])) {
    setcookie('remember_token', '', time() - 3600, '/');
}
if (isset($_COOKIE['remember_role'])) {
    setcookie('remember_role', '', time() - 3600, '/');
}

// Destroy session
session_destroy();

// Set success message untuk login page
session_start(); // Start new session untuk pesan
$_SESSION['success'] = 'Anda telah logout. Sampai jumpa!';

// Redirect ke login
header('Location: login.php');
exit;
?>