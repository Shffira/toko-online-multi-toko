<?php

namespace App\Http\Controllers;

use Illuminate\Http\Request;

class OrderController extends Controller
{
    /** "Pesanan Saya": hanya milik pembeli yang login. */
    public function index(Request $request)
    {
        $orders = $request->user()
            ->orders()
            ->with(['store', 'orderItems.product'])
            ->latest()
            ->paginate(10);

        return view('orders.index', compact('orders'));
    }
}
