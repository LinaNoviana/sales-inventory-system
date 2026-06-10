<?php
// One-time DB setup script - run via: php run_db_setup.php

$pdo = new PDO('mysql:host=127.0.0.1;dbname=archipelago_web', 'root', '');
$pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

// Add approval_status column if not exists
try {
    $pdo->exec("ALTER TABLE orders ADD COLUMN approval_status ENUM('pending_approval','approved','rejected') NOT NULL DEFAULT 'approved'");
    echo "approval_status column added.\n";
} catch (\Exception $e) {
    echo "approval_status note: " . $e->getMessage() . "\n";
}

// Create notifications table if not exists
try {
    $pdo->exec("CREATE TABLE IF NOT EXISTS notifications (
        id BIGINT UNSIGNED NOT NULL AUTO_INCREMENT PRIMARY KEY,
        user_id BIGINT UNSIGNED NOT NULL,
        type VARCHAR(255) NOT NULL,
        order_id BIGINT UNSIGNED NULL,
        product_id VARCHAR(5) NULL,
        message TEXT NOT NULL,
        read_at TIMESTAMP NULL,
        created_at TIMESTAMP NULL,
        updated_at TIMESTAMP NULL,
        INDEX idx_user_id (user_id),
        INDEX idx_order_id (order_id),
        INDEX idx_product_id (product_id)
    )");
    echo "notifications table created.\n";
} catch (\Exception $e) {
    echo "notifications note: " . $e->getMessage() . "\n";
}

echo "Done!\n";
