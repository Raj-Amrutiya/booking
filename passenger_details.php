<?php
// Add error reporting at the top of the file
error_reporting(E_ALL);
ini_set('display_errors', 1);

session_start();

// Move all output buffering and includes to the top
ob_start();
include 'includes/db.php';
include 'includes/header.php';

// Debug: Check if session exists
// Debug: Check if booking_id is set
$booking_id = $_GET['booking_id'] ?? null;
$booking_type = $_GET['type'] ?? null;
if (!$booking_id) {
    die("No booking ID provided in URL");
}

if (!isset($_SESSION['user_id'])) {
    die("User not logged in");
}

$database = new Database();
$db = $database->getConnection();

// Debug: Check database connection
if (!$db) {
    die("Database connection failed");
}

// Get seats for this booking
$seats_query = $db->prepare("SELECT * FROM booking_seats WHERE booking_id = ?");
if (!$seats_query) {
    die("Failed to prepare seats query: " . $db->error);
}

$seats_query->bind_param("i", $booking_id);
if (!$seats_query->execute()) {
    die("Failed to execute seats query: " . $seats_query->error);
}

$seats = $seats_query->get_result()->fetch_all(MYSQLI_ASSOC);
if (empty($seats)) {
    die("No seats found for this booking");
}

// Check if form was submitted
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    try {
        $db->begin_transaction();
        
        foreach ($seats as $seat) {
            $seat_id = $seat['id'];
            
            if (!isset($_POST["passenger_name_$seat_id"]) || 
                !isset($_POST["passenger_age_$seat_id"]) || 
                !isset($_POST["passenger_gender_$seat_id"])) {
                throw new Exception("Missing passenger details for seat " . $seat['seat_number']);
            }

            $update_stmt = $db->prepare("UPDATE booking_seats 
                                       SET passenger_name = ?,
                                           passenger_age = ?,
                                           passenger_gender = ?
                                       WHERE id = ? AND booking_id = ?");
                                       
            if (!$update_stmt) {
                throw new Exception("Failed to prepare update statement: " . $db->error);
            }
            
            $name = $_POST["passenger_name_$seat_id"];
            $age = $_POST["passenger_age_$seat_id"];
            $gender = $_POST["passenger_gender_$seat_id"];
            
            $update_stmt->bind_param("sisii", 
                $name,
                $age,
                $gender,
                $seat_id,
                $booking_id
            );
            
            if (!$update_stmt->execute()) {
                throw new Exception("Failed to update passenger details for seat " . $seat['seat_number']);
            }
        }

        // Update booking status to confirmed
        $status_update = $db->prepare("UPDATE bookings SET status = 'confirmed' WHERE id = ?");
        if (!$status_update) {
            throw new Exception("Failed to prepare status update: " . $db->error);
        }
        
        $status_update->bind_param("i", $booking_id);
        
        if (!$status_update->execute()) {
            throw new Exception("Failed to confirm booking");
        }

        $db->commit();
        $_SESSION['success'] = "Passenger details saved successfully!";
        // Ensure all output is cleared before redirect
        ob_end_clean();
        header("Location: booking_confirmation.php?id=" . $booking_id . "&type=" . $booking_type);
        exit();
    } catch (Exception $e) {
        $db->rollback();
        $_SESSION['error'] = $e->getMessage();
        var_dump("Error: " . $e->getMessage());
    }
}
?>

<div class="container my-4">
    <h2>Passenger Details</h2>
    
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger">
            <?php 
            echo $_SESSION['error'];
            unset($_SESSION['error']);
            ?>
        </div>
    <?php endif; ?>

    <form method="POST" class="needs-validation" novalidate>
        <?php foreach ($seats as $seat): ?>
            <div class="card mb-3">
                <div class="card-header">
                    <h5 class="mb-0">Seat <?php echo htmlspecialchars($seat['seat_number']); ?></h5>
                </div>
                <div class="card-body">
                    <div class="row">
                        <div class="col-md-6 mb-3">
                            <label for="passenger_name_<?php echo $seat['id']; ?>" class="form-label">Passenger Name</label>
                            <input type="text" 
                                   class="form-control" 
                                   id="passenger_name_<?php echo $seat['id']; ?>" 
                                   name="passenger_name_<?php echo $seat['id']; ?>" 
                                   value="<?php echo htmlspecialchars($seat['passenger_name'] ?? ''); ?>"
                                   required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="passenger_age_<?php echo $seat['id']; ?>" class="form-label">Age</label>
                            <input type="number" 
                                   class="form-control" 
                                   id="passenger_age_<?php echo $seat['id']; ?>" 
                                   name="passenger_age_<?php echo $seat['id']; ?>" 
                                   value="<?php echo htmlspecialchars($seat['passenger_age'] ?? ''); ?>"
                                   min="0" 
                                   max="99" 
                                   required>
                        </div>
                        <div class="col-md-3 mb-3">
                            <label for="passenger_gender_<?php echo $seat['id']; ?>" class="form-label">Gender</label>
                            <select class="form-select" 
                                    id="passenger_gender_<?php echo $seat['id']; ?>" 
                                    name="passenger_gender_<?php echo $seat['id']; ?>" 
                                    required>
                                <option value="">Choose...</option>
                                <option value="male" <?php echo ($seat['passenger_gender'] ?? '') === 'male' ? 'selected' : ''; ?>>Male</option>
                                <option value="female" <?php echo ($seat['passenger_gender'] ?? '') === 'female' ? 'selected' : ''; ?>>Female</option>
                                <option value="other" <?php echo ($seat['passenger_gender'] ?? '') === 'other' ? 'selected' : ''; ?>>Other</option>
                            </select>
                        </div>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>

        <div class="d-grid gap-2 d-md-flex justify-content-md-end">
            <button type="submit" class="btn btn-primary">Save Passenger Details</button>
        </div>
    </form>
</div>

<script>
// Form validation
(function () {
    'use strict'
    var forms = document.querySelectorAll('.needs-validation')
    Array.prototype.slice.call(forms).forEach(function (form) {
        form.addEventListener('submit', function (event) {
            if (!form.checkValidity()) {
                event.preventDefault()
                event.stopPropagation()
            }
            form.classList.add('was-validated')
        }, false)
    })
})()
</script>

<?php include 'includes/footer.php'; ?> 