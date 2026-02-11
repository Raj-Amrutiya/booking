<?php
include_once '../includes/db.php';
include_once '../booking/Booking.php';
session_start();
if (!isset($_SESSION['user_id'])) {
    header('location:../login.php');
}

// At the top of the file, enable error reporting
ini_set('display_errors', 1);
ini_set('display_startup_errors', 1);
error_reporting(E_ALL);

$database = new Database();
$db = $database->getConnection();
$booking = new Booking($db);

// Handle booking confirmation
if (isset($_GET['action']) && $_GET['action'] == 'confirm' && isset($_GET['id'])) {
    $booking_id = $_GET['id'];
    $update_query = "UPDATE bookings SET status = 'confirmed' WHERE id = ?";
    $update_stmt = $db->prepare($update_query);
    $update_stmt->bind_param("i", $booking_id);

    if ($update_stmt->execute()) {
        echo "<p>Booking confirmed successfully!</p>";
    } else {
        echo "<p>Error confirming booking: " . $update_stmt->error . "</p>";
    }
}

// Handle booking cancellation
if (isset($_GET['action']) && $_GET['action'] == 'cancel' && isset($_GET['id'])) {
    $booking_id = $_GET['id'];
    
    // Debug information
    error_log("DEBUG: Cancel action triggered");
    error_log("DEBUG: Booking ID received: " . $booking_id);
    error_log("DEBUG: GET parameters: " . print_r($_GET, true));
    
    try {
        $update_query = "UPDATE bookings SET status = 'canceled' WHERE id = ?";
        error_log("DEBUG: SQL Query: " . $update_query);
        
        $update_stmt = $db->prepare($update_query);
        if (!$update_stmt) {
            error_log("DEBUG: Prepare failed: " . $db->error);
            throw new Exception("Prepare failed: " . $db->error);
        }
        
        $bind_result = $update_stmt->bind_param("i", $booking_id);
        if (!$bind_result) {
            error_log("DEBUG: Bind failed: " . $update_stmt->error);
            throw new Exception("Bind failed: " . $update_stmt->error);
        }
        
        $execute_result = $update_stmt->execute();
        error_log("DEBUG: Execute result: " . ($execute_result ? 'true' : 'false'));
        
        if ($execute_result) {
            error_log("DEBUG: Affected rows: " . $update_stmt->affected_rows);
            if ($update_stmt->affected_rows > 0) {
                $_SESSION['success_message'] = "Booking canceled successfully!";
                error_log("DEBUG: Booking successfully canceled");
            } else {
                $_SESSION['error_message'] = "No booking found with ID: " . $booking_id;
                error_log("DEBUG: No rows affected for booking ID: " . $booking_id);
            }
        } else {
            error_log("DEBUG: Execute failed: " . $update_stmt->error);
            $_SESSION['error_message'] = "Error canceling booking: " . $update_stmt->error;
        }
        
    } catch (Exception $e) {
        error_log("DEBUG: Exception caught: " . $e->getMessage());
        $_SESSION['error_message'] = "Error: " . $e->getMessage();
    }
    
    // Debug the redirect
    error_log("DEBUG: Redirecting to bookings_management.php");
    header("Location: bookings_management.php");
    exit();
}

// Search functionality
$search_query = "";
if (isset($_GET['search'])) {
    $search_query = $_GET['search'];
}

// Fetch bookings based on the search query, ordered by status
$query = "SELECT b.*, b.id as booking_id, s.*, u.username  as user_name, u.email as user_email 
          FROM bookings b 
          JOIN services s ON b.service_id = s.id 
          JOIN users u ON b.user_id = u.id 
          WHERE b.user_id LIKE ? OR b.service_id LIKE ? OR b.created_at LIKE ?
          ORDER BY b.status";
error_log("DEBUG: Main query: " . $query);
$search_param = "%" . $search_query . "%";
$stmt = $db->prepare($query);
if (!$stmt) {
    error_log("DEBUG: Main query prepare failed: " . $db->error);
} else {
    $bind_result = $stmt->bind_param("sss", $search_param, $search_param, $search_param);
    if (!$bind_result) {
        error_log("DEBUG: Main query bind failed: " . $stmt->error);
    }
    $execute_result = $stmt->execute();
    if (!$execute_result) {
        error_log("DEBUG: Main query execute failed: " . $stmt->error);
    }
    $result = $stmt->get_result();
    error_log("DEBUG: Number of rows returned: " . $result->num_rows);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <style>
        /* Base Layout */
        .container {
            max-width: 1200px;
            margin-left: 250px;
            padding: 20px;
        }

        /* Header Section */
        .header {
            background-color: #fff;
            padding: 20px 25px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }

        .header h2 {
            margin: 0;
            color: #333;
            font-size: 24px;
            font-weight: 600;
        }

        /* Search Section */
        .search-section {
            background-color: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
            margin-bottom: 25px;
        }

        .search-box {
            display: flex;
            gap: 15px;
            align-items: center;
        }

        .search-box input[type="text"] {
            flex: 1;
            padding: 12px 15px;
            border: 1px solid #ddd;
            border-radius: 6px;
            font-size: 14px;
        }

        .search-box button {
            padding: 12px 25px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
        }

        /* Content Section */
        .content-section {
            background-color: #fff;
            padding: 25px;
            border-radius: 8px;
            box-shadow: 0 2px 4px rgba(0,0,0,0.1);
        }

        /* Table Styles */
        .table-responsive {
            overflow-x: auto;
        }

        table {
            width: 100%;
            border-collapse: separate;
            border-spacing: 0;
        }

        th, td {
            padding: 15px;
            text-align: left;
            border-bottom: 1px solid #dee2e6;
        }

        th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #333;
        }

        /* Action Buttons */
        .btn {
            padding: 8px 16px;
            border-radius: 6px;
            font-size: 13px;
            font-weight: 500;
            cursor: pointer;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
            gap: 5px;
        }

        .btn-primary {
            background-color: #007bff;
            color: white;
        }

        .btn-success {
            background-color: #28a745;
            color: white;
        }

        .btn-danger {
            background-color: #dc3545;
            color: white;
        }

        /* Responsive Design */
        @media (max-width: 768px) {
            .container {
                margin-left: 0;
                padding: 15px;
            }

            .search-box {
                flex-direction: column;
            }

            .btn {
                width: 100%;
                justify-content: center;
            }
        }
    </style>
    <title>Manage Bookings</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
</head>
<body>
    <?php include 'sidebar.php'; ?>
    <div class="container">
        <div class="header">
            <h2>Manage Bookings</h2>
        </div>

        <div class="search-section">
            <h3>Search Bookings</h3>
            <form method="GET" action="" class="search-box">
                <input type="text" 
                       name="search" 
                       value="<?php echo htmlspecialchars($search_query); ?>" 
                       placeholder="Search by User ID, Service ID, or Date">
                <button type="submit">
                    <i class="fas fa-search"></i> Search
                </button>
            </form>
        </div>

        <div class="bookings-section">
            <h3>Current Bookings</h3>
            <?php
            // Check if there are bookings and display them
            if ($result->num_rows > 0) {
                echo "<table>";
                echo "<tr><th>Booking ID</th><th>User ID</th><th>Name</th><th>Service Type</th><th>Status</th><th>Actions</th></tr>";
                while ($row = $result->fetch_assoc()) {
                    echo "<tr>";
                    echo "<td>" . htmlspecialchars($row['booking_id']) . "</td>";
                    echo "<td class='customer-info'>
                            <span class='customer-name'>" . htmlspecialchars($row['user_name']) . "</span>
                            <span class='customer-email'>" . htmlspecialchars($row['user_email']) . "</span>
                          </td>";
                    echo "<td>
                            <span class='service-name'>" . htmlspecialchars($row['name']) . "</span>
                        </td>
                        <td>
                            <span class='service-type'>" . htmlspecialchars($row['service_type']) . "</span>
                          </td>";
                    echo "<td><span class='status-badge status-" . strtolower($row['status']) . "'>" 
                         . ucfirst($row['status']) . "</span></td>";
                    echo "<td class='action-buttons'>";
                    
                    if ($row['status'] == 'pending') {
                        error_log("DEBUG: Rendering buttons for booking ID: " . $row['id']);
                        echo "<a href='?action=confirm&id=" . $row['id'] . "' 
                                class='btn btn-confirm' 
                                onclick='return confirm(\"Are you sure you want to confirm this booking?\");'>
                                <i class='fas fa-check'></i> Confirm
                             </a>";
                        echo "<a href='?action=cancel&id=" . $row['id'] . "' 
                                class='btn btn-cancel' 
                                onclick='return confirm(\"Are you sure you want to cancel this booking?\");'>
                                <i class='fas fa-times'></i> Cancel
                             </a>";
                    }
                    
                    echo "</td>";
                    echo "</tr>";
                }
                echo "</table>";
            } else {
                echo "<p>No bookings found.</p>"; // Message if no bookings exist
            }
            ?>
        </div>
    </div>
</body>
</html>
