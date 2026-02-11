<?php
include_once '../includes/session.php';
include_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['feedback_id'])) {
    $database = new Database();
    $db = $database->getConnection();
    
    $feedback_id = intval($_POST['feedback_id']);
    
    $query = "DELETE FROM feedback WHERE id = ?";
    $stmt = $db->prepare($query);
    $stmt->bind_param("i", $feedback_id);
    
    if ($stmt->execute()) {
        header("Location: feedback_management.php?success=1");
    } else {
        header("Location: feedback_management.php?error=1");
    }
    exit();
} else {
    header("Location: feedback_management.php");
    exit();
}
?> 