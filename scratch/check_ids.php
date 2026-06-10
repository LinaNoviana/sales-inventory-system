<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Order;
use App\Models\Payment;

echo "--- ORDERS ---\n";
foreach (Order::all() as $o) {
    echo "OrderID: {$o->order_id} | PaymentID: {$o->payment_id}\n";
}

echo "\n--- PAYMENTS ---\n";
foreach (Payment::all() as $p) {
    echo "PaymentID: {$p->payment_id}\n";
}
