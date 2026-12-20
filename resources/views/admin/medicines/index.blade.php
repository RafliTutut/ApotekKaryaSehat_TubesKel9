@extends('layouts.admin')

@section('title', 'Kelola Data Obat')

@section('content')
<div class="adm-head">
    <div>
        <h1>Kelola Data Obat &amp; Profil Apotek</h1>
        <p>Perbarui stok, harga jual, kategori resep, serta informasi publik Apotek Karya Sehat.</p>
    </div>
    <a href="{{ route('admin.medicines.create') }}" class="adm-btn">+ Tambah Obat Baru</a>
</div>

<section class="adm-card flush">
    <div class="adm-card-bar">
        <h3>Daftar Inventaris Obat</h3>
        <label class="adm-search">
            @include('admin.partials.icon', ['name' => 'search', 'size' => 16])
            <input type="search" id="adm-q" placeholder="Cari SKU atau nama obat...">
        </label>
    </div>
    <table class="adm-table" id="adm-med-table">
        <thead>
            <tr><th>Nama Obat</th><th>Kategori</th><th>Jenis</th><th>Stok</th><th>Harga</th><th class="r">Aksi</th></tr>
        </thead>
        <tbody>
            @foreach ($medicines as $m)
                <tr data-name="{{ strtolower($m->name . ' ' . $m->category) }}">
                    <td><strong>{{ $m->name }}</strong></td>
                    <td class="muted">{{ $m->category }}</td>
                    <td>
                        @if ($m->requires_prescription)
                            <span class="adm-chip amber">Wajib Resep</span>
                        @else
                            <span class="adm-chip green">Obat Bebas</span>
                        @endif
                    </td>
                    <td>
                        @if ($m->stock > 0)
                            {{ $m->stock }} {{ $m->unit ?? 'strip' }}
                        @else
                            <span class="adm-chip red">0 (Habis)</span>
                        @endif
                    </td>
                    <td>Rp {{ number_format($m->price, 0, ',', '.') }}</td>
                    <td class="r">
                        <button type="button" class="adm-icon-btn js-edit" aria-label="Ubah stok"
                            data-action="{{ route('admin.medicines.update', $m) }}"
                            data-name="{{ $m->name }}" data-category="{{ $m->category }}"
                            data-recipe="{{ $m->requires_prescription ? 1 : 0 }}"
                            data-stock="{{ $m->stock }}" data-price="{{ (int) $m->price }}"
                            data-unit="{{ $m->unit ?? 'strip' }}">
                            @include('admin.partials.icon', ['name' => 'edit', 'size' => 16])
                        </button>
                        <button type="button" class="adm-icon-btn danger js-delete" aria-label="Hapus"
                            data-action="{{ route('admin.medicines.destroy', $m) }}">
                            @include('admin.partials.icon', ['name' => 'trash', 'size' => 16])
                        </button>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</section>

<section class="adm-card" id="profil">
    <h3>Pengaturan Informasi Profil Apotek</h3>
    <p class="adm-sub">Perubahan akan langsung tampil pada halaman utama pelanggan.</p>
    <form method="POST" action="{{ route('admin.info.update') }}">
        @csrf @method('PUT')
        <div class="adm-form-grid">
            <label class="adm-label">Nama Apotek
                <input class="aks-input" name="name" value="{{ old('name', $info->name) }}" required>
            </label>
            <label class="adm-label">Apoteker Penanggung Jawab (APJ)
                <input class="aks-input" name="apj" value="{{ old('apj', $info->apj) }}">
            </label>
            <label class="adm-label">Jam Operasional
                <input class="aks-input" name="opening_hours" value="{{ old('opening_hours', $info->opening_hours) }}" required>
            </label>
            <label class="adm-label">Nomor WhatsApp Konsultasi
                <input class="aks-input" name="whatsapp_number" value="{{ old('whatsapp_number', $info->whatsapp_number) }}" required>
            </label>
        </div>
        <label class="adm-label">Alamat Lengkap Apotek
            <input class="aks-input" name="address" value="{{ old('address', $info->address) }}" required>
        </label>
        <div class="adm-form-grid">
            <label class="adm-label">Sejarah Singkat
                <textarea class="aks-input" name="history" rows="3">{{ old('history', $info->history) }}</textarea>
            </label>
            <label class="adm-label">Visi
                <textarea class="aks-input" name="vision" rows="3">{{ old('vision', $info->vision) }}</textarea>
            </label>
        </div>
        <div class="adm-form-end"><button class="adm-btn">Simpan Perubahan Profil</button></div>
    </form>
</section>

{{-- Modal: Ubah Stok Obat --}}
<dialog id="adm-edit" class="adm-dialog">
    <form method="POST" id="adm-edit-form">
        @csrf @method('PUT')
        <input type="hidden" name="unit" id="e-unit">
        <h3>Ubah Stok Obat</h3>
        <div class="adm-form-grid">
            <label class="adm-label">Nama Obat <input class="aks-input" name="name" id="e-name" required></label>
            <label class="adm-label">Kategori <input class="aks-input" name="category" id="e-category" required></label>
            <label class="adm-label">Jenis
                <select class="aks-input" name="requires_prescription" id="e-recipe">
                    <option value="0">Obat Bebas</option>
                    <option value="1">Wajib Resep</option>
                </select>
            </label>
            <label class="adm-label">Stok <input class="aks-input" type="number" min="0" name="stock" id="e-stock" required></label>
        </div>
        <label class="adm-label">Harga (Rp) <input class="aks-input" type="number" min="0" step="1" name="price" id="e-price" required></label>
        <div class="adm-dialog-actions">
            <button type="button" class="adm-btn-outline js-close">Batal</button>
            <button class="adm-btn">Simpan</button>
        </div>
    </form>
</dialog>

{{-- Modal: Hapus Data --}}
<dialog id="adm-del" class="adm-dialog small">
    <form method="POST" id="adm-del-form">
        @csrf @method('DELETE')
        <h3>Hapus Data Ini?</h3>
        <p class="adm-sub">Data yang dipilih akan dihapus permanen dan tidak dapat dikembalikan.</p>
        <div class="adm-dialog-actions">
            <button type="button" class="adm-btn-outline js-close">Batal</button>
            <button class="adm-btn-danger">Ya, Hapus</button>
        </div>
    </form>
</dialog>

<script>
document.addEventListener('DOMContentLoaded', function () {
    const edit = document.getElementById('adm-edit');
    const del = document.getElementById('adm-del');

    document.querySelectorAll('.js-edit').forEach(function (b) {
        b.addEventListener('click', function () {
            const d = b.dataset;
            document.getElementById('adm-edit-form').action = d.action;
            document.getElementById('e-name').value = d.name;
            document.getElementById('e-category').value = d.category;
            document.getElementById('e-recipe').value = d.recipe;
            document.getElementById('e-stock').value = d.stock;
            document.getElementById('e-price').value = d.price;
            document.getElementById('e-unit').value = d.unit;
            edit.showModal();
        });
    });
    document.querySelectorAll('.js-delete').forEach(function (b) {
        b.addEventListener('click', function () {
            document.getElementById('adm-del-form').action = b.dataset.action;
            del.showModal();
        });
    });
    document.querySelectorAll('.js-close').forEach(function (b) {
        b.addEventListener('click', function () { b.closest('dialog').close(); });
    });

    document.getElementById('adm-q').addEventListener('input', function (e) {
        const q = e.target.value.trim().toLowerCase();
        document.querySelectorAll('#adm-med-table tbody tr').forEach(function (tr) {
            tr.style.display = tr.dataset.name.includes(q) ? '' : 'none';
        });
    });
});
</script>
@endsection
