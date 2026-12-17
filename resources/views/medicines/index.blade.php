<!DOCTYPE html>
<html lang="id">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Apotek Karya Sehat — Daftar & Pencarian Obat</title>
    <style>
        :root {
            --green-900: #14532d;
            --green-800: #166534;
            --green-600: #16a34a;
            --green-100: #dcfce7;
            --amber-100: #fef3c7;
            --amber-800: #92400e;
            --bg-page: #f4f6f5;
            --bg-card: #ffffff;
            --border: #e5e7eb;
            --text-main: #111827;
            --text-muted: #6b7280;
        }
        * { box-sizing: border-box; }
        body {
            margin: 0;
            font-family: system-ui, -apple-system, "Segoe UI", Roboto, Arial, sans-serif;
            background: var(--bg-page);
            color: var(--text-main);
        }
        a { color: inherit; text-decoration: none; }

        /* Topbar */
        .topbar {
            background: var(--bg-card);
            border-bottom: 1px solid var(--border);
            padding: 12px 36px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 16px;
            flex-wrap: wrap;
        }
        .brand { display: flex; align-items: center; gap: 10px; }
        .brand-badge {
            width: 34px; height: 34px; border-radius: 50%;
            background: var(--green-100); color: var(--green-900);
            display: grid; place-items: center; font-weight: 800; font-size: 14px;
        }
        .brand-name { font-weight: 700; font-size: 15px; color: var(--green-900); }
        .brand-tag { font-size: 11px; color: var(--green-600); font-style: italic; }
        .nav { display: flex; align-items: center; gap: 22px; font-size: 13px; color: var(--text-muted); }
        .nav a.active {
            color: var(--green-900); font-weight: 700;
            border-bottom: 2px solid var(--green-600); padding-bottom: 4px;
        }
        .pill {
            display: flex; align-items: center; gap: 8px;
            background: #f9fafb; border: 1px solid var(--border);
            padding: 5px 12px; border-radius: 999px; font-size: 12px; font-weight: 600;
        }
        .pill-dot {
            width: 24px; height: 24px; border-radius: 50%;
            background: var(--green-100); color: var(--green-900);
            display: grid; place-items: center; font-size: 11px; font-weight: 700;
        }

        /* Main Container */
        .wrap { max-width: 1140px; margin: 24px auto; padding: 0 20px; }

        /* Banner Search */
        .search-banner {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 20px 24px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 18px;
            flex-wrap: wrap;
            margin-bottom: 22px;
        }
        .search-banner h1 { margin: 0 0 4px; font-size: 21px; }
        .search-banner p { margin: 0; font-size: 13px; color: var(--text-muted); }
        .search-box {
            width: 310px; max-width: 100%;
            padding: 10px 14px;
            border: 1px solid var(--border);
            border-radius: 8px;
            font-size: 13px;
            background: #f9fafb;
        }

        /* Layout Sidebar + Grid */
        .grid-layout {
            display: grid;
            grid-template-columns: 235px 1fr;
            gap: 22px;
            align-items: start;
        }
        @media (max-width: 820px) { .grid-layout { grid-template-columns: 1fr; } }

        .card-box {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 18px;
        }
        .filter-top {
            display: flex; justify-content: space-between; align-items: center;
            margin-bottom: 14px;
        }
        .filter-top h2 { margin: 0; font-size: 15px; }
        .btn-reset {
            background: none; border: none; padding: 0;
            color: var(--green-600); font-size: 12px; font-weight: 600; cursor: pointer;
        }
        .filter-sec { margin-bottom: 16px; }
        .filter-sec-title { font-size: 12px; font-weight: 700; margin-bottom: 8px; }
        .opt-row {
            display: flex; align-items: center; gap: 8px;
            font-size: 13px; color: var(--text-muted); margin-bottom: 7px; cursor: pointer;
        }
        .opt-row input { accent-color: var(--green-600); margin: 0; }

        .count-text { font-size: 12px; color: var(--text-muted); margin-bottom: 12px; }

        /* 3-Column Drug Cards */
        .drug-grid {
            display: grid;
            grid-template-columns: repeat(3, minmax(0, 1fr));
            gap: 16px;
        }
        @media (max-width: 980px) { .drug-grid { grid-template-columns: repeat(2, minmax(0, 1fr)); } }
        @media (max-width: 580px) { .drug-grid { grid-template-columns: 1fr; } }

        .drug-card {
            background: var(--bg-card);
            border: 1px solid var(--border);
            border-radius: 12px;
            padding: 14px;
            display: flex;
            flex-direction: column;
            justify-content: space-between;
            gap: 10px;
        }
        .drug-img {
            height: 128px;
            border-radius: 8px;
            background: #f3f4f6;
            color: var(--text-muted);
            font-size: 12px;
            font-weight: 600;
            display: grid;
            place-items: center;
            overflow: hidden;
        }
        .drug-img img { width: 100%; height: 100%; object-fit: cover; }
        .badges { display: flex; gap: 6px; flex-wrap: wrap; }
        .b-avail {
            background: var(--green-100); color: var(--green-900);
            font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 999px;
        }
        .b-empty {
            background: #f3f4f6; color: var(--text-muted);
            font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 999px;
        }
        .b-rx {
            background: var(--amber-100); color: var(--amber-800);
            font-size: 11px; font-weight: 600; padding: 2px 8px; border-radius: 999px;
        }
        .drug-title { margin: 2px 0; font-size: 15px; font-weight: 700; }
        .drug-meta { margin: 0; font-size: 12px; color: var(--text-muted); line-height: 1.4; }
        .drug-bottom {
            border-top: 1px solid #f1f5f9;
            padding-top: 10px;
            display: flex;
            align-items: center;
            justify-content: space-between;
            gap: 8px;
        }
        .drug-price { font-weight: 700; font-size: 14px; }
        .btn-green {
            background: var(--green-800); color: #fff;
            border: none; border-radius: 7px;
            padding: 7px 12px; font-size: 12px; font-weight: 600;
            cursor: pointer; display: inline-block;
        }
        .btn-green:hover { background: var(--green-900); }

        /* Footer */
        .footer {
            margin-top: 42px;
            background: var(--green-900);
            color: #ecfdf5;
            padding: 28px 36px;
            font-size: 12px;
        }
        .footer-inner {
            max-width: 1140px; margin: 0 auto;
            display: grid; grid-template-columns: repeat(auto-fit, minmax(220px, 1fr)); gap: 24px;
        }
        .footer h3 { margin: 0 0 8px; font-size: 14px; color: #fff; }
        .footer p { margin: 4px 0; color: #d1fae5; line-height: 1.5; }
    </style>
</head>
<body>
    <header class="topbar">
        <div class="brand">
            <div class="brand-badge">AK</div>
            <div>
                <div class="brand-name">Apotek Karya Sehat</div>
                <div class="brand-tag">We Serve With Love</div>
            </div>
        </div>
        <nav class="nav">
            <a href="{{ url('/') }}">Beranda</a>
            <a href="{{ url('/medicines') }}" class="active">Daftar Obat</a>
            <a href="{{ url('/pickups') }}">Informasi Apotek</a>
            <a href="{{ route('medicines.show', $med) }}">Pesanan Saya</a>
        </nav>
        <div class="pill">
            <span class="pill-dot">AK</span>
            <span>Apotek Karya Sehat</span>
        </div>
    </header>

    <main class="wrap">
        <section class="search-banner">
            <div>
                <h1>Daftar &amp; Pencarian Obat</h1>
                <p>Cari obat bebas, vitamin, atau obat resep dokter dengan informasi stok terkini.</p>
            </div>
            <input id="qInput" type="text" class="search-box" placeholder="Ketik nama obat (misal: Paracetamol)...">
        </section>

        <div class="grid-layout">
            <aside class="card-box">
                <div class="filter-top">
                    <h2>Filter Obat</h2>
                    <button type="button" id="btnReset" class="btn-reset">Reset</button>
                </div>

                <div class="filter-sec">
                    <div class="filter-sec-title">Kategori Obat</div>
                    <label class="opt-row">
                        <input type="radio" name="catRadio" value="" checked> Semua Kategori
                    </label>
                    @foreach (($categories ?? collect()) as $cat)
                        <label class="opt-row">
                            <input type="radio" name="catRadio" value="{{ strtolower($cat->name) }}"> {{ $cat->name }}
                        </label>
                    @endforeach
                </div>

                <div class="filter-sec">
                    <div class="filter-sec-title">Jenis Obat</div>
                    <label class="opt-row">
                        <input type="checkbox" id="chkBebas" checked> Obat Bebas
                    </label>
                    <label class="opt-row">
                        <input type="checkbox" id="chkResep" checked> Wajib Resep Dokter
                    </label>
                </div>

                <div class="filter-sec" style="margin-bottom:0;">
                    <div class="filter-sec-title">Status Stok</div>
                    <label class="opt-row" style="margin-bottom:0;">
                        <input type="checkbox" id="chkStok"> Hanya tampilkan yang tersedia
                    </label>
                </div>
            </aside>

            <div>
                <div id="countLabel" class="count-text">
                    Menampilkan {{ ($medicines ?? collect())->count() }} produk obat
                </div>

                <div id="cardsWrap" class="drug-grid">
                    @forelse (($medicines ?? collect()) as $med)
                        @php
                            $stok = (int) ($med->stock ?? 0);
                            $harga = (float) ($med->price ?? 0);
                            $wajibResep = !empty($med->requires_prescription);
                            $namaKat = strtolower($med->category->name ?? '');
                            $foto = $med->image_url ?? (!empty($med->image) ? asset('storage/' . $med->image) : null);
                        @endphp
                        <article class="drug-card"
                            data-nama="{{ strtolower($med->name ?? '') }}"
                            data-kat="{{ $namaKat }}"
                            data-resep="{{ $wajibResep ? '1' : '0' }}"
                            data-stok="{{ $stok }}">
                            <div>
                                <div class="drug-img">
                                    @if ($foto)
                                        <img src="{{ $foto }}" alt="{{ $med->name }}">
                                    @else
                                        <span>Belum ada foto</span>
                                    @endif
                                </div>
                                <div class="badges" style="margin-top:10px;">
                                    @if ($stok > 0)
                                        <span class="b-avail">Tersedia</span>
                                    @else
                                        <span class="b-empty">Stok Habis</span>
                                    @endif
                                    @if ($wajibResep)
                                        <span class="b-rx">Wajib Resep Dokter</span>
                                    @endif
                                </div>
                                <h3 class="drug-title">{{ $med->name }}</h3>
                                <p class="drug-meta">
                                    {{ $med->category->name ?? 'Umum' }} &bull; Stok {{ $stok }}
                                </p>
                            </div>
                            <div class="drug-bottom">
                                <span class="drug-price">Rp {{ number_format($harga, 0, ',', '.') }}</span>
                                <a href="{{ route('medicines.show', $med) }}" class="btn-green">Lihat Detail</a>
                            </div>
                        </article>
                    @empty
                        <div class="card-box" style="grid-column: 1 / -1;">Belum ada data obat.</div>
                    @endforelse
                </div>
            </div>
        </div>
    </main>

    <footer class="footer">
        <div class="footer-inner">
            <div>
                <h3>Apotek Karya Sehat</h3>
                <p>"We Serve With Love" — Sejak 1999</p>
                <p>Apotek koperasi terpercaya dengan layanan tebus resep dokter dan konsultasi apoteker berlisensi.</p>
            </div>
            <div>
                <h3>Navigasi Cepat</h3>
                <p><a href="{{ url('/') }}">Beranda</a></p>
                <p><a href="{{ url('/medicines') }}">Daftar &amp; Pencarian Obat</a></p>
                <p><a href="{{ url('/pickups') }}">Informasi Apotek</a></p>
                <p><a href="{{ route('medicines.show', $med) }}">Pesanan Saya</a></p>
            </div>
            <div>
                <h3>Hubungi Kami</h3>
                <p>Buka Setiap Hari</p>
                <p>Senin–Sabtu: 07.00–22.00 WIB</p>
                <p>Minggu: 07.00–21.00 WIB</p>
            </div>
        </div>
    </footer>

    <script>
        const qInput = document.getElementById('qInput');
        const chkBebas = document.getElementById('chkBebas');
        const chkResep = document.getElementById('chkResep');
        const chkStok = document.getElementById('chkStok');
        const btnReset = document.getElementById('btnReset');
        const cards = Array.from(document.querySelectorAll('.drug-card'));
        const countLabel = document.getElementById('countLabel');

        function filterCards() {
            const q = (qInput.value || '').trim().toLowerCase();
            const cat = document.querySelector('input[name="catRadio"]:checked')?.value || '';
            let shown = 0;

            cards.forEach(card => {
                const nama = card.dataset.nama || '';
                const kat = card.dataset.kat || '';
                const resep = card.dataset.resep === '1';
                const stok = parseInt(card.dataset.stok || '0', 10);

                const okQ = !q || nama.includes(q) || kat.includes(q);
                const okCat = !cat || kat === cat;
                const okJenis = (resep && chkResep.checked) || (!resep && chkBebas.checked);
                const okStok = !chkStok.checked || stok > 0;

                const visible = okQ && okCat && okJenis && okStok;
                card.style.display = visible ? '' : 'none';
                if (visible) shown++;
            });

            countLabel.textContent = `Menampilkan ${shown} produk obat`;
        }

        qInput.addEventListener('input', filterCards);
        chkBebas.addEventListener('change', filterCards);
        chkResep.addEventListener('change', filterCards);
        chkStok.addEventListener('change', filterCards);
        document.querySelectorAll('input[name="catRadio"]').forEach(r => r.addEventListener('change', filterCards));
        btnReset?.addEventListener('click', () => {
            if (qInput) qInput.value = '';
            const all = document.querySelector('input[name="catRadio"][value=""]');
            if (all) all.checked = true;
            if (chkBebas) chkBebas.checked = true;
            if (chkResep) chkResep.checked = true;
            if (chkStok) chkStok.checked = false;
            if (typeof filterCards === 'function') filterCards();
        });
    </script>
</body>
</html>





