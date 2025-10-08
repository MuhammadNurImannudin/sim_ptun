<?php
/**
 * Admin Dashboard
 * Main dashboard with statistics and overview
 */

$page_title = "Dashboard";
require_once 'includes/header.php';

// Get statistics
$total_peserta = db_count('peserta', "status IN ('active', 'approved')");
$total_pengajuan_pending = db_count('pengajuan', "status = 'pending'");
$total_pengajuan_approved = db_count('pengajuan', "status = 'approved'");
$total_pengajuan_rejected = db_count('pengajuan', "status = 'rejected'");

// Absensi hari ini
$today = date('Y-m-d');
$absensi_today = db_count('absensi', "DATE(tanggal) = ?", [$today]);

// Kegiatan pending verification
$kegiatan_pending = db_count('kegiatan', "status = 'pending'");

// Get recent pengajuan
$recent_pengajuan = db_query("
    SELECT p.*, ps.nama_lengkap, ps.email, ps.telepon
    FROM pengajuan p
    LEFT JOIN peserta ps ON p.peserta_id = ps.id
    ORDER BY p.created_at DESC
    LIMIT 5
");

// Get active periods
$active_periods = db_query("
    SELECT * FROM periode 
    WHERE status = 'active' 
    AND tanggal_mulai <= CURDATE() 
    AND tanggal_selesai >= CURDATE()
    ORDER BY tanggal_mulai DESC
");
?>

<?php require_once 'includes/navbar.php'; ?>
<?php require_once 'includes/sidebar.php'; ?>

<!-- Page Header -->
<div class="page-header fade-in">
    <div class="d-flex justify-content-between align-items-center">
        <div>
            <h1 class="page-title">Dashboard</h1>
            <p class="page-subtitle">Selamat datang kembali, <?php echo htmlspecialchars($user_name); ?>! 👋</p>
        </div>
        <div>
            <button class="btn btn-primary" onclick="location.reload()">
                <i class="bi bi-arrow-clockwise me-2"></i>Refresh
            </button>
        </div>
    </div>
</div>

<!-- Flash Message -->
<?php echo display_flash(); ?>

<!-- Statistics Cards -->
<div class="row g-3 mb-4 fade-in">
    
    <!-- Total Peserta Aktif -->
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2" style="font-size: 0.875rem; font-weight: 500;">Peserta Aktif</p>
                        <h2 class="mb-0" style="font-weight: 700; color: var(--dark-color);"><?php echo $total_peserta; ?></h2>
                        <small class="text-success">
                            <i class="bi bi-arrow-up"></i> Total peserta magang
                        </small>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" 
                         style="width: 55px; height: 55px; background: linear-gradient(135deg, #10b981, #059669);">
                        <i class="bi bi-people text-white" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="peserta/" class="text-decoration-none text-muted" style="font-size: 0.875rem;">
                    Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Pengajuan Pending -->
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2" style="font-size: 0.875rem; font-weight: 500;">Pengajuan Pending</p>
                        <h2 class="mb-0" style="font-weight: 700; color: var(--dark-color);"><?php echo $total_pengajuan_pending; ?></h2>
                        <small class="text-warning">
                            <i class="bi bi-clock"></i> Menunggu approval
                        </small>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" 
                         style="width: 55px; height: 55px; background: linear-gradient(135deg, #f59e0b, #d97706);">
                        <i class="bi bi-hourglass-split text-white" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="pengajuan/pending.php" class="text-decoration-none text-muted" style="font-size: 0.875rem;">
                    Proses Sekarang <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Absensi Hari Ini -->
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2" style="font-size: 0.875rem; font-weight: 500;">Absensi Hari Ini</p>
                        <h2 class="mb-0" style="font-weight: 700; color: var(--dark-color);"><?php echo $absensi_today; ?></h2>
                        <small class="text-info">
                            <i class="bi bi-calendar-check"></i> <?php echo format_tanggal($today); ?>
                        </small>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" 
                         style="width: 55px; height: 55px; background: linear-gradient(135deg, #06b6d4, #0891b2);">
                        <i class="bi bi-calendar-check text-white" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="absensi/hari-ini.php" class="text-decoration-none text-muted" style="font-size: 0.875rem;">
                    Lihat Detail <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    
    <!-- Kegiatan Pending -->
    <div class="col-xl-3 col-md-6">
        <div class="card border-0 shadow-sm h-100">
            <div class="card-body">
                <div class="d-flex justify-content-between align-items-start">
                    <div>
                        <p class="text-muted mb-2" style="font-size: 0.875rem; font-weight: 500;">Kegiatan Pending</p>
                        <h2 class="mb-0" style="font-weight: 700; color: var(--dark-color);"><?php echo $kegiatan_pending; ?></h2>
                        <small class="text-primary">
                            <i class="bi bi-journal-check"></i> Perlu verifikasi
                        </small>
                    </div>
                    <div class="rounded-circle d-flex align-items-center justify-content-center" 
                         style="width: 55px; height: 55px; background: linear-gradient(135deg, #2563eb, #1e40af);">
                        <i class="bi bi-journal-text text-white" style="font-size: 1.5rem;"></i>
                    </div>
                </div>
            </div>
            <div class="card-footer bg-transparent border-0 pt-0">
                <a href="kegiatan/verifikasi.php" class="text-decoration-none text-muted" style="font-size: 0.875rem;">
                    Verifikasi <i class="bi bi-arrow-right ms-1"></i>
                </a>
            </div>
        </div>
    </div>
    
</div>

<!-- Main Content Row -->
<div class="row g-3 mb-4">
    
    <!-- Recent Pengajuan -->
    <div class="col-lg-8">
        <div class="card border-0 shadow-sm fade-in">
            <div class="card-header bg-white d-flex justify-content-between align-items-center">
                <h5 class="mb-0" style="font-weight: 600;">Pengajuan Terbaru</h5>
                <a href="pengajuan/" class="btn btn-sm btn-outline-primary">Lihat Semua</a>
            </div>
            <div class="card-body p-0">
                <?php if (empty($recent_pengajuan)): ?>
                    <div class="text-center py-5 text-muted">
                        <i class="bi bi-inbox" style="font-size: 3rem;"></i>
                        <p class="mt-3">Belum ada pengajuan</p>
                    </div>
                <?php else: ?>
                    <div class="table-responsive">
                        <table class="table table-hover mb-0">
                            <thead>
                                <tr>
                                    <th>Nama</th>
                                    <th>Universitas</th>
                                    <th>Periode</th>
                                    <th>Status</th>
                                    <th class="text-center">Aksi</th>
                                </tr>
                            </thead>
                            <tbody>
                                <?php foreach ($recent_pengajuan as $pengajuan): ?>
                                    <tr>
                                        <td>
                                            <div class="d-flex align-items-center">
                                                <div class="rounded-circle bg-primary text-white d-flex align-items-center justify-content-center me-2" 
                                                     style="width: 35px; height: 35px; font-weight: 600; font-size: 0.875rem;">
                                                    <?php echo strtoupper(substr($pengajuan['nama_lengkap'], 0, 1)); ?>
                                                </div>
                                                <div>
                                                    <div style="font-weight: 500;"><?php echo htmlspecialchars($pengajuan['nama_lengkap']); ?></div>
                                                    <small class="text-muted"><?php echo htmlspecialchars($pengajuan['email']); ?></small>
                                                </div>
                                            </div>
                                        </td>
                                        <td>
                                            <span class="text-muted" style="font-size: 0.875rem;">
                                                <?php echo htmlspecialchars($pengajuan['universitas'] ?? '-'); ?>
                                            </span>
                                        </td>
                                        <td>
                                            <span class="text-muted" style="font-size: 0.875rem;">
                                                <?php echo format_tanggal($pengajuan['tanggal_mulai']); ?> - 
                                                <?php echo format_tanggal($pengajuan['tanggal_selesai']); ?>
                                            </span>
                                        </td>
                                        <td><?php echo status_badge($pengajuan['status']); ?></td>
                                        <td class="text-center">
                                            <a href="pengajuan/detail.php?id=<?php echo $pengajuan['id']; ?>" 
                                               class="btn btn-sm btn-outline-primary" data-bs-toggle="tooltip" title="Lihat Detail">
                                                <i class="bi bi-eye"></i>
                                            </a>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            </tbody>
                        </table>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
    <!-- Quick Actions & Period -->
    <div class="col-lg-4">
        <!-- Quick Actions -->
        <div class="card border-0 shadow-sm mb-3 fade-in">
            <div class="card-header bg-white">
                <h5 class="mb-0" style="font-weight: 600;">Quick Actions</h5>
            </div>
            <div class="card-body">
                <div class="d-grid gap-2">
                    <a href="pengajuan/pending.php" class="btn btn-outline-primary text-start">
                        <i class="bi bi-file-earmark-check me-2"></i>Verifikasi Pengajuan
                        <?php if ($total_pengajuan_pending > 0): ?>
                            <span class="badge bg-danger float-end"><?php echo $total_pengajuan_pending; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="absensi/hari-ini.php" class="btn btn-outline-info text-start">
                        <i class="bi bi-calendar-check me-2"></i>Absensi Hari Ini
                    </a>
                    <a href="kegiatan/verifikasi.php" class="btn btn-outline-success text-start">
                        <i class="bi bi-journal-check me-2"></i>Verifikasi Kegiatan
                        <?php if ($kegiatan_pending > 0): ?>
                            <span class="badge bg-danger float-end"><?php echo $kegiatan_pending; ?></span>
                        <?php endif; ?>
                    </a>
                    <a href="penilaian/input-nilai.php" class="btn btn-outline-warning text-start">
                        <i class="bi bi-star me-2"></i>Input Penilaian
                    </a>
                    <a href="sertifikat/generate.php" class="btn btn-outline-secondary text-start">
                        <i class="bi bi-award me-2"></i>Generate Sertifikat
                    </a>
                </div>
            </div>
        </div>
        
        <!-- Active Periods -->
        <div class="card border-0 shadow-sm fade-in">
            <div class="card-header bg-white">
                <h5 class="mb-0" style="font-weight: 600;">Periode Aktif</h5>
            </div>
            <div class="card-body">
                <?php if (empty($active_periods)): ?>
                    <div class="text-center py-4 text-muted">
                        <i class="bi bi-calendar-x" style="font-size: 2rem;"></i>
                        <p class="mt-2 mb-0">Tidak ada periode aktif</p>
                    </div>
                <?php else: ?>
                    <?php foreach ($active_periods as $period): ?>
                        <div class="alert alert-info mb-2" style="font-size: 0.875rem;">
                            <div class="d-flex justify-content-between align-items-start">
                                <div>
                                    <strong><?php echo htmlspecialchars($period['nama_periode']); ?></strong>
                                    <div class="text-muted mt-1">
                                        <i class="bi bi-calendar3"></i> 
                                        <?php echo format_tanggal($period['tanggal_mulai']); ?> - 
                                        <?php echo format_tanggal($period['tanggal_selesai']); ?>
                                    </div>
                                </div>
                                <span class="badge bg-success">Aktif</span>
                            </div>
                        </div>
                    <?php endforeach; ?>
                <?php endif; ?>
            </div>
        </div>
    </div>
    
</div>

<!-- Statistics Summary -->
<div class="row g-3 mb-4">
    <div class="col-lg-12">
        <div class="card border-0 shadow-sm fade-in">
            <div class="card-header bg-white">
                <h5 class="mb-0" style="font-weight: 600;">Ringkasan Pengajuan</h5>
            </div>
            <div class="card-body">
                <div class="row text-center">
                    <div class="col-md-4 border-end">
                        <div class="py-3">
                            <h3 class="mb-2 text-success" style="font-weight: 700;"><?php echo $total_pengajuan_approved; ?></h3>
                            <p class="text-muted mb-0">Disetujui</p>
                            <small class="text-muted">Total pengajuan yang disetujui</small>
                        </div>
                    </div>
                    <div class="col-md-4 border-end">
                        <div class="py-3">
                            <h3 class="mb-2 text-warning" style="font-weight: 700;"><?php echo $total_pengajuan_pending; ?></h3>
                            <p class="text-muted mb-0">Menunggu</p>
                            <small class="text-muted">Perlu diproses segera</small>
                        </div>
                    </div>
                    <div class="col-md-4">
                        <div class="py-3">
                            <h3 class="mb-2 text-danger" style="font-weight: 700;"><?php echo $total_pengajuan_rejected; ?></h3>
                            <p class="text-muted mb-0">Ditolak</p>
                            <small class="text-muted">Total pengajuan ditolak</small>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Welcome Message -->
<?php if (!isset($_SESSION['welcome_shown'])): ?>
<script>
    document.addEventListener('DOMContentLoaded', function() {
        Swal.fire({
            icon: 'success',
            title: 'Selamat Datang!',
            text: 'Selamat datang di Admin Panel SIM-PTUN, <?php echo $user_name; ?>!',
            confirmButtonColor: '#2563eb',
            timer: 3000
        });
    });
</script>
<?php 
    $_SESSION['welcome_shown'] = true;
endif; 
?>

<style>
/* Custom animations */
@keyframes slideUp {
    from {
        opacity: 0;
        transform: translateY(20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

.fade-in {
    animation: slideUp 0.5s ease;
}

/* Card hover effect */
.card {
    transition: transform 0.3s ease, box-shadow 0.3s ease;
}

.card:hover {
    transform: translateY(-5px);
    box-shadow: 0 8px 24px rgba(0, 0, 0, 0.12) !important;
}

/* Quick action buttons */
.btn-outline-primary:hover,
.btn-outline-info:hover,
.btn-outline-success:hover,
.btn-outline-warning:hover,
.btn-outline-secondary:hover {
    transform: translateX(5px);
}

/* Table row hover */
.table-hover tbody tr:hover {
    background-color: #f8fafc;
    cursor: pointer;
}

/* Responsive */
@media (max-width: 768px) {
    .page-header {
        text-align: center;
    }
    
    .page-header .btn {
        margin-top: 1rem;
        width: 100%;
    }
    
    .col-md-4.border-end {
        border-right: none !important;
        border-bottom: 1px solid #e2e8f0;
    }
}
</style>

<?php require_once 'includes/footer.php'; ?>