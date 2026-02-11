<?php
include_once '../includes/db.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header('location:../login.php');
}
$database = new Database();
$db = $database->getConnection();

$search_query = isset($_GET['search']) ? trim($_GET['search']) : '';

// Fetch services based on the search query
$query = "SELECT * FROM services WHERE name LIKE ? OR service_type LIKE ?";
$search_param = "%" . $search_query . "%";
$stmt = $db->prepare($query);
$stmt->bind_param("ss", $search_param, $search_param);
$stmt->execute();
$result = $stmt->get_result();

if ($result->num_rows > 0) {
    echo "<ul class='services-list'>";
    while ($row = $result->fetch_assoc()) {
        echo "<li class='service-item'>";
        echo "<div class='service-info'>";
        echo "Service ID: " . htmlspecialchars($row['id']) . " - Name: " . htmlspecialchars($row['name']) . " - Price: $" . number_format($row['price'], 2);
        echo "</div>";
        echo "<div class='service-actions'>";
        echo "<a href='service_add.php?action=edit&id=" . $row['id'] . "' class='action-link edit-link'>Edit</a>";
        echo "<a href='?action=delete&id=" . $row['id'] . "' onclick='return confirm(\"Are you sure you want to delete this service?\");' class='action-link delete-link'>Delete</a>";
        echo "</div>";
        echo "</li>";
    }
    echo "</ul>";
} else {
    echo "<p>No services found.</p>";
}
?> 