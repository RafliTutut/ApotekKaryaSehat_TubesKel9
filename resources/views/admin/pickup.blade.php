@extends('layouts.admin')

@section('title', 'Serah Terima Pengambilan')

@section('content')
<div class="adm-head">
    <div>
        <h1>Serah Terima Pengambilan</h1>
        <p>Kelola pesanan yang sudah siap diambil di kasir resep dan konfirmasi penyerahan obat kepada pelanggan.</p>
    </div>
</div>

<div class="adm-stats">
    <div class="adm-stat"><small>Sedang disiapkan</small><strong class="amber">{{ $countPreparing }}</strong></div>
    <div class="adm-stat"><small>Siap diambil di loket</small><strong class="green">{{ $countReady }}</strong></div>
    <div class="adm-stat"><small>Selesai diambil hari ini</small><strong>{{ $countDone }}</strong></div>
</div>

<div class="adm-tabs">
    <a href="{{ route('admin.pickup.index', ['tab' => 'siap']) }}" class="{{ $tab === 'siap' ? 'active' : '' }}">Siap Diambil ({{ $countReady }})</a>
    <a href="{{ route('admin.pickup.index', ['tab' => 'disiapkan']) }}" class="{{ $tab === 'disiapkan' ? 'active' : '' }}">Sedang Disiapkan</a>
    <a href="{{ route('admin.pickup.index', ['tab' => 'selesai']) }}" class="{{ $tab === 'selesai' ? 'active' : '' }}">Selesai Diambil</a>
</div>

<div class="adm-table-wrap">
    <table class="adm-table">
        <thead>
            <tr><th>Pesanan</th><th>Penerima</th><th>Item Obat</th><th>Diperbarui</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr @class(['is-selected' => $selected && $selected->id === $order->id]) onclick="location='{{ route('admin.pickup.index', ['tab' => $tab, 'order' => $order->id]) }}'" style="cursor:pointer">
                    <td class="mono">#{{ $order->code }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->items->map(fn ($i) => $i->medicine->name . ' (' . $i->quantity . ' ' . ($i->medicine->unit ?? 'strip') . ')')->implode(', ') }}</td>
                    <td>{{ $order->updated_at->format('d/m H.i') }} WIB</td>
                    <td>
                        <span class="adm-chip {{ $order->status === 'selesai' ? 'gray' : 'green' }}">
                            {{ ['siap diambil' => 'Siap diambil', 'diproses' => 'Sedang disiapkan', 'selesai' => 'Selesai diambil'][$order->status] ?? ucfirst($order->status) }}
                        </span>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="adm-empty">Tidak ada pesanan pada tab ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@section('panel')
@if ($selected)
    @php
        $phone = $selected->user->phone ?? null;   // kolom phone sudah dihapus; tombol WhatsApp muncul hanya jika ada
        $rx = $selected->prescription;
        $transfer = str_contains($selected->payment_method, 'transfer');
        $paid = in_array($selected->status, ['dibayar', 'diproses', 'siap diambil', 'selesai']);
    @endphp
    <div class="adm-panel-head">
        <h3>Serah Terima #{{ $selected->code }}</h3>
        <span class="adm-chip {{ $selected->status === 'selesai' ? 'gray' : 'green' }}">{{ ucfirst($selected->status) }}</span>
    </div>

    <div class="adm-kv"><span>Penerima</span><strong>{{ $selected->user->name }}</strong></div>
    @if ($phone)<div class="adm-kv"><span>WhatsApp</span><strong>{{ $phone }}</strong></div>@endif
    <div class="adm-kv"><span>Status Pembayaran</span>
        <strong class="green">
            @if ($transfer) {{ $paid ? 'Lunas' : 'Belum lunas' }} @else Bayar di kasir @endif
            (Rp {{ number_format($selected->total_price, 0, ',', '.') }})
        </strong>
    </div>
    <div class="adm-kv"><span>Resep</span>
        <strong class="green">{{ $rx ? ($rx->status === 'disetujui' ? 'Terverifikasi apoteker' : ucfirst($rx->status)) : 'Tidak perlu resep' }}</strong>
    </div>

    @if ($selected->status === 'siap diambil')
        <form method="POST" action="{{ route('admin.orders.status', $selected) }}">
            @csrf @method('PATCH')
            <div class="adm-checklist">
                <strong>Daftar periksa penyerahan obat</strong>
                <label><input type="checkbox" required> Kode pesanan #{{ $selected->code }} sesuai</label>
                <label><input type="checkbox" required> Resep asli / identitas penerima diperiksa</label>
                <label><input type="checkbox" required> Edukasi aturan pakai sudah dijelaskan</label>
            </div>
            <button name="status" value="selesai" class="adm-btn block">Tandai Pesanan Diambil (Selesai)</button>
        </form>
        @if ($phone)
            <a class="adm-btn-outline block" target="_blank" rel="noopener"
               href="https://wa.me/{{ preg_replace('/\D+/', '', $phone) }}?text={{ urlencode('Halo ' . $selected->user->name . ', pesanan #' . $selected->code . ' sudah siap diambil di Apotek Karya Sehat.') }}">Kirim Pengingat WhatsApp</a>
        @endif
    @elseif ($selected->status === 'diproses')
        <form method="POST" action="{{ route('admin.orders.status', $selected) }}">
            @csrf @method('PATCH')
            <button name="status" value="siap diambil" class="adm-btn block">Tandai Siap Diambil</button>
        </form>
    @endif
@else
    <p class="adm-sub">Pilih pesanan di tabel untuk melihat detailnya.</p>
@endif
@endsection
