<?php
include_once '../includes/db.php';

session_start();
if (!isset($_SESSION['user_id'])) {
    header('location:../login.php');
}
$database = new Database();
$db = $database->getConnection();

$search = isset($_GET['search']) ? "%" . $_GET['search'] . "%" : "%";
$query = "SELECT * FROM promotions WHERE code LIKE ?";
$stmt = $db->prepare($query);
$stmt->bind_param("s", $search);
$stmt->execute();
$result = $stmt->get_result();

$promotions = [];
while ($row = $result->fetch_assoc()) {
    $promotions[] = [
        'id' => $row['id'],
        'code' => $row['code'],
        'discount' => $row['discount'],
        'is_active' => $row['is_active']
    ];
}

header('Content-Type: application/json');
echo json_encode($promotions); 