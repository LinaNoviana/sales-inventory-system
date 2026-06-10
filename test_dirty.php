<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$order = \App\Models\Order::first();
if ($order) {
    echo "Prior subtotal: " . $order->subtotal . "\n";
    $order->subtotal = $order->subtotal + 1;
    $order->save();
    echo "Is Dirty after save: " . json_encode($order->getDirty()) . "\n";
    echo "Changes: " . json_encode($order->getChanges()) . "\n";
} else {
    echo "No orders found.";
}
