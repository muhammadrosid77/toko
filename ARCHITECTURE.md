# E-Commerce System Architecture

## 🏗️ System Architecture Overview

```
┌─────────────────────────────────────────────────────────────┐
│                    E-COMMERCE PLATFORM                      │
├─────────────────────────────────────────────────────────────┤
│                                                               │
│  ┌──────────────────────────────────────────────────────┐   │
│  │           FRONTEND - Bootstrap 5 + Blade             │   │
│  │  ┌────────────────────────────────────────────────┐  │   │
│  │  │  Homepage │ Products │ Cart │ Checkout │ Orders │  │   │
│  │  └────────────────────────────────────────────────┘  │   │
│  └──────────────────────────────────────────────────────┘   │
│                           ↓                                  │
│  ┌──────────────────────────────────────────────────────┐   │
│  │        LIVEWIRE COMPONENTS (Real-time)              │   │
│  │  ┌──────────────┬──────────────┬──────────────────┐ │   │
│  │  │ProductSearch │ProductCard   │ShoppingCart     │ │   │
│  │  │(Live Search) │(Add to Cart) │(Cart Management)│ │   │
│  │  └──────────────┴──────────────┴──────────────────┘ │   │
│  │           + CheckoutForm (Stripe)                    │   │
│  └──────────────────────────────────────────────────────┘   │
│                           ↓                                  │
│  ┌──────────────────────────────────────────────────────┐   │
│  │          LARAVEL 12 CONTROLLERS                      │   │
│  │  ┌────────────────────────────────────────────────┐  │   │
│  │  │ ProductController  │ CartController           │  │   │
│  │  │ CheckoutController │ OrderController          │  │   │
│  │  └────────────────────────────────────────────────┘  │   │
│  └──────────────────────────────────────────────────────┘   │
│                           ↓                                  │
│  ┌──────────────────────────────────────────────────────┐   │
│  │           ELOQUENT MODELS & RELATIONSHIPS           │   │
│  │  ┌────────────────────────────────────────────────┐  │   │
│  │  │ User ←→ Order ←→ OrderItem ←→ Product         │  │   │
│  │  │ User ←→ CartItem ←→ Product                   │  │   │
│  │  │ Product ←→ Category                            │  │   │
│  │  └────────────────────────────────────────────────┘  │   │
│  └──────────────────────────────────────────────────────┘   │
│                           ↓                                  │
│  ┌──────────────────────────────────────────────────────┐   │
│  │          MYSQL DATABASE (ecommerce)                 │   │
│  │  ┌────────────────────────────────────────────────┐  │   │
│  │  │ users │ categories │ products │ cart_items     │  │   │
│  │  │ orders │ order_items │ password_resets        │  │   │
│  │  └────────────────────────────────────────────────┘  │   │
│  └──────────────────────────────────────────────────────┘   │
│                           ↓                                  │
│  ┌──────────────────────────────────────────────────────┐   │
│  │            EXTERNAL SERVICES                        │   │
│  │  ┌────────────────────────────────────────────────┐  │   │
│  │  │         Stripe Payment Gateway                 │  │   │
│  │  │    (Process credit card payments)               │  │   │
│  │  └────────────────────────────────────────────────┘  │   │
│  └──────────────────────────────────────────────────────┘   │
│                                                               │
└─────────────────────────────────────────────────────────────┘
```

## 🔄 User Journey Flow

```
┌─────────────────────────────────────────────────────────────┐
│                    USER INTERACTION FLOW                     │
└─────────────────────────────────────────────────────────────┘

1. HOMEPAGE
   ↓
   [View Products] ← Featured Products
   ↓

2. BROWSE PRODUCTS
   ↓
   [Live Search]  ← Real-time Livewire search
   [Categories]   ← Filter by category
   ↓

3. PRODUCT DETAIL
   ↓
   [Add to Cart]  ← Livewire ProductCard component
   ↓

4. SHOPPING CART
   ↓
   [Update Qty]   ← Livewire ShoppingCart component
   [Remove Item]  ← Real-time updates
   [Checkout]     ← Calculate total
   ↓

5. CHECKOUT
   ↓
   [Shipping Info] ← Form validation (Livewire)
   [Payment Info]  ← Stripe integration
   [Place Order]   ← Process payment
   ↓

6. ORDER CONFIRMATION
   ↓
   [View Orders]   ← Order history
   [Order Details] ← Items & tracking
   ↓

7. LOGIN/REGISTER (Required)
   ↓
   [Breeze Auth]   ← Laravel authentication
```

## 🗂️ File Organization

```
ecommerce/
│
├── app/
│   ├── Livewire/
│   │   ├── ProductSearch.php        (Live search component)
│   │   ├── ProductCard.php          (Product with cart button)
│   │   ├── ShoppingCart.php         (Cart management)
│   │   └── CheckoutForm.php         (Stripe payment form)
│   │
│   ├── Http/
│   │   └── Controllers/
│   │       ├── ProductController.php
│   │       ├── CartController.php
│   │       ├── CheckoutController.php
│   │       ├── OrderController.php
│   │       └── Auth/                (from Breeze)
│   │
│   ├── Models/
│   │   ├── User.php
│   │   ├── Product.php
│   │   ├── Category.php
│   │   ├── CartItem.php
│   │   ├── Order.php
│   │   └── OrderItem.php
│   │
│   └── Providers/
│       └── AppServiceProvider.php
│
├── routes/
│   ├── web.php                      (Main routes)
│   └── auth.php                     (Auth routes - Breeze)
│
├── database/
│   ├── migrations/
│   │   ├── 0001_01_01_000000_create_users_table.php
│   │   ├── 2025_11_29_000003_create_categories_table.php
│   │   ├── 2025_11_29_000004_create_products_table.php
│   │   ├── 2025_11_29_000005_create_orders_table.php
│   │   ├── 2025_11_29_000006_create_order_items_table.php
│   │   └── 2025_11_29_000007_create_cart_items_table.php
│   │
│   └── seeders/
│       └── DatabaseSeeder.php       (Sample data)
│
├── resources/
│   └── views/
│       ├── layouts/
│       │   └── app.blade.php        (Master template)
│       ├── welcome.blade.php        (Homepage)
│       ├── products/
│       │   ├── index.blade.php      (Product listing)
│       │   └── show.blade.php       (Product detail)
│       ├── cart/
│       │   └── index.blade.php
│       ├── checkout/
│       │   └── index.blade.php
│       ├── orders/
│       │   ├── index.blade.php      (Order history)
│       │   └── show.blade.php       (Order detail)
│       ├── livewire/
│       │   ├── product-search.blade.php
│       │   ├── product-card.blade.php
│       │   ├── shopping-cart.blade.php
│       │   └── checkout-form.blade.php
│       └── auth/                    (Auth views - Breeze)
│
├── config/
│   ├── app.php
│   ├── database.php
│   ├── services.php                 (Stripe config)
│   └── ...
│
├── .env                             (Environment config)
├── package.json
├── composer.json
├── README.md                        (Documentation)
├── QUICKSTART.md                    (Quick start guide)
├── INSTALLATION.md                  (Installation checklist)
└── SETUP_COMPLETE.md               (Setup summary)
```

## 🔌 Component Dependencies

```
ProductSearch.php
├── Depends on: Product model, Livewire
└── Used by: products/index.blade.php

ProductCard.php
├── Depends on: Product model, CartItem model, Livewire, Auth
└── Used by: products/index.blade.php, welcome.blade.php

ShoppingCart.php
├── Depends on: CartItem model, Product model, Livewire, Auth
└── Used by: cart/index.blade.php

CheckoutForm.php
├── Depends on: CartItem, Order, OrderItem, Stripe SDK
├── Livewire, Auth
└── Used by: checkout/index.blade.php

ProductController.php
├── Depends on: Product, Category models
└── Routes: /products, /products/{slug}

OrderController.php
├── Depends on: Order model, Auth
└── Routes: /orders, /orders/{id}
```

## 🗄️ Database Relationships

```
User
├── hasMany(Order)
├── hasMany(CartItem)
└── hasMany(PasswordReset)

Category
├── hasMany(Product)
└── id: primary key

Product
├── belongsTo(Category)
├── hasMany(OrderItem)
├── hasMany(CartItem)
└── id: primary key

CartItem
├── belongsTo(User)
├── belongsTo(Product)
└── id: primary key

Order
├── belongsTo(User)
├── hasMany(OrderItem)
└── id: primary key

OrderItem
├── belongsTo(Order)
├── belongsTo(Product)
└── id: primary key
```

## 📊 Data Flow for Shopping

```
1. BROWSE & SEARCH
   User Input (Search) 
   → ProductSearch.php (Livewire)
   → Product::where(...) query
   → results displayed live

2. ADD TO CART
   ProductCard button click
   → addToCart() method
   → CartItem::create()
   → database insert
   → UI updates via Livewire

3. VIEW CART
   User navigates to /cart
   → CartController@index
   → ShoppingCart.php component loads
   → CartItem::with('product')->get()
   → Calculate totals
   → Display in shopping-cart.blade.php

4. CHECKOUT
   User submits form
   → CheckoutForm->submit()
   → Validation (real-time via Livewire)
   → Stripe::Token::create()
   → Charge::create() (process payment)
   → Order::create()
   → OrderItem::create() (for each item)
   → CartItem::delete() (clear cart)
   → Success response

5. VIEW ORDERS
   User navigates to /orders
   → OrderController@index
   → Order::where('user_id', Auth::id())
   → Display order history
```

## 🔐 Security Features

```
✅ CSRF Protection
   - {{ csrf_field() }} in forms
   - Middleware: VerifyCsrfToken

✅ Authentication
   - Laravel Breeze (Eloquent)
   - Password hashing (bcrypt)
   - Session-based auth

✅ Authorization
   - Protected routes with @auth
   - OrderController checks user ownership
   - CartItem scoped to user

✅ Input Validation
   - Livewire validation (@error directives)
   - FormRequest validation (when needed)
   - Stripe SDK handles card validation

✅ Database Security
   - Foreign key constraints
   - Parameterized queries (Eloquent)
   - No SQL injection possible
```

## 🚀 Performance Optimizations

```
✅ Livewire Features
   - Lazy loading components
   - wire:model.live for search
   - Debouncing on large datasets (can be added)

✅ Database
   - Eager loading with ->with()
   - Proper indexing on foreign keys
   - Pagination on product listing

✅ Frontend
   - Bootstrap 5 (lightweight CSS)
   - Minimal JavaScript
   - Alpine.js ready (from Breeze)

✅ Caching (Can be implemented)
   - Query caching
   - View caching
   - Config caching (production)
```

---

This system is built with modern Laravel 12 patterns and best practices!
