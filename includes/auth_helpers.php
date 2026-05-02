<?php
// Authentication and session management helpers

require_once __DIR__ . '/config.php';

// Start session if not already started
function init_session() {
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
        
        // Session timeout check
        if (isset($_SESSION['last_activity']) && (time() - $_SESSION['last_activity'] > SESSION_LIFETIME)) {
            session_unset();
            session_destroy();
            session_start();
        }
        $_SESSION['last_activity'] = time();
    }
}

// Check if user is logged in
function is_logged_in() {
    init_session();
    return isset($_SESSION['user_id']) && isset($_SESSION['role']);
}

// Get current user ID
function get_user_id() {
    init_session();
    return $_SESSION['user_id'] ?? null;
}

// Get current user role
function get_user_role() {
    init_session();
    return $_SESSION['role'] ?? null;
}

// Set user session after login
function set_user_session($user_id, $role, $email) {
    init_session();
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user_id;
    $_SESSION['role'] = $role;
    $_SESSION['email'] = $email;
    $_SESSION['last_activity'] = time();
}

// Destroy user session (logout)
function destroy_user_session() {
    init_session();
    session_unset();
    session_destroy();
}

// Require authentication
function require_auth() {
    if (!is_logged_in()) {
        http_response_code(401);
        echo json_encode([
            'success' => false,
            'message' => 'Authentication required. Please login.'
        ]);
        exit;
    }
}

// Require specific role
function require_role($required_role) {
    require_auth();
    $role = get_user_role();
    
    if ($role !== $required_role) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Access denied. Insufficient permissions.'
        ]);
        exit;
    }
}

// Check if user has one of the allowed roles
function require_any_role($allowed_roles) {
    require_auth();
    $role = get_user_role();
    
    if (!in_array($role, $allowed_roles)) {
        http_response_code(403);
        echo json_encode([
            'success' => false,
            'message' => 'Access denied. Insufficient permissions.'
        ]);
        exit;
    }
}

// Generate CSRF token
function generate_csrf_token() {
    init_session();
    if (!isset($_SESSION['csrf_token'])) {
        $_SESSION['csrf_token'] = bin2hex(random_bytes(32));
    }
    return $_SESSION['csrf_token'];
}

// Verify CSRF token
function verify_csrf_token($token) {
    init_session();
    return isset($_SESSION['csrf_token']) && hash_equals($_SESSION['csrf_token'], $token);
}

// Hash password
function hash_password($password) {
    return password_hash($password, PASSWORD_BCRYPT);
}

// Verify password
function verify_password($password, $hash) {
    return password_verify($password, $hash);
}

// Send JSON response
function json_response($success, $message, $data = null) {
    // Clean any output that might have occurred
    if (ob_get_length()) {
        ob_clean();
    }
    
    header('Content-Type: application/json');
    $response = [
        'success' => $success,
        'message' => $message
    ];
    if ($data !== null) {
        $response['data'] = $data;
    }
    echo json_encode($response);
    
    // Flush output buffer
    if (ob_get_length()) {
        ob_end_flush();
    }
    exit;
}

// Sanitize output for HTML
function sanitize_output($value) {
    return htmlspecialchars($value, ENT_QUOTES, 'UTF-8');
}
