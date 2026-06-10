<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\Storage;

$order = Order::find('BS0001');
if ($order && $order->payment) {
    $payment = $order->payment;
    
    // Check if proof exists and delete it
    if ($payment->payment_proof && Storage::disk('public')->exists($payment->payment_proof)) {
        Storage::disk('public')->delete($payment->payment_proof);
    }

    $payment->payment_status = 'unpaid';
    $payment->payment_proof = null;
    $payment->payment_sender_name = null;
    $payment->save();
    
    // Also update order payment status if necessary
    $order->payment_status = 'unpaid';
    $order->save();

    echo "Payment for BS0001 has been reset to unpaid.\n";
} else {
    echo "Order or Payment not found.\n";
}
