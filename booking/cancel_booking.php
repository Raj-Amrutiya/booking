<?php
include_once '../includes/db.php';
include_once 'Booking.php';

$db = new Database();
$conn = $db->getConnection();
$booking = new Booking($conn);

if (isset($_GET['id'])) {
    $bookingId = $_GET['id'];
    if ($booking->cancelBooking($bookingId)) {
        echo "Booking canceled successfully!";
    } else {
        echo "Failed to cancel booking.";
    }
} else {
    echo "No booking ID provided.";
}
?>