<?php
// Setup Process Script - Handles database creation and initial setup

header('Content-Type: application/json');

$action = $_GET['action'] ?? '';

// Database configuration
define('DB_HOST', 'localhost');
define('DB_USER', 'root');
define('DB_PASS', '');
define('DB_NAME', 'hospital_management');

function json_response($success, $message, $data = null) {
    echo json_encode([
        'success' => $success,
        'message' => $message,
        'data' => $data
    ]);
    exit;
}

// Create database
if ($action === 'create_db') {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Drop existing database if exists
        $pdo->exec("DROP DATABASE IF EXISTS " . DB_NAME);
        
        // Create new database
        $pdo->exec("CREATE DATABASE " . DB_NAME . " CHARACTER SET utf8mb4 COLLATE utf8mb4_unicode_ci");
        
        json_response(true, "✅ Database 'hospital_management' created successfully");
    } catch (PDOException $e) {
        json_response(false, "Database creation failed: " . $e->getMessage());
    }
}

// Create tables
elseif ($action === 'create_tables') {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Read and execute the SQL file
        $sqlFile = __DIR__ . '/hospital_database_backup.sql';
        
        if (file_exists($sqlFile)) {
            $sql = file_get_contents($sqlFile);
            $pdo->exec($sql);
            json_response(true, "✅ All tables created successfully from backup file");
        } else {
            // Create tables manually if backup doesn't exist
                // Support multiple possible filenames so the installer works with the repository's `database.sql` as well as
                // the originally expected `hospital_database_backup.sql` or a fallback `database_schema.sql`.
                $candidates = [
                    __DIR__ . '/hospital_database_backup.sql',
                    __DIR__ . '/database.sql',
                    __DIR__ . '/database_schema.sql'
                ];

                $usedFile = null;
                foreach ($candidates as $f) {
                    if (file_exists($f)) {
                        $usedFile = $f;
                        break;
                    }
                }

                if ($usedFile) {
                    $sql = file_get_contents($usedFile);
                    if ($sql === false || trim($sql) === '') {
                        json_response(false, "SQL file found but it's empty or unreadable: " . basename($usedFile));
                    }
                    $pdo->exec($sql);
                    json_response(true, "✅ All tables created successfully from '" . basename($usedFile) . "'");
                } else {
                    json_response(false, "SQL schema file not found (looked for hospital_database_backup.sql, database.sql, database_schema.sql)");
                }
        }
        
    } catch (PDOException $e) {
        json_response(false, "Table creation failed: " . $e->getMessage());
    }
}

// Create admin account
elseif ($action === 'create_admin') {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        // Check if admin already exists
        $stmt = $pdo->prepare("SELECT id FROM user WHERE email = 'admin@hospital.com'");
        $stmt->execute();
        
        if ($stmt->fetch()) {
            json_response(true, "✅ Admin account already exists");
        }
        
        // Create admin user
        $passwordHash = password_hash('admin123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO user (role, email, password_hash, is_active, created_at) VALUES ('admin', 'admin@hospital.com', ?, 1, NOW())");
        $stmt->execute([$passwordHash]);
        
        json_response(true, "✅ Admin account created (admin@hospital.com / admin123)");
        
    } catch (PDOException $e) {
        json_response(false, "Admin creation failed: " . $e->getMessage());
    }
}

// Create sample data
elseif ($action === 'create_samples') {
    try {
        $pdo = new PDO("mysql:host=" . DB_HOST . ";dbname=" . DB_NAME, DB_USER, DB_PASS);
        $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);
        
        $pdo->beginTransaction();
        
        // Create test doctor
        $passwordHash = password_hash('doctor123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO user (role, email, password_hash, is_active, created_at) VALUES ('doctor', 'doctor@test.com', ?, 1, NOW())");
        $stmt->execute([$passwordHash]);
        $doctorUserId = $pdo->lastInsertId();
        
        $stmt = $pdo->prepare("INSERT INTO doctor (user_id, doctor_ref, name, email, specialization, phone, verified_by_admin) VALUES (?, 'DR001', 'Dr. Test Doctor', 'doctor@test.com', 'General Physician', '1234567890', 1)");
        $stmt->execute([$doctorUserId]);
        
        // Create test patient
        $passwordHash = password_hash('patient123', PASSWORD_DEFAULT);
        $stmt = $pdo->prepare("INSERT INTO user (role, email, password_hash, is_active, created_at) VALUES ('patient', 'patient@test.com', ?, 1, NOW())");
        $stmt->execute([$passwordHash]);
        $patientUserId = $pdo->lastInsertId();
        
        $stmt = $pdo->prepare("INSERT INTO patient (user_id, name, email, phone, date_of_birth, gender, address) VALUES (?, 'Test Patient', 'patient@test.com', '0987654321', '1990-01-01', 'Male', '123 Test Street')");
        $stmt->execute([$patientUserId]);
        
        // Create sample shop
        $stmt = $pdo->prepare("INSERT INTO shop (name, location, contact_number, email, is_active) VALUES ('Main Pharmacy', 'Ground Floor', '1234567890', 'pharmacy@hospital.com', 1)");
        $stmt->execute();
        $shopId = $pdo->lastInsertId();
        
        // Create sample medicines
        $medicines = [
            ['Paracetamol 500mg', 'Tablet', 'Pain reliever and fever reducer', 1000, 5.00],
            ['Amoxicillin 250mg', 'Capsule', 'Antibiotic', 500, 15.00],
            ['Ibuprofen 400mg', 'Tablet', 'Pain and inflammation relief', 800, 8.00],
            ['Cetirizine 10mg', 'Tablet', 'Antihistamine for allergies', 600, 3.00],
            ['Omeprazole 20mg', 'Capsule', 'Reduces stomach acid', 400, 12.00]
        ];
        
        $stmt = $pdo->prepare("INSERT INTO medicine (name, type, description, stock_quantity, price_per_unit, shop_id) VALUES (?, ?, ?, ?, ?, ?)");
        foreach ($medicines as $med) {
            $stmt->execute([...$med, $shopId]);
        }
        
        $pdo->commit();
        
        json_response(true, "✅ Sample data created (test doctor, patient, shop, and medicines)");
        
    } catch (PDOException $e) {
        $pdo->rollBack();
        json_response(false, "Sample data creation failed: " . $e->getMessage());
    }
}

else {
    json_response(false, "Invalid action");
}
