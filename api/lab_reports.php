<?php
// Lab Reports API endpoint

header('Content-Type: application/json');
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_helpers.php';
require_once __DIR__ . '/../includes/validation_helpers.php';
require_once __DIR__ . '/../includes/notification_helpers.php';

$pdo = getDbConnection();
$method = $_SERVER['REQUEST_METHOD'];

if ($method === 'POST') {
    upload_lab_report();
} elseif ($method === 'GET') {
    get_lab_reports();
} elseif ($method === 'DELETE') {
    delete_lab_report();
} else {
    json_response(false, 'Invalid request method');
}

function upload_lab_report() {
    require_role('admin');
    global $pdo;
    
    // Validate required fields
    if (empty($_POST['patient_id']) || empty($_POST['report_type'])) {
        json_response(false, 'patient_id and report_type are required');
    }
    
    if (empty($_FILES['file'])) {
        json_response(false, 'File is required');
    }
    
    $patient_id = (int)$_POST['patient_id'];
    $report_type = sanitize_input($_POST['report_type']);
    $notes = sanitize_input($_POST['notes'] ?? '');
    $admin_id = get_user_id();
    
    // Validate patient exists
    $stmt = $pdo->prepare("SELECT user_id FROM patient WHERE user_id = ?");
    $stmt->execute([$patient_id]);
    if (!$stmt->fetch()) {
        json_response(false, 'Patient not found');
    }
    
    // Validate file
    $validation = validate_file_upload($_FILES['file']);
    if (!$validation['valid']) {
        json_response(false, $validation['message']);
    }
    
    try {
        // Create uploads directory if it doesn't exist
        $upload_dir = UPLOAD_DIR . 'lab_reports/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Generate safe filename
        $safe_filename = generate_safe_filename($_FILES['file']['name']);
        $file_path = 'lab_reports/' . $safe_filename;
        $full_path = $upload_dir . $safe_filename;
        
        // Move uploaded file
        if (!move_uploaded_file($_FILES['file']['tmp_name'], $full_path)) {
            json_response(false, 'Failed to upload file');
        }
        
        // Insert into database
        $stmt = $pdo->prepare("
            INSERT INTO lab_report (patient_id, uploaded_by_admin_id, file_path, report_type, notes)
            VALUES (?, ?, ?, ?, ?)
        ");
        $stmt->execute([$patient_id, $admin_id, $file_path, $report_type, $notes]);
        $report_id = $pdo->lastInsertId();
        
        // Notify patient
        create_notification(
            $patient_id,
            'lab_report_uploaded',
            "A new $report_type report has been uploaded",
            'lab_report',
            $report_id
        );
        
        json_response(true, 'Lab report uploaded successfully', ['report_id' => $report_id]);
        
    } catch (Exception $e) {
        error_log("Lab report upload failed: " . $e->getMessage());
        json_response(false, 'Failed to upload lab report');
    }
}

function get_lab_reports() {
    global $pdo;
    require_auth();
    
    $user_role = get_user_role();
    $user_id = get_user_id();
    $report_id = $_GET['id'] ?? null;
    
    try {
        if ($report_id) {
            // Get specific report
            $stmt = $pdo->prepare("
                SELECT lr.*, 
                       p.name as patient_name,
                       u.email as uploaded_by
                FROM lab_report lr
                JOIN patient p ON lr.patient_id = p.user_id
                JOIN user u ON lr.uploaded_by_admin_id = u.id
                WHERE lr.id = ?
            ");
            $stmt->execute([$report_id]);
            $report = $stmt->fetch();
            
            if (!$report) {
                json_response(false, 'Lab report not found');
            }
            
            // Check access permissions
            if ($user_role === 'patient' && $report['patient_id'] != $user_id) {
                json_response(false, 'Access denied');
            }
            
            json_response(true, 'Lab report retrieved successfully', $report);
        }
        
        // Get list of reports
        $patient_id = $_GET['patient_id'] ?? null;
        
        $query = "
            SELECT lr.*, 
                   p.name as patient_name
            FROM lab_report lr
            JOIN patient p ON lr.patient_id = p.user_id
            WHERE 1=1
        ";
        $params = [];
        
        if ($user_role === 'patient') {
            $query .= " AND lr.patient_id = ?";
            $params[] = $user_id;
        } elseif ($patient_id) {
            $query .= " AND lr.patient_id = ?";
            $params[] = (int)$patient_id;
        }
        
        $query .= " ORDER BY lr.created_at DESC";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $reports = $stmt->fetchAll();
        
        json_response(true, 'Lab reports retrieved successfully', $reports);
        
    } catch (PDOException $e) {
        error_log("Get lab reports failed: " . $e->getMessage());
        json_response(false, 'Failed to retrieve lab reports');
    }
}

function delete_lab_report() {
    global $pdo;
    require_role('admin');
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['id'])) {
        json_response(false, 'Report ID is required');
    }
    
    $report_id = (int)$data['id'];
    
    try {
        // Get file path before deleting
        $stmt = $pdo->prepare("SELECT file_path FROM lab_report WHERE id = ?");
        $stmt->execute([$report_id]);
        $report = $stmt->fetch();
        
        if (!$report) {
            json_response(false, 'Lab report not found');
        }
        
        // Delete from database
        $stmt = $pdo->prepare("DELETE FROM lab_report WHERE id = ?");
        $stmt->execute([$report_id]);
        
        // Delete file
        $full_path = UPLOAD_DIR . $report['file_path'];
        if (file_exists($full_path)) {
            unlink($full_path);
        }
        
        json_response(true, 'Lab report deleted successfully');
        
    } catch (Exception $e) {
        error_log("Delete lab report failed: " . $e->getMessage());
        json_response(false, 'Failed to delete lab report');
    }
}
