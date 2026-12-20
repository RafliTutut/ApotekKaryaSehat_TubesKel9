@extends('layouts.app')

@section('title', 'Beranda - Apotek Karya Sehat')

@section('content')
{{-- HERO --}}
<section class="lp-hero">
    <div>
        <p class="lp-kicker">“We Serve With Love” — Melayani Sejak 1999</p>
        <h1>Pelayanan Kefarmasian Modern &amp; Terpercaya untuk Keluarga Anda</h1>
        <p class="lp-desc">Temukan obat bebas, vitamin, hingga penebusan resep dokter secara cepat, aman, dan didampingi langsung oleh Apoteker Penanggung Jawab berlisensi.</p>
        <div class="lp-search">
            <input id="lp-search" type="search" placeholder="Cari nama obat, vitamin, atau kategori...">
            <button type="button" id="lp-search-btn" class="btn-aks-primary">Cari Obat</button>
        </div>
        <div class="lp-badges">
            <span>✔ 100% Obat Resmi BPOM</span>
            <span>✔ Verifikasi Resep oleh APJ</span>
        </div>
    </div>
    <div class="lp-hero-photo">
        <img src="{{ asset('Images/apotek/landing-apotek.png') }}" alt="Apoteker melayani pelanggan di Apotek Karya Sehat">
        <div class="lp-float top"><strong>Layanan Resep Dokter</strong>Unggah Foto &amp; Tebus Praktis</div>
        <div class="lp-float bottom"><strong>Apoteker Berlisensi</strong>Siap Konsultasi Setiap Hari</div>
    </div>
</section>

{{-- INFORMASI APOTEK --}}
<h2 class="lp-section-title">Informasi Apotek &amp; Layanan Utama</h2>
<p class="lp-sub">Akses cepat jadwal buka, lokasi apotek koperasi, dan konsultasi langsung dengan apoteker tanpa perlu masuk akun.</p>
<div class="lp-info">
    <div class="lp-info-card">
        <div class="lp-info-top">
            <span class="lp-icon-box"><img src="{{ asset('images/apotek/clock.svg') }}" alt="" width="22" height="22"></span>
            <span class="lp-chip">Buka Sekarang</span>
        </div>
        <h3>Jam Operasional</h3>
        <div class="lp-info-body">
            <p>Buka Setiap Hari</p>
            <p>Senin–Sabtu: 07.00–22.00 WIB</p>
            <p>Minggu: 07.00–21.00 WIB</p>
        </div>
        <a class="lp-info-link" href="{{ route('medicines.index') }}">
            <img src="{{ asset('images/apotek/document-text.svg') }}" alt="" width="18" height="18">
            Layanan Resep &amp; Obat Bebas
        </a>
    </div>

    <div class="lp-info-card">
        <div class="lp-info-top">
            <span class="lp-icon-box"><img src="{{ asset('images/apotek/car.svg') }}" alt="" width="22" height="22"></span>
            <span class="lp-chip gray">Parkir Luas</span>
        </div>
        <h3>Lokasi Apotek</h3>
        <div class="lp-info-body">
            <p>Jl. Jend. Sudirman No. 07, Berkoh, Kec. Purwokerto Sel., Kabupaten Banyumas, Jawa Tengah 53146</p>
        </div>
        <a class="lp-info-link" href="https://maps.google.com/?q=Apotek+Karya+Sehat+Purwokerto" target="_blank" rel="noopener">
            Lihat Rute di Peta
        </a>
    </div>

    <div class="lp-info-card">
        <div class="lp-info-top">
            <span class="lp-icon-box warn"><img src="{{ asset('images/apotek/call-calling.svg') }}" alt="" width="22" height="22"></span>
            <span class="lp-chip warn">Respon Cepat</span>
        </div>
        <h3>Kontak &amp; Konsultasi</h3>
        <div class="lp-info-body">
            <p>WhatsApp / Telegram: +62 811-2607-114</p>
        </div>
        <a class="lp-info-btn" href="https://wa.me/628112607114" target="_blank" rel="noopener">
            <img src="{{ asset('images/apotek/message-text.svg') }}" alt="" width="18" height="18">
            Konsultasi Sekarang
        </a>
    </div>
</div>

{{-- KATALOG --}}
<div class="lp-cat-head" id="lp-katalog">
    <div>
        <h2 class="lp-section-title">Katalog Obat Pilihan</h2>
        <p class="lp-sub" style="margin:0">Ketersediaan stok terpantau langsung oleh apotek kami.</p>
    </div>
    <div class="lp-pills">
        <button type="button" class="lp-pill active" data-filter="all">Semua</button>
        <button type="button" class="lp-pill" data-filter="bebas">Obat Bebas</button>
        <button type="button" class="lp-pill" data-filter="vitamin">Vitamin &amp; Suplemen</button>
        <button type="button" class="lp-pill" data-filter="resep">Obat Resep</button>
    </div>
</div>

<div class="lp-grid" id="lp-grid">
    @foreach ($medicines as $medicine)
        <div class="lp-card"
             data-name="{{ strtolower($medicine->name) }}"
             data-category="{{ strtolower($medicine->category) }}"
             data-recipe="{{ $medicine->requires_prescription ? '1' : '0' }}">
            <div class="lp-img">
                @if ($medicine->image)
                    <img src="{{ asset('Images/apotek/' . $medicine->image) }}" alt="{{ $medicine->name }}">
                @else
                    <span>+</span>
                @endif
            </div>
            <div class="lp-tags">
                @if ($medicine->stock > 0)
                    <span class="lp-chip">Tersedia</span>
                @else
                    <span class="lp-chip warn">Stok habis</span>
                @endif
                @if ($medicine->requires_prescription)
                    <span class="lp-chip warn">Wajib Resep</span>
                @endif
            </div>
            <h3>{{ $medicine->name }}</h3>
            <p class="lp-meta">{{ \Illuminate\Support\Str::limit($medicine->description, 60) }}</p>
            <div class="lp-buy">
                <span class="lp-price">Rp {{ number_format($medicine->price, 0, ',', '.') }}</span>
                <a class="btn-aks-primary" href="{{ url('/obat/' . $medicine->id) }}">Beli &amp; Lihat Detail</a>
            </div>
        </div>
    @endforeach
</div>

{{-- SEJARAH --}}
<section class="lp-story">
    <div>
        <p class="lp-kicker">Sejarah &amp; Dedikasi Sejak 1999</p>
        <h2>Dikelola Koperasi dengan Pengawasan Penuh Apoteker Penanggung Jawab</h2>
        <p style="color:#5a6b61;margin:0">Berdiri sejak tahun 1999, Apotek Karya Sehat hadir sebagai apotek koperasi yang mengutamakan kejujuran harga, keaslian obat, dan pendampingan terapi yang hangat bagi setiap keluarga.</p>
    </div>
    <div class="lp-quote">
        “Setiap resep yang kami racik bukan sekadar obat, melainkan wujud kepedulian tulus untuk kesembuhan Anda — We Serve With Love.”
        <small>apt. Tanjung, S.Farm. · Apoteker Penanggung Jawab</small>
    </div>
</section>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const cards = Array.from(document.querySelectorAll('#lp-grid .lp-card'));
    const pills = Array.from(document.querySelectorAll('.lp-pill'));
    const search = document.getElementById('lp-search');
    let active = 'all';

    function apply() {
        const q = (search.value || '').trim().toLowerCase();
        cards.forEach(function (c) {
            const name = c.dataset.name, cat = c.dataset.category, recipe = c.dataset.recipe === '1';
            let ok = true;
            if (q && !name.includes(q) && !cat.includes(q)) ok = false;
            if (active === 'bebas' && recipe) ok = false;
            if (active === 'resep' && !recipe) ok = false;
            if (active === 'vitamin' && !(cat.includes('vitamin') || cat.includes('herbal') || cat.includes('suplemen'))) ok = false;
            c.style.display = ok ? '' : 'none';
        });
    }

    pills.forEach(function (p) {
        p.addEventListener('click', function () {
            pills.forEach(x => x.classList.remove('active'));
            p.classList.add('active');
            active = p.dataset.filter;
            apply();
        });
    });
    search.addEventListener('input', apply);
    document.getElementById('lp-search-btn').addEventListener('click', function () {
        apply();
        document.getElementById('lp-katalog').scrollIntoView({behavior: 'smooth'});
    });
});
</script>
@endsection