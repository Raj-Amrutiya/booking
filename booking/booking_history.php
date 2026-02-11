<?php
session_start();
include_once '../includes/db.php';
include_once 'Booking.php';

// Check if user is logged in
if (!isset($_SESSION['user_id'])) {
    header('Location: ../login.php');
    exit();
}

// Create a new database connection
$database = new Database();
$db = $database->getConnection();

// Get the user ID from the session
$user_id = $_SESSION['user_id'];

// Prepare and execute the query to fetch booking history
$query = "SELECT b.*, b.id as booking_id, s.*, u.username  as user_name, u.email as user_email, b.total_price as total_cost 
          FROM bookings b 
          JOIN services s ON b.service_id = s.id 
          JOIN users u ON b.user_id = u.id 
          WHERE b.user_id = ?   
          ORDER BY b.status";
$stmt = $db->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../css/styles.css">
    <style>
        *{
            font-family: 'Times New Roman';;
        }
        .booking-table {
            width: 100%;
            border-collapse: collapse;
            margin: 20px 0;
        }
        
        .booking-table th,
        .booking-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }
        
        .booking-table th {
            background-color: #f5f5f5;
            font-weight: 600;
        }
        
        .status-badge {
            padding: 6px 12px;
            border-radius: 4px;
            font-size: 14px;
            font-weight: 500;
        }
        
        .status-pending {
            background-color: #fff3cd;
            color: #856404;
        }
        
        .status-confirmed {
            background-color: #d4edda;
            color: #155724;
        }
        
        .status-cancelled {
            background-color: #f8d7da;
            color: #721c24;
        }
        
        .action-btn {
            display: inline-block;
            padding: 6px 12px;
            margin: 0 5px;
            border-radius: 4px;
            text-decoration: none;
            color: #fff;
        }
        
        .view-btn {
            background-color: #007bff;
        }
        
        .cancel-btn {
            background-color: #dc3545;
        }
        
        .container {
            max-width: 1200px;
            margin: 0 auto;
            padding: 20px;
        }
        
        .back-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #007bff;
            color: #fff;
            text-decoration: none;
            border-radius: 4px;
            transition: background-color 0.3s ease;
        }
        
        .back-link:hover {
            background-color: #0056b3;
            text-decoration: none;
        }
        
        .no-bookings {
            text-align: center;
            padding: 40px;
            background-color: #f8f9fa;
            border-radius: 8px;
            margin: 20px 0;
        }
    </style>
    <title>Booking History</title>
</head>
<body>
    <?php include "../includes/header.php" ?> 
    <div class="container">
        <h2>Your Booking History</h2>

        <?php if (isset($_SESSION['message'])): ?>
            <div class="alert alert-<?php echo $_SESSION['message_type']; ?>">
                <?php 
                    echo htmlspecialchars($_SESSION['message']); 
                    unset($_SESSION['message']);
                    unset($_SESSION['message_type']);
                ?>
            </div>
        <?php endif; ?>

        <?php if ($result->num_rows > 0): ?>
            <table class="booking-table">
                <thead>
                    <tr>
                        <th>Booking ID</th>
                        <th>Service</th>
                        <th>Journey Date</th>
                        <th>Total Cost</th>
                        <th>Status</th>
                        <th>Actions</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while ($booking = $result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($booking['booking_id']); ?></td>
                            <td><?php echo htmlspecialchars($booking['name']); ?></td>
                            <td><?php echo htmlspecialchars(date('F j, Y H:i', strtotime($booking['journey_date']))); ?></td>
                            <td>$<?php echo htmlspecialchars(number_format($booking['total_cost'], 2)); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo strtolower($booking['status']); ?>">
                                    <?php echo htmlspecialchars(ucfirst($booking['status'])); ?>
                                </span>
                            </td>
                            <td>
                                <a href="view_booking.php?id=<?php echo htmlspecialchars($booking['booking_id']); ?>" 
                                   class="action-btn view-btn">View Details</a>
                                <?php if ($booking['status'] === 'pending'): ?>
                                    <a href="cancel_booking.php?id=<?php echo htmlspecialchars($booking['id']); ?>" 
                                       class="action-btn cancel-btn"
                                       onclick="return confirm('Are you sure you want to cancel this booking?');">
                                        Cancel
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        <?php else: ?>
            <div class="no-bookings">
                <p>You haven't made any bookings yet.</p>
            </div>
        <?php endif; ?>
        
        <a href="../index.php" class="back-link">← Back to Home</a>
    </div>

    <?php include "../includes/footer2.php" ?>
</body>
</html>