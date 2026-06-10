<?php
require __DIR__.'/vendor/autoload.php';
$app = require_once __DIR__.'/bootstrap/app.php';
$kernel = $app->make(Illuminate\Contracts\Console\Kernel::class);
$kernel->bootstrap();

$admin = \App\Models\Employee::where('employee_email', 'lnoviana4114@gmail.com')->first();
if (!$admin) {
    echo "Admin not found by email! Searching by role...\n";
    $admin = \App\Models\Employee::where('employee_role', 'admin')->first();
    if (!$admin) {
        echo "No admin role either! Creating new admin user...\n";
        $admin = new \App\Models\Employee();
        $admin->employee_email = 'lnoviana4114@gmail.com';
        $admin->employee_name = 'Lina Noviana';
    }
}

echo "Current role was: " . $admin->employee_role . "\n";
echo "Current email was: " . $admin->employee_email . "\n";

$admin->employee_password = \Illuminate\Support\Facades\Hash::make('password');
$admin->employee_role = 'admin'; // FORCE ADMIN ROLE
$admin->save();

echo "Success! Admin role and password enforced.\n";
