@extends('layouts.app')
@section('title', 'Dashboard Toko')

@section('content')
<h1 class="h4 mb-3">Dashboard Toko: {{ $store->name }}</h1>

@if ($store->status === 'pending')
    <div class="alert alert-warning">Toko Anda <strong>menunggu persetujuan admin</strong>. Fitur produk dan pesanan aktif setelah disetujui.</div>
@elseif ($store->status === 'rejected')
    <div class="alert alert-danger">Pendaftaran toko Anda <strong>ditolak</strong>. Hubungi admin untuk informasi lebih lanjut.</div>
@else
    <div class="row g-3 mb-4">
        @foreach ([['Produk', $stats['products']], ['Total Pesanan', $stats['orders']], ['Menunggu Konfirmasi', $stats['pending']], ['Pendapatan (selesai)', 'Rp '.number_format($stats['revenue'], 0, ',', '.')]] as [$label, $value])
            <div class="col-6 col-lg-3">
                <div class="card shadow-sm text-center"><div class="card-body">
                    <div class="text-muted small">{{ $label }}</div>
                    <div class="h4 mb-0">{{ $value }}</div>
                </div></div>
            </div>
        @endforeach
    </div>
    <a href="{{ route('seller.products.index') }}" class="btn btn-success">Kelola Produk</a>
    <a href="{{ route('seller.orders.index') }}" class="btn btn-outline-success">Pesanan Masuk</a>
@endif
@endsection
