<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

class HomeController extends Controller
{
    /** Landing page: produk dari semua toko yang sudah disetujui. */
    public function index(Request $request)
    {
        $products = Product::with('store')
            ->whereHas('store', fn ($q) => $q->where('status', 'approved'))
            ->when($request->filled('q'), fn ($q) => $q->where('name', 'like', '%'.$request->q.'%'))
            ->latest()
            ->paginate(12)
            ->withQueryString();

        return view('home', compact('products'));
    }

    /** Arahkan ke dashboard sesuai role. */
    public function dashboard(Request $request)
    {
        return match ($request->user()->role) {
            'admin' => redirect()->route('admin.dashboard'),
            'seller' => redirect()->route('seller.dashboard'),
            default => redirect()->route('orders.index'),
        };
    }
}
