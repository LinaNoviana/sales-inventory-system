<?php
// Put this in public to run composer via browser
$output = shell_exec('cd c:\xampp\htdocs\skripsi_web && composer require barryvdh/laravel-dompdf 2>&1');
echo "<pre>$output</pre>";
?>
