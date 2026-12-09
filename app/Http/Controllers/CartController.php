<?php

namespace App\Http\Controllers;

use App\Models\Product;
use Illuminate\Http\Request;

/**
 * Keranjang disimpan di session, jadi pengunjung belum login pun bisa belanja
 * dan login baru diminta saat checkout.
 */
class CartController extends Controller
{
    public function index()
    {
        $cart = session('cart', []);

        $products = Product::with('store')
            ->whereIn('id', array_keys($cart))
            ->get();

        $items = $products->map(fn ($p) => [
            'product' => $p,
            'qty' => $cart[$p->id],
            'subtotal' => $p->price * $cart[$p->id],
        ]);

        $groups = $items->groupBy(fn ($i) => $i['product']->store_id);
        $total = $items->sum('subtotal');

        return view('cart.index', compact('groups', 'total'));
    }

    public function add(Request $request, Product $product)
    {
        abort_unless($product->store->isApproved(), 404);

        $qty = max(1, (int) $request->input('qty', 1));
        $cart = session('cart', []);
        $newQty = ($cart[$product->id] ?? 0) + $qty;

        if ($newQty > $product->stock) {
            return back()->with('error', "Stok {$product->name} hanya {$product->stock}.");
        }

        $cart[$product->id] = $newQty;
        session(['cart' => $cart]);

        return back()->with('success', "{$product->name} ditambahkan ke keranjang.");
    }

    public function update(Request $request, Product $product)
    {
        $data = $request->validate([
            'qty' => ['required', 'integer', 'min:1', 'max:'.max(1, $product->stock)],
        ]);

        $cart = session('cart', []);
        if (isset($cart[$product->id])) {
            $cart[$product->id] = $data['qty'];
            session(['cart' => $cart]);
        }

        return back();
    }

    public function remove(Product $product)
    {
        $cart = session('cart', []);
        unset($cart[$product->id]);
        session(['cart' => $cart]);

        return back()->with('success', 'Produk dihapus dari keranjang.');
    }
}
