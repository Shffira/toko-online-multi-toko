@extends('layouts.app')
@section('title', 'Keranjang')

@section('content')
<h1 class="h4 mb-3">Keranjang Belanja</h1>

@forelse ($groups as $storeId => $items)
    <div class="card shadow-sm mb-3">
        <div class="card-header bg-white fw-bold">Toko: {{ $items->first()['product']->store->name }}</div>
        <div class="table-responsive">
            <table class="table align-middle mb-0">
                <thead class="table-light">
                    <tr><th>Produk</th><th>Harga</th><th style="width:140px">Qty</th><th>Subtotal</th><th></th></tr>
                </thead>
                <tbody>
                @foreach ($items as $item)
                    <tr>
                        <td>{{ $item['product']->name }}</td>
                        <td>Rp {{ number_format($item['product']->price, 0, ',', '.') }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.update', $item['product']) }}" class="d-flex gap-1">
                                @csrf @method('PATCH')
                                <input type="number" name="qty" value="{{ $item['qty'] }}" min="1" max="{{ $item['product']->stock }}" class="form-control form-control-sm">
                                <button class="btn btn-sm btn-outline-secondary">OK</button>
                            </form>
                        </td>
                        <td>Rp {{ number_format($item['subtotal'], 0, ',', '.') }}</td>
                        <td>
                            <form method="POST" action="{{ route('cart.remove', $item['product']) }}">
                                @csrf @method('DELETE')
                                <button class="btn btn-sm btn-outline-danger">Hapus</button>
                            </form>
                        </td>
                    </tr>
                @endforeach
                </tbody>
            </table>
        </div>
    </div>
@empty
    <div class="alert alert-secondary">Keranjang masih kosong. <a href="{{ route('home') }}">Mulai belanja</a></div>
@endforelse

@if ($groups->isNotEmpty())
    <div class="card shadow-sm">
        <div class="card-body">
            <p class="mb-1 text-muted small">Produk dari {{ $groups->count() }} toko akan dipecah menjadi {{ $groups->count() }} pesanan terpisah.</p>
            <h2 class="h5">Total: Rp {{ number_format($total, 0, ',', '.') }}</h2>
            <form method="POST" action="{{ route('checkout') }}">
                @csrf
                <div class="mb-3">
                    <label class="form-label">Alamat Pengiriman</label>
                    <textarea name="address" rows="2" class="form-control" required>{{ old('address') }}</textarea>
                </div>
                <button class="btn btn-success">Checkout</button>
            </form>
        </div>
    </div>
@endif
@endsection
