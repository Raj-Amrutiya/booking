<?php
include('includes/db.php');
$database = new Database();
$db = $database->getConnection();

use PHPMailer\PHPMailer\PHPMailer;
use PHPMailer\PHPMailer\SMTP;
use PHPMailer\PHPMailer\Exception;

function sendMail($email, $reset_token)
{
    require 'PHPMailer/Exception.php';
    require 'PHPMailer/SMTP.php';
    require 'PHPMailer/PHPMailer.php';

    $mail = new PHPMailer(true);

    try {
        $mail->isSMTP();
        $mail->Host       = 'smtp.gmail.com';
        $mail->SMTPAuth   = true;
        $mail->Username   = 'bookany96@gmail.com';
        $mail->Password   = 'rjch ohho ormv vnsa';
        $mail->SMTPSecure = PHPMailer::ENCRYPTION_SMTPS;
        $mail->Port       = 465;

        $mail->setFrom('bookany96@gmail.com', 'Book Any');
        $mail->addAddress($email);

        $mail->isHTML(true);
        $mail->Subject = 'Password Reset Link from Book Any';
        $mail->Body    = "<p>To Reset Your Password, please click the following link: <br> 
                          <a href='http://localhost/booking-system/update_password.php?email=$email&reset_token=$reset_token'>Reset Password</a></p>";
        $mail->send();
        return true;
    } catch (Exception $e) {
        return false;
    }
}

if (isset($_POST['send-link'])) {
    $email = $_POST['email'];
    $query = $db->prepare("SELECT * FROM `users` WHERE `email` = ?");
    $query->bind_param("s", $email);
    $query->execute();
    $result = $query->get_result();

    if ($result->num_rows) {
        $reset_token = bin2hex(random_bytes(16));
        date_default_timezone_set('Asia/Kolkata');
        $current_date = date('Y-m-d');

        $update = $db->prepare("UPDATE `users` SET `resettoken` = ?, `date` = ? WHERE `email` = ?");
        $update->bind_param("sss", $reset_token, $current_date, $email);

        if ($update->execute() && sendMail($email, $reset_token)) {
            echo "<script>alert('Password Reset Link Sent To Mail')</script>";
            echo "<script>window.location.href='index.php'</script>";
        } else {
            echo "Error updating record: " . $db->error;
        }
    } else {
        echo "Email not found";
    }
}

?>