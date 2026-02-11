<?php
session_start();
include_once '../../includes/db.php';
include "../includes/session.php";

$database = new Database();
$db = $database->getConnection();
// Assuming you have a services table
$query = "SELECT * FROM services where id = $service_id";
$result = $db->query($query);

if ($result->num_rows > 0) {
    while ($service = $result->fetch_assoc()) {
        echo "<h3>" . htmlspecialchars($service['service_type']) . "</h3>";
        echo '<form method="POST" action="">
                <input type="hidden" name="service_id" value="' . $service['id'] . '">
                <textarea name="feedback" required placeholder="Your feedback..."></textarea><br>
                <input type="submit" value="Submit Feedback">
              </form>';
    }
} else {
    echo "No services available.";
}

// Handle feedback submission
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['feedback'])) {
    $service_id = $_POST['service_id'];
    $user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : null; // Get user ID from session
    $feedback = $_POST['feedback'];

    if ($user_id && !empty($feedback)) {
        // Insert the feedback into the database
        $insert_query = "INSERT INTO feedback (service_id, user_id, comment) VALUES (?, ?, ?)";
        $insert_stmt = $db->prepare($insert_query);
        $insert_stmt->bind_param("iis", $service_id, $user_id, $feedback);

        if ($insert_stmt->execute()) {
            echo "Feedback submitted successfully!";
        } else {
            echo "Error submitting feedback.";
        }
    } else {
        echo "Please log in to submit feedback.";
    }
}
?>
