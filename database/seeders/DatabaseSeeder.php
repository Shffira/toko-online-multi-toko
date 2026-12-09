<?php

namespace Database\Seeders;

use App\Models\Store;
use App\Models\User;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    public function run(): void
    {
        User::create([
            'name' => 'Admin Pasar Digital',
            'email' => 'admin@example.com',
            'password' => 'password',
            'role' => 'admin',
        ]);

        User::create([
            'name' => 'Pembeli Contoh',
            'email' => 'buyer@example.com',
            'password' => 'password',
            'role' => 'buyer',
        ]);

        $stores = [
            [
                'seller' => ['Bu Sari', 'sari@example.com'],
                'name' => 'Batik Sari',
                'description' => 'Batik tulis dan cap khas Nusantara.',
                'status' => 'approved',
                'products' => [
                    ['Kemeja Batik Tulis', 250000, 15],
                    ['Kain Batik Cap 2 Meter', 120000, 30],
                    ['Selendang Batik Sutra', 85000, 25],
                    ['Kemeja Batik Anak', 95000, 20],
                ],
            ],
            [
                'seller' => ['Pak Budi', 'budi@example.com'],
                'name' => 'Kopi Nusantara Pak Budi',
                'description' => 'Biji kopi pilihan dari berbagai daerah.',
                'status' => 'approved',
                'products' => [
                    ['Kopi Arabika Gayo 250g', 75000, 50],
                    ['Kopi Robusta Lampung 250g', 45000, 60],
                    ['Kopi Toraja 200g', 65000, 40],
                    ['Kopi Bubuk Sachet (10 pcs)', 30000, 100],
                ],
            ],
            [
                'seller' => ['Bu Ani', 'ani@example.com'],
                'name' => 'Keripik Renyah Bu Ani',
                'description' => 'Aneka keripik dan camilan tradisional.',
                'status' => 'approved',
                'products' => [
                    ['Keripik Singkong Balado', 25000, 80],
                    ['Keripik Tempe Original', 22000, 70],
                    ['Kerupuk Kemplang Palembang', 30000, 45],
                    ['Emping Melinjo 250g', 40000, 35],
                ],
            ],
            [
                'seller' => ['Bu Dewi', 'dewi@example.com'],
                'name' => 'Anyaman Bu Dewi',
                'description' => 'Kerajinan anyaman bambu (menunggu persetujuan).',
                'status' => 'pending',
                'products' => [
                    ['Keranjang Anyaman Bambu', 55000, 20],
                ],
            ],
        ];

        foreach ($stores as $data) {
            $seller = User::create([
                'name' => $data['seller'][0],
                'email' => $data['seller'][1],
                'password' => 'password',
                'role' => 'seller',
            ]);

            $store = Store::create([
                'user_id' => $seller->id,
                'name' => $data['name'],
                'description' => $data['description'],
                'status' => $data['status'],
            ]);

            foreach ($data['products'] as [$name, $price, $stock]) {
                $store->products()->create([
                    'name' => $name,
                    'description' => "{$name} dari {$data['name']}.",
                    'price' => $price,
                    'stock' => $stock,
                ]);
            }
        }
    }
}
