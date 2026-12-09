<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\Product;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;
use Illuminate\Validation\ValidationException;

class CheckoutController extends Controller
{
    /**
     * Pecah 1 keranjang menjadi N order (satu per toko).
     * Route dilindungi middleware 'login.alert' dan 'role:buyer'.
     */
    public function store(Request $request)
    {
        $request->validate([
            'address' => ['required', 'string', 'max:500'],
        ]);

        $cart = session('cart', []);

        if (empty($cart)) {
            return redirect()->route('cart.index')->with('error', 'Keranjang masih kosong.');
        }

        $ordersCreated = 0;

        DB::transaction(function () use ($cart, $request, &$ordersCreated) {
            $products = Product::with('store')
                ->whereIn('id', array_keys($cart))
                ->lockForUpdate()
                ->get();

            // Kelompokkan produk berdasarkan toko asal
            foreach ($products->groupBy('store_id') as $storeId => $storeProducts) {
                $order = Order::create([
                    'user_id' => $request->user()->id,
                    'store_id' => $storeId,
                    'total' => 0,
                    'status' => 'menunggu_konfirmasi',
                    'address' => $request->address,
                ]);

                $total = 0;

                foreach ($storeProducts as $product) {
                    $qty = $cart[$product->id];

                    if (! $product->store->isApproved() || $product->stock < $qty) {
                        throw ValidationException::withMessages([
                            'cart' => "Stok {$product->name} tidak mencukupi atau toko tidak aktif.",
                        ]);
                    }

                    $subtotal = $product->price * $qty;

                    OrderItem::create([
                        'order_id' => $order->id,
                        'product_id' => $product->id,
                        'qty' => $qty,
                        'price' => $product->price,
                        'subtotal' => $subtotal,
                    ]);

                    $product->decrement('stock', $qty);
                    $total += $subtotal;
                }

                $order->update(['total' => $total]);
                $ordersCreated++;
            }
        });

        session()->forget('cart');

        return redirect()->route('orders.index')
            ->with('success', "Checkout berhasil. Keranjang dipecah menjadi {$ordersCreated} pesanan (satu per toko).");
    }
}
