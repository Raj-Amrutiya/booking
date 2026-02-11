<?php
$page_title = "Contact Us";
$current_page = "contact";

session_start();
include "includes/db.php";

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    // Initialize response array
    $response = array(
        'status' => 'error',
        'message' => ''
    );

    try {
        $database = new Database();
        $db = $database->getConnection();

        // Validate and sanitize input data
        $name = trim(filter_input(INPUT_POST, 'name', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $email = trim(filter_input(INPUT_POST, 'email', FILTER_SANITIZE_EMAIL));
        $phone = trim(filter_input(INPUT_POST, 'phone', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $subject = trim(filter_input(INPUT_POST, 'subject', FILTER_SANITIZE_FULL_SPECIAL_CHARS));
        $message = trim(filter_input(INPUT_POST, 'message', FILTER_SANITIZE_FULL_SPECIAL_CHARS));

        // Validation checks
        if (empty($name) || empty($email) || empty($subject) || empty($message)) {
            throw new Exception('Please fill in all required fields.');
        }
        
        if (!filter_var($email, FILTER_VALIDATE_EMAIL)) {
            throw new Exception('Please enter a valid email address.');
        }
        
        if (!empty($phone) && !preg_match('/^[0-9]{10}$/', $phone)) {
            throw new Exception('Please enter a valid 10-digit phone number.');
        }

        // Prepare and execute the SQL query
        $query = "INSERT INTO contact_messages (name, email, phone, subject, message) 
                 VALUES (?, ?, ?, ?, ?)";
        
        $stmt = $db->prepare($query);
        if (!$stmt) {
            throw new Exception('Database preparation error.');
        }

        $stmt->bind_param("sssss", $name, $email, $phone, $subject, $message);
        
        if ($stmt->execute()) {
            $response['status'] = 'success';
            $response['message'] = 'Thank you for your message. We will get back to you soon!';
            
            // Send email notification to admin
            $admin_email = "admin@example.com";
            $email_subject = "New Contact Form Submission: " . $subject;
            $email_body = "Name: $name\nEmail: $email\nPhone: $phone\nMessage:\n$message";
            
            $headers = "From: $email\r\n";
            $headers .= "Reply-To: $email\r\n";
            
            mail($admin_email, $email_subject, $email_body, $headers);
        } else {
            throw new Exception('Error saving your message. Please try again later.');
        }
        
        $stmt->close();
        
    } catch (Exception $e) {
        $response['message'] = $e->getMessage();
    } finally {
        if (isset($db)) {
            $db->close();
        }
    }

    // Handle response
    if ($response['status'] === 'success') {
        $_SESSION['success_message'] = $response['message'];
    } else {
        $_SESSION['error_message'] = $response['message'];
    }

    // For AJAX requests, return JSON
    if (!empty($_SERVER['HTTP_X_REQUESTED_WITH']) && 
        strtolower($_SERVER['HTTP_X_REQUESTED_WITH']) == 'xmlhttprequest') {
        header('Content-Type: application/json');
        echo json_encode($response);
        exit;
    }

    // For regular form submissions, redirect
    header('Location: contact.php');
    exit;
}

// Display messages for non-AJAX requests
if (isset($_SESSION['success_message'])) {
    echo '<div class="alert alert-success">
            <i class="fas fa-check-circle me-2"></i>' . 
            htmlspecialchars($_SESSION['success_message']) . 
          '</div>';
    unset($_SESSION['success_message']);
} elseif (isset($_SESSION['error_message'])) {
    echo '<div class="alert alert-danger">
            <i class="fas fa-exclamation-circle me-2"></i>' . 
            htmlspecialchars($_SESSION['error_message']) . 
          '</div>';
    unset($_SESSION['error_message']);
}
?>

<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<link rel="stylesheet" href="assets/css/contact.css">
<?php include 'includes/header.php'?>
<div class="contact-hero">
    <div class="hero-overlay"></div>
    <div class="hero-content">
        <h1>Get in Touch</h1>
        <p>We're here to help and answer any questions you might have</p>
    </div>
</div>

<div class="contact-section">
    <div class="contact-container">
        <!-- Contact Information Cards -->
        <div class="info-cards">
            <div class="info-card">
                <div class="icon-wrapper">
                    <i class="fas fa-map-marker-alt"></i>
                </div>
                <h3>Visit Us</h3>
                <p>123 Business Avenue</p>
                <p>New York, NY 10001</p>
                <p>United States</p>
            </div>

            <div class="info-card">
                <div class="icon-wrapper">
                    <i class="fas fa-phone-alt"></i>
                </div>
                <h3>Call Us</h3>
                <p>Toll-free: 1-800-123-4567</p>
                <p>International: +1 234 567 8900</p>
                <p>Fax: +1 234 567 8901</p>
            </div>

            <div class="info-card">
                <div class="icon-wrapper">
                    <i class="fas fa-envelope"></i>
                </div>
                <h3>Email Us</h3>
                <p>General: info@company.com</p>
                <p>Support: support@company.com</p>
                <p>Sales: sales@company.com</p>
            </div>

            <div class="info-card">
                <div class="icon-wrapper">
                    <i class="fas fa-clock"></i>
                </div>
                <h3>Working Hours</h3>
                <p>Monday - Friday: 9:00 AM - 6:00 PM</p>
                <p>Saturday: 10:00 AM - 4:00 PM</p>
                <p>Sunday: Closed</p>
            </div>
        </div>

        <!-- Contact Form Section -->
        <div class="contact-wrapper">
            <div class="form-section">
                <h2>Send us a Message</h2>
                <form class="contact-form" action="contact.php" method="POST">
                    <div class="form-row">
                        <div class="form-group">
                            <label for="name">Full Name</label>
                            <input type="text" id="name" name="name" required>
                        </div>
                        <div class="form-group">
                            <label for="email">Email Address</label>
                            <input type="email" id="email" name="email" required>
                        </div>
                    </div>

                    <div class="form-row">
                        <div class="form-group">
                            <label for="phone">Phone Number</label>
                            <input type="tel" id="phone" name="phone">
                        </div>
                        <div class="form-group">
                            <label for="subject">Subject</label>
                            <input type="text" id="subject" name="subject" required>
                        </div>
                    </div>

                    <div class="form-group">
                        <label for="message">Message</label>
                        <textarea id="message" name="message" rows="6" required></textarea>
                    </div>

                    <div class="form-group">
                        <button type="submit" class="submit-btn">
                            <span>Send Message</span>
                            <i class="fas fa-paper-plane"></i>
                        </button>
                    </div>
                </form>
            </div>

            <div class="map-section">
                <div class="map-container">
                    <iframe 
                        src="https://www.google.com/maps/embed?pb=!1m16!1m12!1m3!1d461.20358471570324!2d70.79697630818255!3d22.36764536587447!2m3!1f0!2f0!3f0!3m2!1i1024!2i768!4f13.1!2m1!1sMarwadi%20University%20Rajkot!5e0!3m2!1sen!2sin!4v1740580776373!5m2!1sen!2sin"
                        width="100%" 
                        height="100%" 
                        style="border:0;" 
                        allowfullscreen="" 
                        loading="lazy" 
                        referrerpolicy="no-referrer-when-downgrade">
                    </iframe>
                </div>
            </div>
        </div>
    </div>
</div>

<?php
include 'includes/footer.php';
?>