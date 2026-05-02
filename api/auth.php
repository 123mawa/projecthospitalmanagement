<?php
// Authentication API endpoint

header('Content-Type: application/json');
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_helpers.php';
require_once __DIR__ . '/../includes/validation_helpers.php';

$pdo = getDbConnection();
$action = $_GET['action'] ?? '';

// Handle different authentication actions
switch ($action) {
    case 'register_patient':
        register_patient();
        break;
    
    case 'register_doctor':
        register_doctor();
        break;
    
    case 'login':
        login();
        break;
    
    case 'logout':
        logout();
        break;
    
    case 'check_session':
        check_session();
        break;
    
    case 'get_all_patients':
        get_all_patients();
        break;
    
    default:
        json_response(false, 'Invalid action');
}

function get_all_patients() {
    global $pdo;
    
    // Require admin authentication
    require_auth();
    require_role('admin');
    
    try {
        $stmt = $pdo->prepare("
            SELECT p.*, u.email, u.created_at
            FROM patient p
            JOIN user u ON p.user_id = u.id
            WHERE u.is_active = 1
            ORDER BY u.created_at DESC
        ");
        $stmt->execute();
        $patients = $stmt->fetchAll();
        
        json_response(true, 'Patients retrieved successfully', $patients);
    } catch (PDOException $e) {
        error_log("Get patients failed: " . $e->getMessage());
        json_response(false, 'Failed to retrieve patients');
    }
}

function register_patient() {
    global $pdo;
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields
    $required = ['name', 'gender', 'dob', 'contact', 'email', 'password'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            json_response(false, "Field '$field' is required");
        }
    }
    
    // Validate email
    if (!validate_email($data['email'])) {
        json_response(false, 'Invalid email format');
    }
    
    // Validate password
    if (!validate_password($data['password'])) {
        json_response(false, 'Password must be at least 6 characters');
    }
    
    // Validate date of birth
    if (!validate_date($data['dob'])) {
        json_response(false, 'Invalid date of birth format (use YYYY-MM-DD)');
    }
    
    // Sanitize inputs
    $name = sanitize_input($data['name']);
    $gender = sanitize_input($data['gender']);
    $dob = $data['dob'];
    $contact = sanitize_input($data['contact']);
    $email = sanitize_input($data['email']);
    $address = sanitize_input($data['address'] ?? '');
    $password_hash = hash_password($data['password']);
    
    try {
        $pdo->beginTransaction();
        
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM user WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $pdo->rollBack();
            json_response(false, 'Email already registered');
        }
        
        // Insert into user table
        $stmt = $pdo->prepare("INSERT INTO user (role, email, password_hash, is_active) VALUES ('patient', ?, ?, 1)");
        $stmt->execute([$email, $password_hash]);
        $user_id = $pdo->lastInsertId();
        
        // Insert into patient table
        $stmt = $pdo->prepare("INSERT INTO patient (user_id, name, gender, dob, contact, address) VALUES (?, ?, ?, ?, ?, ?)");
        $stmt->execute([$user_id, $name, $gender, $dob, $contact, $address]);
        
        $pdo->commit();
        
        json_response(true, 'Patient registered successfully', ['user_id' => $user_id]);
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Patient registration failed: " . $e->getMessage());
        json_response(false, 'Registration failed. Please try again.');
    }
}

function register_doctor() {
    global $pdo;
    
    $data = json_decode(file_get_contents('php://input'), true);
    
    // Validate required fields (no doctor_ref needed)
    $required = ['name', 'email', 'specialization', 'phone', 'password'];
    foreach ($required as $field) {
        if (empty($data[$field])) {
            json_response(false, "Field '$field' is required");
        }
    }
    
    // Validate email
    if (!validate_email($data['email'])) {
        json_response(false, 'Invalid email format');
    }
    
    // Validate password
    if (!validate_password($data['password'])) {
        json_response(false, 'Password must be at least 6 characters');
    }
    
    // Sanitize inputs
    $name = sanitize_input($data['name']);
    $email = sanitize_input($data['email']);
    $specialization = sanitize_input($data['specialization']);
    $phone = sanitize_input($data['phone']);
    $password_hash = hash_password($data['password']);
    
    // Generate doctor reference automatically (DR + timestamp + random)
    $doctor_ref = 'DR' . time() . rand(100, 999);
    
    try {
        $pdo->beginTransaction();
        
        // Check if email already exists
        $stmt = $pdo->prepare("SELECT id FROM user WHERE email = ?");
        $stmt->execute([$email]);
        if ($stmt->fetch()) {
            $pdo->rollBack();
            json_response(false, 'Email already registered');
        }
        
        // Insert into user table
        $stmt = $pdo->prepare("INSERT INTO user (role, email, password_hash, is_active) VALUES ('doctor', ?, ?, 1)");
        $stmt->execute([$email, $password_hash]);
        $user_id = $pdo->lastInsertId();
        
        // Insert into doctor table (not verified yet)
        $stmt = $pdo->prepare("INSERT INTO doctor (user_id, doctor_ref, name, email, specialization, phone, verified_by_admin) VALUES (?, ?, ?, ?, ?, ?, 0)");
        $stmt->execute([$user_id, $doctor_ref, $name, $email, $specialization, $phone]);
        
        $pdo->commit();
        
        json_response(true, 'Doctor registered successfully. Waiting for admin verification.', ['user_id' => $user_id, 'doctor_ref' => $doctor_ref]);
    } catch (PDOException $e) {
        $pdo->rollBack();
        error_log("Doctor registration failed: " . $e->getMessage());
        json_response(false, 'Registration failed. Please try again.');
    }
}

function login() {
    global $pdo;
    
    // Read input robustly: prefer JSON body, but fall back to form-encoded or $_POST.
    $rawInput = file_get_contents('php://input');
    $data = json_decode($rawInput, true);

    if (!is_array($data)) {
        // Try parsing as URL-encoded body (e.g., curl -d without JSON headers)
        parse_str($rawInput, $parsed);
        if (!empty($parsed)) {
            $data = $parsed;
        } elseif (!empty($_POST)) {
            $data = $_POST;
        } else {
            $data = [];
        }
    }

    // Validate required fields
    if (empty($data['email']) || empty($data['password'])) {
        json_response(false, 'Email and password are required');
    }

    $email = sanitize_input($data['email']);
    $password = $data['password'];
    
    try {
        // Get user from database
        $stmt = $pdo->prepare("SELECT id, role, email, password_hash, is_active FROM user WHERE email = ?");
        $stmt->execute([$email]);
        $user = $stmt->fetch();
        
        if (!$user) {
            json_response(false, 'Invalid email or password');
        }
        
        // Check if account is active
        if (!$user['is_active']) {
            json_response(false, 'Account is inactive. Please contact administrator.');
        }
        
        // Verify password
        if (!verify_password($password, $user['password_hash'])) {
            json_response(false, 'Invalid email or password');
        }
        
        // Set session
        set_user_session($user['id'], $user['role'], $user['email']);
        
        // Get additional user info based on role
        $user_data = [
            'user_id' => $user['id'],
            'role' => $user['role'],
            'email' => $user['email']
        ];
        
        if ($user['role'] === 'doctor') {
            $stmt = $pdo->prepare("SELECT name, specialization, verified_by_admin FROM doctor WHERE user_id = ?");
            $stmt->execute([$user['id']]);
            $doctor = $stmt->fetch();
            $user_data['name'] = $doctor['name'];
            $user_data['specialization'] = $doctor['specialization'];
            $user_data['verified'] = (bool)$doctor['verified_by_admin'];
        } elseif ($user['role'] === 'patient') {
            $stmt = $pdo->prepare("SELECT name FROM patient WHERE user_id = ?");
            $stmt->execute([$user['id']]);
            $patient = $stmt->fetch();
            $user_data['name'] = $patient['name'];
        }
        
        json_response(true, 'Login successful', $user_data);
    } catch (PDOException $e) {
        error_log("Login failed: " . $e->getMessage());
        json_response(false, 'Login failed. Please try again.');
    }
}

function logout() {
    destroy_user_session();
    json_response(true, 'Logout successful');
}

function check_session() {
    if (is_logged_in()) {
        json_response(true, 'Session active', [
            'user_id' => get_user_id(),
            'role' => get_user_role()
        ]);
    } else {
        json_response(false, 'No active session');
    }
}
