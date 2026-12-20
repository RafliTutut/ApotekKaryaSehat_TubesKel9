@extends('layouts.admin')

@section('title', $medicine->exists ? 'Ubah Obat' : 'Tambah Obat')

@section('content')
<div class="adm-head">
    <div>
        <h1>{{ $medicine->exists ? 'Ubah' : 'Tambah' }} Obat</h1>
        <p>Isi data obat. Foto, dosis, dan perhatian kefarmasian akan tampil di halaman detail obat pelanggan.</p>
    </div>
    <a href="{{ route('admin.medicines.index') }}" class="adm-btn-outline">Kembali</a>
</div>

<form class="adm-card" method="POST" enctype="multipart/form-data"
      action="{{ $medicine->exists ? route('admin.medicines.update', $medicine) : route('admin.medicines.store') }}">
    @csrf
    @if ($medicine->exists) @method('PUT') @endif

    <div class="adm-form-grid">
        <label class="adm-label">Nama
            <input class="aks-input" name="name" value="{{ old('name', $medicine->name) }}" required>
        </label>
        <label class="adm-label">Kategori
            <input class="aks-input" name="category" value="{{ old('category', $medicine->category) }}" required>
        </label>
        <label class="adm-label">Harga (Rp)
            <input class="aks-input" type="number" name="price" min="0" step="0.01" value="{{ old('price', $medicine->price) }}" required>
        </label>
        <label class="adm-label">Stok
            <input class="aks-input" type="number" name="stock" min="0" value="{{ old('stock', $medicine->stock) }}" required>
        </label>
        <label class="adm-label">Satuan (strip, botol, dll.)
            <input class="aks-input" name="unit" value="{{ old('unit', $medicine->unit ?? 'strip') }}" required>
        </label>
        <label class="adm-label">Kemasan (contoh: Strip 10 tablet)
            <input class="aks-input" name="packaging" value="{{ old('packaging', $medicine->packaging) }}">
        </label>
    </div>

    <label class="adm-check-inline">
        <input type="checkbox" name="requires_prescription" value="1" @checked(old('requires_prescription', $medicine->requires_prescription))>
        Wajib resep dokter
    </label>

    <label class="adm-label">Deskripsi
        <textarea class="aks-input" name="description" rows="3">{{ old('description', $medicine->description) }}</textarea>
    </label>
    <div class="adm-form-grid">
        <label class="adm-label">Dosis &amp; aturan pakai
            <textarea class="aks-input" name="dosage" rows="3">{{ old('dosage', $medicine->dosage) }}</textarea>
        </label>
        <label class="adm-label">Perhatian kefarmasian
            <textarea class="aks-input" name="warning" rows="3">{{ old('warning', $medicine->warning) }}</textarea>
        </label>
    </div>
    <label class="adm-label">Foto (opsional, maks. 2 MB)
        <input type="file" name="image" accept="image/*">
    </label>

    <div class="adm-form-end"><button class="adm-btn">Simpan</button></div>
</form>
@endsection
