<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\OrderItem;
use App\Models\Product;

// Fix existing order items that don't have variant+size in product_name
foreach (OrderItem::all() as $item) {
    $product = Product::find($item->product_id);
    if (!$product) continue;

    // Check if product_name already has variant info
    $hasVariant = str_contains($item->product_name, ' - ');
    if ($hasVariant) {
        echo "Skipping (already has variant): {$item->product_name}\n";
        continue;
    }

    // Match size by price
    $variantPrices = is_array($product->product_variant_prices) ? $product->product_variant_prices : [];
    $matchedSize = null;
    foreach ($variantPrices as $size => $price) {
        if ((float)$price == (float)$item->order_items_price) {
            $matchedSize = $size;
            break;
        }
    }

    if ($matchedSize) {
        $newName = $product->product_name . ' - ' . $product->product_variant . ' - ' . $matchedSize;
    } else {
        $newName = $product->product_name . ' - ' . $product->product_variant;
    }

    echo "Updating '{$item->product_name}' -> '{$newName}'\n";
    $item->product_name = $newName;
    $item->save();
}

echo "\nDone!\n";
