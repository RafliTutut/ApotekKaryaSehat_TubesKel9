@extends('layouts.app')

@section('title', $medicine->name . ' - Apotek Karya Sehat')

@section('content')
<a class="aks-back-link" href="{{ route('medicines.index') }}">&larr; Kembali ke Daftar Obat</a>

<div class="aks-figma-2col">
    <div class="aks-card">
        <div class="aks-detail-media">
            @if ($medicine->image)
                <img src="{{ asset('storage/' . $medicine->image) }}" alt="{{ $medicine->name }}" style="max-height: 220px; border-radius: 10px;">
            @else
                <span class="aks-detail-icon-circle">+</span>
                <span style="font-size: 13px; color: var(--text-subtle);">Kemasan &middot; {{ $medicine->category }}</span>
            @endif
        </div>

        <div style="display: flex; flex-wrap: wrap; gap: 8px; margin-bottom: 10px;">
            @if ($medicine->stock > 0)
                <span class="aks-badge aks-badge-success">Tersedia ({{ $medicine->stock }})</span>
            @else
                <span class="aks-badge aks-badge-danger">Stok Habis</span>
            @endif
            <span class="aks-badge aks-badge-success">{{ $medicine->category }}</span>
            @if ($medicine->requires_prescription)
                <span class="aks-badge aks-badge-recipe">Wajib Resep Dokter</span>
            @endif
        </div>

        <h2 style="margin: 6px 0 8px;">{{ $medicine->name }}</h2>
        <div class="aks-price-hero">Rp{{ number_format($medicine->price, 0, ',', '.') }}</div>
        <p style="color: var(--text-muted); line-height: 1.6; margin: 0;">
            {{ $medicine->description ?: 'Informasi deskripsi obat belum ditambahkan oleh apotek.' }}
        </p>

        <div class="aks-detail-notes-grid">
            <div class="aks-note-box neutral">
                <h4>Dosis &amp; Aturan Pakai</h4>
                <p style="margin: 0;">Gunakan sesuai anjuran dokter atau informasi pada kemasan serta petunjuk apoteker.</p>
            </div>
            <div class="aks-note-box warning">
                <h4>Perhatian Kefarmasian</h4>
                <p style="margin: 0;">
                    @if ($medicine->requires_prescription)
                        Obat wajib resep dokter. Unggah file resep (JPG, PNG, atau PDF, maks. 2 MB) saat memesan.
                    @else
                        Konsultasikan dengan apoteker bila memiliki kondisi medis khusus, alergi, hamil, atau menyusui.
                    @endif
                </p>
            </div>
        </div>
    </div>

    <div class="aks-card">
        <h3 style="margin-top: 0;">Pemesanan Obat</h3>

        <div class="aks-pickup-callout">
            <strong>Pengambilan &amp; Pengiriman</strong>
            <span>Anda dapat memilih metode pembayaran dan mengisi alamat pengiriman (atau kosongkan jika ambil langsung di apotek).</span>
        </div>

        @guest
            <p style="color: var(--text-muted); margin-bottom: 14px;">Silakan masuk terlebih dahulu untuk membuat pesanan obat.</p>
            <a class="btn-aks-primary" href="{{ route('login') }}" style="width: 100%;">Masuk untuk Memesan</a>
        @else
            @if ($medicine->stock > 0)
                <form method="POST" action="{{ route('orders.store') }}" enctype="multipart/form-data">
                    @csrf
                    <input type="hidden" name="medicine_id" value="{{ $medicine->id }}">

                    <label>Jumlah Pesanan
                        <input id="qtyInput" class="aks-input" type="number" name="quantity" value="{{ old('quantity', 1) }}" min="1" max="{{ $medicine->stock }}" required>
                    </label>

                    <label>Metode Pembayaran
                        <select class="aks-input" name="payment_method">
                            <option value="bayar di apotek" @selected(old('payment_method') === 'bayar di apotek')>Bayar di Apotek</option>
                            <option value="transfer bank" @selected(old('payment_method') === 'transfer bank')>Transfer Bank</option>
                        </select>
                    </label>

                    <label>Alamat Pengiriman (kosongkan jika ambil di apotek)
                        <textarea class="aks-input" name="shipping_address" rows="2" placeholder="Masukkan alamat lengkap jika dikirim...">{{ old('shipping_address') }}</textarea>
                    </label>

                    @if ($medicine->requires_prescription)
                        <label class="aks-upload-box-lg" style="display: block;">
                            <div style="font-weight: 700; margin-bottom: 4px;">Unggah Resep Dokter (Wajib)</div>
                            <div style="font-size: 12px; color: var(--text-muted); margin-bottom: 10px;">Format: JPG, PNG, atau PDF (Maks. 2 MB)</div>
                            <input type="file" name="prescription" accept=".jpg,.jpeg,.png,.pdf" required>
                        </label>
                    @endif

                    <div class="aks-total-box">
                        <span>Perkiraan Subtotal</span>
                        <span id="subtotalText">Rp{{ number_format($medicine->price * (int) old('quantity', 1), 0, ',', '.') }}</span>
                    </div>

                    <button type="submit" class="btn-aks-primary" style="width: 100%;">
                        {{ $medicine->requires_prescription ? 'Kirim Pesanan &amp; Resep' : 'Pesan Sekarang' }}
                    </button>
                </form>
            @else
                <div class="aks-alert danger">Stok obat sedang habis. Silakan cek kembali nanti atau hubungi apotek.</div>
            @endif
        @endguest

        @if ($waLink)
            <div style="margin-top: 12px;">
                <a class="btn-aks-outline" href="{{ $waLink }}" target="_blank" rel="noopener" style="width: 100%; text-align: center; display: inline-block;">
                    Tanya Apoteker via WhatsApp
                </a>
            </div>
        @endif
    </div>
</div>

@if ($medicine->stock > 0)
<script>
    const qtyEl = document.getElementById('qtyInput');
    const subEl = document.getElementById('subtotalText');
    const unitPrice = {{ (int) $medicine->price }};
    if (qtyEl && subEl) {
        qtyEl.addEventListener('input', () => {
            const q = Math.max(1, parseInt(qtyEl.value || '1', 10));
            subEl.textContent = 'Rp' + (q * unitPrice).toLocaleString('id-ID');
        });
    }
</script>
@endif
@endsection
