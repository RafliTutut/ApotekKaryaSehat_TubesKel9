<div class="aks-card">
    @if ($medicine->image)
        <img class="aks-product-image" src="{{ asset('Images/apotek/' . $medicine->image) }}" alt="{{ $medicine->name }}" loading="lazy">
    @endif
    <span class="aks-badge aks-badge-success">{{ $medicine->category }}</span>
    @if ($medicine->requires_prescription)
        <span class="aks-badge aks-badge-recipe">Wajib Resep</span>
    @endif
    <h3>{{ $medicine->name }}</h3>
    <p>Rp{{ number_format($medicine->price, 0, ',', '.') }} &middot; Stok {{ $medicine->stock }}</p>
    <a class="btn-aks-primary" href="{{ route('medicines.show', $medicine) }}">Lihat Detail</a>
</div>