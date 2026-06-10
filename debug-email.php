<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

try {
    \Illuminate\Support\Facades\Mail::raw('Test email to check connection', function($msg) {
        $msg->to('lnoviana4114@gmail.com')->subject('Diagnostic Test');
    });
    echo "Success: Email sent without errors.\n";
} catch (\Exception $e) {
    echo "Failed: " . $e->getMessage() . "\n";
}
