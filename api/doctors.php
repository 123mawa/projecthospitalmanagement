<?php
// Doctors API endpoint - for searching and managing doctors

// Start output buffering to catch any errors
ob_start();

// Start session FIRST for authentication
session_start();

// Clear any output that might have occurred
ob_end_clean();

// Start output buffering again for JSON response
ob_start();

header('Content-Type: application/json');
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_helpers.php';
require_once __DIR__ . '/../includes/validation_helpers.php';
require_once __DIR__ . '/../includes/notification_helpers.php';

$pdo = getDbConnection();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

if ($method === 'GET' && empty($action)) {
    get_doctors();
} elseif ($method === 'PUT' && $action === 'verify') {
    verify_doctor();
} elseif ($method === 'DELETE' && $action === 'reject') {
    reject_doctor();
} else {
    json_response(false, 'Invalid request');
}

function get_doctors() {
    global $pdo;
    
    $specialization = $_GET['specialization'] ?? null;
    
    // Admin should see ALL doctors (verified and unverified)
    // Patients should see only verified doctors
    // Default: show ALL doctors (changed from true to false)
    $verified_only = isset($_GET['verified_only']) && $_GET['verified_only'] === 'true';
    
    try {
        $query = "
            SELECT d.*, u.email, u.is_active, u.created_at
            FROM doctor d
            JOIN user u ON d.user_id = u.id
            WHERE 1=1
        ";
        $params = [];
        
        if ($verified_only) {
            $query .= " AND d.verified_by_admin = 1";
        }
        
        if ($specialization) {
            $query .= " AND d.specialization LIKE ?";
            $params[] = '%' . $specialization . '%';
        }
        
        $query .= " AND u.is_active = 1 ORDER BY d.name";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $doctors = $stmt->fetchAll();
        
        json_response(true, 'Doctors retrieved successfully', $doctors);
        
    } catch (PDOException $e) {
        error_log("Get doctors failed: " . $e->getMessage());
        json_response(false, 'Failed to retrieve doctors');
    }
}

function verify_doctor() {
    global $pdo;
    
    // Check if user is logged in and is admin
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        json_response(false, 'Unauthorized. Admin access required.');
        return;
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['user_id'])) {
        json_response(false, 'user_id is required');
        return;
    }
    
    $user_id = (int)$data['user_id'];
    $verified = isset($data['verified']) ? (int)$data['verified'] : 1;
    
    try {
        $stmt = $pdo->prepare("UPDATE doctor SET verified_by_admin = ? WHERE user_id = ?");
        $stmt->execute([$verified, $user_id]);
        
        if ($stmt->rowCount() === 0) {
            json_response(false, 'Doctor not found');
            return;
        }
        
        // Notify doctor
        $message = $verified ? 'Your account has been verified. You can now accept appointments.' : 'Your verification has been revoked.';
        try {
            create_notification($user_id, 'verification_update', $message, null, null);
        } catch (Exception $e) {
            // Continue even if notification fails
            error_log("Notification failed: " . $e->getMessage());
        }
        
        json_response(true, 'Doctor verification status updated');
        
    } catch (PDOException $e) {
        error_log("Verify doctor failed: " . $e->getMessage());
        json_response(false, 'Failed to update verification status');
    }
}

function reject_doctor() {
    global $pdo;
    
    // Check if user is logged in and is admin
    if (!isset($_SESSION['user_id']) || $_SESSION['role'] !== 'admin') {
        json_response(false, 'Unauthorized. Admin access required.');
        return;
    }
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['user_id'])) {
        json_response(false, 'user_id is required');
        return;
    }
    
    $user_id = (int)$data['user_id'];
    
    try {
        $pdo->beginTransaction();
        
        // Deactivate the user account
        $stmt = $pdo->prepare("UPDATE user SET is_active = 0 WHERE id = ? AND role = 'doctor'");
        $stmt->execute([$user_id]);
        
        if ($stmt->rowCount() === 0) {
            $pdo->rollBack();
            json_response(false, 'Doctor not found');
            return;
        }
        
        // Notify doctor
        try {
            create_notification($user_id, 'account_rejected', 'Your doctor registration has been rejected by the admin. Please contact hospital administration for more information.', null, null);
        } catch (Exception $e) {
            error_log("Notification failed: " . $e->getMessage());
        }
        
        $pdo->commit();
        json_response(true, 'Doctor registration rejected. Account has been deactivated.');
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Reject doctor failed: " . $e->getMessage());
        json_response(false, 'Failed to reject doctor');
    }
}
