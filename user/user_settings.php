<?php
session_start();
// Enable error reporting
error_reporting(E_ALL);
ini_set('display_errors', 1);

// Database connection
$host = "localhost";
$dbname = "booking_system";
$username = "root";
$password = "";

$conn = new mysqli($host, $username, $password, $dbname);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Redirect if user is not logged in
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit();
}

$user_id = $_SESSION['user_id'];
$success_message = '';
$error_message = '';

// Fetch user data
$stmt = $conn->prepare("SELECT username, email, password FROM users WHERE id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
$stmt->close();

if (!$user) {
    die("User not found.");
}

// Handle profile update
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['update_profile'])) {
    $username = trim($_POST['username']);
    $email = trim($_POST['email']);

    if (!empty($username) && !empty($email) && filter_var($email, FILTER_VALIDATE_EMAIL)) {
        $update_stmt = $conn->prepare("UPDATE users SET username = ?, email = ? WHERE id = ?");
        $update_stmt->bind_param("ssi", $username, $email, $user_id);

        if ($update_stmt->execute()) {
            $success_message = "Settings updated successfully!";
            $user['username'] = $username;
            $user['email'] = $email;
        } else {
            $error_message = "Error updating settings: " . $update_stmt->error;
        }
        $update_stmt->close();
    } else {
        $error_message = "Invalid username or email format.";
    }
}

// Handle password change
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_POST['change_password'])) {
    $current_password = $_POST['current_password'] ?? '';
    $new_password = $_POST['new_password'] ?? '';
    $confirm_password = $_POST['confirm_password'] ?? '';

    if ($user['password'] !== $current_password) {
        $error_message = "Current password is incorrect.";
    } elseif (strlen($new_password) < 6) {
        $error_message = "New password must be at least 6 characters.";
    } elseif ($new_password !== $confirm_password) {
        $error_message = "New passwords do not match.";
    } else {
        $update_stmt = $conn->prepare("UPDATE users SET password = ? WHERE id = ?");
        $update_stmt->bind_param("si", $new_password, $user_id);

        if ($update_stmt->execute()) {
            $success_message = "Password changed successfully!";
        } else {
            $error_message = "Error changing password.";
        }
        $update_stmt->close();
    }
}
$conn->close();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Settings</title>
    <link rel="stylesheet" href="../assets/styles.css">
    <link rel="stylesheet" href="setting.css">
    <style>
          *{
       font-family: 'Times New Roman';
    } 
.sidebar {
    background-color: #2c3e50;
    color: white;
    width: 250px;
    height: 100vh;
    padding: 20px;
    box-sizing: border-box;
    position: fixed;
    left: 0;
    top: 0;
    display: flex;
    flex-direction: column;
    align-items: center;
    box-shadow: 2px 0 5px rgba(0, 0, 0, 0.1);
}

.sidebar h2 {
    text-align: center;
    margin-bottom: 30px;
    font-size: 24px;
    font-weight: 600;
}

.sidebar a {
    color: white;
    text-decoration: none;
    display: flex;
    align-items: center;
    gap: 10px;
    padding: 12px;
    width: 100%;
    text-align: left;
    border-radius: 5px;
    transition: background 0.3s, transform 0.3s;
}

.sidebar a:hover {
    background: #34495e;
    transform: translateX(5px);
}
    </style>
</head>
<body>
<div class="sidebar">
    <h2>Menu</h2>
    <a href="../index.php"><i class="fas fa-home"></i> Home</a>
    <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
    <a href="user_settings.php"><i class="fas fa-cog"></i> Settings</a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>
<div class="settings-page">
    <div class="container">
        <h2>User Settings</h2>
        <?php if ($success_message): ?>
            <div class="alert success"><?php echo htmlspecialchars($success_message); ?></div>
        <?php endif; ?>

        <?php if ($error_message): ?>
            <div class="alert error"><?php echo htmlspecialchars($error_message); ?></div>
        <?php endif; ?>

        <form method="POST">
            <input type="text" name="username" value="<?php echo htmlspecialchars($user['username']); ?>" required placeholder="Username">
            <input type="email" name="email" value="<?php echo htmlspecialchars($user['email']); ?>" required placeholder="Email">
            <button type="submit" name="update_profile">Save Changes</button>
        </form>

        <div class="toggle-section" onclick="togglePasswordSection()">Change Password</div>
        <div class="password-section" id="password-section">
            <form method="POST">
                <input type="password" name="current_password" required placeholder="Current Password">
                <input type="password" name="new_password" required placeholder="New Password">
                <input type="password" name="confirm_password" required placeholder="Confirm New Password">
                <button type="submit" name="change_password">Change Password</button>
            </form>
        </div>
    </div>
</div>

<script>
    function togglePasswordSection() {
        const section = document.getElementById("password-section");
        section.style.display = section.style.display === "block" ? "none" : "block";
    }
</script>

</body>
</html>
