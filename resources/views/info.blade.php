@extends('layouts.app')

@section('title', 'Informasi Apotek - Apotek Karya Sehat')

@section('content')
@if ($info)
    <div class="aks-info-hero">
        <span class="aks-badge aks-badge-success">Profil Resmi Apotek</span>
        <h2 style="margin: 10px 0 6px; font-size: 26px;">{{ $info->name }}</h2>
        <p class="aks-slogan" style="margin: 0; color: var(--text-muted); font-size: 15px;">{{ $info->vision ?: 'We Serve With Love, Melayani Sejak 1999' }}</p>
    </div>

    <div class="aks-info-grid">
        <div class="aks-card">
            <h3 style="margin-top: 0; color: var(--brand-primary);">Sejarah Apotek</h3>
            <p style="margin: 0; color: var(--text-muted); line-height: 1.6;">{{ $info->history ?: 'Informasi sejarah belum diisi.' }}</p>
        </div>

        <div class="aks-card">
            <h3 style="margin-top: 0; color: var(--brand-primary);">Visi &amp; Komitmen</h3>
            <p style="margin: 0; color: var(--text-muted); line-height: 1.6;">{{ $info->vision ?: 'Informasi visi belum diisi.' }}</p>
        </div>

        <div class="aks-card">
            <h3 style="margin-top: 0; color: var(--brand-primary);">Lokasi &amp; Jam Operasional</h3>
            <p style="margin: 0 0 8px;"><strong>Alamat:</strong> {{ $info->address }}</p>
            <p style="margin: 0;"><strong>Jam Buka:</strong> {{ $info->opening_hours }}</p>
        </div>

        <div class="aks-card">
            <h3 style="margin-top: 0; color: var(--brand-primary);">Kontak &amp; Konsultasi</h3>
            <p style="margin: 0 0 8px;"><strong>Telepon:</strong> {{ $info->phone ?? '-' }}</p>
            <p style="margin: 0 0 14px;"><strong>WhatsApp:</strong> {{ $info->whatsapp_number }}</p>
            @if ($info->whatsapp_number)
                <a class="btn-aks-primary" href="https://wa.me/{{ $info->whatsapp_number }}" target="_blank" rel="noopener">
                    Hubungi Apotek via WhatsApp
                </a>
            @endif
        </div>
    </div>
@else
    <div class="aks-card">
        <p style="margin: 0;">Informasi apotek belum diisi.</p>
    </div>
@endif
@endsection
