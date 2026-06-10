<?php
$files = glob('database/migrations/*.php');
foreach ($files as $file) {
    if (file_exists($file)) {
        $content = file_get_contents($file);
        $content = str_replace('customer_type', 'type', $content);
        file_put_contents($file, $content);
        echo "Updated $file\n";
    }
}
