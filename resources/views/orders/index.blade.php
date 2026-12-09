@extends('layouts.app')
@section('title', 'Pesanan Saya')

@section('content')
<h1 class="h4 mb-3">Pesanan Saya</h1>

@forelse ($orders as $order)
    <div class="card shadow-sm mb-3">
        <div class="card-header bg-white d-flex justify-content-between align-items-center">
            <div>
                <strong>Pesanan #{{ $order->id }}</strong> &middot; {{ $order->store->name }}
                <div class="small text-muted">{{ $order->created_at->format('d M Y H:i') }}</div>
            </div>
            <span class="badge text-bg-{{ $order->statusBadge() }}">{{ $order->statusLabel() }}</span>
        </div>
        <ul class="list-group list-group-flush">
            @foreach ($order->orderItems as $item)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $item->qty }} x {{ $item->product->name }}</span>
                    <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </li>
            @endforeach
        </ul>
        <div class="card-footer bg-white d-flex justify-content-between">
            <span class="small text-muted">Dikirim ke: {{ $order->address }}</span>
            <strong>Total: Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
        </div>
    </div>
@empty
    <div class="alert alert-secondary">Belum ada pesanan.</div>
@endforelse

{{ $orders->links() }}
@endsection
