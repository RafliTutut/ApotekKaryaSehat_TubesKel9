@extends('layouts.app')

@section('title', $medicine->name)

@section('content')
@php
    $unit = $medicine->unit ?? 'strip';
@endphp

<a href="{{ route('medicines.index') }}" class="lp-back">
    <img src="{{ asset('Images/apotek/detail/back.svg') }}" alt="" width="14" height="14"> Kembali ke Daftar Obat
</a>

<div class="lp-detail">
    {{-- KIRI: info obat --}}
    <section class="lp-detail-card">
        <div class="lp-detail-media">
            @if ($medicine->image)
                <img src="{{ asset('Images/apotek/' . $medicine->image) }}" alt="{{ $medicine->name }}">
            @else
                <span class="lp-media-icon"><img src="{{ asset('Images/apotek/detail/pharmacy.svg') }}" alt="" width="30" height="30"></span>
            @endif
            @if ($medicine->packaging)
                <small>{{ $medicine->packaging }}</small>
            @endif
        </div>

        <div class="lp-tags">
            @if ($medicine->stock > 0)
                <span class="lp-chip">Tersedia ({{ $medicine->stock }} {{ ucfirst($unit) }})</span>
            @else
                <span class="lp-chip red">Stok Habis</span>
            @endif
            @if ($medicine->requires_prescription)
                <span class="lp-chip warn">Wajib Resep Dokter</span>
            @endif
            <span class="lp-chip gray">
                <img src="{{ asset('Images/apotek/detail/pharmacy.svg') }}" alt="" width="12" height="12"> Hanya Ambil di Apotek
            </span>
        </div>

        <h1 class="lp-detail-title">{{ $medicine->name }}</h1>
        <p class="lp-detail-desc">{{ $medicine->description }}</p>

        <div class="lp-notes">
            <div class="lp-note green">
                <strong>Dosis &amp; Aturan Pakai</strong>
                <p>{{ $medicine->dosage ?? 'Gunakan sesuai petunjuk dokter atau apoteker, dan ikuti aturan pakai pada kemasan.' }}</p>
            </div>
            <div class="lp-note yellow">
                <strong>Perhatian Kefarmasian</strong>
                <p>{{ $medicine->warning ?? 'Informasikan kepada apoteker jika Anda memiliki riwayat alergi, gangguan ginjal, atau sedang hamil/menyusui.' }}</p>
            </div>
        </div>
    </section>

    {{-- KANAN: kotak pembelian --}}
    <aside class="lp-detail-card lp-buybox">
        <div class="lp-price-row">
            <span>Harga per {{ $unit }}</span>
            @if ($medicine->packaging)<span>{{ $medicine->packaging }}</span>@endif
        </div>
        <div class="lp-price-big">Rp {{ number_format($medicine->price, 0, ',', '.') }}</div>
        <hr>

        @guest
            <p class="lp-login-note">Silakan <a href="{{ route('login') }}" class="lp-link">masuk</a> untuk memesan obat ini.</p>
        @else
            @if ($medicine->stock > 0)
                <form method="POST" action="{{ route('orders.store') }}" enctype="multipart/form-data"
                      id="lp-order" data-price="{{ $medicine->price }}">
                    @csrf
                    <input type="hidden" name="medicine_id" value="{{ $medicine->id }}">
                    <input type="hidden" name="payment_method" value="bayar di apotek">

                    <div class="lp-qty-row">
                        <strong>Jumlah Pesanan</strong>
                        <div class="lp-qty">
                            <button type="button" id="lp-minus">-</button>
                            <input type="number" name="quantity" id="lp-qty" value="1" min="1" max="{{ $medicine->stock }}" required>
                            <button type="button" id="lp-plus">+</button>
                        </div>
                    </div>

                    <div class="lp-pickup">
                        <img src="{{ asset('images/apotek/detail/pickup.svg') }}" alt="" width="18" height="18">
                        <div>
                            <strong>Pengambilan di Apotek (Pick Up)</strong>
                            <p>Obat ini tidak dikirim kurir. Setelah pesanan diverifikasi, ambil langsung di kasir apotek Jl. Jend. Sudirman No.07, Purwokerto Selatan.</p>
                        </div>
                    </div>

                    @if ($medicine->requires_prescription)
                        <label class="lp-upload">
                            <span>Unggah resep dokter (JPG, PNG, PDF, maks. 2 MB)</span>
                            <input type="file" name="prescription" accept=".jpg,.jpeg,.png,.pdf" required>
                        </label>
                    @endif

                    <div class="lp-subtotal">
                        <span>Subtotal (<span id="lp-sub-qty">1</span> {{ $unit }})</span>
                        <strong id="lp-sub-total">Rp {{ number_format($medicine->price, 0, ',', '.') }}</strong>
                    </div>

                    <button type="submit" class="lp-btn-dark">
                        <img src="{{ asset('images/apotek/detail/cart.svg') }}" alt="" width="18" height="18"> Pesan Sekarang
                    </button>
                </form>
            @else
                <p class="lp-login-note"><span class="lp-chip red">Stok habis</span></p>
            @endif
        @endguest

        @if (!empty($waLink))
            <a href="{{ $waLink }}" target="_blank" rel="noopener" class="lp-btn-outline">
                <img src="{{ asset('images/apotek/detail/message.svg') }}" alt="" width="18" height="18"> Tanya Apoteker via WhatsApp
            </a>
        @endif
    </aside>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const form = document.getElementById('lp-order');
    if (!form) return;
    const price = parseInt(form.dataset.price, 10);
    const qty = document.getElementById('lp-qty');
    const max = parseInt(qty.max, 10);
    const fmt = n => 'Rp ' + n.toLocaleString('id-ID');

    function update() {
        let v = parseInt(qty.value, 10) || 1;
        v = Math.max(1, Math.min(max, v));
        qty.value = v;
        document.getElementById('lp-sub-qty').textContent = v;
        document.getElementById('lp-sub-total').textContent = fmt(price * v);
    }
    document.getElementById('lp-minus').addEventListener('click', () => { qty.value = (parseInt(qty.value, 10) || 1) - 1; update(); });
    document.getElementById('lp-plus').addEventListener('click', () => { qty.value = (parseInt(qty.value, 10) || 1) + 1; update(); });
    qty.addEventListener('input', update);
});
</script>
@endsection