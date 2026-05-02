<?php
// Shops and Inventory API endpoint

header('Content-Type: application/json');
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_helpers.php';
require_once __DIR__ . '/../includes/validation_helpers.php';

$pdo = getDbConnection();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

if ($method === 'GET') {
    get_shops();
} elseif ($method === 'POST') {
    create_shop();
} elseif ($method === 'PUT' && $action === 'update_inventory') {
    update_inventory();
} elseif ($method === 'PUT' && $action === 'toggle_shop') {
    toggle_shop();
} else {
    json_response(false, 'Invalid request');
}

function get_shops() {
    global $pdo;
    
    $search = $_GET['search'] ?? null;
    $shop_id = $_GET['shop_id'] ?? null;
    
    try {
        if ($shop_id) {
            // Get specific shop with inventory
            $stmt = $pdo->prepare("SELECT * FROM shop WHERE shop_id = ?");
            $stmt->execute([$shop_id]);
            $shop = $stmt->fetch();
            
            if (!$shop) {
                json_response(false, 'Shop not found');
            }
            
            // Get inventory
            $stmt = $pdo->prepare("
                SELECT si.*, m.name as medicine_name, m.generic_name
                FROM shop_inventory si
                JOIN medicine m ON si.medicine_id = m.medicine_id
                WHERE si.shop_id = ?
                ORDER BY m.name
            ");
            $stmt->execute([$shop_id]);
            $shop['inventory'] = $stmt->fetchAll();
            
            json_response(true, 'Shop retrieved successfully', $shop);
        }
        
        // Get all shops
        $query = "SELECT * FROM shop WHERE 1=1";
        $params = [];
        
        // Filter by active only (default view)
        if (!isset($_GET['show_inactive'])) {
            $query .= " AND is_active = 1";
        }
        
        $query .= " ORDER BY name";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $shops = $stmt->fetchAll();
        
        // If searching for medicine, get availability info
        if ($search) {
            foreach ($shops as &$shop) {
                $stmt = $pdo->prepare("
                    SELECT si.*, m.name as medicine_name, m.generic_name
                    FROM shop_inventory si
                    JOIN medicine m ON si.medicine_id = m.medicine_id
                    WHERE si.shop_id = ? 
                    AND (m.name LIKE ? OR m.generic_name LIKE ?)
                    AND si.stock_qty > 0
                ");
                $searchTerm = '%' . $search . '%';
                $stmt->execute([$shop['shop_id'], $searchTerm, $searchTerm]);
                $shop['matching_medicines'] = $stmt->fetchAll();
            }
        }
        
        json_response(true, 'Shops retrieved successfully', $shops);
        
    } catch (PDOException $e) {
        error_log("Get shops failed: " . $e->getMessage());
        json_response(false, 'Failed to retrieve shops');
    }
}

function create_shop() {
    global $pdo;
    require_role('admin');
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    $required = ['name', 'contact', 'address'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            json_response(false, "Field '$field' is required");
        }
    }
    
    // Check max shops limit
    $stmt = $pdo->query("SELECT COUNT(*) as count FROM shop");
    $result = $stmt->fetch();
    
    if ($result['count'] >= MAX_SHOPS) {
        json_response(false, 'Maximum number of shops (' . MAX_SHOPS . ') reached');
    }
    
    $name = sanitize_input($data['name']);
    $contact = sanitize_input($data['contact']);
    $address = sanitize_input($data['address']);
    
    try {
        $stmt = $pdo->prepare("
            INSERT INTO shop (name, contact, address, is_active)
            VALUES (?, ?, ?, 1)
        ");
        $stmt->execute([$name, $contact, $address]);
        $shop_id = $pdo->lastInsertId();
        
        json_response(true, 'Shop created successfully', ['shop_id' => $shop_id]);
        
    } catch (PDOException $e) {
        error_log("Shop creation failed: " . $e->getMessage());
        json_response(false, 'Failed to create shop');
    }
}

function update_inventory() {
    global $pdo;
    require_role('admin');
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    $required = ['shop_id', 'medicine_id', 'stock_qty', 'price'];
    foreach ($required as $field) {
        if (!isset($data[$field])) {
            json_response(false, "Field '$field' is required");
        }
    }
    
    $shop_id = (int)$data['shop_id'];
    $medicine_id = (int)$data['medicine_id'];
    $stock_qty = (int)$data['stock_qty'];
    $price = (float)$data['price'];
    
    // Validate shop exists
    $stmt = $pdo->prepare("SELECT shop_id FROM shop WHERE shop_id = ?");
    $stmt->execute([$shop_id]);
    if (!$stmt->fetch()) {
        json_response(false, 'Shop not found');
    }
    
    // Validate medicine exists
    $stmt = $pdo->prepare("SELECT medicine_id FROM medicine WHERE medicine_id = ?");
    $stmt->execute([$medicine_id]);
    if (!$stmt->fetch()) {
        json_response(false, 'Medicine not found');
    }
    
    try {
        // Insert or update inventory
        $stmt = $pdo->prepare("
            INSERT INTO shop_inventory (shop_id, medicine_id, stock_qty, price)
            VALUES (?, ?, ?, ?)
            ON DUPLICATE KEY UPDATE stock_qty = ?, price = ?
        ");
        $stmt->execute([$shop_id, $medicine_id, $stock_qty, $price, $stock_qty, $price]);
        
        json_response(true, 'Inventory updated successfully');
        
    } catch (PDOException $e) {
        error_log("Inventory update failed: " . $e->getMessage());
        json_response(false, 'Failed to update inventory');
    }
}

function toggle_shop() {
    global $pdo;
    require_role('admin');
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['shop_id'])) {
        json_response(false, 'shop_id is required');
    }
    
    $shop_id = (int)$data['shop_id'];
    $is_active = isset($data['is_active']) ? (int)$data['is_active'] : null;
    
    try {
        if ($is_active !== null) {
            // Set specific state
            $stmt = $pdo->prepare("UPDATE shop SET is_active = ? WHERE shop_id = ?");
            $stmt->execute([$is_active, $shop_id]);
        } else {
            // Toggle
            $stmt = $pdo->prepare("UPDATE shop SET is_active = NOT is_active WHERE shop_id = ?");
            $stmt->execute([$shop_id]);
        }
        
        if ($stmt->rowCount() === 0) {
            json_response(false, 'Shop not found');
        }
        
        json_response(true, 'Shop status updated successfully');
        
    } catch (PDOException $e) {
        error_log("Toggle shop failed: " . $e->getMessage());
        json_response(false, 'Failed to update shop status');
    }
}
