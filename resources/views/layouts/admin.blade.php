<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>@yield('title', 'Panel Admin') - Apotek Karya Sehat</title>
    <link href="https://fonts.googleapis.com/css2?family=Lora:ital,wght@1,500&family=Outfit:wght@400;500;600;700;800&display=swap" rel="stylesheet">
    <link rel="stylesheet" href="{{ asset('css/apotek.css') }}">
</head>
<body>
@php
    $pendingRx = \App\Models\Prescription::where('status', 'menunggu')->count();
    // [label, url, pola route untuk menandai menu aktif, ikon, badge]
    $nav = [
        ['Ringkasan Penjualan', route('admin.dashboard'), 'admin.dashboard', 'chart', 0],
        ['Pesanan & Resep', route('admin.orders.index'), 'admin.orders.*', 'receipt', $pendingRx],
        ['Verifikasi Pembayaran', route('admin.payments.index'), 'admin.payments.*', 'card', 0],
        ['Serah Terima Pengambilan', route('admin.pickup.index'), 'admin.pickup.*', 'hand', 0],
        ['Kelola Data Obat', route('admin.medicines.index'), 'admin.medicines.*', 'pill', 0],
        ['Informasi Apotek', route('admin.medicines.index') . '#profil', 'admin.info.*', 'info', 0],
        ['Laporan Pesanan', route('admin.report'), 'admin.report', 'doc', 0],
    ];
@endphp
<div class="adm-shell @hasSection('panel') with-panel @endif">
    <aside class="adm-sidebar">
        <div>
            <a href="{{ route('admin.dashboard') }}" class="adm-brand">
                <img src="{{ asset('Images/apotek/logo.png') }}" alt="Logo">
                <span><strong>Apotek Karya Sehat</strong><em>Panel Admin</em></span>
            </a>
            <nav class="adm-nav">
                @foreach ($nav as [$label, $url, $pattern, $icon, $badge])
                    <a href="{{ $url }}" class="{{ request()->routeIs($pattern) ? 'active' : '' }}">
                        @include('admin.partials.icon', ['name' => $icon])
                        <span>{{ $label }}</span>
                        @if ($badge > 0)<b class="adm-badge">{{ $badge }}</b>@endif
                    </a>
                @endforeach
            </nav>
        </div>
        <div>
            <a href="{{ route('home') }}" class="adm-site-link">Lihat Website</a>
            <div class="adm-user">
                <span class="adm-avatar">{{ strtoupper(mb_substr(auth()->user()->name, 0, 1)) }}</span>
                <div>
                    <strong>{{ auth()->user()->name }}</strong>
                    <small>Apoteker Penanggung Jawab</small>
                </div>
            </div>
            <form method="POST" action="{{ route('logout') }}">
                @csrf
                <button type="submit" class="adm-logout">Keluar</button>
            </form>
        </div>
    </aside>

    <main class="adm-main">
        @include('layouts.messages')
        @yield('content')
    </main>

    @hasSection('panel')
        <aside class="adm-panel">
            @yield('panel')
        </aside>
    @endif
</div>
</body>
</html>
