<?php
include 'includes/db.php';
include 'includes/header.php';
session_start();
// Initialize database connection
$database = new Database();
$db = $database->getConnection();
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if($_POST['type'] == 'bus' || $_POST['type'] == 'flight' || $_POST['type'] == 'cab' || $_POST['type'] == 'train'){
    // POST form data
    $route_id = $_POST['route_id'];
    $schedule_id = $_POST['schedule_id'];
    $from = $_POST['from'];
    $to = $_POST['to'];
    $departure = $_POST['departure'];
    $arrival = $_POST['arrival'];
    $selected_seats = $_POST['selected_seats'];
    $total_price = $_POST['total_price'];
    } 
    else if($_POST['type'] == 'hotel' || $_POST['type'] == 'pg' || $_POST['type'] == 'park' || $_POST['type'] == 'citytour' || $_POST['type'] == 'cricket' || $_POST['type'] == 'bike' || $_POST['type'] == 'car_rental'){
        $route_id = $_POST['route_id'];
        $schedule_id = $_POST['venue_id'];
        $selected_seats = $_POST['venue_number'];
        $total_price = $_POST['price'];
    }
        $service_id = $_POST['service_id'];
        $journey_date = $_POST['date'] ?? date('Y-m-d');
        $price = $_POST['price'];
        $type = $_POST['type'];
        $service_name = $_POST['service_name'];
    $booking_reference = 'BK-' . date('Ymd') . '-' . substr(uniqid(), -4);
    // Set expiry time for pending booking (e.g., 15 minutes)
    $expiry_time = date('Y-m-d H:i:s', strtotime('+15 minutes'));

    // Create booking record
    $bookingQuery = "INSERT INTO bookings (user_id, route_id, schedule_id, service_id, journey_date, total_price, status, expiry_time, booking_reference) 
                     VALUES (?, ?, ?, ?, ?, ?, 'pending', ?, ?)";
    
    $stmt = $db->prepare($bookingQuery);
    $stmt->bind_param("iiissdss", $_SESSION['user_id'], $route_id, $schedule_id, $service_id, $journey_date, $total_price, $expiry_time, $booking_reference);
    
    if ($stmt->execute()) {
        // Get the correct booking ID using the insert_id
        $booking_id = $db->insert_id;

        // Check if selected_seats exists and is not empty
        if (!empty($selected_seats)) {
            // Prepare the seat insertion query
            $seatQuery = "INSERT INTO booking_seats (booking_id, seat_number) VALUES (?, ?)";
            $seatStmt = $db->prepare($seatQuery);
            
            if ($seatStmt === false) {
                die('Prepare failed: ' . $db->error);
            }

            // If selected_seats is a string (single seat), convert it to array
            if (!is_array($selected_seats)) {
                $selected_seats = array($selected_seats);
            }

            // Insert each seat
            foreach ($selected_seats as $seat) {
                if (!empty($seat)) {
                    if (!$seatStmt->bind_param("is", $booking_id, $seat)) {
                        echo "Binding parameters failed: " . $seatStmt->error . "<br>";
                    }
                    
                    if (!$seatStmt->execute()) {
                        echo "Execute failed: " . $seatStmt->error . "<br>";
                    } else {
                        echo "Successfully inserted seat: " . $seat . "<br>";
                    }
                }
            }
            
            $seatStmt->close();
        } else {
            echo "No seats selected<br>";
        }

        // Store booking ID in session for payment processing
        $_SESSION['pending_booking_id'] = $booking_id;
        
        // Redirect to payment page
        header("Location: passenger_details.php?booking_id=" . $booking_id . "&type=" . $type);
        exit();
    } else {
        echo '<div class="alert alert-danger">Error creating booking: ' . $stmt->error . '</div>';
    }
} else {
    echo "Invalid request method.";
    exit();
}

include 'includes/footer.php';
?>