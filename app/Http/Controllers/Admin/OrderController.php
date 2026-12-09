<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Order;

class OrderController extends Controller
{
    /** Pantau seluruh transaksi lintas toko. */
    public function index()
    {
        $orders = Order::with(['user', 'store', 'orderItems.product'])
            ->latest()
            ->paginate(15);

        return view('admin.orders', compact('orders'));
    }
}
