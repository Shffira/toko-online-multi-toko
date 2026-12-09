@extends('layouts.app')
@section('title', 'Pesanan Masuk')

@section('content')
<h1 class="h4 mb-3">Pesanan Masuk ke Toko Saya</h1>

@forelse ($orders as $order)
    <div class="card shadow-sm mb-3">
        <div class="card-header bg-white d-flex justify-content-between align-items-center flex-wrap gap-2">
            <div>
                <strong>Pesanan #{{ $order->id }}</strong> &middot; {{ $order->user->name }}
                <div class="small text-muted">{{ $order->created_at->format('d M Y H:i') }} &middot; {{ $order->address }}</div>
            </div>
            <form method="POST" action="{{ route('seller.orders.update', $order) }}" class="d-flex gap-2">
                @csrf @method('PATCH')
                <select name="status" class="form-select form-select-sm">
                    @foreach (\App\Models\Order::STATUSES as $value => $label)
                        <option value="{{ $value }}" @selected($order->status === $value)>{{ $label }}</option>
                    @endforeach
                </select>
                <button class="btn btn-sm btn-success">Update</button>
            </form>
        </div>
        <ul class="list-group list-group-flush">
            @foreach ($order->orderItems as $item)
                <li class="list-group-item d-flex justify-content-between">
                    <span>{{ $item->qty }} x {{ $item->product->name }}</span>
                    <span>Rp {{ number_format($item->subtotal, 0, ',', '.') }}</span>
                </li>
            @endforeach
        </ul>
        <div class="card-footer bg-white d-flex justify-content-between align-items-center">
            <span class="badge text-bg-{{ $order->statusBadge() }}">{{ $order->statusLabel() }}</span>
            <strong>Total: Rp {{ number_format($order->total, 0, ',', '.') }}</strong>
        </div>
    </div>
@empty
    <div class="alert alert-secondary">Belum ada pesanan masuk.</div>
@endforelse

{{ $orders->links() }}
@endsection
