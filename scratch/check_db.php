<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Order;

echo "--- ORDERS ---\n";
foreach (Order::all() as $o) {
    echo "ID: {$o->order_id} | status: {$o->status} | pendingCount: " . Order::where('order_status', 'pending')->count() . "\n";
}
