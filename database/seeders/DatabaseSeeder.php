<?php

namespace Database\Seeders;

use App\Models\User;
use App\Models\Category;
use App\Models\Product;
use Illuminate\Support\Facades\Hash;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class DatabaseSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create test user
        if (!User::where('email', 'test@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Test User',
                'email' => 'test@example.com',
            ]);
        }

        // Create admin user for admin panel (email: admin@example.com / password)
        if (!User::where('email', 'admin@example.com')->exists()) {
            User::factory()->create([
                'name' => 'Admin User',
                'email' => 'admin@example.com',
                'password' => Hash::make('password'),
                'is_admin' => true,
            ]);
        }

        // Create categories
        $categories = [
            [
                'name' => 'Electronics',
                'slug' => 'electronics',
                'description' => 'Electronic devices and accessories',
            ],
            [
                'name' => 'Clothing',
                'slug' => 'clothing',
                'description' => 'Clothing and fashion items',
            ],
            [
                'name' => 'Books',
                'slug' => 'books',
                'description' => 'Books and reading materials',
            ],
            [
                'name' => 'Home & Garden',
                'slug' => 'home-garden',
                'description' => 'Home and garden products',
            ],
        ];

        foreach ($categories as $category) {
            Category::firstOrCreate(['slug' => $category['slug']], $category);
        }

        // Create sample products
        $products = [
            [
                'category_id' => 1,
                'name' => 'Wireless Headphones',
                'slug' => 'wireless-headphones',
                'description' => 'High quality wireless headphones with noise cancellation',
                'price' => 99.99,
                'stock' => 50,
            ],
            [
                'category_id' => 1,
                'name' => 'USB-C Cable',
                'slug' => 'usb-c-cable',
                'description' => 'Durable USB-C charging cable',
                'price' => 12.99,
                'stock' => 100,
            ],
            [
                'category_id' => 2,
                'name' => 'T-Shirt',
                'slug' => 't-shirt',
                'description' => 'Comfortable cotton t-shirt',
                'price' => 19.99,
                'stock' => 75,
            ],
            [
                'category_id' => 2,
                'name' => 'Jeans',
                'slug' => 'jeans',
                'description' => 'Classic denim jeans',
                'price' => 49.99,
                'stock' => 40,
            ],
            [
                'category_id' => 3,
                'name' => 'Programming in PHP',
                'slug' => 'programming-php',
                'description' => 'Learn PHP programming from basics to advanced',
                'price' => 29.99,
                'stock' => 30,
            ],
            [
                'category_id' => 3,
                'name' => 'Web Development Guide',
                'slug' => 'web-development-guide',
                'description' => 'Complete guide to modern web development',
                'price' => 34.99,
                'stock' => 25,
            ],
            [
                'category_id' => 4,
                'name' => 'Garden Tool Set',
                'slug' => 'garden-tool-set',
                'description' => 'Complete set of gardening tools',
                'price' => 44.99,
                'stock' => 20,
            ],
            [
                'category_id' => 4,
                'name' => 'Plant Pot',
                'slug' => 'plant-pot',
                'description' => 'Ceramic plant pot with drainage',
                'price' => 15.99,
                'stock' => 60,
            ],
        ];

        foreach ($products as $product) {
            Product::firstOrCreate(['slug' => $product['slug']], $product);
        }
    }
}
