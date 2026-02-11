<?php
include_once '../includes/session.php';
include_once '../includes/db.php';

header('Content-Type: text/html; charset=utf-8');

$database = new Database();
$db = $database->getConnection();

$search = isset($_GET['search']) ? trim($_GET['search']) : '';

try {
    if (!empty($search)) {
        $search = "%{$search}%";
        $query = "SELECT * FROM feedback 
                 WHERE user_id LIKE ? 
                 OR comment LIKE ?";
        $stmt = $db->prepare($query);
        $stmt->bind_param("ss", $search, $search);
        $stmt->execute();
        $result = $stmt->get_result();
    } else {
        $query = "SELECT * FROM feedback";
        $result = $db->query($query);
    }

    if ($result && $result->num_rows > 0) {
        while ($row = $result->fetch_assoc()) {
            echo "<tr>";
            echo "<td>" . htmlspecialchars($row['id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['user_id']) . "</td>";
            echo "<td>" . htmlspecialchars($row['comment']) . "</td>";
            echo "<td>
                    <form method='POST' action='remove_feedback.php' style='display: inline;'>
                        <input type='hidden' name='feedback_id' value='" . $row['id'] . "'>
                        <button type='submit' class='delete-btn' onclick='return confirm(\"Are you sure you want to remove this feedback?\");'>
                            <i class='fas fa-trash'></i> Remove
                        </button>
                    </form>
                </td>";
            echo "</tr>";
        }
    } else {
        echo "<tr><td colspan='4' style='text-align: center;'>No feedback found.</td></tr>";
    }
} catch (Exception $e) {
    echo "<tr><td colspan='4' style='text-align: center;'>Error processing request</td></tr>";
}
?> 