@extends('layouts.admin')

@section('title', 'Pesanan & Resep')

@section('content')
<div class="adm-head">
    <div>
        <h1>Daftar Pesanan Masuk &amp; Verifikasi Resep</h1>
        <p>Periksa resep dokter sebelum menyetujui penyiapan obat untuk diambil di apotek.</p>
    </div>
</div>

<div class="adm-table-wrap">
    <table class="adm-table">
        <thead>
            <tr><th>ID Pesanan</th><th>Pelanggan</th><th>Obat Dipesan</th><th>Lampiran Resep</th><th>Pembayaran</th><th class="r">Aksi APJ</th></tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                @php
                    $rx = $order->prescription;
                    $rxPending = $rx && $rx->status === 'menunggu';
                    $rxOk = ! $rx || $rx->status === 'disetujui';
                @endphp
                <tr @class(['is-selected' => $selected && $selected->id === $order->id])>
                    <td class="mono">#{{ $order->code }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->items_summary }}</td>
                    <td>
                        @if ($rx)
                            <span class="adm-chip amber">{{ $rx->status === 'menunggu' ? 'Ada Foto Resep' : 'Resep ' . ucfirst($rx->status) }}</span>
                        @else
                            Obat Bebas
                        @endif
                    </td>
                    <td>
                        @if ($order->status === 'ditolak')
                            <span class="adm-chip red">Ditolak</span>
                        @elseif ($order->status === 'menunggu pembayaran')
                            <span class="adm-chip amber">Belum bayar</span>
                        @else
                            <span class="adm-chip green">Dibayar</span>
                        @endif
                    </td>
                    <td class="r">
                        @if ($rxPending)
                            <a href="{{ route('admin.orders.index', ['order' => $order->id]) }}#periksa" class="adm-btn sm">Periksa Resep</a>
                        @elseif (in_array($order->status, ['menunggu pembayaran', 'dibayar']) && $rxOk)
                            <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                                @csrf @method('PATCH')
                                <button name="status" value="diproses" class="adm-btn-outline sm">Proses Kemas</button>
                            </form>
                        @elseif ($order->status === 'diproses')
                            <form method="POST" action="{{ route('admin.orders.status', $order) }}">
                                @csrf @method('PATCH')
                                <button name="status" value="siap diambil" class="adm-btn-outline sm">Tandai Siap Diambil</button>
                            </form>
                        @elseif ($order->status === 'siap diambil')
                            <a href="{{ route('admin.pickup.index', ['order' => $order->id]) }}" class="adm-btn-outline sm">Serah Terima</a>
                        @else
                            <a href="{{ route('admin.orders.index', ['order' => $order->id]) }}#periksa" class="adm-link">Lihat</a>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="adm-empty">Belum ada pesanan.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>

@if ($selected && $selected->prescription)
    @php
        $rx = $selected->prescription;
        $ext = strtolower(pathinfo($rx->file_path, PATHINFO_EXTENSION));
        $rxChip = ['menunggu' => ['amber', 'Menunggu Verifikasi APJ'], 'disetujui' => ['green', 'Resep Disetujui'], 'ditolak' => ['red', 'Resep Ditolak']][$rx->status] ?? ['gray', ucfirst($rx->status)];
    @endphp
    <section class="adm-card" id="periksa">
        <div class="adm-card-head">
            <span class="adm-chip {{ $rxChip[0] }}">{{ $rxChip[1] }}</span>
            <h2>Pemeriksaan Resep Dokter &mdash; #{{ $selected->code }}</h2>
        </div>

        <div class="adm-rx">
            <div class="adm-rx-preview">
                @if (in_array($ext, ['jpg', 'jpeg', 'png']))
                    <a href="{{ route('admin.orders.file', $selected) }}" target="_blank"><img src="{{ route('admin.orders.file', $selected) }}" alt="Foto resep dokter"></a>
                @else
                    <a href="{{ route('admin.orders.file', $selected) }}" target="_blank" class="adm-btn-outline">Buka file resep ({{ strtoupper($ext) }})</a>
                @endif
            </div>

            <div>
                <div class="adm-note-box">
                    <small>Pelanggan &amp; Obat</small>
                    <strong>{{ $selected->user->name }} &bull; {{ $selected->items_summary }}</strong>
                    <span class="green">Total Tagihan: Rp {{ number_format($selected->total_price, 0, ',', '.') }}</span>
                </div>

                <h4>Daftar Periksa Kefarmasian (APJ)</h4>
                <ul class="adm-check">
                    <li>@include('admin.partials.icon', ['name' => 'check', 'size' => 16]) Identitas pasien &amp; tanda tangan dokter terbaca jelas</li>
                    <li>@include('admin.partials.icon', ['name' => 'check', 'size' => 16]) Nama obat, kekuatan sediaan, dan jumlah sesuai pesanan</li>
                    <li>@include('admin.partials.icon', ['name' => 'check', 'size' => 16]) Resep masih berlaku dan tidak ada duplikasi tebusan</li>
                </ul>

                @if ($rx->status === 'menunggu')
                    <form method="POST" action="{{ route('admin.orders.verify', $selected) }}" class="adm-rx-actions">
                        @csrf @method('PATCH')
                        <input class="aks-input" name="admin_notes" placeholder="Catatan untuk pelanggan (opsional)">
                        <div class="adm-actions">
                            <button name="status" value="disetujui" class="adm-btn">Setujui Resep</button>
                            <button name="status" value="ditolak" class="adm-btn-danger">Minta Unggah Ulang</button>
                        </div>
                    </form>
                @elseif ($rx->admin_notes)
                    <p class="adm-sub">Catatan: {{ $rx->admin_notes }}</p>
                @endif
            </div>
        </div>
    </section>
@endif
@endsection
