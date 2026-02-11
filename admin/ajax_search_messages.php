<?php
require_once '../includes/db.php';
include_once '../includes/session.php';

if (!isset($_SESSION['user_id'])) {
    header('location:../login.php');
}
// Ensure this is an AJAX request
if (!isset($_SERVER['HTTP_X_REQUESTED_WITH']) || strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) != 'xmlhttprequest') {
    exit('Direct access not permitted');
}

try {
    $database = new Database();
    $db = $database->getConnection();
    
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    
    if ($search) {
        $query = "SELECT * FROM contact_messages WHERE 
                  LOWER(name) LIKE LOWER(?) OR 
                  LOWER(email) LIKE LOWER(?) OR 
                  LOWER(subject) LIKE LOWER(?) OR 
                  LOWER(message) LIKE LOWER(?) 
                  ORDER BY submitted_at DESC";
        $search_param = "%$search%";
        $stmt = $db->prepare($query);
        $stmt->bind_param("ssss", $search_param, $search_param, $search_param, $search_param);
    } else {
        $query = "SELECT * FROM contact_messages ORDER BY submitted_at DESC";
        $stmt = $db->prepare($query);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
    $messages = [];
    while ($row = $result->fetch_assoc()) {
        $messages[] = [
            'id' => $row['id'],
            'submitted_at' => date('Y-m-d H:i', strtotime($row['submitted_at'])),
            'name' => htmlspecialchars($row['name']),
            'email' => htmlspecialchars($row['email']),
            'subject' => htmlspecialchars($row['subject']),
            'message' => htmlspecialchars(substr($row['message'], 0, 100)) . (strlen($row['message']) > 100 ? '...' : ''),
            'is_read' => $row['is_read']
        ];
    }
    
    header('Content-Type: application/json');
    echo json_encode(['success' => true, 'messages' => $messages]);
    
} catch (Exception $e) {
    header('Content-Type: application/json');
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
} 