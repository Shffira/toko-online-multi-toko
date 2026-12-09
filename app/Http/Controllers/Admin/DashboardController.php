<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;
use App\Models\Store;

class DashboardController extends Controller
{
    public function index()
    {
        $stats = [
            'stores_approved' => Store::where('status', 'approved')->count(),
            'stores_pending' => Store::where('status', 'pending')->count(),
            'orders' => Order::count(),
            'revenue' => Order::where('status', 'selesai')->sum('total'),
        ];

        $stores = Store::with('user')->withCount('products')->latest()->get();

        return view('admin.dashboard', compact('stats', 'stores'));
    }
}
