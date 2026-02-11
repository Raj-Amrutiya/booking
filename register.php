<?php
// Display PHP errors for debugging (disable in production)
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Include database connection
include 'includes/db.php';
require 'vendor/autoload.php'; // Include PHPMailer

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\Exception;

// Database connection
$database = new Database();
$db = $database->getConnection();

$message = "";
$toastClass = "";

if (isset($_POST['submit'])) {
    // Collect form data
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);
    $password = trim($_POST['password']);
    $confirm_password = trim($_POST['confirm_password']);

    // Basic validation
    if ($password !== $confirm_password) {
        $message = "Passwords do not match!";
        $toastClass = "red";
    } elseif (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $message = "Invalid email format!";
        $toastClass = "red";
    } else {
        // Check if email already exists
        $email_check = "SELECT id FROM users WHERE email = ?";
        $stmt = $db->prepare($email_check);
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();

        if ($result->num_rows > 0) {
            $message = "Email is already registered!";
            $toastClass = "red";
        } else {
            // Generate verification token
            $token = bin2hex(random_bytes(16));
            $status = 'inactive';
            $delflag = 0;
            $created_at = date('Y-m-d H:i:s');


            // Insert data into users table
            $sql = "INSERT INTO users (username, email, password, status, delflag, created_at, resettoken) 
                    VALUES (?, ?, ?, ?, ?, ?, ?)";
            $stmt = $db->prepare($sql);
            $stmt->bind_param("ssssiss", $username, $email, $password, $status, $delflag, $created_at, $token);

            if ($stmt->execute()) {
                // Send verification email
                $mail = new PHPMailer(true);
                try {
                    // Server settings
                    $mail->isSMTP();
                    $mail->Host = 'smtp.gmail.com';
                    $mail->SMTPAuth = true;
                    $mail->Username = 'bookany96@gmail.com'; // Your email address
                    $mail->Password = 'fkpu xspr synj fswj';  // Your generated App Password
                    $mail->SMTPSecure = PHPMailer::ENCRYPTION_STARTTLS;
                    $mail->Port = 587;
                    $mail->setFrom('bookany96@gmail.com', 'BookAny');
                    $mail->addAddress($email, $username); // Add the user's email

                    // Email Content
                    $mail->isHTML(true);
                    $mail->Subject = 'Email Verification';
                    $mail->Body = "Click the link below to verify your email:<br>
                                   <a href='http://localhost/booking-system/verify.php?token=$token'>Verify Email</a>";

                    // Send the email
                    $mail->send();
                    $message = "Registration successful! Check your email to verify your account.";
                    $toastClass = "green";
                } catch (Exception $e) {
                    // Catch PHPMailer's errors and display a message
                    $message = "Email could not be sent. Mailer Error: " . $mail->ErrorInfo;
                    $toastClass = "red";
                    error_log("Mailer Error: " . $mail->ErrorInfo); // Log error details
                }
            } else {
                $message = "Database error: " . $stmt->error;
                $toastClass = "red";
            }
        }
    }
    $db->close();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Signup Page</title>
    <link rel="stylesheet" href="css/register.css">
</head>
<body>
    <div class="container">
        <div class="image-section">
            <div class="overlay"></div>
            <img src="assets/images/p8.jpg" alt="Secure Login Illustration">
        </div>
        <div class="form-section">
            <div class="form-wrapper">
                <h2>Create Account</h2>
                <p class="subtitle">Already have an account? <a href="login.php">Log in here</a></p>
                <form action="" method="POST" onsubmit="return validateForm()">
                    <div class="form-group">
                        <label for="username">Username</label>
                        <input type="text" id="username" name="username" required>
                    </div>

                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" required>
                    </div>

                    <div class="form-group">
                        <label for="confirm-password">Confirm Password</label>
                        <input type="password" id="confirm-password" name="confirm_password" required>
                    </div>

                    <div class="form-group checkbox-group">
                        <label class="checkbox-container">
                            <input type="checkbox" name="terms" required>
                            <span class="checkmark"></span>
                            I agree to the <a href="terms.php">Terms and Conditions</a>
                        </label>
                    </div>

                    <button type="submit" name="submit" class="signup-button">Create Account</button>
                </form>

                <?php if ($message): ?>
                    <div class="toast <?php echo $toastClass; ?>">
                        <?php echo $message; ?>
                    </div>
                <?php endif; ?>
            </div>
        </div>
    </div>

    <script>
    function validateForm() {
        const username = document.getElementById('username').value.trim();
        const email = document.getElementById('email').value.trim();
        const password = document.getElementById('password').value;
        const confirmPassword = document.getElementById('confirm-password').value;
        let errors = [];

        if (username.length < 3) {
            errors.push("Username must be at least 3 characters long.");
        }

        const emailRegex = /^[^\s@]+@[^\s@]+\.[^\s@]+$/;
        if (!emailRegex.test(email)) {
            errors.push("Enter a valid email address.");
        }

        if (password.length < 8 || !/[A-Z]/.test(password) || !/[0-9]/.test(password)) {
            errors.push("Password must be at least 8 characters long, contain a number and an uppercase letter.");
        }

        if (password !== confirmPassword) {
            errors.push("Passwords do not match.");
        }

        if (errors.length > 0) {
            alert(errors.join("\n"));
            return false;
        }

        return true;
    }
    </script>
</body>
</html>