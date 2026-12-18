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
        <strong>Apotek Karya Sehat</strong>
        <div class="aks-nav-links">
            <a class="aks-nav-link {{ request()->routeIs('home') ? 'active' : '' }}" href="{{ route('home') }}">Beranda</a>
            <a class="aks-nav-link {{ request()->routeIs('medicines.*') ? 'active' : '' }}" href="{{ route('medicines.index') }}">Katalog</a>
            <a class="aks-nav-link {{ request()->routeIs('pharmacy.info') ? 'active' : '' }}" href="{{ route('pharmacy.info') }}">Info Apotek</a>

            @auth
                <a class="aks-nav-link" href="{{ route('orders.mine') }}">Pesanan Saya</a>
                @if (auth()->user()->role === 'admin')
                    <a class="aks-nav-link" href="{{ route('admin.dashboard') }}">Admin</a>
                @endif
                <form method="POST" action="{{ route('logout') }}">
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
        <p class="aks-slogan">We Serve With Love, Melayani Sejak 1999</p>
    </footer>
</body>
</html>