<?php
// Input validation helpers

// Validate email
function validate_email($email) {
    return filter_var($email, FILTER_VALIDATE_EMAIL) !== false;
}

// Validate phone number (basic)
function validate_phone($phone) {
    return preg_match('/^[0-9]{10}$/', $phone);
}

// Validate password strength
function validate_password($password) {
    // At least 6 characters
    return strlen($password) >= 6;
}

// Validate date format (YYYY-MM-DD)
function validate_date($date) {
    $d = DateTime::createFromFormat('Y-m-d', $date);
    return $d && $d->format('Y-m-d') === $date;
}

// Validate datetime format (YYYY-MM-DD HH:MM:SS)
function validate_datetime($datetime) {
    $d = DateTime::createFromFormat('Y-m-d H:i:s', $datetime);
    return $d && $d->format('Y-m-d H:i:s') === $datetime;
}

// Sanitize string input
function sanitize_input($input) {
    return trim(strip_tags($input));
}

// Validate file upload
function validate_file_upload($file) {
    if (!isset($file['error']) || is_array($file['error'])) {
        return ['valid' => false, 'message' => 'Invalid file upload.'];
    }
    
    if ($file['error'] !== UPLOAD_ERR_OK) {
        return ['valid' => false, 'message' => 'File upload error.'];
    }
    
    if ($file['size'] > MAX_FILE_SIZE) {
        return ['valid' => false, 'message' => 'File size exceeds maximum allowed size (5MB).'];
    }
    
    $ext = strtolower(pathinfo($file['name'], PATHINFO_EXTENSION));
    if (!in_array($ext, ALLOWED_FILE_TYPES)) {
        return ['valid' => false, 'message' => 'Invalid file type. Only PDF, PNG, and JPG files are allowed.'];
    }
    
    return ['valid' => true, 'extension' => $ext];
}

// Generate safe filename
function generate_safe_filename($original_name) {
    $ext = strtolower(pathinfo($original_name, PATHINFO_EXTENSION));
    return uniqid() . '_' . time() . '.' . $ext;
}
