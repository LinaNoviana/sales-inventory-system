<?php
require __DIR__ . '/vendor/autoload.php';
$app = require_once __DIR__ . '/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Http\Kernel::class);

$variantCount = App\Models\ProductVariant::count();
echo "Total product_variants rows: {$variantCount}\n\n";

$products = App\Models\Product::with('variants')->get();
echo "Total products: " . $products->count() . "\n\n";

foreach ($products->take(3) as $p) {
    echo "Product: {$p->product_id} - {$p->product_name}\n";
    echo "  variant (accessor): " . ($p->variant ?? 'NULL') . "\n";
    echo "  variant_prices (accessor): " . json_encode($p->variant_prices) . "\n";
    echo "  variants relation (" . $p->variants->count() . " rows):\n";
    foreach ($p->variants as $v) {
        echo "    [{$v->product_variant_id}] type={$v->product_variant_type} size={$v->product_variant_size} price={$v->product_variant_prices}\n";
    }
    echo "\n";
}
