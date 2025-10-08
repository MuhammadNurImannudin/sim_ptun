<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Kontak Kami - SIM PTUN Banjarmasin</title>
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <!-- Custom CSS -->
    <link rel="stylesheet" href="../assets/css/landing.css">
    
    <style>
        .page-header {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            padding: 100px 0 60px;
            color: white;
            margin-top: 76px;
        }
        
        .page-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .breadcrumb {
            background: transparent;
            margin-bottom: 0;
        }
        
        .breadcrumb-item a {
            color: rgba(255,255,255,0.8);
            text-decoration: none;
        }
        
        .breadcrumb-item.active {
            color: white;
        }
        
        .contact-section {
            padding: 60px 0;
        }
        
        .contact-info-card {
            background: white;
            border-radius: 15px;
            padding: 2.5rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            height: 100%;
            transition: all 0.3s;
            text-align: center;
        }
        
        .contact-info-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(59, 130, 246, 0.15);
        }
        
        .contact-icon {
            width: 80px;
            height: 80px;
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1.5rem;
        }
        
        .contact-icon i {
            font-size: 2rem;
            color: white;
        }
        
        .contact-info-card h4 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .contact-info-card p {
            color: var(--text-light);
            line-height: 1.7;
            margin-bottom: 0.5rem;
        }
        
        .contact-info-card a {
            color: var(--secondary-color);
            text-decoration: none;
            font-weight: 600;
            transition: all 0.3s;
        }
        
        .contact-info-card a:hover {
            color: var(--primary-color);
        }
        
        .contact-form-section {
            background: #f8fafc;
            padding: 60px 0;
        }
        
        .form-card {
            background: white;
            border-radius: 15px;
            padding: 3rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
        }
        
        .form-card h3 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1.5rem;
        }
        
        .form-group {
            margin-bottom: 1.5rem;
        }
        
        .form-label {
            color: var(--text-dark);
            font-weight: 600;
            margin-bottom: 0.5rem;
        }
        
        .form-control,
        .form-select {
            border: 2px solid #e5e7eb;
            border-radius: 10px;
            padding: 0.8rem 1rem;
            transition: all 0.3s;
        }
        
        .form-control:focus,
        .form-select:focus {
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 0.2rem rgba(59, 130, 246, 0.15);
        }
        
        textarea.form-control {
            min-height: 150px;
            resize: vertical;
        }
        
        .btn-submit {
            background: var(--secondary-color);
            color: white;
            padding: 0.9rem 2.5rem;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            font-size: 1.1rem;
            cursor: pointer;
            transition: all 0.3s;
            width: 100%;
        }
        
        .btn-submit:hover {
            background: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
        }
        
        .map-section {
            padding: 0;
            overflow: hidden;
        }
        
        .map-container {
            width: 100%;
            height: 450px;
            border-radius: 15px;
            overflow: hidden;
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }
        
        .map-container iframe {
            width: 100%;
            height: 100%;
            border: none;
        }
        
        .social-media-section {
            padding: 60px 0;
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            color: white;
        }
        
        .social-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 2rem;
            text-align: center;
            transition: all 0.3s;
            border: 2px solid rgba(255, 255, 255, 0.2);
        }
        
        .social-card:hover {
            background: rgba(255, 255, 255, 0.2);
            transform: translateY(-5px);
        }
        
        .social-icon {
            width: 60px;
            height: 60px;
            background: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            margin: 0 auto 1rem;
        }
        
        .social-icon i {
            font-size: 1.8rem;
        }
        
        .social-icon.facebook i { color: #1877f2; }
        .social-icon.instagram i { color: #e4405f; }
        .social-icon.twitter i { color: #1da1f2; }
        .social-icon.youtube i { color: #ff0000; }
        
        .social-card h5 {
            font-weight: 700;
            margin-bottom: 0.5rem;
        }
        
        .social-card p {
            opacity: 0.9;
            margin-bottom: 1rem;
            font-size: 0.9rem;
        }
        
        .social-link {
            color: white;
            text-decoration: none;
            font-weight: 600;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
        }
        
        .social-link:hover {
            color: var(--accent-color);
        }
        
        .faq-quick {
            background: #f0f9ff;
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 2rem;
        }
        
        .faq-quick h5 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .faq-quick ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }
        
        .faq-quick li {
            padding: 0.7rem 0;
            border-bottom: 1px solid #dbeafe;
        }
        
        .faq-quick li:last-child {
            border-bottom: none;
        }
        
        .faq-quick a {
            color: var(--text-light);
            text-decoration: none;
            display: flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
        }
        
        .faq-quick a:hover {
            color: var(--secondary-color);
            padding-left: 5px;
        }
        
        .faq-quick i {
            color: var(--secondary-color);
        }
    </style>
</head>
<body>
    <!-- Navbar -->
<nav class="navbar navbar-expand-lg fixed-top">
    <div class="container">
        <a class="navbar-brand" href="../index.php">
            <i class="fas fa-balance-scale"></i>
            <span>SIM PTUN Magang</span>
        </a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav ms-auto align-items-center">
                <li class="nav-item">
                    <a class="nav-link" href="../index.php">Beranda</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="tentang.php">Tentang</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="formasi.php">Formasi</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="cara-mendaftar.php">Cara Daftar</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="faq.php">FAQ</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="pengumuman.php">Pengumuman</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="kontak.php">Kontak</a>
                </li>
                <li class="nav-item ms-3">
                    <a href="../auth/login.php" class="btn btn-login">Masuk</a>
                </li>
                <li class="nav-item ms-2">
                    <a href="../auth/register.php" class="btn btn-register">Daftar</a>
                </li>
            </ul>
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../index.php">Beranda</a></li>
                    <li class="breadcrumb-item active">Kontak</li>
                </ol>
            </nav>
            <h1 data-aos="fade-up">Hubungi Kami</h1>
            <p data-aos="fade-up" data-aos-delay="100">Kami siap membantu menjawab pertanyaan Anda</p>
        </div>
    </section>

    <!-- Contact Info Section -->
    <section class="contact-section">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Informasi Kontak</h2>
                <p>Beberapa cara untuk menghubungi kami</p>
            </div>

            <div class="row g-4 mb-5">
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h4>Alamat</h4>
                        <p>Jl. Brigjend Hasan Basri No. 29</p>
                        <p>Pangeran, Kec. Banjarmasin Utara</p>
                        <p>Kota Banjarmasin</p>
                        <p>Kalimantan Selatan 70124</p>
                        <a href="https://goo.gl/maps/example" target="_blank">
                            <i class="fas fa-directions me-1"></i>Lihat di Maps
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="fas fa-phone"></i>
                        </div>
                        <h4>Telepon</h4>
                        <p><strong>Kantor:</strong></p>
                        <p>(0511) 3305270</p>
                        <p class="mt-3"><strong>WhatsApp:</strong></p>
                        <p>0812-3456-7890</p>
                        <a href="tel:05113305270">
                            <i class="fas fa-phone-alt me-1"></i>Hubungi Sekarang
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <h4>Email</h4>
                        <p><strong>Umum:</strong></p>
                        <p>info@ptun-banjarmasin.go.id</p>
                        <p class="mt-3"><strong>Program Magang:</strong></p>
                        <p>magang@ptun-banjarmasin.go.id</p>
                        <a href="mailto:info@ptun-banjarmasin.go.id">
                            <i class="fas fa-paper-plane me-1"></i>Kirim Email
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="contact-info-card">
                        <div class="contact-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h4>Jam Pelayanan</h4>
                        <p><strong>Senin - Kamis:</strong></p>
                        <p>08:00 - 16:00 WITA</p>
                        <p class="mt-3"><strong>Jumat:</strong></p>
                        <p>08:00 - 16:30 WITA</p>
                        <p class="mt-2 small text-muted">Istirahat: 12:00 - 13:00</p>
                    </div>
                </div>
            </div>

            <!-- Map Section -->
            <div class="row" data-aos="fade-up">
                <div class="col-12">
                    <div class="map-container">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3983.0837584757824!2d114.59019631475797!3d-3.3133963975496847!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2de423d234567890%3A0x1234567890abcdef!2sPengadilan%20Tata%20Usaha%20Negara%20Banjarmasin!5e0!3m2!1sid!2sid!4v1234567890123!5m2!1sid!2sid" 
                            allowfullscreen="" 
                            loading="lazy" 
                            referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Contact Form Section -->
    <section class="contact-form-section">
        <div class="container">
            <div class="row">
                <div class="col-lg-8" data-aos="fade-right">
                    <div class="form-card">
                        <h3><i class="fas fa-paper-plane me-2"></i>Kirim Pesan</h3>
                        <p class="text-muted mb-4">Isi formulir di bawah ini dan kami akan merespons dalam 1x24 jam</p>
                        
                        <form id="contactForm">
                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Nama Lengkap <span class="text-danger">*</span></label>
                                        <input type="text" class="form-control" placeholder="Masukkan nama lengkap" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Email <span class="text-danger">*</span></label>
                                        <input type="email" class="form-control" placeholder="nama@email.com" required>
                                    </div>
                                </div>
                            </div>

                            <div class="row">
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Nomor Telepon <span class="text-danger">*</span></label>
                                        <input type="tel" class="form-control" placeholder="08xx-xxxx-xxxx" required>
                                    </div>
                                </div>
                                <div class="col-md-6">
                                    <div class="form-group">
                                        <label class="form-label">Kategori <span class="text-danger">*</span></label>
                                        <select class="form-select" required>
                                            <option value="">Pilih Kategori</option>
                                            <option value="pendaftaran">Pendaftaran Magang</option>
                                            <option value="informasi">Informasi Umum</option>
                                            <option value="teknis">Bantuan Teknis</option>
                                            <option value="keluhan">Keluhan/Saran</option>
                                            <option value="lainnya">Lainnya</option>
                                        </select>
                                    </div>
                                </div>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Subjek <span class="text-danger">*</span></label>
                                <input type="text" class="form-control" placeholder="Judul pesan Anda" required>
                            </div>

                            <div class="form-group">
                                <label class="form-label">Pesan <span class="text-danger">*</span></label>
                                <textarea class="form-control" placeholder="Tulis pesan Anda di sini..." required></textarea>
                            </div>

                            <button type="submit" class="btn-submit">
                                <i class="fas fa-paper-plane me-2"></i>Kirim Pesan
                            </button>
                        </form>
                    </div>
                </div>

                <div class="col-lg-4" data-aos="fade-left">
                    <div class="faq-quick">
                        <h5><i class="fas fa-question-circle me-2"></i>Pertanyaan Umum</h5>
                        <ul>
                            <li>
                                <a href="faq.php">
                                    <i class="fas fa-chevron-right"></i>
                                    <span>Bagaimana cara mendaftar?</span>
                                </a>
                            </li>
                            <li>
                                <a href="faq.php">
                                    <i class="fas fa-chevron-right"></i>
                                    <span>Dokumen apa saja yang diperlukan?</span>
                                </a>
                            </li>
                            <li>
                                <a href="faq.php">
                                    <i class="fas fa-chevron-right"></i>
                                    <span>Berapa lama durasi magang?</span>
                                </a>
                            </li>
                            <li>
                                <a href="faq.php">
                                    <i class="fas fa-chevron-right"></i>
                                    <span>Apakah ada biaya pendaftaran?</span>
                                </a>
                            </li>
                        </ul>
                    </div>

                    <div class="about-card">
                        <div class="icon-box">
                            <i class="fas fa-headset"></i>
                        </div>
                        <h5>Butuh Bantuan Cepat?</h5>
                        <p class="text-muted">Hubungi customer service kami melalui WhatsApp untuk respon lebih cepat</p>
                        <a href="https://wa.me/6281234567890" class="btn btn-register w-100" target="_blank">
                            <i class="fab fa-whatsapp me-2"></i>Chat WhatsApp
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Social Media Section -->
    <section class="social-media-section">
        <div class="container">
            <div class="section-title text-center" data-aos="fade-up">
                <h2 class="text-white">Media Sosial Kami</h2>
                <p class="text-white opacity-75">Ikuti kami untuk informasi dan update terbaru</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
                    <div class="social-card">
                        <div class="social-icon facebook">
                            <i class="fab fa-facebook-f"></i>
                        </div>
                        <h5>Facebook</h5>
                        <p>Ikuti halaman resmi kami</p>
                        <a href="https://facebook.com/ptunbanjarmasin" class="social-link" target="_blank">
                            <i class="fab fa-facebook"></i>
                            <span>@ptunbanjarmasin</span>
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="social-card">
                        <div class="social-icon instagram">
                            <i class="fab fa-instagram"></i>
                        </div>
                        <h5>Instagram</h5>
                        <p>Lihat kegiatan kami</p>
                        <a href="https://instagram.com/ptunbanjarmasin" class="social-link" target="_blank">
                            <i class="fab fa-instagram"></i>
                            <span>@ptunbanjarmasin</span>
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="social-card">
                        <div class="social-icon twitter">
                            <i class="fab fa-twitter"></i>
                        </div>
                        <h5>Twitter</h5>
                        <p>Update berita terkini</p>
                        <a href="https://twitter.com/ptunbjm" class="social-link" target="_blank">
                            <i class="fab fa-twitter"></i>
                            <span>@ptunbjm</span>
                        </a>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="social-card">
                        <div class="social-icon youtube">
                            <i class="fab fa-youtube"></i>
                        </div>
                        <h5>YouTube</h5>
                        <p>Tonton video edukasi</p>
                        <a href="https://youtube.com/@ptunbanjarmasin" class="social-link" target="_blank">
                            <i class="fab fa-youtube"></i>
                            <span>PTUN Banjarmasin</span>
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer -->
    <footer>
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="footer-title">
                        <i class="fas fa-balance-scale me-2"></i>SIM PTUN Magang
                    </h5>
                    <p class="text-white-50">Sistem Informasi Manajemen Magang untuk Pengadilan Tata Usaha Negara Banjarmasin.</p>
                </div>
                <div class="col-lg-2 col-6 mb-4 mb-lg-0">
                    <h5 class="footer-title">Menu</h5>
                    <ul class="footer-links">
                        <li><a href="../index.php">Beranda</a></li>
                        <li><a href="tentang.php">Tentang</a></li>
                        <li><a href="formasi.php">Formasi</a></li>
                        <li><a href="cara-mendaftar.php">Cara Daftar</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-6 mb-4 mb-lg-0">
                    <h5 class="footer-title">Layanan</h5>
                    <ul class="footer-links">
                        <li><a href="pengumuman.php">Pengumuman</a></li>
                        <li><a href="faq.php">FAQ</a></li>
                        <li><a href="../auth/login.php">Login</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5 class="footer-title">Kontak</h5>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt me-2"></i>Jl. Brigjend Hasan Basri No. 29</li>
                        <li><i class="fas fa-phone me-2"></i>(0511) 3305270</li>
                        <li><i class="fas fa-envelope me-2"></i>info@ptun-banjarmasin.go.id</li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Pengadilan Tata Usaha Negara Banjarmasin. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    <script src="../assets/js/script.js"></script>
    
    <script>
        // Form submission
        document.getElementById('contactForm').addEventListener('submit', function(e) {
            e.preventDefault();
            
            // Show success message (in real app, this would submit to server)
            alert('Terima kasih! Pesan Anda telah terkirim. Tim kami akan segera merespons dalam 1x24 jam.');
            this.reset();
        });
    </script>
</body>
</html>