<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PerpuGo - Akses Literasi Tanpa Batas</title>
    <link rel="stylesheet" href="{{ asset('css/landing.css') }}">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>
<body>
    <nav class="navbar">
        <div class="logo">
            <i class="fas fa-book-reader"></i> PerpusGo
        </div>
        <ul class="nav-links">
            <li><a href="#">Beranda</a></li>
            <li><a href="#features">Fitur</a></li>
            <li><a href="#">Koleksi</a></li>
        </ul>
        <div class="nav-btns">
            <a href="/login" class="btn-login">Masuk</a>
            <a href="index.html" class="btn-primary">Mulai Gratis</a>
        </div>
    </nav>

    <header class="hero">
        <div class="hero-content">
            <h1>Kelola Perpustakaan Anda Dengan <span>Satu Klik.</span></h1>
            <p>Sistem manajemen peminjaman buku modern yang memudahkan pustakawan dan anggota. Cepat, transparan, dan terorganisir.</p>
           <div class="hero-btns">
    <a href="{{ route('register') }}" class="btn-primary" style="text-decoration: none; display: inline-block; text-align: center;">Daftar Sekarang</a>
    
    <button class="btn-secondary"><i class="fas fa-play"></i> Lihat Demo</button>
</div>
        </div>
        <div class="hero-image">
            <div class="mockup-card">
                <div class="dot-group"><span></span><span></span><span></span></div>
                <div class="mockup-line"></div>
                <div class="mockup-line short"></div>
                <div class="mockup-rect"></div>
            </div>
        </div>
    </header>

    <section id="features" class="features">
        <div class="feature-card">
            <i class="fas fa-bolt"></i>
            <h3>Cepat & Responsif</h3>
            <p>Akses data peminjaman kapan saja melalui perangkat apa saja.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-shield-alt"></i>
            <h3>Keamanan Data</h3>
            <p>Data buku dan anggota tersimpan aman dengan enkripsi terbaru.</p>
        </div>
        <div class="feature-card">
            <i class="fas fa-chart-line"></i>
            <h3>Laporan Real-time</h3>
            <p>Pantau statistik peminjaman harian secara otomatis.</p>
        </div>
    </section>

    <footer>
        <p>&copy; 2026 PerpusGo. Dibuat dengan ❤️ untuk Literasi Indonesia.</p>
    </footer>
</body>
</html>