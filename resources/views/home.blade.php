@extends('layouts.app')
@section('title', 'Beranda - Pasar Digital Nusantara')

@section('content')
<div class="p-4 mb-4 bg-white rounded shadow-sm">
    <h1 class="h3">Belanja produk UMKM dari berbagai toko</h1>
    <p class="text-muted mb-3">Satu keranjang untuk banyak toko. Pesanan otomatis dipisah per toko saat checkout.</p>
    <form method="GET" action="{{ route('home') }}" class="d-flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" class="form-control" placeholder="Cari produk...">
        <button class="btn btn-success">Cari</button>
    </form>
</div>

<div class="row row-cols-1 row-cols-sm-2 row-cols-lg-4 g-3">
    @forelse ($products as $product)
        <div class="col">
            <div class="card h-100 shadow-sm">
                @if ($product->image)
                    <img src="{{ asset('storage/'.$product->image) }}" class="card-img-top" style="height:160px;object-fit:cover" alt="{{ $product->name }}">
                @else
                    <div class="bg-secondary-subtle d-flex align-items-center justify-content-center text-muted" style="height:160px">Tanpa gambar</div>
                @endif
                <div class="card-body d-flex flex-column">
                    <span class="badge text-bg-light border align-self-start mb-2">{{ $product->store->name }}</span>
                    <h2 class="h6">{{ $product->name }}</h2>
                    <p class="fw-bold text-success mb-1">Rp {{ number_format($product->price, 0, ',', '.') }}</p>
                    <p class="small text-muted">Stok: {{ $product->stock }}</p>
                    <form method="POST" action="{{ route('cart.add', $product) }}" class="mt-auto">
                        @csrf
                        <button class="btn btn-sm btn-success w-100" @disabled($product->stock < 1)>
                            {{ $product->stock < 1 ? 'Stok habis' : '+ Keranjang' }}
                        </button>
                    </form>
                </div>
            </div>
        </div>
    @empty
        <div class="col-12"><div class="alert alert-secondary">Belum ada produk.</div></div>
    @endforelse
</div>

<div class="mt-4">{{ $products->links() }}</div>
@endsection
