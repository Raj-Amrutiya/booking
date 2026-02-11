<?php
include_once '../includes/session.php';
include_once '../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $current_password = $_POST['current_password'];
    $new_password = $_POST['new_password'];

    // Change password logic here
    echo "Password changed successfully.";
}
?>

<form method="POST" action="change_password.php">
    Current Password: <input type="password" name="current_password" required>
    New Password: <input type="password" name="new_password" required>
    <input type="submit" value="Change Password">
</form>