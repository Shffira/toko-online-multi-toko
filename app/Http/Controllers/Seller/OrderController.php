<?php

namespace App\Http\Controllers\Seller;

use App\Http\Controllers\Controller;
use App\Models\Order;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class OrderController extends Controller
{
    /** Hanya pesanan yang masuk ke toko penjual ini. */
    public function index(Request $request)
    {
        $orders = Order::where('store_id', $request->user()->store->id)
            ->with(['user', 'orderItems.product'])
            ->latest()
            ->paginate(10);

        return view('seller.orders', compact('orders'));
    }

    public function update(Request $request, Order $order)
    {
        abort_if($order->store_id !== $request->user()->store->id, 403, 'Pesanan ini bukan milik toko Anda.');

        $data = $request->validate([
            'status' => ['required', Rule::in(array_keys(Order::STATUSES))],
        ]);

        $order->update($data);

        return back()->with('success', "Status pesanan #{$order->id} diubah menjadi ".$order->statusLabel().'.');
    }
}
