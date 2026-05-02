<?php
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';

$pdo = getDbConnection();

try {
    $pdo->beginTransaction();

    // Create default shop if not exists
    $stmt = $pdo->prepare("SELECT shop_id FROM shop WHERE name = ? LIMIT 1");
    $stmt->execute(['Main Pharmacy']);
    $shop = $stmt->fetch();

    if ($shop) {
        $shopId = $shop['shop_id'];
        echo "Found existing shop Main Pharmacy (ID: $shopId)\n";
    } else {
        $stmt = $pdo->prepare("INSERT INTO shop (name, contact, address, is_active) VALUES (?, ?, ?, 1)");
        $stmt->execute(['Main Pharmacy', '1234567890', 'Ground Floor, Building A']);
        $shopId = $pdo->lastInsertId();
        echo "Created shop Main Pharmacy (ID: $shopId)\n";
    }

    // Populate inventory for all medicines if not exists
    $stmt = $pdo->query("SELECT medicine_id, name FROM medicine");
    $medicines = $stmt->fetchAll();

    $insertStmt = $pdo->prepare("INSERT INTO shop_inventory (shop_id, medicine_id, stock_qty, price) VALUES (?, ?, ?, ?)");
    $checkStmt = $pdo->prepare("SELECT id FROM shop_inventory WHERE shop_id = ? AND medicine_id = ? LIMIT 1");

    foreach ($medicines as $m) {
        $mid = (int)$m['medicine_id'];
        $checkStmt->execute([$shopId, $mid]);
        if ($checkStmt->fetch()) {
            echo "Inventory exists for medicine_id $mid\n";
            continue;
        }

        // Generate sample stock and price
        $stock = rand(50, 200);
        // Simple pricing based on medicine id to be deterministic-ish
        $price = round(10 + ($mid * 2.5), 2);

        $insertStmt->execute([$shopId, $mid, $stock, $price]);
        echo "Inserted inventory for medicine_id $mid (stock=$stock, price=$price)\n";
    }

    $pdo->commit();
    echo "Done.\n";
} catch (PDOException $e) {
    $pdo->rollBack();
    echo "Error: " . $e->getMessage() . "\n";
}
