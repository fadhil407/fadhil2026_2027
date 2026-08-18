<?php

session_start();

// Inisialisasi Data Dummy / Database Sederhana dalam Session
if (!isset($_SESSION['announcements'])) {
    $_SESSION['announcements'] = [
        ['id' => 1, 'title' => 'PPDB & Pendaftaran Tahun Ajaran Aktif Telah Dibuka', 'date' => '11 Agu 2026', 'status' => 'Published']
    ];
}

// Handle Aksi POST (Create, Update, Delete, Login, Register)
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $action = $_POST['action'] ?? '';

    if ($action === 'login') {
        // Tentukan Username dan Password yang sah di sini
        $validUsername = "admin";
        $validPassword = "password123";

        // Ambil input dari form
        $username = trim($_POST['loginName'] ?? '');
        $password = $_POST['loginPassword'] ?? '';

        // Validasi kecocokan
        if ($username === $validUsername && $password === $validPassword) {
            $_SESSION['user'] = "Administrator"; // Nama ini akan tampil di Dashboard
            header("Location: " . $_SERVER['PHP_SELF'] . "?dashboard=1");
            exit;
        } else {
            // Jika salah, tampilkan alert Javascript dan kembalikan ke halaman utama
            echo "<script>
                    alert('Gagal masuk! Username atau Password salah.');
                    window.location.href = '" . $_SERVER['PHP_SELF'] . "';
                  </script>";
            exit;
        }
    }

    if ($action === 'logout') {
        unset($_SESSION['user']);
        header("Location: " . $_SERVER['PHP_SELF']);
        exit;
    }

    if ($action === 'save_crud') {
        $index = $_POST['editIndex'] ?? '';
        $title = trim($_POST['inputTitle'] ?? '');
        $date = trim($_POST['inputDate'] ?? '');
        $status = $_POST['inputStatus'] ?? 'Published';

        if (!empty($title) && !empty($date)) {
            if ($index === '') {
                // Create
                $newId = count($_SESSION['announcements']) + 1;
                $_SESSION['announcements'][] = [
                    'id' => $newId,
                    'title' => htmlspecialchars($title),
                    'date' => htmlspecialchars($date),
                    'status' => $status
                ];
            } else {
                // Update
                if (isset($_SESSION['announcements'][$index])) {
                    $_SESSION['announcements'][$index] = [
                        'id' => $_SESSION['announcements'][$index]['id'],
                        'title' => htmlspecialchars($title),
                        'date' => htmlspecialchars($date),
                        'status' => $status
                    ];
                }
            }
        }
        header("Location: " . $_SERVER['PHP_SELF'] . "?dashboard=1");
        exit;
    }

    if ($action === 'delete_crud') {
        $index = $_POST['deleteIndex'] ?? '';
        if ($index !== '' && isset($_SESSION['announcements'][$index])) {
            unset($_SESSION['announcements'][$index]);
            $_SESSION['announcements'] = array_values($_SESSION['announcements']); // Re-index array
        }
        header("Location: " . $_SERVER['PHP_SELF'] . "?dashboard=1");
        exit;
    }
}

$isLoggedIn = isset($_SESSION['user']);
$userName = $isLoggedIn ? $_SESSION['user'] : '';
$showDashboard = isset($_GET['dashboard']) && $isLoggedIn;

// Logika Ambil Pengumuman Berstatus 'Published' Terakhir
$latestAnnouncement = 'Belum Ada Pengumuman Terbaru';
if (!empty($_SESSION['announcements'])) {
    // Cari dari data terbaru (paling bawah)
    foreach (array_reverse($_SESSION['announcements']) as $ann) {
        if (isset($ann['status']) && $ann['status'] === 'Published') {
            $latestAnnouncement = $ann['title'];
            break;
        }
    }
}
?>
<!DOCTYPE html>
<html lang="id" class="scroll-smooth">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>SMK Sangkuriang 1 Cimahi | Sekolah Masa Depan, Siap Kerja & Berteknologi</title>
    
    <!-- Google Fonts -->
    <link rel="preconnect" href="https://fonts.googleapis.com">
    <link rel="preconnect" href="https://fonts.gstatic.com" crossorigin>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;500;600&family=Montserrat:wght@600;700;800&display=swap" rel="stylesheet">
    
    <!-- Tailwind CSS (CDN) -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            theme: {
                extend: {
                    colors: {
                        'milk-choco': '#7A4B3A',
                        'milk-choco-dark': '#5C382C',
                        'milk-choco-light': '#A6735E',
                        'formal-dark': '#1F2937',
                        'formal-gray': '#F3F4F6'
                    },
                    fontFamily: {
                        sans: ['Inter', 'sans-serif'],
                        heading: ['Montserrat', 'sans-serif'],
                    }
                }
            }
        }
    </script>
    <style>
        ::-webkit-scrollbar { width: 8px; }
        ::-webkit-scrollbar-track { background: #f1f1f1; }
        ::-webkit-scrollbar-thumb { background: #7A4B3A; border-radius: 4px; }
        ::-webkit-scrollbar-thumb:hover { background: #5C382C; }
        .hero-gradient {
            background: linear-gradient(135deg, #1F2937 0%, #5C382C 50%, #7A4B3A 100%);
        }
        @keyframes float {
            0%, 100% { transform: translateY(0px); }
            50% { transform: translateY(-10px); }
        }
        .animate-float {
            animation: float 4s ease-in-out infinite;
        }
    </style>
</head>
<body class="font-sans text-gray-700 antialiased bg-gray-50">

    <!-- Navbar -->
    <nav class="bg-white shadow-md fixed w-full z-50 top-0 transition-all duration-300">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex justify-between h-20">
                <div class="flex items-center">
                    <img src="https://files.catbox.moe/ohek1n.jpg" alt="Logo SMK Sangkuriang 1" class="h-12 w-12 object-contain mr-3 rounded-full border border-gray-200">
                    <div class="flex flex-col justify-center">
                        <span class="font-heading font-bold text-xl text-formal-dark leading-tight">SMK SANGKURIANG 1</span>
                        <span class="text-xs text-milk-choco font-semibold tracking-wider">KOTA CIMAHI</span>
                    </div>
                </div>
                <div class="hidden md:flex items-center space-x-6">
                    <a href="#beranda" class="text-sm font-semibold text-gray-600 hover:text-milk-choco transition">Beranda</a>
                    <a href="#profil" class="text-sm font-semibold text-gray-600 hover:text-milk-choco transition">Profil</a>
                    <a href="#akademik" class="text-sm font-semibold text-gray-600 hover:text-milk-choco transition">Jurusan</a>
                    <a href="#fasilitas" class="text-sm font-semibold text-gray-600 hover:text-milk-choco transition">Fasilitas</a>
                    <a href="#kontak" class="text-sm font-semibold text-gray-600 hover:text-milk-choco transition">Kontak</a>
                    
                    <?php if ($isLoggedIn): ?>
                        <a href="?dashboard=1" class="bg-formal-dark hover:bg-black text-white px-4 py-2 rounded-full text-sm font-semibold transition shadow-sm flex items-center gap-2">
                            Dashboard Admin
                        </a>
                    <?php else: ?>
                        <!-- Tombol Login -->
                        <button onclick="toggleAuthModal('login')" class="bg-milk-choco hover:bg-milk-choco-dark text-white px-4 py-2 rounded-full text-sm font-semibold transition shadow-sm flex items-center gap-2">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 16l-4-4m0 0l4-4m-4 4h14m-5 4v1a3 3 0 01-3 3H6a3 3 0 01-3-3V7a3 3 0 013-3h7a3 3 0 013 3v1"></path></svg>
                            Login
                        </button>
                    <?php endif; ?>
                </div>
            </div>
        </div>
    </nav>

    <!-- Hero Section dengan Gradasi Warna Menarik & Elegan -->
    <header id="beranda" class="relative pt-28 pb-24 md:pt-36 md:pb-32 flex items-center min-h-[92vh] overflow-hidden hero-gradient">
        
        <!-- Elemen Dekoratif Cahaya / Blur Background -->
        <div class="absolute -top-40 -left-40 w-96 h-96 bg-milk-choco-light rounded-full mix-blend-overlay filter blur-3xl opacity-40 animate-pulse"></div>
        <div class="absolute -bottom-40 -right-40 w-96 h-96 bg-amber-700 rounded-full mix-blend-overlay filter blur-3xl opacity-30"></div>

        <div class="relative z-10 max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 text-white w-full">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <!-- Kolom Teks Utama -->
                <div class="lg:col-span-7">
                    <div class="inline-flex items-center gap-2 bg-white/10 backdrop-blur-md border border-white/20 px-4 py-1.5 rounded-full text-xs font-semibold text-amber-200 mb-6 shadow-sm">
                        <span class="w-2 h-2 rounded-full bg-emerald-400 animate-ping"></span>
                        <!-- Teks Dinamis Tersinkronisasi dengan Dashboard -->
                        <?php echo $latestAnnouncement; ?>
                    </div>

                    <h1 class="font-heading text-4xl sm:text-5xl lg:text-6xl font-extrabold leading-tight mb-6 tracking-tight">
                        Membangun Generasi <span class="text-transparent bg-clip-text bg-gradient-to-r from-amber-200 to-orange-200">Unggul & Berteknologi</span>
                    </h1>
                    
                    <p class="text-lg md:text-xl font-light text-gray-200 mb-8 leading-relaxed border-l-4 border-amber-300 pl-4">
                        "Sekolah Masa Depan, Siap Kerja & Berteknologi" — Menggabungkan keahlian vokasi modern dan karakter profesional berstandar industri.
                    </p>
                    
                    <div class="flex flex-wrap gap-4">
                        <a href="#profil" class="inline-flex items-center bg-white text-formal-dark hover:bg-gray-100 font-semibold py-3.5 px-8 rounded-lg shadow-xl hover:shadow-2xl transition duration-300 transform hover:-translate-y-0.5">
                            Jelajahi Profil
                            <svg class="w-5 h-5 ml-2" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14 5l7 7m0 0l-7 7m7-7H3"></path></svg>
                        </a>
                        <a href="#akademik" class="inline-flex items-center bg-white/10 hover:bg-white/20 backdrop-blur-sm text-white border border-white/30 font-semibold py-3.5 px-8 rounded-lg transition duration-300">
                            Program Keahlian
                        </a>
                    </div>
                </div>

                <!-- Kolom Kartu Statistik / Visual Modern Mengapung -->
                <div class="lg:col-span-5 hidden lg:block">
                    <div class="relative animate-float">
                        <div class="bg-white/10 backdrop-blur-md border border-white/20 rounded-2xl p-6 shadow-2xl text-white">
                            <div class="flex items-center justify-between mb-6 border-b border-white/10 pb-4">
                                <div>
                                    <h3 class="font-heading font-bold text-lg">Keunggulan Vokasi</h3>
                                    <p class="text-xs text-gray-200">Standar Kompetensi Industri</p>
                                </div>
                                <span class="bg-amber-400 text-formal-dark text-xs font-bold px-3 py-1 rounded-full shadow-inner">Akreditasi A</span>
                            </div>
                            
                            <div class="grid grid-cols-2 gap-4">
                                <div class="bg-white/10 p-4 rounded-xl border border-white/10">
                                    <p class="text-2xl font-bold font-heading text-amber-300">4</p>
                                    <p class="text-xs text-gray-200 mt-1">Program Keahlian Unggulan</p>
                                </div>
                                <div class="bg-white/10 p-4 rounded-xl border border-white/10">
                                    <p class="text-2xl font-bold font-heading text-amber-300">100%</p>
                                    <p class="text-xs text-gray-200 mt-1">Siap Kerja & Wirausaha</p>
                                </div>
                                <div class="bg-white/10 p-4 rounded-xl border border-white/10">
                                    <p class="text-2xl font-bold font-heading text-amber-300">35+</p>
                                    <p class="text-xs text-gray-200 mt-1">Mitra Dunia Industri</p>
                                </div>
                                <div class="bg-white/10 p-4 rounded-xl border border-white/10">
                                    <p class="text-2xl font-bold font-heading text-amber-300">1988</p>
                                    <p class="text-xs text-gray-200 mt-1">Berpengalaman & Terpercaya</p>
                                </div>
                            </div>

                            <div class="mt-6 pt-4 border-t border-white/10 flex items-center justify-between text-xs text-gray-200">
                                <span>📍 Cimahi Utara, Jawa Barat</span>
                                <a href="#kontak" class="text-amber-300 hover:underline font-semibold">Hubungi Kami →</a>
                            </div>
                        </div>
                    </div>
                </div>

            </div>
        </div>
    </header>

    <!-- Profil & Identitas Section -->
    <section id="profil" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 lg:grid-cols-12 gap-12 items-center">
                
                <div class="lg:col-span-7">
                    <h2 class="font-heading text-3xl font-bold text-formal-dark mb-6">Sejarah & Akreditasi</h2>
                    <p class="text-gray-600 mb-6 leading-relaxed">
                        Berdiri sejak tahun <strong>1988</strong>, SMK Sangkuriang 1 Cimahi telah mendedikasikan diri untuk mencetak generasi muda yang kompeten, profesional, dan siap menghadapi tantangan dunia kerja modern. Kami berkomitmen menyediakan ekosistem pendidikan vokasi yang terintegrasi dengan kebutuhan industri.
                    </p>
                    <div class="flex items-center space-x-4 bg-formal-gray p-6 rounded-lg border-l-4 border-milk-choco">
                        <div class="bg-milk-choco text-white p-3 rounded-full">
                            <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 12l2 2 4-4m5.618-4.016A11.955 11.955 0 0112 2.944a11.955 11.955 0 01-8.618 3.04A12.02 12.02 0 003 9c0 5.591 3.824 10.29 9 11.622 5.176-1.332 9-6.03 9-11.622 0-1.042-.133-2.052-.382-3.016z"></path></svg>
                        </div>
                        <div>
                            <h4 class="font-heading font-bold text-lg text-formal-dark">Akreditasi A</h4>
                            <p class="text-sm text-gray-500">Nilai 94 (BAN-S/M 2022)</p>
                        </div>
                    </div>
                </div>

                <div class="lg:col-span-5">
                    <div class="bg-white p-8 rounded-xl shadow-xl border border-gray-100 relative overflow-hidden">
                        <div class="absolute top-0 right-0 w-24 h-24 bg-milk-choco rounded-bl-full opacity-10"></div>
                        <h3 class="font-heading text-xl font-bold text-formal-dark mb-4 border-b pb-2">Kepemimpinan</h3>
                        <div class="flex items-center mb-6">
                            <div class="w-16 h-16 bg-gray-100 rounded-full flex items-center justify-center text-milk-choco mr-4 font-bold text-xl border">
                                NR
                            </div>
                            <div>
                                <p class="text-xs text-gray-500 uppercase tracking-wider font-semibold">Kepala Sekolah</p>
                                <p class="font-heading font-bold text-lg text-milk-choco">Nasrullah Nurul Rohmat</p>
                            </div>
                        </div>
                        <h3 class="font-heading text-xl font-bold text-formal-dark mt-6 mb-4 border-b pb-2">Visi & Misi</h3>
                        <ul class="text-sm text-gray-600 space-y-2">
                            <li class="flex items-start"><svg class="w-4 h-4 text-milk-choco mr-2 mt-1 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg> Menghasilkan lulusan yang kompetitif di era digital.</li>
                            <li class="flex items-start"><svg class="w-4 h-4 text-milk-choco mr-2 mt-1 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg> Menyelaraskan kurikulum dengan industri (Link & Match).</li>
                            <li class="flex items-start"><svg class="w-4 h-4 text-milk-choco mr-2 mt-1 shrink-0" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M5 13l4 4L19 7"></path></svg> Mengembangkan karakter disiplin dan profesional.</li>
                        </ul>
                    </div>
                </div>

            </div>
        </div>
    </section>

    <!-- Jurusan (Akademik) Section -->
    <section id="akademik" class="py-20 bg-formal-gray">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="text-center mb-16">
                <h2 class="font-heading text-3xl font-bold text-formal-dark mb-4">Program Keahlian</h2>
                <div class="w-24 h-1 bg-milk-choco mx-auto"></div>
                <p class="mt-4 text-gray-600">4 Pilar Jurusan untuk Masa Depan Profesional</p>
            </div>
            
            <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-8">
                <div class="bg-white p-8 rounded-lg shadow-sm hover:shadow-xl transition-shadow duration-300 border-t-4 border-milk-choco group">
                    <div class="w-12 h-12 bg-milk-choco/10 rounded-lg flex items-center justify-center text-milk-choco mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="font-heading font-bold text-lg mb-2 text-formal-dark">PPLG</h3>
                    <p class="text-sm text-gray-500">Pengembangan Perangkat Lunak dan Gim. Fokus pada coding, web, dan software development.</p>
                </div>
                <div class="bg-white p-8 rounded-lg shadow-sm hover:shadow-xl transition-shadow duration-300 border-t-4 border-milk-choco group">
                    <div class="w-12 h-12 bg-milk-choco/10 rounded-lg flex items-center justify-center text-milk-choco mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M11 3.055A9.001 9.001 0 1020.945 13H11V3.055z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M20.488 9H15V3.512A9.025 9.025 0 0120.488 9z"></path></svg>
                    </div>
                    <h3 class="font-heading font-bold text-lg mb-2 text-formal-dark">Pemasaran</h3>
                    <p class="text-sm text-gray-500">Strategi marketing modern, digital marketing, dan manajemen bisnis ritel.</p>
                </div>
                <div class="bg-white p-8 rounded-lg shadow-sm hover:shadow-xl transition-shadow duration-300 border-t-4 border-milk-choco group">
                    <div class="w-12 h-12 bg-milk-choco/10 rounded-lg flex items-center justify-center text-milk-choco mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9 7h6m0 10v-3m-3 3h.01M9 17h.01M9 14h.01M12 14h.01M15 11h.01M12 11h.01M9 11h.01M7 21h10a2 2 0 002-2V5a2 2 0 00-2-2H7a2 2 0 00-2 2v14a2 2 0 002 2z"></path></svg>
                    </div>
                    <h3 class="font-heading font-bold text-lg mb-2 text-formal-dark">Akuntansi (AKL)</h3>
                    <p class="text-sm text-gray-500">Akuntansi dan Keuangan Lembaga. Pengelolaan administrasi keuangan dan perpajakan.</p>
                </div>
                <div class="bg-white p-8 rounded-lg shadow-sm hover:shadow-xl transition-shadow duration-300 border-t-4 border-milk-choco group">
                    <div class="w-12 h-12 bg-milk-choco/10 rounded-lg flex items-center justify-center text-milk-choco mb-4">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <h3 class="font-heading font-bold text-lg mb-2 text-formal-dark">Perkantoran (MPLB)</h3>
                    <p class="text-sm text-gray-500">Manajemen Perkantoran dan Layanan Bisnis. Tata kelola arsip dan administrasi profesional.</p>
                </div>
            </div>
        </div>
    </section>

    <!-- Fasilitas Section -->
    <section id="fasilitas" class="py-20 bg-white">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex flex-col md:flex-row justify-between items-end mb-12">
                <div>
                    <h2 class="font-heading text-3xl font-bold text-formal-dark mb-4">Fasilitas Institusi</h2>
                    <div class="w-24 h-1 bg-milk-choco"></div>
                </div>
                <p class="text-gray-500 mt-4 md:mt-0 text-sm max-w-sm text-right">Infrastruktur pendukung untuk mengoptimalkan kegiatan belajar mengajar berstandar industri.</p>
            </div>
            
            <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
                <div class="border border-gray-100 bg-gray-50 p-6 rounded-lg text-center hover:border-milk-choco transition group">
                    <div class="w-12 h-12 bg-milk-choco/10 rounded-full flex items-center justify-center text-milk-choco mx-auto mb-4 group-hover:bg-milk-choco group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M9.75 17L9 20l-1 1h8l-1-1-.75-3M3 13h18M5 17h14a2 2 0 002-2V5a2 2 0 00-2-2H5a2 2 0 00-2 2v10a2 2 0 002 2z"></path></svg>
                    </div>
                    <h4 class="font-semibold text-formal-dark">Lab Jurusan</h4>
                </div>
                <div class="border border-gray-100 bg-gray-50 p-6 rounded-lg text-center hover:border-milk-choco transition group">
                    <div class="w-12 h-12 bg-milk-choco/10 rounded-full flex items-center justify-center text-milk-choco mx-auto mb-4 group-hover:bg-milk-choco group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M12 6.253v13m0-13C10.832 5.477 9.246 5 7.5 5S4.168 5.477 3 6.253v13C4.168 18.477 5.754 18 7.5 18s3.332.477 4.5 1.253m0-13C13.168 5.477 14.754 5 16.5 5c1.747 0 3.332.477 4.5 1.253v13C19.832 18.477 18.247 18 16.5 18c-1.746 0-3.332.477-4.5 1.253"></path></svg>
                    </div>
                    <h4 class="font-semibold text-formal-dark">Perpustakaan</h4>
                </div>
                <div class="border border-gray-100 bg-gray-50 p-6 rounded-lg text-center hover:border-milk-choco transition group">
                    <div class="w-12 h-12 bg-milk-choco/10 rounded-full flex items-center justify-center text-milk-choco mx-auto mb-4 group-hover:bg-milk-choco group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M19 21V5a2 2 0 00-2-2H7a2 2 0 00-2 2v16m14 0h2m-2 0h-5m-9 0H3m2 0h5M9 7h1m-1 4h1m4-4h1m-1 4h1m-5 10v-5a1 1 0 011-1h2a1 1 0 011 1v5m-4 0h4"></path></svg>
                    </div>
                    <h4 class="font-semibold text-formal-dark">Tefa</h4>
                </div>
                <div class="border border-gray-100 bg-gray-50 p-6 rounded-lg text-center hover:border-milk-choco transition group">
                    <div class="w-12 h-12 bg-milk-choco/10 rounded-full flex items-center justify-center text-milk-choco mx-auto mb-4 group-hover:bg-milk-choco group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M3 12l2-2m0 0l7-7 7 7M5 10v10a1 1 0 001 1h3m10-11l2 2m-2-2v10a1 1 0 01-1 1h-3m-6 0a1 1 0 001-1v-4a1 1 0 011-1h2a1 1 0 011 1v4a1 1 0 001 1m-6 0h6"></path></svg>
                    </div>
                    <h4 class="font-semibold text-formal-dark">Mushola</h4>
                </div>
                <div class="border border-gray-100 bg-gray-50 p-6 rounded-lg text-center hover:border-milk-choco transition group">
                    <div class="w-12 h-12 bg-milk-choco/10 rounded-full flex items-center justify-center text-milk-choco mx-auto mb-4 group-hover:bg-milk-choco group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M14.752 11.168l-3.197-2.132A1 1 0 0010 9.87v4.263a1 1 0 001.555.832l3.197-2.132a1 1 0 000-1.664z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M21 12a9 9 0 11-18 0 9 9 0 0118 0z"></path></svg>
                    </div>
                    <h4 class="font-semibold text-formal-dark">Lapangan Olahraga</h4>
                </div>
                <div class="border border-gray-100 bg-gray-50 p-6 rounded-lg text-center hover:border-milk-choco transition group">
                    <div class="w-12 h-12 bg-milk-choco/10 rounded-full flex items-center justify-center text-milk-choco mx-auto mb-4 group-hover:bg-milk-choco group-hover:text-white transition">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M8.111 16.404a5.5 5.5 0 017.778 0M12 20h.01m-7.08-7.071c3.904-3.905 10.236-3.905 14.14 0M1.394 9.393c5.857-5.857 15.355-5.857 21.213 0"></path></svg>
                    </div>
                    <h4 class="font-semibold text-formal-dark">Wi-Fi</h4>
                </div>
            </div>
        </div>
    </section>

    <!-- Footer / Kontak -->
    <footer id="kontak" class="bg-formal-dark text-white pt-16 pb-8">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12 mb-12">
                
                <div>
                    <div class="flex items-center mb-6">
                        <img src="https://files.catbox.moe/ohek1n.jpg" alt="Logo" class="h-10 w-10 object-contain mr-3 bg-white rounded-full p-1 border">
                        <span class="font-heading font-bold text-xl">SMK SANGKURIANG 1</span>
                    </div>
                    <ul class="space-y-4 text-sm text-gray-300">
                        <li class="flex items-start">
                            <span class="mt-1 mr-3 text-milk-choco-light w-5 text-center font-bold">📍</span>
                            <span>Jl. Sangkuriang No. 76, Cipageran, Kec. Cimahi Utara,<br>Kota Cimahi, Jawa Barat 40511</span>
                        </li>
                        <li class="flex items-center">
                            <span class="mr-3 text-milk-choco-light w-5 text-center font-bold">📞</span>
                            <span>(022) 6651173</span>
                        </li>
                        <li class="flex items-center">
                            <span class="mr-3 text-milk-choco-light w-5 text-center font-bold">✉️</span>
                            <span>smk.sangkuriang.1.cimahi@gmail.com</span>
                        </li>
                    </ul>
                </div>

                <!-- Bagian Google Maps & Tombol Redirect Google Maps -->
                <div class="flex flex-col gap-4">
                    <div class="h-64 rounded-lg overflow-hidden shadow-lg border border-gray-700">
                        <iframe 
                            src="https://www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d3961.2721677334757!2d107.53637297499632!3d-6.857943093128919!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x2e68e4693a74378f%3A0xc3b8ab961dae6c8!2sSMK%20Sangkuriang%201%20Cimahi!5e0!3m2!1sid!2sid!4v1700000000000!5m2!1sid!2sid" 
                            width="100%" height="100%" style="border:0;" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade">
                        </iframe>
                    </div>
                    
                    <div class="flex justify-end">
                        <a href="https://www.google.com/maps/place/SMK+SANGKURIANG+1+CIMAHI/@-6.8648681,107.5373769,17z/data=!3m1!4b1!4m6!3m5!1s0x2e68e468bf2e9f3d:0xe7a0cce9a81e23b3!8m2!3d-6.8648734!4d107.5399518!16s%2Fg%2F1hm3wxvc7?hl=id&entry=ttu&g_ep=EgoyMDI2MDgwNS4xIKXMDSoASAFQAw%3D%3D" 
                           target="_blank" 
                           rel="noopener noreferrer" 
                           class="inline-flex items-center gap-2 bg-milk-choco hover:bg-milk-choco-dark text-white px-4 py-2 rounded text-sm font-semibold transition shadow-md">
                            <svg class="w-4 h-4" fill="none" stroke="currentColor" stroke-width="2" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" d="M17.657 16.657L13.414 20.9a1.998 1.998 0 01-2.827 0l-4.244-4.243a8 8 0 1111.314 0z"></path><path stroke-linecap="round" stroke-linejoin="round" d="M15 11a3 3 0 11-6 0 3 3 0 016 0z"></path></svg>
                            Buka di Maps ↗
                        </a>
                    </div>
                </div>

            </div>
            
            <div class="border-t border-gray-700 pt-8 flex flex-col md:flex-row justify-between items-center text-xs text-gray-400">
                <p>&copy; 2026 SMK Sangkuriang 1 Cimahi. All Rights Reserved.</p>
            </div>
        </div>
    </footer>

    <!-- ========================================== -->
    <!-- MODAL AREA (LOGIN & REGISTER)              -->
    <!-- ========================================== -->

    <!-- Modal Login -->
    <div id="loginModal" class="fixed inset-0 bg-black bg-opacity-70 z-[100] hidden flex items-center justify-center backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-md overflow-hidden relative">
            <button onclick="closeModals()" class="absolute top-4 right-4 text-gray-400 hover:text-red-500">✕</button>
            <div class="p-8">
                <div class="text-center mb-6">
                    <img src="https://files.catbox.moe/ohek1n.jpg" alt="Logo" class="h-12 w-12 mx-auto mb-2 rounded-full border object-contain">
                    <h2 class="font-heading font-bold text-2xl text-formal-dark">Portal Administrator</h2>
                    <p class="text-xs text-gray-500">Masuk menggunakan Akun Terdaftar</p>
                </div>
                <form action="" method="POST">
                    <input type="hidden" name="action" value="login">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Username</label>
                        <input type="text" name="loginName" placeholder="Masukkan username (contoh: admin)" class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-milk-choco outline-none" required>
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" name="loginPassword" placeholder="••••••••" class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-milk-choco outline-none" required>
                    </div>
                    <button type="submit" class="w-full bg-formal-dark hover:bg-black text-white font-semibold py-2 rounded transition">Masuk Sistem</button>
                </form>
            </div>
            <div class="bg-gray-50 px-8 py-4 border-t text-center">
                <p class="text-xs text-gray-500">Belum punya akun? <button onclick="switchToRegister()" class="text-milk-choco font-semibold hover:underline">Daftar di sini</button></p>
            </div>
        </div>
    </div>

    <!-- Modal Register -->
    <div id="registerModal" class="fixed inset-0 bg-black bg-opacity-70 z-[100] hidden flex items-center justify-center backdrop-blur-sm transition-opacity">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-md overflow-hidden relative">
            <button onclick="closeModals()" class="absolute top-4 right-4 text-gray-400 hover:text-red-500">✕</button>
            <div class="p-8">
                <div class="text-center mb-6">
                    <img src="https://files.catbox.moe/ohek1n.jpg" alt="Logo" class="h-12 w-12 mx-auto mb-2 rounded-full border object-contain">
                    <h2 class="font-heading font-bold text-2xl text-formal-dark">Registrasi Akun</h2>
                    <p class="text-xs text-gray-500">Daftarkan akun staf / administrator baru</p>
                </div>
                <form onsubmit="handleRegisterSubmit(event)">
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Nama Lengkap</label>
                        <input type="text" id="regName" placeholder="Masukkan nama lengkap" class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-milk-choco outline-none" required>
                    </div>
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Email</label>
                        <input type="email" placeholder="email@sekolah.sch.id" class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-milk-choco outline-none" required>
                    </div>
                    <div class="mb-6">
                        <label class="block text-sm font-medium text-gray-700 mb-1">Password</label>
                        <input type="password" placeholder="••••••••" class="w-full px-4 py-2 border border-gray-300 rounded focus:ring-2 focus:ring-milk-choco outline-none" required>
                    </div>
                    <button type="submit" class="w-full bg-milk-choco hover:bg-milk-choco-dark text-white font-semibold py-2 rounded transition">Daftar Sekarang</button>
                </form>
            </div>
            <div class="bg-gray-50 px-8 py-4 border-t text-center">
                <p class="text-xs text-gray-500">Sudah punya akun? <button onclick="switchToLogin()" class="text-milk-choco font-semibold hover:underline">Login di sini</button></p>
            </div>
        </div>
    </div>

    <!-- UI Dashboard CRUD PHP Server-Side -->
    <div id="dashboardUI" class="fixed inset-0 bg-gray-100 z-[110] <?php echo $showDashboard ? 'flex' : 'hidden'; ?> flex-col">
        <div class="bg-formal-dark text-white h-16 flex justify-between items-center px-6 shadow-md">
            <div class="font-heading font-bold flex items-center gap-3">
                <img src="https://files.catbox.moe/ohek1n.jpg" class="h-8 w-8 rounded-full border bg-white object-contain" alt="Logo">
                Admin Panel - SMK Sangkuriang 1
            </div>
            <div class="flex items-center gap-4">
                <span class="text-sm font-medium"><?php echo htmlspecialchars($userName); ?></span>
                <form action="" method="POST" class="inline">
                    <input type="hidden" name="action" value="logout">
                    <button type="submit" class="bg-red-600 hover:bg-red-700 px-3 py-1.5 text-xs rounded transition text-white font-semibold">
                        Logout
                    </button>
                </form>
            </div>
        </div>
        
        <div class="p-8 flex-1 overflow-y-auto">
            <div class="max-w-6xl mx-auto">
                <div class="flex justify-between items-center mb-6">
                    <div>
                        <h2 class="text-2xl font-bold font-heading text-gray-800">Manajemen Data Berita & Pengumuman</h2>
                        <p class="text-xs text-gray-500">Data tersimpan dan diproses secara aman menggunakan PHP Server Session.</p>
                    </div>
                    <div class="flex gap-3">
                        <a href="<?php echo strtok($_SERVER["REQUEST_URI"], '?'); ?>" class="bg-gray-600 hover:bg-gray-700 text-white px-4 py-2 rounded shadow text-sm font-semibold transition">
                            ← Kembali ke Website
                        </a>
                        <button onclick="openFormModal('add')" class="bg-milk-choco hover:bg-milk-choco-dark text-white px-4 py-2 rounded shadow text-sm font-semibold transition">
                            + Tambah Data (Create)
                        </button>
                    </div>
                </div>

                <div class="bg-white rounded-lg shadow-sm border border-gray-200 overflow-hidden">
                    <table class="w-full text-left border-collapse">
                        <thead>
                            <tr class="bg-gray-50 text-gray-600 text-sm border-b">
                                <th class="py-3 px-4 w-12">ID</th>
                                <th class="py-3 px-4">Judul Informasi</th>
                                <th class="py-3 px-4">Tanggal Publish</th>
                                <th class="py-3 px-4">Status</th>
                                <th class="py-3 px-4 text-center">Aksi</th>
                            </tr>
                        </thead>
                        <tbody class="text-sm">
                            <?php if (empty($_SESSION['announcements'])): ?>
                                <tr><td colspan="5" class="py-4 text-center text-gray-400">Belum ada data informasi.</td></tr>
                            <?php else: ?>
                                <?php foreach ($_SESSION['announcements'] as $idx => $item): ?>
                                    <tr class="border-b hover:bg-gray-50">
                                        <td class="py-3 px-4"><?php echo $idx + 1; ?></td>
                                        <td class="py-3 px-4 font-medium"><?php echo $item['title']; ?></td>
                                        <td class="py-3 px-4"><?php echo $item['date']; ?></td>
                                        <td class="py-3 px-4">
                                            <?php if ($item['status'] === 'Published'): ?>
                                                <span class="bg-green-100 text-green-700 px-2 py-1 rounded text-xs">Published</span>
                                            <?php else: ?>
                                                <span class="bg-yellow-100 text-yellow-700 px-2 py-1 rounded text-xs">Draft</span>
                                            <?php endif; ?>
                                        </td>
                                        <td class="py-3 px-4 text-center space-x-3">
                                            <button onclick="openFormModal('edit', '<?php echo $idx; ?>', '<?php echo addslashes($item['title']); ?>', '<?php echo addslashes($item['date']); ?>', '<?php echo $item['status']; ?>')" class="text-blue-600 hover:text-blue-800 font-medium">Edit</button>
                                            <form action="" method="POST" class="inline" onsubmit="return confirm('Apakah Anda yakin ingin menghapus data ini?');">
                                                <input type="hidden" name="action" value="delete_crud">
                                                <input type="hidden" name="deleteIndex" value="<?php echo $idx; ?>">
                                                <button type="submit" class="text-red-600 hover:text-red-800 font-medium">Hapus</button>
                                            </form>
                                        </td>
                                    </tr>
                                <?php endforeach; ?>
                            <?php endif; ?>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Modal Form CRUD PHP (Create & Update) -->
    <div id="crudModal" class="fixed inset-0 bg-black bg-opacity-70 z-[120] hidden flex items-center justify-center backdrop-blur-sm">
        <div class="bg-white rounded-lg shadow-2xl w-full max-w-lg overflow-hidden relative p-6">
            <button onclick="closeCrudModal()" class="absolute top-4 right-4 text-gray-400 hover:text-red-500">✕</button>
            <h3 id="crudModalTitle" class="font-heading font-bold text-xl text-formal-dark mb-4">Tambah Data Baru</h3>
            <form action="" method="POST">
                <input type="hidden" name="action" value="save_crud">
                <input type="hidden" id="editIndex" name="editIndex" value="">
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Judul Informasi</label>
                    <input type="text" id="inputTitle" name="inputTitle" placeholder="Masukkan judul pengumuman/berita" class="w-full px-4 py-2 border rounded focus:ring-2 focus:ring-milk-choco outline-none" required>
                </div>
                <div class="mb-4">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Tanggal Publish</label>
                    <input type="text" id="inputDate" name="inputDate" placeholder="Contoh: 11 Agu 2026" class="w-full px-4 py-2 border rounded focus:ring-2 focus:ring-milk-choco outline-none" required>
                </div>
                <div class="mb-6">
                    <label class="block text-sm font-medium text-gray-700 mb-1">Status</label>
                    <select id="inputStatus" name="inputStatus" class="w-full px-4 py-2 border rounded focus:ring-2 focus:ring-milk-choco outline-none">
                        <option value="Published">Published</option>
                        <option value="Draft">Draft</option>
                    </select>
                </div>
                <div class="flex justify-end gap-3">
                    <button type="button" onclick="closeCrudModal()" class="px-4 py-2 bg-gray-200 hover:bg-gray-300 text-gray-700 text-sm font-semibold rounded">Batal</button>
                    <button type="submit" class="px-4 py-2 bg-milk-choco hover:bg-milk-choco-dark text-white text-sm font-semibold rounded">Simpan Data</button>
                </div>
            </form>
        </div>
    </div>

    <!-- Script Manajemen Interaksi Frontend & Modal -->
    <script>
        function toggleAuthModal(type) {
            closeModals();
            if(type === 'login') {
                document.getElementById('loginModal').classList.remove('hidden');
            } else {
                document.getElementById('registerModal').classList.remove('hidden');
            }
        }

        function closeModals() {
            document.getElementById('loginModal').classList.add('hidden');
            document.getElementById('registerModal').classList.add('hidden');
        }

        function switchToRegister() {
            closeModals();
            document.getElementById('registerModal').classList.remove('hidden');
        }

        function switchToLogin() {
            closeModals();
            document.getElementById('loginModal').classList.remove('hidden');
        }

        function handleRegisterSubmit(e) {
            e.preventDefault();
            alert("Registrasi berhasil! Silakan login menggunakan nama lengkap Anda.");
            switchToLogin();
        }

        function openFormModal(mode, index = '', title = '', date = '11 Agu 2026', status = 'Published') {
            document.getElementById('crudModal').classList.remove('hidden');
            if (mode === 'add') {
                document.getElementById('crudModalTitle').innerText = 'Tambah Data Baru (Create)';
                document.getElementById('editIndex').value = '';
                document.getElementById('inputTitle').value = '';
                document.getElementById('inputDate').value = '11 Agu 2026';
                document.getElementById('inputStatus').value = 'Published';
            } else if (mode === 'edit') {
                document.getElementById('crudModalTitle').innerText = 'Ubah Data Informasi (Update)';
                document.getElementById('editIndex').value = index;
                document.getElementById('inputTitle').value = title;
                document.getElementById('inputDate').value = date;
                document.getElementById('inputStatus').value = status;
            }
        }

        function closeCrudModal() {
            document.getElementById('crudModal').classList.add('hidden');
        }
    </script>
</body>
</html> 