<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>KasPos | Kas Kantor Pos</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;600;700&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/css_user/halamanutama.css') }}">

</head>
<body>

    <header>
        <div class="logo">
            <img src="{{ asset('gambar/POSIND_PUTIH.png') }}" alt="POS Logo" class="logo-img">
            <div class="logo-text">
                <h1>KasPos</h1>
                <p>Kas Kantor Pos</p>
            </div>
        </div>
    </header>

    <section class="hero">
        <div class="hero-overlay"></div>
        <div class="hero-content">
            <h2>Selamat Datang di KasPos</h2>
            <p>Solusi cerdas untuk mengelola keuangan dengan mudah, cepat, dan akurat. 
            Bersama KasPos, catat transaksi dan pantau laporan keuangan kapan pun dan di mana pun.</p>
            <a href="{{ route('login') }}" class="btn">Akses KasPos di SINI</a>
        </div>
    </section>

    <footer>
        © 2025 KasPos - Pos Indonesia
    </footer>

</body>
</html>
