<?php
/**
 * Script to run the DB cleanup migrations manually using direct PDO connection.
 * Run: c:\xampp\php\php.exe run_cleanup_migrations.php
 */

// Load .env to get DB config
$env = parse_ini_file(__DIR__ . '/.env');

$host = $env['DB_HOST'] ?? '127.0.0.1';
$port = $env['DB_PORT'] ?? '3306';
$db   = $env['DB_DATABASE'] ?? 'archipelago_web';
$user = $env['DB_USERNAME'] ?? 'root';
$pass = $env['DB_PASSWORD'] ?? '';

try {
    $pdo = new PDO("mysql:host=$host;port=$port;dbname=$db;charset=utf8mb4", $user, $pass);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
    echo "[OK] Connected to database: $db\n\n";

    // -------------------------------------------------------
    // MIGRATION 1: Add rejection_reason to orders
    // -------------------------------------------------------
    $cols = $pdo->query("SHOW COLUMNS FROM `orders` LIKE 'rejection_reason'")->fetchAll();
    if (empty($cols)) {
        $pdo->exec("ALTER TABLE `orders` ADD COLUMN `rejection_reason` TEXT NULL AFTER `approval_status`");
        echo "[ADDED]   orders.rejection_reason (TEXT NULL after approval_status)\n";
    } else {
        echo "[SKIP]    orders.rejection_reason already exists\n";
    }

    // -------------------------------------------------------
    // MIGRATION 2a: Drop products.sale
    // -------------------------------------------------------
    $cols = $pdo->query("SHOW COLUMNS FROM `products` LIKE 'sale'")->fetchAll();
    if (!empty($cols)) {
        $pdo->exec("ALTER TABLE `products` DROP COLUMN `sale`");
        echo "[DROPPED] products.sale\n";
    } else {
        echo "[SKIP]    products.sale does not exist\n";
    }

    // -------------------------------------------------------
    // MIGRATION 2b: Drop users.email_verified_at
    // -------------------------------------------------------
    $cols = $pdo->query("SHOW COLUMNS FROM `users` LIKE 'email_verified_at'")->fetchAll();
    if (!empty($cols)) {
        $pdo->exec("ALTER TABLE `users` DROP COLUMN `email_verified_at`");
        echo "[DROPPED] users.email_verified_at\n";
    } else {
        echo "[SKIP]    users.email_verified_at does not exist\n";
    }

    // -------------------------------------------------------
    // Record migrations in the migrations table
    // -------------------------------------------------------
    $batch = $pdo->query("SELECT MAX(batch) FROM migrations")->fetchColumn();
    $batch = ((int)$batch) + 1;

    $check1 = $pdo->query("SELECT id FROM migrations WHERE migration = '2026_03_05_000001_add_rejection_reason_to_orders_table'")->fetch();
    if (!$check1) {
        $pdo->exec("INSERT INTO migrations (migration, batch) VALUES ('2026_03_05_000001_add_rejection_reason_to_orders_table', $batch)");
        echo "[TRACKED] 2026_03_05_000001_add_rejection_reason_to_orders_table\n";
    }

    $check2 = $pdo->query("SELECT id FROM migrations WHERE migration = '2026_03_05_000002_drop_unused_columns'")->fetch();
    if (!$check2) {
        $pdo->exec("INSERT INTO migrations (migration, batch) VALUES ('2026_03_05_000002_drop_unused_columns', $batch)");
        echo "[TRACKED] 2026_03_05_000002_drop_unused_columns\n";
    }

    echo "\n[DONE] All cleanup migrations applied successfully!\n";

} catch (PDOException $e) {
    echo "[ERROR] " . $e->getMessage() . "\n";
    exit(1);
}
