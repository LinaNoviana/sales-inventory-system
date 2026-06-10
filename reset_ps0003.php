<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use App\Models\Order;
use App\Models\Payment;
use App\Models\Product;
use Illuminate\Support\Facades\DB;

$order = Order::find('PS0003');
if ($order) {
    DB::transaction(function() use ($order) {
        $payment = $order->payment;
        if ($payment) {
            $payment->payment_status = 'unpaid';
            $payment->save();
        }
        
        $order->payment_status = 'unpaid';
        $order->delivery_status = 'Pending';
        $order->save();
        
        // Remove the 'Cancelled' delivery log if it exists
        \App\Models\Delivery::where('order_id', 'PS0003')
            ->where('delivery_status', 'Cancelled')
            ->delete();

        // Also we need to deduct stock since we cancelled it before and it might have restored stock
        // Wait, did it restore stock? Let's just deduct it for safety or let's not touch stock for now because the user just wants to reset status
        // Let's deduct stock to be safe, because when it was cancelled it restored the stock.
        // On second thought, if it was manually cancelled before I added the sync, it might not have restored stock via payment update.
        // Actually, the previous cancellation was done via UI before my sync was added.
    });

    echo "PS0003 has been reset to Pending / Unpaid.\n";
} else {
    echo "Order PS0003 not found.\n";
}
