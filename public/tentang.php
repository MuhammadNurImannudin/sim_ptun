<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Tentang PTUN Banjarmasin - SIM Magang</title>
    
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
        
        .content-section {
            padding: 60px 0;
        }
        
        .about-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            height: 100%;
            border-left: 4px solid var(--secondary-color);
        }
        
        .about-card h3 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1.5rem;
            font-size: 1.8rem;
        }
        
        .about-card h5 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 1.3rem;
            margin-top: 2rem;
        }
        
        .about-card p {
            color: var(--text-light);
            line-height: 1.8;
            margin-bottom: 1rem;
            text-align: justify;
        }
        
        .about-card ul {
            list-style: none;
            padding-left: 0;
        }
        
        .about-card ul li {
            padding: 0.5rem 0;
            color: var(--text-light);
            display: flex;
            align-items: start;
            gap: 0.8rem;
        }
        
        .about-card ul li i {
            color: var(--secondary-color);
            margin-top: 3px;
        }
        
        .icon-box {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }
        
        .icon-box i {
            font-size: 1.8rem;
            color: white;
        }
        
        .vision-mission {
            background: #f8fafc;
            padding: 60px 0;
        }
        
        .vm-card {
            background: white;
            padding: 2.5rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            height: 100%;
        }
        
        .vm-card h4 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1.5rem;
            font-size: 1.5rem;
        }
        
        .vm-card p {
            color: var(--text-dark);
            font-weight: 500;
            font-size: 1.1rem;
            line-height: 1.8;
            text-align: justify;
        }
        
        .vm-card ul {
            list-style: none;
            padding: 0;
        }
        
        .vm-card ul li {
            padding: 0.8rem 0;
            color: var(--text-light);
            line-height: 1.6;
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: start;
            gap: 0.8rem;
        }
        
        .vm-card ul li:last-child {
            border-bottom: none;
        }
        
        .vm-card ul li i {
            color: var(--secondary-color);
            margin-top: 3px;
            flex-shrink: 0;
        }
        
        .program-section {
            padding: 60px 0;
        }
        
        .program-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            transition: all 0.3s;
            height: 100%;
        }
        
        .program-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.15);
        }
        
        .program-card h5 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 1.3rem;
        }
        
        .program-card p {
            color: var(--text-light);
            line-height: 1.7;
            text-align: justify;
        }
        
        .benefit-item {
            background: white;
            padding: 1.5rem;
            border-radius: 12px;
            box-shadow: 0 3px 15px rgba(0,0,0,0.05);
            margin-bottom: 1rem;
            display: flex;
            align-items: start;
            gap: 1rem;
            transition: all 0.3s;
        }
        
        .benefit-item:hover {
            transform: translateX(5px);
            box-shadow: 0 5px 20px rgba(59, 130, 246, 0.1);
        }
        
        .benefit-icon {
            width: 45px;
            height: 45px;
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .benefit-icon i {
            color: white;
            font-size: 1.2rem;
        }
        
        .benefit-text h6 {
            color: var(--primary-color);
            font-weight: 600;
            margin-bottom: 0.3rem;
            font-size: 1rem;
        }
        
        .benefit-text p {
            color: var(--text-light);
            margin-bottom: 0;
            font-size: 0.9rem;
            line-height: 1.5;
        }
        
        .info-item {
            margin-bottom: 1rem;
            padding: 0.8rem;
            background: #f8fafc;
            border-radius: 8px;
            display: flex;
            align-items: start;
            gap: 0.8rem;
        }
        
        .info-item i {
            color: var(--secondary-color);
            margin-top: 2px;
        }
        
        .info-item strong {
            color: var(--primary-color);
            display: block;
            margin-bottom: 0.2rem;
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
                        <a class="nav-link active" href="tentang.php">Tentang</a>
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
        </div>
    </nav>

    <!-- Page Header -->
    <section class="page-header">
        <div class="container">
            <nav aria-label="breadcrumb">
                <ol class="breadcrumb">
                    <li class="breadcrumb-item"><a href="../index.php">Beranda</a></li>
                    <li class="breadcrumb-item active">Tentang PTUN</li>
                </ol>
            </nav>
            <h1 data-aos="fade-up">Tentang PTUN Banjarmasin</h1>
            <p data-aos="fade-up" data-aos-delay="100">Mengenal lebih dekat Pengadilan Tata Usaha Negara Banjarmasin</p>
        </div>
    </section>

    <!-- About Section -->
    <section class="content-section">
        <div class="container">
            <div class="row g-4">
                <div class="col-lg-8" data-aos="fade-right">
                    <div class="about-card">
                        <div class="icon-box">
                            <i class="fas fa-landmark"></i>
                        </div>
                        <h3>Sejarah & Profil PTUN Banjarmasin</h3>
                        <p>Pengadilan Tata Usaha Negara Banjarmasin merupakan salah satu pelaksana kekuasaan kehakiman yang berkedudukan di ibu kota provinsi sebagai Pengadilan Tingkat Pertama. PTUN Banjarmasin dibentuk berdasarkan Undang-Undang Nomor 5 Tahun 1986 tentang Peradilan Tata Usaha Negara.</p>
                        
                        <p>Wilayah hukum PTUN Banjarmasin meliputi seluruh Provinsi Kalimantan Selatan, yang terdiri dari 13 Kabupaten dan Kota. PTUN Banjarmasin berwenang memeriksa, memutus, dan menyelesaikan sengketa Tata Usaha Negara di tingkat pertama.</p>
                        
                        <p>Sebagai institusi penegak hukum, PTUN Banjarmasin berkomitmen untuk memberikan pelayanan hukum yang berkualitas, transparan, dan akuntabel kepada masyarakat. Kami juga membuka kesempatan bagi mahasiswa dan pelajar untuk melakukan program magang guna mendapatkan pengalaman praktis di bidang hukum administrasi negara.</p>
                        
                        <h5>Tugas & Kewenangan</h5>
                        <p>PTUN Banjarmasin memiliki tugas pokok dan kewenangan sebagai berikut:</p>
                        <ul>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Memeriksa, memutus, dan menyelesaikan sengketa Tata Usaha Negara</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Memberikan pelayanan peradilan yang adil dan berkualitas</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Melaksanakan fungsi pengawasan internal</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Memberikan penyuluhan hukum kepada masyarakat</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Melakukan pembinaan dan pengembangan SDM aparatur</span>
                            </li>
                        </ul>
                    </div>
                </div>
                
                <div class="col-lg-4" data-aos="fade-left">
                    <div class="about-card mb-4">
                        <div class="icon-box">
                            <i class="fas fa-map-marker-alt"></i>
                        </div>
                        <h3>Informasi Kontak</h3>
                        
                        <div class="info-item">
                            <i class="fas fa-map-marker-alt"></i>
                            <div>
                                <strong>Alamat:</strong>
                                <span>Jl. Brigjend Hasan Basri No. 29, Pangeran, Kec. Banjarmasin Utara, Kota Banjarmasin, Kalimantan Selatan 70124</span>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <i class="fas fa-phone"></i>
                            <div>
                                <strong>Telepon:</strong>
                                <span>(0511) 3305270</span>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <i class="fas fa-envelope"></i>
                            <div>
                                <strong>Email:</strong>
                                <span>info@ptun-banjarmasin.go.id</span>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <i class="fas fa-globe"></i>
                            <div>
                                <strong>Website:</strong>
                                <span>www.ptun-banjarmasin.go.id</span>
                            </div>
                        </div>
                        
                        <div class="info-item">
                            <i class="fas fa-clock"></i>
                            <div>
                                <strong>Jam Pelayanan:</strong>
                                <span>Senin - Jumat: 08:00 - 16:00 WITA<br>Istirahat: 12:00 - 13:00 WITA</span>
                            </div>
                        </div>
                    </div>
                    
                    <div class="about-card">
                        <div class="icon-box">
                            <i class="fas fa-building"></i>
                        </div>
                        <h3>Wilayah Hukum</h3>
                        <p><strong style="color: var(--primary-color);">Provinsi Kalimantan Selatan</strong></p>
                        <p style="margin-bottom: 0.5rem;">Meliputi 13 Kabupaten/Kota:</p>
                        <ul style="font-size: 0.9rem;">
                            <li><i class="fas fa-map-pin"></i> <span>Kota Banjarmasin</span></li>
                            <li><i class="fas fa-map-pin"></i> <span>Kota Banjarbaru</span></li>
                            <li><i class="fas fa-map-pin"></i> <span>Kab. Banjar</span></li>
                            <li><i class="fas fa-map-pin"></i> <span>Kab. Barito Kuala</span></li>
                            <li><i class="fas fa-map-pin"></i> <span>Kab. Tanah Laut</span></li>
                            <li><i class="fas fa-map-pin"></i> <span>Kab. Tapin</span></li>
                            <li><i class="fas fa-map-pin"></i> <span>Kab. Hulu Sungai Selatan</span></li>
                            <li><i class="fas fa-map-pin"></i> <span>Kab. Hulu Sungai Tengah</span></li>
                            <li><i class="fas fa-map-pin"></i> <span>Kab. Hulu Sungai Utara</span></li>
                            <li><i class="fas fa-map-pin"></i> <span>Kab. Tabalong</span></li>
                            <li><i class="fas fa-map-pin"></i> <span>Kab. Tanah Bumbu</span></li>
                            <li><i class="fas fa-map-pin"></i> <span>Kab. Balangan</span></li>
                            <li><i class="fas fa-map-pin"></i> <span>Kab. Kotabaru</span></li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Vision Mission Section -->
    <section class="vision-mission">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Visi & Misi</h2>
                <p>Komitmen kami dalam mewujudkan peradilan yang berkualitas</p>
            </div>
            
            <div class="row g-4">
                <div class="col-lg-6" data-aos="fade-right">
                    <div class="vm-card">
                        <div class="icon-box mb-3">
                            <i class="fas fa-eye"></i>
                        </div>
                        <h4>Visi PTUN Banjarmasin</h4>
                        <p>"Terwujudnya Pengadilan Tata Usaha Negara Banjarmasin yang Agung dalam mewujudkan badan peradilan Indonesia yang modern dan terpercaya"</p>
                    </div>
                </div>
                
                <div class="col-lg-6" data-aos="fade-left">
                    <div class="vm-card">
                        <div class="icon-box mb-3">
                            <i class="fas fa-bullseye"></i>
                        </div>
                        <h4>Misi PTUN Banjarmasin</h4>
                        <ul>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Menjaga kemandirian dan kebebasan hakim dalam memeriksa dan memutus perkara</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Memberikan pelayanan hukum yang berkeadilan kepada pencari keadilan</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Meningkatkan kualitas kepemimpinan Pengadilan</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Meningkatkan kredibilitas dan transparansi Pengadilan</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Melaksanakan reformasi birokrasi secara berkelanjutan</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Program Magang Section -->
    <section class="program-section">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Program Magang PTUN Banjarmasin</h2>
                <p>Kesempatan berharga untuk mengembangkan kompetensi di bidang hukum administrasi negara</p>
            </div>
            
            <div class="row g-4 mb-5">
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="0">
                    <div class="program-card">
                        <div class="icon-box mb-3">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h5>Magang Akademik</h5>
                        <p>Program magang untuk mahasiswa yang ingin menyelesaikan tugas akhir, skripsi, atau memenuhi kewajiban akademik lainnya dengan bimbingan profesional.</p>
                    </div>
                </div>
                
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="100">
                    <div class="program-card">
                        <div class="icon-box mb-3">
                            <i class="fas fa-briefcase"></i>
                        </div>
                        <h5>Magang Profesi</h5>
                        <p>Program magang untuk mendapatkan pengalaman kerja praktis di lingkungan peradilan tata usaha negara dan memahami sistem kerja instansi pemerintah.</p>
                    </div>
                </div>
                
                <div class="col-lg-4" data-aos="fade-up" data-aos-delay="200">
                    <div class="program-card">
                        <div class="icon-box mb-3">
                            <i class="fas fa-search"></i>
                        </div>
                        <h5>Magang Penelitian</h5>
                        <p>Program magang khusus bagi mahasiswa yang sedang melakukan penelitian terkait hukum administrasi negara dengan akses data dan narasumber kompeten.</p>
                    </div>
                </div>
            </div>
            
            <div class="row">
                <div class="col-lg-12" data-aos="fade-up">
                    <div class="about-card">
                        <h3>Manfaat Program Magang</h3>
                        <div class="row g-3">
                            <div class="col-md-6">
                                <div class="benefit-item">
                                    <div class="benefit-icon">
                                        <i class="fas fa-book-open"></i>
                                    </div>
                                    <div class="benefit-text">
                                        <h6>Pengalaman Praktis</h6>
                                        <p>Mendapatkan pengalaman langsung dalam praktik peradilan TUN</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="benefit-item">
                                    <div class="benefit-icon">
                                        <i class="fas fa-users"></i>
                                    </div>
                                    <div class="benefit-text">
                                        <h6>Networking Profesional</h6>
                                        <p>Membangun relasi dengan hakim, panitera, dan aparatur peradilan</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="benefit-item">
                                    <div class="benefit-icon">
                                        <i class="fas fa-certificate"></i>
                                    </div>
                                    <div class="benefit-text">
                                        <h6>Sertifikat Resmi</h6>
                                        <p>Mendapatkan sertifikat magang dari PTUN Banjarmasin</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="benefit-item">
                                    <div class="benefit-icon">
                                        <i class="fas fa-chart-line"></i>
                                    </div>
                                    <div class="benefit-text">
                                        <h6>Pengembangan Kompetensi</h6>
                                        <p>Meningkatkan kemampuan di bidang hukum administrasi negara</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="benefit-item">
                                    <div class="benefit-icon">
                                        <i class="fas fa-user-tie"></i>
                                    </div>
                                    <div class="benefit-text">
                                        <h6>Bimbingan Profesional</h6>
                                        <p>Dibimbing oleh praktisi hukum yang berpengalaman</p>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-6">
                                <div class="benefit-item">
                                    <div class="benefit-icon">
                                        <i class="fas fa-file-alt"></i>
                                    </div>
                                    <div class="benefit-text">
                                        <h6>Akses Dokumentasi</h6>
                                        <p>Akses ke dokumen dan arsip untuk keperluan penelitian</p>
                                    </div>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container" data-aos="zoom-in">
            <h2>Tertarik Magang di PTUN Banjarmasin?</h2>
            <p>Daftar sekarang dan jadilah bagian dari pengalaman berharga di lingkungan peradilan</p>
            <a href="../auth/register.php" class="btn btn-primary-hero hero-btn">
                <i class="fas fa-user-plus me-2"></i>Daftar Program Magang
            </a>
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
                    <p class="text-white-50">Sistem Informasi Manajemen Magang untuk Pengadilan Tata Usaha Negara Banjarmasin yang memudahkan proses pendaftaran dan monitoring.</p>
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
</body>
</html>