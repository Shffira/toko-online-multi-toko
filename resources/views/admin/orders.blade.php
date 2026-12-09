@extends('layouts.app')
@section('title', 'Transaksi')

@section('content')
<h1 class="h4 mb-3">Pantau Transaksi</h1>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr><th>#</th><th>Pembeli</th><th>Toko</th><th>Item</th><th>Total</th><th>Status</th><th>Tanggal</th></tr>
            </thead>
            <tbody>
            @forelse ($orders as $order)
                <tr>
                    <td>{{ $order->id }}</td>
                    <td>{{ $order->user->name }}</td>
                    <td>{{ $order->store->name }}</td>
                    <td>
                        <ul class="mb-0 ps-3 small">
                            @foreach ($order->orderItems as $item)
                                <li>{{ $item->qty }} x {{ $item->product->name }}</li>
                            @endforeach
                        </ul>
                    </td>
                    <td>Rp {{ number_format($order->total, 0, ',', '.') }}</td>
                    <td><span class="badge text-bg-{{ $order->statusBadge() }}">{{ $order->statusLabel() }}</span></td>
                    <td class="small">{{ $order->created_at->format('d M Y H:i') }}</td>
                </tr>
            @empty
                <tr><td colspan="7" class="text-center text-muted py-4">Belum ada transaksi.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $orders->links() }}</div>
@endsection
