<?php
// Get current page for active menu
$current_page = basename($_SERVER['PHP_SELF']);
$current_dir = basename(dirname($_SERVER['PHP_SELF']));
?>

<!-- Sidebar -->
<aside class="sidebar no-print" id="sidebar">
    <div class="sidebar-header">
        <div class="d-flex align-items-center justify-content-between">
            <div class="d-flex align-items-center">
                <img src="../../assets/img/logo/logo.png" alt="Logo" height="32" class="sidebar-logo" onerror="this.style.display='none'">
                <span class="sidebar-title ms-2">Admin Panel</span>
            </div>
        </div>
    </div>
    
    <div class="sidebar-content">
        <ul class="sidebar-menu">
            
            <!-- Dashboard -->
            <li class="menu-item <?php echo ($current_page == 'dashboard.php') ? 'active' : ''; ?>">
                <a href="../dashboard.php" class="menu-link">
                    <i class="bi bi-speedometer2 menu-icon"></i>
                    <span class="menu-text">Dashboard</span>
                </a>
            </li>
            
            <!-- Divider -->
            <li class="menu-divider">
                <span>MANAJEMEN PENGAJUAN</span>
            </li>
            
            <!-- Pengajuan Magang -->
            <li class="menu-item <?php echo ($current_dir == 'pengajuan') ? 'active' : ''; ?>">
                <a href="../pengajuan/" class="menu-link">
                    <i class="bi bi-file-earmark-text menu-icon"></i>
                    <span class="menu-text">Pengajuan Magang</span>
                    <?php
                    $pending_count = db_count('pengajuan', "status = 'pending'");
                    if ($pending_count > 0):
                    ?>
                        <span class="menu-badge"><?php echo $pending_count; ?></span>
                    <?php endif; ?>
                </a>
            </li>
            
            <!-- Divider -->
            <li class="menu-divider">
                <span>MANAJEMEN PESERTA</span>
            </li>
            
            <!-- Data Peserta -->
            <li class="menu-item <?php echo ($current_dir == 'peserta') ? 'active' : ''; ?>">
                <a href="../peserta/" class="menu-link">
                    <i class="bi bi-people menu-icon"></i>
                    <span class="menu-text">Data Peserta</span>
                </a>
            </li>
            
            <!-- Absensi -->
            <li class="menu-item <?php echo ($current_dir == 'absensi') ? 'active' : ''; ?>">
                <a href="../absensi/" class="menu-link">
                    <i class="bi bi-calendar-check menu-icon"></i>
                    <span class="menu-text">Absensi</span>
                </a>
            </li>
            
            <!-- Kegiatan Harian -->
            <li class="menu-item <?php echo ($current_dir == 'kegiatan') ? 'active' : ''; ?>">
                <a href="../kegiatan/" class="menu-link">
                    <i class="bi bi-journal-text menu-icon"></i>
                    <span class="menu-text">Kegiatan Harian</span>
                </a>
            </li>
            
            <!-- Penilaian -->
            <li class="menu-item <?php echo ($current_dir == 'penilaian') ? 'active' : ''; ?>">
                <a href="../penilaian/" class="menu-link">
                    <i class="bi bi-star menu-icon"></i>
                    <span class="menu-text">Penilaian</span>
                </a>
            </li>
            
            <!-- Sertifikat -->
            <li class="menu-item <?php echo ($current_dir == 'sertifikat') ? 'active' : ''; ?>">
                <a href="../sertifikat/" class="menu-link">
                    <i class="bi bi-award menu-icon"></i>
                    <span class="menu-text">Sertifikat</span>
                </a>
            </li>
            
            <!-- Divider -->
            <li class="menu-divider">
                <span>MASTER DATA</span>
            </li>
            
            <!-- Periode -->
            <li class="menu-item <?php echo ($current_dir == 'periode') ? 'active' : ''; ?>">
                <a href="../periode/" class="menu-link">
                    <i class="bi bi-calendar3 menu-icon"></i>
                    <span class="menu-text">Periode Magang</span>
                </a>
            </li>
            
            <!-- Formasi -->
            <li class="menu-item <?php echo ($current_dir == 'formasi') ? 'active' : ''; ?>">
                <a href="../formasi/" class="menu-link">
                    <i class="bi bi-briefcase menu-icon"></i>
                    <span class="menu-text">Formasi</span>
                </a>
            </li>
            
            <!-- Pembimbing -->
            <li class="menu-item <?php echo ($current_dir == 'pembimbing') ? 'active' : ''; ?>">
                <a href="../pembimbing/" class="menu-link">
                    <i class="bi bi-person-badge menu-icon"></i>
                    <span class="menu-text">Pembimbing</span>
                </a>
            </li>
            
            <!-- Divider -->
            <li class="menu-divider">
                <span>LAINNYA</span>
            </li>
            
            <!-- Pengumuman -->
            <li class="menu-item <?php echo ($current_dir == 'pengumuman') ? 'active' : ''; ?>">
                <a href="../pengumuman/" class="menu-link">
                    <i class="bi bi-megaphone menu-icon"></i>
                    <span class="menu-text">Pengumuman</span>
                </a>
            </li>
            
            <!-- Laporan -->
            <li class="menu-item <?php echo ($current_dir == 'laporan') ? 'active' : ''; ?>">
                <a href="../laporan/" class="menu-link">
                    <i class="bi bi-graph-up menu-icon"></i>
                    <span class="menu-text">Laporan</span>
                </a>
            </li>
            
            <!-- Pengaturan -->
            <li class="menu-item <?php echo ($current_dir == 'pengaturan') ? 'active' : ''; ?>">
                <a href="../pengaturan/" class="menu-link">
                    <i class="bi bi-gear menu-icon"></i>
                    <span class="menu-text">Pengaturan</span>
                </a>
            </li>
            
        </ul>
    </div>
    
    <!-- Sidebar Footer -->
    <div class="sidebar-footer">
        <div class="sidebar-user">
            <img src="<?php echo $user_avatar; ?>" alt="Avatar" class="sidebar-user-avatar">
            <div class="sidebar-user-info">
                <div class="sidebar-user-name"><?php echo htmlspecialchars(truncate($user_name, 20)); ?></div>
                <div class="sidebar-user-role">Administrator</div>
            </div>
        </div>
    </div>
</aside>

<!-- Main Content Wrapper -->
<div class="main-content" id="mainContent">

<style>
.sidebar {
    position: fixed;
    top: var(--navbar-height);
    left: 0;
    width: var(--sidebar-width);
    height: calc(100vh - var(--navbar-height));
    background: white;
    box-shadow: 2px 0 10px rgba(0,0,0,0.03);
    transition: all 0.3s ease;
    z-index: 999;
    display: flex;
    flex-direction: column;
    overflow: hidden;
}

.sidebar.collapsed {
    width: var(--sidebar-collapsed-width);
}

.sidebar-header {
    padding: 1.5rem;
    border-bottom: 1px solid #f1f5f9;
    flex-shrink: 0;
}

.sidebar-title {
    font-weight: 700;
    color: var(--dark-color);
    font-size: 1rem;
    transition: opacity 0.3s ease;
}

.sidebar.collapsed .sidebar-title,
.sidebar.collapsed .sidebar-logo {
    opacity: 0;
    display: none;
}

.sidebar-content {
    flex: 1;
    overflow-y: auto;
    overflow-x: hidden;
    padding: 1rem 0;
}

.sidebar-menu {
    list-style: none;
    padding: 0;
    margin: 0;
}

.menu-item {
    margin: 0.25rem 0.75rem;
}

.menu-link {
    display: flex;
    align-items: center;
    padding: 0.75rem 1rem;
    color: #64748b;
    text-decoration: none;
    border-radius: 10px;
    transition: all 0.3s ease;
    position: relative;
    font-size: 0.875rem;
    font-weight: 500;
}

.menu-link:hover {
    background: #f8fafc;
    color: var(--primary-color);
    padding-left: 1.25rem;
}

.menu-item.active .menu-link {
    background: linear-gradient(135deg, rgba(37, 99, 235, 0.1), rgba(37, 99, 235, 0.05));
    color: var(--primary-color);
    border-left: 3px solid var(--primary-color);
}

.menu-icon {
    font-size: 1.25rem;
    margin-right: 0.875rem;
    flex-shrink: 0;
    transition: all 0.3s ease;
}

.menu-text {
    flex: 1;
    white-space: nowrap;
    transition: opacity 0.3s ease;
}

.menu-badge {
    background: var(--danger-color);
    color: white;
    padding: 0.25rem 0.5rem;
    border-radius: 12px;
    font-size: 0.688rem;
    font-weight: 600;
    min-width: 20px;
    text-align: center;
    transition: opacity 0.3s ease;
}

.menu-divider {
    padding: 1.25rem 1.5rem 0.5rem;
    font-size: 0.688rem;
    font-weight: 700;
    color: #94a3b8;
    letter-spacing: 0.5px;
    text-transform: uppercase;
    transition: opacity 0.3s ease;
}

.sidebar.collapsed .menu-text,
.sidebar.collapsed .menu-badge,
.sidebar.collapsed .menu-divider {
    opacity: 0;
    display: none;
}

.sidebar.collapsed .menu-link {
    justify-content: center;
    padding: 0.75rem;
}

.sidebar.collapsed .menu-icon {
    margin-right: 0;
    font-size: 1.5rem;
}

.sidebar-footer {
    padding: 1rem;
    border-top: 1px solid #f1f5f9;
    flex-shrink: 0;
}

.sidebar-user {
    display: flex;
    align-items: center;
    padding: 0.75rem;
    background: #f8fafc;
    border-radius: 10px;
    transition: all 0.3s ease;
}

.sidebar-user:hover {
    background: #f1f5f9;
}

.sidebar-user-avatar {
    width: 40px;
    height: 40px;
    border-radius: 50%;
    object-fit: cover;
    margin-right: 0.75rem;
    border: 2px solid white;
    flex-shrink: 0;
}

.sidebar-user-info {
    flex: 1;
    overflow: hidden;
    transition: opacity 0.3s ease;
}

.sidebar-user-name {
    font-weight: 600;
    font-size: 0.875rem;
    color: var(--dark-color);
    white-space: nowrap;
    overflow: hidden;
    text-overflow: ellipsis;
}

.sidebar-user-role {
    font-size: 0.75rem;
    color: #94a3b8;
}

.sidebar.collapsed .sidebar-user-info {
    opacity: 0;
    display: none;
}

.sidebar.collapsed .sidebar-user-avatar {
    margin-right: 0;
}

/* Main Content */
.main-content {
    margin-left: var(--sidebar-width);
    padding: 1.5rem;
    min-height: calc(100vh - var(--navbar-height));
    transition: margin-left 0.3s ease;
}

.sidebar.collapsed ~ .main-content {
    margin-left: var(--sidebar-collapsed-width);
}

/* Responsive */
@media (max-width: 992px) {
    .sidebar {
        transform: translateX(-100%);
    }
    
    .sidebar.show {
        transform: translateX(0);
    }
    
    .main-content {
        margin-left: 0 !important;
    }
    
    .sidebar-backdrop {
        position: fixed;
        top: 0;
        left: 0;
        width: 100%;
        height: 100%;
        background: rgba(0, 0, 0, 0.5);
        z-index: 998;
        display: none;
    }
    
    .sidebar-backdrop.show {
        display: block;
    }
}

/* Smooth Scrollbar */
.sidebar-content::-webkit-scrollbar {
    width: 6px;
}

.sidebar-content::-webkit-scrollbar-track {
    background: transparent;
}

.sidebar-content::-webkit-scrollbar-thumb {
    background: #e2e8f0;
    border-radius: 10px;
}

.sidebar-content::-webkit-scrollbar-thumb:hover {
    background: #cbd5e1;
}

/* Tooltip for collapsed sidebar */
.sidebar.collapsed .menu-link {
    position: relative;
}

.sidebar.collapsed .menu-link::after {
    content: attr(data-tooltip);
    position: absolute;
    left: 100%;
    top: 50%;
    transform: translateY(-50%);
    background: var(--dark-color);
    color: white;
    padding: 0.5rem 0.75rem;
    border-radius: 6px;
    white-space: nowrap;
    opacity: 0;
    pointer-events: none;
    transition: opacity 0.3s ease;
    margin-left: 0.5rem;
    font-size: 0.813rem;
    z-index: 1000;
}

.sidebar.collapsed .menu-link:hover::after {
    opacity: 1;
}
</style>

<!-- Sidebar Backdrop for Mobile -->
<div class="sidebar-backdrop" id="sidebarBackdrop"></div>

<script>
// Sidebar Toggle
document.addEventListener('DOMContentLoaded', function() {
    const sidebar = document.getElementById('sidebar');
    const sidebarToggle = document.getElementById('sidebarToggle');
    const sidebarBackdrop = document.getElementById('sidebarBackdrop');
    const mainContent = document.getElementById('mainContent');
    
    // Toggle sidebar
    sidebarToggle.addEventListener('click', function() {
        if (window.innerWidth > 992) {
            // Desktop: collapse/expand
            sidebar.classList.toggle('collapsed');
            
            // Save state to localStorage
            if (sidebar.classList.contains('collapsed')) {
                localStorage.setItem('sidebarCollapsed', 'true');
            } else {
                localStorage.setItem('sidebarCollapsed', 'false');
            }
        } else {
            // Mobile: show/hide
            sidebar.classList.toggle('show');
            sidebarBackdrop.classList.toggle('show');
        }
    });
    
    // Close sidebar when clicking backdrop (mobile)
    sidebarBackdrop.addEventListener('click', function() {
        sidebar.classList.remove('show');
        sidebarBackdrop.classList.remove('show');
    });
    
    // Load saved sidebar state (desktop only)
    if (window.innerWidth > 992) {
        const sidebarCollapsed = localStorage.getItem('sidebarCollapsed');
        if (sidebarCollapsed === 'true') {
            sidebar.classList.add('collapsed');
        }
    }
    
    // Handle window resize
    window.addEventListener('resize', function() {
        if (window.innerWidth > 992) {
            sidebar.classList.remove('show');
            sidebarBackdrop.classList.remove('show');
        }
    });
    
    // Add tooltip data attribute for collapsed state
    const menuLinks = document.querySelectorAll('.menu-link');
    menuLinks.forEach(link => {
        const text = link.querySelector('.menu-text');
        if (text) {
            link.setAttribute('data-tooltip', text.textContent.trim());
        }
    });
});
</script>