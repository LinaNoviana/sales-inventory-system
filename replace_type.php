<?php
$files = [
    'app/Providers/AppServiceProvider.php',
    'app/Models/Customer.php',
    'app/Http/Controllers/OrderController.php',
    'app/Http/Controllers/CustomerAuthController.php',
    'app/Http/Controllers/AdminController.php',
    'resources/views/sales/orders/history.blade.php',
    'resources/views/sales/customers/create.blade.php'
];

foreach ($files as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        // Replace method calls or properties
        $content = str_replace('customer_type', 'type', $content);
        // Special case: $model->isBusiness() -> wait, no we want to convert 'customer_type' literal to 'type'
        file_put_contents($file, $content);
        echo "Updated $file\n";
    }
}
