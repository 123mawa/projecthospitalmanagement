<?php
// Secure file download handler

require_once __DIR__ . '/includes/config.php';
require_once __DIR__ . '/includes/db.php';
require_once __DIR__ . '/includes/auth_helpers.php';

require_auth();

$pdo = getDbConnection();
$type = $_GET['type'] ?? '';
$id = $_GET['id'] ?? '';

if (empty($type) || empty($id)) {
    die('Invalid request');
}

$user_id = get_user_id();
$user_role = get_user_role();

try {
    if ($type === 'lab') {
        // Download lab report
        $stmt = $pdo->prepare("SELECT * FROM lab_report WHERE id = ?");
        $stmt->execute([$id]);
        $report = $stmt->fetch();
        
        if (!$report) {
            die('File not found');
        }
        
        // Check access permissions
        if ($user_role === 'patient' && $report['patient_id'] != $user_id) {
            die('Access denied');
        }
        
        $file_path = UPLOAD_DIR . $report['file_path'];
        $download_name = 'lab_report_' . $id . '_' . $report['report_type'] . '.' . pathinfo($file_path, PATHINFO_EXTENSION);
        
    } elseif ($type === 'prescription') {
        // Download prescription PDF
        $stmt = $pdo->prepare("SELECT * FROM prescription WHERE id = ?");
        $stmt->execute([$id]);
        $prescription = $stmt->fetch();
        
        if (!$prescription || empty($prescription['pdf_path'])) {
            die('File not found');
        }
        
        // Check access permissions
        if ($user_role === 'patient' && $prescription['patient_id'] != $user_id) {
            die('Access denied');
        }
        if ($user_role === 'doctor' && $prescription['doctor_id'] != $user_id) {
            die('Access denied');
        }
        
        $file_path = UPLOAD_DIR . $prescription['pdf_path'];
        $download_name = 'prescription_' . $id . '.pdf';
        
    } else {
        die('Invalid file type');
    }
    
    // Check if file exists
    if (!file_exists($file_path)) {
        die('File not found on server');
    }
    
    // Set headers for download
    header('Content-Type: application/octet-stream');
    header('Content-Disposition: attachment; filename="' . $download_name . '"');
    header('Content-Length: ' . filesize($file_path));
    header('Cache-Control: no-cache, must-revalidate');
    header('Pragma: public');
    
    // Output file
    readfile($file_path);
    exit;
    
} catch (Exception $e) {
    error_log("File download failed: " . $e->getMessage());
    die('Download failed');
}
