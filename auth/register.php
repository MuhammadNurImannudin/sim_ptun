<?php
session_start();
?>
<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Daftar - SIM Magang PTUN Banjarmasin</title>
    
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

        .register-container {
            background: white;
            border-radius: 20px;
            box-shadow: 0 20px 60px rgba(0,0,0,0.3);
            overflow: hidden;
            width: 100%;
            max-width: 1200px;
            min-height: 600px;
            display: flex;
        }

        .register-left {
            flex: 1;
            padding: 60px 50px;
            display: flex;
            flex-direction: column;
            justify-content: center;
            background: white;
            overflow-y: auto;
            max-height: 90vh;
        }

        .register-right {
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

        .register-title {
            color: #2d3748;
            font-size: 32px;
            font-weight: 700;
            margin-bottom: 10px;
        }

        .register-subtitle {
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

        .form-row {
            display: grid;
            grid-template-columns: 1fr 1fr;
            gap: 15px;
            margin-bottom: 20px;
        }

        .form-group {
            margin-bottom: 20px;
            position: relative;
        }

        .form-group.full-width {
            grid-column: 1 / -1;
        }

        .form-group .icon-left {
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
        }

        /* Special padding for password fields to accommodate toggle button */
        .form-control.has-toggle {
            padding-right: 45px;
        }

        .form-control:focus, .form-select:focus {
            outline: none;
            border-color: #667eea;
            box-shadow: 0 0 0 3px rgba(102, 126, 234, 0.1);
        }

        .form-control::placeholder {
            color: #a0aec0;
        }

        .password-toggle {
            position: absolute;
            right: 15px;
            top: 50%;
            transform: translateY(-50%);
            cursor: pointer;
            color: #a0aec0;
            font-size: 18px;
            z-index: 2;
            background: white;
            padding: 5px;
            border-radius: 5px;
            transition: all 0.3s;
        }

        .password-toggle:hover {
            color: #667eea;
            background: #f7fafc;
        }

        .password-strength {
            margin-top: 5px;
            font-size: 12px;
        }

        .strength-bar {
            height: 4px;
            border-radius: 2px;
            background: #e2e8f0;
            margin-top: 5px;
            overflow: hidden;
        }

        .strength-fill {
            height: 100%;
            width: 0%;
            transition: all 0.3s;
        }

        .strength-weak { background: #f56565; width: 33%; }
        .strength-medium { background: #ed8936; width: 66%; }
        .strength-strong { background: #48bb78; width: 100%; }

        .terms-agreement {
            display: flex;
            align-items: flex-start;
            gap: 10px;
            margin-bottom: 30px;
            font-size: 13px;
            color: #4a5568;
        }

        .terms-agreement input[type="checkbox"] {
            margin-top: 3px;
            width: 18px;
            height: 18px;
            cursor: pointer;
            flex-shrink: 0;
        }

        .terms-agreement a {
            color: #667eea;
            text-decoration: none;
        }

        .terms-agreement a:hover {
            text-decoration: underline;
        }

        .btn-register {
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

        .btn-register:hover:not(:disabled) {
            transform: translateY(-2px);
            box-shadow: 0 10px 25px rgba(102, 126, 234, 0.3);
        }

        .btn-register:disabled {
            opacity: 0.6;
            cursor: not-allowed;
        }

        .login-link {
            text-align: center;
            margin-top: 30px;
            color: #718096;
            font-size: 14px;
        }

        .login-link a {
            color: #667eea;
            text-decoration: none;
            font-weight: 600;
        }

        .login-link a:hover {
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

        /* Custom input styling for manual entry */
        .input-toggle {
            display: flex;
            align-items: center;
            gap: 10px;
            margin-top: 8px;
            font-size: 12px;
            color: #667eea;
            cursor: pointer;
            user-select: none;
        }

        .input-toggle:hover {
            text-decoration: underline;
        }

        .hidden {
            display: none !important;
        }

        @media (max-width: 968px) {
            .register-container {
                flex-direction: column;
                max-width: 500px;
            }

            .form-row {
                grid-template-columns: 1fr;
            }

            .register-right {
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
            .register-left {
                padding: 40px 30px;
            }

            .register-title {
                font-size: 24px;
            }

            .banner-title {
                font-size: 28px;
            }
        }
    </style>
</head>
<body>
    <div class="register-container">
        <!-- Left Side - Register Form -->
        <div class="register-left">
            <div class="logo-container">
                <img src="../assets/img/logo/log.png" alt="Logo PTUN" onerror="this.style.display='none'">
                <div class="logo-text">
                    <h3>SIM PTUN</h3>
                    <span>Sistem Informasi Magang</span>
                </div>
            </div>

            <h1 class="register-title">Daftar Akun</h1>
            <p class="register-subtitle">Lengkapi data Anda untuk membuat akun baru</p>

            <?php
            if(isset($_SESSION['error'])) {
                echo '<div class="alert alert-danger">' . $_SESSION['error'] . '</div>';
                unset($_SESSION['error']);
            }
            if(isset($_SESSION['success'])) {
                echo '<div class="alert alert-success">' . $_SESSION['success'] . '</div>';
                unset($_SESSION['success']);
            }
            ?>

            <div class="tab-buttons">
                <button class="tab-btn" onclick="window.location.href='login.php'">
                    <i class="fas fa-sign-in-alt"></i> Masuk
                </button>
                <button class="tab-btn active">
                    <i class="fas fa-user-plus"></i> Daftar
                </button>
            </div>

            <form id="registerForm" action="proses_register.php" method="POST">
                <div class="form-row">
                    <div class="form-group">
                        <i class="icon-left fas fa-user"></i>
                        <input type="text" class="form-control" name="nama_lengkap" placeholder="Nama Lengkap" required>
                    </div>

                    <div class="form-group">
                        <i class="icon-left fas fa-id-card"></i>
                        <input type="text" class="form-control" name="nim" placeholder="NIM/NPM" required>
                    </div>
                </div>

                <div class="form-group">
                    <i class="icon-left fas fa-envelope"></i>
                    <input type="email" class="form-control" name="email" placeholder="Email" required>
                </div>

                <div class="form-group">
                    <i class="icon-left fas fa-phone"></i>
                    <input type="tel" class="form-control" name="no_telepon" placeholder="No. Telepon (10-15 digit)" pattern="[0-9]{10,15}" required>
                </div>

                <!-- Universitas with toggle -->
                <div class="form-group">
                    <i class="icon-left fas fa-university"></i>
                    <select class="form-select" name="universitas" id="universitasSelect" required>
                        <option value="">Pilih Universitas</option>
                        <option value="Universitas Lambung Mangkurat">Universitas Lambung Mangkurat</option>
                        <option value="Universitas Islam Kalimantan">Universitas Islam Kalimantan</option>
                        <option value="Universitas Achmad Yani Banjarmasin">Universitas Achmad Yani Banjarmasin</option>
                        <option value="STMIK Palangkaraya">STMIK Palangkaraya</option>
                        <option value="Politeknik Negeri Banjarmasin">Politeknik Negeri Banjarmasin</option>
                        <option value="Universitas Muhammadiyah Banjarmasin">Universitas Muhammadiyah Banjarmasin</option>
                        <option value="Universitas Sari Mulia">Universitas Sari Mulia</option>
                        <option value="IAIN Antasari">IAIN Antasari</option>
                        <option value="other">Lainnya (Ketik Manual)</option>
                    </select>
                    <input type="text" class="form-control hidden" name="universitas_manual" id="universitasManual" placeholder="Ketik nama universitas">
                    <div class="input-toggle" id="toggleUniversitas">
                        <i class="fas fa-keyboard"></i>
                        <span>Ketik manual</span>
                    </div>
                </div>

                <!-- Jurusan -->
                <div class="form-row">
                    <div class="form-group">
                        <i class="icon-left fas fa-graduation-cap"></i>
                        <input type="text" class="form-control" name="jurusan" placeholder="Jurusan/Program Studi" required>
                    </div>

                    <div class="form-group">
                        <i class="icon-left fas fa-calendar"></i>
                        <select class="form-select" name="semester" required>
                            <option value="">Pilih Semester</option>
                            <option value="1">Semester 1</option>
                            <option value="2">Semester 2</option>
                            <option value="3">Semester 3</option>
                            <option value="4">Semester 4</option>
                            <option value="5">Semester 5</option>
                            <option value="6">Semester 6</option>
                            <option value="7">Semester 7</option>
                            <option value="8">Semester 8</option>
                        </select>
                    </div>
                </div>

                <div class="form-group">
                    <i class="icon-left fas fa-lock"></i>
                    <input type="password" class="form-control has-toggle" name="password" id="password" placeholder="Password (minimal 6 karakter)" required>
                    <i class="fas fa-eye password-toggle" id="togglePassword" title="Lihat/Sembunyikan Password"></i>
                </div>

                <div class="password-strength" id="passwordStrength" style="display: none;">
                    <span id="strengthText"></span>
                    <div class="strength-bar">
                        <div class="strength-fill" id="strengthBar"></div>
                    </div>
                </div>

                <div class="form-group">
                    <i class="icon-left fas fa-lock"></i>
                    <input type="password" class="form-control has-toggle" name="konfirmasi_password" id="konfirmasiPassword" placeholder="Konfirmasi Password" required>
                    <i class="fas fa-eye password-toggle" id="toggleKonfirmasi" title="Lihat/Sembunyikan Password"></i>
                </div>

                <div class="terms-agreement">
                    <input type="checkbox" name="agree_terms" id="agreeTerms" required>
                    <label for="agreeTerms">
                        Saya menyetujui <a href="#" onclick="return false;">Syarat dan Ketentuan</a> serta <a href="#" onclick="return false;">Kebijakan Privasi</a> yang berlaku
                    </label>
                </div>

                <button type="submit" class="btn-register" id="btnRegister">
                    <i class="fas fa-user-plus"></i> Daftar Sekarang
                </button>
            </form>

            <div class="login-link">
                Sudah punya akun? <a href="login.php">Masuk sekarang</a>
            </div>
        </div>

        <!-- Right Side - Illustration -->
        <div class="register-right">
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
        // Toggle universitas input
        const universitasSelect = document.getElementById('universitasSelect');
        const universitasManual = document.getElementById('universitasManual');
        const toggleUniversitas = document.getElementById('toggleUniversitas');

        // Handle dropdown change
        universitasSelect.addEventListener('change', function() {
            if (this.value === 'other') {
                universitasSelect.classList.add('hidden');
                universitasManual.classList.remove('hidden');
                universitasManual.required = true;
                universitasSelect.required = false;
                universitasManual.focus();
            }
        });

        // Handle manual toggle click
        toggleUniversitas.addEventListener('click', function() {
            universitasSelect.classList.add('hidden');
            universitasManual.classList.remove('hidden');
            universitasManual.required = true;
            universitasSelect.required = false;
            universitasManual.focus();
            this.style.display = 'none';
        });

        // Password toggle - Separate for each field
        document.getElementById('togglePassword').addEventListener('click', function() {
            const password = document.getElementById('password');
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        document.getElementById('toggleKonfirmasi').addEventListener('click', function() {
            const password = document.getElementById('konfirmasiPassword');
            const type = password.getAttribute('type') === 'password' ? 'text' : 'password';
            password.setAttribute('type', type);
            this.classList.toggle('fa-eye');
            this.classList.toggle('fa-eye-slash');
        });

        // Password strength checker
        document.getElementById('password').addEventListener('input', function() {
            const password = this.value;
            const strengthDiv = document.getElementById('passwordStrength');
            const strengthText = document.getElementById('strengthText');
            const strengthBar = document.getElementById('strengthBar');

            if (password.length === 0) {
                strengthDiv.style.display = 'none';
                return;
            }

            strengthDiv.style.display = 'block';

            let strength = 0;
            if (password.length >= 8) strength++;
            if (password.match(/[a-z]+/)) strength++;
            if (password.match(/[A-Z]+/)) strength++;
            if (password.match(/[0-9]+/)) strength++;
            if (password.match(/[$@#&!]+/)) strength++;

            strengthBar.className = 'strength-fill';
            
            if (strength <= 2) {
                strengthBar.classList.add('strength-weak');
                strengthText.textContent = 'Lemah';
                strengthText.style.color = '#f56565';
            } else if (strength <= 3) {
                strengthBar.classList.add('strength-medium');
                strengthText.textContent = 'Sedang';
                strengthText.style.color = '#ed8936';
            } else {
                strengthBar.classList.add('strength-strong');
                strengthText.textContent = 'Kuat';
                strengthText.style.color = '#48bb78';
            }
        });

        // Form validation
        document.getElementById('registerForm').addEventListener('submit', function(e) {
            const password = document.getElementById('password').value;
            const konfirmasi = document.getElementById('konfirmasiPassword').value;
            const agreeTerms = document.getElementById('agreeTerms').checked;
            const universitasSelectValue = universitasSelect.value;
            const universitasManualValue = universitasManual.value.trim();

            // Check if universitas is filled (either dropdown or manual)
            if (!universitasSelect.classList.contains('hidden') && !universitasSelectValue) {
                e.preventDefault();
                alert('Silakan pilih universitas!');
                return false;
            }

            if (!universitasManual.classList.contains('hidden') && !universitasManualValue) {
                e.preventDefault();
                alert('Silakan isi nama universitas!');
                return false;
            }

            if (password !== konfirmasi) {
                e.preventDefault();
                alert('Password dan konfirmasi password tidak cocok!');
                return false;
            }

            if (password.length < 6) {
                e.preventDefault();
                alert('Password minimal 6 karakter!');
                return false;
            }

            if (!agreeTerms) {
                e.preventDefault();
                alert('Anda harus menyetujui syarat dan ketentuan!');
                return false;
            }

            const btn = document.getElementById('btnRegister');
            btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Mendaftar...';
            btn.disabled = true;
        });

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
    </script>
</body>
</html>