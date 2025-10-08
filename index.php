<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SIM Magang - Pengadilan Tata Usaha Negara Banjarmasin</title>
    
    <!-- SEO Meta Tags -->
    <meta name="description" content="Sistem Informasi Magang PTUN Banjarmasin - Platform digital untuk pendaftaran dan pengelolaan program magang di Pengadilan Tata Usaha Negara Banjarmasin">
    <meta name="keywords" content="magang ptun, ptun banjarmasin, magang pengadilan, program magang, hukum administrasi negara">
    <meta name="author" content="PTUN Banjarmasin">
    
    <!-- Open Graph Meta Tags -->
    <meta property="og:title" content="SIM Magang PTUN Banjarmasin">
    <meta property="og:description" content="Platform digital untuk program magang di PTUN Banjarmasin">
    <meta property="og:type" content="website">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    
    <!-- AOS Animation -->
    <link href="https://unpkg.com/aos@2.3.1/dist/aos.css" rel="stylesheet">
    
    <style>
        :root {
            --primary-color: #1e3a8a;
            --secondary-color: #3b82f6;
            --accent-color: #60a5fa;
            --text-dark: #1e293b;
            --text-light: #64748b;
            --bg-light: #f8fafc;
        }

        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box;
        }

        body {
            font-family: 'Segoe UI', Tahoma, Geneva, Verdana, sans-serif;
            color: var(--text-dark);
            overflow-x: hidden;
        }

        /* Navbar */
        .navbar {
            background: white;
            box-shadow: 0 2px 10px rgba(0,0,0,0.1);
            padding: 1rem 0;
            transition: all 0.3s ease;
        }

        .navbar-brand {
            font-weight: 700;
            color: var(--primary-color) !important;
            font-size: 1.3rem;
            display: flex;
            align-items: center;
            gap: 0.5rem;
        }

        .navbar-brand i {
            font-size: 1.5rem;
        }

        .nav-link {
            color: var(--text-dark) !important;
            font-weight: 500;
            padding: 0.5rem 1rem !important;
            transition: color 0.3s ease;
        }

        .nav-link:hover, .nav-link.active {
            color: var(--secondary-color) !important;
        }

        .btn-login {
            padding: 0.5rem 1.5rem;
            border: 2px solid var(--primary-color);
            color: var(--primary-color);
            border-radius: 8px;
            font-weight: 600;
            transition: all 0.3s ease;
        }

        .btn-login:hover {
            background: var(--primary-color);
            color: white;
        }

        .btn-register {
            padding: 0.5rem 1.5rem;
            background: var(--secondary-color);
            color: white;
            border-radius: 8px;
            font-weight: 600;
            border: none;
            transition: all 0.3s ease;
        }

        .btn-register:hover {
            background: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
        }

        /* Hero Section */
        .hero-section {
            padding: 120px 0 80px;
            background: linear-gradient(135deg, #f0f9ff 0%, #e0f2fe 100%);
            min-height: 90vh;
            display: flex;
            align-items: center;
        }

        .hero-title {
            font-size: 3rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 1.5rem;
            line-height: 1.2;
        }

        .hero-subtitle {
            font-size: 1.2rem;
            color: var(--text-light);
            margin-bottom: 2rem;
            line-height: 1.8;
        }

        .btn-primary-hero {
            padding: 1rem 2rem;
            background: var(--secondary-color);
            color: white;
            border-radius: 10px;
            font-weight: 600;
            border: none;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .btn-primary-hero:hover {
            background: var(--primary-color);
            transform: translateY(-3px);
            box-shadow: 0 10px 25px rgba(59, 130, 246, 0.3);
        }

        .btn-outline-hero {
            padding: 1rem 2rem;
            border: 2px solid var(--secondary-color);
            color: var(--secondary-color);
            border-radius: 10px;
            font-weight: 600;
            background: transparent;
            font-size: 1.1rem;
            transition: all 0.3s ease;
        }

        .btn-outline-hero:hover {
            background: var(--secondary-color);
            color: white;
            transform: translateY(-3px);
        }

        .hero-image svg {
            width: 100%;
            height: auto;
            filter: drop-shadow(0 20px 40px rgba(0,0,0,0.1));
        }

        /* Stats Section */
        .stats-section {
            padding: 60px 0;
            background: var(--primary-color);
            color: white;
        }

        .stat-item {
            text-align: center;
        }

        .stat-number {
            font-size: 3rem;
            font-weight: 800;
            margin-bottom: 0.5rem;
        }

        .stat-label {
            font-size: 1rem;
            opacity: 0.9;
        }

        /* Features Section */
        .features-section {
            padding: 80px 0;
            background: var(--bg-light);
        }

        .section-title {
            text-align: center;
            margin-bottom: 4rem;
        }

        .section-title h2 {
            font-size: 2.5rem;
            font-weight: 800;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .section-title p {
            font-size: 1.2rem;
            color: var(--text-light);
        }

        .feature-card {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
            height: 100%;
        }

        .feature-card:hover {
            transform: translateY(-10px);
            box-shadow: 0 15px 40px rgba(0,0,0,0.1);
        }

        .feature-icon {
            width: 70px;
            height: 70px;
            background: linear-gradient(135deg, var(--secondary-color), var(--accent-color));
            border-radius: 15px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }

        .feature-icon i {
            font-size: 2rem;
            color: white;
        }

        .feature-card h4 {
            font-size: 1.3rem;
            font-weight: 700;
            color: var(--primary-color);
            margin-bottom: 1rem;
        }

        .feature-card p {
            color: var(--text-light);
            line-height: 1.8;
            margin: 0;
        }

        /* Process Section */
        .process-section {
            padding: 80px 0;
            background: white;
        }

        .process-step {
            background: var(--bg-light);
            padding: 2rem;
            border-radius: 15px;
            margin-bottom: 1.5rem;
            display: flex;
            align-items: start;
            gap: 1.5rem;
            transition: all 0.3s ease;
        }

        .process-step:hover {
            transform: translateX(10px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        .step-number {
            min-width: 50px;
            height: 50px;
            background: var(--secondary-color);
            color: white;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 1.5rem;
            font-weight: 700;
        }

        .process-step h5 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 0.5rem;
        }

        .process-step p {
            color: var(--text-light);
            margin: 0;
        }

        /* CTA Section */
        .cta-section {
            padding: 80px 0;
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            text-align: center;
            color: white;
        }

        .cta-section h2 {
            font-size: 2.5rem;
            font-weight: 800;
            margin-bottom: 1rem;
        }

        .cta-section p {
            font-size: 1.2rem;
            margin-bottom: 2rem;
            opacity: 0.95;
        }

        /* Footer */
        footer {
            background: var(--primary-color);
            color: white;
            padding: 60px 0 0;
        }

        .footer-title {
            font-weight: 700;
            margin-bottom: 1.5rem;
            font-size: 1.2rem;
        }

        .footer-links {
            list-style: none;
            padding: 0;
        }

        .footer-links li {
            margin-bottom: 0.8rem;
        }

        .footer-links a {
            color: rgba(255,255,255,0.7);
            text-decoration: none;
            transition: color 0.3s ease;
        }

        .footer-links a:hover {
            color: white;
        }

        .footer-bottom {
            margin-top: 3rem;
            padding: 1.5rem 0;
            border-top: 1px solid rgba(255,255,255,0.1);
            text-align: center;
        }

        /* Responsive */
        @media (max-width: 768px) {
            .hero-title {
                font-size: 2rem;
            }
            
            .hero-subtitle {
                font-size: 1rem;
            }
            
            .stat-number {
                font-size: 2rem;
            }
            
            .section-title h2 {
                font-size: 1.8rem;
            }
        }
    </style>
</head>
<body>
    <!-- Navbar -->
    <nav class="navbar navbar-expand-lg fixed-top">
        <div class="container">
            <a class="navbar-brand" href="#beranda">
                <i class="fas fa-balance-scale"></i>
                <span>SIM PTUN Magang</span>
            </a>
            <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
                <span class="navbar-toggler-icon"></span>
            </button>
            <div class="collapse navbar-collapse" id="navbarNav">
                <ul class="navbar-nav ms-auto align-items-center">
                    <li class="nav-item">
                        <a class="nav-link active" href="#beranda">Beranda</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#tentang">Tentang</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#fitur">Fitur</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#cara-daftar">Cara Daftar</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#faq">FAQ</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="#kontak">Kontak</a>
                    </li>
                    <li class="nav-item ms-3">
                        <a href="auth/login.php" class="btn btn-login">Masuk</a>
                    </li>
                    <li class="nav-item ms-2">
                        <a href="auth/register.php" class="btn btn-register">Daftar</a>
                    </li>
                </ul>
            </div>
        </div>
    </nav>

    <!-- Hero Section -->
    <section id="beranda" class="hero-section">
        <div class="container">
            <div class="row align-items-center">
                <div class="col-lg-6 hero-content" data-aos="fade-right">
                    <h1 class="hero-title">Sistem Informasi Magang PTUN Banjarmasin</h1>
                    <p class="hero-subtitle">Platform digital untuk pengelolaan program magang di Pengadilan Tata Usaha Negara Banjarmasin. Daftar, pantau progres, dan raih pengalaman berharga dengan mudah!</p>
                    <div class="d-flex gap-3 flex-wrap">
                        <a href="auth/register.php" class="btn btn-primary-hero hero-btn">
                            <i class="fas fa-rocket me-2"></i>Daftar Sekarang
                        </a>
                        <a href="#cara-daftar" class="btn btn-outline-hero hero-btn">
                            <i class="fas fa-info-circle me-2"></i>Pelajari Lebih Lanjut
                        </a>
                    </div>
                </div>
                <div class="col-lg-6 hero-image" data-aos="fade-left">
                    <svg viewBox="0 0 500 400" xmlns="http://www.w3.org/2000/svg">
                        <rect x="50" y="80" width="400" height="280" rx="15" fill="white" opacity="0.95"/>
                        <rect x="80" y="120" width="150" height="10" rx="5" fill="#3b82f6"/>
                        <rect x="80" y="150" width="200" height="10" rx="5" fill="#93c5fd"/>
                        <rect x="80" y="180" width="180" height="10" rx="5" fill="#dbeafe"/>
                        <circle cx="350" cy="200" r="60" fill="#1e3a8a"/>
                        <path d="M 330 200 L 345 215 L 370 185" stroke="white" stroke-width="6" fill="none" stroke-linecap="round" stroke-linejoin="round"/>
                        <rect x="80" y="250" width="340" height="80" rx="10" fill="#f0f9ff"/>
                        <circle cx="115" cy="290" r="20" fill="#3b82f6"/>
                        <path d="M 110 290 L 115 295 L 120 285" stroke="white" stroke-width="3" fill="none"/>
                    </svg>
                </div>
            </div>
        </div>
    </section>

    <!-- Stats Section -->
    <section class="stats-section">
        <div class="container">
            <div class="row">
                <div class="col-md-3 col-6 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="0">
                    <div class="stat-item">
                        <div class="stat-number">500+</div>
                        <div class="stat-label">Peserta Magang</div>
                    </div>
                </div>
                <div class="col-md-3 col-6 mb-4 mb-md-0" data-aos="fade-up" data-aos-delay="100">
                    <div class="stat-item">
                        <div class="stat-number">15</div>
                        <div class="stat-label">Divisi Tersedia</div>
                    </div>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="stat-item">
                        <div class="stat-number">98%</div>
                        <div class="stat-label">Tingkat Kepuasan</div>
                    </div>
                </div>
                <div class="col-md-3 col-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="stat-item">
                        <div class="stat-number">24/7</div>
                        <div class="stat-label">Akses Sistem</div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tentang Section -->
    <section id="tentang" class="features-section">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Tentang Program Magang</h2>
                <p>Mengenal lebih dekat program magang PTUN Banjarmasin</p>
            </div>
            <div class="row align-items-center">
                <div class="col-lg-6" data-aos="fade-right">
                    <h3 class="mb-4" style="color: var(--primary-color); font-weight: 700;">Program Magang Berkualitas</h3>
                    <p style="color: var(--text-light); line-height: 1.8; font-size: 1.1rem;">
                        Program magang di Pengadilan Tata Usaha Negara Banjarmasin dirancang untuk memberikan pengalaman praktis bagi mahasiswa dan fresh graduate dalam memahami sistem peradilan tata usaha negara di Indonesia.
                    </p>
                    <p style="color: var(--text-light); line-height: 1.8; font-size: 1.1rem;">
                        Dengan bimbingan dari praktisi hukum berpengalaman dan sistem digital yang terintegrasi, peserta magang akan mendapatkan pemahaman mendalam tentang proses administrasi peradilan, penelitian hukum, dan pengembangan teknologi informasi di lingkungan peradilan.
                    </p>
                </div>
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="row g-3">
                        <div class="col-6">
                            <div class="feature-card text-center">
                                <div class="feature-icon mx-auto">
                                    <i class="fas fa-graduation-cap"></i>
                                </div>
                                <h5 style="color: var(--primary-color);">Pembelajaran</h5>
                                <p>Pengalaman praktis langsung</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="feature-card text-center">
                                <div class="feature-icon mx-auto">
                                    <i class="fas fa-users"></i>
                                </div>
                                <h5 style="color: var(--primary-color);">Mentoring</h5>
                                <p>Bimbingan profesional</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="feature-card text-center">
                                <div class="feature-icon mx-auto">
                                    <i class="fas fa-laptop-code"></i>
                                </div>
                                <h5 style="color: var(--primary-color);">Teknologi</h5>
                                <p>Sistem digital modern</p>
                            </div>
                        </div>
                        <div class="col-6">
                            <div class="feature-card text-center">
                                <div class="feature-icon mx-auto">
                                    <i class="fas fa-certificate"></i>
                                </div>
                                <h5 style="color: var(--primary-color);">Sertifikasi</h5>
                                <p>Sertifikat resmi</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Features Section -->
    <section id="fitur" class="features-section" style="background: white;">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Fitur Unggulan</h2>
                <p>Kemudahan yang kami tawarkan untuk pengalaman magang yang optimal</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h4>Pendaftaran Online</h4>
                        <p>Daftar program magang kapan saja dan dimana saja dengan sistem pendaftaran online yang mudah dan cepat.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-clock"></i>
                        </div>
                        <h4>Absensi Digital</h4>
                        <p>Catat kehadiran dengan sistem check-in digital yang praktis dan terintegrasi langsung dengan database.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-book"></i>
                        </div>
                        <h4>Logbook Kegiatan</h4>
                        <p>Dokumentasikan aktivitas harian magang Anda dengan sistem logbook digital yang terstruktur dan mudah diakses.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-chart-line"></i>
                        </div>
                        <h4>Monitoring Progress</h4>
                        <p>Pantau perkembangan magang secara real-time dengan dashboard yang informatif dan user-friendly.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-star"></i>
                        </div>
                        <h4>Penilaian Digital</h4>
                        <p>Sistem penilaian transparan yang membantu Anda memahami progres dan area yang perlu ditingkatkan.</p>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="feature-icon">
                            <i class="fas fa-certificate"></i>
                        </div>
                        <h4>Sertifikat Digital</h4>
                        <p>Dapatkan sertifikat digital yang terverifikasi sebagai bukti penyelesaian program magang Anda.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Process Section -->
    <section id="cara-daftar" class="process-section">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Cara Mendaftar</h2>
                <p>Ikuti langkah mudah berikut untuk memulai program magang Anda</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="process-step" data-aos="fade-right" data-aos-delay="0">
                        <div class="step-number">1</div>
                        <div>
                            <h5><i class="fas fa-user-plus me-2"></i>Registrasi Akun</h5>
                            <p>Buat akun dengan mengisi data diri dan informasi pendidikan Anda</p>
                        </div>
                    </div>
                    <div class="process-step" data-aos="fade-right" data-aos-delay="100">
                        <div class="step-number">2</div>
                        <div>
                            <h5><i class="fas fa-upload me-2"></i>Upload Dokumen</h5>
                            <p>Lengkapi berkas pendaftaran (KTP, CV, Surat Pengantar, dll)</p>
                        </div>
                    </div>
                    <div class="process-step" data-aos="fade-right" data-aos-delay="200">
                        <div class="step-number">3</div>
                        <div>
                            <h5><i class="fas fa-search me-2"></i>Pilih Formasi</h5>
                            <p>Pilih divisi atau bidang yang sesuai dengan minat Anda</p>
                        </div>
                    </div>
                    <div class="process-step" data-aos="fade-right" data-aos-delay="300">
                        <div class="step-number">4</div>
                        <div>
                            <h5><i class="fas fa-check-circle me-2"></i>Verifikasi</h5>
                            <p>Tunggu proses verifikasi dari admin PTUN (3-5 hari kerja)</p>
                        </div>
                    </div>
                    <div class="process-step" data-aos="fade-right" data-aos-delay="400">
                        <div class="step-number">5</div>
                        <div>
                            <h5><i class="fas fa-rocket me-2"></i>Mulai Magang</h5>
                            <p>Terima surat penerimaan dan mulai program magang Anda!</p>
                        </div>
                    </div>
                </div>
            </div>
            <div class="text-center mt-4" data-aos="fade-up">
                <button class="btn btn-register btn-lg" onclick="showPanduanLengkap()">
                    <i class="fas fa-info-circle me-2"></i>Lihat Panduan Lengkap
                </button>
            </div>
        </div>
    </section>

    <!-- FAQ Section -->
    <section id="faq" class="features-section">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>FAQ - Pertanyaan Umum</h2>
                <p>Jawaban untuk pertanyaan yang sering diajukan</p>
            </div>
            <div class="row justify-content-center">
                <div class="col-lg-8">
                    <div class="accordion" id="faqAccordion">
                        <div class="accordion-item mb-3" style="border: none; border-radius: 10px; overflow: hidden;" data-aos="fade-up">
                            <h2 class="accordion-header">
                                <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1" style="background: white; color: var(--primary-color); font-weight: 600;">
                                    <i class="fas fa-question-circle me-2"></i> Berapa lama durasi program magang?
                                </button>
                            </h2>
                            <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#faqAccordion">
                                <div class="accordion-body" style="background: white;">
                                    Durasi program magang minimal 1 bulan dan maksimal 6 bulan, disesuaikan dengan kebutuhan institusi pendidikan peserta.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3" style="border: none; border-radius: 10px; overflow: hidden;" data-aos="fade-up" data-aos-delay="100">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2" style="background: white; color: var(--primary-color); font-weight: 600;">
                                    <i class="fas fa-question-circle me-2"></i> Apa saja persyaratan untuk mendaftar?
                                </button>
                            </h2>
                            <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body" style="background: white;">
                                    Mahasiswa aktif/fresh graduate, surat pengantar dari kampus, KTP, CV, pas foto, dan transkrip nilai. Semua dokumen diunggah dalam bentuk PDF.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3" style="border: none; border-radius: 10px; overflow: hidden;" data-aos="fade-up" data-aos-delay="200">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3" style="background: white; color: var(--primary-color); font-weight: 600;">
                                    <i class="fas fa-question-circle me-2"></i> Apakah ada biaya pendaftaran?
                                </button>
                            </h2>
                            <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body" style="background: white;">
                                    Tidak ada biaya pendaftaran. Program magang di PTUN Banjarmasin sepenuhnya gratis untuk semua peserta.
                                </div>
                            </div>
                        </div>
                        <div class="accordion-item mb-3" style="border: none; border-radius: 10px; overflow: hidden;" data-aos="fade-up" data-aos-delay="300">
                            <h2 class="accordion-header">
                                <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4" style="background: white; color: var(--primary-color); font-weight: 600;">
                                    <i class="fas fa-question-circle me-2"></i> Bagaimana sistem absensi kerja?
                                </button>
                            </h2>
                            <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#faqAccordion">
                                <div class="accordion-body" style="background: white;">
                                    Absensi dilakukan secara digital melalui sistem. Peserta wajib check-in saat datang dan check-out saat pulang setiap hari kerja.
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Testimonial Section -->
    <section class="features-section" style="background: white;">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Testimoni Peserta</h2>
                <p>Pengalaman berharga dari peserta magang kami</p>
            </div>
            <div class="row g-4">
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="feature-card">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-weight: 700; background: var(--secondary-color) !important;">
                                AS
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0" style="color: var(--primary-color);">Ahmad Santoso</h6>
                                <small class="text-muted">Mahasiswa Hukum ULM</small>
                            </div>
                        </div>
                        <p>"Pengalaman magang di PTUN Banjarmasin sangat berharga. Saya belajar banyak tentang praktik peradilan TUN dan mendapat bimbingan dari praktisi hukum yang berpengalaman."</p>
                        <div class="text-warning">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="feature-card">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-weight: 700; background: var(--secondary-color) !important;">
                                SP
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0" style="color: var(--primary-color);">Siti Pratiwi</h6>
                                <small class="text-muted">Mahasiswa Administrasi Negara</small>
                            </div>
                        </div>
                        <p>"Sistem magang online sangat memudahkan. Absensi digital, logbook, dan monitoring semua terintegrasi. Pembimbing juga sangat responsif dan membantu."</p>
                        <div class="text-warning">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
                <div class="col-md-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="feature-card">
                        <div class="d-flex align-items-center mb-3">
                            <div class="bg-primary text-white rounded-circle d-flex align-items-center justify-content-center" style="width: 50px; height: 50px; font-weight: 700; background: var(--secondary-color) !important;">
                                BW
                            </div>
                            <div class="ms-3">
                                <h6 class="mb-0" style="color: var(--primary-color);">Budi Wijaya</h6>
                                <small class="text-muted">Mahasiswa Teknik Informatika</small>
                            </div>
                        </div>
                        <p>"Magang di divisi IT memberi saya kesempatan untuk mengembangkan sistem e-Court. Pengalaman yang sangat berharga untuk karir saya di bidang teknologi."</p>
                        <div class="text-warning">
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                            <i class="fas fa-star"></i>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container" data-aos="zoom-in">
            <h2>Siap Memulai Perjalanan Magang Anda?</h2>
            <p>Bergabunglah dengan ratusan peserta magang lainnya dan raih pengalaman berharga di PTUN Banjarmasin</p>
            <a href="auth/register.php" class="btn btn-primary-hero hero-btn">
                <i class="fas fa-user-plus me-2"></i>Daftar Sekarang - Gratis!
            </a>
        </div>
    </section>

    <!-- Footer -->
    <footer id="kontak">
        <div class="container">
            <div class="row">
                <div class="col-lg-4 mb-4 mb-lg-0">
                    <h5 class="footer-title">
                        <i class="fas fa-balance-scale me-2"></i>SIM PTUN Magang
                    </h5>
                    <p class="text-white-50">Sistem Informasi Manajemen Magang untuk Pengadilan Tata Usaha Negara Banjarmasin yang memudahkan proses pendaftaran dan monitoring.</p>
                </div>
                <div class="col-lg-2 col-6 mb-4 mb-lg-0">
                    <h5 class="footer-title">Menu</h5>
                    <ul class="footer-links">
                        <li><a href="#beranda">Beranda</a></li>
                        <li><a href="#tentang">Tentang</a></li>
                        <li><a href="#fitur">Fitur</a></li>
                        <li><a href="#cara-daftar">Cara Daftar</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-6 mb-4 mb-lg-0">
                    <h5 class="footer-title">Layanan</h5>
                    <ul class="footer-links">
                        <li><a href="auth/register.php">Pendaftaran</a></li>
                        <li><a href="#faq">FAQ</a></li>
                        <li><a href="#kontak">Kontak</a></li>
                        <li><a href="auth/login.php">Login</a></li>
                    </ul>
                </div>
                <div class="col-lg-3">
                    <h5 class="footer-title">Kontak</h5>
                    <ul class="footer-links">
                        <li><i class="fas fa-map-marker-alt me-2"></i>Jl. Brigjend Hasan Basri No. 29, Banjarmasin</li>
                        <li><i class="fas fa-phone me-2"></i>(0511) 3305270</li>
                        <li><i class="fas fa-envelope me-2"></i>info@ptun-banjarmasin.go.id</li>
                        <li class="mt-3">
                            <a href="#" class="text-white-50 me-3"><i class="fab fa-facebook fa-lg"></i></a>
                            <a href="#" class="text-white-50 me-3"><i class="fab fa-instagram fa-lg"></i></a>
                            <a href="#" class="text-white-50"><i class="fab fa-twitter fa-lg"></i></a>
                        </li>
                    </ul>
                </div>
            </div>
            <div class="footer-bottom">
                <p>&copy; 2025 Pengadilan Tata Usaha Negara Banjarmasin. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- Bootstrap JS -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- AOS Animation -->
    <script src="https://unpkg.com/aos@2.3.1/dist/aos.js"></script>
    
    <script>
        // Initialize AOS
        AOS.init({
            duration: 800,
            once: true,
            offset: 100
        });

        // Smooth scroll for anchor links
        document.querySelectorAll('a[href^="#"]').forEach(anchor => {
            anchor.addEventListener('click', function (e) {
                e.preventDefault();
                const target = document.querySelector(this.getAttribute('href'));
                if (target) {
                    const offsetTop = target.offsetTop - 80;
                    window.scrollTo({
                        top: offsetTop,
                        behavior: 'smooth'
                    });
                }
            });
        });

        // Navbar background on scroll
        window.addEventListener('scroll', function() {
            const navbar = document.querySelector('.navbar');
            if (window.scrollY > 50) {
                navbar.style.boxShadow = '0 5px 20px rgba(0,0,0,0.1)';
            } else {
                navbar.style.boxShadow = '0 2px 10px rgba(0,0,0,0.1)';
            }
        });

        // Active nav link on scroll
        window.addEventListener('scroll', function() {
            const sections = document.querySelectorAll('section[id]');
            const navLinks = document.querySelectorAll('.nav-link');
            
            let current = '';
            sections.forEach(section => {
                const sectionTop = section.offsetTop;
                const sectionHeight = section.clientHeight;
                if (window.scrollY >= (sectionTop - 100)) {
                    current = section.getAttribute('id');
                }
            });

            navLinks.forEach(link => {
                link.classList.remove('active');
                if (link.getAttribute('href') === '#' + current) {
                    link.classList.add('active');
                }
            });
        });

        // Panduan Lengkap Modal Function
        function showPanduanLengkap() {
            const modalHTML = `
                <div class="modal fade" id="panduanModal" tabindex="-1" aria-hidden="true">
                    <div class="modal-dialog modal-lg modal-dialog-scrollable">
                        <div class="modal-content">
                            <div class="modal-header" style="background: linear-gradient(135deg, var(--primary-color), var(--secondary-color)); color: white;">
                                <h5 class="modal-title"><i class="fas fa-book me-2"></i>Panduan Lengkap Pendaftaran Magang</h5>
                                <button type="button" class="btn-close btn-close-white" data-bs-dismiss="modal" aria-label="Close"></button>
                            </div>
                            <div class="modal-body" style="padding: 2rem;">
                                <h5 style="color: var(--primary-color); font-weight: 700; margin-bottom: 1rem;">
                                    <i class="fas fa-clipboard-check me-2"></i>Persyaratan Dokumen
                                </h5>
                                <ul style="line-height: 2; color: var(--text-light);">
                                    <li><strong>KTP/Identitas Diri</strong> - Format PDF, maksimal 2MB</li>
                                    <li><strong>Surat Pengantar dari Kampus/Sekolah</strong> - Bermeterai dan ditandatangani</li>
                                    <li><strong>Curriculum Vitae (CV)</strong> - Terbaru dan lengkap</li>
                                    <li><strong>Pas Foto</strong> - Background merah, ukuran 4x6 cm</li>
                                    <li><strong>Transkrip Nilai</strong> - Terakhir dari institusi pendidikan</li>
                                    <li><strong>Proposal Magang</strong> (opsional) - Jika diperlukan oleh institusi</li>
                                </ul>

                                <hr style="margin: 2rem 0;">

                                <h5 style="color: var(--primary-color); font-weight: 700; margin-bottom: 1rem;">
                                    <i class="fas fa-list-ol me-2"></i>Langkah-Langkah Detail
                                </h5>
                                
                                <div style="margin-bottom: 1.5rem;">
                                    <h6 style="color: var(--secondary-color); font-weight: 600;">
                                        <span style="background: var(--secondary-color); color: white; border-radius: 50%; padding: 0.25rem 0.6rem; margin-right: 0.5rem;">1</span>
                                        Registrasi Akun
                                    </h6>
                                    <p style="margin-left: 2.5rem; color: var(--text-light);">
                                        Klik tombol "Daftar" di pojok kanan atas. Isi formulir dengan data lengkap: nama, email, nomor telepon, dan password. Pastikan email aktif untuk verifikasi.
                                    </p>
                                </div>

                                <div style="margin-bottom: 1.5rem;">
                                    <h6 style="color: var(--secondary-color); font-weight: 600;">
                                        <span style="background: var(--secondary-color); color: white; border-radius: 50%; padding: 0.25rem 0.6rem; margin-right: 0.5rem;">2</span>
                                        Verifikasi Email
                                    </h6>
                                    <p style="margin-left: 2.5rem; color: var(--text-light);">
                                        Cek inbox email Anda dan klik link verifikasi yang dikirimkan. Jika tidak menerima, cek folder spam/junk.
                                    </p>
                                </div>

                                <div style="margin-bottom: 1.5rem;">
                                    <h6 style="color: var(--secondary-color); font-weight: 600;">
                                        <span style="background: var(--secondary-color); color: white; border-radius: 50%; padding: 0.25rem 0.6rem; margin-right: 0.5rem;">3</span>
                                        Login & Lengkapi Profil
                                    </h6>
                                    <p style="margin-left: 2.5rem; color: var(--text-light);">
                                        Login ke sistem dan lengkapi data profil Anda: pendidikan, pengalaman, keahlian, dan informasi lainnya.
                                    </p>
                                </div>

                                <div style="margin-bottom: 1.5rem;">
                                    <h6 style="color: var(--secondary-color); font-weight: 600;">
                                        <span style="background: var(--secondary-color); color: white; border-radius: 50%; padding: 0.25rem 0.6rem; margin-right: 0.5rem;">4</span>
                                        Upload Dokumen
                                    </h6>
                                    <p style="margin-left: 2.5rem; color: var(--text-light);">
                                        Upload semua dokumen yang diperlukan. Pastikan file dalam format PDF dan ukuran tidak melebihi batas yang ditentukan.
                                    </p>
                                </div>

                                <div style="margin-bottom: 1.5rem;">
                                    <h6 style="color: var(--secondary-color); font-weight: 600;">
                                        <span style="background: var(--secondary-color); color: white; border-radius: 50%; padding: 0.25rem 0.6rem; margin-right: 0.5rem;">5</span>
                                        Pilih Formasi/Divisi
                                    </h6>
                                    <p style="margin-left: 2.5rem; color: var(--text-light);">
                                        Pilih divisi atau bidang yang sesuai dengan minat dan jurusan Anda. Baca deskripsi setiap formasi dengan teliti.
                                    </p>
                                </div>

                                <div style="margin-bottom: 1.5rem;">
                                    <h6 style="color: var(--secondary-color); font-weight: 600;">
                                        <span style="background: var(--secondary-color); color: white; border-radius: 50%; padding: 0.25rem 0.6rem; margin-right: 0.5rem;">6</span>
                                        Submit Pendaftaran
                                    </h6>
                                    <p style="margin-left: 2.5rem; color: var(--text-light);">
                                        Periksa kembali semua data dan dokumen. Klik "Submit" untuk mengirimkan pendaftaran Anda.
                                    </p>
                                </div>

                                <div style="margin-bottom: 1.5rem;">
                                    <h6 style="color: var(--secondary-color); font-weight: 600;">
                                        <span style="background: var(--secondary-color); color: white; border-radius: 50%; padding: 0.25rem 0.6rem; margin-right: 0.5rem;">7</span>
                                        Tunggu Verifikasi
                                    </h6>
                                    <p style="margin-left: 2.5rem; color: var(--text-light);">
                                        Tim admin akan memverifikasi dokumen Anda dalam 3-5 hari kerja. Anda akan menerima notifikasi via email.
                                    </p>
                                </div>

                                <div style="margin-bottom: 1.5rem;">
                                    <h6 style="color: var(--secondary-color); font-weight: 600;">
                                        <span style="background: var(--secondary-color); color: white; border-radius: 50%; padding: 0.25rem 0.6rem; margin-right: 0.5rem;">8</span>
                                        Terima Surat Penerimaan
                                    </h6>
                                    <p style="margin-left: 2.5rem; color: var(--text-light);">
                                        Jika diterima, Anda akan menerima surat penerimaan digital yang dapat diunduh melalui dashboard Anda.
                                    </p>
                                </div>

                                <hr style="margin: 2rem 0;">

                                <h5 style="color: var(--primary-color); font-weight: 700; margin-bottom: 1rem;">
                                    <i class="fas fa-exclamation-triangle me-2"></i>Catatan Penting
                                </h5>
                                <div style="background: #fff3cd; border-left: 4px solid #ffc107; padding: 1rem; border-radius: 5px; margin-bottom: 1rem;">
                                    <p style="margin: 0; color: #856404;"><strong>Perhatian:</strong> Pastikan semua informasi yang diisi adalah benar dan akurat. Data yang tidak valid akan menyebabkan penolakan.</p>
                                </div>
                                <div style="background: #d1ecf1; border-left: 4px solid #17a2b8; padding: 1rem; border-radius: 5px;">
                                    <p style="margin: 0; color: #0c5460;"><strong>Info:</strong> Untuk bantuan lebih lanjut, hubungi admin melalui email info@ptun-banjarmasin.go.id atau telepon (0511) 3305270</p>
                                </div>
                            </div>
                            <div class="modal-footer">
                                <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Tutup</button>
                                <a href="auth/register.php" class="btn btn-primary" style="background: var(--secondary-color); border: none;">
                                    <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
                                </a>
                            </div>
                        </div>
                    </div>
                </div>
            `;
            
            // Remove existing modal if any
            const existingModal = document.getElementById('panduanModal');
            if (existingModal) {
                existingModal.remove();
            }
            
            // Append modal to body
            document.body.insertAdjacentHTML('beforeend', modalHTML);
            
            // Show modal
            const modal = new bootstrap.Modal(document.getElementById('panduanModal'));
            modal.show();
            
            // Remove modal from DOM after it's hidden
            document.getElementById('panduanModal').addEventListener('hidden.bs.modal', function () {
                this.remove();
            });
        }
    </script>
</body>
</html>