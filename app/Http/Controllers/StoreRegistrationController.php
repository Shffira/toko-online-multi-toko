<?php

namespace App\Http\Controllers;

use App\Models\Store;
use App\Models\User;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class StoreRegistrationController extends Controller
{
    public function create()
    {
        return view('stores.create');
    }

    /** Calon penjual: buat akun (role seller) + toko berstatus "pending". */
    public function store(Request $request)
    {
        $data = $request->validate([
            'name' => ['required', 'string', 'max:255'],
            'email' => ['required', 'email', 'max:255', 'unique:users,email'],
            'password' => ['required', 'string', 'min:8', 'confirmed'],
            'store_name' => ['required', 'string', 'max:255'],
            'store_description' => ['nullable', 'string', 'max:1000'],
        ]);

        DB::transaction(function () use ($data) {
            $user = User::create([
                'name' => $data['name'],
                'email' => $data['email'],
                'password' => $data['password'],
                'role' => 'seller',
            ]);

            Store::create([
                'user_id' => $user->id,
                'name' => $data['store_name'],
                'description' => $data['store_description'] ?? null,
                'status' => 'pending',
            ]);
        });

        return redirect()->route('login')
            ->with('status', 'Pendaftaran toko berhasil. Silakan login; toko Anda menunggu persetujuan admin.');
    }
}
