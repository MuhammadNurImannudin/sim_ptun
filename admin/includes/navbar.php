<!-- Top Navbar -->
<nav class="navbar navbar-expand navbar-light bg-white fixed-top no-print" style="height: var(--navbar-height); box-shadow: 0 1px 3px rgba(0,0,0,0.05); z-index: 1000;">
    <div class="container-fluid px-4">
        
        <!-- Toggle Sidebar Button -->
        <button class="btn btn-link text-dark p-0 me-3" id="sidebarToggle" style="font-size: 1.25rem;">
            <i class="bi bi-list"></i>
        </button>
        
        <!-- Logo -->
        <a class="navbar-brand d-flex align-items-center" href="dashboard.php" style="font-weight: 700; color: var(--primary-color);">
            <img src="../../assets/img/logo/logo.png" alt="Logo" height="35" class="me-2" onerror="this.style.display='none'">
            <span class="d-none d-md-inline">SIM-PTUN</span>
        </a>
        
        <!-- Right Side Menu -->
        <ul class="navbar-nav ms-auto d-flex align-items-center">
            
            <!-- Search Bar (Desktop) -->
            <li class="nav-item d-none d-lg-block me-3">
                <form class="d-flex" style="position: relative;">
                    <input class="form-control form-control-sm" type="search" placeholder="Cari..." 
                           style="width: 250px; padding-left: 2.5rem; border-radius: 20px; background: #f8fafc;">
                    <i class="bi bi-search" style="position: absolute; left: 1rem; top: 50%; transform: translateY(-50%); color: #94a3b8;"></i>
                </form>
            </li>
            
            <!-- Notifications -->
            <li class="nav-item dropdown me-2">
                <a class="nav-link position-relative" href="#" id="notificationDropdown" role="button" 
                   data-bs-toggle="dropdown" aria-expanded="false" style="color: #64748b;">
                    <i class="bi bi-bell" style="font-size: 1.25rem;"></i>
                    <?php if ($unread_notifications > 0): ?>
                        <span class="position-absolute top-0 start-100 translate-middle badge rounded-pill bg-danger" 
                              style="font-size: 0.625rem; padding: 0.25rem 0.4rem;">
                            <?php echo $unread_notifications > 9 ? '9+' : $unread_notifications; ?>
                        </span>
                    <?php endif; ?>
                </a>
                <div class="dropdown-menu dropdown-menu-end shadow-lg border-0 p-0" 
                     style="width: 320px; border-radius: 12px; margin-top: 0.5rem;">
                    <div class="dropdown-header d-flex justify-content-between align-items-center" 
                         style="background: linear-gradient(135deg, var(--primary-color), var(--primary-dark)); color: white; padding: 1rem;">
                        <h6 class="mb-0">Notifikasi</h6>
                        <span class="badge bg-white text-primary"><?php echo $unread_notifications; ?></span>
                    </div>
                    <div class="notification-list" style="max-height: 350px; overflow-y: auto;">
                        <?php
                        $notifications = get_user_notifications(get_user_id(), 5);
                        if (empty($notifications)):
                        ?>
                            <div class="text-center py-4 text-muted">
                                <i class="bi bi-bell-slash" style="font-size: 2rem;"></i>
                                <p class="mb-0 mt-2">Tidak ada notifikasi</p>
                            </div>
                        <?php else: ?>
                            <?php foreach ($notifications as $notif): ?>
                                <a href="<?php echo $notif['url'] ?? '#'; ?>" 
                                   class="dropdown-item py-3 <?php echo $notif['is_read'] ? '' : 'bg-light'; ?>" 
                                   style="border-bottom: 1px solid #f1f5f9;">
                                    <div class="d-flex">
                                        <div class="flex-shrink-0 me-3">
                                            <div class="rounded-circle d-flex align-items-center justify-content-center" 
                                                 style="width: 40px; height: 40px; background: rgba(37, 99, 235, 0.1); color: var(--primary-color);">
                                                <i class="bi bi-<?php 
                                                    echo $notif['type'] == 'success' ? 'check-circle' : 
                                                         ($notif['type'] == 'warning' ? 'exclamation-triangle' : 
                                                         ($notif['type'] == 'danger' ? 'x-circle' : 'info-circle')); 
                                                ?>"></i>
                                            </div>
                                        </div>
                                        <div class="flex-grow-1">
                                            <h6 class="mb-1" style="font-size: 0.875rem; font-weight: 600;">
                                                <?php echo htmlspecialchars($notif['title']); ?>
                                            </h6>
                                            <p class="mb-1 text-muted" style="font-size: 0.813rem;">
                                                <?php echo htmlspecialchars(truncate($notif['message'], 60)); ?>
                                            </p>
                                            <small class="text-muted">
                                                <i class="bi bi-clock"></i> <?php echo format_datetime($notif['created_at']); ?>
                                            </small>
                                        </div>
                                    </div>
                                </a>
                            <?php endforeach; ?>
                        <?php endif; ?>
                    </div>
                    <div class="dropdown-footer text-center border-top" style="padding: 0.75rem;">
                        <a href="../notifikasi/" class="text-primary text-decoration-none" style="font-size: 0.875rem; font-weight: 500;">
                            Lihat Semua Notifikasi
                        </a>
                    </div>
                </div>
            </li>
            
            <!-- User Profile Dropdown -->
            <li class="nav-item dropdown">
                <a class="nav-link d-flex align-items-center" href="#" id="userDropdown" 
                   role="button" data-bs-toggle="dropdown" aria-expanded="false">
                    <img src="<?php echo $user_avatar; ?>" alt="Avatar" 
                         class="rounded-circle me-2" width="35" height="35" 
                         style="object-fit: cover; border: 2px solid #e2e8f0;">
                    <div class="d-none d-md-block text-start">
                        <div style="font-size: 0.875rem; font-weight: 600; color: #1e293b;">
                            <?php echo htmlspecialchars($user_name); ?>
                        </div>
                        <div style="font-size: 0.75rem; color: #94a3b8;">Administrator</div>
                    </div>
                    <i class="bi bi-chevron-down ms-2 d-none d-md-inline" style="font-size: 0.75rem; color: #94a3b8;"></i>
                </a>
                <ul class="dropdown-menu dropdown-menu-end shadow-lg border-0" 
                    style="width: 250px; border-radius: 12px; margin-top: 0.5rem;">
                    <li class="px-3 py-2 border-bottom">
                        <div class="d-flex align-items-center">
                            <img src="<?php echo $user_avatar; ?>" alt="Avatar" 
                                 class="rounded-circle me-3" width="45" height="45" 
                                 style="object-fit: cover;">
                            <div>
                                <div style="font-weight: 600; font-size: 0.875rem;">
                                    <?php echo htmlspecialchars($user_name); ?>
                                </div>
                                <div style="font-size: 0.75rem; color: #64748b;">
                                    <?php echo htmlspecialchars($user['email']); ?>
                                </div>
                            </div>
                        </div>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item py-2" href="../pengaturan/profil.php">
                            <i class="bi bi-person me-2"></i> Profil Saya
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2" href="../pengaturan/ganti-password.php">
                            <i class="bi bi-key me-2"></i> Ganti Password
                        </a>
                    </li>
                    <li>
                        <a class="dropdown-item py-2" href="../pengaturan/">
                            <i class="bi bi-gear me-2"></i> Pengaturan
                        </a>
                    </li>
                    <li><hr class="dropdown-divider"></li>
                    <li>
                        <a class="dropdown-item py-2 text-danger" href="../../auth/logout.php" 
                           onclick="return confirm('Yakin ingin logout?')">
                            <i class="bi bi-box-arrow-right me-2"></i> Logout
                        </a>
                    </li>
                </ul>
            </li>
            
        </ul>
    </div>
</nav>

<!-- Spacing for fixed navbar -->
<div style="height: var(--navbar-height);"></div>

<style>
.dropdown-item {
    font-size: 0.875rem;
    transition: all 0.2s ease;
}

.dropdown-item:hover {
    background-color: #f8fafc;
    padding-left: 1.5rem !important;
}

.notification-list::-webkit-scrollbar {
    width: 5px;
}

.notification-list::-webkit-scrollbar-thumb {
    background: #cbd5e1;
    border-radius: 10px;
}

@media (max-width: 768px) {
    .navbar-brand span {
        font-size: 1rem;
    }
}
</style>