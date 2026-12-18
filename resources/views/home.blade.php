@extends('layouts.app')

@section('content')
<div class="aks-auth-promo">
    <h1>Apotek Karya Sehat</h1>
    <p class="aks-slogan">We Serve With Love, Melayani Sejak 1999</p>
    <a class="btn-aks-primary" href="{{ route('medicines.index') }}">Cari Obat</a>
</div>

<h2>Obat Terbaru</h2>
<div class="aks-product-grid">
    @foreach ($medicines as $medicine)
        @include('medicines.card')
    @endforeach
</div>
@endsection
