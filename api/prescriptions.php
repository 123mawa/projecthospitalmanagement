<?php
// Prescriptions API endpoint

header('Content-Type: application/json');
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_helpers.php';
require_once __DIR__ . '/../includes/validation_helpers.php';
require_once __DIR__ . '/../includes/notification_helpers.php';

$pdo = getDbConnection();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    create_prescription();
} elseif ($method === 'GET') {
    get_prescriptions();
} else {
    json_response(false, 'Invalid request method');
}

function create_prescription() {
    global $pdo;
    require_role('doctor');
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    $required = ['patient_id', 'type', 'items'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            json_response(false, "Field '$field' is required");
        }
    }
    
    $doctor_id = get_user_id();
    $appointment_id = !empty($data['appointment_id']) ? (int)$data['appointment_id'] : null;
    $patient_id = (int)$data['patient_id'];
    $type = sanitize_input($data['type']);
    $notes = sanitize_input($data['notes'] ?? '');
    $items = $data['items'];
    
    // Validate type
    if (!in_array($type, ['online', 'offline'])) {
        json_response(false, 'Invalid prescription type. Use "online" or "offline"');
    }
    
    // Validate items array
    if (!is_array($items) || empty($items)) {
        json_response(false, 'Prescription must contain at least one medicine');
    }
    
    // Verify doctor is verified
    $stmt = $pdo->prepare("SELECT verified_by_admin FROM doctor WHERE user_id = ?");
    $stmt->execute([$doctor_id]);
    $doctor = $stmt->fetch();
    if (!$doctor || !$doctor['verified_by_admin']) {
        json_response(false, 'Doctor is not verified');
    }
    
    // Verify patient exists
    $stmt = $pdo->prepare("SELECT user_id FROM patient WHERE user_id = ?");
    $stmt->execute([$patient_id]);
    if (!$stmt->fetch()) {
        json_response(false, 'Patient not found');
    }
    
    try {
        $pdo->beginTransaction();
        
        // Validate all medicines exist in shop inventory
        foreach ($items as $item) {
            if (empty($item['medicine_id'])) {
                $pdo->rollBack();
                json_response(false, 'medicine_id is required for each item');
            }
            
            $medicine_id = (int)$item['medicine_id'];
            
            // Check if medicine exists in at least one active shop with stock
            $stmt = $pdo->prepare("
                SELECT 1 
                FROM shop_inventory si
                JOIN shop s ON si.shop_id = s.shop_id
                WHERE si.medicine_id = ? 
                AND s.is_active = 1
                AND si.stock_qty > 0
                LIMIT 1
            ");
            $stmt->execute([$medicine_id]);
            
            if (!$stmt->fetch()) {
                $pdo->rollBack();
                json_response(false, "Medicine ID $medicine_id is not available in any shop");
            }
        }
                // Check availability across shops but don't block prescription creation.
                // Collect any unavailable medicine IDs and continue; we'll return them
                // along with availability details after creating the prescription.
                $unavailable = [];
                foreach ($items as $item) {
                    if (empty($item['medicine_id'])) {
                        $pdo->rollBack();
                        json_response(false, 'medicine_id is required for each item');
                    }

                    $medicine_id = (int)$item['medicine_id'];

                    // Check if medicine exists in at least one active shop with stock
                    $stmt = $pdo->prepare("
                        SELECT 1 
                        FROM shop_inventory si
                        JOIN shop s ON si.shop_id = s.shop_id
                        WHERE si.medicine_id = ? 
                        AND s.is_active = 1
                        AND si.stock_qty > 0
                        LIMIT 1
                    ");
                    $stmt->execute([$medicine_id]);

                    if (!$stmt->fetch()) {
                        $unavailable[] = $medicine_id;
                    }
                }
        
        // Create prescription
        $stmt = $pdo->prepare("
            INSERT INTO prescription (appointment_id, patient_id, doctor_id, type, notes)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$appointment_id, $patient_id, $doctor_id, $type, $notes]);
        $prescription_id = $pdo->lastInsertId();
        
        // Insert prescription items
        $stmt = $pdo->prepare("
            INSERT INTO prescription_item (prescription_id, medicine_id, dosage, frequency, duration_days, notes)
            VALUES (?, ?, ?, ?, ?, ?)
        ");
        
        foreach ($items as $item) {
            $medicine_id = (int)$item['medicine_id'];
            $dosage = sanitize_input($item['dosage'] ?? '');
            $frequency = sanitize_input($item['frequency'] ?? '');
            $duration_days = (int)($item['duration_days'] ?? 0);
            $item_notes = sanitize_input($item['notes'] ?? '');
            
            $stmt->execute([$prescription_id, $medicine_id, $dosage, $frequency, $duration_days, $item_notes]);
        }
        
        // Create notification for patient
        create_notification(
            $patient_id,
            'prescription_created',
            'A new prescription has been created for you',
            'prescription',
            $prescription_id
        );
        
        // After creation, prepare availability details per medicine so the
        // front-end (doctor UI) can show which shops have which medicines
        // (shop_id, name, stock_qty, price).
        $availability = [];
        $placeholders = implode(',', array_fill(0, count($items), '?'));
        $medicineIds = array_map(function($i){ return (int)$i['medicine_id']; }, $items);

        if (!empty($medicineIds)) {
            $inSql = implode(',', array_fill(0, count($medicineIds), '?'));
            $stmt = $pdo->prepare("SELECT si.medicine_id, s.shop_id, s.name as shop_name, si.stock_qty, si.price FROM shop_inventory si JOIN shop s ON si.shop_id = s.shop_id WHERE si.medicine_id IN ($inSql) AND s.is_active = 1 ORDER BY si.medicine_id, s.name");
            $stmt->execute($medicineIds);
            $rows = $stmt->fetchAll();

            foreach ($rows as $r) {
                $mid = (int)$r['medicine_id'];
                if (!isset($availability[$mid])) $availability[$mid] = [];
                $availability[$mid][] = [
                    'shop_id' => (int)$r['shop_id'],
                    'shop_name' => $r['shop_name'],
                    'stock_qty' => (int)$r['stock_qty'],
                    'price' => (float)$r['price']
                ];
            }
        }

        $pdo->commit();

        // Return prescription id and availability/unavailable details
        json_response(true, 'Prescription created successfully', ['prescription_id' => $prescription_id, 'availability' => $availability, 'unavailable' => $unavailable]);
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Prescription creation failed: " . $e->getMessage());
        json_response(false, 'Failed to create prescription');
    }
}

function get_prescriptions() {
    global $pdo;
    require_auth();
    
    $user_role = get_user_role();
    $user_id = get_user_id();
    
    // Get single prescription by ID
    if (!empty($_GET['id'])) {
        $prescription_id = (int)$_GET['id'];
        
        try {
            // Get prescription details
            $stmt = $pdo->prepare("
                SELECT p.*, 
                       d.name as doctor_name, 
                       d.specialization,
                       pt.name as patient_name
                FROM prescription p
                JOIN doctor d ON p.doctor_id = d.user_id
                JOIN patient pt ON p.patient_id = pt.user_id
                WHERE p.id = ?
            ");
            $stmt->execute([$prescription_id]);
            $prescription = $stmt->fetch();
            
            if (!$prescription) {
                json_response(false, 'Prescription not found');
            }
            
            // Check access permissions
            if ($user_role === 'patient' && $prescription['patient_id'] != $user_id) {
                json_response(false, 'Access denied');
            }
            if ($user_role === 'doctor' && $prescription['doctor_id'] != $user_id) {
                json_response(false, 'Access denied');
            }
            
            // Get prescription items with medicine details
            $stmt = $pdo->prepare("
                SELECT pi.*, m.name as medicine_name, m.generic_name
                FROM prescription_item pi
                JOIN medicine m ON pi.medicine_id = m.medicine_id
                WHERE pi.prescription_id = ?
            ");
            $stmt->execute([$prescription_id]);
            $prescription['items'] = $stmt->fetchAll();
            
            json_response(true, 'Prescription retrieved successfully', $prescription);
            
        } catch (PDOException $e) {
            error_log("Get prescription failed: " . $e->getMessage());
            json_response(false, 'Failed to retrieve prescription');
        }
    }
    
    // Get list of prescriptions
    $patient_id = !empty($_GET['patient_id']) ? (int)$_GET['patient_id'] : null;
    $doctor_id = !empty($_GET['doctor_id']) ? (int)$_GET['doctor_id'] : null;
    
    try {
        $query = "
            SELECT p.*, 
                   d.name as doctor_name, 
                   d.specialization,
                   pt.name as patient_name
            FROM prescription p
            JOIN doctor d ON p.doctor_id = d.user_id
            JOIN patient pt ON p.patient_id = pt.user_id
            WHERE 1=1
        ";
        $params = [];
        
        if ($user_role === 'patient') {
            $query .= " AND p.patient_id = ?";
            $params[] = $user_id;
        } elseif ($user_role === 'doctor') {
            $query .= " AND p.doctor_id = ?";
            $params[] = $user_id;
        } elseif ($user_role === 'admin') {
            if ($patient_id) {
                $query .= " AND p.patient_id = ?";
                $params[] = $patient_id;
            }
            if ($doctor_id) {
                $query .= " AND p.doctor_id = ?";
                $params[] = $doctor_id;
            }
        }
        
        $query .= " ORDER BY p.created_at DESC";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $prescriptions = $stmt->fetchAll();
        
        json_response(true, 'Prescriptions retrieved successfully', $prescriptions);
        
    } catch (PDOException $e) {
        error_log("Get prescriptions failed: " . $e->getMessage());
        json_response(false, 'Failed to retrieve prescriptions');
    }
}
