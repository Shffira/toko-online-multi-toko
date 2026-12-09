<?php

namespace App\Http\Controllers\Admin;

use App\Http\Controllers\Controller;
use App\Models\Store;
use Illuminate\Http\Request;
use Illuminate\Validation\Rule;

class StoreController extends Controller
{
    /** Approve / reject toko. */
    public function update(Request $request, Store $store)
    {
        $data = $request->validate([
            'status' => ['required', Rule::in(['approved', 'rejected', 'pending'])],
        ]);

        $store->update($data);

        return back()->with('success', "Status toko {$store->name} diubah menjadi {$store->status}.");
    }
}
