<?php
// Direct PDO connection to avoid Laravel bootstrap issues
$host = '127.0.0.1';
$db   = 'archipelago_web';
$user = 'root';
$pass = '';
$charset = 'utf8mb4';

$dsn = "mysql:host=$host;dbname=$db;charset=$charset";
try {
    $pdo = new PDO($dsn, $user, $pass, [PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION]);
    
    $stmt = $pdo->query("SELECT id, name, email, role, phone, photo FROM users");
    $users = $stmt->fetchAll(PDO::FETCH_ASSOC);
    echo "<pre>" . print_r($users, true) . "</pre>";
    
    if (!empty($users)) {
        // Find the admin or first user
        $admin = null;
        foreach ($users as $u) {
            if ($u['role'] === 'admin') { $admin = $u; break; }
        }
        if (!$admin) {
            // Take the first user and make them admin
            $admin = $users[0];
            $newHash = password_hash('password', PASSWORD_BCRYPT);
            $pdo->prepare("UPDATE users SET role='admin', phone='08517516114', password=? WHERE id=?")->execute([$newHash, $admin['id']]);
            echo "<br>UPDATED user id=".$admin['id']." to admin role with default phone.";
        } else {
            // Update the found admin's phone if empty
            if (empty($admin['phone'])) {
                $pdo->prepare("UPDATE users SET phone='08517516114' WHERE id=?")->execute([$admin['id']]);
                echo "<br>Set default phone for admin id=".$admin['id'];
            }
            echo "<br>Admin found: " . $admin['email'] . " | phone: " . $admin['phone'];
        }
    }
} catch (PDOException $e) {
    echo "Connection error: " . $e->getMessage();
}
