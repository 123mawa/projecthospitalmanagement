<?php
// Orders API endpoint

header('Content-Type: application/json');
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_helpers.php';
require_once __DIR__ . '/../includes/validation_helpers.php';
require_once __DIR__ . '/../includes/notification_helpers.php';

$pdo = getDbConnection();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

if ($method === 'POST') {
    create_order();
} elseif ($method === 'GET') {
    get_orders();
} elseif ($method === 'PUT' && $action === 'update_status') {
    update_order_status();
} else {
    json_response(false, 'Invalid request');
}

function create_order() {
    global $pdo;
    require_auth();
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    $required = ['patient_id', 'shop_id', 'items'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            json_response(false, "Field '$field' is required");
        }
    }
    
    $patient_id = (int)$data['patient_id'];
    $shop_id = (int)$data['shop_id'];
    $items = $data['items'];
    
    // Validate patient
    $stmt = $pdo->prepare("SELECT user_id FROM patient WHERE user_id = ?");
    $stmt->execute([$patient_id]);
    if (!$stmt->fetch()) {
        json_response(false, 'Patient not found');
    }
    
    // Validate shop
    $stmt = $pdo->prepare("SELECT shop_id, is_active FROM shop WHERE shop_id = ?");
    $stmt->execute([$shop_id]);
    $shop = $stmt->fetch();
    if (!$shop) {
        json_response(false, 'Shop not found');
    }
    if (!$shop['is_active']) {
        json_response(false, 'Shop is not active');
    }
    
    // Validate items
    if (!is_array($items) || empty($items)) {
        json_response(false, 'Order must contain at least one item');
    }
    
    try {
        $pdo->beginTransaction();
        
        $total_amount = 0;
        $order_items = [];
        
        // Validate each item and calculate total
        foreach ($items as $item) {
            if (empty($item['medicine_id']) || empty($item['quantity'])) {
                $pdo->rollBack();
                json_response(false, 'Each item must have medicine_id and quantity');
            }
            
            $medicine_id = (int)$item['medicine_id'];
            $quantity = (int)$item['quantity'];
            
            if ($quantity <= 0) {
                $pdo->rollBack();
                json_response(false, 'Quantity must be greater than 0');
            }
            
            // Get inventory details
            $stmt = $pdo->prepare("
                SELECT stock_qty, price 
                FROM shop_inventory 
                WHERE shop_id = ? AND medicine_id = ?
                FOR UPDATE
            ");
            $stmt->execute([$shop_id, $medicine_id]);
            $inventory = $stmt->fetch();
            
            if (!$inventory) {
                $pdo->rollBack();
                json_response(false, "Medicine ID $medicine_id not available in this shop");
            }
            
            if ($inventory['stock_qty'] < $quantity) {
                $pdo->rollBack();
                json_response(false, "Insufficient stock for medicine ID $medicine_id. Available: {$inventory['stock_qty']}");
            }
            
            $unit_price = $inventory['price'];
            $item_total = $unit_price * $quantity;
            $total_amount += $item_total;
            
            $order_items[] = [
                'medicine_id' => $medicine_id,
                'quantity' => $quantity,
                'unit_price' => $unit_price,
                'stock_qty' => $inventory['stock_qty']
            ];
        }
        
        // Create order
        $stmt = $pdo->prepare("
            INSERT INTO `order` (patient_id, shop_id, status, total_amount)
            VALUES (?, ?, 'Pending', ?)
        ");
        $stmt->execute([$patient_id, $shop_id, $total_amount]);
        $order_id = $pdo->lastInsertId();
        
        // Insert order items and update inventory
        $stmt = $pdo->prepare("
            INSERT INTO order_item (order_id, medicine_id, quantity, unit_price)
            VALUES (?, ?, ?, ?)
        ");
        
        $update_stmt = $pdo->prepare("
            UPDATE shop_inventory 
            SET stock_qty = stock_qty - ?
            WHERE shop_id = ? AND medicine_id = ?
        ");
        
        foreach ($order_items as $item) {
            // Insert order item
            $stmt->execute([
                $order_id,
                $item['medicine_id'],
                $item['quantity'],
                $item['unit_price']
            ]);
            
            // Decrement stock
            $update_stmt->execute([
                $item['quantity'],
                $shop_id,
                $item['medicine_id']
            ]);
        }
        
        // Create notification for patient
        create_notification(
            $patient_id,
            'order_created',
            "Your order #$order_id has been placed successfully",
            'order',
            $order_id
        );
        
        $pdo->commit();
        
        json_response(true, 'Order created successfully', [
            'order_id' => $order_id,
            'total_amount' => $total_amount
        ]);
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Order creation failed: " . $e->getMessage());
        json_response(false, 'Failed to create order');
    }
}

function get_orders() {
    global $pdo;
    require_auth();
    
    $user_role = get_user_role();
    $user_id = get_user_id();
    $order_id = $_GET['order_id'] ?? null;
    
    try {
        if ($order_id) {
            // Get specific order
            $stmt = $pdo->prepare("
                SELECT o.*, 
                       p.name as patient_name,
                       s.name as shop_name,
                       s.contact as shop_contact
                FROM `order` o
                JOIN patient p ON o.patient_id = p.user_id
                JOIN shop s ON o.shop_id = s.shop_id
                WHERE o.order_id = ?
            ");
            $stmt->execute([$order_id]);
            $order = $stmt->fetch();
            
            if (!$order) {
                json_response(false, 'Order not found');
            }
            
            // Check access permissions
            if ($user_role === 'patient' && $order['patient_id'] != $user_id) {
                json_response(false, 'Access denied');
            }
            
            // Get order items
            $stmt = $pdo->prepare("
                SELECT oi.*, m.name as medicine_name, m.generic_name
                FROM order_item oi
                JOIN medicine m ON oi.medicine_id = m.medicine_id
                WHERE oi.order_id = ?
            ");
            $stmt->execute([$order_id]);
            $order['items'] = $stmt->fetchAll();
            
            json_response(true, 'Order retrieved successfully', $order);
        }
        
        // Get list of orders
        $query = "
            SELECT o.*, 
                   p.name as patient_name,
                   s.name as shop_name
            FROM `order` o
            JOIN patient p ON o.patient_id = p.user_id
            JOIN shop s ON o.shop_id = s.shop_id
            WHERE 1=1
        ";
        $params = [];
        
        if ($user_role === 'patient') {
            $query .= " AND o.patient_id = ?";
            $params[] = $user_id;
        }
        
        if (!empty($_GET['patient_id']) && $user_role === 'admin') {
            $query .= " AND o.patient_id = ?";
            $params[] = (int)$_GET['patient_id'];
        }
        
        if (!empty($_GET['status'])) {
            $query .= " AND o.status = ?";
            $params[] = sanitize_input($_GET['status']);
        }
        
        $query .= " ORDER BY o.created_at DESC";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $orders = $stmt->fetchAll();
        
        json_response(true, 'Orders retrieved successfully', $orders);
        
    } catch (PDOException $e) {
        error_log("Get orders failed: " . $e->getMessage());
        json_response(false, 'Failed to retrieve orders');
    }
}

function update_order_status() {
    global $pdo;
    require_any_role(['admin', 'doctor']);
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['order_id']) || empty($data['status'])) {
        json_response(false, 'order_id and status are required');
    }
    
    $order_id = (int)$data['order_id'];
    $status = sanitize_input($data['status']);
    
    $valid_statuses = ['Pending', 'Confirmed', 'Dispatched', 'Delivered', 'Cancelled'];
    if (!in_array($status, $valid_statuses)) {
        json_response(false, 'Invalid status');
    }
    
    try {
        // Get order details
        $stmt = $pdo->prepare("SELECT patient_id FROM `order` WHERE order_id = ?");
        $stmt->execute([$order_id]);
        $order = $stmt->fetch();
        
        if (!$order) {
            json_response(false, 'Order not found');
        }
        
        // Update status
        $stmt = $pdo->prepare("UPDATE `order` SET status = ? WHERE order_id = ?");
        $stmt->execute([$status, $order_id]);
        
        // Notify patient
        create_notification(
            $order['patient_id'],
            'order_status_update',
            "Order #$order_id status updated to: $status",
            'order',
            $order_id
        );
        
        json_response(true, 'Order status updated successfully');
        
    } catch (PDOException $e) {
        error_log("Update order status failed: " . $e->getMessage());
        json_response(false, 'Failed to update order status');
    }
}
