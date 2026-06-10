<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

use App\Models\ProductBatch;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

try {
    DB::transaction(function () {
        // 1. Reset all batches: remaining = stock_in
        $batches = ProductBatch::all();
        foreach ($batches as $batch) {
            $batch->product_batch_stock_remaining = $batch->product_batch_stock_in;
            $batch->save();
        }
        echo "Successfully reset " . count($batches) . " batches.\n";

        // 2. Sync product total stock
        $products = Product::all();
        foreach ($products as $product) {
            $product->syncStockFromBatches();
        }
        echo "Successfully synced " . count($products) . " products.\n";
    });
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
