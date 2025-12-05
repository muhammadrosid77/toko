# E-Commerce System - Quick Reference Card

## 🎯 System Overview

**Framework:** Laravel 12
**Real-time Features:** Livewire 3
**Database:** MySQL
**Payment:** Stripe
**Frontend:** Bootstrap 5 + Blade Templates
**Authentication:** Laravel Breeze

## ⚡ Quick Commands

```bash
# Start server
php artisan serve

# Access terminal
php artisan tinker

# Run migrations
php artisan migrate

# Seed database
php artisan db:seed

# Reset all
php artisan migrate:reset
php artisan migrate --seed

# Clear cache
php artisan cache:clear
php artisan view:clear
php artisan config:clear

# View routes
php artisan route:list

# Create new model with migration
php artisan make:model ModelName -m

# Create new controller
php artisan make:controller ControllerName

# Create new Livewire component
php artisan make:livewire ComponentName
```

## 🔐 Login Credentials

```
Email: test@example.com
Password: password
```

## 💳 Stripe Test Card

```
Card: 4111 1111 1111 1111
Exp: MM/YY (any future date)
CVC: 123 (any 3 digits)
```

## 📍 Important URLs

```
Homepage:     http://localhost:8000/
Products:     http://localhost:8000/products
Cart:         http://localhost:8000/cart
Checkout:     http://localhost:8000/checkout
Orders:       http://localhost:8000/orders
Login:        http://localhost:8000/login
Register:     http://localhost:8000/register
Dashboard:    http://localhost:8000/dashboard
```

## 📁 Key Files

| File | Purpose |
|------|---------|
| `.env` | Environment config |
| `routes/web.php` | All routes |
| `app/Models/*.php` | Database models |
| `app/Livewire/*.php` | Real-time components |
| `app/Http/Controllers/*.php` | Request handlers |
| `resources/views/` | HTML templates |
| `database/migrations/` | Database schemas |
| `database/seeders/` | Sample data |

## 🧭 Route Map

| Method | Route | Controller | Auth |
|--------|-------|-----------|------|
| GET | `/` | - | No |
| GET | `/products` | ProductController@index | No |
| GET | `/products/{slug}` | ProductController@show | No |
| GET | `/categories/{slug}/products` | ProductController@byCategory | No |
| GET | `/cart` | CartController@index | Yes |
| GET | `/checkout` | CheckoutController@index | Yes |
| GET | `/orders` | OrderController@index | Yes |
| GET | `/orders/{id}` | OrderController@show | Yes |
| GET | `/login` | AuthenticatedSessionController@create | No |
| POST | `/login` | AuthenticatedSessionController@store | No |
| GET | `/register` | RegisteredUserController@create | No |
| POST | `/register` | RegisteredUserController@store | No |

## 🧩 Livewire Components

| Component | Location | Purpose |
|-----------|----------|---------|
| ProductSearch | `app/Livewire/ProductSearch.php` | Live product search |
| ProductCard | `app/Livewire/ProductCard.php` | Product display + add to cart |
| ShoppingCart | `app/Livewire/ShoppingCart.php` | Cart management |
| CheckoutForm | `app/Livewire/CheckoutForm.php` | Payment form |

## 📊 Database Tables

| Table | Columns | Purpose |
|-------|---------|---------|
| users | id, name, email, password, ... | User accounts |
| categories | id, name, slug, description | Product categories |
| products | id, name, category_id, price, stock | Product catalog |
| cart_items | id, user_id, product_id, qty | User shopping carts |
| orders | id, user_id, order_number, total_amount | Customer orders |
| order_items | id, order_id, product_id, qty, price | Order line items |

## 🎨 Frontend Components

| Component | File | Type |
|-----------|------|------|
| Master Layout | `resources/views/layouts/app.blade.php` | Template |
| Homepage | `resources/views/welcome.blade.php` | View |
| Product List | `resources/views/products/index.blade.php` | View |
| Product Detail | `resources/views/products/show.blade.php` | View |
| Cart | `resources/views/cart/index.blade.php` | View |
| Checkout | `resources/views/checkout/index.blade.php` | View |
| Orders | `resources/views/orders/index.blade.php` | View |
| Order Detail | `resources/views/orders/show.blade.php` | View |

## 🔍 Useful Queries

```php
// Get all products
\App\Models\Product::all()

// Get products in category
\App\Models\Category::find(1)->products

// Get user's cart
\App\Models\CartItem::where('user_id', 1)->with('product')->get()

// Get user's orders
\App\Models\Order::where('user_id', 1)->get()

// Get order details
\App\Models\Order::find(1)->items

// Create new product
\App\Models\Product::create([...])

// Update product stock
\App\Models\Product::find(1)->update(['stock' => 50])

// Delete cart item
\App\Models\CartItem::destroy($id)

// Clear user's cart
\App\Models\CartItem::where('user_id', 1)->delete()
```

## 🔧 Configuration Options

### .env Settings
```env
APP_NAME=ECommerce          # Application name
APP_ENV=local              # Environment
APP_DEBUG=true             # Debug mode
APP_URL=http://localhost:8000

DB_CONNECTION=mysql        # Database type
DB_HOST=127.0.0.1         # Database host
DB_PORT=3306              # Database port
DB_DATABASE=ecommerce     # Database name
DB_USERNAME=root          # Database user
DB_PASSWORD=              # Database password

STRIPE_PUBLIC_KEY=pk_test_... # Stripe public key
STRIPE_SECRET_KEY=sk_test_... # Stripe secret key
```

## 📝 Sample Data

### Categories (4)
1. Electronics
2. Clothing
3. Books
4. Home & Garden

### Products (8)
- Wireless Headphones ($99.99)
- USB-C Cable ($12.99)
- T-Shirt ($19.99)
- Jeans ($49.99)
- Programming in PHP ($29.99)
- Web Development Guide ($34.99)
- Garden Tool Set ($44.99)
- Plant Pot ($15.99)

## 🐛 Common Issues & Solutions

| Issue | Solution |
|-------|----------|
| Database not found | Run `php artisan migrate --seed` |
| Livewire not updating | Run `php artisan cache:clear` |
| 404 errors | Check `routes/web.php` and restart server |
| Stripe errors | Verify API keys in `.env` |
| Permission denied | Check file permissions, run as admin |
| Port 8000 in use | Use `php artisan serve --port=8001` |

## 📚 Documentation Files

- `README.md` - Full documentation
- `QUICKSTART.md` - Quick start guide
- `INSTALLATION.md` - Installation checklist
- `ARCHITECTURE.md` - System architecture
- `SETUP_COMPLETE.md` - Setup summary

## 🚀 Getting Started in 5 Steps

1. **Start Server**
   ```bash
   php artisan serve
   ```

2. **Open Browser**
   ```
   http://localhost:8000
   ```

3. **Login**
   - Email: test@example.com
   - Password: password

4. **Browse Products**
   - Use search, browse by category

5. **Test Checkout**
   - Add to cart, go to checkout
   - Use test card: 4111 1111 1111 1111

## 💡 Tips & Tricks

- Reset database anytime: `php artisan migrate:reset --seed`
- Check database: `php artisan tinker`
- View all routes: `php artisan route:list`
- Generate docs: Check README.md files
- Test search: Type anything in product search box
- Try live cart: Add/remove items instantly

## 📞 Support Resources

- Laravel Docs: https://laravel.com/docs
- Livewire Docs: https://livewire.laravel.com
- Stripe Docs: https://stripe.com/docs
- Bootstrap Docs: https://getbootstrap.com/docs

---

**Version:** 1.0
**Date:** November 29, 2025
**Status:** ✅ Ready to Use
