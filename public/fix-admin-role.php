<?php
$host = '127.0.0.1';
$db   = 'archipelago_web';
$user = 'root';
$pass = '';

try {
    $pdo = new PDO("mysql:host=$host;dbname=$db;charset=utf8mb4", $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    
    // Check if ANY user has role admin
    $stmt = $pdo->query("SELECT id, name, email, role, phone FROM users WHERE role = 'admin'");
    $admins = $stmt->fetchAll(PDO::FETCH_ASSOC);
    
    if (empty($admins)) {
        echo "NO ADMIN FOUND in DB. Forcing the user lnoviana4114@gmail.com to admin role.<br>";
        // Find lnoviana4114@gmail.com
        $stmt2 = $pdo->prepare("SELECT id FROM users WHERE email = ?");
        $stmt2->execute(['lnoviana4114@gmail.com']);
        $lina = $stmt2->fetch(PDO::FETCH_ASSOC);
        
        if ($lina) {
            $pdo->prepare("UPDATE users SET role='admin', phone='08517516114' WHERE id=?")->execute([$lina['id']]);
            echo "Success! Role updated to admin for lnoviana4114@gmail.com.<br>";
        } else {
            echo "CRITICAL: lnoviana4114@gmail.com NOT FOUND in users table either.<br>";
        }
    } else {
        echo "Admin IS found in DB:<br>";
        echo "<pre>" . print_r($admins, true) . "</pre>";
    }
} catch (PDOException $e) {
    echo "DB Error: " . $e->getMessage();
}
