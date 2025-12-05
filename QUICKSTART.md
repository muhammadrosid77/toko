# Quick Start Guide - E-Commerce Sistem Laravel 12

## 🚀 Memulai Dengan Cepat

### Step 1: Persiapan Awal

```bash
# Buka terminal di folder project
cd C:\Users\Hype\Desktop\ecommerce

# Install PHP dependencies
composer install

# Install Node dependencies  
npm install

# Generate application key
php artisan key:generate
```

### Step 2: Database Setup

Database sudah dikonfigurasi di `.env` dengan:
- Database: ecommerce
- Username: root
- Password: (kosong)

Jalankan migrasi dan seeding:
```bash
php artisan migrate --seed
```

Ini akan membuat:
- Database `ecommerce`
- 7 tabel (users, categories, products, orders, order_items, cart_items, dll)
- 1 user test
- 4 kategori
- 8 produk sample

### Step 3: Jalankan Development Server

```bash
php artisan serve
```

Server akan berjalan di `http://localhost:8000`

### Step 4: Compile Assets (Optional)

```bash
npm run dev
```

## 📝 Test Data yang Tersedia

### Login Test
- Email: test@example.com
- Password: password

### Stripe Test Card (untuk checkout)
- Number: 4111 1111 1111 1111
- Expiry: Bulan dan tahun apapun di masa depan
- CVC: Angka 3 digit apapun

## 🎯 Fitur yang Sudah Siap

### ✅ Live Search Produk
- Real-time search dengan Livewire
- Cari berdasarkan nama atau deskripsi
- Hasil muncul langsung saat mengetik

### ✅ Katalog Produk
- 4 Kategori produk
- 8 Produk dengan stok
- Filter berdasarkan kategori
- Detail produk lengkap

### ✅ Shopping Cart
- Tambah produk ke keranjang
- Update jumlah barang
- Hapus item dari keranjang
- Perhitungan total otomatis

### ✅ Checkout dengan Stripe
- Form alamat pengiriman
- Validasi input real-time
- Integrasi Stripe payment
- Pembuatan order otomatis

### ✅ Order Management
- Riwayat pesanan pengguna
- Detail pesanan lengkap
- Status pesanan
- Item breakdown

### ✅ Authentication
- Login/Register dengan Laravel Breeze
- Password reset
- Email verification (opsional)

## 📁 Struktur File Penting

```
app/
├── Livewire/
│   ├── ProductSearch.php       ← Live search komponen
│   ├── ProductCard.php         ← Product card dengan add to cart
│   ├── ShoppingCart.php        ← Keranjang belanja
│   └── CheckoutForm.php        ← Form pembayaran Stripe
│
├── Http/Controllers/
│   ├── ProductController.php   ← Menampilkan produk
│   ├── OrderController.php     ← Riwayat pesanan
│   └── CartController.php      ← Kelola keranjang
│
└── Models/
    ├── Product.php
    ├── Order.php
    ├── CartItem.php
    └── User.php

resources/views/
├── layouts/app.blade.php       ← Master layout
├── livewire/                   ← Livewire components
├── products/                   ← Product pages
├── cart/                       ← Cart page
├── checkout/                   ← Checkout page
└── orders/                     ← Orders pages

routes/
├── web.php                     ← Routes untuk e-commerce
└── auth.php                    ← Authentication routes
```

## 🔧 Konfigurasi Penting

### .env File
```env
# Database
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_DATABASE=ecommerce
DB_USERNAME=root
DB_PASSWORD=

# Stripe (Ganti dengan test keys Anda)
STRIPE_PUBLIC_KEY=pk_test_...
STRIPE_SECRET_KEY=sk_test_...
```

### config/services.php
Sudah dikonfigurasi untuk Stripe:
```php
'stripe' => [
    'public' => env('STRIPE_PUBLIC_KEY'),
    'secret' => env('STRIPE_SECRET_KEY'),
],
```

## 🌐 Routes yang Tersedia

### Public Routes
- `GET /` - Halaman utama
- `GET /products` - Daftar semua produk
- `GET /products/{slug}` - Detail produk
- `GET /categories/{slug}/products` - Produk per kategori

### Protected Routes (Harus Login)
- `GET /cart` - Halaman keranjang
- `GET /checkout` - Halaman checkout
- `GET /orders` - Daftar pesanan saya
- `GET /orders/{id}` - Detail pesanan

### Auth Routes
- `GET /login` - Halaman login
- `GET /register` - Halaman registrasi
- `POST /logout` - Logout

## 💡 Tips & Tricks

### Reset Database
Jika ingin reset dan mulai dari awal:
```bash
php artisan migrate:reset
php artisan migrate --seed
```

### Clear Cache
Jika ada error atau cache lama:
```bash
php artisan cache:clear
php artisan view:clear
php artisan config:clear
```

### Debug Mode
Untuk mode debug penuh:
```bash
php artisan tinker
```

Kemudian di dalam tinker:
```php
>>> \App\Models\Product::all()
>>> \App\Models\Order::first()
```

## 🐛 Troubleshooting

### Error: SQLSTATE[HY000] [2002] No such file or directory
**Solusi:** MySQL tidak berjalan. Nyalakan MySQL server.

### Error: SQLSTATE[HY000] [1045] Access denied
**Solusi:** Check username dan password di .env file.

### Livewire tidak update
**Solusi:**
```bash
php artisan cache:clear
php artisan view:clear
```
Kemudian refresh browser dengan Ctrl+Shift+R

### Stripe error
**Solusi:** Pastikan STRIPE keys di .env adalah test keys (pk_test_, sk_test_), bukan production keys.

## 📚 Dokumentasi Lengkap

- [Laravel 12 Docs](https://laravel.com/docs/12.x)
- [Livewire 3 Docs](https://livewire.laravel.com/docs/quickstart)
- [Stripe PHP Docs](https://stripe.com/docs/libraries/php)
- [Bootstrap 5 Docs](https://getbootstrap.com/docs/5.0)

## ✨ Selanjutnya?

Fitur-fitur yang bisa ditambahkan:
- [ ] Admin Dashboard
- [ ] Product Reviews & Ratings
- [ ] Wishlist
- [ ] Email Notifications
- [ ] Discount Codes
- [ ] Multiple Payment Methods
- [ ] User Dashboard
- [ ] Product Image Upload
- [ ] Inventory Management
- [ ] Analytics & Reports

---

Selamat menggunakan E-Commerce System! 🎉
