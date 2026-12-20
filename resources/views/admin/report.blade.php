@extends('layouts.admin')

@section('title', 'Laporan Pesanan')

@section('content')
@php
    $bulan = [1 => 'Januari', 'Februari', 'Maret', 'April', 'Mei', 'Juni', 'Juli', 'Agustus', 'September', 'Oktober', 'November', 'Desember'];
    $pills = ['semua' => 'Semua', 'selesai' => 'Selesai', 'diproses' => 'Diproses', 'verifikasi' => 'Verifikasi', 'dibatalkan' => 'Dibatalkan'];
    $label = [
        'menunggu pembayaran' => 'Verifikasi', 'dibayar' => 'Diproses', 'diproses' => 'Diproses',
        'siap diambil' => 'Diproses', 'selesai' => 'Selesai', 'ditolak' => 'Dibatalkan',
    ];
@endphp

<div class="adm-head">
    <div>
        <h1>Laporan Pesanan &amp; Rekap Transaksi</h1>
        <p>Rekapitulasi riwayat pesanan, status transaksi, dan ekspor laporan bulanan apotek.</p>
    </div>
    <form method="GET" class="adm-head-actions adm-noprint" id="adm-filter">
        <input type="hidden" name="status" value="{{ $status }}">
        <select name="month" class="adm-select" onchange="this.form.submit()">
            @foreach ($bulan as $n => $name)
                <option value="{{ $n }}" @selected($month === $n)>{{ $name }}</option>
            @endforeach
        </select>
        <select name="year" class="adm-select" onchange="this.form.submit()">
            @foreach (range(now()->year - 2, now()->year) as $y)
                <option value="{{ $y }}" @selected($year === $y)>{{ $y }}</option>
            @endforeach
        </select>
        <button type="button" class="adm-btn" onclick="window.print()">Unduh Laporan PDF</button>
    </form>
</div>

<div class="adm-kpis">
    <div class="adm-kpi"><div class="adm-kpi-top"><span>Total Pesanan Periode</span></div><div class="adm-kpi-bottom"><strong>{{ $total }}</strong></div></div>
    <div class="adm-kpi"><div class="adm-kpi-top"><span>Pesanan Selesai</span></div>
        <div class="adm-kpi-bottom"><strong>{{ $done }}</strong>@if ($total > 0)<span class="adm-chip green">{{ round($done / $total * 100, 1) }}% selesai</span>@endif</div></div>
    <div class="adm-kpi"><div class="adm-kpi-top"><span>Dalam Proses / Verifikasi</span></div>
        <div class="adm-kpi-bottom"><strong>{{ $progress }}</strong>@if ($progress > 0)<span class="adm-chip amber">Perlu pantauan</span>@endif</div></div>
    <div class="adm-kpi"><div class="adm-kpi-top"><span>Total Pendapatan</span></div><div class="adm-kpi-bottom"><strong class="md">Rp {{ number_format($revenue, 0, ',', '.') }}</strong></div></div>
</div>

<section class="adm-card flush">
    <div class="adm-card-bar">
        <h3>Daftar Rekap Pesanan</h3>
        <label class="adm-search adm-noprint">
            @include('admin.partials.icon', ['name' => 'search', 'size' => 16])
            <input type="search" id="adm-q" placeholder="Cari ID pesanan atau nama pelanggan...">
        </label>
    </div>
    <div class="adm-pills adm-noprint">
        @foreach ($pills as $key => $text)
            <a href="{{ route('admin.report', ['month' => $month, 'year' => $year, 'status' => $key]) }}" class="{{ $status === $key ? 'active' : '' }}">{{ $text }}</a>
        @endforeach
    </div>

    <table class="adm-table" id="adm-rep-table">
        <thead>
            <tr><th>ID Pesanan</th><th>Tanggal &amp; Waktu</th><th>Pelanggan</th><th>Ringkasan Obat</th><th>Jenis</th><th>Status</th><th class="r">Total Nominal</th></tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr data-name="{{ strtolower($order->code . ' ' . $order->user->name) }}">
                    <td class="mono">#{{ $order->code }}</td>
                    <td>{{ $order->created_at->locale('id')->translatedFormat('d M Y, H:i') }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->items->map(fn ($i) => $i->medicine->name)->implode(', ') }}</td>
                    <td>{{ $order->prescription ? 'Obat Resep' : 'Obat Bebas' }}</td>
                    <td><span class="adm-chip {{ $order->status_chip }}">{{ $label[$order->status] ?? ucfirst($order->status) }}</span></td>
                    <td class="r"><strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong></td>
                </tr>
            @empty
                <tr><td colspan="7" class="adm-empty">Tidak ada pesanan pada periode ini.</td></tr>
            @endforelse
        </tbody>
    </table>

    <div class="adm-card-foot">
        <span>Menampilkan {{ $orders->firstItem() ?? 0 }}&ndash;{{ $orders->lastItem() ?? 0 }} dari {{ $orders->total() }} pesanan</span>
        <span class="adm-pager adm-noprint">
            @if ($orders->previousPageUrl())<a href="{{ $orders->previousPageUrl() }}">&laquo; Sebelumnya</a>@endif
            <b>{{ $orders->currentPage() }} / {{ $orders->lastPage() }}</b>
            @if ($orders->nextPageUrl())<a href="{{ $orders->nextPageUrl() }}">Berikutnya &raquo;</a>@endif
        </span>
        <strong>Total Periode: Rp {{ number_format($revenue, 0, ',', '.') }}</strong>
    </div>
</section>

<script>
document.getElementById('adm-q').addEventListener('input', function (e) {
    const q = e.target.value.trim().toLowerCase();
    document.querySelectorAll('#adm-rep-table tbody tr[data-name]').forEach(function (tr) {
        tr.style.display = tr.dataset.name.includes(q) ? '' : 'none';
    });
});
</script>
@endsection
