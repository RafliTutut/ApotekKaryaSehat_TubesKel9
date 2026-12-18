@extends('layouts.app')

@section('title', 'Katalog Obat | Apotek Karya Sehat')

@section('content')
<h2>Katalog Obat</h2>

<form class="aks-search" method="GET" action="{{ route('medicines.index') }}">
    <input class="aks-input" name="q" value="{{ request('q') }}" placeholder="Cari nama atau kategori">
    <button class="btn-aks-primary">Cari</button>
</form>

<div class="aks-product-grid">
    @forelse ($medicines as $medicine)
        @include('medicines.card')
    @empty
        <p>Obat tidak ditemukan.</p>
    @endforelse
</div>

<p>
    @if ($medicines->previousPageUrl())
        <a href="{{ $medicines->previousPageUrl() }}">&laquo; Sebelumnya</a>
    @endif
    @if ($medicines->nextPageUrl())
        <a href="{{ $medicines->nextPageUrl() }}">Berikutnya &raquo;</a>
    @endif
</p>
@endsection
