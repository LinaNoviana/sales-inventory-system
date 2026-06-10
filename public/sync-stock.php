<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);
$response = $kernel->handle(
    $request = Illuminate\Http\Request::capture()
);

$products = \App\Models\Product::all();
$updatedCount = 0;
foreach ($products as $product) {
    $totalQty = (int) \App\Models\ProductBatch::where('product_id', $product->id)
        ->where(function($query) {
            $query->whereNull('expired_date')
                  ->orWhere('expired_date', '>', now()->addDays(7)->startOfDay());
        })
        ->sum('stock_remaining');
        
    $product->qty = $totalQty;

    if ($totalQty <= 0) {
        $product->stock_status = 'Out of stock';
    } elseif ($totalQty < 20) {
        $product->stock_status = 'Low Stock';
    } else {
        $product->stock_status = 'In Stock';
    }

    $product->save();
    $updatedCount++;
}

echo "Successfully synced stock for {$updatedCount} products!\n";
