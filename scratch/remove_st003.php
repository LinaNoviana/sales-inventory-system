<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ProductBatch;
use App\Models\Product;

// Hapus batch ST003 yang tidak seharusnya ada
$st003 = ProductBatch::find('ST003');
if ($st003) {
    $st003->delete();
    echo "Batch ST003 deleted.\n";
} else {
    echo "ST003 not found.\n";
}

// Sync ulang total stok produk
foreach (Product::all() as $p) {
    $p->syncStockFromBatches();
    echo "Product {$p->product_id} total stock: " . ($p->product_total_stock / 1000) . " kg\n";
}

echo "\nDone!\n";
