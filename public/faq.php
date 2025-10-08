<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>FAQ - Pertanyaan yang Sering Diajukan | SIM Magang PTUN</title>
    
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
        
        .faq-section {
            padding: 60px 0;
        }
        
        .faq-category {
            background: white;
            border-radius: 15px;
            padding: 2rem;
            box-shadow: 0 5px 20px rgba(0,0,0,0.08);
            margin-bottom: 2rem;
        }
        
        .faq-category-title {
            display: flex;
            align-items: center;
            gap: 1rem;
            margin-bottom: 1.5rem;
            padding-bottom: 1rem;
            border-bottom: 2px solid #e5e7eb;
        }
        
        .faq-icon {
            width: 50px;
            height: 50px;
            background: linear-gradient(135deg, var(--secondary-color), var(--primary-color));
            border-radius: 10px;
            display: flex;
            align-items: center;
            justify-content: center;
        }
        
        .faq-icon i {
            color: white;
            font-size: 1.5rem;
        }
        
        .faq-category-title h3 {
            color: var(--primary-color);
            font-weight: 700;
            margin: 0;
            font-size: 1.5rem;
        }
        
        .accordion-item {
            border: 1px solid #e5e7eb;
            border-radius: 10px !important;
            margin-bottom: 1rem;
            overflow: hidden;
        }
        
        .accordion-button {
            background: #f8fafc;
            color: var(--primary-color);
            font-weight: 600;
            padding: 1.2rem 1.5rem;
            font-size: 1.05rem;
        }
        
        .accordion-button:not(.collapsed) {
            background: var(--secondary-color);
            color: white;
            box-shadow: none;
        }
        
        .accordion-button:focus {
            box-shadow: none;
            border-color: #e5e7eb;
        }
        
        .accordion-button::after {
            background-size: 1.2rem;
        }
        
        .accordion-body {
            padding: 1.5rem;
            color: var(--text-light);
            line-height: 1.8;
        }
        
        .accordion-body ul {
            margin-top: 1rem;
            padding-left: 1.5rem;
        }
        
        .accordion-body ul li {
            margin-bottom: 0.5rem;
        }
        
        .accordion-body strong {
            color: var(--primary-color);
        }
        
        .contact-box {
            background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
            border-radius: 15px;
            padding: 2.5rem;
            color: white;
            text-align: center;
            margin-top: 3rem;
        }
        
        .contact-box h4 {
            font-weight: 700;
            margin-bottom: 1rem;
        }
        
        .contact-box p {
            opacity: 0.95;
            margin-bottom: 1.5rem;
        }
        
        .contact-methods {
            display: flex;
            justify-content: center;
            gap: 2rem;
            flex-wrap: wrap;
            margin-top: 2rem;
        }
        
        .contact-method {
            text-align: center;
        }
        
        .contact-method i {
            font-size: 2rem;
            margin-bottom: 0.5rem;
        }
        
        .contact-method p {
            margin: 0;
            font-size: 0.9rem;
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
                    <li class="breadcrumb-item active">FAQ</li>
                </ol>
            </nav>
            <h1 data-aos="fade-up">Pertanyaan yang Sering Diajukan (FAQ)</h1>
            <p data-aos="fade-up" data-aos-delay="100">Temukan jawaban untuk pertanyaan umum seputar program magang</p>
        </div>
    </section>

    <!-- FAQ Section -->
    <section class="faq-section">
        <div class="container">
            <!-- Kategori 1: Pendaftaran -->
            <div class="faq-category" data-aos="fade-up">
                <div class="faq-category-title">
                    <div class="faq-icon">
                        <i class="fas fa-user-plus"></i>
                    </div>
                    <h3>Pendaftaran & Persyaratan</h3>
                </div>
                
                <div class="accordion" id="accordionPendaftaran">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq1">
                                Siapa saja yang bisa mendaftar program magang di PTUN Banjarmasin?
                            </button>
                        </h2>
                        <div id="faq1" class="accordion-collapse collapse show" data-bs-parent="#accordionPendaftaran">
                            <div class="accordion-body">
                                Program magang PTUN Banjarmasin terbuka untuk:
                                <ul>
                                    <li>Mahasiswa aktif minimal semester 5 dari berbagai jurusan (prioritas jurusan Hukum, Administrasi Negara, Manajemen)</li>
                                    <li>Siswa SMK/SMA kelas 11 dan 12 yang memerlukan praktik kerja lapangan</li>
                                    <li>Fresh graduate yang ingin menambah pengalaman kerja</li>
                                    <li>Peserta harus memiliki surat pengantar resmi dari institusi pendidikan</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq2">
                                Apa saja dokumen yang diperlukan untuk mendaftar?
                            </button>
                        </h2>
                        <div id="faq2" class="accordion-collapse collapse" data-bs-parent="#accordionPendaftaran">
                            <div class="accordion-body">
                                Dokumen yang wajib disiapkan:
                                <ul>
                                    <li><strong>Surat Pengantar</strong> dari institusi pendidikan (asli/scan)</li>
                                    <li><strong>KTP/Kartu Identitas</strong> yang masih berlaku</li>
                                    <li><strong>CV (Curriculum Vitae)</strong> terbaru</li>
                                    <li><strong>Kartu Mahasiswa/Pelajar</strong> atau Surat Keterangan Aktif</li>
                                    <li><strong>Transkrip Nilai</strong> terakhir (untuk mahasiswa)</li>
                                    <li><strong>Pas Foto</strong> 3x4 background merah (format digital)</li>
                                    <li><strong>Proposal Magang/PKL</strong> (jika ada)</li>
                                </ul>
                                <p class="mb-0 mt-2"><em>Semua dokumen harus dalam format PDF atau JPG dengan ukuran maksimal 2MB per file.</em></p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq3">
                                Bagaimana cara mendaftar program magang?
                            </button>
                        </h2>
                        <div id="faq3" class="accordion-collapse collapse" data-bs-parent="#accordionPendaftaran">
                            <div class="accordion-body">
                                Proses pendaftaran sangat mudah:
                                <ol>
                                    <li>Klik tombol <strong>"Daftar"</strong> di website ini</li>
                                    <li>Isi formulir registrasi dengan data diri yang lengkap dan benar</li>
                                    <li>Upload semua dokumen persyaratan yang diminta</li>
                                    <li>Pilih divisi/formasi yang diminati</li>
                                    <li>Tentukan periode magang yang diinginkan</li>
                                    <li>Submit pengajuan dan tunggu email konfirmasi</li>
                                    <li>Proses verifikasi akan dilakukan dalam 3-5 hari kerja</li>
                                </ol>
                                <p class="mb-0 mt-2">Anda dapat memantau status pengajuan melalui dashboard akun Anda.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq4">
                                Apakah ada biaya pendaftaran?
                            </button>
                        </h2>
                        <div id="faq4" class="accordion-collapse collapse" data-bs-parent="#accordionPendaftaran">
                            <div class="accordion-body">
                                <strong>TIDAK ADA BIAYA</strong> untuk pendaftaran program magang di PTUN Banjarmasin. Seluruh proses pendaftaran, bimbingan, dan penerbitan sertifikat adalah <strong>GRATIS</strong>. Hati-hati terhadap penipuan yang mengatasnamakan PTUN Banjarmasin untuk meminta biaya apapun.
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kategori 2: Program Magang -->
            <div class="faq-category" data-aos="fade-up">
                <div class="faq-category-title">
                    <div class="faq-icon">
                        <i class="fas fa-briefcase"></i>
                    </div>
                    <h3>Program & Pelaksanaan Magang</h3>
                </div>
                
                <div class="accordion" id="accordionProgram">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq5">
                                Berapa lama durasi program magang?
                            </button>
                        </h2>
                        <div id="faq5" class="accordion-collapse collapse show" data-bs-parent="#accordionProgram">
                            <div class="accordion-body">
                                Durasi magang bervariasi sesuai kebutuhan:
                                <ul>
                                    <li><strong>Magang Jangka Pendek:</strong> 1-3 bulan</li>
                                    <li><strong>Magang Jangka Menengah:</strong> 3-6 bulan</li>
                                    <li><strong>Magang PKL/KP:</strong> Sesuai ketentuan kampus (biasanya 1-2 bulan)</li>
                                    <li><strong>Magang Riset/Skripsi:</strong> Fleksibel sesuai kebutuhan penelitian</li>
                                </ul>
                                <p class="mb-0 mt-2">Durasi dapat disesuaikan dengan kebutuhan akademik dan kesepakatan dengan pembimbing.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq6">
                                Divisi apa saja yang tersedia untuk magang?
                            </button>
                        </h2>
                        <div id="faq6" class="accordion-collapse collapse" data-bs-parent="#accordionProgram">
                            <div class="accordion-body">
                                PTUN Banjarmasin menyediakan berbagai divisi:
                                <ul>
                                    <li><strong>Kepaniteraan:</strong> Administrasi perkara dan persidangan</li>
                                    <li><strong>Kesekretariatan:</strong> Administrasi umum dan kepegawaian</li>
                                    <li><strong>IT & Sistem Informasi:</strong> Pengembangan dan maintenance sistem</li>
                                    <li><strong>Hukum & Perundangan:</strong> Penelitian dan analisis hukum</li>
                                    <li><strong>Humas & Publikasi:</strong> Komunikasi dan media relations</li>
                                    <li><strong>Keuangan & Akuntansi:</strong> Pengelolaan keuangan</li>
                                    <li><strong>Kepegawaian:</strong> Manajemen SDM dan administrasi</li>
                                    <li><strong>Perpustakaan:</strong> Pengelolaan dokumentasi dan arsip</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq7">
                                Apa saja kegiatan yang akan dilakukan selama magang?
                            </button>
                        </h2>
                        <div id="faq7" class="accordion-collapse collapse" data-bs-parent="#accordionProgram">
                            <div class="accordion-body">
                                Kegiatan magang meliputi:
                                <ul>
                                    <li>Orientasi dan pengenalan lingkungan kerja</li>
                                    <li>Pembelajaran sistem dan prosedur kerja di PTUN</li>
                                    <li>Mengikuti dan mengamati proses persidangan</li>
                                    <li>Membantu administrasi dan dokumentasi perkara</li>
                                    <li>Melakukan penelitian dan analisis sesuai bidang</li>
                                    <li>Membuat laporan kegiatan harian (logbook)</li>
                                    <li>Presentasi hasil kerja di akhir periode magang</li>
                                    <li>Mendapat bimbingan dari pembimbing lapangan</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq8">
                                Apakah peserta magang mendapat uang saku atau tunjangan?
                            </button>
                        </h2>
                        <div id="faq8" class="accordion-collapse collapse" data-bs-parent="#accordionProgram">
                            <div class="accordion-body">
                                Program magang di PTUN Banjarmasin bersifat <strong>non-paid internship</strong> (tidak berbayar). Namun peserta mendapatkan:
                                <ul>
                                    <li>Ilmu dan pengalaman praktis yang berharga</li>
                                    <li>Bimbingan dari profesional berpengalaman</li>
                                    <li>Sertifikat resmi dari PTUN Banjarmasin</li>
                                    <li>Networking dengan pegawai dan praktisi hukum</li>
                                    <li>Akses ke perpustakaan dan fasilitas PTUN</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kategori 3: Teknis & Operasional -->
            <div class="faq-category" data-aos="fade-up">
                <div class="faq-category-title">
                    <div class="faq-icon">
                        <i class="fas fa-cogs"></i>
                    </div>
                    <h3>Teknis & Operasional</h3>
                </div>
                
                <div class="accordion" id="accordionTeknis">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq9">
                                Bagaimana sistem absensi selama magang?
                            </button>
                        </h2>
                        <div id="faq9" class="accordion-collapse collapse show" data-bs-parent="#accordionTeknis">
                            <div class="accordion-body">
                                Sistem absensi menggunakan <strong>absensi digital online</strong>:
                                <ul>
                                    <li>Login ke sistem SIM PTUN Magang setiap hari kerja</li>
                                    <li>Check-in pada jam masuk (pagi) dan check-out saat pulang</li>
                                    <li>Jam kerja: Senin-Jumat, 08:00-16:00 WITA (istirahat 12:00-13:00)</li>
                                    <li>Toleransi keterlambatan: 15 menit</li>
                                    <li>Izin/sakit harus dilaporkan melalui sistem dengan bukti</li>
                                    <li>Rekap absensi dapat dilihat real-time di dashboard</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq10">
                                Apakah ada dress code atau aturan berpakaian?
                            </button>
                        </h2>
                        <div id="faq10" class="accordion-collapse collapse" data-bs-parent="#accordionTeknis">
                            <div class="accordion-body">
                                Ya, peserta magang diwajibkan berpakaian rapi dan sopan:
                                <ul>
                                    <li><strong>Laki-laki:</strong> Kemeja lengan panjang, celana bahan, sepatu pantofel</li>
                                    <li><strong>Perempuan:</strong> Kemeja/blouse, rok/celana bahan, sepatu pantofel tertutup</li>
                                    <li>Warna pakaian: Putih, krem, biru muda, atau hitam</li>
                                    <li>Tidak diperkenankan: Kaos, jeans, sandal, pakaian terbuka/ketat</li>
                                    <li>Khusus hari Jumat: Bisa menggunakan batik</li>
                                </ul>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq11">
                                Bagaimana cara mengisi logbook kegiatan?
                            </button>
                        </h2>
                        <div id="faq11" class="accordion-collapse collapse" data-bs-parent="#accordionTeknis">
                            <div class="accordion-body">
                                Logbook kegiatan diisi melalui sistem online:
                                <ul>
                                    <li>Login ke akun SIM PTUN Magang</li>
                                    <li>Masuk ke menu "Kegiatan" > "Input Kegiatan"</li>
                                    <li>Isi detail kegiatan yang dilakukan setiap hari</li>
                                    <li>Cantumkan tanggal, jam, dan deskripsi kegiatan</li>
                                    <li>Upload dokumentasi foto jika ada</li>
                                    <li>Submit untuk verifikasi pembimbing</li>
                                </ul>
                                <p class="mb-0 mt-2"><em>Logbook harus diisi maksimal 1x24 jam setelah kegiatan dilaksanakan.</em></p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq12">
                                Apakah boleh izin atau cuti selama magang?
                            </button>
                        </h2>
                        <div id="faq12" class="accordion-collapse collapse" data-bs-parent="#accordionTeknis">
                            <div class="accordion-body">
                                Izin dan cuti diperbolehkan dengan ketentuan:
                                <ul>
                                    <li>Maksimal 3 hari izin selama periode magang</li>
                                    <li>Harus mengajukan izin minimal H-1 melalui sistem</li>
                                    <li>Melampirkan surat keterangan untuk izin sakit</li>
                                    <li>Izin untuk acara penting harus ada surat resmi</li>
                                    <li>Izin lebih dari 3 hari akan menambah durasi magang</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Kategori 4: Sertifikat & Penilaian -->
            <div class="faq-category" data-aos="fade-up">
                <div class="faq-category-title">
                    <div class="faq-icon">
                        <i class="fas fa-certificate"></i>
                    </div>
                    <h3>Sertifikat & Penilaian</h3>
                </div>
                
                <div class="accordion" id="accordionSertifikat">
                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button" type="button" data-bs-toggle="collapse" data-bs-target="#faq13">
                                Bagaimana cara mendapatkan sertifikat magang?
                            </button>
                        </h2>
                        <div id="faq13" class="accordion-collapse collapse show" data-bs-parent="#accordionSertifikat">
                            <div class="accordion-body">
                                Sertifikat diberikan kepada peserta yang:
                                <ul>
                                    <li>Menyelesaikan masa magang sesuai durasi yang disepakati</li>
                                    <li>Tingkat kehadiran minimal 90%</li>
                                    <li>Melengkapi semua logbook kegiatan</li>
                                    <li>Mendapat penilaian minimal "Baik" dari pembimbing</li>
                                    <li>Menyelesaikan laporan akhir magang</li>
                                </ul>
                                <p class="mb-0 mt-2">Sertifikat dapat diunduh dalam bentuk digital melalui sistem setelah dinyatakan lulus.</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq14">
                                Bagaimana sistem penilaian magang?
                            </button>
                        </h2>
                        <div id="faq14" class="accordion-collapse collapse" data-bs-parent="#accordionSertifikat">
                            <div class="accordion-body">
                                Penilaian dilakukan berdasarkan:
                                <ul>
                                    <li><strong>Kehadiran (20%):</strong> Tingkat absensi dan ketepatan waktu</li>
                                    <li><strong>Kedisiplinan (20%):</strong> Kepatuhan terhadap aturan dan tata tertib</li>
                                    <li><strong>Kinerja (30%):</strong> Kualitas pekerjaan dan tanggung jawab</li>
                                    <li><strong>Sikap & Etika (20%):</strong> Perilaku dan komunikasi</li>
                                    <li><strong>Logbook & Laporan (10%):</strong> Kelengkapan dokumentasi</li>
                                </ul>
                                <p class="mb-0 mt-2">Kategori nilai: Sangat Baik (A), Baik (B), Cukup (C), Kurang (D)</p>
                            </div>
                        </div>
                    </div>

                    <div class="accordion-item">
                        <h2 class="accordion-header">
                            <button class="accordion-button collapsed" type="button" data-bs-toggle="collapse" data-bs-target="#faq15">
                                Berapa lama proses penerbitan sertifikat?
                            </button>
                        </h2>
                        <div id="faq15" class="accordion-collapse collapse" data-bs-parent="#accordionSertifikat">
                            <div class="accordion-body">
                                Proses penerbitan sertifikat:
                                <ul>
                                    <li>Evaluasi akhir dilakukan pada minggu terakhir magang</li>
                                    <li>Proses verifikasi dan approval: 7-14 hari kerja</li>
                                    <li>Sertifikat digital tersedia di dashboard peserta</li>
                                    <li>Sertifikat fisik dapat diambil di kantor (opsional)</li>
                                </ul>
                                <p class="mb-0 mt-2">Notifikasi akan dikirim via email saat sertifikat sudah siap.</p>
                            </div>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Contact Box -->
            <div class="contact-box" data-aos="zoom-in">
                <h4>Masih Ada Pertanyaan?</h4>
                <p>Jangan ragu untuk menghubungi kami. Tim kami siap membantu Anda!</p>
                <div class="contact-methods">
                    <div class="contact-method">
                        <i class="fas fa-phone"></i>
                        <p><strong>Telepon</strong><br>(0511) 3305270</p>
                    </div>
                    <div class="contact-method">
                        <i class="fas fa-envelope"></i>
                        <p><strong>Email</strong><br>magang@ptun-banjarmasin.go.id</p>
                    </div>
                    <div class="contact-method">
                        <i class="fab fa-whatsapp"></i>
                        <p><strong>WhatsApp</strong><br>0812-3456-7890</p>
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
                        <li><a href="faq.php">FAQ</a></li>
                    </ul>
                </div>
                <div class="col-lg-3 col-6 mb-4 mb-lg-0">
                    <h5 class="footer-title">Layanan</h5>
                    <ul class="footer-links">
                        <li><a href="pengumuman.php">Pengumuman</a></li>
                        <li><a href="../auth/login.php">Login</a></li>
                        <li><a href="../auth/register.php">Registrasi</a></li>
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