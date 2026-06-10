<?php
$host = 'smtp.gmail.com';
$ports = [465, 587];

echo "Starting SMTP connection test...\n";

foreach ($ports as $port) {
    echo "Testing connection to $host on port $port...\n";
    $connection = @fsockopen($host, $port, $errno, $errstr, 5);
    
    if (is_resource($connection)) {
        echo "SUCCESS: Connected to $host on port $port.\n";
        fclose($connection);
    } else {
        echo "FAILED: Could not connect to $host on port $port. Error $errno: $errstr\n";
    }
}
echo "Test finished.\n";
