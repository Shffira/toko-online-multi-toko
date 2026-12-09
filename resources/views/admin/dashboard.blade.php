@extends('layouts.app')
@section('title', 'Dashboard Admin')

@section('content')
<h1 class="h4 mb-3">Dashboard Admin</h1>

<div class="row g-3 mb-4">
    @foreach ([['Toko Aktif', $stats['stores_approved']], ['Toko Menunggu', $stats['stores_pending']], ['Total Order', $stats['orders']], ['Omzet (selesai)', 'Rp '.number_format($stats['revenue'], 0, ',', '.')]] as [$label, $value])
        <div class="col-6 col-lg-3">
            <div class="card shadow-sm text-center"><div class="card-body">
                <div class="text-muted small">{{ $label }}</div>
                <div class="h4 mb-0">{{ $value }}</div>
            </div></div>
        </div>
    @endforeach
</div>

<h2 class="h5">Persetujuan Toko</h2>
<div class="card shadow-sm">
    <div class="table-responsive">
        <table class="table align-middle mb-0">
            <thead class="table-light">
                <tr><th>Toko</th><th>Pemilik</th><th>Produk</th><th>Status</th><th class="text-end">Aksi</th></tr>
            </thead>
            <tbody>
            @foreach ($stores as $store)
                <tr>
                    <td>{{ $store->name }}</td>
                    <td>{{ $store->user->name }}<br><small class="text-muted">{{ $store->user->email }}</small></td>
                    <td>{{ $store->products_count }}</td>
                    <td>
                        <span class="badge text-bg-{{ ['approved' => 'success', 'pending' => 'warning', 'rejected' => 'danger'][$store->status] ?? 'secondary' }}">{{ $store->status }}</span>
                    </td>
                    <td class="text-end">
                        @if ($store->status !== 'approved')
                            <form method="POST" action="{{ route('admin.stores.update', $store) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="approved">
                                <button class="btn btn-sm btn-success">Approve</button>
                            </form>
                        @endif
                        @if ($store->status !== 'rejected')
                            <form method="POST" action="{{ route('admin.stores.update', $store) }}" class="d-inline">
                                @csrf @method('PATCH')
                                <input type="hidden" name="status" value="rejected">
                                <button class="btn btn-sm btn-outline-danger">Tolak</button>
                            </form>
                        @endif
                    </td>
                </tr>
            @endforeach
            </tbody>
        </table>
    </div>
</div>
@endsection
