<?php
include '../includes/db.php';
session_start();
$database = new Database();
$db = $database->getConnection();

if (isset($_GET['email']) && isset($_GET['reset_token'])) {
    $email = $_GET['email'];
    $reset_token = $_GET['reset_token'];

    // Verify if the reset token and email exist
    $stmt = $db->prepare("SELECT * FROM users WHERE email = ? AND resettoken = ?");
    $stmt->bind_param("ss", $email, $reset_token);
    $stmt->execute();
    $result = $stmt->get_result();

    if ($result->num_rows > 0) {
        $row = $result->fetch_assoc();
        $reset_time = $row['date'];

        // Check if the reset link is within 24 hours
        $current_time = new DateTime();
        $reset_time_obj = new DateTime($reset_time);
        $interval = $current_time->getTimestamp() - $reset_time_obj->getTimestamp();

        // If the reset link is older than 24 hours, show an error
        if ($interval > 86400) { // 86400 seconds = 24 hours
            echo "<script>alert('This reset link has expired. Please request a new one.');</script>";
            exit();
        }

        // Process form submission
        if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['submit'])) {
            $newPassword = $_POST['password'];
            $confirmPassword = $_POST['confirm_password'];

            // Check if passwords match
            if ($newPassword === $confirmPassword) {
                // Hash the new password
                $hashedPassword = password_hash($newPassword, PASSWORD_DEFAULT);

                // Update the password in the database
                $updateStmt = $db->prepare("UPDATE users SET password = ?, resettoken = NULL WHERE email = ?");
                $updateStmt->bind_param("ss", $hashedPassword, $email);

                if ($updateStmt->execute()) {
                    echo "<script>alert('Password has been updated successfully.');</script>";
                    echo "<script>window.location.href = 'login.php';</script>";
                    exit();
                } else {
                    echo "<script>alert('Failed to update password. Please try again.');</script>";
                }
            } else {
                echo "<script>alert('Passwords do not match.');</script>";
            }
        }
    } else {
        echo "<script>alert('Invalid email or reset token.');</script>";
        exit();
    }
} else {
    echo "<script>alert('Invalid request.');</script>";
    exit();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Change Password</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.0.2/dist/css/bootstrap.min.css" rel="stylesheet">
</head>
<body>
    <style>
      
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Times New Roman';
    }

    :root {
        --primary: #4C6EF5;
        --primary-dark: #3b5bd9;
        --primary-light: #EEF2FF;
        --white: #ffffff;
        --dark: #333333;
        --gray: #666666;
    }

    body {
        background: linear-gradient(135deg, #f6f8ff 0%, #ffffff 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .container {
        max-width: 1000px;
        width: 100%;
    }

    .form-control {
        background: var(--white);
        padding: 40px;
        border-radius: 20px;
        box-shadow: 0 20px 50px rgba(76, 110, 245, 0.15);
        border: none;
        transform: translateY(0);
        transition: all 0.3s ease;
        animation: slideUp 0.6s ease-out;
    }

    .form-control:hover {
        transform: translateY(-5px);
    }

    h4 {
        font-size: 28px;
        color: var(--dark);
        margin-bottom: 30px;
        text-align: center;
        font-weight: 600;
        background: linear-gradient(45deg, var(--primary), var(--primary-dark));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .mb-3 {
        margin-bottom: 25px !important;
        position: relative;
    }

    .form-label {
        display: block;
        margin-bottom: 10px;
        color: var(--dark);
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
    }

    input[type="password"] {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #eef0f7;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        background-color: #f8faff;
    }

    input[type="password"]:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(76, 110, 245, 0.1);
        background-color: var(--white);
        outline: none;
    }

    .btn-primary {
        width: 100%;
        padding: 16px;
        background: linear-gradient(45deg, var(--primary), var(--primary-dark));
        color: var(--white);
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .btn-primary:before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(
            90deg,
            transparent,
            rgba(255, 255, 255, 0.2),
            transparent
        );
        transition: 0.5s;
    }

    .btn-primary:hover:before {
        left: 100%;
    }

    .btn-primary:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(76, 110, 245, 0.2);
    }

    /* Password strength indicator */
    .password-strength {
        height: 4px;
        margin-top: 10px;
        border-radius: 2px;
        transition: all 0.3s ease;
        background: #eef0f7;
    }

    .password-strength.weak {
        background: #ff4444;
        width: 30%;
    }

    .password-strength.medium {
        background: #ffa000;
        width: 60%;
    }

    .password-strength.strong {
        background: #00C851;
        width: 100%;
    }

    /* Password match indicator */
    .password-match {
        font-size: 12px;
        margin-top: 5px;
        transition: all 0.3s ease;
    }

    .password-match.match {
        color: #00C851;
    }

    .password-match.mismatch {
        color: #ff4444;
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Add this HTML after your password inputs */
    .password-requirements {
        font-size: 12px;
        color: var(--gray);
        margin-top: 5px;
        padding-left: 15px;
    }

    .requirement {
        margin: 5px 0;
        display: flex;
        align-items: center;
        gap: 5px;
    }

    .requirement.valid::before {
        content: '✓';
        color: #00C851;
    }

    .requirement.invalid::before {
        content: '×';
        color: #ff4444;
    }

    /* Responsive Design */
    @media (max-width: 768px) {
        .container {
            padding: 15px;
        }

        .form-control {
            padding: 30px 20px;
        }

        h4 {
            font-size: 24px;
        }

        input[type="password"] {
            padding: 12px 15px;
        }

        .btn-primary {
            padding: 14px;
        }
    }

    /* Loading Animation */
    .loading {
        pointer-events: none;
        opacity: 0.7;
    }

    .loading::after {
        content: '';
        position: absolute;
        width: 20px;
        height: 20px;
        top: 50%;
        left: 50%;
        margin: -10px 0 0 -10px;
        border: 2px solid rgba(255,255,255,0.3);
        border-top-color: var(--white);
        border-radius: 50%;
        animation: spin 0.8s linear infinite;
    }

    @keyframes spin {
        to { transform: rotate(360deg); }
    }
</style>

<!-- Add this JavaScript for password validation -->
<script>
document.addEventListener('DOMContentLoaded', function() {
    const password = document.getElementById('password');
    const confirmPassword = document.getElementById('confirm_password');
    const form = document.querySelector('form');

    function checkPasswordMatch() {
        if (confirmPassword.value === '') {
            confirmPassword.style.borderColor = '#eef0f7';
        } else if (password.value === confirmPassword.value) {
            confirmPassword.style.borderColor = '#00C851';
        } else {
            confirmPassword.style.borderColor = '#ff4444';
        }
    }

    password.addEventListener('input', checkPasswordMatch);
    confirmPassword.addEventListener('input', checkPasswordMatch);

    form.addEventListener('submit', function(e) {
        const submitBtn = this.querySelector('button[type="submit"]');
        submitBtn.classList.add('loading');
    });
});
</script>
    </style>
    <div class="container p-5">
        <form method="post" class="form-control mt-5">
            <h4 class="text-center">Enter New Password</h4>
            <div class="mb-3">
                <label for="password" class="form-label">New Password</label>
                <input type="password" name="password" id="password" class="form-control" required>
            </div>
            <div class="mb-3">
                <label for="confirm_password" class="form-label">Confirm Password</label>
                <input type="password" name="confirm_password" id="confirm_password" class="form-control" required>
            </div>
            <button type="submit" name="submit" class="btn btn-primary">Reset Password</button>
        </form>
    </div>
</body>
</html>