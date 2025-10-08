<?php
/**
 * Peserta Dashboard
 * SIM-PTUN Banjarmasin
 */

// WAJIB: Include auth check di awal file
require_once 'auth_check.php';
require_once __DIR__ . '/../config/database.php';

// Get user statistics
try {
    $user_id = $_SESSION['user_id'];
    
    // Total absensi
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM absensi WHERE peserta_id = :id");
    $stmt->execute([':id' => $user_id]);
    $total_absensi = $stmt->fetch()['total'];
    
    // Total kegiatan
    $stmt = $pdo->prepare("SELECT COUNT(*) as total FROM kegiatan WHERE peserta_id = :id");
    $stmt->execute([':id' => $user_id]);
    $total_kegiatan = $stmt->fetch()['total'];
    
    // Status pengajuan
    $stmt = $pdo->prepare("SELECT status FROM pengajuan WHERE peserta_id = :id ORDER BY id DESC LIMIT 1");
    $stmt->execute([':id' => $user_id]);
    $pengajuan = $stmt->fetch();
    $status_pengajuan = $pengajuan['status'] ?? 'Belum ada';
    
} catch (PDOException $e) {
    error_log('Dashboard Error: ' . $e->getMessage());
    $total_absensi = $total_kegiatan = 0;
    $status_pengajuan = 'Error';
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Dashboard Peserta - SIM PTUN</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- Google Fonts -->
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600;700&display=swap" rel="stylesheet">
    
    <style>
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Poppins', sans-serif;
            background: #f8f9fa;
        }

        .navbar {
            background: linear-gradient(135deg, #00c9a7 0%, #1fb978 100%);
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
        }

        .navbar-brand {
            color: white !important;
            font-weight: 700;
            font-size: 24px;
        }

        .navbar-text {
            color: white !important;
        }

        .navbar .dropdown-toggle {
            color: white !important;
            text-decoration: none;
        }

        .user-avatar {
            width: 40px;
            height: 40px;
            border-radius: 50%;
            object-fit: cover;
            border: 2px solid white;
            margin-right: 10px;
        }

        .container-fluid {
            padding: 30px;
        }

        .welcome-card {
            background: linear-gradient(135deg, #00c9a7 0%, #1fb978 100%);
            color: white;
            padding: 30px;
            border-radius: 15px;
            margin-bottom: 30px;
            box-shadow: 0 5px 20px rgba(0, 201, 167, 0.3);
        }

        .welcome-card h2 {
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .stats-card {
            background: white;
            border-radius: 15px;
            padding: 25px;
            box-shadow: 0 2px 10px rgba(0,0,0,0.05);
            transition: transform 0.3s;
            margin-bottom: 20px;
        }

        .stats-card:hover {
            transform: translateY(-5px);
        }

        .stats-card .icon {
            width: 60px;
            height: 60px;
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 28px;
            margin-bottom: 15px;
        }

        .stats-card.primary .icon {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .stats-card.success .icon {
            background: linear-gradient(135deg, #00c9a7 0%, #1fb978 100%);
            color: white;
        }

        .stats-card.warning .icon {
            background: linear-gradient(135deg, #ffd700 0%, #ffed4e 100%);
            color: #2d3748;
        }

        .stats-card h3 {
            font-size: 36px;
            font-weight: 700;
            color: #2d3748;
        }

        .stats-card p {
            color: #718096;
            font-size: 14px;
        }

        .status-badge {
            padding: 5px 15px;
            border-radius: 20px;
            font-size: 12px;
            font-weight: 600;
            display: inline-block;
        }

        .status-active { background: #d1fae5; color: #065f46; }
        .status-pending { background: #fef3c7; color: #92400e; }
        .status-approved { background: #dbeafe; color: #1e40af; }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg navbar-dark">
        <div class="container-fluid">
            <a class="navbar-brand" href="#">
                <i class="fas fa-graduation-cap"></i> SIM-PTUN
            </a>
            
            <div class="ms-auto d-flex align-items-center">
                <span class="navbar-text me-3">
                    <strong><?= htmlspecialchars(get_peserta_name()) ?></strong>
                </span>
                
                <div class="dropdown">
                    <a href="#" class="dropdown-toggle d-flex align-items-center" data-bs-toggle="dropdown">
                        <img src="<?= htmlspecialchars(get_peserta_foto()) ?>" alt="Avatar" class="user-avatar" onerror="this.src='../assets/img/default-avatar.png'">
                    </a>
                    <ul class="dropdown-menu dropdown-menu-end">
                        <li><a class="dropdown-item" href="profile.php"><i class="fas fa-user"></i> Profil</a></li>
                        <li><hr class="dropdown-divider"></li>
                        <li><a class="dropdown-item text-danger" href="../auth/logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a></li>
                    </ul>
                </div>
            </div>
        </div>
    </nav>

    <!-- Main Content -->
    <div class="container-fluid">
        <!-- Welcome Card -->
        <div class="welcome-card">
            <h2><i class="fas fa-user-graduate"></i> Dashboard Peserta</h2>
            <p>Selamat datang di Sistem Informasi Magang PTUN Banjarmasin</p>
            <span class="status-badge status-<?= strtolower(get_peserta_status()) ?>">
                Status: <?= ucfirst(get_peserta_status()) ?>
            </span>
        </div>

        <?php if(isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show">
            <i class="fas fa-check-circle"></i> <?= htmlspecialchars($_SESSION['success']) ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
        <?php unset($_SESSION['success']); endif; ?>

        <!-- Statistics -->
        <div class="row">
            <div class="col-md-4">
                <div class="stats-card primary">
                    <div class="icon">
                        <i class="fas fa-calendar-check"></i>
                    </div>
                    <h3><?= number_format($total_absensi) ?></h3>
                    <p>Total Absensi</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stats-card success">
                    <div class="icon">
                        <i class="fas fa-tasks"></i>
                    </div>
                    <h3><?= number_format($total_kegiatan) ?></h3>
                    <p>Total Kegiatan</p>
                </div>
            </div>

            <div class="col-md-4">
                <div class="stats-card warning">
                    <div class="icon">
                        <i class="fas fa-file-alt"></i>
                    </div>
                    <h3><?= ucfirst($status_pengajuan) ?></h3>
                    <p>Status Pengajuan</p>
                </div>
            </div>
        </div>

        <!-- Quick Menu -->
        <div class="row mt-4">
            <div class="col-12">
                <div class="card">
                    <div class="card-header bg-white">
                        <h5 class="mb-0"><i class="fas fa-th-large"></i> Menu Cepat</h5>
                    </div>
                    <div class="card-body">
                        <div class="row">
                            <div class="col-md-3 mb-3">
                                <a href="absensi.php" class="btn btn-primary w-100">
                                    <i class="fas fa-calendar-check"></i><br>
                                    Absensi
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="kegiatan.php" class="btn btn-success w-100">
                                    <i class="fas fa-tasks"></i><br>
                                    Kegiatan Harian
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="pengajuan.php" class="btn btn-warning w-100">
                                    <i class="fas fa-file-alt"></i><br>
                                    Pengajuan
                                </a>
                            </div>
                            <div class="col-md-3 mb-3">
                                <a href="sertifikat.php" class="btn btn-info w-100">
                                    <i class="fas fa-certificate"></i><br>
                                    Sertifikat
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>