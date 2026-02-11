<?php
include_once '../includes/db.php';
include "../includes/session.php";

$database = new Database();
$db = $database->getConnection();

// Assume user_id is retrieved from session or other means
$user_id = isset($_SESSION['user_id']) ? $_SESSION['user_id'] : header("location:../../login/login.php");

$booking_type = isset($_GET['type']) ? $_GET['type'] : null;
$booking_id = isset($_GET['booking_id']) ? $_GET['booking_id'] : null;

// Fetch wallet balance
$query = "SELECT balance FROM wallets WHERE user_id = ?";
$stmt = $db->prepare($query);
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$wallet = $result->fetch_assoc();

if ($wallet) {
    $balance = $wallet['balance'];
} else {
    // If wallet does not exist, create a new wallet with a balance of 0
    $create_wallet_query = "INSERT INTO wallets (user_id, balance) VALUES (?, 0)";
    $create_wallet_stmt = $db->prepare($create_wallet_query);
    $create_wallet_stmt->bind_param("i", $user_id);
    
    if ($create_wallet_stmt->execute()) {
        $balance = 0;
    } else {
        echo "Error creating wallet.";
        exit();
    }
}

// If booking_id is present, fetch booking details
$booking = null;
if ($booking_id) {
    $booking_query = $db->prepare("SELECT * FROM bookings WHERE id = ? AND user_id = ?");
    $booking_query->bind_param("ii", $booking_id, $user_id);
    $booking_query->execute();
    $booking = $booking_query->get_result()->fetch_assoc();
}

// Handle adding funds
if (isset($_POST['amount'])) {
    $amount = $_POST['amount'];
    if ($amount > 0) {
        $new_balance = $balance + $amount;

        // Update wallet balance
        $update_query = "UPDATE wallets SET balance = ? WHERE user_id = ?";
        $update_stmt = $db->prepare($update_query);
        $update_stmt->bind_param("di", $new_balance, $user_id);
        
        if ($update_stmt->execute()) {
            $transaction_query = "INSERT INTO transactions (user_id, amount, transaction_type, transaction_date) VALUES (?, ?, 'credit', NOW())";
            $transaction_stmt = $db->prepare($transaction_query);
            $transaction_stmt->bind_param("id", $user_id, $amount);
            $transaction_stmt->execute();
            $balance = $new_balance; 
            $_SESSION['wallet_balance'] = $balance;
            $_SESSION['success'] = "Funds added successfully!";

        } else {
            $_SESSION['error'] = "Error adding funds.";
        }
    } else {
        $_SESSION['error'] = "Please enter a valid amount.";
    }
}

// Handle booking payment
if (isset($_POST['pay_booking']) && $booking) {
    if ($balance >= $booking['total_price']) {
        $db->begin_transaction();
        
        try {
            // Update wallet balance
            $new_balance = $balance - $booking['total_price'];
            $update_wallet = $db->prepare("UPDATE wallets SET balance = ? WHERE user_id = ?");
            $update_wallet->bind_param("di", $new_balance, $user_id);
            
            if (!$update_wallet->execute()) {
                throw new Exception("Failed to update wallet");
            }

            // Update booking status
            $update_booking = $db->prepare("UPDATE bookings SET status = 'confirmed', payment_status = 'paid' WHERE id = ?");
            $update_booking->bind_param("i", $booking_id);
            
            if (!$update_booking->execute()) {
                throw new Exception("Failed to update booking status");
            }

            // Add transaction record
            $transaction = $db->prepare("INSERT INTO transactions (user_id, amount, transaction_type, transaction_date ) VALUES (?, ?, 'debit', NOW())");
            $transaction->bind_param("ii", $user_id, $booking['total_price']);
            
            if (!$transaction->execute()) {
                throw new Exception("Failed to record transaction");
            }

            $db->commit();
            $balance = $new_balance;
            $_SESSION['success'] = "Payment successful!";
            header("Location: ../booking_confirmation.php?id=" . $booking_id . "&type=" . $booking_type);
            exit();

        } catch (Exception $e) {
            $db->rollback();
            $_SESSION['error'] = $e->getMessage();
        }
    } else {
        $_SESSION['error'] = "Insufficient balance";
    }
}
?>

<?php include "../includes/header.php"; ?>
<div class="container">
    <h2>Your Wallet</h2>
    <?php if (isset($_SESSION['error'])): ?>
        <div class="alert alert-danger alert-dismissible fade show">
            <?php 
            unset($_SESSION['error']);
            ?>
            <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
        </div>
    <?php endif; ?>

    <div class="card mb-4">
        <div class="card-body">
            <h3>Current Balance: ₹<?php echo number_format($balance, 2); ?></h3>
            
            <?php if ($booking): ?>
                <div class="alert alert-info mt-3">
                    <h4>Booking Payment</h4>
                    <p>Booking Reference: <?php echo htmlspecialchars($booking['booking_reference']); ?></p>
                    <p>Amount to Pay: ₹<?php echo number_format($booking['total_price'], 2); ?></p>
                    <?php if ($balance >= $booking['total_price']): ?>
                        <form method="POST">
                            <button type="submit" name="pay_booking" class="btn btn-primary">
                                Pay Now
                            </button>
                        </form>
                    <?php else: ?>
                        <p class="text-danger">Insufficient balance. Please add funds.</p>
                    <?php endif; ?>
                </div>
            <?php endif; ?>

            <form method="POST" action="wallet.php<?php echo $booking_id ? "?booking_id=$booking_id & type=$booking_type" : ''; ?>" class="mt-3">
                <div class="mb-3">
                    <label for="amount" class="form-label">Add Funds:</label>
                    <input type="number" class="form-control" name="amount" min="1" required>
                </div>
                <button type="submit" class="btn btn-success">Add Funds</button>
            </form>
        </div>
    </div>

    <a href="transaction_history.php" class="btn btn-secondary">View Transaction History</a>
    <?php if ($booking): ?>
        <a href="../booking_confirmation.php?id=<?php echo $booking_id; ?>" class="btn btn-outline-primary">
            Back to Booking
        </a>
    <?php endif; ?>
</div>
<?php include "../includes/footer.php"; ?>

<style>
/* General Styles */
*{
    font-family: 'Times New Roman';
}
body {
    background-color: #f8f9fa;
    color: #333;
    margin: 0;
    padding: 0;
}

.container {
    max-width: 800px;
    margin: 20px auto;
    padding: 0 15px;
}

.card {
    box-shadow: 0 0 10px rgba(0,0,0,0.1);
    border-radius: 10px;
    overflow: hidden;
    border: none;
}

.card-body {
    padding: 20px;
}

h2, h3, h4 {
    color: #333;
}

h2 {
    font-size: 2rem;
    margin-bottom: 20px;
}

h3 {
    font-size: 1.5rem;
    margin-bottom: 15px;
}

h4 {
    font-size: 1.2rem;
    margin-bottom: 10px;
}

.alert {
    margin-top: 20px;
    border-radius: 10px;
    padding: 15px 20px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
}

.alert-info {
    background-color: #e9f7fd;
    color: #31708f;
}

.alert-danger {
    background-color: #f8d7da;
    color: #721c24;
}

.btn {
    border-radius: 25px;
    padding: 10px 20px;
    font-size: 1rem;
    transition: all 0.3s ease;
}

.btn-primary {
    background-color: #007bff;
    border: none;
    color: white;
}

.btn-primary:hover {
    background-color: #0056b3;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
}

.btn-success {
    background-color: #28a745;
    border: none;
    color: white;
}

.btn-success:hover {
    background-color: #218838;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(40, 167, 69, 0.3);
}

.btn-secondary {
    background-color: #6c757d;
    border: none;
    color: white;
}

.btn-secondary:hover {
    background-color: #5a6268;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(108, 117, 125, 0.3);
}

.btn-outline-primary {
    border: 2px solid #007bff;
    color: #007bff;
    background-color: transparent;
}

.btn-outline-primary:hover {
    background-color: #007bff;
    color: white;
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
}

.form-control {
    border-radius: 25px;
    padding: 10px 20px;
    font-size: 1rem;
    border: 2px solid #e9ecef;
    transition: all 0.3s ease;
}

.form-control:focus {
    border-color: #007bff;
    box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
}

.mb-3 {
    margin-bottom: 1rem;
}

.mb-4 {
    margin-bottom: 1.5rem;
}

.mt-3 {
    margin-top: 1rem;
}

.mt-4 {
    margin-top: 1.5rem;
}

.d-grid {
    display: grid;
    gap: 1rem;
}

.d-inline {
    display: inline-block;
}

.text-danger {
    color: #dc3545;
}

.text-center {
    text-align: center;
}

.text-muted {
    color: #6c757d;
}

.py-5 {
    padding-top: 3rem;
    padding-bottom: 3rem;
}

.alert-dismissible .btn-close {
    position: absolute;
    top: 0;
    right: 0;
    padding: 1.25rem 1rem;
    color: inherit;
}
</style>