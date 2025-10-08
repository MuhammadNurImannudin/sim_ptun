<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Formasi Magang - SIM PTUN Banjarmasin</title>
    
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
        
        .formasi-section {
            padding: 60px 0;
        }
        
        .filter-tabs {
            display: flex;
            gap: 1rem;
            margin-bottom: 3rem;
            flex-wrap: wrap;
            justify-content: center;
        }
        
        .filter-btn {
            padding: 0.8rem 2rem;
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 25px;
            color: var(--text-dark);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .filter-btn:hover,
        .filter-btn.active {
            background: var(--secondary-color);
            color: white;
            border-color: var(--secondary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
        }
        
        .formasi-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
            transition: all 0.3s;
            border-left: 5px solid var(--secondary-color);
        }
        
        .formasi-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.15);
        }
        
        .formasi-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1.5rem;
            gap: 1rem;
        }
        
        .formasi-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .formasi-icon i {
            font-size: 1.8rem;
            color: white;
        }
        
        .formasi-title h4 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 0.5rem;
            font-size: 1.5rem;
        }
        
        .formasi-badge {
            display: inline-block;
            padding: 0.3rem 0.8rem;
            background: #f0f9ff;
            color: var(--secondary-color);
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .formasi-meta {
            display: flex;
            gap: 2rem;
            margin-bottom: 1.5rem;
            flex-wrap: wrap;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-light);
        }
        
        .meta-item i {
            color: var(--secondary-color);
        }
        
        .formasi-description {
            color: var(--text-light);
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }
        
        .requirement-list {
            background: #f8fafc;
            padding: 1.5rem;
            border-radius: 10px;
            margin-bottom: 1.5rem;
        }
        
        .requirement-list h6 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .requirement-list ul {
            margin: 0;
            padding-left: 1.5rem;
        }
        
        .requirement-list li {
            color: var(--text-light);
            margin-bottom: 0.5rem;
        }
        
        .formasi-footer {
            display: flex;
            justify-content: space-between;
            align-items: center;
            padding-top: 1rem;
            border-top: 1px solid #e5e7eb;
        }
        
        .quota-info {
            display: flex;
            align-items: center;
            gap: 1rem;
        }
        
        .quota-badge {
            padding: 0.5rem 1rem;
            background: #dcfce7;
            color: #166534;
            border-radius: 8px;
            font-weight: 600;
        }
        
        .quota-badge.limited {
            background: #fef3c7;
            color: #854d0e;
        }
        
        .quota-badge.full {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .apply-btn {
            padding: 0.7rem 2rem;
            background: var(--secondary-color);
            color: white;
            border: none;
            border-radius: 25px;
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
        }
        
        .apply-btn:hover {
            background: var(--primary-color);
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(59, 130, 246, 0.3);
        }
        
        .apply-btn:disabled {
            background: #d1d5db;
            cursor: not-allowed;
            transform: none;
        }
        
        .info-box {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            border-radius: 15px;
            padding: 2.5rem;
            color: white;
            margin-top: 3rem;
        }
        
        .info-box h4 {
            font-weight: 700;
            margin-bottom: 1.5rem;
        }
        
        .info-items {
            display: grid;
            grid-template-columns: repeat(auto-fit, minmax(250px, 1fr));
            gap: 1.5rem;
        }
        
        .info-item {
            display: flex;
            align-items: start;
            gap: 1rem;
        }
        
        .info-icon {
            width: 40px;
            height: 40px;
            background: rgba(255, 255, 255, 0.2);
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
            flex-shrink: 0;
        }
        
        .info-text h6 {
            font-weight: 600;
            margin-bottom: 0.3rem;
        }
        
        .info-text p {
            margin: 0;
            opacity: 0.9;
            font-size: 0.9rem;
        }
        
        @media (max-width: 768px) {
            .formasi-header {
                flex-direction: column;
            }
            
            .formasi-footer {
                flex-direction: column;
                gap: 1rem;
                align-items: stretch;
            }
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
                    <li class="breadcrumb-item active">Formasi Magang</li>
                </ol>
            </nav>
            <h1 data-aos="fade-up">Formasi Magang Tersedia</h1>
            <p data-aos="fade-up" data-aos-delay="100">Pilih divisi yang sesuai dengan minat dan keahlian Anda</p>
        </div>
    </section>

    <!-- Formasi Section -->
    <section class="formasi-section">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Daftar Formasi</h2>
                <p>Berbagai pilihan divisi untuk pengalaman magang yang optimal</p>
            </div>

            <!-- Filter Tabs -->
            <div class="filter-tabs" data-aos="fade-up">
                <button class="filter-btn active" data-filter="all">Semua Formasi</button>
                <button class="filter-btn" data-filter="administrasi">Administrasi</button>
                <button class="filter-btn" data-filter="hukum">Hukum</button>
                <button class="filter-btn" data-filter="teknologi">Teknologi</button>
                <button class="filter-btn" data-filter="lainnya">Lainnya</button>
            </div>

            <!-- Formasi Cards -->
            <div class="row">
                <!-- Formasi 1: Kepaniteraan -->
                <div class="col-12" data-aos="fade-up" data-aos-delay="0">
                    <div class="formasi-card" data-category="administrasi">
                        <div class="formasi-header">
                            <div class="d-flex gap-3 flex-grow-1">
                                <div class="formasi-icon">
                                    <i class="fas fa-gavel"></i>
                                </div>
                                <div class="formasi-title flex-grow-1">
                                    <h4>Kepaniteraan</h4>
                                    <span class="formasi-badge">Administrasi Peradilan</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="formasi-meta">
                            <div class="meta-item">
                                <i class="fas fa-users"></i>
                                <span><strong>Kuota:</strong> 5 orang</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-calendar"></i>
                                <span><strong>Durasi:</strong> 1-6 bulan</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-graduation-cap"></i>
                                <span><strong>Minimal:</strong> Semester 5</span>
                            </div>
                        </div>
                        
                        <p class="formasi-description">
                            Peserta magang akan belajar tentang administrasi perkara, pengelolaan berkas persidangan, pembuatan berita acara, dan mengikuti proses persidangan di Pengadilan Tata Usaha Negara. Cocok untuk mahasiswa jurusan Hukum dan Administrasi Negara.
                        </p>
                        
                        <div class="requirement-list">
                            <h6><i class="fas fa-check-circle me-2"></i>Kualifikasi yang Dibutuhkan:</h6>
                            <ul>
                                <li>Mahasiswa aktif Jurusan Hukum, Administrasi Negara, atau Ilmu Pemerintahan</li>
                                <li>Memiliki pemahaman dasar tentang hukum administrasi negara</li>
                                <li>Mampu mengoperasikan Microsoft Office (Word, Excel)</li>
                                <li>Teliti, rapi, dan memiliki kemampuan dokumentasi yang baik</li>
                                <li>Bersedia mengikuti prosedur dan tata tertib persidangan</li>
                            </ul>
                        </div>
                        
                        <div class="formasi-footer">
                            <div class="quota-info">
                                <span class="quota-badge">Kuota Tersedia</span>
                                <span class="text-muted small">3 dari 5 slot tersisa</span>
                            </div>
                            <a href="../auth/register.php" class="apply-btn">
                                <i class="fas fa-paper-plane me-2"></i>Daftar Sekarang
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Formasi 2: IT & Sistem Informasi -->
                <div class="col-12" data-aos="fade-up" data-aos-delay="100">
                    <div class="formasi-card" data-category="teknologi">
                        <div class="formasi-header">
                            <div class="d-flex gap-3 flex-grow-1">
                                <div class="formasi-icon">
                                    <i class="fas fa-laptop-code"></i>
                                </div>
                                <div class="formasi-title flex-grow-1">
                                    <h4>IT & Sistem Informasi</h4>
                                    <span class="formasi-badge">Teknologi Informasi</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="formasi-meta">
                            <div class="meta-item">
                                <i class="fas fa-users"></i>
                                <span><strong>Kuota:</strong> 3 orang</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-calendar"></i>
                                <span><strong>Durasi:</strong> 2-6 bulan</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-graduation-cap"></i>
                                <span><strong>Minimal:</strong> Semester 5</span>
                            </div>
                        </div>
                        
                        <p class="formasi-description">
                            Terlibat dalam pengembangan dan pemeliharaan sistem informasi PTUN, troubleshooting hardware/software, maintenance website, dan digitalisasi dokumen peradilan. Kesempatan untuk belajar tentang sistem e-Court dan aplikasi peradilan lainnya.
                        </p>
                        
                        <div class="requirement-list">
                            <h6><i class="fas fa-check-circle me-2"></i>Kualifikasi yang Dibutuhkan:</h6>
                            <ul>
                                <li>Mahasiswa Teknik Informatika, Sistem Informasi, atau jurusan IT terkait</li>
                                <li>Menguasai bahasa pemrograman (PHP, JavaScript, atau Python)</li>
                                <li>Memahami database MySQL/PostgreSQL</li>
                                <li>Familiar dengan HTML, CSS, dan framework web</li>
                                <li>Mampu melakukan troubleshooting hardware dan software</li>
                            </ul>
                        </div>
                        
                        <div class="formasi-footer">
                            <div class="quota-info">
                                <span class="quota-badge limited">Kuota Terbatas</span>
                                <span class="text-muted small">1 dari 3 slot tersisa</span>
                            </div>
                            <a href="../auth/register.php" class="apply-btn">
                                <i class="fas fa-paper-plane me-2"></i>Daftar Sekarang
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Formasi 3: Hukum & Perundangan -->
                <div class="col-12" data-aos="fade-up" data-aos-delay="200">
                    <div class="formasi-card" data-category="hukum">
                        <div class="formasi-header">
                            <div class="d-flex gap-3 flex-grow-1">
                                <div class="formasi-icon">
                                    <i class="fas fa-balance-scale"></i>
                                </div>
                                <div class="formasi-title flex-grow-1">
                                    <h4>Hukum & Perundangan</h4>
                                    <span class="formasi-badge">Penelitian Hukum</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="formasi-meta">
                            <div class="meta-item">
                                <i class="fas fa-users"></i>
                                <span><strong>Kuota:</strong> 4 orang</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-calendar"></i>
                                <span><strong>Durasi:</strong> 2-6 bulan</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-graduation-cap"></i>
                                <span><strong>Minimal:</strong> Semester 6</span>
                            </div>
                        </div>
                        
                        <p class="formasi-description">
                            Melakukan penelitian hukum, analisis putusan pengadilan, review peraturan perundang-undangan, dan membantu penyusunan dokumen legal. Ideal untuk mahasiswa yang sedang menyusun skripsi terkait hukum tata usaha negara.
                        </p>
                        
                        <div class="requirement-list">
                            <h6><i class="fas fa-check-circle me-2"></i>Kualifikasi yang Dibutuhkan:</h6>
                            <ul>
                                <li>Mahasiswa Fakultas Hukum minimal semester 6</li>
                                <li>Memiliki pemahaman kuat tentang hukum administrasi negara</li>
                                <li>Mampu melakukan legal research dan analisis putusan</li>
                                <li>Kemampuan menulis ilmiah yang baik</li>
                                <li>IPK minimal 3.00</li>
                            </ul>
                        </div>
                        
                        <div class="formasi-footer">
                            <div class="quota-info">
                                <span class="quota-badge">Kuota Tersedia</span>
                                <span class="text-muted small">4 dari 4 slot tersisa</span>
                            </div>
                            <a href="../auth/register.php" class="apply-btn">
                                <i class="fas fa-paper-plane me-2"></i>Daftar Sekarang
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Formasi 4: Humas & Publikasi -->
                <div class="col-12" data-aos="fade-up" data-aos-delay="300">
                    <div class="formasi-card" data-category="lainnya">
                        <div class="formasi-header">
                            <div class="d-flex gap-3 flex-grow-1">
                                <div class="formasi-icon">
                                    <i class="fas fa-bullhorn"></i>
                                </div>
                                <div class="formasi-title flex-grow-1">
                                    <h4>Humas & Publikasi</h4>
                                    <span class="formasi-badge">Komunikasi & Media</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="formasi-meta">
                            <div class="meta-item">
                                <i class="fas fa-users"></i>
                                <span><strong>Kuota:</strong> 2 orang</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-calendar"></i>
                                <span><strong>Durasi:</strong> 1-4 bulan</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-graduation-cap"></i>
                                <span><strong>Minimal:</strong> Semester 4</span>
                            </div>
                        </div>
                        
                        <p class="formasi-description">
                            Mengelola media sosial PTUN, membuat konten publikasi, dokumentasi kegiatan, dan membantu hubungan dengan media massa. Peluang untuk belajar public relations di instansi pemerintah.
                        </p>
                        
                        <div class="requirement-list">
                            <h6><i class="fas fa-check-circle me-2"></i>Kualifikasi yang Dibutuhkan:</h6>
                            <ul>
                                <li>Mahasiswa Ilmu Komunikasi, Public Relations, atau Jurnalistik</li>
                                <li>Kreatif dalam membuat konten digital</li>
                                <li>Menguasai desain grafis (Canva, Photoshop, atau sejenisnya)</li>
                                <li>Familiar dengan social media management</li>
                                <li>Memiliki kemampuan fotografi dan videografi (nilai plus)</li>
                            </ul>
                        </div>
                        
                        <div class="formasi-footer">
                            <div class="quota-info">
                                <span class="quota-badge">Kuota Tersedia</span>
                                <span class="text-muted small">2 dari 2 slot tersisa</span>
                            </div>
                            <a href="../auth/register.php" class="apply-btn">
                                <i class="fas fa-paper-plane me-2"></i>Daftar Sekarang
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Formasi 5: Kesekretariatan -->
                <div class="col-12" data-aos="fade-up" data-aos-delay="400">
                    <div class="formasi-card" data-category="administrasi">
                        <div class="formasi-header">
                            <div class="d-flex gap-3 flex-grow-1">
                                <div class="formasi-icon">
                                    <i class="fas fa-file-alt"></i>
                                </div>
                                <div class="formasi-title flex-grow-1">
                                    <h4>Kesekretariatan</h4>
                                    <span class="formasi-badge">Administrasi Umum</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="formasi-meta">
                            <div class="meta-item">
                                <i class="fas fa-users"></i>
                                <span><strong>Kuota:</strong> 4 orang</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-calendar"></i>
                                <span><strong>Durasi:</strong> 1-6 bulan</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-graduation-cap"></i>
                                <span><strong>Minimal:</strong> Semester 4</span>
                            </div>
                        </div>
                        
                        <p class="formasi-description">
                            Membantu kegiatan administrasi umum, pengelolaan surat menyurat, pengarsipan dokumen, dan koordinasi kegiatan kantor. Cocok untuk mahasiswa yang ingin belajar manajemen perkantoran di instansi pemerintah.
                        </p>
                        
                        <div class="requirement-list">
                            <h6><i class="fas fa-check-circle me-2"></i>Kualifikasi yang Dibutuhkan:</h6>
                            <ul>
                                <li>Mahasiswa Administrasi Perkantoran, Manajemen, atau jurusan terkait</li>
                                <li>Menguasai Microsoft Office (Word, Excel, PowerPoint)</li>
                                <li>Teliti dan terorganisir dengan baik</li>
                                <li>Memiliki kemampuan komunikasi yang baik</li>
                                <li>Mampu bekerja dalam tim</li>
                            </ul>
                        </div>
                        
                        <div class="formasi-footer">
                            <div class="quota-info">
                                <span class="quota-badge">Kuota Tersedia</span>
                                <span class="text-muted small">4 dari 4 slot tersisa</span>
                            </div>
                            <a href="../auth/register.php" class="apply-btn">
                                <i class="fas fa-paper-plane me-2"></i>Daftar Sekarang
                            </a>
                        </div>
                    </div>
                </div>

                <!-- Formasi 6: Perpustakaan -->
                <div class="col-12" data-aos="fade-up" data-aos-delay="500">
                    <div class="formasi-card" data-category="lainnya">
                        <div class="formasi-header">
                            <div class="d-flex gap-3 flex-grow-1">
                                <div class="formasi-icon">
                                    <i class="fas fa-book"></i>
                                </div>
                                <div class="formasi-title flex-grow-1">
                                    <h4>Perpustakaan & Arsip</h4>
                                    <span class="formasi-badge">Dokumentasi</span>
                                </div>
                            </div>
                        </div>
                        
                        <div class="formasi-meta">
                            <div class="meta-item">
                                <i class="fas fa-users"></i>
                                <span><strong>Kuota:</strong> 2 orang</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-calendar"></i>
                                <span><strong>Durasi:</strong> 1-4 bulan</span>
                            </div>
                            <div class="meta-item">
                                <i class="fas fa-graduation-cap"></i>
                                <span><strong>Minimal:</strong> Semester 3</span>
                            </div>
                        </div>
                        
                        <p class="formasi-description">
                            Mengelola koleksi perpustakaan hukum, digitalisasi dokumen, pengarsipan putusan pengadilan, dan membantu pencarian referensi hukum. Ideal untuk mahasiswa yang tertarik dengan manajemen informasi dan dokumentasi.
                        </p>
                        
                        <div class="requirement-list">
                            <h6><i class="fas fa-check-circle me-2"></i>Kualifikasi yang Dibutuhkan:</h6>
                            <ul>
                                <li>Mahasiswa Ilmu Perpustakaan, Arsip, atau jurusan terkait</li>
                                <li>Teliti dan detail oriented</li>
                                <li>Mampu mengoperasikan komputer dengan baik</li>
                                <li>Memiliki minat terhadap pengelolaan informasi</li>
                                <li>Mampu bekerja secara mandiri</li>
                            </ul>
                        </div>
                        
                        <div class="formasi-footer">
                            <div class="quota-info">
                                <span class="quota-badge">Kuota Tersedia</span>
                                <span class="text-muted small">2 dari 2 slot tersisa</span>
                            </div>
                            <a href="../auth/register.php" class="apply-btn">
                                <i class="fas fa-paper-plane me-2"></i>Daftar Sekarang
                            </a>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Info Box -->
            <div class="info-box" data-aos="zoom-in">
                <h4><i class="fas fa-info-circle me-2"></i>Informasi Penting</h4>
                <div class="info-items">
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-calendar-check"></i>
                        </div>
                        <div class="info-text">
                            <h6>Periode Pendaftaran</h6>
                            <p>Dibuka setiap awal bulan untuk periode magang bulan berikutnya</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-users"></i>
                        </div>
                        <div class="info-text">
                            <h6>Kuota Terbatas</h6>
                            <p>Setiap formasi memiliki kuota tertentu. Daftar segera!</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <div class="info-text">
                            <h6>Seleksi Berkas</h6>
                            <p>Verifikasi dokumen dilakukan dalam 3-5 hari kerja</p>
                        </div>
                    </div>
                    <div class="info-item">
                        <div class="info-icon">
                            <i class="fas fa-envelope"></i>
                        </div>
                        <div class="info-text">
                            <h6>Pengumuman</h6>
                            <p>Hasil seleksi akan diumumkan via email dan dashboard</p>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container" data-aos="zoom-in">
            <h2>Sudah Menemukan Formasi yang Cocok?</h2>
            <p>Segera daftarkan diri Anda sebelum kuota penuh!</p>
            <a href="../auth/register.php" class="btn btn-primary-hero hero-btn">
                <i class="fas fa-user-plus me-2"></i>Daftar Magang Sekarang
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
        // Filter functionality
        const filterBtns = document.querySelectorAll('.filter-btn');
        const formasiCards = document.querySelectorAll('.formasi-card');
        
        filterBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons
                filterBtns.forEach(b => b.classList.remove('active'));
                // Add active class to clicked button
                btn.classList.add('active');
                
                const filter = btn.getAttribute('data-filter');
                
                formasiCards.forEach(card => {
                    if (filter === 'all' || card.getAttribute('data-category') === filter) {
                        card.parentElement.style.display = 'block';
                    } else {
                        card.parentElement.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>