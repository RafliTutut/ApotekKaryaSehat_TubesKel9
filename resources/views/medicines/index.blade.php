@extends('layouts.app')

@section('title', 'Daftar & Pencarian Obat')

@section('content')
@php
    // kategori di database -> grup filter di desain
    $groupMap = ['analgesik' => 'nyeri', 'vitamin' => 'vitamin', 'antibiotik' => 'antibiotik', 'herbal' => 'batuk'];
@endphp

<section class="lp-page-head">
    <div>
        <h1>Daftar &amp; Pencarian Obat</h1>
        <p>Cari obat bebas, vitamin, atau obat resep dokter dengan informasi stok terkini.</p>
    </div>
    <input id="lp-q" type="search" placeholder="Ketik nama obat (misal: Paracetamol)...">
</section>

<div class="lp-catalog">
    <aside class="lp-filter">
        <div class="lp-filter-head">
            <strong>Filter Obat</strong>
            <button type="button" id="lp-reset" class="lp-reset">Reset</button>
        </div>

        <p class="lp-filter-title">Kategori Obat</p>
        <label><input type="radio" name="lp_cat" value="" checked> Semua Kategori</label>
        <label><input type="radio" name="lp_cat" value="nyeri"> Demam &amp; Nyeri</label>
        <label><input type="radio" name="lp_cat" value="vitamin"> Vitamin &amp; Suplemen</label>
        <label><input type="radio" name="lp_cat" value="antibiotik"> Antibiotik &amp; Infeksi</label>
        <label><input type="radio" name="lp_cat" value="batuk"> Batuk &amp; Flu</label>

        <hr>
        <p class="lp-filter-title">Jenis Obat</p>
        <label><input type="checkbox" id="lp-bebas" checked> Obat Bebas</label>
        <label><input type="checkbox" id="lp-resep" checked> Wajib Resep Dokter</label>

        <hr>
        <p class="lp-filter-title">Status Stok</p>
        <label><input type="checkbox" id="lp-ready"> Hanya tampilkan yang tersedia</label>
    </aside>

    <div>
        <p class="lp-count">Menampilkan <span id="lp-total">{{ $medicines->count() }}</span> produk obat</p>

        <div class="lp-grid lp-grid-3" id="lp-grid">
            @foreach ($medicines as $medicine)
                <div class="lp-card lp-item"
                     data-name="{{ strtolower($medicine->name) }}"
                     data-group="{{ $groupMap[strtolower($medicine->category)] ?? '' }}"
                     data-recipe="{{ $medicine->requires_prescription ? '1' : '0' }}"
                     data-stock="{{ $medicine->stock }}">
                    <div class="lp-img lp-img-tall">
                        @if ($medicine->image)
                            <img src="{{ asset('images/apotek/' . $medicine->image) }}" alt="{{ $medicine->name }}">
                        @else
                            <span>+</span>
                        @endif
                    </div>
                    <div class="lp-tags">
                        @if ($medicine->stock > 0)
                            <span class="lp-chip">Tersedia</span>
                        @else
                            <span class="lp-chip red">Stok Habis</span>
                        @endif
                        @if ($medicine->requires_prescription)
                            <span class="lp-chip warn">Wajib Resep Dokter</span>
                        @endif
                    </div>
                    <h3>{{ $medicine->name }}</h3>
                    <p class="lp-meta">{{ \Illuminate\Support\Str::limit($medicine->description, 60) }}</p>
                    <div class="lp-buy">
                        <span class="lp-price">Rp {{ number_format($medicine->price, 0, ',', '.') }}</span>
                        @if ($medicine->stock > 0)
                            <a class="btn-aks-primary" href="{{ url('/obat/' . $medicine->id) }}">Beli &amp; Lihat Detail</a>
                        @else
                            <span class="lp-btn-disabled">Stok Habis</span>
                        @endif
                    </div>
                </div>
            @endforeach
        </div>

        <p id="lp-empty" class="lp-empty" style="display:none">Tidak ada obat yang cocok dengan filter.</p>
    </div>
</div>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const items = Array.from(document.querySelectorAll('.lp-item'));
    const q = document.getElementById('lp-q');
    const bebas = document.getElementById('lp-bebas');
    const resep = document.getElementById('lp-resep');
    const ready = document.getElementById('lp-ready');
    const total = document.getElementById('lp-total');
    const empty = document.getElementById('lp-empty');

    function apply() {
        const text = q.value.trim().toLowerCase();
        const cat = document.querySelector('input[name="lp_cat"]:checked').value;
        let shown = 0;
        items.forEach(function (el) {
            const isRecipe = el.dataset.recipe === '1';
            let ok = true;
            if (text && !el.dataset.name.includes(text)) ok = false;
            if (cat && el.dataset.group !== cat) ok = false;
            if (bebas.checked !== resep.checked) {          // salah satu saja yang dicentang
                if (bebas.checked && isRecipe) ok = false;
                if (resep.checked && !isRecipe) ok = false;
            }
            if (ready.checked && parseInt(el.dataset.stock, 10) <= 0) ok = false;
            el.style.display = ok ? '' : 'none';
            if (ok) shown++;
        });
        total.textContent = shown;
        empty.style.display = shown ? 'none' : '';
    }

    q.addEventListener('input', apply);
    document.querySelectorAll('input[name="lp_cat"]').forEach(r => r.addEventListener('change', apply));
    [bebas, resep, ready].forEach(c => c.addEventListener('change', apply));
    document.getElementById('lp-reset').addEventListener('click', function () {
        q.value = '';
        document.querySelector('input[name="lp_cat"][value=""]').checked = true;
        bebas.checked = true; resep.checked = true; ready.checked = false;
        apply();
    });
    apply();
});
</script>
@endsection