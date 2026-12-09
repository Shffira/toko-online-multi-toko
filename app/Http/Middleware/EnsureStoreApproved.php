<?php

namespace App\Http\Middleware;

use Closure;
use Illuminate\Http\Request;
use Symfony\Component\HttpFoundation\Response;

/**
 * Penjual baru bisa mengelola produk/pesanan setelah tokonya disetujui admin.
 */
class EnsureStoreApproved
{
    public function handle(Request $request, Closure $next): Response
    {
        $store = $request->user()?->store;

        if (! $store || ! $store->isApproved()) {
            return redirect()
                ->route('seller.dashboard')
                ->with('alert', 'Toko Anda belum disetujui admin.');
        }

        return $next($request);
    }
}
