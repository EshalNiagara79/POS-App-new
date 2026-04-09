<?php

namespace Database\Seeders;

use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;
use Illuminate\Support\Str;
use App\Models\Product;
use App\Models\Category;

class ProductSeeder extends Seeder
{
    use WithoutModelEvents;

    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            // Electronics
            [
                'category_id' => 1,
                'name' => 'Wireless Bluetooth Headphones',
                'sku' => 'WBH-001',
                'slug' => 'wireless-bluetooth-headphones',
                'description' => 'High-quality wireless headphones with noise cancellation',
                'price' => 299.99,
                'cost' => 150.00,
                'stock' => 50,
                'reorder_level' => 10,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'USB-C Cable',
                'sku' => 'USC-001',
                'slug' => 'usb-c-cable',
                'description' => 'Fast charging USB-C cable',
                'price' => 19.99,
                'cost' => 8.00,
                'stock' => 200,
                'reorder_level' => 50,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => 1,
                'name' => 'Smartphone Stand',
                'sku' => 'SMS-001',
                'slug' => 'smartphone-stand',
                'description' => 'Adjustable smartphone stand',
                'price' => 29.99,
                'cost' => 12.00,
                'stock' => 100,
                'reorder_level' => 20,
                'image' => null,
                'is_active' => true,
            ],
            // Clothing
            [
                'category_id' => 2,
                'name' => 'Cotton T-Shirt',
                'sku' => 'CTS-001',
                'slug' => 'cotton-t-shirt',
                'description' => 'Comfortable 100% cotton t-shirt',
                'price' => 24.99,
                'cost' => 10.00,
                'stock' => 150,
                'reorder_level' => 30,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Denim Jeans',
                'sku' => 'DNM-001',
                'slug' => 'denim-jeans',
                'description' => 'Classic blue denim jeans',
                'price' => 59.99,
                'cost' => 25.00,
                'stock' => 80,
                'reorder_level' => 15,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => 2,
                'name' => 'Sports Jacket',
                'sku' => 'SJK-001',
                'slug' => 'sports-jacket',
                'description' => 'Lightweight sports jacket',
                'price' => 89.99,
                'cost' => 40.00,
                'stock' => 40,
                'reorder_level' => 8,
                'image' => null,
                'is_active' => true,
            ],
            // Home & Garden
            [
                'category_id' => 3,
                'name' => 'LED Desk Lamp',
                'sku' => 'LDL-001',
                'slug' => 'led-desk-lamp',
                'description' => 'Energy-efficient LED desk lamp',
                'price' => 44.99,
                'cost' => 20.00,
                'stock' => 60,
                'reorder_level' => 12,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Coffee Maker',
                'sku' => 'CFM-001',
                'slug' => 'coffee-maker',
                'description' => 'Automatic coffee maker machine',
                'price' => 79.99,
                'cost' => 35.00,
                'stock' => 30,
                'reorder_level' => 6,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => 3,
                'name' => 'Plant Pot',
                'sku' => 'PPT-001',
                'slug' => 'plant-pot',
                'description' => 'Ceramic plant pot',
                'price' => 34.99,
                'cost' => 15.00,
                'stock' => 120,
                'reorder_level' => 25,
                'image' => null,
                'is_active' => true,
            ],
            // Sports & Outdoors
            [
                'category_id' => 4,
                'name' => 'Running Shoes',
                'sku' => 'RNS-001',
                'slug' => 'running-shoes',
                'description' => 'Professional running shoes',
                'price' => 129.99,
                'cost' => 60.00,
                'stock' => 45,
                'reorder_level' => 10,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Yoga Mat',
                'sku' => 'YGM-001',
                'slug' => 'yoga-mat',
                'description' => 'Non-slip yoga mat',
                'price' => 39.99,
                'cost' => 18.00,
                'stock' => 70,
                'reorder_level' => 15,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => 4,
                'name' => 'Camping Tent',
                'sku' => 'CMP-001',
                'slug' => 'camping-tent',
                'description' => 'Waterproof 2-person camping tent',
                'price' => 149.99,
                'cost' => 70.00,
                'stock' => 20,
                'reorder_level' => 5,
                'image' => null,
                'is_active' => true,
            ],
            // Books & Media
            [
                'category_id' => 5,
                'name' => 'Programming Book',
                'sku' => 'PRB-001',
                'slug' => 'programming-book',
                'description' => 'Advanced PHP programming guide',
                'price' => 49.99,
                'cost' => 20.00,
                'stock' => 50,
                'reorder_level' => 10,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => 5,
                'name' => 'Fiction Novel',
                'sku' => 'FCN-001',
                'slug' => 'fiction-novel',
                'description' => 'Best-selling fiction novel',
                'price' => 19.99,
                'cost' => 8.00,
                'stock' => 100,
                'reorder_level' => 20,
                'image' => null,
                'is_active' => true,
            ],
            // Food & Beverage
            [
                'category_id' => 6,
                'name' => 'Organic Coffee Beans',
                'sku' => 'ORG-001',
                'slug' => 'organic-coffee-beans',
                'description' => 'Premium organic coffee beans 500g',
                'price' => 14.99,
                'cost' => 5.00,
                'stock' => 150,
                'reorder_level' => 30,
                'image' => null,
                'is_active' => true,
            ],
            [
                'category_id' => 6,
                'name' => 'Green Tea',
                'sku' => 'GRT-001',
                'slug' => 'green-tea',
                'description' => 'Premium green tea 200g',
                'price' => 12.99,
                'cost' => 4.00,
                'stock' => 120,
                'reorder_level' => 25,
                'image' => null,
                'is_active' => true,
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
