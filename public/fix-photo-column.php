<?php
$host = '127.0.0.1';
$db   = 'archipelago_web';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    
    // Check if photo column exists
    $stmt = $pdo->query("SHOW COLUMNS FROM users LIKE 'photo'");
    $photoExists = $stmt->fetch();
    
    if (!$photoExists) {
        // Add the photo column
        $pdo->exec("ALTER TABLE users ADD COLUMN photo VARCHAR(255) NULL AFTER phone");
        echo "Successfully added 'photo' column to users table.<br>";
    } else {
        echo "'photo' column already exists in users table!<br>";
    }
    
} catch (PDOException $e) {
    echo "DB Error: " . $e->getMessage();
}
