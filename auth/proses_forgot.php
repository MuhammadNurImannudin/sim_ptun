<?php
session_start();
require_once 'koneksi.php'; // Sesuaikan dengan file koneksi database Anda

// Fungsi untuk generate token random
function generateToken($length = 64) {
    return bin2hex(random_bytes($length / 2));
}

// Cek apakah form sudah disubmit
if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $email = trim($_POST['email']);
    
    // Validasi email
    if (empty($email)) {
        $_SESSION['error'] = 'Email tidak boleh kosong!';
        header('Location: forgot-password.php');
        exit();
    }
    
    if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $_SESSION['error'] = 'Format email tidak valid!';
        header('Location: forgot-password.php');
        exit();
    }
    
    try {
        // Cek apakah email terdaftar di database
        $stmt = $conn->prepare("SELECT id_user, nama, email FROM users WHERE email = ? LIMIT 1");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $user = $result->fetch_assoc();
            $userId = $user['id_user'];
            $userName = $user['nama'];
            
            // Generate token unik
            $token = generateToken();
            $tokenExpiry = date('Y-m-d H:i:s', strtotime('+1 hour')); // Token berlaku 1 jam
            
            // Simpan atau update token di database
            // Cek apakah tabel password_resets ada, jika tidak buat dulu
            $checkTable = $conn->query("SHOW TABLES LIKE 'password_resets'");
            if ($checkTable->num_rows == 0) {
                // Buat tabel jika belum ada
                $createTable = "CREATE TABLE password_resets (
                    id INT AUTO_INCREMENT PRIMARY KEY,
                    user_id INT NOT NULL,
                    email VARCHAR(255) NOT NULL,
                    token VARCHAR(255) NOT NULL,
                    expires_at DATETIME NOT NULL,
                    created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
                    INDEX(email),
                    INDEX(token)
                )";
                $conn->query($createTable);
            }
            
            // Hapus token lama jika ada
            $deleteStmt = $conn->prepare("DELETE FROM password_resets WHERE email = ?");
            $deleteStmt->bind_param("s", $email);
            $deleteStmt->execute();
            
            // Insert token baru
            $insertStmt = $conn->prepare("INSERT INTO password_resets (user_id, email, token, expires_at) VALUES (?, ?, ?, ?)");
            $insertStmt->bind_param("isss", $userId, $email, $token, $tokenExpiry);
            $insertStmt->execute();
            
            // Buat link reset password
            $protocol = isset($_SERVER['HTTPS']) && $_SERVER['HTTPS'] === 'on' ? "https" : "http";
            $host = $_SERVER['HTTP_HOST'];
            $resetLink = $protocol . "://" . $host . "/reset-password.php?token=" . $token;
            
            // Kirim email (gunakan PHPMailer atau mail() function)
            // Untuk development, simpan link di session
            $emailSubject = "Reset Password - SIM Magang PTUN Banjarmasin";
            $emailMessage = "
            <html>
            <head>
                <style>
                    body { font-family: Arial, sans-serif; line-height: 1.6; color: #333; }
                    .container { max-width: 600px; margin: 0 auto; padding: 20px; }
                    .header { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; padding: 30px; text-align: center; border-radius: 10px 10px 0 0; }
                    .content { background: #f9f9f9; padding: 30px; border-radius: 0 0 10px 10px; }
                    .button { display: inline-block; padding: 12px 30px; background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); color: white; text-decoration: none; border-radius: 5px; margin: 20px 0; }
                    .footer { text-align: center; margin-top: 20px; font-size: 12px; color: #666; }
                </style>
            </head>
            <body>
                <div class='container'>
                    <div class='header'>
                        <h1>Reset Password</h1>
                    </div>
                    <div class='content'>
                        <p>Halo <strong>" . htmlspecialchars($userName) . "</strong>,</p>
                        <p>Kami menerima permintaan untuk reset password akun Anda di SIM Magang PTUN Banjarmasin.</p>
                        <p>Klik tombol di bawah ini untuk reset password Anda:</p>
                        <center>
                            <a href='" . $resetLink . "' class='button'>Reset Password</a>
                        </center>
                        <p>Atau copy dan paste link berikut ke browser Anda:</p>
                        <p style='word-break: break-all; background: #fff; padding: 10px; border-radius: 5px;'>" . $resetLink . "</p>
                        <p><strong>Link ini akan kadaluarsa dalam 1 jam.</strong></p>
                        <p>Jika Anda tidak meminta reset password, abaikan email ini.</p>
                    </div>
                    <div class='footer'>
                        <p>&copy; " . date('Y') . " SIM Magang PTUN Banjarmasin. All rights reserved.</p>
                    </div>
                </div>
            </body>
            </html>
            ";
            
            // Uncomment untuk production dengan PHPMailer
            /*
            require 'vendor/autoload.php';
            use PHPMailer\PHPMailer\PHPMailer;
            use PHPMailer\PHPMailer\Exception;
            
            $mail = new PHPMailer(true);
            try {
                $mail->isSMTP();
                $mail->Host = 'smtp.gmail.com'; // Ganti dengan SMTP server Anda
                $mail->SMTPAuth = true;
                $mail->Username = 'your-email@gmail.com'; // Email Anda
                $mail->Password = 'your-app-password'; // App Password
                $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                $mail->Port = 587;
                
                $mail->setFrom('noreply@ptunbjm.go.id', 'SIM Magang PTUN Banjarmasin');
                $mail->addAddress($email, $userName);
                
                $mail->isHTML(true);
                $mail->Subject = $emailSubject;
                $mail->Body = $emailMessage;
                
                $mail->send();
                $_SESSION['success'] = 'Link reset password telah dikirim ke email Anda!';
            } catch (Exception $e) {
                $_SESSION['error'] = 'Gagal mengirim email. Error: ' . $mail->ErrorInfo;
            }
            */
            
            // Untuk development mode - simpan link di session
            $_SESSION['reset_link'] = $resetLink;
            $_SESSION['success'] = 'Link reset password telah dibuat! (Mode Development)';
            
        } else {
            // Jangan beri tahu user bahwa email tidak terdaftar (security best practice)
            $_SESSION['success'] = 'Jika email terdaftar, link reset password akan dikirim ke email Anda.';
        }
        
        header('Location: forgot-password.php');
        exit();
        
    } catch (Exception $e) {
        $_SESSION['error'] = 'Terjadi kesalahan sistem. Silakan coba lagi.';
        error_log("Forgot Password Error: " . $e->getMessage());
        header('Location: forgot-password.php');
        exit();
    }
    
} else {
    // Jika akses langsung tanpa POST
    header('Location: forgot-password.php');
    exit();
}
?>