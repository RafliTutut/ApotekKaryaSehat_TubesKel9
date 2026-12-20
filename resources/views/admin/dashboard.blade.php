@extends('layouts.admin')

@section('title', 'Ringkasan Penjualan')

@section('content')
<div class="adm-head">
    <div>
        <h1>Dashboard Penjualan &amp; Laporan Pesanan</h1>
        <p>Pantau omzet harian, antrean verifikasi resep dokter, dan sinkronisasi stok apotek.</p>
    </div>
    <div class="adm-head-actions">
        <span class="adm-pill-box">Bulan Ini ({{ now()->locale('id')->translatedFormat('F Y') }})</span>
        <a href="{{ route('admin.report') }}" class="adm-btn">Unduh Laporan</a>
    </div>
</div>

<div class="adm-kpis">
    <div class="adm-kpi">
        <div class="adm-kpi-top"><span>Pesanan Masuk Hari Ini</span><i class="adm-ico green">@include('admin.partials.icon', ['name' => 'cart'])</i></div>
        <div class="adm-kpi-bottom">
            <strong>{{ $today }}</strong>
            @if (! is_null($trend))
                <span class="adm-chip {{ $trend >= 0 ? 'green' : 'red' }}">{{ $trend >= 0 ? '+' : '' }}{{ $trend }}%</span>
            @endif
        </div>
    </div>
    <div class="adm-kpi">
        <div class="adm-kpi-top"><span>Perlu Verifikasi Resep</span><i class="adm-ico amber">@include('admin.partials.icon', ['name' => 'clip'])</i></div>
        <div class="adm-kpi-bottom">
            <strong>{{ $pending }}</strong>
            @if ($pending > 0)<span class="adm-chip amber">Butuh Tindakan</span>@endif
        </div>
    </div>
    <div class="adm-kpi">
        <div class="adm-kpi-top"><span>Status Sinkronisasi Stok</span><i class="adm-ico green">@include('admin.partials.icon', ['name' => 'sync'])</i></div>
        <div class="adm-kpi-bottom column">
            <strong class="sm">Tersinkron</strong>
            <small>{{ number_format($skuCount, 0, ',', '.') }} SKU @if ($lowStock > 0) &middot; {{ $lowStock }} stok menipis @endif</small>
        </div>
    </div>
    <div class="adm-kpi">
        <div class="adm-kpi-top"><span>Total Penjualan Bulan Ini</span><i class="adm-ico green">@include('admin.partials.icon', ['name' => 'chart'])</i></div>
        <div class="adm-kpi-bottom"><strong class="md">Rp {{ number_format($monthSales, 0, ',', '.') }}</strong></div>
    </div>
</div>

<div class="adm-two">
    <section class="adm-card">
        <h3>Grafik Tren Penjualan Bulanan</h3>
        <p class="adm-sub">Perbandingan Obat Bebas vs Obat Resep Dokter (dalam jutaan Rupiah)</p>
        <div class="adm-legend">
            <span><i class="dot green"></i> Obat Bebas</span>
            <span><i class="dot amber"></i> Obat Resep</span>
        </div>
        <div class="adm-chart">
            @foreach ($chart as $col)
                <div class="adm-chart-col" title="Bebas Rp {{ $col['bebas'] }} jt &middot; Resep Rp {{ $col['resep'] }} jt">
                    <div class="adm-bars">
                        <span class="bar green" style="height: {{ max(3, $col['bebas'] / $chartMax * 100) }}%"></span>
                        <span class="bar amber" style="height: {{ max(3, $col['resep'] / $chartMax * 100) }}%"></span>
                    </div>
                    <small>{{ $col['label'] }}</small>
                </div>
            @endforeach
        </div>
    </section>

    <section class="adm-card">
        <h3>Aktivitas Terbaru</h3>
        <div class="adm-activity">
            @forelse ($recent as $order)
                <div class="adm-activity-row">
                    <div>
                        <strong>#{{ $order->code }} &bull; {{ $order->user->name }}</strong>
                        <small>{{ \Illuminate\Support\Str::limit($order->items_summary, 40) }}</small>
                    </div>
                    <span class="adm-chip {{ $order->status_chip }}">{{ ucfirst($order->status) }}</span>
                </div>
            @empty
                <p class="adm-sub">Belum ada pesanan.</p>
            @endforelse
        </div>
        <a href="{{ route('admin.orders.index') }}" class="adm-btn-outline block">Lihat Semua Pesanan</a>
    </section>
</div>
@endsection
