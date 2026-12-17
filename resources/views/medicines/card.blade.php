<div class="aks-card aks-product-card">
    <div class="aks-product-thumb">
        @if ($medicine->image)
            <img src="{{ asset('storage/' . $medicine->image) }}" alt="{{ $medicine->name }}">
        @else
            <span class="aks-product-placeholder">Belum ada foto</span>
        @endif
    </div>

    <div class="aks-product-badges">
        @if ($medicine->stock > 0)
            <span class="aks-badge aks-badge-success">Tersedia</span>
        @else
            <span class="aks-badge aks-badge-danger">Stok Habis</span>
        @endif

        @if ($medicine->requires_prescription)
            <span class="aks-badge aks-badge-recipe">Wajib Resep</span>
        @endif
    </div>

    <h3 class="aks-product-title">{{ $medicine->name }}</h3>
    <p class="aks-product-desc">
        {{ $medicine->description ? \Illuminate\Support\Str::limit($medicine->description, 65) : $medicine->category . ' · Stok ' . $medicine->stock }}
    </p>

    <div class="aks-product-footer">
        <strong class="aks-product-price">Rp{{ number_format($medicine->price, 0, ',', '.') }}</strong>

        @if ($medicine->stock > 0)
            <a class="btn-aks-primary aks-product-btn" href="{{ route('medicines.show', $medicine) }}">Detail</a>
        @else
            <span class="aks-badge aks-badge-danger">Habis</span>
        @endif
    </div>
</div>
