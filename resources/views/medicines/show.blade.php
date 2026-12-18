@extends('layouts.app')

@section('title', $medicine->name . ' | Apotek Karya Sehat')

@section('content')
<div class="aks-card">
    <div class="aks-detail-media">
        @if ($medicine->image)
            <img src="{{ asset('storage/' . $medicine->image) }}" alt="{{ $medicine->name }}" style="max-height:220px">
        @else
            <span class="aks-detail-icon-circle">+</span>
        @endif
    </div>

    <h2>{{ $medicine->name }}</h2>
    <p>Rp{{ number_format($medicine->price, 0, ',', '.') }} &middot; Stok {{ $medicine->stock }}</p>
    <p>{{ $medicine->description }}</p>

    @if ($waLink)
        <a class="btn-aks-outline" href="{{ $waLink }}" target="_blank" rel="noopener">Cek Harga via WhatsApp</a>
    @endif

    {{-- Form pesan: diproses oleh OrderController (folder 03-pemesanan-unggah-resep) --}}
    @guest
        <p><a href="{{ route('login') }}">Masuk</a> untuk memesan.</p>
    @else
        @if ($medicine->stock > 0)
            <form method="POST" action="{{ route('orders.store') }}" enctype="multipart/form-data">
                @csrf
                <input type="hidden" name="medicine_id" value="{{ $medicine->id }}">
                <label>Jumlah
                    <input class="aks-input" type="number" name="quantity" value="1" min="1" max="{{ $medicine->stock }}" required>
                </label>
                <label>Pembayaran
                    <select class="aks-input" name="payment_method">
                        <option value="bayar di apotek">Bayar di apotek</option>
                        <option value="transfer bank">Transfer bank</option>
                    </select>
                </label>
                <label>Alamat pengiriman (kosongkan jika ambil di apotek)
                    <textarea class="aks-input" name="shipping_address"></textarea>
                </label>
                @if ($medicine->requires_prescription)
                    <label class="aks-upload-box-lg">Unggah resep dokter (JPG, PNG, PDF, maks. 2 MB)
                        <input type="file" name="prescription" accept=".jpg,.jpeg,.png,.pdf" required>
                    </label>
                @endif
                <button class="btn-aks-primary">Pesan Sekarang</button>
            </form>
        @else
            <p><span class="aks-badge aks-badge-danger">Stok habis</span></p>
        @endif
    @endguest
</div>
@endsection
