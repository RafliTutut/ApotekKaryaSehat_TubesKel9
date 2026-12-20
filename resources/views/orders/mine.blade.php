@extends('layouts.app')

@section('title', 'Pesanan Saya - Apotek Karya Sehat')

@section('content')
<div class="aks-stepper-bar">
    <div>
        <h2 style="margin: 0 0 4px;">Pesanan Saya</h2>
        <span style="font-size: 13px; color: var(--text-muted);">Pantau status pesanan, pembayaran, dan verifikasi resep dokter.</span>
    </div>
    <div class="aks-step-group">
        <span class="aks-step-item active"><span class="aks-step-circle active">1</span> Pesanan Dibuat</span>
        <span class="aks-step-item"><span class="aks-step-circle">2</span> Verifikasi Resep</span>
        <span class="aks-step-item"><span class="aks-step-circle">3</span> Pembayaran</span>
        <span class="aks-step-item"><span class="aks-step-circle">4</span> Selesai</span>
    </div>
</div>

@forelse ($orders as $order)
    <div class="aks-card">
        <div class="aks-order-header">
            <div>
                <strong style="font-size: 16px;">Pesanan #{{ $order->id }}</strong>
                <div style="font-size: 12px; color: var(--text-subtle); margin-top: 2px;">
                    Metode: {{ $order->payment_method }}
                    @if ($order->shipping_address)
                        &middot; Alamat: {{ $order->shipping_address }}
                    @else
                        &middot; Ambil di Apotek
                    @endif
                </div>
            </div>
            <span class="aks-badge aks-badge-success">{{ ucfirst($order->status) }}</span>
        </div>

        @foreach ($order->items as $item)
            <div style="display: flex; justify-content: space-between; padding: 6px 0; font-size: 14px;">
                <span>{{ $item->medicine->name }} &times; {{ $item->quantity }}</span>
                <strong>Rp{{ number_format($item->price * $item->quantity, 0, ',', '.') }}</strong>
            </div>
        @endforeach

        <div class="aks-total-box">
            <span>Total Pesanan</span>
            <span>Rp{{ number_format($order->total_price, 0, ',', '.') }}</span>
        </div>

        <div style="margin: 14px 0;">
            <a class="btn-aks-primary" href="{{ route('orders.track', $order) }}">Lacak Pesanan</a>
        </div>

        @if ($order->prescription)
            <div class="aks-alert warning" style="margin-bottom: 0;">
                <div>
                    <strong>Status Resep: {{ ucfirst($order->prescription->status) }}</strong>
                    @if ($order->prescription->admin_notes)
                        <div style="margin-top: 4px;">Catatan Apoteker/Admin: {{ $order->prescription->admin_notes }}</div>
                    @endif
                </div>
            </div>
        @endif
    </div>
@empty
    <div class="aks-card" style="text-align: center; padding: 36px;">
        <p style="margin: 0 0 14px; color: var(--text-muted);">Belum ada pesanan.</p>
        <a class="btn-aks-primary" href="{{ route('medicines.index') }}">Jelajahi Daftar Obat</a>
    </div>
@endforelse
@endsection
