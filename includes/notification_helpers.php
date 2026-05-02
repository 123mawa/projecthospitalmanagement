<?php
// Notification management helpers

require_once __DIR__ . '/db.php';

// Create a notification
function create_notification($user_id, $type, $message, $related_type = null, $related_id = null) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("
            INSERT INTO notification (user_id, type, message, related_type, related_id, is_read, created_at)
            VALUES (?, ?, ?, ?, ?, 0, NOW())
        ");
        $stmt->execute([$user_id, $type, $message, $related_type, $related_id]);
        return true;
    } catch (PDOException $e) {
        error_log("Failed to create notification: " . $e->getMessage());
        return false;
    }
}

// Get unread notification count for user
function get_unread_count($user_id) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("SELECT COUNT(*) as count FROM notification WHERE user_id = ? AND is_read = 0");
        $stmt->execute([$user_id]);
        $result = $stmt->fetch();
        return $result['count'] ?? 0;
    } catch (PDOException $e) {
        error_log("Failed to get unread count: " . $e->getMessage());
        return 0;
    }
}

// Mark notification as read
function mark_notification_read($notification_id, $user_id) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("UPDATE notification SET is_read = 1 WHERE id = ? AND user_id = ?");
        $stmt->execute([$notification_id, $user_id]);
        return true;
    } catch (PDOException $e) {
        error_log("Failed to mark notification as read: " . $e->getMessage());
        return false;
    }
}

// Mark all notifications as read for user
function mark_all_notifications_read($user_id) {
    try {
        $pdo = getDbConnection();
        $stmt = $pdo->prepare("UPDATE notification SET is_read = 1 WHERE user_id = ?");
        $stmt->execute([$user_id]);
        return true;
    } catch (PDOException $e) {
        error_log("Failed to mark all notifications as read: " . $e->getMessage());
        return false;
    }
}
