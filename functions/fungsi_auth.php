<?php
/**
 * Fungsi Authentication & Authorization
 * SIM-PTUN - Sistem Informasi Magang PTUN
 */

// Start session jika belum dimulai
if (session_status() === PHP_SESSION_NONE) {
    session_start();
}

// Include database functions
require_once __DIR__ . '/fungsi_database.php';
require_once __DIR__ . '/fungsi_helper.php';

/**
 * Check if user is logged in
 * @return bool Login status
 */
function is_logged_in() {
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

/**
 * Get current user ID
 * @return int|null User ID
 */
function get_user_id() {
    return $_SESSION['user_id'] ?? null;
}

/**
 * Get current user role
 * @return string|null User role
 */
function get_user_role() {
    return $_SESSION['role'] ?? null;
}

/**
 * Get current user data
 * @return array|null User data
 */
function get_user_data() {
    if (!is_logged_in()) {
        return null;
    }
    
    $user_id = get_user_id();
    $role = get_user_role();
    
    if ($role == 'admin') {
        $query = "SELECT * FROM admin WHERE id = ?";
    } else {
        $query = "SELECT * FROM peserta WHERE id = ?";
    }
    
    return db_query_single($query, [$user_id]);
}

/**
 * Get user name
 * @return string User name
 */
function get_user_name() {
    $user = get_user_data();
    if (!$user) {
        return 'Guest';
    }
    
    if (get_user_role() == 'admin') {
        return $user['nama_lengkap'] ?? 'Admin';
    } else {
        return $user['nama_lengkap'] ?? 'Peserta';
    }
}

/**
 * Get user email
 * @return string|null User email
 */
function get_user_email() {
    $user = get_user_data();
    return $user['email'] ?? null;
}

/**
 * Check if user has specific role
 * @param string|array $roles Allowed role(s)
 * @return bool Role check result
 */
function has_role($roles) {
    if (!is_logged_in()) {
        return false;
    }
    
    $user_role = get_user_role();
    
    if (is_array($roles)) {
        return in_array($user_role, $roles);
    }
    
    return $user_role === $roles;
}

/**
 * Require login - redirect if not logged in
 * @param string $redirect_to Redirect URL after login
 */
function require_login($redirect_to = null) {
    if (!is_logged_in()) {
        if ($redirect_to) {
            $_SESSION['redirect_after_login'] = $redirect_to;
        }
        redirect('../auth/login.php');
    }
}

/**
 * Require specific role - redirect if not authorized
 * @param string|array $roles Required role(s)
 * @param string $redirect_to Redirect URL
 */
function require_role($roles, $redirect_to = null) {
    require_login();
    
    if (!has_role($roles)) {
        if ($redirect_to) {
            redirect($redirect_to);
        } else {
            // Redirect based on current role
            if (get_user_role() == 'admin') {
                redirect('../admin/dashboard.php');
            } else {
                redirect('../peserta/dashboard.php');
            }
        }
    }
}

/**
 * Require admin role
 */
function require_admin() {
    require_role('admin');
}

/**
 * Require peserta role
 */
function require_peserta() {
    require_role('peserta');
}

/**
 * Login user
 * @param string $email Email
 * @param string $password Password
 * @return array Login result
 */
function login_user($email, $password) {
    // Cek di tabel admin
    $admin = db_query_single(
        "SELECT * FROM admin WHERE email = ? AND status = 'active'",
        [$email]
    );
    
    if ($admin && password_verify($password, $admin['password'])) {
        // Set session
        $_SESSION['user_id'] = $admin['id'];
        $_SESSION['role'] = 'admin';
        $_SESSION['nama'] = $admin['nama_lengkap'];
        $_SESSION['email'] = $admin['email'];
        $_SESSION['login_time'] = time();
        
        // Update last login
        db_update(
            'admin',
            ['last_login' => date('Y-m-d H:i:s')],
            'id = :id',
            [':id' => $admin['id']]
        );
        
        // Log activity
        log_activity('Login ke sistem', 'authentication', $admin['id']);
        
        return [
            'success' => true,
            'role' => 'admin',
            'redirect' => '../admin/dashboard.php'
        ];
    }
    
    // Cek di tabel peserta
    $peserta = db_query_single(
        "SELECT * FROM peserta WHERE email = ?",
        [$email]
    );
    
    if ($peserta && password_verify($password, $peserta['password'])) {
        // Cek status peserta
        if ($peserta['status'] != 'active' && $peserta['status'] != 'pending' && $peserta['status'] != 'approved') {
            return [
                'success' => false,
                'message' => 'Akun Anda tidak aktif atau telah dinonaktifkan!'
            ];
        }
        
        // Set session
        $_SESSION['user_id'] = $peserta['id'];
        $_SESSION['role'] = 'peserta';
        $_SESSION['nama'] = $peserta['nama_lengkap'];
        $_SESSION['email'] = $peserta['email'];
        $_SESSION['login_time'] = time();
        
        // Update last login
        db_update(
            'peserta',
            ['last_login' => date('Y-m-d H:i:s')],
            'id = :id',
            [':id' => $peserta['id']]
        );
        
        // Log activity
        log_activity('Login ke sistem', 'authentication', $peserta['id']);
        
        return [
            'success' => true,
            'role' => 'peserta',
            'redirect' => '../peserta/dashboard.php'
        ];
    }
    
    // Login gagal
    return [
        'success' => false,
        'message' => 'Email atau password salah!'
    ];
}

/**
 * Logout user
 */
function logout_user() {
    // Log activity sebelum logout
    if (is_logged_in()) {
        log_activity('Logout dari sistem', 'authentication', get_user_id());
    }
    
    // Hapus semua session
    $_SESSION = [];
    
    // Hapus session cookie
    if (isset($_COOKIE[session_name()])) {
        setcookie(session_name(), '', time() - 3600, '/');
    }
    
    // Destroy session
    session_destroy();
    
    // Redirect ke login
    redirect('../auth/login.php');
}

/**
 * Register new user (peserta)
 * @param array $data User data
 * @return array Registration result
 */
function register_user($data) {
    // Validasi email sudah ada atau belum
    $existing_email = db_query_single(
        "SELECT email FROM peserta WHERE email = ? 
         UNION 
         SELECT email FROM admin WHERE email = ?",
        [$data['email'], $data['email']]
    );
    
    if ($existing_email) {
        return [
            'success' => false,
            'message' => 'Email sudah terdaftar!'
        ];
    }
    
    // Hash password
    $data['password'] = password_hash($data['password'], PASSWORD_DEFAULT);
    $data['status'] = 'inactive'; // Status awal inactive sampai mengajukan magang
    $data['created_at'] = date('Y-m-d H:i:s');
    
    // Insert ke database
    $user_id = db_insert('peserta', $data);
    
    if ($user_id) {
        return [
            'success' => true,
            'message' => 'Registrasi berhasil! Silakan login.',
            'user_id' => $user_id
        ];
    }
    
    return [
        'success' => false,
        'message' => 'Registrasi gagal! Silakan coba lagi.'
    ];
}

/**
 * Change password
 * @param int $user_id User ID
 * @param string $old_password Old password
 * @param string $new_password New password
 * @param string $role User role (admin/peserta)
 * @return array Result
 */
function change_password($user_id, $old_password, $new_password, $role = 'peserta') {
    $table = $role == 'admin' ? 'admin' : 'peserta';
    
    // Get current password
    $user = db_query_single(
        "SELECT password FROM $table WHERE id = ?",
        [$user_id]
    );
    
    if (!$user) {
        return [
            'success' => false,
            'message' => 'User tidak ditemukan!'
        ];
    }
    
    // Verify old password
    if (!password_verify($old_password, $user['password'])) {
        return [
            'success' => false,
            'message' => 'Password lama salah!'
        ];
    }
    
    // Hash new password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    
    // Update password
    $result = db_update(
        $table,
        ['password' => $hashed_password, 'updated_at' => date('Y-m-d H:i:s')],
        'id = :id',
        [':id' => $user_id]
    );
    
    if ($result) {
        // Log activity
        log_activity('Mengubah password', 'profile', $user_id);
        
        return [
            'success' => true,
            'message' => 'Password berhasil diubah!'
        ];
    }
    
    return [
        'success' => false,
        'message' => 'Gagal mengubah password!'
    ];
}

/**
 * Generate reset password token
 * @param string $email User email
 * @return array Result
 */
function generate_reset_token($email) {
    // Cek email di tabel admin
    $admin = db_query_single(
        "SELECT id FROM admin WHERE email = ?",
        [$email]
    );
    
    if ($admin) {
        $table = 'admin';
        $user_id = $admin['id'];
    } else {
        // Cek email di tabel peserta
        $peserta = db_query_single(
            "SELECT id FROM peserta WHERE email = ?",
            [$email]
        );
        
        if ($peserta) {
            $table = 'peserta';
            $user_id = $peserta['id'];
        } else {
            return [
                'success' => false,
                'message' => 'Email tidak terdaftar!'
            ];
        }
    }
    
    // Generate token
    $token = bin2hex(random_bytes(32));
    $expired_at = date('Y-m-d H:i:s', strtotime('+1 hour'));
    
    // Save token
    $result = db_update(
        $table,
        [
            'reset_token' => $token,
            'reset_token_expired' => $expired_at
        ],
        'id = :id',
        [':id' => $user_id]
    );
    
    if ($result) {
        return [
            'success' => true,
            'token' => $token,
            'email' => $email
        ];
    }
    
    return [
        'success' => false,
        'message' => 'Gagal membuat token reset!'
    ];
}

/**
 * Verify reset token
 * @param string $token Reset token
 * @return array Result with user data
 */
function verify_reset_token($token) {
    // Cek di tabel admin
    $admin = db_query_single(
        "SELECT * FROM admin WHERE reset_token = ? AND reset_token_expired > NOW()",
        [$token]
    );
    
    if ($admin) {
        return [
            'success' => true,
            'user_id' => $admin['id'],
            'email' => $admin['email'],
            'role' => 'admin'
        ];
    }
    
    // Cek di tabel peserta
    $peserta = db_query_single(
        "SELECT * FROM peserta WHERE reset_token = ? AND reset_token_expired > NOW()",
        [$token]
    );
    
    if ($peserta) {
        return [
            'success' => true,
            'user_id' => $peserta['id'],
            'email' => $peserta['email'],
            'role' => 'peserta'
        ];
    }
    
    return [
        'success' => false,
        'message' => 'Token tidak valid atau sudah kadaluarsa!'
    ];
}

/**
 * Reset password with token
 * @param string $token Reset token
 * @param string $new_password New password
 * @return array Result
 */
function reset_password_with_token($token, $new_password) {
    $verify = verify_reset_token($token);
    
    if (!$verify['success']) {
        return $verify;
    }
    
    $table = $verify['role'] == 'admin' ? 'admin' : 'peserta';
    $user_id = $verify['user_id'];
    
    // Hash password
    $hashed_password = password_hash($new_password, PASSWORD_DEFAULT);
    
    // Update password and clear token
    $result = db_update(
        $table,
        [
            'password' => $hashed_password,
            'reset_token' => null,
            'reset_token_expired' => null,
            'updated_at' => date('Y-m-d H:i:s')
        ],
        'id = :id',
        [':id' => $user_id]
    );
    
    if ($result) {
        return [
            'success' => true,
            'message' => 'Password berhasil direset!'
        ];
    }
    
    return [
        'success' => false,
        'message' => 'Gagal mereset password!'
    ];
}

/**
 * Check session timeout (30 menit)
 * @return bool Session valid status
 */
function check_session_timeout() {
    $timeout = 1800; // 30 menit dalam detik
    
    if (isset($_SESSION['login_time'])) {
        $elapsed = time() - $_SESSION['login_time'];
        
        if ($elapsed > $timeout) {
            logout_user();
            return false;
        }
        
        // Update login time untuk activity
        $_SESSION['login_time'] = time();
    }
    
    return true;
}

/**
 * Get user avatar/photo
 * @param string $role User role
 * @param int $user_id User ID
 * @return string Avatar URL
 */
function get_user_avatar($role = null, $user_id = null) {
    if (!$role) {
        $role = get_user_role();
    }
    
    if (!$user_id) {
        $user_id = get_user_id();
    }
    
    $table = $role == 'admin' ? 'admin' : 'peserta';
    $user = db_query_single(
        "SELECT foto_profil FROM $table WHERE id = ?",
        [$user_id]
    );
    
    if ($user && !empty($user['foto_profil']) && file_exists('../assets/uploads/foto_profil/' . $user['foto_profil'])) {
        return '../assets/uploads/foto_profil/' . $user['foto_profil'];
    }
    
    // Default avatar
    return '../assets/img/icons/default-avatar.png';
}

/**
 * Log activity
 * @param string $action Action description
 * @param string $module Module name
 * @param int $reference_id Reference ID (optional)
 */
function log_activity($action, $module, $reference_id = null) {
    if (!is_logged_in()) {
        return;
    }
    
    $data = [
        'user_id' => get_user_id(),
        'role' => get_user_role(),
        'action' => $action,
        'module' => $module,
        'reference_id' => $reference_id,
        'ip_address' => $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0',
        'user_agent' => $_SERVER['HTTP_USER_AGENT'] ?? 'Unknown',
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    db_insert('log_activity', $data);
}

/**
 * Check if user can access feature based on status
 * @return array Access status
 */
function check_access_status() {
    if (get_user_role() == 'admin') {
        return [
            'can_access' => true,
            'message' => ''
        ];
    }
    
    $peserta = get_user_data();
    
    if (!$peserta) {
        return [
            'can_access' => false,
            'message' => 'Data peserta tidak ditemukan!'
        ];
    }
    
    // Cek status pengajuan
    if ($peserta['status'] == 'pending') {
        return [
            'can_access' => false,
            'message' => 'Pengajuan magang Anda masih dalam proses verifikasi.',
            'status' => 'pending'
        ];
    }
    
    if ($peserta['status'] == 'rejected') {
        return [
            'can_access' => false,
            'message' => 'Pengajuan magang Anda ditolak.',
            'status' => 'rejected'
        ];
    }
    
    if ($peserta['status'] != 'active' && $peserta['status'] != 'approved') {
        return [
            'can_access' => false,
            'message' => 'Akun Anda tidak aktif.',
            'status' => $peserta['status']
        ];
    }
    
    return [
        'can_access' => true,
        'message' => '',
        'status' => $peserta['status']
    ];
}

/**
 * Validate password strength
 * @param string $password Password to validate
 * @return array Validation result
 */
function validate_password_strength($password) {
    $errors = [];
    
    if (strlen($password) < 8) {
        $errors[] = 'Password minimal 8 karakter';
    }
    
    if (!preg_match('/[A-Z]/', $password)) {
        $errors[] = 'Password harus mengandung huruf besar';
    }
    
    if (!preg_match('/[a-z]/', $password)) {
        $errors[] = 'Password harus mengandung huruf kecil';
    }
    
    if (!preg_match('/[0-9]/', $password)) {
        $errors[] = 'Password harus mengandung angka';
    }
    
    if (empty($errors)) {
        return [
            'valid' => true,
            'message' => 'Password valid'
        ];
    }
    
    return [
        'valid' => false,
        'errors' => $errors,
        'message' => implode(', ', $errors)
    ];
}

/**
 * Check if email exists
 * @param string $email Email to check
 * @param int $exclude_id Exclude user ID (for update)
 * @return bool Email exists
 */
function email_exists($email, $exclude_id = null) {
    $query = "SELECT email FROM peserta WHERE email = ? 
              UNION 
              SELECT email FROM admin WHERE email = ?";
    $params = [$email, $email];
    
    if ($exclude_id) {
        $query = "SELECT email FROM peserta WHERE email = ? AND id != ?
                  UNION 
                  SELECT email FROM admin WHERE email = ? AND id != ?";
        $params = [$email, $exclude_id, $email, $exclude_id];
    }
    
    $result = db_query_single($query, $params);
    return $result !== false && $result !== null;
}

/**
 * Generate verification code
 * @return string Verification code
 */
function generate_verification_code() {
    return strtoupper(generate_random_string(6));
}

/**
 * Send notification to user
 * @param int $user_id User ID
 * @param string $title Notification title
 * @param string $message Notification message
 * @param string $type Notification type
 * @param string $url Target URL (optional)
 */
function send_notification($user_id, $title, $message, $type = 'info', $url = null) {
    $data = [
        'user_id' => $user_id,
        'title' => $title,
        'message' => $message,
        'type' => $type,
        'url' => $url,
        'is_read' => 0,
        'created_at' => date('Y-m-d H:i:s')
    ];
    
    return db_insert('notifications', $data);
}

/**
 * Get unread notification count
 * @param int $user_id User ID
 * @return int Unread count
 */
function get_unread_notification_count($user_id = null) {
    if (!$user_id) {
        $user_id = get_user_id();
    }
    
    return db_count('notifications', 'user_id = ? AND is_read = 0', [$user_id]);
}

/**
 * Get user notifications
 * @param int $user_id User ID
 * @param int $limit Limit
 * @return array Notifications
 */
function get_user_notifications($user_id = null, $limit = 10) {
    if (!$user_id) {
        $user_id = get_user_id();
    }
    
    $query = "SELECT * FROM notifications 
              WHERE user_id = ? 
              ORDER BY created_at DESC 
              LIMIT ?";
    
    return db_query($query, [$user_id, $limit]);
}
?>