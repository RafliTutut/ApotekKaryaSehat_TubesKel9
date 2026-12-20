@extends('layouts.app')

@section('title', 'Profil Saya')

@section('content')
@php
    $initials = collect(explode(' ', trim($user->name)))->take(2)
        ->map(fn ($w) => mb_strtoupper(mb_substr($w, 0, 1)))->implode('');

    $statusLabel = [
        'pending' => 'Menunggu verifikasi', 'menunggu' => 'Menunggu verifikasi',
        'processing' => 'Sedang disiapkan', 'diproses' => 'Sedang disiapkan',
        'ready' => 'Siap diambil', 'siap' => 'Siap diambil',
        'completed' => 'Selesai', 'selesai' => 'Selesai',
        'cancelled' => 'Dibatalkan', 'dibatalkan' => 'Dibatalkan',
    ];
@endphp

<div class="lp-prof-head">
    <span class="lp-eyebrow">AKUN PELANGGAN</span>
    <h1>Profil Saya</h1>
    <p>Kelola informasi akun dan pantau pesanan Apotek Karya Sehat.</p>
</div>

<div class="lp-prof">
    {{-- KIRI --}}
    <div class="lp-prof-side">
        <div class="lp-prof-card lp-prof-me">
            <div class="lp-prof-avatar">{{ $initials }}</div>
            <h2>{{ $user->name }}</h2>
            <p>Pelanggan Apotek Karya Sehat</p>
            <span class="lp-prof-badge">Akun pelanggan</span>
        </div>

        <nav class="lp-prof-card lp-prof-menu">
            <a href="{{ route('profile') }}" class="active">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                Informasi pribadi
            </a>
            <a href="{{ route('orders.mine') }}">
                <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="currentColor" stroke-width="2"><path d="M6 3h12v18l-3-2-3 2-3-2-3 2z"/><path d="M9 8h6M9 12h6"/></svg>
                Pesanan Saya
            </a>
        </nav>
    </div>

    {{-- KANAN --}}
    <div class="lp-prof-main">
        <section class="lp-prof-card">
            <h3>Informasi pribadi</h3>
            <p class="lp-prof-sub">Data kontak yang digunakan untuk pesanan dan notifikasi.</p>

            <div class="lp-prof-row">
                <span class="lp-prof-label">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#125c30" stroke-width="2"><circle cx="12" cy="8" r="4"/><path d="M4 21c0-4 4-6 8-6s8 2 8 6"/></svg>
                    Nama lengkap
                </span>
                <strong>{{ $user->name }}</strong>
            </div>
            <div class="lp-prof-row">
                <span class="lp-prof-label">
                    <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#125c30" stroke-width="2"><rect x="3" y="5" width="18" height="14" rx="2"/><path d="M3 7l9 6 9-6"/></svg>
                    Email
                </span>
                <strong>{{ $user->email }}</strong>
            </div>
        </section>

        <section class="lp-prof-card">
            @if ($order)
                @php
                    $items = $order->items ?? collect();
                    $first = $items->first();
                    $total = $order->total_price ?? $order->total ?? 0;
                    $statusKey = strtolower((string) $order->status);
                @endphp
                <div class="lp-order-head">
                    <div>
                        <h3>Pesanan terbaru</h3>
                        <p class="lp-prof-sub" style="margin:0">#AKS-{{ str_pad($order->id, 4, '0', STR_PAD_LEFT) }} · {{ $order->created_at->format('d M Y') }}</p>
                    </div>
                    <span class="lp-prof-badge wide">{{ $statusLabel[$statusKey] ?? ucfirst($order->status) }}</span>
                </div>

                <div class="lp-order-item">
                    <span class="lp-order-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#125c30" stroke-width="2"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M12 9v6M9 12h6"/></svg>
                    </span>
                    <div class="lp-order-info">
                        <strong>{{ $first?->medicine?->name ?? 'Pesanan obat' }}</strong>
                        <small>
                            {{ $first?->quantity ?? 1 }} strip · Ambil di apotek
                            @if ($items->count() > 1) · +{{ $items->count() - 1 }} obat lainnya @endif
                        </small>
                    </div>
                    <strong class="lp-order-price">Rp {{ number_format($total, 0, ',', '.') }}</strong>
                </div>

                <a href="{{ route('orders.mine') }}" class="lp-prof-btn">Lacak pesanan</a>
                <p class="lp-order-note">Pantau perkembangan penyiapan obat di halaman pelacakan.</p>
            @else
                <h3>Pesanan terbaru</h3>
                <p class="lp-prof-sub">Belum ada pesanan. <a href="{{ route('medicines.index') }}" class="lp-link">Cari obat sekarang</a></p>
            @endif
        </section>
    </div>
</div>
@endsection