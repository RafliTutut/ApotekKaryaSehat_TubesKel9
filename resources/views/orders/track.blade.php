@extends('layouts.app')

@section('title', 'Pelacakan Pesanan')

@section('content')
@php
    $code = 'AKS-' . str_pad($order->id, 4, '0', STR_PAD_LEFT);
    $status = strtolower((string) $order->status);

    // jumlah langkah yang sudah selesai (1-6) berdasarkan status di database
    $stageMap = [
        'pending' => 1, 'menunggu' => 1,
        'processing' => 3, 'diproses' => 3,
        'ready' => 4, 'siap' => 4,
        'completed' => 6, 'selesai' => 6,
    ];
    $stage = $stageMap[$status] ?? 1;
    $cancelled = in_array($status, ['cancelled', 'dibatalkan']);

    $statusLabel = [
        'pending' => 'Menunggu verifikasi', 'menunggu' => 'Menunggu verifikasi',
        'processing' => 'Sedang disiapkan', 'diproses' => 'Sedang disiapkan',
        'ready' => 'Siap diambil', 'siap' => 'Siap diambil',
        'completed' => 'Selesai', 'selesai' => 'Selesai',
        'cancelled' => 'Dibatalkan', 'dibatalkan' => 'Dibatalkan',
    ];

    $banner = match (true) {
        $cancelled => ['Pesanan dibatalkan', 'Pesanan ini telah dibatalkan. Hubungi apotek bila ada pertanyaan.'],
        $stage >= 6 => ['Pesanan selesai', 'Terima kasih telah berbelanja di Apotek Karya Sehat.'],
        $stage >= 4 => ['Obat Anda siap diambil', 'Tunjukkan kode pengambilan di bawah ini ke kasir apotek. Batas waktu pengambilan hingga ' . $order->created_at->copy()->addDay()->setTime(21, 0)->locale('id')->translatedFormat('d M Y, H.i') . ' WIB.'],
        $stage >= 3 => ['Pesanan sedang disiapkan', 'Apoteker sedang menyiapkan obat Anda. Kami akan memberi tahu saat obat siap diambil.'],
        default => ['Pesanan menunggu verifikasi', 'Pesanan Anda sudah kami terima dan sedang menunggu verifikasi apoteker.'],
    };

    $created = $order->created_at->locale('id');
    $steps = [
        ['Pesanan dibuat', 'Pesanan dan resep dokter diterima.'],
        ['Resep diverifikasi apoteker', 'Resep diperiksa dan disetujui oleh apoteker.'],
        ['Pembayaran terkonfirmasi', 'Metode: ' . ($order->payment_method ?? 'bayar di apotek') . '.'],
        ['Obat selesai disiapkan', 'Obat sudah dikemas beserta etiket aturan pakai.'],
        ['Siap diambil di apotek', 'Silakan ambil obat di kasir apotek.'],
        ['Pesanan selesai', 'Petugas akan menutup pesanan setelah obat diserahkan.'],
    ];

    $items = $order->items ?? collect();
    $total = $order->total_price ?? $order->total ?? 0;
@endphp

<div class="lp-trk-head">
    <div>
        <h1>Pelacakan Pesanan</h1>
        <p>Nomor pesanan #{{ $code }}, dipesan {{ $created->translatedFormat('d M Y, H:i') }} WIB</p>
    </div>
    <span class="lp-prof-badge" style="width:auto">{{ $statusLabel[$status] ?? ucfirst($order->status) }}</span>
</div>

<section class="lp-trk-banner">
    <span class="lp-trk-banner-icon"><img src="{{ asset('images/apotek/detail/pickup.svg') }}" alt="" width="24" height="24"></span>
    <div class="lp-trk-banner-text">
        <h2>{{ $banner[0] }}</h2>
        <p>{{ $banner[1] }}</p>
    </div>
    @if ($stage >= 4 && $stage < 6 && !$cancelled)
        <div class="lp-trk-code">
            <small>Kode Pengambilan</small>
            <strong>#{{ $code }}</strong>
        </div>
    @endif
</section>

<div class="lp-trk">
    {{-- RIWAYAT --}}
    <section class="lp-prof-card">
        <h3 style="margin-bottom:20px">Riwayat Status</h3>
        <ol class="lp-steps">
            @foreach ($steps as $i => $step)
                @php
                    $n = $i + 1;
                    $state = $cancelled ? ($n === 1 ? 'done' : 'todo') : ($n <= $stage ? 'done' : ($n === $stage + 1 ? 'current' : 'todo'));
                @endphp
                <li class="lp-step {{ $state }}">
                    <span class="lp-step-dot">@if ($state === 'done') ✓ @else {{ $n }} @endif</span>
                    <div>
                        <strong>{{ $step[0] }}</strong>
                        @if ($n === 1)
                            <small>{{ $created->translatedFormat('d M Y, H:i') }} WIB</small>
                        @elseif ($state === 'done' && $n === $stage)
                            <small>{{ $order->updated_at->locale('id')->translatedFormat('d M Y, H:i') }} WIB</small>
                        @endif
                        <p>{{ $step[1] }}</p>
                    </div>
                </li>
            @endforeach
        </ol>
    </section>

    {{-- KANAN --}}
    <div class="lp-prof-main">
        <section class="lp-prof-card">
            <h3 style="margin-bottom:14px">Detail Pengambilan</h3>
            <div class="lp-kv"><span>Loket</span><strong>Kasir Resep</strong></div>
            <div class="lp-kv"><span>Penerima</span><strong>{{ $order->user->name ?? auth()->user()->name }}</strong></div>
            <div class="lp-kv"><span>Jadwal ambil</span><strong>16.00 – 18.00 WIB</strong></div>
            <div class="lp-trk-addr">Jl. Jend. Sudirman No. 07, Purwokerto Selatan.</div>
            <a href="https://maps.google.com/?q=Apotek+Karya+Sehat+Purwokerto" target="_blank" rel="noopener" class="lp-btn-outline" style="margin-top:0">Buka Petunjuk Arah</a>
        </section>

        <section class="lp-prof-card">
            <div class="lp-order-head" style="border:0;padding:0 0 12px">
                <h3 style="margin:0">Ringkasan Pesanan</h3>
                <span class="lp-code-chip">#{{ $code }}</span>
            </div>
            @foreach ($items as $item)
                @php $price = $item->price ?? $item->medicine?->price ?? 0; @endphp
                <div class="lp-sum-item">
                    <span class="lp-order-icon">
                        <svg width="16" height="16" viewBox="0 0 24 24" fill="none" stroke="#125c30" stroke-width="2"><rect x="5" y="4" width="14" height="17" rx="2"/><path d="M12 9v6M9 12h6"/></svg>
                    </span>
                    <div class="lp-order-info">
                        <strong>{{ $item->medicine?->name ?? 'Obat' }}</strong>
                        <small>{{ $item->quantity }} strip</small>
                    </div>
                    <span class="lp-sum-price">Rp {{ number_format($price * $item->quantity, 0, ',', '.') }}</span>
                </div>
            @endforeach
            <div class="lp-sum-total">
                <span>Total Dibayar</span>
                <strong>Rp {{ number_format($total, 0, ',', '.') }}</strong>
            </div>
        </section>
    </div>
</div>
@endsection