<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use Illuminate\Http\Request;

class DashboardController extends Controller
{
    public function index(Request $request)
    {
        $store = $request->user()->store;

        $stats = null;
        if ($store && $store->isApproved()) {
            $stats = [
                'products' => $store->products()->count(),
                'orders' => $store->orders()->count(),
                'pending' => $store->orders()->where('status', 'menunggu_konfirmasi')->count(),
                'revenue' => $store->orders()->where('status', 'selesai')->sum('total'),
            ];
        }

        return view('seller.dashboard', compact('store', 'stats'));
    }
}
