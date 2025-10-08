<?php
session_start();
require_once 'koneksi.php'; // Sesuaikan dengan file koneksi database Anda

$token = isset($_GET['token']) ? trim($_GET['token']) : '';
$validToken = false;
$email = '';

// Validasi token
if (!empty($token)) {
    try {
        // Cek token di database
        $stmt = $conn->prepare("SELECT user_id, email FROM password_resets WHERE token = ? AND expires_at > NOW() LIMIT 1");
        $stmt->bind_param("s", $token);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $validToken = true;
            $resetData = $result->fetch_assoc();
            $email = $resetData['email'];
            $userId = $resetData['user_id'];
        }
    } catch (Exception $e) {
        error_log("Token validation error: " . $e->getMessage());
    }
}

// Proses reset password
if ($_SERVER['REQUEST_METHOD'] == 'POST' && $validToken) {
    $newPassword = $_POST['password'];
    $confirmPassword = $_POST['confirm_password'];
    
    // Validasi password
    if (empty($newPassword) || empty($confirmPassword)) {
        $_SESSION['error'] = 'Password tidak boleh kosong!';
    } elseif (strlen($newPassword) < 6) {
        $_SESSION['error'] = 'Password minimal 6 karakter!';
    } elseif ($newPassword !== $confirmPassword) {
        $_SESSION['error'] = 'Password dan konfirmasi password tidak sama!';
    } else {
        try {
            // Hash password baru
            $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);
            
            // Update password di database
            $updateStmt = $conn->prepare("UPDATE users SET password = ? WHERE email = ?");
            $updateStmt->bind_param("ss", $hashedPassword, $email);
            
            if ($updateStmt->execute()) {
                // Hapus token yang sudah digunakan
                $deleteStmt = $conn->prepare("DELETE FROM password_resets WHERE token = ?");
                $deleteStmt->bind_param("s", $token);
                $deleteStmt->execute();
                
                $_SESSION['success'] = 'Password berhasil direset! Silakan login dengan password baru Anda.';
                header('Location: login.php');
                exit();
            } else {
                $_SESSION['error'] = 'Gagal mereset password. Silakan coba lagi.';
            }
        } catch (Exception $e) {
            $_SESSION['error'] = 'Terjadi kesalahan sistem. Silakan coba lagi.';
            error_log("Password reset error: " . $e->getMessage());
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Reset Password - SIM Magang PTUN Banjarmasin</title>
    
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
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            min-height: 100vh;
            display: flex;
            align-items: center;
            justify-content: center;
            padding: 20px;
        }

        .reset-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            width: 100%;
            max-width: 500px;
            animation: slideUp 0.5s ease;
        }

        @keyframes slideUp {
            from {
                opacity: 0;
                transform: translateY(30px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .reset-header {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            padding: 40px 30px;
            text-align: center;
            position: relative;
        }

        .reset-header::after {
            content: '';
            position: absolute;
            bottom: -20px;
            left: 50%;
            transform: translateX(-50%);
            width: 0;
            height: 0;
            border-style: solid;
            border-width: 20px 20px 0 20px;
            border-color: #764ba2 transparent transparent transparent;
        }

        .icon-container {
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 20px;
            animation: pulse 2s infinite;
        }

        @keyframes pulse {
            0% {
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0.7);
            }
            70% {
                box-shadow: 0 0 0 15px rgba(255, 255, 255, 0);
            }
            100% {
                box-shadow: 0 0 0 0 rgba(255, 255, 255, 0);
            }
        }

        .icon-container i {
            font-size: 40px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
        }

        .reset-header h2 {
            color: white;
            font-size: 28px;
            font-weight: 700;
            margin: 0;
        }

        .reset-header p {
            color: rgba(255, 255, 255, 0.9);
            font-size: 14px;
            margin-top: 10px;
        }

        .reset-body {
            padding: 50px 40px 40px;
        }

        .form-group {
            margin-bottom: 25px;
            position: relative;
        }

        .form-label {
            color: #4a5568;
            font-size: 14px;
            font-weight: 600;
            margin-bottom: 8px;
            display: block;
        }

        .input-group {
            position: relative;
        }

        .input-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 18px;
            z-index: 1;
        }

        .form-control {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
            background: #f7fafc;
        }

        .form-control:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
            background: white;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            cursor: pointer;
            z-index: 2;
        }

        .password-toggle:hover {
            color: #667eea;
        }

        .password-strength {
            margin-top: 8px;
            height: 5px;
            background: #e2e8f0;
            border-radius: 3px;
            overflow: hidden;
            transition: all 0.3s;
        }

        .password-strength-bar {
            height: 100%;
            border-radius: 3px;
            transition: all 0.3s;
            width: 0;
        }

        .password-strength-text {
            font-size: 12px;
            margin-top: 5px;
            font-weight: 500;
        }

        .strength-weak {
            background: #ff6b6b;
            width: 33%;
        }

        .strength-medium {
            background: #ffd700;
            width: 66%;
        }

        .strength-strong {
            background: #51cf66;
            width: 100%;
        }

        .btn-reset {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            margin-top: 20px;
        }

        .btn-reset:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-reset:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
            animation: slideDown 0.3s ease;
        }

        @keyframes slideDown {
            from {
                opacity: 0;
                transform: translateY(-10px);
            }
            to {
                opacity: 1;
                transform: translateY(0);
            }
        }

        .alert-danger {
            background: #fee;
            color: #c53030;
            border: 1px solid #fc8181;
        }

        .alert-warning {
            background: #fffaf0;
            color: #c05621;
            border: 1px solid #fbd38d;
        }

        .back-link {
            text-align: center;
            margin-top: 25px;
            padding-top: 25px;
            border-top: 1px solid #e2e8f0;
        }

        .back-link a {
            color: #667eea;
            text-decoration: none;
            font-size: 14px;
            font-weight: 500;
            display: inline-flex;
            align-items: center;
            gap: 8px;
            transition: all 0.3s;
        }

        .back-link a:hover {
            color: #764ba2;
            transform: translateX(-5px);
        }

        .expired-container {
            text-align: center;
            padding: 40px;
        }

        .expired-icon {
            font-size: 80px;
            color: #ff6b6b;
            margin-bottom: 20px;
        }

        .expired-title {
            color: #2d3748;
            font-size: 24px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .expired-text {
            color: #718096;
            margin-bottom: 30px;
        }

        .requirements {
            background: #f7fafc;
            border-left: 3px solid #667eea;
            padding: 15px;
            border-radius: 8px;
            margin-bottom: 20px;
        }

        .requirements-title {
            color: #4a5568;
            font-size: 13px;
            font-weight: 600;
            margin-bottom: 10px;
        }

        .requirement-item {
            color: #718096;
            font-size: 12px;
            padding: 3px 0;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .requirement-item i {
            font-size: 10px;
            color: #a0aec0;
        }

        .requirement-item.met i {
            color: #51cf66;
        }

        @media (max-width: 480px) {
            .reset-body {
                padding: 40px 25px 30px;
            }
            
            .reset-header h2 {
                font-size: 24px;
            }
        }
    </style>
</head>
<body>
    <div class="reset-container">
        <?php if ($validToken): ?>
            <!-- Valid Token - Show Reset Form -->
            <div class="reset-header">
                <div class="icon-container">
                    <i class="fas fa-key"></i>
                </div>
                <h2>Reset Password</h2>
                <p>Buat password baru untuk akun Anda</p>
            </div>

            <div class="reset-body">
                <?php
                if(isset($_SESSION['error'])) {
                    echo '<div class="alert alert-danger">
                            <i class="fas fa-exclamation-circle"></i> ' . 
                            htmlspecialchars($_SESSION['error']) . 
                          '</div>';
                    unset($_SESSION['error']);
                }
                ?>

                <div class="requirements">
                    <div class="requirements-title">
                        <i class="fas fa-info-circle"></i> Persyaratan Password
                    </div>
                    <div class="requirement-item" id="req-length">
                        <i class="fas fa-circle"></i>
                        <span>Minimal 6 karakter</span>
                    </div>
                    <div class="requirement-item" id="req-number">
                        <i class="fas fa-circle"></i>
                        <span>Mengandung angka (opsional)</span>
                    </div>
                    <div class="requirement-item" id="req-special">
                        <i class="fas fa-circle"></i>
                        <span>Mengandung karakter khusus (opsional)</span>
                    </div>
                </div>

                <form method="POST" action="" id="resetForm">
                    <div class="form-group">
                        <label class="form-label">Password Baru</label>
                        <div class="input-group">
                            <i class="fas fa-lock"></i>
                            <input type="password" 
                                   class="form-control" 
                                   name="password" 
                                   id="password"
                                   placeholder="Masukkan password baru" 
                                   required>
                            <span class="password-toggle" onclick="togglePassword('password')">
                                <i class="far fa-eye" id="password-icon"></i>
                            </span>
                        </div>
                        <div class="password-strength" id="password-strength">
                            <div class="password-strength-bar" id="strength-bar"></div>
                        </div>
                        <div class="password-strength-text" id="strength-text"></div>
                    </div>

                    <div class="form-group">
                        <label class="form-label">Konfirmasi Password</label>
                        <div class="input-group">
                            <i class="fas fa-lock"></i>
                            <input type="password" 
                                   class="form-control" 
                                   name="confirm_password" 
                                   id="confirm_password"
                                   placeholder="Ulangi password baru" 
                                   required>
                            <span class="password-toggle" onclick="togglePassword('confirm_password')">
                                <i class="far fa-eye" id="confirm_password-icon"></i>
                            </span>
                        </div>
                        <div id="password-match" style="margin-top: 8px; font-size: 12px;"></div>
                    </div>

                    <button type="submit" class="btn-reset" id="submitBtn">
                        <i class="fas fa-check-circle"></i> Reset Password
                    </button>
                </form>

                <div class="back-link">
                    <a href="login.php">
                        <i class="fas fa-arrow-left"></i>
                        Kembali ke halaman login
                    </a>
                </div>
            </div>
        <?php else: ?>
            <!-- Invalid or Expired Token -->
            <div class="reset-body">
                <div class="expired-container">
                    <div class="expired-icon">
                        <i class="fas fa-exclamation-triangle"></i>
                    </div>
                    <h3 class="expired-title">Link Tidak Valid atau Kadaluarsa</h3>
                    <p class="expired-text">
                        Link reset password yang Anda gunakan tidak valid atau sudah kadaluarsa. 
                        Silakan minta link baru untuk mereset password.
                    </p>
                    <a href="forgot-password.php" class="btn-reset">
                        <i class="fas fa-envelope"></i> Minta Link Baru
                    </a>
                    <div class="back-link">
                        <a href="login.php">
                            <i class="fas fa-arrow-left"></i>
                            Kembali ke halaman login
                        </a>
                    </div>
                </div>
            </div>
        <?php endif; ?>
    </div>

    <script>
        // Toggle password visibility
        function togglePassword(fieldId) {
            const field = document.getElementById(fieldId);
            const icon = document.getElementById(fieldId + '-icon');
            
            if (field.type === 'password') {
                field.type = 'text';
                icon.classList.remove('fa-eye');
                icon.classList.add('fa-eye-slash');
            } else {
                field.type = 'password';
                icon.classList.remove('fa-eye-slash');
                icon.classList.add('fa-eye');
            }
        }

        // Password strength checker
        const passwordInput = document.getElementById('password');
        const strengthBar = document.getElementById('strength-bar');
        const strengthText = document.getElementById('strength-text');
        const confirmInput = document.getElementById('confirm_password');
        const matchText = document.getElementById('password-match');

        if (passwordInput) {
            passwordInput.addEventListener('input', function() {
                const password = this.value;
                let strength = 0;
                
                // Check requirements
                const reqLength = document.getElementById('req-length');
                const reqNumber = document.getElementById('req-number');
                const reqSpecial = document.getElementById('req-special');
                
                // Length check
                if (password.length >= 6) {
                    strength++;
                    reqLength.classList.add('met');
                    reqLength.querySelector('i').classList.remove('fa-circle');
                    reqLength.querySelector('i').classList.add('fa-check-circle');
                } else {
                    reqLength.classList.remove('met');
                    reqLength.querySelector('i').classList.add('fa-circle');
                    reqLength.querySelector('i').classList.remove('fa-check-circle');
                }
                
                // Number check
                if (/\d/.test(password)) {
                    strength++;
                    reqNumber.classList.add('met');
                    reqNumber.querySelector('i').classList.remove('fa-circle');
                    reqNumber.querySelector('i').classList.add('fa-check-circle');
                } else {
                    reqNumber.classList.remove('met');
                    reqNumber.querySelector('i').classList.add('fa-circle');
                    reqNumber.querySelector('i').classList.remove('fa-check-circle');
                }
                
                // Special character check
                if (/[!@#$%^&*(),.?":{}|<>]/.test(password)) {
                    strength++;
                    reqSpecial.classList.add('met');
                    reqSpecial.querySelector('i').classList.remove('fa-circle');
                    reqSpecial.querySelector('i').classList.add('fa-check-circle');
                } else {
                    reqSpecial.classList.remove('met');
                    reqSpecial.querySelector('i').classList.add('fa-circle');
                    reqSpecial.querySelector('i').classList.remove('fa-check-circle');
                }
                
                // Update strength bar
                strengthBar.className = 'password-strength-bar';
                
                if (password.length > 0) {
                    if (strength === 1) {
                        strengthBar.classList.add('strength-weak');
                        strengthText.textContent = 'Password lemah';
                        strengthText.style.color = '#ff6b6b';
                    } else if (strength === 2) {
                        strengthBar.classList.add('strength-medium');
                        strengthText.textContent = 'Password sedang';
                        strengthText.style.color = '#ffd700';
                    } else if (strength === 3) {
                        strengthBar.classList.add('strength-strong');
                        strengthText.textContent = 'Password kuat';
                        strengthText.style.color = '#51cf66';
                    }
                } else {
                    strengthText.textContent = '';
                }
                
                // Check password match if confirm field has value
                if (confirmInput.value) {
                    checkPasswordMatch();
                }
            });

            // Check password match
            confirmInput.addEventListener('input', checkPasswordMatch);

            function checkPasswordMatch() {
                const password = passwordInput.value;
                const confirmPassword = confirmInput.value;
                
                if (confirmPassword.length > 0) {
                    if (password === confirmPassword) {
                        matchText.innerHTML = '<i class="fas fa-check-circle"></i> Password cocok';
                        matchText.style.color = '#51cf66';
                        confirmInput.style.borderColor = '#51cf66';
                    } else {
                        matchText.innerHTML = '<i class="fas fa-times-circle"></i> Password tidak cocok';
                        matchText.style.color = '#ff6b6b';
                        confirmInput.style.borderColor = '#ff6b6b';
                    }
                } else {
                    matchText.innerHTML = '';
                    confirmInput.style.borderColor = '';
                }
            }

            // Form submission
            document.getElementById('resetForm').addEventListener('submit', function(e) {
                const password = passwordInput.value;
                const confirmPassword = confirmInput.value;
                
                if (password !== confirmPassword) {
                    e.preventDefault();
                    alert('Password dan konfirmasi password tidak cocok!');
                    return false;
                }
                
                if (password.length < 6) {
                    e.preventDefault();
                    alert('Password minimal 6 karakter!');
                    return false;
                }
                
                // Disable button and show loading
                const submitBtn = document.getElementById('submitBtn');
                submitBtn.disabled = true;
                submitBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            });
        }
    </script>
</body>
</html>