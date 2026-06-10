<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\ProductVariant;

$submittedName = 'Grade 1 | Sumatra Robusta Premium - Ground - 10kg';
$productId = 'GR001';

$extractedSize = null;
if (preg_match('/-\s*([0-9.]+)(kg|gr|g)$/i', $submittedName, $matches)) {
    $extractedSize = $matches[1] . strtolower($matches[2]);
}

$variant = ProductVariant::where('product_id', $productId)
    ->where('product_variant_size', $extractedSize)
    ->first();

echo "Extracted Size: " . $extractedSize . "\n";
echo "Variant found: " . ($variant ? $variant->product_variant_id : 'null') . "\n";
