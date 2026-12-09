@extends('layouts.app')
@section('title', $product->exists ? 'Ubah Produk' : 'Tambah Produk')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-3">{{ $product->exists ? 'Ubah Produk' : 'Tambah Produk' }}</h1>
                <form method="POST"
                      action="{{ $product->exists ? route('seller.products.update', $product) : route('seller.products.store') }}"
                      enctype="multipart/form-data">
                    @csrf
                    @if ($product->exists) @method('PUT') @endif

                    <div class="mb-3">
                        <label class="form-label">Nama Produk</label>
                        <input type="text" name="name" value="{{ old('name', $product->name) }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi</label>
                        <textarea name="description" rows="3" class="form-control">{{ old('description', $product->description) }}</textarea>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Harga (Rp)</label>
                            <input type="number" name="price" min="0" value="{{ old('price', $product->price) }}" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Stok</label>
                            <input type="number" name="stock" min="0" value="{{ old('stock', $product->stock ?? 0) }}" class="form-control" required>
                        </div>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Gambar (opsional, maks 2 MB)</label>
                        <input type="file" name="image" accept="image/*" class="form-control">
                        @if ($product->image)
                            <img src="{{ asset('storage/'.$product->image) }}" width="100" class="mt-2 rounded" alt="">
                        @endif
                    </div>
                    <button class="btn btn-success">Simpan</button>
                    <a href="{{ route('seller.products.index') }}" class="btn btn-outline-secondary">Batal</a>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
