<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Cara Mendaftar - SIM Magang PTUN Banjarmasin</title>
    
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
        
        .timeline-section {
            padding: 60px 0;
            background: #f8fafc;
        }
        
        .timeline-container {
            position: relative;
            max-width: 900px;
            margin: 0 auto;
        }
        
        .timeline-line {
            position: absolute;
            left: 30px;
            top: 0;
            bottom: 0;
            width: 4px;
            background: linear-gradient(to bottom, var(--secondary-color), var(--primary-color));
        }
        
        .timeline-item {
            position: relative;
            padding-left: 80px;
            margin-bottom: 3rem;
        }
        
        .timeline-number {
            position: absolute;
            left: 0;
            top: 0;
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            color: white;
            font-size: 1.5rem;
            font-weight: 700;
            box-shadow: 0 5px 20px rgba(59, 130, 246, 0.3);
            z-index: 2;
        }
        
        .timeline-content {
            background: white;
            padding: 2rem;
            border-radius: 15px;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            position: relative;
            transition: all 0.3s;
        }
        
        .timeline-content:hover {
            transform: translateX(10px);
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.15);
        }
        
        .timeline-content::before {
            content: '';
            position: absolute;
            left: -15px;
            top: 20px;
            width: 0;
            height: 0;
            border-top: 10px solid transparent;
            border-bottom: 10px solid transparent;
            border-right: 15px solid white;
        }
        
        .timeline-icon {
            display: inline-flex;
            align-items: center;
            justify-content: center;
            width: 50px;
            height: 50px;
            background: #f0f9ff;
            border-radius: 10px;
            margin-bottom: 1rem;
        }
        
        .timeline-icon i {
            font-size: 1.5rem;
            color: var(--secondary-color);
        }
        
        .timeline-content h4 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1rem;
            font-size: 1.4rem;
        }
        
        .timeline-content p {
            color: var(--text-light);
            line-height: 1.7;
            margin-bottom: 1rem;
        }
        
        .timeline-details {
            background: #f8fafc;
            padding: 1rem;
            border-radius: 10px;
            border-left: 3px solid var(--secondary-color);
        }
        
        .timeline-details ul {
            margin: 0;
            padding-left: 1.5rem;
        }
        
        .timeline-details li {
            color: var(--text-light);
            margin-bottom: 0.5rem;
        }
        
        .requirements-section {
            padding: 60px 0;
        }
        
        .requirement-card {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            height: 100%;
            transition: all 0.3s;
            border-top: 4px solid var(--secondary-color);
        }
        
        .requirement-card:hover {
            transform: translateY(-5px);
            box-shadow: 0 10px 30px rgba(59, 130, 246, 0.15);
        }
        
        .requirement-icon {
            width: 60px;
            height: 60px;
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            border-radius: 12px;
            display: flex;
            align-items: center;
            justify-content: center;
            margin-bottom: 1.5rem;
        }
        
        .requirement-icon i {
            font-size: 1.8rem;
            color: white;
        }
        
        .requirement-card h5 {
            color: var(--primary-color);
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .requirement-list {
            list-style: none;
            padding: 0;
        }
        
        .requirement-list li {
            padding: 0.7rem 0;
            color: var(--text-light);
            border-bottom: 1px solid #e5e7eb;
            display: flex;
            align-items: start;
            gap: 0.8rem;
        }
        
        .requirement-list li:last-child {
            border-bottom: none;
        }
        
        .requirement-list i {
            color: var(--secondary-color);
            margin-top: 3px;
        }
        
        .tips-section {
            background: linear-gradient(135deg, #1e3a8a 0%, #3b82f6 100%);
            padding: 60px 0;
            color: white;
        }
        
        .tips-card {
            background: rgba(255, 255, 255, 0.1);
            backdrop-filter: blur(10px);
            border-radius: 15px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            border: 1px solid rgba(255, 255, 255, 0.2);
        }
        
        .tips-card h6 {
            font-weight: 700;
            margin-bottom: 0.5rem;
            display: flex;
            align-items: center;
            gap: 0.8rem;
        }
        
        .tips-card p {
            margin: 0;
            opacity: 0.95;
            line-height: 1.6;
        }
        
        @media (max-width: 768px) {
            .timeline-line {
                left: 20px;
            }
            
            .timeline-number {
                width: 40px;
                height: 40px;
                font-size: 1.2rem;
            }
            
            .timeline-item {
                padding-left: 60px;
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
                    <li class="breadcrumb-item active">Cara Mendaftar</li>
                </ol>
            </nav>
            <h1 data-aos="fade-up">Panduan Pendaftaran Magang</h1>
            <p data-aos="fade-up" data-aos-delay="100">Ikuti langkah-langkah mudah untuk memulai program magang di PTUN Banjarmasin</p>
        </div>
    </section>

    <!-- Timeline Section -->
    <section class="timeline-section">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Alur Pendaftaran</h2>
                <p>Proses pendaftaran yang sederhana dan transparan</p>
            </div>

            <div class="timeline-container">
                <div class="timeline-line"></div>

                <!-- Step 1 -->
                <div class="timeline-item" data-aos="fade-right" data-aos-delay="0">
                    <div class="timeline-number">1</div>
                    <div class="timeline-content">
                        <div class="timeline-icon">
                            <i class="fas fa-user-plus"></i>
                        </div>
                        <h4>Registrasi Akun</h4>
                        <p>Buat akun baru di sistem SIM PTUN Magang dengan mengisi data diri yang lengkap dan valid.</p>
                        <div class="timeline-details">
                            <strong>Yang perlu disiapkan:</strong>
                            <ul>
                                <li>Email aktif yang valid</li>
                                <li>Nomor telepon/WhatsApp</li>
                                <li>Password yang kuat (min. 8 karakter)</li>
                                <li>Data identitas lengkap (nama, NIK, tempat tanggal lahir)</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Step 2 -->
                <div class="timeline-item" data-aos="fade-right" data-aos-delay="100">
                    <div class="timeline-number">2</div>
                    <div class="timeline-content">
                        <div class="timeline-icon">
                            <i class="fas fa-file-upload"></i>
                        </div>
                        <h4>Upload Dokumen Persyaratan</h4>
                        <p>Siapkan dan unggah semua dokumen yang diperlukan dalam format digital (PDF/JPG, max 2MB per file).</p>
                        <div class="timeline-details">
                            <strong>Dokumen wajib:</strong>
                            <ul>
                                <li>Surat Pengantar dari institusi pendidikan</li>
                                <li>KTP/Kartu Identitas</li>
                                <li>Curriculum Vitae (CV)</li>
                                <li>Kartu Mahasiswa/Pelajar</li>
                                <li>Transkrip nilai terakhir</li>
                                <li>Pas foto 3x4 background merah</li>
                                <li>Proposal magang (jika ada)</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Step 3 -->
                <div class="timeline-item" data-aos="fade-right" data-aos-delay="200">
                    <div class="timeline-number">3</div>
                    <div class="timeline-content">
                        <div class="timeline-icon">
                            <i class="fas fa-clipboard-list"></i>
                        </div>
                        <h4>Isi Formulir Pengajuan</h4>
                        <p>Lengkapi formulir pengajuan magang dengan detail program yang Anda inginkan.</p>
                        <div class="timeline-details">
                            <strong>Informasi yang perlu diisi:</strong>
                            <ul>
                                <li>Pilihan divisi/formasi (max 2 pilihan)</li>
                                <li>Periode magang yang diinginkan</li>
                                <li>Durasi magang (1-6 bulan)</li>
                                <li>Tujuan magang (PKL/Skripsi/Penelitian/Profesi)</li>
                                <li>Motivasi dan harapan dari program magang</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Step 4 -->
                <div class="timeline-item" data-aos="fade-right" data-aos-delay="300">
                    <div class="timeline-number">4</div>
                    <div class="timeline-content">
                        <div class="timeline-icon">
                            <i class="fas fa-paper-plane"></i>
                        </div>
                        <h4>Submit Pengajuan</h4>
                        <p>Periksa kembali semua data dan dokumen, lalu kirim pengajuan Anda.</p>
                        <div class="timeline-details">
                            <strong>Setelah submit:</strong>
                            <ul>
                                <li>Anda akan menerima email konfirmasi pengajuan</li>
                                <li>Nomor registrasi akan dikirimkan</li>
                                <li>Status pengajuan dapat dipantau di dashboard</li>
                                <li>Notifikasi akan dikirim untuk setiap update status</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Step 5 -->
                <div class="timeline-item" data-aos="fade-right" data-aos-delay="400">
                    <div class="timeline-number">5</div>
                    <div class="timeline-content">
                        <div class="timeline-icon">
                            <i class="fas fa-search"></i>
                        </div>
                        <h4>Proses Verifikasi</h4>
                        <p>Tim admin PTUN akan melakukan verifikasi dokumen dan kelengkapan persyaratan Anda.</p>
                        <div class="timeline-details">
                            <strong>Durasi verifikasi:</strong>
                            <ul>
                                <li>3-5 hari kerja untuk verifikasi dokumen</li>
                                <li>Admin akan menghubungi jika ada dokumen yang kurang</li>
                                <li>Status: Pending → Under Review → Approved/Rejected</li>
                                <li>Anda dapat mengecek status secara real-time</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Step 6 -->
                <div class="timeline-item" data-aos="fade-right" data-aos-delay="500">
                    <div class="timeline-number">6</div>
                    <div class="timeline-content">
                        <div class="timeline-icon">
                            <i class="fas fa-check-circle"></i>
                        </div>
                        <h4>Penerimaan & Surat Balasan</h4>
                        <p>Jika pengajuan disetujui, Anda akan menerima surat penerimaan resmi dari PTUN Banjarmasin.</p>
                        <div class="timeline-details">
                            <strong>Yang akan Anda terima:</strong>
                            <ul>
                                <li>Surat penerimaan magang (dapat diunduh)</li>
                                <li>Informasi jadwal mulai magang</li>
                                <li>Detail divisi penempatan</li>
                                <li>Nama pembimbing lapangan</li>
                                <li>Panduan orientasi peserta magang</li>
                            </ul>
                        </div>
                    </div>
                </div>

                <!-- Step 7 -->
                <div class="timeline-item" data-aos="fade-right" data-aos-delay="600">
                    <div class="timeline-number">7</div>
                    <div class="timeline-content">
                        <div class="timeline-icon">
                            <i class="fas fa-rocket"></i>
                        </div>
                        <h4>Mulai Program Magang</h4>
                        <p>Selamat! Anda siap memulai pengalaman berharga di PTUN Banjarmasin.</p>
                        <div class="timeline-details">
                            <strong>Hari pertama:</strong>
                            <ul>
                                <li>Orientasi dan pengenalan lingkungan kerja</li>
                                <li>Pertemuan dengan pembimbing lapangan</li>
                                <li>Penjelasan tugas dan tanggung jawab</li>
                                <li>Pemberian akses sistem dan fasilitas</li>
                                <li>Pengenalan dengan tim dan rekan kerja</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Requirements Section -->
    <section class="requirements-section">
        <div class="container">
            <div class="section-title" data-aos="fade-up">
                <h2>Persyaratan Umum</h2>
                <p>Pastikan Anda memenuhi semua persyaratan berikut</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="0">
                    <div class="requirement-card">
                        <div class="requirement-icon">
                            <i class="fas fa-graduation-cap"></i>
                        </div>
                        <h5>Status Pendidikan</h5>
                        <ul class="requirement-list">
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Mahasiswa aktif minimal semester 5</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Siswa SMA/SMK kelas 11-12</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Fresh graduate max 1 tahun lulus</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="100">
                    <div class="requirement-card">
                        <div class="requirement-icon">
                            <i class="fas fa-id-card"></i>
                        </div>
                        <h5>Dokumen Identitas</h5>
                        <ul class="requirement-list">
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>KTP yang masih berlaku</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Kartu Mahasiswa/Pelajar</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Surat keterangan aktif kuliah</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="200">
                    <div class="requirement-card">
                        <div class="requirement-icon">
                            <i class="fas fa-file-alt"></i>
                        </div>
                        <h5>Dokumen Akademik</h5>
                        <ul class="requirement-list">
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Surat pengantar institusi</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Transkrip nilai terakhir</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Proposal magang (jika ada)</span>
                            </li>
                        </ul>
                    </div>
                </div>

                <div class="col-md-6 col-lg-3" data-aos="fade-up" data-aos-delay="300">
                    <div class="requirement-card">
                        <div class="requirement-icon">
                            <i class="fas fa-clipboard-check"></i>
                        </div>
                        <h5>Syarat Lainnya</h5>
                        <ul class="requirement-list">
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>CV terbaru</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Pas foto 3x4 bg merah</span>
                            </li>
                            <li>
                                <i class="fas fa-check-circle"></i>
                                <span>Email & HP aktif</span>
                            </li>
                        </ul>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- Tips Section -->
    <section class="tips-section">
        <div class="container">
            <div class="section-title text-center" data-aos="fade-up">
                <h2 class="text-white">Tips Sukses Pendaftaran</h2>
                <p class="text-white opacity-75">Perhatikan hal-hal berikut agar pendaftaran Anda lancar</p>
            </div>

            <div class="row g-4">
                <div class="col-md-6" data-aos="fade-up" data-aos-delay="0">
                    <div class="tips-card">
                        <h6><i class="fas fa-lightbulb"></i> Persiapkan Dokumen Lebih Awal</h6>
                        <p>Kumpulkan semua dokumen yang diperlukan jauh-jauh hari sebelum mendaftar. Pastikan dokumen dalam kondisi baik dan jelas terbaca.</p>
                    </div>
                </div>

                <div class="col-md-6" data-aos="fade-up" data-aos-delay="100">
                    <div class="tips-card">
                        <h6><i class="fas fa-file-pdf"></i> Format Dokumen yang Benar</h6>
                        <p>Scan dokumen dengan resolusi minimal 300 dpi. Simpan dalam format PDF atau JPG dengan ukuran maksimal 2MB per file.</p>
                    </div>
                </div>

                <div class="col-md-6" data-aos="fade-up" data-aos-delay="200">
                    <div class="tips-card">
                        <h6><i class="fas fa-pen-fancy"></i> Tulis Motivasi dengan Jelas</h6>
                        <p>Jelaskan dengan detail mengapa Anda tertarik magang di PTUN dan apa yang ingin Anda pelajari selama program magang.</p>
                    </div>
                </div>

                <div class="col-md-6" data-aos="fade-up" data-aos-delay="300">
                    <div class="tips-card">
                        <h6><i class="fas fa-clock"></i> Daftar di Awal Periode</h6>
                        <p>Kuota peserta magang terbatas. Daftarkan diri Anda sedini mungkin di awal periode pendaftaran untuk peluang lebih besar.</p>
                    </div>
                </div>

                <div class="col-md-6" data-aos="fade-up" data-aos-delay="400">
                    <div class="tips-card">
                        <h6><i class="fas fa-envelope"></i> Gunakan Email Aktif</h6>
                        <p>Pastikan email yang Anda daftarkan aktif dan sering dicek. Semua notifikasi penting akan dikirim ke email.</p>
                    </div>
                </div>

                <div class="col-md-6" data-aos="fade-up" data-aos-delay="500">
                    <div class="tips-card">
                        <h6><i class="fas fa-mobile-alt"></i> Nomor HP yang Dapat Dihubungi</h6>
                        <p>Cantumkan nomor telepon/WhatsApp yang aktif. Tim admin mungkin perlu menghubungi Anda untuk konfirmasi data.</p>
                    </div>
                </div>
            </div>
        </div>
    </section>

    <!-- CTA Section -->
    <section class="cta-section">
        <div class="container" data-aos="zoom-in">
            <h2>Siap Mendaftar?</h2>
            <p>Mulai perjalanan magang Anda sekarang juga di PTUN Banjarmasin</p>
            <a href="../auth/register.php" class="btn btn-primary-hero hero-btn">
                <i class="fas fa-user-plus me-2"></i>Daftar Sekarang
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
</body>
</html>