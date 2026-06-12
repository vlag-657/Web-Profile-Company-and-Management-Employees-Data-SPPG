<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Program MBG - Makan Bergizi Gratis</title>

    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.11.3/font/bootstrap-icons.min.css">
    <style>
        /* ==========================================
           1. GAYA GLOBAL (Untuk seluruh halaman)
           ========================================== */
        * {
            margin: 0;
            padding: 0;
            box-sizing: border-box; /* Membuat ukuran padding tidak merusak lebar elemen */
            font-family: Arial, sans-serif; /* Menggunakan font standar yang ada di semua komputer */
        }

        body {
            background-color: #f9f9f9; /* Warna abu-abu sangat muda untuk latar belakang */
            color: #000000; /* Warna teks abu-abu gelap agar nyaman dibaca */
            line-height: 1.6; /* Jarak antar baris teks */
        }

        /* Container untuk membungkus konten agar rapi di tengah halaman */
        .container {
            width: 90%;
            max-width: 1000px;
            margin: 0 auto; /* Margin auto kiri & kanan membuat konten berada di tengah */
            padding: 20px 0;
        }

        /* ==========================================
           2. NAVIGASI (Menu Atas)
           ========================================== */
        nav {
            background-color: #071e49; /* Biru Navy khas BGN */
            padding: 15px 0;
            position: sticky; /* Membuat menu tetap menempel di atas saat di-scroll */
            top: 0;
            z-index: 100;
        }

        .nav-container {
            display: flex; /* Menyusun logo dan menu secara berjejer ke samping */
            justify-content: space-between; /* Logo di kiri, menu di kanan */
            align-items: center; /* Membuat teks sejajar secara vertikal */
            width: 90%;
            max-width: 1000px;
            margin: 0 auto;
        }

        .nav-logo {
            color: #ffffff;
            font-size: 20px;
            font-weight: bold;
            text-decoration: none;
        }

        .nav-logo span {
            color: #d1b06c; /* Warna emas untuk kata kedua */
        }

        .nav-menu {
            display: flex;
            list-style: none; /* Menghilangkan titik/bullet bawaan ul */
            gap: 20px; /* Jarak antar menu */
        }

        .nav-menu a {
            color: #ffffff;
            text-decoration: none; /* Menghilangkan garis bawah pada link */
            font-size: 14px;
            font-weight: bold;
        }

        .nav-menu a:hover {
            color: #92d05d; /* Berubah menjadi hijau terang saat kursor diarahkan ke menu */
        }

        /* ==========================================
           3. HERO BANNER (Bagian Selamat Datang)
           ========================================== */
        header {
            background-color: #ffffff; /* Warna biru muda untuk latar belakang hero */  
            color: #000000;
            text-align: center;
            padding: 80px 20px;
            background-image: #ffffff;;
            background-size: cover;
            background-position: center;
        }

        header h1 {
            font-size: 36px;
            margin-bottom: 15px;
        }

        header p {
            font-size: 18px;
            max-width: 600px;
            margin: 0 auto 25px; /* Margin bawah 25px untuk memberi jarak dengan tombol */
            color: #000000;
        }

        /* Tombol Sederhana */
        .btn {
            display: inline-block;
            background-color: #071e49; /* Biru gelap */
            color: #ffffff; /* Teks putih */
            padding: 12px 24px;
            text-decoration: none;
            font-weight: bold;
            border-radius: 5px; /* Membuat sudut tombol sedikit melengkung */
        }

        .btn:hover {
            background-color: #092964; /* Warna hijau sedikit lebih terang saat di-hover */
        }

        /* ==========================================
           4. BAGIAN TENTANG (Profil Lembaga)
           ========================================== */
        .section-title {
            text-align: center;
            margin-top: 50px;
            margin-bottom: 30px;
            font-size: 28px;
            color: #071e49;
        }

        /* Garis pemisah di bawah judul */
        .section-title::after {
            content: '';
            display: block;
            width: 50px;
            height: 3px;
            background-color: #92d05d;
            margin: 10px auto 0;
        }

        .about-box {
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            border: 1px solid #eeeeee;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05); /* Bayangan halus */
            margin-bottom: 40px;
        }

        .about-box p {
            margin-bottom: 15px;
            line-height: 1.8;
        }

        /* ==========================================
           5. BAGIAN VISI & MISI
           ========================================== */
        .visimisi-grid {
            display: flex;
            flex-direction: column;
            gap: 20px;
            margin-bottom: 40px;
        }

        .card {
            background-color: #ffffff;
            padding: 25px;
            border-radius: 8px;
            border-left: 5px solid #071e49; /* Garis vertikal di sebelah kiri kartu */
            box-shadow: 0 2px 4px rgba(0,0,0,0.05);
        }

        .card-title {
            color: #071e49;
            font-size: 20px;
            margin-bottom: 10px;
            font-weight: bold;
        }

        .misi-list {
            padding-left: 20px; /* Memberi ruang untuk nomor daftar */
        }

        .misi-list li {
            margin-bottom: 10px;
        }

        /* ==========================================
           6. FILOSOFI LOGO (Dibuat Vertikal Sederhana)
           ========================================== */
        .logo-section {
            display: flex;
            flex-wrap: wrap; /* Agar otomatis turun ke bawah pada layar kecil */
            gap: 30px;
            background-color: #ffffff;
            padding: 30px;
            border-radius: 8px;
            align-items: center;
            margin-bottom: 40px;
        }

        .logo-img-box {
            flex: 1; /* Mengisi ruang kosong */
            min-width: 250px;
            text-align: center;
        }

        .logo-img-box img {
            max-width: 200px;
            height: auto;
        }

        .logo-desc-box {
            flex: 2; /* Mengisi ruang 2 kali lebih besar dari box gambar */
            min-width: 300px;
        }

        .logo-element {
            margin-bottom: 15px;
        }

        .logo-element strong {
            color: #071e49;
        }

        /* ==========================================
           7. STRUKTUR PEJABAT (Grid Sederhana)
           ========================================== */
        .pejabat-grid {
            display: grid;
            /* Membuat grid otomatis membagi kolom dengan lebar minimal 220px */
            grid-template-columns: repeat(auto-fill, minmax(220px, 1fr));
            gap: 20px;
            margin-bottom: 40px;
        }

        .pejabat-card {
            background-color: #ffffff;
            border: 1px solid #dddddd;
            border-radius: 8px;
            padding: 20px;
            text-align: center;
        }

        .pejabat-icon {
            width: 60px;
            height: 60px;
            background-color: #071e49;
            color: #ffffff;
            border-radius: 50%;
            display: flex;
            align-items: center;
            justify-content: center;
            font-size: 20px;
            font-weight: bold;
            margin: 0 auto 15px; /* Berada di tengah dan margin bawah 15px */
        }

        .pejabat-name {
            font-size: 16px;
            font-weight: bold;
            color: #071e49;
            margin-bottom: 5px;
        }

        .pejabat-role {
            font-size: 13px;
            color: #d1b06c; /* Warna emas */
            font-weight: bold;
            margin-bottom: 10px;
        }

        .pejabat-desc {
            font-size: 12px;
            color: #666666;
        }

        /* ==========================================
           8. FOOTER (Bagian Bawah Halaman)
           ========================================== */
        footer {
            background-color: #030d22;
            color: #aaaaaa;
            text-align: center;
            padding: 30px 20px;
            margin-top: 50px;
            font-size: 14px;
        }

        footer a {
            color: #92d05d;
            text-decoration: none;
        }

        footer a:hover {
            text-decoration: underline;
        }
        /* ==========================================
           9. MAP (Lokasi)
           ========================================== */
        .map-box {
            background-color: #ffffff;
            padding: 10px;
            border-radius: 8px;
            border: 1px solid #dddddd;
            box-shadow: 0 4px 6px rgba(0,0,0,0.05);
            margin-bottom: 40px;
        }

        .map-box iframe {
            width: 100%;
            height: 400px;
            border: none;
            border-radius: 4px; /* Membuat sudut peta sedikit melengkung */
        }
    </style>
</head>
<body>

<!-- navbar -->
<nav class="navbar navbar-expand-lg navbar-light bg-light shadow-sm">
    <div class="container">
        <a class="navbar-brand fw-bold" href="/">
            <img src="{{ asset('images/BGN_LOGO.png') }}" alt="LOGO BGN" height="50">
        </a>
        <div class="ms-auto">
            @auth
                <a href="{{ route('dashboard') }}" class="btn btn-primary me-2">Dashboard</a>
                <form method="POST" action="{{ route('logout') }}" class="d-inline">
                    @csrf
                    <button type="submit" class="btn btn-outline-danger">Logout</button>
                </form>
            @else
                <a href="{{ route('karyawan.login') }}" class="btn btn-outline-primary me-3">Login Karyawan</a> 
                <a href="{{ route('login') }}" class="btn btn-outline-success">Login Admin</a>
            @endauth
        </div>
    </div>
</nav>

<!-- konten -->
<div class="text-center">

    <div class="text-center">
        <h1>Selamat Datang di Program Makan Bergizi Gratis (MBG)</h1>
        <p class="lead"></p>
        <img src="https://bgn.go.id/logo-bgn.png" style="width: 100px; height: auto" alt="MBG">
    </div>
        
    <!-- KONTEN UTAMA HALAMAN -->
     <header>
        <h1>Membangun Bangsa yang Lebih Sehat</h1>
        <p>Website Resmi Profil Singkat Badan Gizi Nasional Republik Indonesia. Dibentuk berdasarkan Perpres No. 83 Tahun 2024.</p>
        <a href="#tentang" class="btn">Pelajari Lebih Lanjut</a>
    </header>
    <div class="container">
<!-- 7. BAGIAN LOKASI MAP -->
        <section id="lokasi">
            <h2 class="section-title">Lokasi Kami</h2>
            <div class="map-box">
                <!-- Kode Iframe dari Google Maps -->
                <iframe src="//www.google.com/maps/embed?pb=!1m18!1m12!1m3!1d1535.2952045175787!2d35.23260890083039!3d31.776748827071234!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!3m3!1m2!1s0x150329c939ceab8f%3A0x83ad5efed1777179!2sTembok%20Ratapan!5e0!3m2!1sid!2sid!4v1780631394463!5m2!1sid!2sid" allowfullscreen="" loading="lazy" referrerpolicy="no-referrer-when-downgrade"></iframe>
            </div>
        </section>
        <!-- 3. BAGIAN TENTANG -->
        <section id="tentang">
            <h2 class="section-title">Tentang Lembaga</h2>
            <div class="about-box">
                <p>
                    <strong>Badan Gizi Nasional (BGN)</strong> adalah lembaga pemerintah nonkementerian yang dibentuk pada tahun 2024. Lembaga ini berada langsung di bawah koordinasi dan bertanggung jawab kepada Presiden Republik Indonesia.
                </p>
                <p>
                    Tugas utama BGN adalah melaksanakan pemenuhan gizi nasional di Indonesia. Sasaran utamanya meliputi anak-anak sekolah (dari PAUD, SD, SMP, SMA, hingga pesantren), anak balita, ibu hamil, serta ibu menyusui. Langkah ini diambil untuk mempersiapkan Generasi Emas Indonesia 2045.
                </p>
            </div>
        </section>

        <!-- 4. BAGIAN VISI & MISI -->
        <section id="visi-misi">
            <h2 class="section-title">Visi & Misi</h2>
            <div class="visimisi-grid">
                <!-- Kartu Visi -->
                <div class="card">
                    <div class="card-title">Visi</div>
                    <p><em>"Membangun Bangsa yang Lebih Sehat"</em></p>
                </div>
                <!-- Kartu Misi -->
                <div class="card">
                    <div class="card-title">Misi BGN</div>
                    <ol class="misi-list">
                        <li><strong>Edukasi Hidup Sehat:</strong> Meningkatkan kesadaran masyarakat tentang pola makan sehat.</li>
                        <li><strong>Ketahanan Gizi:</strong> Membangun ketahanan gizi nasional yang tangguh dan profesional.</li>
                        <li><strong>Tata Kelola Transparan:</strong> Mewujudkan program gizi yang adil dan terbuka bagi seluruh rakyat.</li>
                    </ol>
                </div>
            </div>
        </section>

        <!-- 5. BAGIAN ARTI LOGO -->
        <section id="logo">
            <h2 class="section-title">Arti & Filosofi Logo</h2>
            <div class="logo-section">
                <!-- Box Kiri: Gambar Logo -->
                <div class="logo-img-box">
                    <img src="assets/logo.png" alt="Logo Badan Gizi Nasional">
                </div>
                <!-- Box Kanan: Penjelasan Makna -->
                <div class="logo-desc-box">
                    <div class="logo-element">
                        <strong>1. Garuda Pancasila:</strong> Melambangkan sikap dasar lembaga yang tangguh, kuat, dan berasaskan Pancasila.
                    </div>
                    <div class="logo-element">
                        <strong>2. Lingkaran Emas:</strong> Melambangkan esensi kemakmuran dan persatuan dalam mewujudkan gizi nasional yang adil.
                    </div>
                    <div class="logo-element">
                        <strong>3. Anak-Anak Emas:</strong> Simbol anak-anak penerus bangsa menuju Generasi Emas 2045 yang sehat dan cerdas.
                    </div>
                    <div class="logo-element">
                        <strong>4. Daun Terbuka:</strong> Melambangkan keterbukaan lembaga untuk melayani dan berkolaborasi dengan semua pihak.
                    </div>
                </div>
            </div>
        </section>

        <!-- 6. BAGIAN DAFTAR PEJABAT -->
        <section id="struktur">
            <h2 class="section-title">Jajaran Pejabat BGN</h2>
            <div class="pejabat-grid">
                <!-- Pejabat 1 -->
                <div class="pejabat-card">
                    <div class="pejabat-icon">DH</div>
                    <div class="pejabat-name">Prof. Dadan Hindayana</div>
                    <div class="pejabat-role">Kepala Badan</div>
                    <div class="pejabat-desc">Pakar dari IPB yang dipercaya memimpin visi perbaikan gizi nasional.</div>
                </div>
                <!-- Pejabat 2 -->
                <div class="pejabat-card">
                    <div class="pejabat-icon">LP</div>
                    <div class="pejabat-name">Lodewyk Pusung</div>
                    <div class="pejabat-role">Wakil Kepala</div>
                    <div class="pejabat-desc">Bertanggung jawab pada pengembangan organisasi dan hubungan lembaga.</div>
                </div>
                <!-- Pejabat 3 -->
                <div class="pejabat-card">
                    <div class="pejabat-icon">SS</div>
                    <div class="pejabat-name">Sonny Sonjaya</div>
                    <div class="pejabat-role">Wakil Kepala</div>
                    <div class="pejabat-desc">Memimpin operasional penyaluran gizi dan dapur gizi nasional.</div>
                </div>
                <!-- Pejabat 4 -->
                <div class="pejabat-card">
                    <div class="pejabat-icon">ND</div>
                    <div class="pejabat-name">Nanik S. Deyang</div>
                    <div class="pejabat-role">Wakil Kepala</div>
                    <div class="pejabat-desc">Mengurus komunikasi publik dan investigasi aduan lapangan.</div>
                </div>
            </div>
        </section>

    </div>

    <!-- 7. BAGIAN FOOTER -->
    <footer>
        <p>&copy; 2026 Badan Gizi Nasional Republik Indonesia.</p>
        <p>Dibuat secara sederhana untuk pembelajaran pemula. Kunjungi <a href="https://bgn.go.id" target="_blank">bgn.go.id</a> untuk info lengkap.</p>
    </footer>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0-alpha1/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>