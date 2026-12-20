@extends('layouts.admin')

@section('title', 'Verifikasi Pembayaran')

@section('content')
<div class="adm-head">
    <div>
        <h1>Verifikasi Pembayaran</h1>
        <p>Cocokkan bukti transfer pelanggan dengan mutasi rekening apotek.</p>
    </div>
</div>

<div class="adm-stats">
    <div class="adm-stat"><small>Menunggu verifikasi</small><strong class="amber">{{ $waiting }}</strong></div>
    <div class="adm-stat"><small>Disetujui hari ini</small><strong>{{ $approvedToday }}</strong></div>
    <div class="adm-stat"><small>Ditolak hari ini</small><strong class="red">{{ $rejectedToday }}</strong></div>
</div>

<div class="adm-tabs">
    <a href="{{ route('admin.payments.index', ['tab' => 'menunggu']) }}" class="{{ $tab === 'menunggu' ? 'active' : '' }}">Menunggu verifikasi ({{ $waiting }})</a>
    <a href="{{ route('admin.payments.index', ['tab' => 'disetujui']) }}" class="{{ $tab === 'disetujui' ? 'active' : '' }}">Disetujui</a>
    <a href="{{ route('admin.payments.index', ['tab' => 'ditolak']) }}" class="{{ $tab === 'ditolak' ? 'active' : '' }}">Ditolak</a>
    <a href="{{ route('admin.payments.index', ['tab' => 'semua']) }}" class="{{ $tab === 'semua' ? 'active' : '' }}">Semua</a>
</div>

<div class="adm-table-wrap">
    <table class="adm-table">
        <thead>
            <tr><th>Pesanan</th><th>Pelanggan</th><th>Metode</th><th>Nominal</th><th>Dibuat</th><th>Status</th></tr>
        </thead>
        <tbody>
            @forelse ($orders as $order)
                <tr @class(['is-selected' => $selected && $selected->id === $order->id]) onclick="location='{{ route('admin.payments.index', ['tab' => $tab, 'order' => $order->id]) }}'" style="cursor:pointer">
                    <td class="mono">#{{ $order->code }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ ucfirst($order->payment_method) }}</td>
                    <td><strong>Rp {{ number_format($order->total_price, 0, ',', '.') }}</strong></td>
                    <td>{{ $order->created_at->format('H:i') }} WIB</td>
                    <td>
                        @if ($order->status === 'menunggu pembayaran')
                            <span class="adm-chip amber">Menunggu verifikasi</span>
                        @elseif ($order->status === 'ditolak')
                            <span class="adm-chip red">Ditolak</span>
                        @else
                            <span class="adm-chip green">Disetujui</span>
                        @endif
                    </td>
                </tr>
            @empty
                <tr><td colspan="6" class="adm-empty">Tidak ada pembayaran transfer pada tab ini.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection

@section('panel')
@if ($selected)
    <div class="adm-panel-head">
        <h3>Detail #{{ $selected->code }}</h3>
        <span class="adm-chip {{ $selected->status_chip }}">{{ $selected->status === 'menunggu pembayaran' ? 'Menunggu' : ucfirst($selected->status) }}</span>
    </div>

    <div class="adm-proof">
        @if ($selected->payment_proof)
            <a href="{{ asset('storage/' . $selected->payment_proof) }}" target="_blank"><img src="{{ asset('storage/' . $selected->payment_proof) }}" alt="Bukti transfer"></a>
        @else
            @include('admin.partials.icon', ['name' => 'receipt', 'size' => 28])
            <small>Bukti transfer belum diunggah pelanggan</small>
        @endif
    </div>

    <div class="adm-kv"><span>Pengirim</span><strong>{{ $selected->user->name }}</strong></div>
    <div class="adm-kv"><span>Metode</span><strong>{{ ucfirst($selected->payment_method) }}</strong></div>
    <div class="adm-kv"><span>Nominal tagihan</span><strong>Rp {{ number_format($selected->total_price, 0, ',', '.') }}</strong></div>
    @if ($selected->payment_note)
        <div class="adm-kv"><span>Alasan penolakan</span><strong>{{ $selected->payment_note }}</strong></div>
    @endif

    @if ($selected->status === 'menunggu pembayaran')
        <div class="adm-checklist">
            <strong>Daftar periksa verifikasi</strong>
            <label><input type="checkbox" form="pay-form" required> Nominal sama dengan tagihan</label>
            <label><input type="checkbox" form="pay-form" required> Nomor pesanan sesuai</label>
            <label><input type="checkbox" form="pay-form" required> Dana sudah masuk di mutasi rekening</label>
        </div>

        <form method="POST" action="{{ route('admin.payments.decide', $selected) }}" id="pay-form">
            @csrf @method('PATCH')
            <label class="adm-label">Alasan penolakan (opsional)
                <input class="aks-input" name="payment_note" placeholder="Contoh: nominal tidak sesuai">
            </label>
            <div class="adm-actions">
                <button name="decision" value="terima" class="adm-btn">Terima</button>
                <button name="decision" value="tolak" class="adm-btn-danger" formnovalidate>Tolak</button>
            </div>
        </form>
        <p class="adm-sub">Setelah diterima, status pesanan berubah menjadi Dibayar.</p>
    @endif
@else
    <p class="adm-sub">Pilih pesanan di tabel untuk melihat detailnya.</p>
@endif
@endsection
