@extends('layouts.app')
@section('title', 'Daftar Toko')

@section('content')
<div class="row justify-content-center">
    <div class="col-md-7">
        <div class="card shadow-sm">
            <div class="card-body p-4">
                <h1 class="h4 mb-1">Daftar Toko Baru</h1>
                <p class="text-muted">Toko Anda akan berstatus <strong>menunggu persetujuan</strong> sampai disetujui admin.</p>
                <form method="POST" action="{{ route('stores.store') }}">
                    @csrf
                    <h2 class="h6 text-success">Akun Penjual</h2>
                    <div class="mb-3">
                        <label class="form-label">Nama Pemilik</label>
                        <input type="text" name="name" value="{{ old('name') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Email</label>
                        <input type="email" name="email" value="{{ old('email') }}" class="form-control" required>
                    </div>
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Password</label>
                            <input type="password" name="password" class="form-control" required>
                        </div>
                        <div class="col-md-6 mb-3">
                            <label class="form-label">Konfirmasi Password</label>
                            <input type="password" name="password_confirmation" class="form-control" required>
                        </div>
                    </div>

                    <h2 class="h6 text-success mt-2">Data Toko</h2>
                    <div class="mb-3">
                        <label class="form-label">Nama Toko</label>
                        <input type="text" name="store_name" value="{{ old('store_name') }}" class="form-control" required>
                    </div>
                    <div class="mb-3">
                        <label class="form-label">Deskripsi Toko</label>
                        <textarea name="store_description" rows="3" class="form-control">{{ old('store_description') }}</textarea>
                    </div>
                    <button class="btn btn-success w-100">Daftarkan Toko</button>
                </form>
            </div>
        </div>
    </div>
</div>
@endsection
