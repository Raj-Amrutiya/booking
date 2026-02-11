<?php
session_start();
include "includes/db.php";

$database = new Database();
$db = $database->getConnection();

// Get the redirect URL from query parameters
$redirect = isset($_GET['redirect']) ? $_GET['redirect'] : 'index.php';

if(isset($_POST['email']) && $_POST['password']){
    $email = $_POST['email'];
    $password = $_POST['password'];

    $sql = "SELECT * FROM users WHERE email = ?";
    $stmt = $db->prepare($sql);
    $stmt->bind_param("s", $email);
    $stmt->execute();
    $result = $stmt->get_result();
    
    if($user = $result->fetch_assoc()) {
        if($password === $user['password']) { // Compare plain text password
            // Set all necessary session variables
            $_SESSION['user_id'] = $user['id'];
            $_SESSION['user_name'] = $user['username'];
            $_SESSION['user_email'] = $user['email'];
            $_SESSION['logged_in'] = true;
            $_SESSION['last_login'] = date('Y-m-d H:i:s');
            
            if($user['role'] == "admin"){
                header("Location: admin/admin_dashboard.php");
                exit();        
            }else{
                header("Location: " . $redirect);
                exit();
            }
        } else {
            $_SESSION['error'] = "Invalid password";
        }
    } else {
        $_SESSION['error'] = "User not found";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Login Page</title>
    <link rel="stylesheet" href="css/login.css">
    <link href="https://fonts.googleapis.com/css2?family=Poppins:wght@300;400;500;600&display=swap" rel="stylesheet">
</head>
<body>
    <div class="container">
        <div class="image-section">
            <div class="overlay"></div>
            <img src="assets/images/p8.jpg" alt="Secure Login Illustration">
        </div>
        <div class="form-section">
            <div class="form-wrapper">
                <h2>Welcome Back</h2>
                <p class="subtitle">Don't have an account? <a href="register.php">Sign up here</a></p>
                <form action="login.php?redirect=<?php echo urlencode($redirect); ?>" method="POST">
                    <div class="form-group">
                        <label for="email">Email</label>
                        <input type="email" id="email" name="email" placeholder="Enter your email" required>
                    </div>

                    <div class="form-group">
                        <label for="password">Password</label>
                        <input type="password" id="password" name="password" placeholder="Enter your password" required>
                    </div>

                    <div class="forgot-password">
                        <a href="Forgot_password.php" id="forgot-link">Forgot Password?</a>
                    </div>

                    <button type="submit" name="login" class="login-button">Login</button>
                </form>

                <?php if (!empty($_SESSION['error'])): ?>
                    <div class="toast bg-danger">
                        <?= $_SESSION['error'] ?>
                    </div>
                <?php endif; 
                ?>
            </div>
        </div>
    </div>

    <div id="loading-overlay" class="loading-overlay">
        <div class="loader"></div>
    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const forgotLink = document.getElementById('forgot-link');
        const loadingOverlay = document.getElementById('loading-overlay');

        forgotLink.addEventListener('click', function(e) {
            e.preventDefault();
            
            // Show loading overlay
            loadingOverlay.classList.add('active');
            
            // Redirect after 3 seconds
            setTimeout(() => {
                window.location.href = 'Forgot_password.php';
            }, 3000);
        });
    });
    </script>
</body>
</html>