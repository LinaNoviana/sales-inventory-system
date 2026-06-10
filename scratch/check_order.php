<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Order;
use App\Models\OrderItem;
use App\Models\BatchAllocation;
use App\Models\ProductBatch;

$orderId = 'PS0002';
$order = Order::with('orderItems.batchAllocations')->find($orderId);

if (!$order) {
    echo "Order $orderId not found.\n";
    exit;
}

echo "Order Status: " . $order->order_status . "\n";
echo "Items count: " . $order->orderItems->count() . "\n";

foreach ($order->orderItems as $item) {
    echo "Item: " . $item->product_name . " (ID: " . $item->product_id . ") Qty: " . $item->order_items_quantity . "\n";
    echo "Allocations: " . $item->batchAllocations->count() . "\n";
    foreach ($item->batchAllocations as $alloc) {
        $batch = ProductBatch::find($alloc->product_batch_id);
        echo " - Batch ID: " . $alloc->product_batch_id . " Qty: " . $alloc->batch_allocation_quantity . " (Batch Remaining: " . ($batch ? $batch->product_batch_stock_remaining : 'N/A') . ")\n";
    }
}
