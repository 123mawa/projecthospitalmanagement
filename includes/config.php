<?php
// Configuration file for Hospital Management System

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'hospital_management');

// Session configuration
define('SESSION_LIFETIME', 1800); // 30 minutes

// File upload configuration
define('UPLOAD_DIR', __DIR__ . '/../uploads/');
define('MAX_FILE_SIZE', 5 * 1024 * 1024); // 5MB
define('ALLOWED_FILE_TYPES', ['pdf', 'png', 'jpg', 'jpeg']);

// Application settings
define('MAX_SHOPS', 5);
define('TIMEZONE', 'Asia/Kolkata');

// Set timezone
date_default_timezone_set(TIMEZONE);

// Error reporting (disable in production)
ini_set('display_errors', 1);
error_reporting(E_ALL);
