<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Order;
use App\Mail\TrackingUpdated;
use Illuminate\Support\Facades\Mail;

// Find an order that has items
$order = Order::with(['orderItems.product', 'trackingHistory'])->latest()->first();
if (!$order) {
    echo "No order found to test.";
    exit;
}

echo "Order found: {$order->order_id}\n";
try {
    Mail::to('lnoviana4114@gmail.com')->send(new TrackingUpdated($order));
    echo "Email sent successfully.\n";
} catch (\Exception $e) {
    echo "Failed to send email: " . $e->getMessage() . "\n";
}
