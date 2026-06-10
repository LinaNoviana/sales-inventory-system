<?php
require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Payment;
use App\Models\Order;

echo "Cleaning up orphaned payments...\n";

$payments = Payment::all();
foreach ($payments as $p) {
    $orderExists = Order::where('payment_id', $p->payment_id)->exists() || Order::where('order_id', $p->payment_id)->exists();
    if (!$orderExists) {
        echo "Deleting orphaned payment: {$p->payment_id}\n";
        $p->delete();
    }
}

echo "\nDone!\n";
