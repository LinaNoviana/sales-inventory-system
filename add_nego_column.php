<?php
/**
 * Run this file via browser: http://localhost/skripsi_web/add_nego_column.php
 * This adds the customer_id column to the notifications table
 * for the business nego email notification feature.
 */

$host = 'localhost';
$dbname = 'archipelago_web';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$dbname;charset=utf8", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Check if column already exists
    $stmt = $pdo->query("SHOW COLUMNS FROM notifications LIKE 'customer_id'");
    if ($stmt->rowCount() > 0) {
        echo "<p style='color:orange;'>✅ Column <strong>customer_id</strong> already exists in the notifications table. No changes needed.</p>";
    } else {
        $pdo->exec("ALTER TABLE notifications ADD COLUMN customer_id VARCHAR(10) NULL AFTER product_id");
        echo "<p style='color:green;'>✅ Successfully added <strong>customer_id</strong> column to notifications table.</p>";
    }

    echo "<p>Done! You can now delete this file.</p>";
} catch (PDOException $e) {
    echo "<p style='color:red;'>❌ Error: " . htmlspecialchars($e->getMessage()) . "</p>";
}
