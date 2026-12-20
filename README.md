# Thrift E-Commerce Platform (Tugas Besar D3)

Aplikasi web e-commerce untuk jual-beli barang preloved/thrifting yang dibangun menggunakan **Laravel 10**, **Jetstream**, **Livewire 3**, dan **Tailwind CSS**.

## Fitur Utama

### Buyer (Pembeli)
- **Katalog & Pencarian Produk**: Menjelajahi produk berdasarkan kategori dan kata kunci.
- **Detail Produk**: Melihat deskripsi, kondisi barang, harga, dan informasi toko penjual.
- **Shopping Bag (`/mybag`)**: Menambahkan, melihat, dan menghapus produk dari keranjang belanja.
- **Checkout**: Proses checkout produk yang dipilih dari keranjang.

### Seller (Penjual)
- **Manajemen Produk (CRUD)**: Menambah, mengedit, melihat detail, dan menghapus produk beserta upload gambar.
- **Manajemen Status & Rating**: Memantau status produk dan rating toko.

### Autentikasi & Profil
- Registrasi, Login, Verifikasi Email, dan Edit Profil menggunakan **Laravel Jetstream** & **Sanctum**.

## Tech Stack

- **Backend**: PHP 8.1+, Laravel 10
- **Frontend**: Blade, Livewire 3, Tailwind CSS, Vite
- **Database**: MySQL / SQLite
- **Auth**: Laravel Jetstream + Sanctum

## Instalasi Lokal

```bash
# 1. Clone repository
git clone https://github.com/username/TugasBesar-Kelompok-2.git
cd TugasBesar-Kelompok-2

# 2. Install dependencies
composer install
npm install

# 3. Setup environment
cp .env.example .env
php artisan key:generate

# 4. Konfigurasi database di .env, lalu jalankan migrasi & storage link
php artisan migrate
php artisan storage:link

# 5. Jalankan development server
npm run dev
php artisan serve
```

## Menjalankan Test

```bash
php artisan test
```
