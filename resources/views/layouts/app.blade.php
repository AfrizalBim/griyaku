<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>GriyaKu - Temukan Rumah Idaman</title>
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@400;500;600;700&display=swap" rel="stylesheet">
    <link href="{{ asset('css/griyaku.css') }}" rel="stylesheet">
</head>
<body>
<header class="nav">
    <div class="wrap">
        <a href="{{ route('home') }}" class="brand"><img src="{{ asset('images/logo.svg') }}" alt="">GriyaKu</a>
        <button class="toggle" aria-label="Buka menu" onclick="document.body.classList.toggle('open')">&#9776;</button>
        <nav>
            <a href="{{ route('home') }}" class="active">Home</a>
            <a href="#properti">Property</a>
            <a href="#kategori">Galery</a>
            <a href="#tentang">About Us</a>
            <a href="#kontak">Contact</a>
            <span class="auth"><a href="#" class="btn outline">Login</a><a href="#" class="btn">Registrasi</a></span>
        </nav>
    </div>
</header>

<main>@yield('content')</main>

<footer id="kontak">
    <div class="wrap cols">
        <div id="tentang">
            <a href="{{ route('home') }}" class="brand"><img src="{{ asset('images/logo.svg') }}" alt="">GriyaKu</a>
            <p>GriyaKu membantu Anda mencari, membandingkan, dan menemukan properti yang sesuai dengan kebutuhan dan anggaran keluarga.</p>
        </div>
        <div><h3>Kategori</h3><a href="#kategori">Rumah</a><a href="#kategori">Apartemen</a><a href="#kategori">Ruko</a><a href="#kategori">Tanah</a></div>
        <div><h3>Bantuan</h3><a href="#">Cara membeli</a><a href="#">Pasang iklan</a><a href="#">Kebijakan privasi</a></div>
        <div><h3>Hubungi kami</h3><p>Jl. Contoh No. 10, Jawa Timur<br>halo@griyaku.test<br>0812-0000-0000</p></div>
    </div>
    <p class="copy wrap">&copy; {{ date('Y') }} GriyaKu. Semua hak dilindungi.</p>
</footer>
</body>
</html>
