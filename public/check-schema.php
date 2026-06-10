<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    $columns = \Illuminate\Support\Facades\DB::select("SHOW COLUMNS FROM users");
    echo "Columns in 'users' table according to Laravel:\n";
    foreach ($columns as $col) {
        echo "- " . $col->Field . "\n";
    }
    
    echo "\nCurrent Database Connection Info:\n";
    echo "Host: " . env('DB_HOST') . "\n";
    echo "Port: " . env('DB_PORT') . "\n";
    echo "Database: " . env('DB_DATABASE') . "\n";
    
} catch (\Exception $e) {
    echo "Error: " . $e->getMessage();
}
