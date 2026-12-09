# Pasar Digital Nusantara: Platform E-Commerce Multi Toko (Marketplace)

**Nama:** Shafira M | **Kelas:** XI

## Deskripsi

Aplikasi marketplace berbasis **Laravel** untuk komunitas UMKM "Pasar Digital Nusantara" milik Bu Ratna. Setiap anggota UMKM dapat mendaftar dan membuka toko sendiri dalam satu platform. Pembeli melihat produk dari berbagai toko, memasukkannya ke satu keranjang, lalu checkout. Saat checkout, sistem **memecah keranjang menjadi beberapa order berdasarkan toko asal produk**, sehingga tiap penjual hanya memproses pesanan tokonya sendiri.

## Peran Pengguna

| Role | Deskripsi |
|---|---|
| **Admin** | Menyetujui/menolak pendaftaran toko dan memantau seluruh transaksi. |
| **Penjual (Seller)** | Mendaftarkan toko, mengelola produk miliknya sendiri, melihat dan memproses pesanan yang masuk ke tokonya saja. |
| **Pembeli (Buyer)** | Melihat produk dari berbagai toko, checkout, dan memantau status pesanannya sendiri. |

## Fitur

- Landing page menampilkan produk dari berbagai toko (hanya toko berstatus *approved*) dengan pencarian.
- Keranjang (disimpan di session) yang dapat berisi produk dari toko berbeda; pengunjung belum login pun bisa menambah produk.
- **Middleware cek login saat checkout:** pembeli yang belum login akan melihat alert *"Anda harus login terlebih dahulu"* dan diarahkan ke halaman login, lalu kembali ke keranjang setelah login.
- **Checkout multi toko:** satu keranjang dipecah menjadi beberapa order per toko, masing-masing berstatus awal *menunggu konfirmasi*. Proses berjalan dalam database transaction dan stok produk dikurangi otomatis.
- Pendaftaran toko baru (halaman **Daftar Toko**), status awal *menunggu persetujuan*.
- Dashboard penjual: CRUD produk milik toko sendiri (dengan unggah gambar) serta melihat dan mengubah status pesanan yang masuk.
- Halaman **Pesanan Saya** untuk pembeli: menunggu konfirmasi, diproses, dikirim, selesai.
- Dashboard admin: statistik, approve/tolak toko, pantau semua transaksi.
- Autentikasi (register, login, logout) dan otorisasi berbasis role dengan middleware.

## Alur Aplikasi

**Pembeli**
1. Membuka landing page dan melihat produk dari berbagai toko.
2. Menambahkan produk (dari beberapa toko) ke keranjang.
3. Menekan checkout, lalu middleware mengecek status login.
4. Belum login: tampil alert dan diarahkan ke login/register.
5. Sudah login: keranjang dipecah menjadi order per toko dengan status awal "menunggu konfirmasi".
6. Memantau status tiap pesanan di halaman "Pesanan Saya".

**Penjual**
1. Mendaftar lewat halaman "Daftar Toko" (akun penjual dan data toko).
2. Setelah toko disetujui admin, login dan masuk dashboard toko.
3. Mengelola produk sendiri (tambah, ubah, hapus, lihat).
4. Melihat pesanan yang masuk khusus untuk tokonya.
5. Memperbarui status pesanan: diproses, dikirim, selesai.

**Admin**
1. Login, melihat statistik dan daftar toko.
2. Approve atau tolak toko yang mendaftar.
3. Memantau seluruh transaksi lintas toko.

## Rancangan Basis Data

```
users ──< stores ──< products ──< order_items >── orders >── users (pembeli)
                                                     │
                                                     └── stores
```

| Tabel | Kolom Utama | Keterangan |
|---|---|---|
| `users` | id, name, email, password, **role** (`admin`, `seller`, `buyer`) | Seluruh pengguna |
| `stores` | id, user_id, name, description, **status** (`pending`, `approved`, `rejected`) | Satu penjual memiliki satu toko |
| `products` | id, store_id, name, description, price, stock, image | Produk milik toko |
| `orders` | id, user_id (pembeli), **store_id**, total, status, address | **Satu order per toko** |
| `order_items` | id, order_id, product_id, qty, price, subtotal | Detail isi order |

Status order: `menunggu_konfirmasi` → `diproses` → `dikirim` → `selesai`.

Kunci multi toko ada di `orders.store_id`: satu checkout menghasilkan **N order**, satu untuk tiap toko yang produknya ada di keranjang (lihat `CheckoutController@store`).

## Otorisasi (Middleware)

| Middleware (alias) | Fungsi |
|---|---|
| `auth` | Memastikan pengguna sudah login. |
| `login.alert` | Dipakai di checkout: belum login → alert + redirect ke login. |
| `role:buyer` / `role:seller` / `role:admin` | Membatasi halaman sesuai role (403 jika tidak sesuai). |
| `store.approved` | Penjual baru bisa mengelola produk/pesanan setelah tokonya disetujui admin. |

Penjual hanya dapat mengelola produk dan pesanan **toko miliknya sendiri** (dicek di `Seller\ProductController` dan `Seller\OrderController`, selain itu `403`). Pembeli hanya melihat pesanannya sendiri.

## Struktur Rute

| Area | URL | Akses |
|---|---|---|
| Publik | `/`, `/cart` | Semua |
| Tamu | `/login`, `/register`, `/daftar-toko` | Belum login |
| Pembeli | `POST /checkout`, `/pesanan-saya` | `login.alert` + `role:buyer` |
| Penjual | `/seller`, `/seller/products`, `/seller/orders` | `role:seller` (+ `store.approved`) |
| Admin | `/admin`, `/admin/orders` | `role:admin` |

## Cara Menjalankan

Syarat: PHP 8.2+, Composer, dan database (SQLite bawaan Laravel sudah cukup, atau MySQL).

```bash
git clone https://github.com/Shffira/toko-online-multi-toko.git
cd toko-online-multi-toko
composer install
cp .env.example .env
php artisan key:generate
# atur koneksi database di .env jika memakai MySQL, lalu:
php artisan migrate:fresh --seed
php artisan storage:link
php artisan serve
```

Buka `http://127.0.0.1:8000`.

### Akun Uji (dari seeder, password semua: `password`)

| Role | Email | Keterangan |
|---|---|---|
| Admin | `admin@example.com` | Approve toko, pantau transaksi |
| Pembeli | `buyer@example.com` | Belanja dan checkout |
| Penjual | `sari@example.com` | Toko "Batik Sari" (approved) |
| Penjual | `budi@example.com` | Toko "Kopi Nusantara Pak Budi" (approved) |
| Penjual | `ani@example.com` | Toko "Keripik Renyah Bu Ani" (approved) |
| Penjual | `dewi@example.com` | Toko "Anyaman Bu Dewi" (**pending**, untuk uji approval) |

## Skenario Uji Cepat

1. **Alert login:** tanpa login, tambah produk ke keranjang lalu klik Checkout, muncul alert "Anda harus login terlebih dahulu".
2. **Order terpecah:** login `buyer@example.com`, masukkan produk dari Batik Sari dan Kopi Pak Budi, checkout, maka muncul **2 pesanan** terpisah di "Pesanan Saya".
3. **Isolasi penjual:** login `sari@example.com`, hanya pesanan Batik Sari yang tampil; akses produk toko lain mengembalikan 403.
4. **Approval:** login admin, approve "Anyaman Bu Dewi", lalu login `dewi@example.com` dan menu produk aktif.
5. **Status pesanan:** penjual mengubah status menjadi diproses/dikirim/selesai, dan pembeli melihat perubahannya.

## Kriteria Penilaian

| Aspek | Indikator | Skor Maks |
|---|---|---|
| Rancangan Basis Data | Struktur tabel dan relasi sesuai kebutuhan multi toko | 20 |
| Autentikasi & Otorisasi | Login/register berjalan, middleware role berfungsi benar | 20 |
| CRUD Produk per Toko | Penjual hanya bisa kelola produk miliknya sendiri | 20 |
| Alur Checkout Multi Toko | Order terpecah otomatis per toko, validasi login sebelum checkout | 20 |
| Dashboard Admin & Status Pesanan | Approve toko, pantau transaksi, update status pesanan berfungsi | 15 |
| Laporan & Presentasi | Laporan jelas dan aplikasi dapat didemonstrasikan | 5 |
| **Total** | | **100** |

## Screenshot

| Halaman | Gambar |
|---|---|
| Landing page | ![Landing](docs/landing.png) |
| Alert login saat checkout | ![Alert Login](docs/alert-login.png) |
| Daftar Toko | ![Daftar Toko](docs/daftar-toko.png) |
| Dashboard Penjual (CRUD produk) | ![Dashboard Penjual](docs/dashboard-penjual.png) |
| Pesanan Saya (order terpecah) | ![Pesanan Saya](docs/pesanan-saya.png) |
| Dashboard Admin | ![Dashboard Admin](docs/dashboard-admin.png) |