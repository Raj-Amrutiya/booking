<?php
class Booking {
    private $conn;

    public function __construct($db) {
        $this->conn = $db;
    }

    public function createBooking($user_id, $service_id, $date, $promotion_code = null, $booking_amount) {
        // Initialize discount
        $discount = 0;
        $expiry_time = time() + 200;
        // Check if the promotion code is valid and apply any discounts
        if ($promotion_code) {
            $query = "SELECT discount FROM promotions WHERE code = ? AND is_active = 1";
            $stmt = $this->conn->prepare($query);
            $stmt->bind_param("s", $promotion_code);
            $stmt->execute();
            $result = $stmt->get_result();
    
            if ($result->num_rows > 0) {
                $promo = $result->fetch_assoc();
                $discount = $promo['discount']; // Assume discount is a percentage
            }
        }
       
        // Insert booking into the database
        $query = "INSERT INTO bookings (user_id, service_id, date, discount, price, expiry_time) VALUES (?, ?, ?, ?, ?, ?)";
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("iisids", $user_id, $service_id, $date, $discount, $booking_amount, $expiry_time);
        
        // Execute the statement and return the result
        return $stmt->execute();
    }

    public function viewBooking($bookingId) {
        $query = "SELECT b.*, s.name as service_name, s.service_type, s.price as service_price
                  FROM bookings b 
                  LEFT JOIN services s ON b.service_id = s.id 
                  WHERE b.id = ?";
        
        $stmt = $this->conn->prepare($query);
        $stmt->bind_param("i", $bookingId);
        $stmt->execute();
        $result = $stmt->get_result();
        
        return $result->fetch_assoc();
    }

    public function cancelBooking($bookingId) {
        $query = "DELETE FROM bookings WHERE id = '$bookingId'";
        return $this->conn->query($query);
    }
}
?>