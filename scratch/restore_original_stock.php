<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ProductBatch;
use App\Models\Product;

echo "Restoring stock to original state...\n";

// 1. Restore WB001 Batch ST001
$st001 = ProductBatch::find('ST001');
if ($st001) {
    echo "Restoring ST001 (Whole Bean) to 100kg\n";
    $st001->product_batch_stock_in = 100000;
    $st001->product_batch_stock_remaining = 100000;
    $st001->product_batch_expired_date = '2026-09-01';
    $st001->save();
}

// 2. Restore GR001 Batch ST002
$st002 = ProductBatch::find('ST002');
if ($st002) {
    echo "Restoring ST002 (Ground) to 100kg\n";
    $st002->product_batch_stock_in = 100000;
    $st002->product_batch_stock_remaining = 100000;
    $st002->product_batch_expired_date = '2026-09-01';
    $st002->save();
}

// 3. Recreate/Restore GR001 Batch ST003
$st003 = ProductBatch::find('ST003');
if (!$st003) {
    echo "Recreating ST003 (Ground) with 10kg\n";
    ProductBatch::create([
        'product_batch_id' => 'ST003',
        'product_id' => 'GR001',
        'product_name' => 'Grade 1 | Sumatra Robusta Premium',
        'product_batch_stock_in' => 10000,
        'product_batch_stock_remaining' => 10000,
        'product_batch_expired_date' => '2026-07-01',
    ]);
} else {
    echo "Restoring ST003 (Ground) to 10kg\n";
    $st003->product_batch_stock_in = 10000;
    $st003->product_batch_stock_remaining = 10000;
    $st003->product_batch_expired_date = '2026-07-01';
    $st003->save();
}

echo "\nSyncing product totals...\n";
foreach (Product::all() as $p) {
    $p->syncStockFromBatches();
    echo "Product {$p->product_id} total stock: " . ($p->product_total_stock / 1000) . " kg\n";
}
