<?php

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Product;
use Illuminate\Support\Facades\Cache;

// Clear the daily sync flag
Cache::forget('stock_synced_today');

// Force sync all products
$products = Product::all();
foreach ($products as $product) {
    $product->syncStockFromBatches();
    echo "Synced stock for: " . $product->product_name . " (" . $product->product_id . ")\n";
}

echo "\nDone! Expiry thresholds have been updated to 75 days (notif) and 7 days (auto-zero).\n";
