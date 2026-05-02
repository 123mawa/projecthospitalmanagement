<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

try {
    $pdo = getDbConnection();
    $newHash = password_hash('admin123', PASSWORD_BCRYPT);
    $stmt = $pdo->prepare("UPDATE user SET password_hash = ? WHERE email = ?");
    $stmt->execute([$newHash, 'admin@hospital.com']);

    echo "Updated admin password hash to: " . $newHash . PHP_EOL;

    // Verify
    $stmt = $pdo->prepare("SELECT password_hash FROM user WHERE email = ?");
    $stmt->execute(['admin@hospital.com']);
    $row = $stmt->fetch();
    if ($row) {
        echo "DB hash: " . $row['password_hash'] . PHP_EOL;
        echo (password_verify('admin123', $row['password_hash']) ? "Password verify: true" : "Password verify: false") . PHP_EOL;
    } else {
        echo "Admin user not found" . PHP_EOL;
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage() . PHP_EOL;
}
