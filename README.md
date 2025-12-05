# E-Commerce System dengan Laravel 12 dan Livewire

Sebuah sistem e-commerce lengkap yang dibangun dengan Laravel 12, Livewire 3, dan Stripe untuk pembayaran.

## Fitur Utama

✅ **Penjualan Produk**
- Katalog produk dengan kategori
- Manajemen stok produk
- Filter dan pencarian real-time dengan Livewire

✅ **Sistem Keranjang**
- Keranjang belanja dinamis dengan Livewire
- Update jumlah dan hapus item langsung
- Perhitungan total otomatis

✅ **Checkout dan Pembayaran**
- Form checkout dengan Livewire
- Integrasi pembayaran dengan Stripe
- Validasi input real-time

✅ **Riwayat Pesanan**
- Daftar pesanan pengguna
- Detail pesanan lengkap
- Status pelacakan pesanan

✅ **Fitur Live Search**
- Pencarian produk real-time
- Dropdown hasil instan
- Powered by Livewire

## Persyaratan Sistem

- PHP 8.2 atau lebih tinggi
- Composer
- MySQL 8.0 atau lebih tinggi
- Node.js (untuk asset compilation)

## Instalasi

### 1. Clone dan Setup Project

```bash
cd C:\Users\Hype\Desktop\ecommerce
composer install
npm install
```

### 2. Konfigurasi Environment

Edit file `.env`:

```env
APP_NAME=ECommerce
APP_DEBUG=true
DB_CONNECTION=mysql
DB_HOST=127.0.0.1
DB_PORT=3306
DB_DATABASE=ecommerce
DB_USERNAME=root
DB_PASSWORD=

STRIPE_PUBLIC_KEY=pk_test_your_key
STRIPE_SECRET_KEY=sk_test_your_key
```

### 3. Generate Application Key

```bash
php artisan key:generate
```

### 4. Jalankan Migrasi dan Seeding

```bash
php artisan migrate --seed
```

Database akan dibuat otomatis dengan data sampel termasuk:
- 1 User test (email: test@example.com, password: password)
- 4 Kategori produk
- 8 Produk sampel

### 5. Jalankan Development Server

```bash
php artisan serve
```

Buka browser ke: `http://localhost:8000`

### 6. Compile Assets (Optional)

```bash
npm run dev
```

## Struktur Project

```
app/
├── Livewire/
│   ├── ProductSearch.php       # Pencarian produk real-time
│   ├── ProductCard.php         # Kartu produk dengan add to cart
│   ├── ShoppingCart.php        # Keranjang belanja
│   └── CheckoutForm.php        # Form checkout dengan Stripe
├── Http/Controllers/
│   ├── ProductController.php   # Menampilkan produk
│   ├── CartController.php      # Kelola keranjang
│   ├── CheckoutController.php  # Halaman checkout
│   └── OrderController.php     # Riwayat pesanan
├── Models/
│   ├── Product.php
│   ├── Category.php
│   ├── Cart Item.php
│   ├── Order.php
│   └── OrderItem.php
resources/views/
├── layouts/app.blade.php       # Master layout
├── livewire/                   # Livewire component views
├── products/                   # Product pages
├── cart/                       # Cart page
├── checkout/                   # Checkout page
└── orders/                     # Order pages
database/
├── migrations/                 # Database schemas
└── seeders/DatabaseSeeder.php  # Sample data
```

## Database Schema

### Users
- id, name, email, password, email_verified_at, timestamps

### Categories
- id, name, slug, description, image, timestamps

### Products
- id, category_id, name, slug, description, price, stock, image, is_active, timestamps

### Cart Items
- id, user_id, product_id, quantity, timestamps

### Orders
- id, user_id, order_number, status, total_amount, payment_method, stripe_payment_id, payment_status, shipping_address, timestamps

### Order Items
- id, order_id, product_id, quantity, price, total, timestamps

## Route Map

### Public Routes
- GET `/` - Halaman utama
- GET `/products` - Daftar produk
- GET `/products/{slug}` - Detail produk
- GET `/categories/{slug}/products` - Produk per kategori

### Protected Routes (Memerlukan Login)
- GET `/cart` - Halaman keranjang
- GET `/checkout` - Halaman checkout
- GET `/orders` - Riwayat pesanan
- GET `/orders/{id}` - Detail pesanan

## Livewire Components

### ProductSearch
Live search untuk mencari produk dengan real-time update
- Wire model: search
- Event: updated-search
- Limit hasil: 10 produk

### ProductCard
Kartu produk dengan tombol add to cart
- Props: product (Model)
- Action: addToCart()
- Cek stok dan keranjang otomatis

### ShoppingCart
Manajemen keranjang belanja
- Tampilkan semua item cart
- Update quantity
- Hapus item
- Hitung total

### CheckoutForm
Form checkout dengan validasi Stripe
- Validasi shipping address
- Integrasi Stripe token
- Buat order di database
- Clear cart setelah pembayaran

## Testing dengan Stripe

Untuk testing pembayaran, gunakan data test Stripe:

**Kartu Test (Success):**
- Number: 4111 1111 1111 1111
- Expiry: Tanggal mendatang apapun (MM/YY)
- CVC: Angka 3 digit apapun

**Kartu Test (Decline):**
- Number: 4000 0000 0000 0002

## Fitur Lanjutan yang Dapat Ditambahkan

- [ ] Admin dashboard untuk mengelola produk
- [ ] Sistem rating dan review
- [ ] Wishlist
- [ ] Email notification untuk pesanan
- [ ] Multiple payment methods
- [ ] Inventory tracking real-time
- [ ] Discount dan coupon codes
- [ ] Image upload untuk produk
- [ ] User profile management
- [ ] Order status email notifications

## Commands Berguna

```bash
# Buat component Livewire baru
php artisan make:livewire ComponentName

# Buat model dengan migration
php artisan make:model Product -m

# Buat controller
php artisan make:controller ProductController

# Reset database
php artisan migrate:reset
php artisan migrate --seed

# Lihat routes
php artisan route:list
```

## Troubleshooting

### Database connection error
- Pastikan MySQL running
- Check DB credentials di .env
- Run `php artisan migrate:reset` jika perlu reset

### Livewire not updating
- Clear cache: `php artisan cache:clear`
- Clear views: `php artisan view:clear`
- Restart development server

### Stripe error
- Pastikan STRIPE_SECRET_KEY dan STRIPE_PUBLIC_KEY di .env
- Gunakan test keys, bukan production keys
- Check API key format

## File Penting

- `.env` - Konfigurasi environment
- `app/Livewire/*.php` - Komponen Livewire
- `resources/views/livewire/*.blade.php` - Template Livewire
- `routes/web.php` - Route definitions
- `app/Models/*.php` - Model Eloquent
- `database/migrations/*.php` - Schema migrations

## License

MIT License

## Support

Untuk bantuan lebih lanjut, silakan cek dokumentasi:
- [Laravel Documentation](https://laravel.com/docs)
- [Livewire Documentation](https://livewire.laravel.com)
- [Stripe Documentation](https://stripe.com/docs)
