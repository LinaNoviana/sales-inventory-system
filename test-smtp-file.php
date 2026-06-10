<?php
$host = 'smtp.gmail.com';
$port = 465;

file_put_contents('email-result.txt', "Starting SMTP connection test...\n");

$connection = @fsockopen($host, $port, $errno, $errstr, 5);

if (is_resource($connection)) {
    file_put_contents('email-result.txt', "SUCCESS: Connected to $host on port $port.\n", FILE_APPEND);
    fclose($connection);
} else {
    file_put_contents('email-result.txt', "FAILED: Could not connect to $host on port $port. Error $errno: $errstr\n", FILE_APPEND);
}

// Test OpenSSL
$openssl_loaded = extension_loaded('openssl') ? 'Yes' : 'No';
file_put_contents('email-result.txt', "OpenSSL Loaded: $openssl_loaded\n", FILE_APPEND);

echo "Test finished.\n";
