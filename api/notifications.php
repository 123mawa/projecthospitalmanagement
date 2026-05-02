<?php
// Notifications API endpoint

header('Content-Type: application/json');
require_once __DIR__ . '/../includes/config.php';
require_once __DIR__ . '/../includes/db.php';
require_once __DIR__ . '/../includes/auth_helpers.php';
require_once __DIR__ . '/../includes/notification_helpers.php';

$pdo = getDbConnection();
$method = $_SERVER['REQUEST_METHOD'];
$action = $_GET['action'] ?? '';

if ($method === 'GET') {
    get_notifications();
} elseif ($method === 'PUT' && $action === 'mark_read') {
    mark_read();
} else {
    json_response(false, 'Invalid request');
}

function get_notifications() {
    global $pdo;
    require_auth();
    
    $user_id = get_user_id();
    $unread_only = isset($_GET['unread_only']) ? (bool)$_GET['unread_only'] : false;
    
    try {
        $query = "SELECT * FROM notification WHERE user_id = ?";
        $params = [$user_id];
        
        if ($unread_only) {
            $query .= " AND is_read = 0";
        }
        
        $query .= " ORDER BY created_at DESC LIMIT 50";
        
        $stmt = $pdo->prepare($query);
        $stmt->execute($params);
        $notifications = $stmt->fetchAll();
        
        // Get unread count
        $unread_count = get_unread_count($user_id);
        
        json_response(true, 'Notifications retrieved successfully', [
            'notifications' => $notifications,
            'unread_count' => $unread_count
        ]);
        
    } catch (PDOException $e) {
        error_log("Get notifications failed: " . $e->getMessage());
        json_response(false, 'Failed to retrieve notifications');
    }
}

function mark_read() {
    global $pdo;
    require_auth();
    
    $data = json_decode(file_get_contents('php://input'), true);
    $user_id = get_user_id();
    
    try {
        if (!empty($data['notification_id'])) {
            // Mark specific notification as read
            $notification_id = (int)$data['notification_id'];
            mark_notification_read($notification_id, $user_id);
            json_response(true, 'Notification marked as read');
        } elseif (isset($data['mark_all'])) {
            // Mark all notifications as read
            mark_all_notifications_read($user_id);
            json_response(true, 'All notifications marked as read');
        } else {
            json_response(false, 'notification_id or mark_all parameter required');
        }
        
    } catch (Exception $e) {
        error_log("Mark read failed: " . $e->getMessage());
        json_response(false, 'Failed to mark notification as read');
    }
}
