<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$order = \App\Models\Order::first();
if ($order) {
    echo "Current Logs Count: " . \App\Models\ActivityLog::count() . "\n";
    
    // Simulate update
    $order->fill(['status' => 'processing']);
    $order->item_changes = ["Test change"];
    $order->updated_at = now();
    $order->save();
    
    echo "Logs Count After Save: " . \App\Models\ActivityLog::count() . "\n";
    $latest = \App\Models\ActivityLog::latest()->first();
    if ($latest) {
        echo "Latest Log Action: " . $latest->action_type . " / Model: " . $latest->model_type . "\n";
        echo "Description: " . $latest->description . "\n";
    }
}
