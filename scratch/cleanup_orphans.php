<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\OrderItem;
use App\Models\Tracking;
use App\Models\BatchAllocation;
use App\Models\Order;

echo "Cleaning up other orphaned records...\n";

foreach (OrderItem::all() as $item) {
    if (!Order::where('order_id', $item->order_id)->exists()) {
        echo "Deleting orphaned OrderItem for Order: {$item->order_id}\n";
        $item->delete();
    }
}

foreach (Tracking::all() as $t) {
    if (!Order::where('order_id', $t->order_id)->exists()) {
        echo "Deleting orphaned Tracking for Order: {$t->order_id}\n";
        $t->delete();
    }
}

echo "\nDone!\n";
