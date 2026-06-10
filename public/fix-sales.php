<?php
// Direct PDO connection to avoid Laravel bootstrap issues (same as admin fix)
$host = '127.0.0.1';
$db   = 'archipelago_web';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
    $pdo = new PDO($dsn, $user, $pass, [
        PDO::ATTR_ERRMODE            => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
        PDO::ATTR_EMULATE_PREPARES   => false,
    ]);

    // Check if sales exists
    $stmt = $pdo->prepare("SELECT id FROM users WHERE role = 'sales' OR email = 's31220021@student.ubm.ac.id' LIMIT 1");
    $stmt->execute();
    $sales = $stmt->fetch();

    $name = 'Robin Viery';
    $email = 's31220021@student.ubm.ac.id';
    $phone = '085183134117';
    $password = password_hash('password', PASSWORD_BCRYPT); // default password
    $now = date('Y-m-d H:i:s');

    if ($sales) {
        // Update existing
        $updateStmt = $pdo->prepare("UPDATE users SET name = ?, email = ?, phone = ?, role = 'sales', updated_at = ? WHERE id = ?");
        $updateStmt->execute([$name, $email, $phone, $now, $sales['id']]);
        echo "Successfully updated existing Sales user (ID: {$sales['id']})!";
    } else {
        // Insert new
        $insertStmt = $pdo->prepare("INSERT INTO users (name, email, phone, role, password, created_at, updated_at) VALUES (?, ?, ?, 'sales', ?, ?, ?)");
        $insertStmt->execute([$name, $email, $phone, $password, $now, $now]);
        echo "Successfully created new Sales user!";
    }

} catch (PDOException $e) {
    echo "Connection failed: " . $e->getMessage();
}
