@extends('layouts.app')

@section('title', 'Pesanan Saya | Apotek Karya Sehat')

@section('content')
<h2>Pesanan Saya</h2>

@forelse ($orders as $order)
    <div class="aks-card">
        <strong>Pesanan #{{ $order->id }}</strong>
        <span class="aks-badge aks-badge-success">{{ ucfirst($order->status) }}</span>

        @foreach ($order->items as $item)
            <p>{{ $item->medicine->name }} &times; {{ $item->quantity }}</p>
        @endforeach

        <p>Total: Rp{{ number_format($order->total_price, 0, ',', '.') }} ({{ $order->payment_method }})</p>

        @if ($order->prescription)
            <p>Resep: {{ $order->prescription->status }}. {{ $order->prescription->admin_notes }}</p>
        @endif
    </div>
@empty
    <p>Belum ada pesanan.</p>
@endforelse
@endsection
