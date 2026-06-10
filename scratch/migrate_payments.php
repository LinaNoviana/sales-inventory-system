<?php

use App\Models\Order;
use App\Models\Payment;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

require __DIR__ . '/../vendor/autoload.php';
$app = require_once __DIR__ . '/../bootstrap/app.php';
$app->make(Illuminate\Contracts\Console\Kernel::class)->bootstrap();

DB::transaction(function() {
    // 1. Populate order_id in payments table first (while payment_id is still the order_id)
    $payments = DB::table('payments')->get();
    foreach ($payments as $p) {
        // Assume current payment_id matches an order_id
        $order = DB::table('orders')->where('order_id', $p->payment_id)->first();
        if ($order) {
            DB::table('payments')->where('payment_id', $p->payment_id)->update(['order_id' => $order->order_id]);
        } else {
            // Fallback: if it doesn't match directly, try to find an order that has this payment_id
            $order2 = DB::table('orders')->where('payment_id', $p->payment_id)->first();
            if ($order2) {
                DB::table('payments')->where('payment_id', $p->payment_id)->update(['order_id' => $order2->order_id]);
            }
        }
    }

    // 2. Disable foreign key checks
    DB::statement('SET FOREIGN_KEY_CHECKS=0;');

    // 3. Reset and Reformat payment_id
    $payments = DB::table('payments')->orderBy('payment_created_at', 'asc')->get();
    $count = 1;
    foreach ($payments as $p) {
        $newId = 'PY' . str_pad($count, 4, '0', STR_PAD_LEFT);
        
        // Update order's payment_id link
        DB::table('orders')->where('payment_id', $p->payment_id)->update(['payment_id' => $newId]);
        
        // Update payment's own ID
        DB::table('payments')->where('payment_id', $p->payment_id)->update(['payment_id' => $newId]);
        
        $count++;
    }

    // 4. Enable foreign key checks
    DB::statement('SET FOREIGN_KEY_CHECKS=1;');
});

echo "Successfully updated existing payments to PYXXXX format and populated order_id column.\n";
