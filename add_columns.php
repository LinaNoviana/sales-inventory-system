<?php

require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Schema;

try {
    $added = [];
    if (!Schema::hasColumn('orders', 'sender_bank')) {
        DB::statement("ALTER TABLE orders ADD COLUMN sender_bank VARCHAR(100) NULL AFTER payment_method");
        $added[] = 'sender_bank';
    }
    if (!Schema::hasColumn('orders', 'sender_name')) {
        DB::statement("ALTER TABLE orders ADD COLUMN sender_name VARCHAR(255) NULL AFTER sender_bank");
        $added[] = 'sender_name';
    }
    if (!Schema::hasColumn('orders', 'payment_proof')) {
        DB::statement("ALTER TABLE orders ADD COLUMN payment_proof VARCHAR(255) NULL AFTER sender_name");
        $added[] = 'payment_proof';
    }

    if (count($added) > 0) {
        echo "Successfully added columns: " . implode(', ', $added) . "\n";
    } else {
        echo "Columns already exist!\n";
    }
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
