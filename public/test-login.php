<?php
require __DIR__.'/../vendor/autoload.php';
$app = require_once __DIR__.'/../bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$email = 'lnoviana4114@gmail.com';
$password = 'password';

$admin = \App\Models\User::where('role', 'admin')->where('email', $email)->first();
if (!$admin) {
    echo "Admin not found with email and role combo!";
} else {
    echo "Admin found. Checking password...<br>";
    if (\Illuminate\Support\Facades\Hash::check($password, $admin->password)) {
        echo "Password MATCHES! Login SHOULD work.";
    } else {
        echo "Password DOES NOT MATCH!";
    }
}
