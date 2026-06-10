<?php

namespace Database\Seeders;

use App\Models\Product;
use App\Models\Order;
use App\Models\OrderItem;
use Illuminate\Database\Seeder;
use Illuminate\Support\Facades\Hash;

class DatabaseSeeder extends Seeder
{
    /**
     * Seed the application's database.
     */
    public function run(): void
    {
        // Create admin user
        \App\Models\Employee::create([
            'employee_name' => 'Admin User',
            'employee_email' => 'lnoviana4114@gmail.com',
            'employee_password' => Hash::make('password'),
            'employee_role' => 'admin',
        ]);

        // Create sample products
        $products = [
            [
                'product_code' => 'COF001',
                'name' => 'Arabica Premium',
                'variant' => 'Whole Bean',
                'category' => 'Arabica',
                'price' => 150000,
                'qty' => 50,
                'sale' => 0,
                'stock_status' => 'In Stock',
                'img' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?q=80&w=100'
            ],
            [
                'product_code' => 'COF002',
                'name' => 'Robusta Classic',
                'variant' => 'Ground',
                'category' => 'Robusta',
                'price' => 120000,
                'qty' => 30,
                'sale' => 10,
                'stock_status' => 'In Stock',
                'img' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?q=80&w=100'
            ],
            [
                'product_code' => 'COF003',
                'name' => 'Blend Special',
                'variant' => 'Whole Bean',
                'category' => 'Blend',
                'price' => 180000,
                'qty' => 15,
                'sale' => 0,
                'stock_status' => 'Low Stock',
                'img' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?q=80&w=100'
            ],
            [
                'product_code' => 'COF004',
                'name' => 'Espresso Beans',
                'variant' => 'Whole Bean',
                'category' => 'Espresso',
                'price' => 200000,
                'qty' => 0,
                'sale' => 5,
                'stock_status' => 'Out of stock',
                'img' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?q=80&w=100'
            ],
            [
                'product_code' => 'COF005',
                'name' => 'Decaf Delight',
                'variant' => 'Ground',
                'category' => 'Decaf',
                'price' => 140000,
                'qty' => 25,
                'sale' => 0,
                'stock_status' => 'In Stock',
                'img' => 'https://images.unsplash.com/photo-1559056199-641a0ac8b55e?q=80&w=100'
            ],
        ];

        foreach ($products as $product) {
            Product::create($product);
        }

        // Create sample orders
        for ($i = 1; $i <= 20; $i++) {
            $orderDate = now()->subDays(rand(1, 90));
            $isPaid = rand(0, 1) == 1;
            
            $order = Order::create([
                'order_id' => 'ORD-' . str_pad($i, 5, '0', STR_PAD_LEFT),
                'customer_id' => 'UPS' . str_pad($i, 5, '0', STR_PAD_LEFT), // Dummy ID
                'status' => $isPaid ? (rand(0, 1) == 1 ? 'delivered' : 'processing') : 'pending',
                'payment_status' => $isPaid ? 'paid' : 'unpaid',
                'payment_method' => $isPaid ? (rand(0, 1) == 1 ? 'transfer' : 'cash') : null,
                'subtotal' => 0,
                'tax' => 0,
                'total' => 0,
                'notes' => 'Order notes ' . $i,
                'created_at' => $orderDate,
                'updated_at' => $orderDate,
            ]);

            // Add order items
            $productIds = Product::inRandomOrder()->limit(rand(1, 3))->pluck('id');
            $subtotal = 0;
            
            foreach ($productIds as $productId) {
                $product = Product::find($productId);
                $quantity = rand(1, 5);
                $itemSubtotal = $product->price * $quantity;
                $subtotal += $itemSubtotal;
                
                OrderItem::create([
                    'order_id' => $order->order_id,
                    'product_id' => $productId,
                    'quantity' => $quantity,
                    'price' => $product->price,
                    'subtotal' => $itemSubtotal,
                    'created_at' => $orderDate,
                    'updated_at' => $orderDate,
                ]);
            }
            
            $tax = $subtotal * 0.11; // 11% tax
            $total = $subtotal + $tax;
            
            $order->update([
                'subtotal' => $subtotal,
                'tax' => $tax,
                'total' => $total,
            ]);
        }
    }
}
