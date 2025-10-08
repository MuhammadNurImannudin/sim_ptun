<?php
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();
require_once '../config/database.php';

// Check if database connection exists
if (!isset($pdo)) {
    die("Database connection failed. Please check your database configuration.");
}

// Cek apakah form sudah disubmit
if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    header('Location: register.php');
    exit();
}

// Ambil data dari form
$nama_lengkap = trim($_POST['nama_lengkap']);
$nim = trim($_POST['nim']);
$email = trim($_POST['email']);
$no_telepon = trim($_POST['no_telepon']);

// Handle universitas (bisa dari dropdown atau manual input)
$universitas = '';
if (!empty($_POST['universitas_manual'])) {
    $universitas = trim($_POST['universitas_manual']);
} elseif (!empty($_POST['universitas']) && $_POST['universitas'] !== 'other') {
    $universitas = trim($_POST['universitas']);
}

$jurusan = trim($_POST['jurusan']);
$semester = $_POST['semester'];
$password = $_POST['password'];
$konfirmasi_password = $_POST['konfirmasi_password'];
$agree_terms = isset($_POST['agree_terms']) ? true : false;

// Validasi input
$errors = [];

if (empty($nama_lengkap)) {
    $errors[] = "Nama lengkap harus diisi";
} elseif (strlen($nama_lengkap) < 3) {
    $errors[] = "Nama lengkap minimal 3 karakter";
}

if (empty($nim)) {
    $errors[] = "NIM harus diisi";
}

if (empty($email)) {
    $errors[] = "Email harus diisi";
} elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
    $errors[] = "Format email tidak valid";
}

if (empty($no_telepon)) {
    $errors[] = "Nomor telepon harus diisi";
} elseif (!preg_match('/^[0-9]{10,15}$/', $no_telepon)) {
    $errors[] = "Nomor telepon tidak valid (10-15 digit)";
}

if (empty($universitas)) {
    $errors[] = "Universitas harus diisi";
}

if (empty($jurusan)) {
    $errors[] = "Jurusan harus diisi";
}

if (empty($semester) || $semester < 1 || $semester > 8) {
    $errors[] = "Semester tidak valid";
}

if (empty($password)) {
    $errors[] = "Password harus diisi";
} elseif (strlen($password) < 6) {
    $errors[] = "Password minimal 6 karakter";
}

if ($password !== $konfirmasi_password) {
    $errors[] = "Password dan konfirmasi password tidak cocok";
}

if (!$agree_terms) {
    $errors[] = "Anda harus menyetujui syarat dan ketentuan";
}

if (!empty($errors)) {
    $_SESSION['error'] = implode('<br>', $errors);
    header('Location: register.php');
    exit();
}

try {
    // Cek apakah email sudah terdaftar
    $stmt = $pdo->prepare("SELECT id FROM users WHERE email = ?");
    $stmt->execute([$email]);
    if ($stmt->rowCount() > 0) {
        $_SESSION['error'] = "Email sudah terdaftar, gunakan email lain";
        header('Location: register.php');
        exit();
    }

    // Cek apakah NIM sudah terdaftar
    $stmt = $pdo->prepare("SELECT id FROM users WHERE nim = ?");
    $stmt->execute([$nim]);
    if ($stmt->rowCount() > 0) {
        $_SESSION['error'] = "NIM sudah terdaftar";
        header('Location: register.php');
        exit();
    }

    // Hash password
    $hashed_password = password_hash($password, PASSWORD_DEFAULT);

    // Insert data ke database
    $sql = "INSERT INTO users (
        nama_lengkap, 
        nim, 
        email, 
        no_telepon, 
        universitas, 
        jurusan, 
        semester, 
        password, 
        role,
        status,
        created_at
    ) VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'mahasiswa', 'pending', NOW())";

    $stmt = $pdo->prepare($sql);
    $result = $stmt->execute([
        $nama_lengkap,
        $nim,
        $email,
        $no_telepon,
        $universitas,
        $jurusan,
        $semester,
        $hashed_password
    ]);

    if ($result) {
        $_SESSION['success'] = "Pendaftaran berhasil! Silakan login dengan akun Anda";
        header('Location: login.php');
        exit();
    } else {
        throw new Exception("Gagal menyimpan data");
    }

} catch (PDOException $e) {
    error_log("Registration Error: " . $e->getMessage());
    $_SESSION['error'] = "Error Database: " . $e->getMessage();
    header('Location: register.php');
    exit();
} catch (Exception $e) {
    error_log("General Error: " . $e->getMessage());
    $_SESSION['error'] = "Terjadi kesalahan: " . $e->getMessage();
    header('Location: register.php');
    exit();
}
?>