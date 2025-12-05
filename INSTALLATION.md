# Installation Checklist & Configuration

## ✅ Setup Completion Checklist

### Foundation
- [x] Laravel 12 installed
- [x] Livewire 3 installed
- [x] Stripe PHP library installed
- [x] Laravel Breeze authentication installed
- [x] Bootstrap 5 CSS framework integrated

### Database & Models
- [x] Users table
- [x] Categories table with relationships
- [x] Products table with stock management
- [x] Cart Items table
- [x] Orders table with status tracking
- [x] Order Items table for order details

### Models Created
- [x] User (with orders and cartItems relationships)
- [x] Category (with products relationship)
- [x] Product (with category, orders, cartItems relationships)
- [x] CartItem (with user and product relationships)
- [x] Order (with user and items relationships)
- [x] OrderItem (with order and product relationships)

### Controllers Created
- [x] ProductController (index, show, byCategory)
- [x] CartController (index)
- [x] CheckoutController (index)
- [x] OrderController (index, show)

### Livewire Components Created
- [x] ProductSearch (live search with wire:model.live)
- [x] ProductCard (add to cart functionality)
- [x] ShoppingCart (manage cart items)
- [x] CheckoutForm (Stripe integration)

### Views Created
- [x] layouts/app.blade.php (master layout)
- [x] welcome.blade.php (homepage)
- [x] products/index.blade.php (product listing)
- [x] products/show.blade.php (product detail)
- [x] cart/index.blade.php
- [x] checkout/index.blade.php
- [x] orders/index.blade.php (order listing)
- [x] orders/show.blade.php (order detail)
- [x] livewire/product-search.blade.php
- [x] livewire/product-card.blade.php
- [x] livewire/shopping-cart.blade.php
- [x] livewire/checkout-form.blade.php

### Configuration Files
- [x] .env configured for MySQL and Stripe
- [x] config/services.php updated with Stripe config
- [x] routes/web.php with e-commerce routes
- [x] routes/auth.php (from Breeze)
- [x] Database seeders with sample data

### Sample Data
- [x] 1 Test user (test@example.com)
- [x] 4 Product categories
- [x] 8 Sample products with prices and stock

## 🔐 Security Configuration

### Authentication
- [x] Password hashing (bcrypt)
- [x] Email verification ready (optional)
- [x] CSRF token protection
- [x] Rate limiting on login

### Database
- [x] Foreign key constraints
- [x] Proper relationships
- [x] Soft deletes (can be added if needed)

### Stripe
- [ ] Update STRIPE_PUBLIC_KEY in .env
- [ ] Update STRIPE_SECRET_KEY in .env
- [ ] Use test keys during development
- [ ] Switch to production keys when live

## 📋 Pre-Launch Checklist

Before going to production:

### Security
- [ ] Change APP_DEBUG to false
- [ ] Use production Stripe keys
- [ ] Add HTTPS to APP_URL
- [ ] Configure MAIL settings
- [ ] Set proper database credentials
- [ ] Add rate limiting
- [ ] Configure CORS if needed

### Performance
- [ ] Run `php artisan config:cache`
- [ ] Run `php artisan route:cache`
- [ ] Minify CSS and JS: `npm run build`
- [ ] Configure database indexes
- [ ] Setup queued jobs for emails

### Content
- [ ] Add real product images
- [ ] Update company information
- [ ] Configure email templates
- [ ] Setup legal pages (Terms, Privacy)
- [ ] Add contact information

### Testing
- [ ] Test registration flow
- [ ] Test product search
- [ ] Test add to cart
- [ ] Test checkout with test Stripe card
- [ ] Test order history
- [ ] Test on mobile devices

## 🗄️ Database Reset Instructions

If you need to reset everything:

```bash
# Reset all migrations
php artisan migrate:reset

# Run migrations fresh
php artisan migrate

# Seed with sample data
php artisan seed:db
# or
php artisan migrate --seed
```

## 🔄 Common Operations

### Create New Product Category
```bash
php artisan tinker
>>> \App\Models\Category::create(['name' => 'New Category', 'slug' => 'new-category', 'description' => 'Description']);
```

### Create New Product
```bash
php artisan tinker
>>> \App\Models\Product::create([
    'category_id' => 1,
    'name' => 'Product Name',
    'slug' => 'product-name',
    'description' => 'Description',
    'price' => 29.99,
    'stock' => 50
]);
```

### View All Orders
```bash
php artisan tinker
>>> \App\Models\Order::all();
```

### Clear User Cart
```bash
php artisan tinker
>>> \App\Models\CartItem::where('user_id', 1)->delete();
```

## 📊 Database Schema Reference

### users
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | Primary Key |
| name | string | User full name |
| email | string | Unique email |
| password | string | Hashed password |
| email_verified_at | timestamp | Email verification |
| created_at | timestamp | - |
| updated_at | timestamp | - |

### categories
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | Primary Key |
| name | string | Category name |
| slug | string | URL slug |
| description | text | Category description |
| image | string | Category image path |
| created_at | timestamp | - |
| updated_at | timestamp | - |

### products
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | Primary Key |
| category_id | bigint | Foreign Key |
| name | string | Product name |
| slug | string | URL slug |
| description | text | Product details |
| price | decimal(12,2) | Product price |
| stock | integer | Available quantity |
| image | string | Product image path |
| is_active | boolean | Active/Inactive |
| created_at | timestamp | - |
| updated_at | timestamp | - |

### cart_items
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | Primary Key |
| user_id | bigint | Foreign Key |
| product_id | bigint | Foreign Key |
| quantity | integer | Item quantity |
| created_at | timestamp | - |
| updated_at | timestamp | - |

### orders
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | Primary Key |
| user_id | bigint | Foreign Key |
| order_number | string | Unique order ID |
| status | enum | pending/processing/completed/cancelled |
| total_amount | decimal(12,2) | Total price |
| payment_method | string | Payment type |
| stripe_payment_id | string | Stripe charge ID |
| payment_status | string | Payment status |
| shipping_address | text | JSON address |
| created_at | timestamp | - |
| updated_at | timestamp | - |

### order_items
| Column | Type | Notes |
|--------|------|-------|
| id | bigint | Primary Key |
| order_id | bigint | Foreign Key |
| product_id | bigint | Foreign Key |
| quantity | integer | Ordered quantity |
| price | decimal(12,2) | Price at purchase |
| total | decimal(12,2) | Line total |
| created_at | timestamp | - |
| updated_at | timestamp | - |

## 🚀 Deployment Commands

```bash
# Production build
npm run build

# Cache everything
php artisan config:cache
php artisan route:cache
php artisan view:cache

# Optimize for production
php artisan optimize

# Final checks
php artisan migrate --force
```

## 📞 Support Resources

If you encounter issues:

1. Check the logs: `storage/logs/laravel.log`
2. Laravel docs: https://laravel.com/docs
3. Livewire docs: https://livewire.laravel.com
4. Stripe docs: https://stripe.com/docs
5. Stack Overflow for specific issues

---

Last Updated: November 29, 2025
System: E-Commerce v1.0 with Laravel 12 & Livewire 3
