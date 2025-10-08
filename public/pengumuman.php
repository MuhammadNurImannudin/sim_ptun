<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Pengumuman - SIM PTUN Banjarmasin</title>
    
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
        
        .pengumuman-section {
            padding: 60px 0;
        }
        
        .filter-category {
            display: flex;
            gap: 1rem;
            margin-bottom: 2rem;
            flex-wrap: wrap;
        }
        
        .category-btn {
            padding: 0.6rem 1.5rem;
            background: white;
            border: 2px solid #e5e7eb;
            border-radius: 20px;
            color: var(--text-dark);
            font-weight: 600;
            cursor: pointer;
            transition: all 0.3s;
            font-size: 0.9rem;
        }
        
        .category-btn:hover,
        .category-btn.active {
            background: var(--secondary-color);
            color: white;
            border-color: var(--secondary-color);
            transform: translateY(-2px);
        }
        
        .pengumuman-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
            transition: all 0.3s;
            border-left: 5px solid var(--secondary-color);
            position: relative;
        }
        
        .pengumuman-card:hover {
            transform: translateX(5px);
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.15);
        }
        
        .pengumuman-header {
            display: flex;
            justify-content: space-between;
            align-items: start;
            margin-bottom: 1rem;
            gap: 1rem;
            flex-wrap: wrap;
        }
        
        .pengumuman-badge {
            display: inline-block;
            padding: 0.4rem 1rem;
            border-radius: 20px;
            font-size: 0.85rem;
            font-weight: 600;
        }
        
        .badge-penting {
            background: #fee2e2;
            color: #991b1b;
        }
        
        .badge-info {
            background: #dbeafe;
            color: #1e40af;
        }
        
        .badge-pengumuman {
            background: #dcfce7;
            color: #166534;
        }
        
        .badge-event {
            background: #fef3c7;
            color: #854d0e;
        }
        
        .pengumuman-date {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-light);
            font-size: 0.9rem;
        }
        
        .pengumuman-title {
            color: var(--primary-color);
            font-weight: 700;
            font-size: 1.5rem;
            margin-bottom: 1rem;
            line-height: 1.3;
        }
        
        .pengumuman-excerpt {
            color: var(--text-light);
            line-height: 1.7;
            margin-bottom: 1.5rem;
        }
        
        .pengumuman-meta {
            display: flex;
            gap: 2rem;
            flex-wrap: wrap;
            padding-top: 1rem;
            border-top: 1px solid #e5e7eb;
        }
        
        .meta-item {
            display: flex;
            align-items: center;
            gap: 0.5rem;
            color: var(--text-light);
            font-size: 0.9rem;
        }
        
        .meta-item i {
            color: var(--secondary-color);
        }
        
        .read-more {
            color: var(--secondary-color);
            font-weight: 600;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            transition: all 0.3s;
        }
        
        .read-more:hover {
            color: var(--primary-color);
            gap: 0.8rem;
        }
        
        .featured-pengumuman {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            border-radius: 15px;
            padding: 2.5rem;
            color: white;
            margin-bottom: 3rem;
            border: none;
        }
        
        .featured-pengumuman .pengumuman-title {
            color: white;
            font-size: 2rem;
        }
        
        .featured-pengumuman .pengumuman-excerpt {
            color: rgba(255, 255, 255, 0.95);
        }
        
        .featured-pengumuman .pengumuman-date {
            color: rgba(255, 255, 255, 0.9);
        }
        
        .featured-pengumuman .meta-item {
            color: rgba(255, 255, 255, 0.9);
        }
        
        .featured-pengumuman .meta-item i {
            color: white;
        }
        
        .featured-pengumuman .read-more {
            color: white;
            background: rgba(255, 255, 255, 0.2);
            padding: 0.7rem 1.5rem;
            border-radius: 25px;
            backdrop-filter: blur(10px);
        }
        
        .featured-pengumuman .read-more:hover {
            background: rgba(255, 255, 255, 0.3);
        }
        
        .featured-badge {
            display: inline-flex;
            align-items: center;
            gap: 0.5rem;
            padding: 0.5rem 1rem;
            background: rgba(251, 191, 36, 0.2);
            border: 2px solid #fbbf24;
            border-radius: 25px;
            color: #fbbf24;
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .pagination-wrapper {
            display: flex;
            justify-content: center;
            margin-top: 3rem;
        }
        
        .pagination {
            gap: 0.5rem;
        }
        
        .page-link {
            color: var(--primary-color);
            border: 2px solid #e5e7eb;
            border-radius: 8px;
            padding: 0.6rem 1rem;
            font-weight: 600;
        }
        
        .page-link:hover {
            background: var(--secondary-color);
            color: white;
            border-color: var(--secondary-color);
        }
        
        .page-item.active .page-link {
            background: var(--secondary-color);
            border-color: var(--secondary-color);
        }
        
        .empty-state {
            text-align: center;
            padding: 4rem 2rem;
            color: var(--text-light);
        }
        
        .empty-state i {
            font-size: 4rem;
            color: #d1d5db;
            margin-bottom: 1rem;
        }
        
        @media (max-width: 768px) {
            .pengumuman-title {
                font-size: 1.3rem;
            }
            
            .featured-pengumuman .pengumuman-title {
                font-size: 1.6rem;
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
                    <li class="breadcrumb-item active">Pengumuman</li>
                </ol>
            </nav>
            <h1 data-aos="fade-up">Pengumuman</h1>
            <p data-aos="fade-up" data-aos-delay="100">Informasi terbaru seputar program magang PTUN Banjarmasin</p>
        </div>
    </section>

    <!-- Pengumuman Section -->
    <section class="pengumuman-section">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Pengumuman Terbaru</h2>
                <p>Tetap update dengan informasi terkini</p>
            </div>

            <!-- Filter Category -->
            <div class="filter-category" data-aos="fade-up">
                <button class="category-btn active" data-category="all">
                    <i class="fas fa-th-large me-2"></i>Semua
                </button>
                <button class="category-btn" data-category="penting">
                    <i class="fas fa-exclamation-circle me-2"></i>Penting
                </button>
                <button class="category-btn" data-category="info">
                    <i class="fas fa-info-circle me-2"></i>Informasi
                </button>
                <button class="category-btn" data-category="pengumuman">
                    <i class="fas fa-bullhorn me-2"></i>Pengumuman
                </button>
                <button class="category-btn" data-category="event">
                    <i class="fas fa-calendar-alt me-2"></i>Event
                </button>
            </div>

            <!-- Featured Pengumuman -->
            <div class="pengumuman-card featured-pengumuman" data-aos="fade-up" data-aos-delay="0" data-category="penting">
                <div class="featured-badge">
                    <i class="fas fa-star"></i>
                    <span>PENGUMUMAN PENTING</span>
                </div>
                <div class="pengumuman-header">
                    <div class="flex-grow-1">
                        <div class="pengumuman-date">
                            <i class="fas fa-calendar"></i>
                            <span>10 Oktober 2025</span>
                        </div>
                    </div>
                    <span class="pengumuman-badge badge-penting">PENTING</span>
                </div>
                <h3 class="pengumuman-title">Pembukaan Pendaftaran Magang Periode November - Desember 2025</h3>
                <p class="pengumuman-excerpt">
                    Pengadilan Tata Usaha Negara Banjarmasin membuka kesempatan bagi mahasiswa dan pelajar untuk mengikuti program magang periode November - Desember 2025. Total tersedia 20 formasi untuk berbagai divisi. Pendaftaran dibuka mulai 10 Oktober hingga 25 Oktober 2025. Segera daftarkan diri Anda melalui sistem online kami.
                </p>
                <div class="pengumuman-meta">
                    <div class="meta-item">
                        <i class="fas fa-user-tie"></i>
                        <span>Admin PTUN</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-eye"></i>
                        <span>1,234 views</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-tag"></i>
                        <span>Pendaftaran, Magang</span>
                    </div>
                </div>
                <div class="mt-3">
                    <a href="#" class="read-more">
                        Baca Selengkapnya
                        <i class="fas fa-arrow-right"></i>
                    </a>
                </div>
            </div>

            <!-- Regular Pengumuman -->
            <div class="pengumuman-card" data-aos="fade-up" data-aos-delay="100" data-category="pengumuman">
                <div class="pengumuman-header">
                    <div class="flex-grow-1">
                        <div class="pengumuman-date">
                            <i class="fas fa-calendar"></i>
                            <span>8 Oktober 2025</span>
                        </div>
                    </div>
                    <span class="pengumuman-badge badge-pengumuman">PENGUMUMAN</span>
                </div>
                <h3 class="pengumuman-title">Hasil Seleksi Peserta Magang Periode Oktober 2025</h3>
                <p class="pengumuman-excerpt">
                    Kepada seluruh calon peserta magang yang telah mendaftar pada periode September 2025, dengan ini kami umumkan hasil seleksi administrasi. Peserta yang dinyatakan lulus dapat mengecek status melalui dashboard akun masing-masing dan akan menerima email konfirmasi dalam 1x24 jam.
                </p>
                <div class="pengumuman-meta">
                    <div class="meta-item">
                        <i class="fas fa-user-tie"></i>
                        <span>Tim Seleksi</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-eye"></i>
                        <span>876 views</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-tag"></i>
                        <span>Hasil Seleksi</span>
                    </div>
                </div>
                <a href="#" class="read-more">
                    Baca Selengkapnya
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="pengumuman-card" data-aos="fade-up" data-aos-delay="200" data-category="info">
                <div class="pengumuman-header">
                    <div class="flex-grow-1">
                        <div class="pengumuman-date">
                            <i class="fas fa-calendar"></i>
                            <span>5 Oktober 2025</span>
                        </div>
                    </div>
                    <span class="pengumuman-badge badge-info">INFORMASI</span>
                </div>
                <h3 class="pengumuman-title">Perubahan Jadwal Operasional PTUN selama Libur Nasional</h3>
                <p class="pengumuman-excerpt">
                    Sehubungan dengan libur nasional pada tanggal 12-13 Oktober 2025, kegiatan operasional PTUN Banjarmasin akan diliburkan. Program magang akan tetap berjalan normal pada tanggal 14 Oktober 2025. Peserta magang diharapkan untuk menyesuaikan jadwal kehadiran.
                </p>
                <div class="pengumuman-meta">
                    <div class="meta-item">
                        <i class="fas fa-user-tie"></i>
                        <span>Kesekretariatan</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-eye"></i>
                        <span>543 views</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-tag"></i>
                        <span>Jadwal, Libur</span>
                    </div>
                </div>
                <a href="#" class="read-more">
                    Baca Selengkapnya
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="pengumuman-card" data-aos="fade-up" data-aos-delay="300" data-category="event">
                <div class="pengumuman-header">
                    <div class="flex-grow-1">
                        <div class="pengumuman-date">
                            <i class="fas fa-calendar"></i>
                            <span>1 Oktober 2025</span>
                        </div>
                    </div>
                    <span class="pengumuman-badge badge-event">EVENT</span>
                </div>
                <h3 class="pengumuman-title">Webinar Hukum Administrasi Negara untuk Peserta Magang</h3>
                <p class="pengumuman-excerpt">
                    PTUN Banjarmasin akan mengadakan webinar dengan tema "Implementasi Hukum Administrasi Negara di Indonesia" pada tanggal 15 Oktober 2025 pukul 13.00-15.00 WITA. Webinar ini terbuka untuk seluruh peserta magang aktif dan calon peserta. Narasumber: Dr. Ahmad Santoso, S.H., M.H. (Hakim PTUN Banjarmasin).
                </p>
                <div class="pengumuman-meta">
                    <div class="meta-item">
                        <i class="fas fa-user-tie"></i>
                        <span>Kepaniteraan</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-eye"></i>
                        <span>712 views</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-tag"></i>
                        <span>Webinar, Edukasi</span>
                    </div>
                </div>
                <a href="#" class="read-more">
                    Baca Selengkapnya
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="pengumuman-card" data-aos="fade-up" data-aos-delay="400" data-category="info">
                <div class="pengumuman-header">
                    <div class="flex-grow-1">
                        <div class="pengumuman-date">
                            <i class="fas fa-calendar"></i>
                            <span>28 September 2025</span>
                        </div>
                    </div>
                    <span class="pengumuman-badge badge-info">INFORMASI</span>
                </div>
                <h3 class="pengumuman-title">Panduan Pengisian Logbook Kegiatan Magang</h3>
                <p class="pengumuman-excerpt">
                    Untuk meningkatkan kualitas dokumentasi kegiatan magang, kami telah menyusun panduan lengkap pengisian logbook melalui sistem online. Peserta magang diwajibkan mengisi logbook setiap hari kerja maksimal 1x24 jam setelah kegiatan. Panduan dapat diunduh melalui dashboard peserta.
                </p>
                <div class="pengumuman-meta">
                    <div class="meta-item">
                        <i class="fas fa-user-tie"></i>
                        <span>Tim IT</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-eye"></i>
                        <span>456 views</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-tag"></i>
                        <span>Panduan, Logbook</span>
                    </div>
                </div>
                <a href="#" class="read-more">
                    Baca Selengkapnya
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <div class="pengumuman-card" data-aos="fade-up" data-aos-delay="500" data-category="pengumuman">
                <div class="pengumuman-header">
                    <div class="flex-grow-1">
                        <div class="pengumuman-date">
                            <i class="fas fa-calendar"></i>
                            <span>25 September 2025</span>
                        </div>
                    </div>
                    <span class="pengumuman-badge badge-pengumuman">PENGUMUMAN</span>
                </div>
                <h3 class="pengumuman-title">Penerbitan Sertifikat Magang Periode Juli-Agustus 2025</h3>
                <p class="pengumuman-excerpt">
                    Kepada peserta magang periode Juli-Agustus 2025 yang telah menyelesaikan program, sertifikat digital sudah dapat diunduh melalui dashboard. Sertifikat fisik dapat diambil di bagian kesekretariatan mulai tanggal 30 September 2025 dengan membawa KTP asli.
                </p>
                <div class="pengumuman-meta">
                    <div class="meta-item">
                        <i class="fas fa-user-tie"></i>
                        <span>Kesekretariatan</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-eye"></i>
                        <span>623 views</span>
                    </div>
                    <div class="meta-item">
                        <i class="fas fa-tag"></i>
                        <span>Sertifikat</span>
                    </div>
                </div>
                <a href="#" class="read-more">
                    Baca Selengkapnya
                    <i class="fas fa-arrow-right"></i>
                </a>
            </div>

            <!-- Pagination -->
            <div class="pagination-wrapper" data-aos="fade-up">
                <nav>
                    <ul class="pagination">
                        <li class="page-item disabled">
                            <a class="page-link" href="#"><i class="fas fa-chevron-left"></i></a>
                        </li>
                        <li class="page-item active"><a class="page-link" href="#">1</a></li>
                        <li class="page-item"><a class="page-link" href="#">2</a></li>
                        <li class="page-item"><a class="page-link" href="#">3</a></li>
                        <li class="page-item">
                            <a class="page-link" href="#"><i class="fas fa-chevron-right"></i></a>
                        </li>
                    </ul>
                </nav>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container" data-aos="zoom-in">
            <h2>Ingin Mendapatkan Notifikasi Pengumuman?</h2>
            <p>Daftar sekarang dan dapatkan update terbaru langsung ke email Anda</p>
            <a href="../auth/register.php" class="btn btn-primary-hero hero-btn">
                <i class="fas fa-bell me-2"></i>Aktifkan Notifikasi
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
        const categoryBtns = document.querySelectorAll('.category-btn');
        const pengumumanCards = document.querySelectorAll('.pengumuman-card');
        
        categoryBtns.forEach(btn => {
            btn.addEventListener('click', () => {
                // Remove active class from all buttons
                categoryBtns.forEach(b => b.classList.remove('active'));
                // Add active class to clicked button
                btn.classList.add('active');
                
                const category = btn.getAttribute('data-category');
                
                pengumumanCards.forEach(card => {
                    const cardCategory = card.getAttribute('data-category');
                    
                    if (category === 'all' || cardCategory === category) {
                        card.style.display = 'block';
                        // Re-trigger animation
                        card.classList.remove('aos-animate');
                        setTimeout(() => {
                            card.classList.add('aos-animate');
                        }, 50);
                    } else {
                        card.style.display = 'none';
                    }
                });
            });
        });
    </script>
</body>
</html>