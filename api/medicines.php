<?php
// Medicines API endpoint - for searching medicines

header('Content-Type: application/json');
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_helpers.php';

$pdo = getDbConnection();

if ($_SERVER['REQUEST_METHOD'] === 'GET') {
    get_medicines();
} else {
    json_response(false, 'Invalid request method');
}

function get_medicines() {
    global $pdo;
    
    $search = $_GET['search'] ?? null;
    $medicine_id = $_GET['id'] ?? null;
    
    try {
        if ($medicine_id) {
            // Get specific medicine with availability
            $stmt = $pdo->prepare("SELECT * FROM medicine WHERE medicine_id = ?");
            $stmt->execute([$medicine_id]);
            $medicine = $stmt->fetch();
            
            if (!$medicine) {
                json_response(false, 'Medicine not found');
            }
            
            // Get availability across shops
            $stmt = $pdo->prepare("
                SELECT si.*, s.name as shop_name, s.shop_id
                FROM shop_inventory si
                JOIN shop s ON si.shop_id = s.shop_id
                WHERE si.medicine_id = ? AND s.is_active = 1 AND si.stock_qty > 0
            ");
            $stmt->execute([$medicine_id]);
            $medicine['availability'] = $stmt->fetchAll();
            
            json_response(true, 'Medicine retrieved successfully', $medicine);
        }
        
        // Search medicines
        $query = "SELECT * FROM medicine WHERE 1=1";
        $params = [];
        
        if ($search) {
            $query .= " AND (name LIKE ? OR generic_name LIKE ?)";
            $searchTerm = '%' . $search . '%';
            $params[] = $searchTerm;
            $params[] = $searchTerm;
        }
        
        $query .= " ORDER BY name LIMIT 100";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $medicines = $stmt->fetchAll();
        
        json_response(true, 'Medicines retrieved successfully', $medicines);
        
    } catch (PDOException $e) {
        error_log("Get medicines failed: " . $e->getMessage());
        json_response(false, 'Failed to retrieve medicines');
    }
}
