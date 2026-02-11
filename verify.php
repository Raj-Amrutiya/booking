<?php
// Display PHP errors for debugging (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
include 'includes/db.php';

// Create database connection
$database = new Database();
$db = $database->getConnection();

// Check if 'token' is provided in the URL
if (isset($_GET['token'])) {
    $token = $_GET['token'];

    // Check if token exists in the database
    $query = "SELECT id FROM users WHERE resettoken = ? AND status = 'inactive'";
    $stmt = $db->prepare($query);
    $stmt->bind_param("s", $token);
    $stmt->execute();
    $result = $stmt->get_result();

    // If token is found, activate the user
    if ($result->num_rows > 0) {
        $updateQuery = "UPDATE users SET status = 'active', resettoken = NULL WHERE resettoken = ?";
        $stmt = $db->prepare($updateQuery);
        $stmt->bind_param("s", $token);

        if ($stmt->execute()) {
            $message = "✅ Your account has been verified successfully! You can now <a href='login.php'>login</a>.";
            $toastClass = "green";
        } else {
            $message = "❌ Error updating account. Please try again.";
            $toastClass = "red";
        }
    } else {
        $message = "⚠ Invalid or expired verification token.";
        $toastClass = "red";
    }
} else {
    $message = "⚠ No verification token provided.";
    $toastClass = "red";
}

// Close database connection
$db->close();
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Email Verification</title>
    <link rel="stylesheet" href="css/style.css">
</head>
<style>
    /* General Reset */
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: Arial, sans-serif;
    }

    /* Body Styling */
    body {
        display: flex;
        justify-content: center;
        align-items: center;
        height: 100vh;
        background-color: #f4f4f4;
    }

    /* Container */
    .container {
        text-align: center;
        background: #fff;
        padding: 30px;
        border-radius: 10px;
        box-shadow: 0px 4px 10px rgba(0, 0, 0, 0.1);
    }

    /* Verification Box */
    .verification-box {
        max-width: 400px;
        padding: 20px;
    }

    /* Heading */
    h2 {
        color: #333;
        margin-bottom: 15px;
    }

    /* Message Styling */
    .message {
        font-size: 16px;
        padding: 12px;
        border-radius: 5px;
        font-weight: bold;
    }

    /* Success Message */
    .green {
        color: #155724;
        background-color: #d4edda;
        border: 1px solid #c3e6cb;
    }

    /* Error Message */
    .red {
        color: #721c24;
        background-color: #f8d7da;
        border: 1px solid #f5c6cb;
    }

    /* Link Styling */
    a {
        color: #007bff;
        text-decoration: none;
        font-weight: bold;
    }

    a:hover {
        text-decoration: underline;
    }
</style>

<body>
    <div class="container">
        <div class="verification-box">
            <h2>Email Verification</h2>
            <p class="message <?php echo $toastClass; ?>"><?php echo $message; ?></p>
        </div>
    </div>
</body>

</html>