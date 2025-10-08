<?php
/**
 * Test Login Flow
 * Akses: /auth/test_login.php
 * Gunakan ini untuk testing flow login
 */

session_start();

require_once __DIR__ . '/../config/database.php';

?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Test Login Flow - SIM PTUN</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <style>
        body { background: #1e1e1e; color: #dcdcdc; font-family: 'Consolas', monospace; padding: 20px; }
        .section { background: #2d2d30; padding: 20px; margin: 15px 0; border-radius: 8px; border-left: 4px solid #007acc; }
        .success { color: #4ec9b0; }
        .error { color: #f48771; }
        .warning { color: #dcdcaa; }
        .info { color: #569cd6; }
        pre { background: #1e1e1e; padding: 15px; border-radius: 5px; overflow-x: auto; }
        h2 { color: #4ec9b0; margin-top: 30px; }
        .btn-test { margin: 5px; }
        table { width: 100%; }
        table td { padding: 8px; border-bottom: 1px solid #3e3e42; }
        table td:first-child { color: #9cdcfe; font-weight: bold; width: 200px; }
    </style>
</head>
<body>
    <div class="container-fluid">
        <h1 class="success">🔍 TEST LOGIN FLOW - SIM PTUN</h1>
        <p>Gunakan halaman ini untuk testing dan debugging login</p>
        <hr style="border-color: #3e3e42;">
        
        <!-- Session Info -->
        <div class="section">
            <h2>📦 Session Information</h2>
            <table>
                <tr>
                    <td>Session ID</td>
                    <td><?php echo session_id(); ?></td>
                </tr>
                <tr>
                    <td>Session Status</td>
                    <td><?php echo session_status() === PHP_SESSION_ACTIVE ? '<span class="success">✓ Active</span>' : '<span class="error">✗ Inactive</span>'; ?></td>
                </tr>
                <tr>
                    <td>Session Path</td>
                    <td><?php echo session_save_path(); ?></td>
                </tr>
                <tr>
                    <td>Session Cookie</td>
                    <td><?php echo isset($_COOKIE[session_name()]) ? '<span class="success">✓ Exists</span>' : '<span class="error">✗ Not found</span>'; ?></td>
                </tr>
            </table>
            
            <h3 class="mt-4">Current Session Data:</h3>
            <?php if (empty($_SESSION)): ?>
                <div class="alert alert-warning">⚠️ Session kosong - User belum login</div>
            <?php else: ?>
                <pre><?php print_r($_SESSION); ?></pre>
            <?php endif; ?>
        </div>
        
        <!-- User Status -->
        <div class="section">
            <h2>👤 User Status</h2>
            <table>
                <tr>
                    <td>Logged In?</td>
                    <td><?php echo (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in']) ? '<span class="success">✓ YES</span>' : '<span class="error">✗ NO</span>'; ?></td>
                </tr>
                <tr>
                    <td>User ID</td>
                    <td><?php echo $_SESSION['user_id'] ?? '<span class="error">Not Set</span>'; ?></td>
                </tr>
                <tr>
                    <td>Role</td>
                    <td><?php echo isset($_SESSION['role']) ? '<span class="info">' . strtoupper($_SESSION['role']) . '</span>' : '<span class="error">Not Set</span>'; ?></td>
                </tr>
                <tr>
                    <td>Nama</td>
                    <td><?php echo $_SESSION['nama'] ?? '<span class="error">Not Set</span>'; ?></td>
                </tr>
                <tr>
                    <td>Email</td>
                    <td><?php echo $_SESSION['email'] ?? '<span class="error">Not Set</span>'; ?></td>
                </tr>
                <tr>
                    <td>Login Time</td>
                    <td><?php echo isset($_SESSION['login_time']) ? date('Y-m-d H:i:s', $_SESSION['login_time']) : '<span class="error">Not Set</span>'; ?></td>
                </tr>
            </table>
        </div>
        
        <!-- Database Connection -->
        <div class="section">
            <h2>🗄️ Database Connection</h2>
            <?php
            try {
                $test_query = $pdo->query("SELECT 1");
                echo '<div class="alert alert-success">✓ Database connection: <strong>OK</strong></div>';
                
                // Cek tabel admin
                $count_admin = $pdo->query("SELECT COUNT(*) FROM admin")->fetchColumn();
                echo "<p class='success'>✓ Tabel admin: {$count_admin} records</p>";
                
                // Cek tabel peserta
                $count_peserta = $pdo->query("SELECT COUNT(*) FROM peserta")->fetchColumn();
                echo "<p class='success'>✓ Tabel peserta: {$count_peserta} records</p>";
                
            } catch (PDOException $e) {
                echo '<div class="alert alert-danger">✗ Database error: ' . $e->getMessage() . '</div>';
            }
            ?>
        </div>
        
        <!-- Test Actions -->
        <div class="section">
            <h2>🧪 Test Actions</h2>
            
            <?php if (isset($_SESSION['is_logged_in']) && $_SESSION['is_logged_in']): ?>
                <div class="alert alert-success mb-3">
                    ✓ Anda sedang login sebagai <strong><?php echo $_SESSION['role']; ?></strong>
                </div>
                
                <button class="btn btn-primary btn-test" onclick="window.location.href='<?php echo $_SESSION['role'] === 'admin' ? '../admin/dashboard.php' : '../peserta/dashboard.php'; ?>'">
                    🚀 Go to Dashboard
                </button>
                
                <button class="btn btn-danger btn-test" onclick="if(confirm('Logout?')) window.location.href='logout.php'">
                    🚪 Logout
                </button>
            <?php else: ?>
                <div class="alert alert-warning mb-3">
                    ⚠️ Anda belum login
                </div>
                
                <button class="btn btn-success btn-test" onclick="window.location.href='login.php'">
                    🔐 Go to Login
                </button>
            <?php endif; ?>
            
            <button class="btn btn-secondary btn-test" onclick="location.reload()">
                🔄 Refresh
            </button>
            
            <button class="btn btn-warning btn-test" onclick="testClearSession()">
                🗑️ Clear Session (Test)
            </button>
        </div>
        
        <!-- Sample Users -->
        <div class="section">
            <h2>👥 Sample Users (untuk testing)</h2>
            <p class="warning">⚠️ Pastikan user ini ada di database dengan status 'active'</p>
            
            <div class="row mt-3">
                <div class="col-md-6">
                    <h4 class="info">Admin:</h4>
                    <pre>Email: admin@ptun.go.id
Password: admin123
Role: admin</pre>
                </div>
                <div class="col-md-6">
                    <h4 class="info">Peserta:</h4>
                    <pre>Email: peserta@example.com
Password: peserta123
Role: peserta</pre>
                </div>
            </div>
            
            <button class="btn btn-info btn-sm mt-3" onclick="checkUsers()">
                🔍 Check Users in Database
            </button>
            
            <div id="userCheckResult"></div>
        </div>
        
        <!-- File Permissions -->
        <div class="section">
            <h2>📁 File & Folder Check</h2>
            <?php
            $files_to_check = [
                'login.php' => __DIR__ . '/login.php',
                'proses_login.php' => __DIR__ . '/proses_login.php',
                'logout.php' => __DIR__ . '/logout.php',
                'admin/dashboard.php' => __DIR__ . '/../admin/dashboard.php',
                'admin/auth_check.php' => __DIR__ . '/../admin/auth_check.php',
                'peserta/dashboard.php' => __DIR__ . '/../peserta/dashboard.php',
                'peserta/auth_check.php' => __DIR__ . '/../peserta/auth_check.php',
                'functions/fungsi_auth.php' => __DIR__ . '/../functions/fungsi_auth.php',
                'config/database.php' => __DIR__ . '/../config/database.php',
            ];
            
            echo '<table>';
            foreach ($files_to_check as $name => $path) {
                $exists = file_exists($path);
                $readable = $exists && is_readable($path);
                
                echo '<tr>';
                echo '<td>' . $name . '</td>';
                echo '<td>';
                if ($exists) {
                    echo '<span class="success">✓ Exists</span>';
                    if (!$readable) echo ' <span class="warning">⚠️ Not readable</span>';
                } else {
                    echo '<span class="error">✗ Not found</span>';
                }
                echo '</td>';
                echo '</tr>';
            }
            echo '</table>';
            ?>
        </div>
        
    </div>
    
    <script>
        function testClearSession() {
            if (confirm('Clear session untuk testing?\n\nSession akan dihapus dan Anda akan logout.')) {
                fetch('test_login.php?action=clear_session')
                    .then(() => location.reload());
            }
        }
        
        function checkUsers() {
            fetch('test_login.php?action=check_users')
                .then(r => r.json())
                .then(data => {
                    let html = '<div class="mt-3"><pre>' + JSON.stringify(data, null, 2) + '</pre></div>';
                    document.getElementById('userCheckResult').innerHTML = html;
                });
        }
    </script>
    
    <?php
    // Handle AJAX actions
    if (isset($_GET['action'])) {
        header('Content-Type: application/json');
        
        if ($_GET['action'] === 'clear_session') {
            session_destroy();
            echo json_encode(['success' => true]);
            exit;
        }
        
        if ($_GET['action'] === 'check_users') {
            try {
                $admin = $pdo->query("SELECT email, status FROM admin LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
                $peserta = $pdo->query("SELECT email, status FROM peserta LIMIT 5")->fetchAll(PDO::FETCH_ASSOC);
                
                echo json_encode([
                    'admin' => $admin,
                    'peserta' => $peserta
                ]);
            } catch (PDOException $e) {
                echo json_encode(['error' => $e->getMessage()]);
            }
            exit;
        }
    }
    ?>
</body>
</html>