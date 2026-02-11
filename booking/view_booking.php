<?php
include_once '../includes/db.php';
include_once 'Booking.php';

$db = new Database();
$conn = $db->getConnection();
$booking = new Booking($conn);

if (isset($_GET['id'])) {
    $bookingId = $_GET['id'];
    $bookingDetails = $booking->viewBooking($bookingId);
    
    if ($bookingDetails) {
        // Add CSS styling
        echo '<style>
            .booking-container {
                max-width: 800px;
                margin: 20px auto;
                padding: 20px;
                background-color: #fff;
                border-radius: 8px;
                box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
                font-family: times new roman;
            }
            h2, h3, h4 {
                color: #2c3e50;
                margin-top: 20px;
                margin-bottom: 15px;
                border-bottom: 2px solid #eee;
                padding-bottom: 10px;
            }
            .details-section {
                background-color: #f8f9fa;
                padding: 15px;
                border-radius: 6px;
                margin-bottom: 20px;
            }
            .detail-row {
                display: flex;
                justify-content: space-between;
                padding: 8px 0;
                border-bottom: 1px solid #eee;
            }
            .detail-label {
                font-weight: bold;
                color: #566573;
                flex: 1;
            }
            .detail-value {
                flex: 2;
                color: #2c3e50;
            }
            .status-badge {
                display: inline-block;
                padding: 5px 10px;
                border-radius: 4px;
                font-weight: bold;
                background-color: #e8f5e9;
                color: #2e7d32;
            }
            .action-buttons {
                display: flex;
                gap: 15px;
                margin: 20px 0;
                justify-content: flex-end;
            }
            .action-button {
                display: inline-flex;
                align-items: center;
                padding: 10px 20px;
                border-radius: 4px;
                border: none;
                cursor: pointer;
                font-weight: 600;
                text-decoration: none;
                transition: background-color 0.3s;
            }
            .download-btn {
                background-color: #2ecc71;
                color: white;
            }
            .download-btn:hover {
                background-color: #27ae60;
            }
            .print-btn {
                background-color: #3498db;
                color: white;
            }
            .print-btn:hover {
                background-color: #2980b9;
            }
            .action-button i {
                margin-right: 8px;
            }
            @media print {
                .action-buttons {
                    display: none;
                }
                .booking-container {
                    box-shadow: none;
                }
            }
        </style>';

        // Add Font Awesome for icons
        echo '<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">';

        // Add html2pdf library
        echo '<script src="https://cdnjs.cloudflare.com/ajax/libs/html2pdf.js/0.10.1/html2pdf.bundle.min.js"></script>';
        
        echo '<div class="booking-container" id="booking-content">';
        
        echo "<h2>Booking Details</h2>";
        echo '<div class="details-section">';
        echo '<div class="detail-row"><span class="detail-label">Booking ID:</span><span class="detail-value">' . htmlspecialchars($bookingDetails['id']) . '</span></div>';
        echo '<div class="detail-row"><span class="detail-label">User ID:</span><span class="detail-value">' . htmlspecialchars($bookingDetails['user_id']) . '</span></div>';
        echo '<div class="detail-row"><span class="detail-label">Service ID:</span><span class="detail-value">' . htmlspecialchars($bookingDetails['service_id']) . '</span></div>';
        echo '<div class="detail-row"><span class="detail-label">Booking Date:</span><span class="detail-value">' . htmlspecialchars($bookingDetails['journey_date']) . '</span></div>';
        echo '<div class="detail-row"><span class="detail-label">Total Cost:</span><span class="detail-value">$' . number_format($bookingDetails['total_price'], 2) . '</span></div>';
        echo '<div class="detail-row"><span class="detail-label">Status:</span><span class="detail-value"><span class="status-badge">' . htmlspecialchars($bookingDetails['status']) . '</span></span></div>';
        echo '</div>';

        // Add User Details Section
        $userId = $bookingDetails['user_id'];
        $user_query = "SELECT * FROM users WHERE id = ?";
        $user_stmt = $conn->prepare($user_query);
        $user_stmt->bind_param("i", $userId);
        $user_stmt->execute();
        $user_result = $user_stmt->get_result();

        if ($user_result->num_rows > 0) {
            $userDetails = $user_result->fetch_assoc();
            echo "<h3>User Information</h3>";
            echo '<div class="details-section">';
            echo '<div class="detail-row"><span class="detail-label">Name:</span><span class="detail-value">' . htmlspecialchars($userDetails['username']) . '</span></div>';
            echo '<div class="detail-row"><span class="detail-label">Email:</span><span class="detail-value">' . htmlspecialchars($userDetails['email']) . '</span></div>';
            if (isset($userDetails['address'])) {
                echo '<div class="detail-row"><span class="detail-label">Address:</span><span class="detail-value">' . htmlspecialchars($userDetails['address']) . '</span></div>';
            }
            echo '</div>';
        }

        // Fetch service details using the service ID
        $serviceId = $bookingDetails['service_id'];
        $service_query = "SELECT * FROM services WHERE id = ?";
        $service_stmt = $conn->prepare($service_query);
        $service_stmt->bind_param("i", $serviceId);
        $service_stmt->execute();
        $service_result = $service_stmt->get_result();

        // Fetch route details using the service ID
        $route_query = "SELECT source, destination FROM routes WHERE service_id = ?";
        $route_stmt = $conn->prepare($route_query);
        $route_stmt->bind_param("i", $serviceId);
        $route_stmt->execute();
        $route_result = $route_stmt->get_result();

        if ($service_result->num_rows > 0) {
            $serviceDetails = $service_result->fetch_assoc();
            echo "<h3>Service Information</h3>";
            echo '<div class="details-section">';
            echo '<div class="detail-row"><span class="detail-label">Service Type:</span><span class="detail-value">' . htmlspecialchars(ucfirst($serviceDetails['service_type'])) . '</span></div>';
            echo '<div class="detail-row"><span class="detail-label">Service Name:</span><span class="detail-value">' . htmlspecialchars($serviceDetails['name']) . '</span></div>';
            echo '<div class="detail-row"><span class="detail-label">Service Price:</span><span class="detail-value">$' . number_format($serviceDetails['price'], 2) . '</span></div>';
            echo '</div>';

            // Display type-specific information
            switch($serviceDetails['service_type']) {
                case 'bus':
                case 'flight':
                case 'cab':
                case 'train':
                    if ($route_result->num_rows > 0) {
                        $routeDetails = $route_result->fetch_assoc();
                        echo "<h4>Transport Details</h4>";
                        echo '<div class="details-section">';
                        echo '<div class="detail-row"><span class="detail-label">From:</span><span class="detail-value">' . htmlspecialchars($routeDetails['source']) . '</span></div>';
                        echo '<div class="detail-row"><span class="detail-label">To:</span><span class="detail-value">' . htmlspecialchars($routeDetails['destination']) . '</span></div>';
                        echo '</div>';
                    }
                    break;

                case 'hotel':
                    echo "<h4>Hotel Details</h4>";
                    echo "Check-in Date: " . htmlspecialchars($bookingDetails['check_in_date']) . "<br>";
                    echo "Check-out Date: " . htmlspecialchars($bookingDetails['check_out_date']) . "<br>";
                    echo "Room Type: " . htmlspecialchars($bookingDetails['room_type']) . "<br>";
                    echo "Number of Rooms: " . htmlspecialchars($bookingDetails['rooms']) . "<br>";
                    echo "Number of Guests: " . htmlspecialchars($bookingDetails['guests']) . "<br>";
                    echo "Amenities: " . htmlspecialchars($bookingDetails['amenities']) . "<br>";
                    break;

                case 'pg':
                    echo "<h4>PG Accommodation Details</h4>";
                    echo "Start Date: " . htmlspecialchars($bookingDetails['start_date']) . "<br>";
                    echo "Duration (months): " . htmlspecialchars($bookingDetails['duration']) . "<br>";
                    echo "Room Type: " . htmlspecialchars($bookingDetails['room_type']) . "<br>";
                    echo "Meal Plan: " . htmlspecialchars($bookingDetails['meal_plan']) . "<br>";
                    echo "Sharing Type: " . htmlspecialchars($bookingDetails['sharing_type']) . "<br>";
                    break;

                case 'park':
                    echo "<h4>Park/Entertainment Details</h4>";
                    echo "Visit Date: " . htmlspecialchars($bookingDetails['visit_date']) . "<br>";
                    echo "Number of Visitors: " . htmlspecialchars($bookingDetails['visitors']) . "<br>";
                    echo "Package Type: " . htmlspecialchars($bookingDetails['package_type']) . "<br>";
                    echo "Additional Activities: " . htmlspecialchars($bookingDetails['activities']) . "<br>";
                    break;

                case 'restaurant':
                    echo "<h4>Restaurant Details</h4>";
                    echo "Reservation Date: " . htmlspecialchars($bookingDetails['reservation_date']) . "<br>";
                    echo "Reservation Time: " . htmlspecialchars($bookingDetails['reservation_time']) . "<br>";
                    echo "Number of Guests: " . htmlspecialchars($bookingDetails['guests']) . "<br>";
                    echo "Table Type: " . htmlspecialchars($bookingDetails['table_type']) . "<br>";
                    echo "Special Requests: " . htmlspecialchars($bookingDetails['special_requests']) . "<br>";
                    break;

                case 'tour_package':
                    echo "<h4>Tour Package Details</h4>";
                    echo "Start Date: " . htmlspecialchars($bookingDetails['start_date']) . "<br>";
                    echo "End Date: " . htmlspecialchars($bookingDetails['end_date']) . "<br>";
                    echo "Number of Travelers: " . htmlspecialchars($bookingDetails['travelers']) . "<br>";
                    echo "Package Type: " . htmlspecialchars($bookingDetails['package_type']) . "<br>";
                    echo "Included Services: " . htmlspecialchars($bookingDetails['included_services']) . "<br>";
                    break;

                default:
                    echo "<p>No additional details available for this service type.</p>";
            }
        } else {
            echo "Service not found.";
        }

        // Move action buttons to the bottom
        echo '<div class="action-buttons">';
        echo '<button onclick="handlePrint()" class="action-button print-btn"><i class="fas fa-print"></i> Print</button>';
        echo '<button onclick="downloadPDF()" class="action-button download-btn"><i class="fas fa-download"></i> Download PDF</button>';
        echo '</div>';

        echo '</div>'; // Close booking-container
    } else {
        echo "Booking not found.";
    }
} else {
    echo "No booking ID provided.";
}
?>

<script>
function handlePrint() {
    window.print();
}

function downloadPDF() {
    // Get the booking container
    const element = document.getElementById('booking-content');
    
    // Clone the element and remove the action buttons for the PDF
    const elementToConvert = element.cloneNode(true);
    const actionButtons = elementToConvert.querySelector('.action-buttons');
    if (actionButtons) {
        actionButtons.remove();
    }

    // Configure the PDF options
    const opt = {
        margin: 1,
        filename: 'booking-details.pdf',
        image: { type: 'jpeg', quality: 0.98 },
        html2canvas: { scale: 2 },
        jsPDF: { unit: 'in', format: 'letter', orientation: 'portrait' }
    };

    // Generate and download the PDF
    html2pdf().set(opt).from(elementToConvert).save();
}
</script>