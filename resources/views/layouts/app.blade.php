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
    <nav class="aks-navbar">
        <div>
            <strong style="color: var(--brand-primary); font-size: 16px; display: block;">Apotek Karya Sehat</strong>
            <span class="aks-slogan" style="font-size: 12px; color: var(--text-subtle);">We Serve With Love</span>
        </div>
        <div class="aks-nav-links">
            <a class="aks-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
            <a class="aks-nav-link {{ request()->routeIs('medicines.*') ? 'active' : '' }}" href="{{ route('medicines.index') }}">Daftar Obat</a>
            <a class="aks-nav-link {{ request()->routeIs('pharmacy.info') ? 'active' : '' }}" href="{{ route('pharmacy.info') }}">Informasi Apotek</a>

            @auth
                <a class="aks-nav-link {{ request()->routeIs('orders.mine') ? 'active' : '' }}" href="{{ route('orders.mine') }}">Pesanan Saya</a>
                @if (auth()->user()->role === 'admin')
                    <a class="aks-nav-link" href="{{ route('admin.dashboard') }}">Admin</a>
                @endif
                <span class="aks-badge aks-badge-success">{{ auth()->user()->name }}</span>
                <form method="POST" action="{{ route('logout') }}" style="margin: 0;">
                    @csrf
                    <button type="submit" class="btn-aks-outline">Keluar</button>
                </form>
            @else
                <a class="btn-aks-primary" href="{{ route('login') }}">Masuk</a>
            @endauth
        </div>
    </nav>

    <main class="aks-container">
        @include('layouts.messages')
        @yield('content')
    </main>

    <footer class="aks-footer">
        <div class="aks-footer-inner">
            <div>
                <strong style="font-size: 16px;">Apotek Karya Sehat</strong>
                <p class="aks-slogan" style="margin: 8px 0;">"We Serve With Love" — Sejak 1999</p>
                <p style="margin: 0; font-size: 13px; color: rgba(255, 255, 255, 0.85);">Apotek koperasi terpercaya dengan layanan tebus resep dokter dan konsultasi apoteker berlisensi.</p>
            </div>
            <div>
                <strong style="font-size: 14px;">Navigasi Cepat</strong>
                <div class="aks-footer-links">
                    <a href="{{ route('home') }}">Beranda</a>
                    <a href="{{ route('medicines.index') }}">Daftar &amp; Pencarian Obat</a>
                    <a href="{{ route('pharmacy.info') }}">Informasi Apotek</a>
                    <a href="{{ route('orders.mine') }}">Pesanan Saya</a>
                </div>
            </div>
            <div>
                <strong style="font-size: 14px;">Layanan &amp; Konsultasi</strong>
                <p style="margin: 8px 0 0; font-size: 13px; color: rgba(255, 255, 255, 0.85);">Tersedia layanan pemesanan obat bebas dan unggah resep dokter untuk obat beresep.</p>
            </div>
        </div>
    </footer>
</body>
</html>
