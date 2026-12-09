@extends('layouts.app')
@section('title', 'Produk Saya')

@section('content')
<div class="d-flex justify-content-between align-items-center mb-3">
    <h1 class="h4 mb-0">Produk Toko Saya</h1>
    <a href="{{ route('seller.products.create') }}" class="btn btn-success">+ Tambah Produk</a>
</div>

<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr><th>Gambar</th><th>Nama</th><th>Harga</th><th>Stok</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            @forelse ($products as $product)
                <tr>
                    <td style="width:80px">
                        @if ($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" width="60" height="60" style="object-fit:cover" class="rounded" alt="">
                        @else
                            <div class="bg-secondary-subtle rounded" style="width:60px;height:60px"></div>
                        @endif
                    </td>
                    <td>{{ $product->name }}</td>
                    <td>Rp {{ number_format($product->price, 0, ',', '.') }}</td>
                    <td>{{ $product->stock }}</td>
                    <td class="text-end">
                        <a href="{{ route('seller.products.edit', $product) }}" class="btn btn-sm btn-outline-primary">Ubah</a>
                        <form method="POST" action="{{ route('seller.products.destroy', $product) }}" class="d-inline" onsubmit="return confirm('Hapus produk ini?')">
                            @csrf @method('DELETE')
                            <button class="btn btn-sm btn-outline-danger">Hapus</button>
                        </form>
                    </td>
                </tr>
            @empty
                <tr><td colspan="5" class="text-center text-muted py-4">Belum ada produk.</td></tr>
            @endforelse
            </tbody>
        </table>
    </div>
</div>
<div class="mt-3">{{ $products->links() }}</div>
@endsection
