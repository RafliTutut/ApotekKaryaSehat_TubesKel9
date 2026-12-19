@extends('layouts.app')

@section('content')
<div class="aks-auth-promo" style="margin-bottom: 24px;">
    <h1>Apotek Karya Sehat</h1>
    <p class="aks-slogan">We Serve With Love, Melayani Sejak 1999</p>
    <a class="btn-aks-primary" href="{{ route('medicines.index') }}">Cari Obat</a>
</div>

<div style="display: flex; flex-wrap: wrap; justify-content: space-between; align-items: center; gap: 12px;">
    <div>
        <h2 style="margin: 0;">Obat Terbaru</h2>
        <p class="aks-product-desc" style="margin: 4px 0 0;">Menampilkan {{ $medicines->count() }} obat terbaru</p>
    </div>

    <div style="display: flex; gap: 8px; flex-wrap: wrap;">
        <input id="aks-home-search" class="aks-input" type="search" placeholder="Cari nama obat..." style="width: 240px; margin: 0;">
    </div>
</div>

<div class="aks-catalog-shell">
    <aside class="aks-card aks-filter-sidebar">
        <div style="display: flex; justify-content: space-between; align-items: center; margin-bottom: 14px;">
            <strong>Filter Obat</strong>
            <button type="button" id="aks-reset-filter" class="btn-aks-outline" style="padding: 4px 10px; font-size: 12px;">Reset</button>
        </div>

        <div class="aks-filter-group">
            <p class="aks-filter-title">Kategori Obat</p>
            <label class="aks-filter-option">
                <input type="radio" name="aks_cat" value="" checked>
                <span>Semua Kategori</span>
            </label>
            @foreach ($medicines->pluck('category')->filter()->unique()->values() as $cat)
                <label class="aks-filter-option">
                    <input type="radio" name="aks_cat" value="{{ strtolower($cat) }}">
                    <span>{{ $cat }}</span>
                </label>
            @endforeach
        </div>

        <div class="aks-filter-group">
            <p class="aks-filter-title">Jenis Obat</p>
            <label class="aks-filter-option">
                <input type="checkbox" id="aks-filter-bebas">
                <span>Obat Bebas</span>
            </label>
            <label class="aks-filter-option">
                <input type="checkbox" id="aks-filter-resep">
                <span>Wajib Resep Dokter</span>
            </label>
        </div>

        <div class="aks-filter-group">
            <p class="aks-filter-title">Status Stok</p>
            <label class="aks-filter-option">
                <input type="checkbox" id="aks-filter-tersedia">
                <span>Hanya tampilkan yang tersedia</span>
            </label>
        </div>
    </aside>

    <div class="aks-catalog-grid-3" id="aks-home-grid">
        @foreach ($medicines as $medicine)
            <div class="aks-home-item"
                 data-name="{{ strtolower($medicine->name) }}"
                 data-category="{{ strtolower($medicine->category) }}"
                 data-recipe="{{ $medicine->requires_prescription ? '1' : '0' }}"
                 data-stock="{{ $medicine->stock }}">
                @include('medicines.card')
            </div>
        @endforeach
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const searchInput = document.getElementById('aks-home-search');
    const resetBtn = document.getElementById('aks-reset-filter');
    const bebasCheck = document.getElementById('aks-filter-bebas');
    const resepCheck = document.getElementById('aks-filter-resep');
    const tersediaCheck = document.getElementById('aks-filter-tersedia');
    const items = Array.from(document.querySelectorAll('#aks-home-grid .aks-home-item'));

    function applyFilter() {
        const q = (searchInput?.value || '').trim().toLowerCase();
        const selectedCat = document.querySelector('input[name="aks_cat"]:checked')?.value || '';
        const wantBebas = !!bebasCheck?.checked;
        const wantResep = !!resepCheck?.checked;
        const wantTersedia = !!tersediaCheck?.checked;

        items.forEach(function (el) {
            const name = el.dataset.name || '';
            const cat = el.dataset.category || '';
            const isRecipe = el.dataset.recipe === '1';
            const stock = parseInt(el.dataset.stock || '0', 10);

            let visible = true;
            if (q && !name.includes(q) && !cat.includes(q)) visible = false;
            if (selectedCat && cat !== selectedCat) visible = false;
            if (wantBebas !== wantResep) {
                if (wantBebas && isRecipe) visible = false;
                if (wantResep && !isRecipe) visible = false;
            }
            if (wantTersedia && stock <= 0) visible = false;

            el.style.display = visible ? '' : 'none';
        });
    }

    searchInput?.addEventListener('input', applyFilter);
    document.querySelectorAll('input[name="aks_cat"]').forEach(r => r.addEventListener('change', applyFilter));
    bebasCheck?.addEventListener('change', applyFilter);
    resepCheck?.addEventListener('change', applyFilter);
    tersediaCheck?.addEventListener('change', applyFilter);

    resetBtn?.addEventListener('click', function () {
        if (searchInput) searchInput.value = '';
        const allRadio = document.querySelector('input[name="aks_cat"][value=""]');
        if (allRadio) allRadio.checked = true;
        if (bebasCheck) bebasCheck.checked = false;
        if (resepCheck) resepCheck.checked = false;
        if (tersediaCheck) tersediaCheck.checked = false;
        applyFilter();
    });
});
</script>
@endsection
