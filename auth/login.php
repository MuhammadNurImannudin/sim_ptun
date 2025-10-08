<?php
// Include auto login handler (Remember Me)
require_once 'auto_login.php';
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login - SIM Magang PTUN Banjarmasin</title>
    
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

        .login-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            width: 100%;
            max-width: 1200px;
            min-height: 600px;
            display: flex;
        }

        .login-left {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
        }

        .login-right {
            flex: 1.2;
            background: linear-gradient(135deg, #00c9a7 0%, #1fb978 50%, #0a8f5c 100%);
            display: flex;
            align-items: center;
            justify-content: center;
            position: relative;
            overflow: hidden;
        }

        .logo-container {
            display: flex;
            align-items: center;
            margin-bottom: 30px;
        }

        .logo-container img {
            height: 60px;
            margin-right: 15px;
        }

        .logo-text {
            display: flex;
            flex-direction: column;
        }

        .logo-text h3 {
            color: #2d3748;
            font-size: 24px;
            font-weight: 700;
            margin: 0;
            line-height: 1;
        }

        .logo-text span {
            color: #718096;
            font-size: 12px;
            margin-top: 5px;
        }

        .login-title {
            color: #2d3748;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .login-subtitle {
            color: #718096;
            font-size: 14px;
            margin-bottom: 40px;
        }

        .tab-buttons {
            display: flex;
            gap: 10px;
            margin-bottom: 30px;
        }

        .tab-btn {
            flex: 1;
            padding: 12px;
            border: none;
            background: #f7fafc;
            color: #718096;
            font-weight: 500;
            border-radius: 10px;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 14px;
        }

        .tab-btn.active {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group i {
            position: absolute;
            left: 15px;
            top: 50%;
            transform: translateY(-50%);
            color: #a0aec0;
            font-size: 18px;
            z-index: 1;
        }

        .form-control, .form-select {
            width: 100%;
            padding: 12px 15px 12px 45px;
            border: 2px solid #e2e8f0;
            border-radius: 10px;
            font-size: 14px;
            transition: all 0.3s;
            background: white;
        }

        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-control::placeholder {
            color: #a0aec0;
        }

        .remember-forgot {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 30px;
            font-size: 14px;
        }

        .remember-me {
            display: flex;
            align-items: center;
            gap: 8px;
            color: #4a5568;
        }

        .remember-me input[type="checkbox"] {
            width: 18px;
            height: 18px;
            cursor: pointer;
        }

        .forgot-link {
            color: #667eea;
            text-decoration: none;
            font-weight: 500;
            transition: color 0.3s;
        }

        .forgot-link:hover {
            color: #764ba2;
            text-decoration: underline;
        }

        .btn-login {
            width: 100%;
            padding: 14px;
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            color: white;
            border: none;
            border-radius: 10px;
            font-size: 16px;
            font-weight: 600;
            cursor: pointer;
            transition: transform 0.3s, box-shadow 0.3s;
        }

        .btn-login:hover {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .signup-link {
            text-align: center;
            margin-top: 30px;
            color: #718096;
            font-size: 14px;
        }

        .signup-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .signup-link a:hover {
            text-decoration: underline;
        }

        .alert {
            padding: 12px 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            font-size: 14px;
        }

        /* Right side styles */
        .illustration-container {
            position: relative;
            width: 90%;
            max-width: 500px;
        }

        .banner-top {
            background: linear-gradient(90deg, #ffd700, #ffed4e);
            padding: 15px 30px;
            border-radius: 50px;
            position: absolute;
            top: -30px;
            left: 50%;
            transform: translateX(-50%);
            box-shadow: 0 10px 30px rgba(255, 215, 0, 0.3);
            z-index: 10;
        }

        .banner-top h2 {
            color: #2d3748;
            font-size: 28px;
            font-weight: 700;
            margin: 0;
            display: flex;
            align-items: center;
            gap: 10px;
        }

        .main-banner {
            background: white;
            padding: 40px;
            border-radius: 20px;
            text-align: center;
            position: relative;
            margin-top: 20px;
            box-shadow: 0 20px 50px rgba(0,0,0,0.1);
        }

        .banner-title {
            background: linear-gradient(135deg, #667eea 0%, #764ba2 100%);
            -webkit-background-clip: text;
            -webkit-text-fill-color: transparent;
            background-clip: text;
            font-size: 48px;
            font-weight: 800;
            margin-bottom: 10px;
        }

        .banner-subtitle {
            background: #2d3748;
            color: #ffd700;
            padding: 8px 20px;
            border-radius: 25px;
            display: inline-block;
            font-weight: 600;
            font-size: 16px;
            margin-bottom: 20px;
        }

        .illustration-chars {
            display: flex;
            justify-content: space-around;
            align-items: flex-end;
            margin-top: 30px;
        }

        .char {
            text-align: center;
        }

        .char i {
            font-size: 80px;
            display: block;
            margin-bottom: 10px;
        }

        .char:nth-child(1) i { color: #ff6b6b; }
        .char:nth-child(2) i { color: #4ecdc4; }
        .char:nth-child(3) i { color: #45b7d1; }

        .decorative-shapes {
            position: absolute;
            width: 100%;
            height: 100%;
            top: 0;
            left: 0;
            pointer-events: none;
        }

        .shape {
            position: absolute;
            border-radius: 50%;
            opacity: 0.1;
        }

        .shape-1 {
            width: 100px;
            height: 100px;
            background: #ffd700;
            top: 10%;
            right: 10%;
        }

        .shape-2 {
            width: 60px;
            height: 60px;
            background: #ff6b6b;
            bottom: 20%;
            left: 10%;
        }

        .shape-3 {
            width: 80px;
            height: 80px;
            background: #4ecdc4;
            top: 50%;
            left: 5%;
        }

        .ptun-logo {
            position: absolute;
            top: 20px;
            right: 20px;
            width: 80px;
            height: 80px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
            padding: 10px;
        }

        .ptun-logo img {
            width: 100%;
            height: 100%;
            object-fit: contain;
        }

        /* Role badge in select */
        .role-badge {
            display: inline-flex;
            align-items: center;
            gap: 5px;
            padding: 4px 10px;
            border-radius: 20px;
            font-size: 11px;
            font-weight: 600;
            margin-left: 8px;
        }

        .role-badge.admin {
            background: #fef3c7;
            color: #92400e;
        }

        .role-badge.peserta {
            background: #dbeafe;
            color: #1e40af;
        }

        @media (max-width: 968px) {
            .login-container {
                flex-direction: column;
                max-width: 500px;
            }

            .login-right {
                min-height: 300px;
                padding: 40px 20px;
            }

            .banner-title {
                font-size: 36px;
            }

            .illustration-chars i {
                font-size: 60px;
            }
        }

        @media (max-width: 480px) {
            .login-left {
                padding: 40px 30px;
            }

            .login-title {
                font-size: 24px;
            }

            .banner-title {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="login-container">
        <!-- Left Side - Login Form -->
        <div class="login-left">
            <div class="logo-container">
                <img src="../assets/img/logo/logo.png" alt="Logo PTUN" onerror="this.style.display='none'">
                <div class="logo-text">
                    <h3>SIM PTUN</h3>
                    <span>Sistem Informasi Magang</span>
                </div>
            </div>

            <h1 class="login-title">Selamat Datang!</h1>
            <p class="login-subtitle">Masukkan data Anda untuk mengakses akun</p>

            <?php
            if(isset($_SESSION['error'])) {
                echo '<div class="alert alert-danger">' . htmlspecialchars($_SESSION['error']) . '</div>';
                unset($_SESSION['error']);
            }
            if(isset($_SESSION['success'])) {
                echo '<div class="alert alert-success">' . htmlspecialchars($_SESSION['success']) . '</div>';
                unset($_SESSION['success']);
            }
            ?>

            <div class="tab-buttons">
                <button class="tab-btn active">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
                <button class="tab-btn" onclick="window.location.href='register.php'">
                    <i class="fas fa-user-plus"></i> Daftar
                </button>
            </div>

            <form id="loginForm" action="proses_login.php" method="POST">
                <!-- TAMBAHAN: Pilihan Role -->
                <div class="form-group">
                    <i class="fas fa-user-tag"></i>
                    <select class="form-select" name="role" required>
                        <option value="">-- Pilih Role --</option>
                        <option value="admin">
                            👨‍💼 Admin
                        </option>
                        <option value="peserta">
                            🎓 Peserta Magang
                        </option>
                    </select>
                </div>

                <div class="form-group">
                    <i class="fas fa-envelope"></i>
                    <input type="email" class="form-control" name="email" placeholder="Email" required>
                </div>

                <div class="form-group">
                    <i class="fas fa-lock"></i>
                    <input type="password" class="form-control" name="password" placeholder="Password" required>
                </div>

                <div class="remember-forgot">
                    <label class="remember-me">
                        <input type="checkbox" name="remember">
                        <span>Ingat saya</span>
                    </label>
                    <a href="forgot-password.php" class="forgot-link">Lupa Password?</a>
                </div>

                <button type="submit" class="btn-login">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
            </form>

            <div class="signup-link">
                Belum punya akun? <a href="register.php">Daftar sekarang</a>
            </div>
        </div>

        <!-- Right Side - Illustration -->
        <div class="login-right">
            <div class="decorative-shapes">
                <div class="shape shape-1"></div>
                <div class="shape shape-2"></div>
                <div class="shape shape-3"></div>
            </div>

            <div class="ptun-logo">
                <img src="../assets/img/logo/logo.png" alt="Logo PTUN" onerror="this.innerHTML='<i class=\'fas fa-balance-scale\' style=\'font-size: 40px; color: #00c9a7;\'></i>'">
            </div>

            <div class="illustration-container">
                <div class="banner-top">
                    <h2>
                        <i class="fas fa-graduation-cap"></i>
                        SIM-PTUN
                    </h2>
                </div>

                <div class="main-banner">
                    <h1 class="banner-title">Magang</h1>
                    <div class="banner-subtitle">PTUN BANJARMASIN</div>
                    
                    <div class="illustration-chars">
                        <div class="char">
                            <i class="fas fa-user-tie"></i>
                        </div>
                        <div class="char">
                            <i class="fas fa-user-graduate"></i>
                        </div>
                        <div class="char">
                            <i class="fas fa-laptop-code"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <script>
        // Add animation on page load
        document.addEventListener('DOMContentLoaded', function() {
            const formGroups = document.querySelectorAll('.form-group');
            formGroups.forEach((group, index) => {
                group.style.opacity = '0';
                group.style.transform = 'translateY(20px)';
                setTimeout(() => {
                    group.style.transition = 'all 0.5s ease';
                    group.style.opacity = '1';
                    group.style.transform = 'translateY(0)';
                }, 100 * index);
            });
        });

        // Form validation - IMPROVED
        document.getElementById('loginForm').addEventListener('submit', function(e) {
            const email = document.querySelector('input[name="email"]').value.trim();
            const password = document.querySelector('input[name="password"]').value;
            const role = document.querySelector('select[name="role"]').value;
            
            // Validasi role
            if (!role || role === '') {
                e.preventDefault();
                alert('⚠️ Silakan pilih role terlebih dahulu!\n\nPilih "Admin" atau "Peserta Magang"');
                document.querySelector('select[name="role"]').focus();
                return false;
            }
            
            // Validasi email
            if (!email) {
                e.preventDefault();
                alert('⚠️ Email harus diisi!');
                document.querySelector('input[name="email"]').focus();
                return false;
            }
            
            // Validasi password
            if (!password) {
                e.preventDefault();
                alert('⚠️ Password harus diisi!');
                document.querySelector('input[name="password"]').focus();
                return false;
            }
            
            console.log('Form submitted with role:', role); // Debug di console browser
            
            const btn = document.querySelector('.btn-login');
            const originalText = btn.innerHTML;
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Memproses...';
            btn.disabled = true;
        });
        
        // Highlight selected role
        document.querySelector('select[name="role"]').addEventListener('change', function() {
            if (this.value) {
                this.style.borderColor = '#00c9a7';
                this.style.background = '#f0fdf9';
            } else {
                this.style.borderColor = '#e2e8f0';
                this.style.background = 'white';
            }
        });
    </script>
</body>
</html>