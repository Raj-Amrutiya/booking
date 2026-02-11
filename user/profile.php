<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

$host = "localhost";
$user = "root"; // Change if needed
$pass = ""; // Change if needed
$db = "booking_system"; // Ensure this is correct

$conn = new mysqli($host, $user, $pass, $db);
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch user data from the database (Replace with session-based login later)
$email = "rajamrutiya20064@gmail.com"; // Change dynamically based on logged-in user
$userResult = $conn->query("SELECT username, email, profile_picture FROM users WHERE email='$email'");
$user = $userResult->fetch_assoc();

$successMessage = "";
if ($_SERVER["REQUEST_METHOD"] == "POST" && isset($_FILES["profile_image"])) {
    $uploadDir = "uploads/";

    // Ensure the uploads directory exists
    if (!is_dir($uploadDir)) {
        mkdir($uploadDir, 0777, true);
    }

    // Check if directory is writable
    if (!is_writable($uploadDir)) {
        die("<p class='error'>Error: Upload directory is not writable. Please check folder permissions.</p>");
    }

    $imageName = basename($_FILES["profile_image"]["name"]);
    $imageTmp = $_FILES["profile_image"]["tmp_name"];
    $imagePath = $uploadDir . time() . "_" . $imageName; // Rename file with timestamp

    if (move_uploaded_file($imageTmp, $imagePath)) {
        // Update profile picture path in the database
        $updateQuery = "UPDATE users SET profile_picture='$imagePath' WHERE email='$email'";
        if ($conn->query($updateQuery) === TRUE) {
            $_SESSION['success_message'] = "Profile picture uploaded successfully!";
            header("Location: " . $_SERVER['PHP_SELF']); // Redirect to prevent duplicate form submission
            exit();
        } else {
            echo "<p class='error'>Error updating record: " . $conn->error . "</p>";
        }
    } else {
        echo "<p class='error'>Error uploading file. Check file permissions.</p>";
    }
}

// Retrieve the success message and then clear it from the session
if (isset($_SESSION['success_message'])) {
    $successMessage = $_SESSION['success_message'];
    unset($_SESSION['success_message']);
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Upload & Display Profile Picture</title>
    <script src="https://kit.fontawesome.com/a076d05399.js" crossorigin="anonymous"></script>
    <style>
          *{
       font-family: 'Times New Roman';
    } 
body {
    font-family: 'Times New Roman';
    background-color: #f4f7f6;
    color: #333;
    margin: 0;
    display: flex;
    height: 100vh;
    overflow: hidden;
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

.main-content {
    flex: 1;
    margin-left: 250px;
    padding: 40px;
    box-sizing: border-box;
    display: flex;
    justify-content: center;
    align-items: center;
    width: calc(100% - 250px);
    background: #ecf0f1;
}

.container {
    background: white;
    width: 400px;
    padding: 30px;
    border-radius: 10px;
    box-shadow: 0 0 15px rgba(0, 0, 0, 0.1);
    text-align: center;
}

h2 {
    color: rgb(190, 195, 200);
    margin-bottom: 20px;
    font-size: 22px;
    font-weight: 600;
}

form {
    margin-bottom: 20px;
}

input[type="file"] {
    width: 100%;
    padding: 10px;
    margin: 10px 0;
    border: 1px solid #bdc3c7;
    border-radius: 5px;
    font-size: 16px;
}

button {
    background-color: #2c3e50;
    color: white;
    padding: 12px;
    border: none;
    width: 100%;
    border-radius: 5px;
    cursor: pointer;
    font-size: 16px;
    transition: background 0.3s, transform 0.3s;
}

button:hover {
    background-color: #34495e;
    transform: translateY(-2px);
}

img {
    width: 150px;
    height: 150px;
    border-radius: 50%;
    border: 3px solid #2c3e50;
    margin-top: 20px;
}

.notification {
    position: fixed;
    top: 20px;
    right: 20px;
    background: rgba(0, 128, 0, 0.9);
    color: white;
    padding: 10px 20px;
    border-radius: 5px;
    box-shadow: 0 0 10px rgba(0, 0, 0, 0.2);
    display: none;
    animation: fadeOut 5s forwards;
}

@keyframes fadeOut {
    0% { opacity: 1; }
    80% { opacity: 1; }
    100% { opacity: 0; display: none; }
}
    </style>
    <script>
        document.addEventListener("DOMContentLoaded", function() {
            var successMessage = "<?php echo $successMessage; ?>";
            if (successMessage) {
                var notification = document.createElement("div");
                notification.className = "notification";
                notification.innerText = successMessage;
                document.body.appendChild(notification);
                notification.style.display = "block";
                setTimeout(function() {
                    notification.style.display = "none";
                }, 5000);
            }
        });
    </script>
</head>
<body>

<div class="sidebar">
    <h2>Menu</h2>
    <a href="../index.php"><i class="fas fa-home"></i> Home</a>
    <a href="profile.php"><i class="fas fa-user"></i> Profile</a>
    <a href="user_settings.php"><i class="fas fa-cog"></i> Settings</a>
    <a href="../logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
</div>

<div class="main-content">
    <div class="container">
        <h2>Upload Profile Picture</h2>
        <form action="" method="POST" enctype="multipart/form-data">
            <label>Profile Picture:</label>
            <input type="file" name="profile_image" accept="image/*" required><br>
            <button type="submit">Upload</button>
        </form>

        <h2>Profile</h2>
        <p><strong>Username:</strong> <?php echo htmlspecialchars($user['username']); ?></p>
        <p><strong>Email:</strong> <?php echo htmlspecialchars($user['email']); ?></p>

        <?php if (!empty($user['profile_picture'])): ?>
            <img src="<?php echo htmlspecialchars($user['profile_picture']); ?>" alt="Profile Picture">
        <?php else: ?>
            <p>No profile picture uploaded.</p>
        <?php endif; ?>
    </div>
</div>

</body>
</html>
