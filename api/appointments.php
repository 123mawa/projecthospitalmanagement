<?php
// Appointments API endpoint

header('Content-Type: application/json');
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_helpers.php';
require_once __DIR__ . '/../includes/validation_helpers.php';
require_once __DIR__ . '/../includes/notification_helpers.php';

$pdo = getDbConnection();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

// Route based on HTTP method and action
if ($method === 'POST' && empty($action)) {
    create_appointment();
} elseif ($method === 'GET') {
    get_appointments();
} elseif ($method === 'PUT' && $action === 'respond') {
    respond_to_appointment();
} elseif ($method === 'PUT' && $action === 'complete') {
    complete_appointment();
} else {
    json_response(false, 'Invalid request');
}

function create_appointment() {
    global $pdo;
    require_auth();
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    $required = ['patient_id', 'doctor_id', 'requested_datetime', 'reason'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            json_response(false, "Field '$field' is required");
        }
    }
    
    $patient_id = (int)$data['patient_id'];
    $doctor_id = (int)$data['doctor_id'];
    $requested_datetime = sanitize_input($data['requested_datetime']);
    $reason = sanitize_input($data['reason']);
    
    // Validate datetime format
    if (!validate_datetime($requested_datetime)) {
        json_response(false, 'Invalid datetime format (use YYYY-MM-DD HH:MM:SS)');
    }
    
    // Verify patient exists
    $stmt = $pdo->prepare("SELECT user_id FROM patient WHERE user_id = ?");
    $stmt->execute([$patient_id]);
    if (!$stmt->fetch()) {
        json_response(false, 'Patient not found');
    }
    
    // Verify doctor exists and is verified
    $stmt = $pdo->prepare("SELECT user_id, verified_by_admin FROM doctor WHERE user_id = ?");
    $stmt->execute([$doctor_id]);
    $doctor = $stmt->fetch();
    if (!$doctor) {
        json_response(false, 'Doctor not found');
    }
    if (!$doctor['verified_by_admin']) {
        json_response(false, 'Doctor is not verified yet');
    }
    
    try {
        $pdo->beginTransaction();
        
        // Create appointment
        $stmt = $pdo->prepare("
            INSERT INTO appointment (patient_id, doctor_id, requested_datetime, status, reason)
            VALUES (?, ?, ?, 'Pending', ?)
        ");
        $stmt->execute([$patient_id, $doctor_id, $requested_datetime, $reason]);
        $appointment_id = $pdo->lastInsertId();
        
        // Create notification for doctor
        create_notification(
            $doctor_id,
            'appointment_request',
            'New appointment request from patient',
            'appointment',
            $appointment_id
        );
        
        $pdo->commit();
        
        json_response(true, 'Appointment request created successfully', ['appointment_id' => $appointment_id]);
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Appointment creation failed: " . $e->getMessage());
        json_response(false, 'Failed to create appointment');
    }
}

function get_appointments() {
    global $pdo;
    require_auth();
    
    $role = $_GET['role'] ?? get_user_role();
    $status = $_GET['status'] ?? null;
    $user_id = get_user_id();
    
    try {
        if ($role === 'doctor') {
            $query = "
                SELECT a.*, p.name as patient_name, p.contact as patient_contact
                FROM appointment a
                JOIN patient p ON a.patient_id = p.user_id
                WHERE a.doctor_id = ?
            ";
            $params = [$user_id];
            
            if ($status) {
                $query .= " AND a.status = ?";
                $params[] = $status;
            }
            
            $query .= " ORDER BY a.requested_datetime DESC";
            
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            
        } elseif ($role === 'patient') {
            $query = "
                SELECT a.*, d.name as doctor_name, d.specialization
                FROM appointment a
                JOIN doctor d ON a.doctor_id = d.user_id
                WHERE a.patient_id = ?
            ";
            $params = [$user_id];
            
            if ($status) {
                $query .= " AND a.status = ?";
                $params[] = $status;
            }
            
            $query .= " ORDER BY a.requested_datetime DESC";
            
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
            
        } elseif ($role === 'admin') {
            $query = "
                SELECT a.*, 
                       p.name as patient_name, 
                       d.name as doctor_name
                FROM appointment a
                JOIN patient p ON a.patient_id = p.user_id
                JOIN doctor d ON a.doctor_id = d.user_id
            ";
            $params = [];
            
            if ($status) {
                $query .= " WHERE a.status = ?";
                $params[] = $status;
            }
            
            $query .= " ORDER BY a.created_at DESC";
            
            $stmt = $pdo->prepare($query);
            $stmt->execute($params);
        } else {
            json_response(false, 'Invalid role');
        }
        
        $appointments = $stmt->fetchAll();
        json_response(true, 'Appointments retrieved successfully', $appointments);
        
    } catch (PDOException $e) {
        error_log("Get appointments failed: " . $e->getMessage());
        json_response(false, 'Failed to retrieve appointments');
    }
}

function respond_to_appointment() {
    global $pdo;
    require_role('doctor');
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    if (empty($data['appointment_id']) || empty($data['action'])) {
        json_response(false, 'appointment_id and action are required');
    }
    
    $appointment_id = (int)$data['appointment_id'];
    $action = sanitize_input($data['action']);
    $doctor_id = get_user_id();
    
    if (!in_array($action, ['accept', 'reject'])) {
        json_response(false, 'Invalid action. Use "accept" or "reject"');
    }
    
    try {
        $pdo->beginTransaction();
        
        // Get appointment details
        $stmt = $pdo->prepare("SELECT * FROM appointment WHERE id = ? AND doctor_id = ?");
        $stmt->execute([$appointment_id, $doctor_id]);
        $appointment = $stmt->fetch();
        
        if (!$appointment) {
            $pdo->rollBack();
            json_response(false, 'Appointment not found or unauthorized');
        }
        
        if ($appointment['status'] !== 'Pending') {
            $pdo->rollBack();
            json_response(false, 'Appointment has already been responded to');
        }
        
        if ($action === 'accept') {
            $scheduled_datetime = $data['scheduled_datetime'] ?? $appointment['requested_datetime'];
            
            if (!validate_datetime($scheduled_datetime)) {
                $pdo->rollBack();
                json_response(false, 'Invalid scheduled datetime format');
            }
            
            // Check for overlapping accepted appointments
            $stmt = $pdo->prepare("
                SELECT id FROM appointment 
                WHERE doctor_id = ? 
                AND status = 'Accepted' 
                AND scheduled_datetime = ?
                AND id != ?
            ");
            $stmt->execute([$doctor_id, $scheduled_datetime, $appointment_id]);
            
            if ($stmt->fetch()) {
                $pdo->rollBack();
                json_response(false, 'You already have an accepted appointment at this time');
            }
            
            // Accept appointment
            $stmt = $pdo->prepare("
                UPDATE appointment 
                SET status = 'Accepted', scheduled_datetime = ?
                WHERE id = ?
            ");
            $stmt->execute([$scheduled_datetime, $appointment_id]);
            
            // Create notifications for both doctor and patient
            create_notification(
                $appointment['patient_id'],
                'appointment_accepted',
                "Your appointment has been accepted for " . $scheduled_datetime,
                'appointment',
                $appointment_id
            );
            
            create_notification(
                $doctor_id,
                'appointment_accepted',
                "You accepted an appointment scheduled for " . $scheduled_datetime,
                'appointment',
                $appointment_id
            );
            
            $message = 'Appointment accepted successfully';
            
        } else { // reject
            $stmt = $pdo->prepare("UPDATE appointment SET status = 'Rejected' WHERE id = ?");
            $stmt->execute([$appointment_id]);
            
            // Notify patient
            create_notification(
                $appointment['patient_id'],
                'appointment_rejected',
                'Your appointment request has been rejected',
                'appointment',
                $appointment_id
            );
            
            $message = 'Appointment rejected';
        }
        
        $pdo->commit();
        json_response(true, $message);
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Respond to appointment failed: " . $e->getMessage());
        json_response(false, 'Failed to respond to appointment');
    }
}

function complete_appointment() {
    global $pdo;
    require_role('doctor');
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    if (empty($data['appointment_id'])) {
        json_response(false, 'appointment_id is required');
    }
    
    $appointment_id = (int)$data['appointment_id'];
    $doctor_id = get_user_id();
    
    try {
        $stmt = $pdo->prepare("
            UPDATE appointment 
            SET status = 'Completed' 
            WHERE id = ? AND doctor_id = ? AND status = 'Accepted'
        ");
        $stmt->execute([$appointment_id, $doctor_id]);
        
        if ($stmt->rowCount() === 0) {
            json_response(false, 'Appointment not found or cannot be completed');
        }
        
        json_response(true, 'Appointment marked as completed');
        
    } catch (PDOException $e) {
        error_log("Complete appointment failed: " . $e->getMessage());
        json_response(false, 'Failed to complete appointment');
    }
}
