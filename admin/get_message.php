<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('location:../login.php');
}
require_once '../includes/db.php';

// Check admin authentication
if (!isset($_SESSION['admin_id'])) {
    header('HTTP/1.1 403 Forbidden');
    exit('Access denied');
}

if (!isset($_GET['id'])) {
    header('HTTP/1.1 400 Bad Request');
    exit('Message ID required');
}

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $stmt = $db->prepare("SELECT * FROM contact_messages WHERE id = ?");
    $stmt->bind_param("i", $_GET['id']);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if ($message = $result->fetch_assoc()) {
        // Mark message as read
        $update = $db->prepare("UPDATE contact_messages SET is_read = 1 WHERE id = ?");
        $update->bind_param("i", $_GET['id']);
        $update->execute();
        
        // Sanitize the output
        $message = array_map('htmlspecialchars', $message);
        
        header('Content-Type: application/json');
        echo json_encode($message);
    } else {
        header('HTTP/1.1 404 Not Found');
        echo json_encode(['error' => 'Message not found']);
    }
    
} catch (Exception $e) {
    header('HTTP/1.1 500 Internal Server Error');
    echo json_encode(['error' => 'Database error']);
} 