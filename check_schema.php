<?php
require __DIR__.'/vendor/autoload.php'; 
$app = require_once __DIR__.'/bootstrap/app.php'; 
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class); 
$kernel->bootstrap(); 

use Illuminate\Support\Facades\Schema;
use Illuminate\Support\Facades\DB;

$tables = DB::select('SHOW TABLES'); 
$dbName = 'Tables_in_' . env('DB_DATABASE', 'archipelago_web'); 
foreach ($tables as $table) { 
    $tableName = $table->$dbName; 
    if (Schema::hasColumn($tableName, 'user_id')) echo $tableName . ' has user_id' . PHP_EOL; 
    if (Schema::hasColumn($tableName, 'sales_id')) echo $tableName . ' has sales_id' . PHP_EOL; 
}
