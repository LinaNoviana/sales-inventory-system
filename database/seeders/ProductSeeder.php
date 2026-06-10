<?php

namespace Database\Seeders;

use App\Models\Product;
use Illuminate\Database\Console\Seeds\WithoutModelEvents;
use Illuminate\Database\Seeder;

class ProductSeeder extends Seeder
{
    /**
     * Run the database seeds.
     */
    public function run(): void
    {
        $products = [
            [
                'product_code' => '#7712309',
                'name' => 'Sumatra Mandeling G1',
                'variant' => 'Whole Bean',
                'category' => 'Arabica',
                'price' => 180000,
                'qty' => 0,
                'sale' => 20,
                'stock_status' => 'Out of stock',
                'img' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?q=80&w=100'
            ],
            [
                'product_code' => '#7712310',
                'name' => 'Aceh Gayo Special',
                'variant' => 'Ground Coffee',
                'category' => 'Arabica',
                'price' => 195000,
                'qty' => 2400,
                'sale' => 15,
                'stock_status' => 'In Stock',
                'img' => 'https://plus.unsplash.com/premium_photo-1675237626359-9943f2956f4d?q=80&w=100'
            ],
            [
                'product_code' => '#7712311',
                'name' => 'Toraja Kalosi',
                'variant' => 'Whole Bean',
                'category' => 'Arabica',
                'price' => 210000,
                'qty' => 20,
                'sale' => 0,
                'stock_status' => 'Low Stock',
                'img' => 'https://images.unsplash.com/photo-1584286595398-a59f21d313f5?q=80&w=100'
            ],
            [
                'product_code' => '#7712312',
                'name' => 'Java Preanger',
                'variant' => 'Ground Coffee',
                'category' => 'Arabica',
                'price' => 175000,
                'qty' => 1200,
                'sale' => 5,
                'stock_status' => 'In Stock',
                'img' => 'https://images.unsplash.com/photo-1511537632536-b7a575808d75?q=80&w=100'
            ],
            [
                'product_code' => '#7712313',
                'name' => 'Bali Kintamani',
                'variant' => 'Whole Bean',
                'category' => 'Arabica',
                'price' => 240000,
                'qty' => 5,
                'sale' => 2,
                'stock_status' => 'Low Stock',
                'img' => 'https://images.unsplash.com/photo-1621939514649-28b12e816a8d?q=80&w=100'
            ],
            [
                'product_code' => '#7712314',
                'name' => 'Flores Bajawa',
                'variant' => 'Whole Bean',
                'category' => 'Arabica',
                'price' => 185000,
                'qty' => 500,
                'sale' => 10,
                'stock_status' => 'In Stock',
                'img' => 'https://images.unsplash.com/photo-1497935586351-b67a49e012bf?q=80&w=100'
            ],
            [
                'product_code' => '#7712315',
                'name' => 'Papua Wamena',
                'variant' => 'Ground Coffee',
                'category' => 'Arabica',
                'price' => 220000,
                'qty' => 0,
                'sale' => 0,
                'stock_status' => 'Out of stock',
                'img' => 'https://images.unsplash.com/photo-1495474472287-4d71bcdd2085?q=80&w=100'
            ],
            [
                'product_code' => '#7712316',
                'name' => 'Robusta Lampung',
                'variant' => 'Whole Bean',
                'category' => 'Robusta',
                'price' => 120000,
                'qty' => 5000,
                'sale' => 25,
                'stock_status' => 'In Stock',
                'img' => 'https://images.unsplash.com/photo-1509042239860-f550ce710b93?q=80&w=100'
            ],
            [
                'product_code' => '#7712317',
                'name' => 'Luwak Wild',
                'variant' => 'Gift Box',
                'category' => 'Specialty',
                'price' => 550000,
                'qty' => 15,
                'sale' => 0,
                'stock_status' => 'Low Stock',
                'img' => 'https://images.unsplash.com/photo-1514432324607-a09d9b4aefdd?q=80&w=100'
            ],
            [
                'product_code' => '#7712318',
                'name' => 'House Blend Espresso',
                'variant' => 'Ground Coffee',
                'category' => 'Blend',
                'price' => 150000,
                'qty' => 800,
                'sale' => 50,
                'stock_status' => 'In Stock',
                'img' => 'https://images.unsplash.com/photo-1512568400610-62da28bc8a13?q=80&w=100'
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }
    }
}
