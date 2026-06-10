<?php
$host = '127.0.0.1';
$db   = 'archipelago_web';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    
    // Output current columns for sanity
    $stmt = $pdo->query("SHOW COLUMNS FROM users");
    $cols = $stmt->fetchAll(PDO::FETCH_ASSOC);
    $columnNames = array_column($cols, 'Field');
    
    if (!in_array('sales_id', $columnNames)) {
        $pdo->exec("ALTER TABLE users ADD COLUMN sales_id BIGINT UNSIGNED NULL AFTER id");
        // Also setup foreign key relationship if sales user exists
        $pdo->exec("ALTER TABLE users ADD CONSTRAINT fk_sales_id FOREIGN KEY (sales_id) REFERENCES users(id) ON DELETE SET NULL");
        echo "Successfully added sales_id! \n";
    }
    
    if (!in_array('country', $columnNames)) {
        $pdo->exec("ALTER TABLE users ADD COLUMN country VARCHAR(255) NULL AFTER address");
        echo "Successfully added country! \n";
    }
    
    if (!in_array('city', $columnNames)) {
        $pdo->exec("ALTER TABLE users ADD COLUMN city VARCHAR(255) NULL AFTER country");
        echo "Successfully added city! \n";
    }
    
    echo "Done migrating Users table.";

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
