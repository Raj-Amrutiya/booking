<?php
include 'includes/db.php';
include 'includes/header.php';

$database = new Database();
$db = $database->getConnection();

// Clean up expired pending bookings
$cleanup = $db->prepare("UPDATE bookings 
                        SET status = 'canceled' 
                        WHERE status = 'pending' 
                        AND expiry_time < NOW()");
$cleanup->execute();

if (isset($_GET['route_id']) && isset($_GET['schedule_id'])) {
    $route_id = $_GET['route_id'];
    $schedule_id = $_GET['schedule_id'];
    $service_id = $_GET['service_id'];
    $from = $_GET['from'];
    $to = $_GET['to'];
    $departure = $_GET['departure'];
    $arrival = $_GET['arrival'];
    $date = $_GET['date'];
    $price = isset($_GET['price']) ? $_GET['price'] : 0;
    $type = $_GET['type'];
    $service_name = $_GET['service_name'];

    // Fetch already booked seats
    $bookedSeatsQuery = "SELECT bs.seat_number 
                        FROM booking_seats bs 
                        JOIN bookings b ON bs.booking_id = b.id 
                        WHERE b.route_id = ? 
                        AND b.schedule_id = ? 
                        AND b.journey_date = ? 
                        AND b.status IN ('confirmed', 'pending') 
                        AND (b.status != 'pending' OR b.expiry_time > NOW())";
    
    $stmt = $db->prepare($bookedSeatsQuery);
    $journey_date = date('Y-m-d', strtotime($departure));
    $stmt->bind_param("iis", $route_id, $schedule_id, $journey_date);
    $stmt->execute();
    $result = $stmt->get_result();
    $bookedSeats = [];
    while ($row = $result->fetch_assoc()) {
        $bookedSeats[] = $row['seat_number'];
    }

    // Define seating configurations and prices by service type
    $seatConfig = [
        'bus' => [
            'classes' => [
                'AC_SLEEPER' => ['name' => 'AC Sleeper', 'price' => $price * 1.5, 'seats' => 30],
                'NON_AC_SLEEPER' => ['name' => 'Non-AC Sleeper', 'price' => $price, 'seats' => 30]
            ],
            'columns' => 2
        ],
        'flight' => [
            'classes' => [
                'BUSINESS' => ['name' => 'Business', 'price' => $price * 2.5, 'seats' => 12],
                'ECONOMY' => ['name' => 'Economy', 'price' => $price, 'seats' => 150]
            ],
            'columns' => 6
        ],
        'taxi' => [
            'classes' => [
                'STANDARD' => ['name' => 'Standard', 'price' => $price, 'seats' => 4]
            ],
            'columns' => 2
        ]
    ];

    $currentConfig = $seatConfig[$type];

    $_SESSION['booking_data'] = [
        'service_id' => $service_id,
        'booking_type' => $type,
        'route_id' => $route_id,
        'schedule_id' => $schedule_id
    ];
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Select Seats - <?php echo htmlspecialchars($service_name); ?></title>
    <!-- Add your CSS files here -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>

<div class="container mt-4">
    <!-- Service Details Card -->
    <div class="card mb-4">
        <div class="card-header bg-light">
            <h2 class="card-title h4 mb-0"><?php echo htmlspecialchars($service_name); ?></h2>
        </div>
        <div class="card-body">
            <div class="row">
                <div class="col-md-6">
                    <div class="route-info">
                        <h5>Journey Details</h5>
                        <div class="d-flex align-items-center mb-3">
                            <span class="h6 mb-0"><?php echo htmlspecialchars($from); ?></span>
                            <i class="fas fa-arrow-right mx-3"></i>
                            <span class="h6 mb-0"><?php echo htmlspecialchars($to); ?></span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="time-info">
                        <h5>Schedule</h5>
                        <div class="d-flex align-items-center">
                            <div class="me-4">
                                <small class="text-muted">Departure</small>
                                <div class="h6 mb-0"><?php echo htmlspecialchars($departure); ?></div>
                            </div>
                            <div>
                                <small class="text-muted">Arrival</small>
                                <div class="h6 mb-0"><?php echo htmlspecialchars($arrival); ?></div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Seat Selection Container -->
    <div class="row">
        <!-- Left Column - Service Info -->
        <div class="col-md-3">
            <!-- Service Classes Card -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Available Classes</h5>
                </div>
                <div class="card-body">
                    <?php foreach ($currentConfig['classes'] as $classKey => $classInfo) { ?>
                        <div class="class-info mb-3">
                            <h6><?php echo $classInfo['name']; ?></h6>
                            <p class="text-primary mb-0">₹<?php echo number_format($classInfo['price']); ?></p>
                        </div>
                    <?php } ?>
                </div>
            </div>
        </div>

        <!-- Middle Column - Seat Map -->
        <div class="col-md-6">
            <div class="card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Select Your Seats</h5>
                </div>
                <div class="card-body">
                    <form action="<?php echo htmlspecialchars(dirname($_SERVER['PHP_SELF']) . '/booking.php'); ?>" method="POST" id="seatForm" onsubmit="return validateForm()">
                        <!-- Hidden inputs -->
                        <input type="hidden" name="route_id" value="<?php echo $route_id; ?>">
                        <input type="hidden" name="schedule_id" value="<?php echo $schedule_id; ?>">
                        <input type="hidden" name="service_id" value="<?php echo $service_id; ?>">
                        <input type="hidden" name="from" value="<?php echo htmlspecialchars($from); ?>">
                        <input type="hidden" name="to" value="<?php echo htmlspecialchars($to); ?>">
                        <input type="hidden" name="departure" value="<?php echo htmlspecialchars($departure); ?>">
                        <input type="hidden" name="arrival" value="<?php echo htmlspecialchars($arrival); ?>">
                        <input type="hidden" name="price" value="<?php echo htmlspecialchars($price); ?>">
                        <input type="hidden" name="type" value="<?php echo htmlspecialchars($type); ?>">
                        <input type="hidden" name="service_name" value="<?php echo htmlspecialchars($service_name); ?>">
                        <input type="hidden" name="journey_date" value="<?php echo date('Y-m-d', strtotime($date)); ?>">
                        <input type="hidden" name="total_price" id="totalPriceInput" value="0">

                        <?php foreach ($currentConfig['classes'] as $classKey => $classInfo) { ?>
                            <div class="class-section mb-4">
                                <h4 class="class-title"><?php echo $classInfo['name']; ?></h4>
                                <div class="seats-grid <?php echo strtolower($classKey); ?>" 
                                     style="grid-template-columns: repeat(<?php echo $currentConfig['columns']; ?>, 1fr);">
                                    <?php
                                    for ($i = 1; $i <= $classInfo['seats']; $i++) {
                                        $seatNumber = $classKey . '_' . $i;
                                        $isBooked = in_array($seatNumber, $bookedSeats);
                                        $seatClass = $isBooked ? 'booked' : 'available';
                                        $disabled = $isBooked ? 'disabled' : '';
                                    ?>
                                        <div class="seat-wrapper">
                                            <input type="checkbox" 
                                                   id="seat<?php echo $seatNumber; ?>" 
                                                   name="selected_seats[]" 
                                                   value="<?php echo $seatNumber; ?>" 
                                                   data-price="<?php echo $classInfo['price']; ?>"
                                                   <?php echo $disabled; ?> 
                                                   class="seat-checkbox">
                                            <label for="seat<?php echo $seatNumber; ?>" 
                                                   class="seat <?php echo $seatClass; ?> <?php echo strtolower($classKey); ?>">
                                                <?php echo $i; ?>
                                            </label>
                                        </div>
                                    <?php } ?>
                                </div>
                            </div>
                        <?php } ?>
                    </form>
                </div>
            </div>
        </div>

        <!-- Right Column - Booking Summary -->
        <div class="col-md-3">
            <!-- Booking Summary Card -->
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="card-title mb-0">Seat Legend</h5>
                </div>
                <div class="card-body">
                    <div class="legend-item d-flex align-items-center mb-2">
                        <div class="seat available me-2"></div>
                        <span>Available</span>
                    </div>
                    <div class="legend-item d-flex align-items-center mb-2">
                        <div class="seat selected me-2"></div>
                        <span>Selected</span>
                    </div>
                    <div class="legend-item d-flex align-items-center">
                        <div class="seat booked me-2"></div>
                        <span>Booked</span>
                    </div>
                </div>
            </div>
            <div class="card booking-summary-card">
                <div class="card-header">
                    <h5 class="card-title mb-0">Booking Summary</h5>
                </div>
                <div class="card-body">
                    <div class="summary-item mb-3">
                        <small class="text-muted d-block">Journey</small>
                        <div class="d-flex align-items-center">
                            <span class="h6 mb-0"><?php echo htmlspecialchars($from); ?></span>
                            <i class="fas fa-arrow-right mx-2"></i>
                            <span class="h6 mb-0"><?php echo htmlspecialchars($to); ?></span>
                        </div>
                    </div>

                    <div class="summary-item mb-3">
                        <small class="text-muted d-block">Date & Time</small>
                        <div class="time-details">
                            <div class="departure mb-1">
                                <i class="fas fa-plane-departure me-1"></i>
                                <?php echo htmlspecialchars($departure); ?>
                            </div>
                            <div class="arrival">
                                <i class="fas fa-plane-arrival me-1"></i>
                                <?php echo htmlspecialchars($arrival); ?>
                            </div>
                        </div>
                    </div>

                    <div class="summary-item mb-3">
                        <small class="text-muted d-block">Selected Seats</small>
                        <div id="selectedSeatsDisplay" class="h6 mb-0">None</div>
                    </div>

                    <div class="summary-item mb-4">
                        <small class="text-muted d-block">Total Amount</small>
                        <div class="h5 mb-0">₹<span id="totalAmount">0</span></div>
                    </div>

                    <div class="text-center mt-4">
                        <button type="submit" form="seatForm" class="btn btn-primary w-100" id="bookButton" disabled>
                            <i class="fas fa-ticket-alt me-2"></i>Proceed to Book
                        </button>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
  *{
       font-family: 'Times New Roman';
    } 
.page-header {
    background: linear-gradient(135deg, #296586 0%, #1a4c6e 100%);
}

.breadcrumb-item + .breadcrumb-item::before {
    color: rgba(255, 255, 255, 0.5);
}

.card {
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
    border: none;
    margin-bottom: 20px;
}

.card-header {
    background-color: #f8f9fa;
    border-bottom: 1px solid #e9ecef;
}

.seat-classes {
    display: flex;
    justify-content: space-around;
    flex-wrap: wrap;
    gap: 20px;
    background: #f8f9fa;
    padding: 20px;
    border-radius: 10px;
}

.class-info {
    text-align: center;
    padding: 10px 20px;
    border-radius: 8px;
    background: white;
    box-shadow: 0 2px 4px rgba(0,0,0,0.1);
}

.class-title {
    color: #296586;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid #e9ecef;
}

.seat {
    display: inline-block;
    width: 40px;
    height: 40px;
    line-height: 40px;
    text-align: center;
    border: 2px solid #ddd;
    border-radius: 5px;
    cursor: pointer;
    transition: all 0.3s ease;
    position: relative;
}

/* Train-specific styles */
.seat.ac_1 { background-color: #e3f2fd; }
.seat.ac_2 { background-color: #e8f5e9; }
.seat.ac_3 { background-color: #fff3e0; }
.seat.sleeper { background-color: #f5f5f5; }

/* Flight-specific styles */
.seat.business { background-color: #e1f5fe; }
.seat.economy { background-color: #f5f5f5; }

/* Bus-specific styles */
.seat.ac_sleeper { background-color: #e0f2f1; }
.seat.non_ac_sleeper { background-color: #f5f5f5; }

.seats-grid {
    display: grid;
    gap: 10px;
    margin: 20px 0;
    justify-content: center;
}

/* Add aisle in aircraft and train */
.seats-grid.economy > div:nth-child(3n),
.seats-grid.business > div:nth-child(2n) {
    margin-right: 30px;
}

.seat.selected {
    background-color: #296586 !important;
    color: white;
    border-color: #296586;
}

.seat.booked {
    background-color: #ff4444 !important;
    color: white;
    border-color: #cc0000;
    cursor: not-allowed;
    opacity: 0.7;
}

.seat.available:hover {
    background-color: #4CAF50;
    color: white;
    border-color: #45a049;
}

.seat-checkbox {
    display: none;
}

#bookButton {
    background-color: #296586;
    border: none;
    padding: 10px 30px;
}

#bookButton:disabled {
    background-color: #cccccc;
    cursor: not-allowed;
}

.booking-summary-card {
    position: sticky;
    top: 20px;
}

.summary-item {
    padding-bottom: 15px;
    border-bottom: 1px solid #e9ecef;
}

.summary-item:last-child {
    border-bottom: none;
}

.summary-item small {
    font-size: 0.85rem;
    margin-bottom: 5px;
}

.time-details {
    font-size: 0.9rem;
}

.time-details i {
    width: 20px;
    color: #296586;
}

#selectedSeatsDisplay {
    color: #296586;
    font-weight: 500;
}

#totalAmount {
    color: #296586;
    font-weight: 600;
}

/* Make the booking summary sticky on scroll */
@media (min-width: 768px) {
    .booking-summary-card {
        position: sticky;
        top: 20px;
    }
}

/* Add tooltip for booked seats */
.seat.booked::after {
    content: 'Booked';
    position: absolute;
    bottom: -25px;
    left: 50%;
    transform: translateX(-50%);
    background: rgba(0,0,0,0.8);
    color: white;
    padding: 2px 8px;
    border-radius: 3px;
    font-size: 12px;
    display: none;
}

.seat.booked:hover::after {
    display: block;
}
</style>

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
<script>
document.addEventListener('DOMContentLoaded', function() {
    const seatCheckboxes = document.querySelectorAll('.seat-checkbox');
    const selectedSeatsDisplay = document.getElementById('selectedSeatsDisplay');
    const totalAmountDisplay = document.getElementById('totalAmount');
    const bookButton = document.getElementById('bookButton');
    const seatForm = document.getElementById('seatForm');
    let selectedSeats = new Set();

    function validateForm() {
        if (selectedSeats.size === 0) {
            alert('Please select at least one seat before proceeding.');
            return false;
        }
        return true;
    }

    // Add click handler for the book button
    bookButton.addEventListener('click', function(e) {
        e.preventDefault();
        if (validateForm()) {
            seatForm.submit();
        }
    });

    seatCheckboxes.forEach(checkbox => {
        checkbox.addEventListener('change', function() {
            const label = this.nextElementSibling;
            if (this.checked) {
                label.classList.add('selected');
                selectedSeats.add(this.value);
            } else {
                label.classList.remove('selected');
                selectedSeats.delete(this.value);
            }
            updateBookingSummary();
        });
    });

    function updateBookingSummary() {
        const selectedSeatsArray = Array.from(selectedSeats);
        selectedSeatsDisplay.textContent = selectedSeatsArray.length > 0 
            ? selectedSeatsArray.join(', ') 
            : 'None';

        const totalAmount = Array.from(seatCheckboxes)
            .filter(checkbox => checkbox.checked)
            .reduce((sum, seat) => sum + parseFloat(seat.dataset.price), 0);

        totalAmountDisplay.textContent = totalAmount.toLocaleString();
        document.getElementById('totalPriceInput').value = totalAmount;
        
        // Enable/disable the book button based on seat selection
        bookButton.disabled = selectedSeatsArray.length === 0;
    }
});
</script>

<?php
} else {
    echo '<div class="container mt-4">
            <div class="alert alert-danger">
                <h4 class="alert-heading">Invalid Request</h4>
                <p>Missing required parameters. Please select a valid service and try again.</p>
                <hr>
                <p class="mb-0">Return to <a href="services.php" class="alert-link">services page</a>.</p>
            </div>
          </div>';
}

include 'includes/footer.php';
?>