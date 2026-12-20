<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Apotek Karya Sehat')</title>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@0,500;1,500&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/apotek.css') }}">
</head>
<body>
        <header class="lp-header">
    <div class="lp-header-inner">
        <a href="{{ route('home') }}" class="lp-brand">
            <img src="{{ asset('Images//apotek/logo.png') }}" alt="Logo Apotek Karya Sehat">
            <span>
                <strong>Apotek Karya Sehat</strong>
                <em>We Serve With Love</em>
            </span>
        </a>

        <nav class="lp-nav">
            <a href="{{ route('home') }}" class="{{ request()->routeIs('home') ? 'active' : '' }}">Beranda</a>
            <a href="{{ route('medicines.index') }}" class="{{ request()->routeIs('medicines.*') ? 'active' : '' }}">Daftar Obat</a>
            <a href="{{ route('pharmacy.info') }}" class="{{ request()->routeIs('pharmacy.info') ? 'active' : '' }}">Informasi Apotek</a>
            <a href="{{ route('orders.mine') }}" class="{{ request()->routeIs('orders.*') ? 'active' : '' }}">Pesanan Saya</a>
        </nav>

        <div class="lp-header-actions">
            @auth
                @if (auth()->user()->role === 'admin')
                    <a href="{{ route('admin.dashboard') }}" class="lp-nav-plain">Admin</a>
                @endif
                <a href="{{ route('profile') }}" class="lp-user" style="text-decoration:none">
                    <span class="lp-avatar">{{ strtoupper(mb_substr(auth()->user()->name, 0, 2)) }}</span>
                    {{ auth()->user()->name }}
                </a>
                <form method="POST" action="{{ route('logout') }}">
                    @csrf
                    <button type="submit" class="lp-logout">Keluar</button>
                </form>
            @else
                <a href="{{ route('login') }}" class="lp-btn-login">Masuk / Daftar</a>
            @endauth
        </div>
    </div>
</header>

    <main class="aks-container">
        @include('layouts.messages')
        @yield('content')
    </main>

    <footer class="lp-footer">
    <div class="lp-footer-inner">
        <div>
            <h4>Apotek Karya Sehat</h4>
            <p class="lp-footer-slogan">“We Serve With Love” — Sejak 1999</p>
            <p class="lp-footer-small">Apotek koperasi terpercaya dengan layanan tebus resep dokter dan konsultasi apoteker berlisensi.</p>
        </div>
        <div>
            <h4>Navigasi Cepat</h4>
            <ul>
                <li><a href="{{ route('home') }}">Beranda</a></li>
                <li><a href="{{ route('medicines.index') }}">Daftar &amp; Pencarian Obat</a></li>
                <li><a href="{{ route('pharmacy.info') }}">Jam Operasional &amp; Lokasi</a></li>
                <li><a href="{{ route('orders.mine') }}">Pelacakan Pesanan</a></li>
            </ul>
        </div>
        <div>
            <h4>Hubungi Kami</h4>
            <p class="lp-footer-small">Jl. Jend. Sudirman No. 07, Berkoh, Kec. Purwokerto Sel., Kabupaten Banyumas</p>
            <p class="lp-footer-small">Buka Setiap Hari<br>Senin–Sabtu: 07.00–22.00 WIB<br>Minggu: 07.00–21.00 WIB</p>
            <p class="lp-footer-small">WhatsApp / Telegram: +62 811-2607-114</p>
        </div>
    </div>
</footer>
</body>
</html>