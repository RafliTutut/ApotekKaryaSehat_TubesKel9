@extends('layouts.app')

@section('title', 'Informasi Apotek | Apotek Karya Sehat')

@section('content')
<div class="aks-card">
    @if ($info)
        <h2>{{ $info->name }}</h2>
        <h3>Sejarah</h3>
        <p>{{ $info->history }}</p>
        <h3>Visi</h3>
        <p>{{ $info->vision }}</p>
        <h3>Alamat</h3>
        <p>{{ $info->address }}</p>
        <h3>Jam Operasional</h3>
        <p>{{ $info->opening_hours }}</p>
        <h3>Kontak</h3>
        <p>Telepon: {{ $info->phone ?? '-' }}<br>WhatsApp: {{ $info->whatsapp_number }}</p>
    @else
        <p>Informasi apotek belum diisi.</p>
    @endif
</div>
@endsection
