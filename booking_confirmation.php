<?php
session_start();
include 'includes/db.php';
include 'includes/header.php';

// Enable error reporting for debugging
error_reporting(E_ALL);
ini_set('display_errors', 1);

$database = new Database();
$db = $database->getConnection();

$booking_id = $_GET['id'];
$booking_type = $_GET['type'];

// Define booking types
$transport_types = ['train', 'flight', 'bus', 'cab'];
$other_types = ['hotel', 'pg', 'park', 'citytour', 'cricket', 'bike', 'car_rental'];

if (in_array($booking_type, $transport_types)) {
    // Get transport booking details
    $booking_query = $db->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
    $booking_query->bind_param("ii", $booking_id, $_SESSION['user_id']);
    $booking_query->execute();
    $booking = $booking_query->get_result()->fetch_assoc();

    // Get booking seats
    $seats_query = $db->prepare("SELECT * FROM booking_seats WHERE booking_id = ?");
    $seats_query->bind_param("i", $booking_id);
    $seats_query->execute();
    $seats_result = $seats_query->get_result();
    $seats = [];
    while ($seat = $seats_result->fetch_assoc()) {
        $seats[] = $seat;
    }

    // Get route details
    $route_query = $db->prepare("SELECT * FROM routes WHERE id = ?");
    $route_query->bind_param("i", $booking['route_id']);
    $route_query->execute();
    $route = $route_query->get_result()->fetch_assoc();

    // Get schedule details
    $schedule_query = $db->prepare("SELECT * FROM schedules WHERE id = ?");
    $schedule_query->bind_param("i", $booking['schedule_id']);
    $schedule_query->execute();
    $schedule = $schedule_query->get_result()->fetch_assoc();

} elseif (in_array($booking_type, $other_types)) {
    // Get other booking details
    $booking_query = $db->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
    $booking_query->bind_param("ii", $booking_id, $_SESSION['user_id']);
    $booking_query->execute();
    $booking = $booking_query->get_result()->fetch_assoc();
    if (!$booking || empty($booking['booking_reference'])) {
        // Generate booking reference
        $booking_reference = 'PNR' . date('Ymd') . str_pad($booking_id, 4, '0', STR_PAD_LEFT);
        
        // Update the booking with the new reference
        $update_query = $db->prepare("UPDATE bookings SET booking_reference = ? WHERE id = ?");
        $update_query->bind_param("si", $booking_reference, $booking_id);
        $update_query->execute();
        
        // Update the booking array
        $booking['booking_reference'] = $booking_reference;
    }

    // Get venue details
    $venue_query = $db->prepare("SELECT * FROM venue WHERE id = ?");
    $venue_query->bind_param("i", $booking['schedule_id']); // Using schedule_id as venue_id
    $venue_query->execute();
    $venue = $venue_query->get_result()->fetch_assoc();

    // Initialize these variables to prevent undefined variable errors
    $route = null;
    $schedule = null;
    $seats = [];

} else {
    // Invalid booking type
    $_SESSION['error'] = "Invalid booking type.";
    
    exit();
}

// Get service details (common for both types)
$service_query = $db->prepare("SELECT * FROM services WHERE id = ?");
$service_query->bind_param("i", $booking['service_id']);
$service_query->execute();
$service = $service_query->get_result()->fetch_assoc();

// Debug output
echo "<!-- Debug Info:
Booking Type: " . $booking_type . "
Booking: " . print_r($booking, true) . "
Seats: " . print_r($seats, true) . "
Route: " . print_r($route, true) . "
Schedule: " . print_r($schedule, true) . "
Service: " . print_r($service, true);
if (isset($venue)) {
    echo "Venue: " . print_r($venue, true);
}
echo "-->";

?>

<div class="container my-5">
    <!-- Success Message -->
    <?php if (isset($_SESSION['success'])): ?>
        <div class="alert alert-success alert-dismissible fade show" role="alert">
            <?php 
            echo $_SESSION['success'];
            unset($_SESSION['success']);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
        </div>
    <?php endif; ?>

    <!-- Booking Confirmation Card -->
    <div class="card mb-4">
        <div class="card-header bg-success text-white">
            <div class="d-flex justify-content-between align-items-center">
                <h3 class="mb-0">Booking Confirmed</h3>
                <span class="badge bg-white text-success">PNR: <?php echo isset($booking['booking_reference']) ? htmlspecialchars($booking['booking_reference']) : 'Not Available'; ?></span>
            </div>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <h5>Details</h5>
                    <table class="table table-borderless">
                        <?php if (in_array($booking_type, ['train', 'flight', 'bus', 'cab'])): ?>
                            <!-- Transport Booking Details -->
                            <tr>
                                <td><strong>From:</strong></td>
                                <td><?php echo isset($route['source']) ? htmlspecialchars($route['source']) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>To:</strong></td>
                                <td><?php echo isset($route['destination']) ? htmlspecialchars($route['destination']) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Date:</strong></td>
                                <td><?php echo isset($booking['journey_date']) ? date('d M Y', strtotime($booking['journey_date'])) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Departure:</strong></td>
                                <td><?php echo isset($schedule['departure_time']) ? date('h:i A', strtotime($schedule['departure_time'])) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Arrival:</strong></td>
                                <td><?php echo isset($schedule['arrival_time']) ? date('h:i A', strtotime($schedule['arrival_time'])) : 'N/A'; ?></td>
                            </tr>
                        <?php elseif (in_array($booking_type, ['hotel', 'pg'])): ?>
                            <!-- Hotel/PG Booking Details -->
                            <tr>
                                <td><strong>Check-in:</strong></td>
                                <td><?php echo isset($booking['check_in']) ? date('d M Y', strtotime($booking['check_in'])) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Check-out:</strong></td>
                                <td><?php echo isset($booking['check_out']) ? date('d M Y', strtotime($booking['check_out'])) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Room Type:</strong></td>
                                <td><?php echo isset($venue['room_type']) ? htmlspecialchars($venue['room_type']) : 'N/A'; ?></td>
                            </tr>
                        <?php elseif (in_array($booking_type, ['park', 'citytour'])): ?>
                            <!-- Park/City Tour Booking Details -->
                            <tr>
                                <td><strong>Visit Date:</strong></td>
                                <td><?php echo isset($booking['journey_date']) ? date('d M Y', strtotime($booking['journey_date'])) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Number of Visitors:</strong></td>
                                <td><?php echo isset($booking['number_of_visitors']) ? htmlspecialchars($booking['number_of_visitors']) : 'N/A'; ?></td>
                            </tr>
                        <?php elseif ($booking_type === 'cricket'): ?>
                            <!-- Cricket Booking Details -->
                            <tr>
                                <td><strong>Play Date:</strong></td>
                                <td><?php echo isset($booking['journey_date']) ? date('d M Y', strtotime($booking['journey_date'])) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Time Slot:</strong></td>
                                <td><?php echo isset($venue['time_slot']) ? htmlspecialchars($venue['time_slot']) : 'N/A'; ?></td>
                            </tr>
                        <?php elseif (in_array($booking_type, ['bike', 'car_rental'])): ?>
                            <!-- Vehicle Rental Booking Details -->
                            <tr>
                                <td><strong>Pickup Date:</strong></td>
                                <td><?php echo isset($booking['created_at']) ? date('d M Y', strtotime($booking['created_at'])) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Return Date:</strong></td>
                                <td><?php echo isset($booking['expiry_time']) ? date('d M Y', strtotime($booking['expiry_time'])) : 'N/A'; ?></td>
                            </tr>
                            <tr>
                                <td><strong>Vehicle Number:</strong></td>
                                <td><?php echo isset($venue['number']) ? htmlspecialchars($venue['number']) : 'N/A'; ?></td>
                            </tr>
                        <?php endif; ?>
                        
                        <!-- Common Details for All Types -->
                        <tr>
                            <td><strong>Service:</strong></td>
                            <td><?php echo isset($service['name']) ? htmlspecialchars($service['name']) : 'N/A'; ?> 
                                (<?php echo isset($service['service_type']) ? ucfirst(htmlspecialchars($service['service_type'])) : 'N/A'; ?>)</td>
                        </tr>
                        <tr>
                            <td><strong>Status:</strong></td>
                            <td>
                                <?php if ($booking['payment_status'] === 'paid'): ?>
                                    <span class="badge bg-success">Confirmed</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">Pending</span>
                                <?php endif; ?>
                            </td>
                        </tr>
                    </table>
                </div>
                <div class="col-md-6">
                    <h5>Payment Details</h5>
                    <table class="table table-borderless">
                        <tr>
                            <td><strong>Total Amount:</strong></td>
                            <td>₹<?php echo number_format($booking['total_price'], 2); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Booking Date:</strong></td>
                            <td><?php echo date('d M Y h:i A', strtotime($booking['created_at'])); ?></td>
                        </tr>
                        <tr>
                            <td><strong>Payment Status:</strong></td>
                            <td>
                                <?php if ($booking['payment_status'] === 'paid'): ?>
                                    <span class="badge bg-success">Paid</span>
                                <?php else: ?>
                                    <span class="badge bg-warning">Pending</span>
                                    <a href="wallet/wallet.php?booking_id=<?php echo $booking['id']; ?>&type=<?php echo $booking_type; ?>" 
                                       class="btn btn-primary btn-sm ms-2">
                                        Pay with Wallet
                                    </a>
                                <?php endif; ?>
                            </td>
                        </tr>
                        <tr>
                            <td><strong>Booking Reference:</strong></td>
                            <td><?php echo htmlspecialchars($booking['booking_reference']); ?></td>
                        </tr>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <?php if (in_array($booking_type, $transport_types)): ?>
    <!-- Passenger Details Card (Only for transport bookings) -->
    <div class="card mb-4">
        <div class="card-header">
            <h4 class="mb-0">Passenger Details</h4>
        </div>
        <div class="card-body">
            <div class="table-responsive">
                <table class="table">
                    <thead>
                        <tr>
                            <th>Seat No.</th>
                            <th>Passenger Name</th>
                            <th>Age</th>
                            <th>Gender</th>
                            <th>Seat Price</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php foreach ($seats as $seat): ?>
                            <tr>
                                <td><?php echo htmlspecialchars($seat['seat_number']); ?></td>
                                <td><?php echo htmlspecialchars($seat['passenger_name']); ?></td>
                                <td><?php echo htmlspecialchars($seat['passenger_age']); ?></td>
                                <td><?php echo ucfirst(htmlspecialchars($seat['passenger_gender'])); ?></td>
                                <td>₹<?php echo number_format($seat['seat_price'], 2); ?></td>
                            </tr>
                        <?php endforeach; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
    <?php endif; ?>

    <!-- Action Buttons -->
    <div class="d-flex justify-content-center gap-3">
        <button class="btn btn-primary" onclick="window.print()">
            <i class="fas fa-print me-2"></i>Print Ticket
        </button>
        <a href="" class="btn btn-success">
            <i class="fas fa-download me-2"></i>Download Ticket
        </a>
        <a href="../booking/booking_history.php" class="btn btn-secondary">
            <i class="fas fa-list me-2"></i>My Bookings
        </a>
    </div>
</div>

<style>
/* Print styles */
@media print {
    .btn, .navbar, footer {
        display: none !important;
    }
    .card {
        border: none !important;
    }
    .card-header {
        background-color: #fff !important;
        color: #000 !important;
    }
    .badge {
        border: 1px solid #000 !important;
        color: #000 !important;
        background-color: #fff !important;
    }
}

/* Regular styles */
.card {
    border: none;
    box-shadow: 0 0 15px rgba(0,0,0,0.1);
}

.card-header {
    border-bottom: none;
}

.badge {
    padding: 8px 12px;
    font-size: 0.9rem;
}

.table td, .table th {
    padding: 1rem;
    vertical-align: middle;
}

.btn {
    padding: 0.5rem 1.5rem;
}

.btn i {
    width: 20px;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/html2canvas"></script>
<script src="https://cdnjs.cloudflare.com/ajax/libs/jspdf/2.5.1/jspdf.umd.min.js"></script>
<script>
// Add debug console logs
console.log('Booking:', <?php echo json_encode($booking); ?>);
console.log('Seats:', <?php echo json_encode($seats); ?>);
console.log('Route:', <?php echo json_encode($route); ?>);
console.log('Schedule:', <?php echo json_encode($schedule); ?>);
console.log('Service:', <?php echo json_encode($service); ?>);

// Add error handling for undefined values
function displayValue(value, defaultValue = 'N/A') {
    return value !== undefined && value !== null ? value : defaultValue;
}


async function downloadTicket() {
  const { jsPDF } = window.jspdf;

  const ticketElement = document.querySelector('.container'); // Adjust to the main container

  if (!ticketElement) {
    console.error('Ticket element not found');
    return;
  }

  // Capture the ticket as an image using html2canvas
  try {
    const canvas = await html2canvas(ticketElement);
    const imgData = canvas.toDataURL('image/png');

    // Create PDF
    const pdf = new jsPDF({ orientation: 'p', unit: 'mm', format: 'a4' });

    // Adjust dimensions for PDF
    const imgWidth = 210; // A4 width in mm
    const imgHeight = (canvas.height * imgWidth) / canvas.width;

    pdf.addImage(imgData, 'PNG', 0, 0, imgWidth, imgHeight);

    // Download PDF
    const fileName = 'Booking_Ticket.png';
    pdf.save(fileName);
    console.log('Ticket downloaded as PDF');
  } catch (error) {
    console.error('Error generating PDF:', error);
  }
}

// Bind to download button
const downloadBtn = document.querySelector('.btn-success');
downloadBtn?.addEventListener('click', (e) => {
  e.preventDefault();
  downloadTicket();
});

</script>

<?php include 'includes/footer.php'; ?> 