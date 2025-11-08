<?php
// scripts/seed_admin.php
// Creates a dummy admin user in the `users` table.
// Usage (CLI):
//   php scripts/seed_admin.php [email] [password] [username]
// Example:
//   php scripts/seed_admin.php admin@example.com admin123 admin

$config = require __DIR__ . '/../src/config.php';

db_config:
$db = $config['DB'] ?? null;
if (!$db) {
    echo "Missing DB config in src/config.php\n";
    exit(1);
}
$dsn = "mysql:host={$db['host']};dbname={$db['dbname']};charset={$db['charset']}";
try {
    $pdo = new PDO($dsn, $db['user'], $db['pass'], [
        PDO::ATTR_ERRMODE => PDO::ERRMODE_EXCEPTION,
        PDO::ATTR_DEFAULT_FETCH_MODE => PDO::FETCH_ASSOC,
    ]);
} catch (Exception $e) {
    echo "DB connection failed: " . $e->getMessage() . "\n";
    exit(1);
}

$email = $argv[1] ?? 'admin@example.com';
$password = $argv[2] ?? 'admin123';
$username = $argv[3] ?? 'admin';
$role = 'admin';

// Check if user already exists
$stmt = $pdo->prepare('SELECT id FROM users WHERE email = :email LIMIT 1');
$stmt->execute(['email' => $email]);
$exists = $stmt->fetch();
if ($exists) {
    echo "A user with email {$email} already exists (id={$exists['id']}). Aborting.\n";
    exit(1);
}

$hash = password_hash($password, PASSWORD_DEFAULT);
if ($hash === false) {
    echo "Failed to hash password.\n";
    exit(1);
}

$insert = $pdo->prepare('INSERT INTO users (username,email,password,role) VALUES (:username,:email,:password,:role)');
try {
    $insert->execute([
        'username' => $username,
        'email' => $email,
        'password' => $hash,
        'role' => $role,
    ]);
    echo "Inserted admin user: {$email} (username={$username}) with password '{$password}'\n";
    echo "IMPORTANT: Remove or secure this script after use.\n";
} catch (PDOException $e) {
    echo "Insert failed: " . $e->getMessage() . "\n";
    exit(1);
}
