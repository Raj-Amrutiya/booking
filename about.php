<?php
session_start();
require_once 'includes/db.php';

// Set page variables
$page_title = "About Us";
$current_page = "about";

// Handle newsletter subscription
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['subscribe'])) {
    $email = filter_var($_POST['email'], FILTER_SANITIZE_EMAIL);
    
    $db = new Database();
    $conn = $db->getConnection();
    
    try {
        // Check if email already exists
        $stmt = $conn->prepare("SELECT id FROM subscribers WHERE email = ?");
        $stmt->bind_param("s", $email);
        $stmt->execute();
        $result = $stmt->get_result();
        
        if ($result->num_rows > 0) {
            $subscribe_message = "You are already subscribed!";
            $message_class = "alert-warning";
        } else {
            // Add new subscriber
            $stmt = $conn->prepare("INSERT INTO subscribers (email, status) VALUES (?, 'active')");
            $stmt->bind_param("s", $email);
            $stmt->execute();
            
            $subscribe_message = "Thank you for subscribing to our newsletter!";
            $message_class = "alert-success";
            
            // Send confirmation email
            require 'PHPMailer/PHPMailer.php';
            $mail = new PHPMailer\PHPMailer\PHPMailer();
            
            $mail->isSMTP();
            $mail->Host = 'smtp.gmail.com';
            $mail->SMTPAuth = true;
            $mail->Username = 'your-email@gmail.com'; // Your Gmail
            $mail->Password = 'your-app-password'; // Your Gmail App Password
            $mail->SMTPSecure = 'tls';
            $mail->Port = 587;
            
            $mail->setFrom('your-email@gmail.com', 'BookAny');
            $mail->addAddress($email);
            $mail->Subject = 'Welcome to BookAny Newsletter';
            $mail->Body = 'Thank you for subscribing to our newsletter. Stay tuned for updates!';
            
            $mail->send();
        }
    } catch (Exception $e) {
        $subscribe_message = "Subscription failed. Please try again.";
        $message_class = "alert-danger";
    }
}
?>

<link rel="stylesheet" href="assets/css/about.css">
<link rel="stylesheet" href="index.css">
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <!-- jQuery (required for Bootstrap) -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    
    <!-- Bootstrap Bundle with Popper -->
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    

<?php include 'includes/header.php'?>

<div class="about-hero">
    <div class="hero-content">
        <h1 class="animate-fade-down">Our Journey</h1>
        <p class="animate-fade-up">Discover the story behind our commitment to excellence in travel services</p>
    </div>
</div>

<div class="about-section">
    <div class="container">
        <!-- Vision & Mission -->
        <div class="vision-mission">
            <div class="vm-card">
                <div class="icon-wrapper">
                    <i class="fas fa-eye"></i>
                </div>
                <h2>Our Vision</h2>
                <p>To revolutionize the travel industry by providing innovative and seamless booking experiences that connect people to their dream destinations.</p>
            </div>
            
            <div class="vm-card">
                <div class="icon-wrapper">
                    <i class="fas fa-bullseye"></i>
                </div>
                <h2>Our Mission</h2>
                <p>To deliver exceptional travel services through cutting-edge technology, personalized experiences, and unwavering commitment to customer satisfaction.</p>
            </div>
        </div>

        <!-- Company Story -->
        <div class="company-story">
            <div class="story-content">
                <h2>Our Story</h2>
                <p>Founded in 2010, we began with a simple idea: make travel booking hassle-free. Today, we've grown into a leading platform serving millions of travelers worldwide.</p>
                <div class="story-stats">
                    <div class="stat-item">
                        <span class="stat-number" >1000000</span>
                        <span class="stat-label">Happy Customers</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number" >150</span>
                        <span class="stat-label">Countries Served</span>
                    </div>
                    <div class="stat-item">
                        <span class="stat-number">500</span>
                        <span class="stat-label">Team Members</span>
                    </div>
                </div>
            </div>
            <div class="story-image">
                <img src="assets/images/side.jpg" alt="Our Journey">
            </div>
        </div>

        <!-- Core Values -->
        <div class="core-values">
            <h2>Our Core Values</h2>
            <div class="values-grid">
                <div class="value-card">
                    <i class="fas fa-heart"></i>
                    <h3>Customer First</h3>
                    <p>We prioritize our customers' needs and satisfaction above all else.</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-shield-alt"></i>
                    <h3>Trust & Security</h3>
                    <p>We maintain the highest standards of security and reliability.</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-lightbulb"></i>
                    <h3>Innovation</h3>
                    <p>We continuously evolve and adapt to changing technologies.</p>
                </div>
                <div class="value-card">
                    <i class="fas fa-hands-helping"></i>
                    <h3>Collaboration</h3>
                    <p>We believe in the power of working together towards common goals.</p>
                </div>
            </div>
        </div>

        <!-- Team Section -->
        <div class="team-section">
            <h2>Meet Our Leadership</h2>
            <div class="team-grid">
                <div class="team-member">
                    <div class="member-image">
                        <img src="assets/images/team1.jpg" alt="Team Member">
                    </div>
                    <div class="member-info">
                        <h3>Falguni Nayar</h3>
                        <span class="position">CEO & Founder</span>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<!-- Footer Newsletter Section -->
<section class="newsletter-section py-5">
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8 text-center">
                <h3 style="color: black;">Subscribe to Our Newsletter</h3>
                <p class="text-muted mb-4"style="color: black;">Stay updated with our latest offers and news</p>
                
                <?php if (isset($subscribe_message)): ?>
                    <div class="alert <?php echo $message_class; ?> alert-dismissible fade show" role="alert">
                        <?php echo $subscribe_message; ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>
                
                <form method="POST" class="subscribe-form">
                    <div class="input-group">
                        <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                        <button type="submit" name="subscribe" class="btn btn-primary"> Subscribe <i class="fas fa-paper-plane md-2"></i>
                        </button>
                    </div>
                </form>
            </div>
        </div>
    </div>
</section>
<?php include 'includes/footer.php'; ?> 
<style>
      *{
       font-family: 'Times New Roman';
    } 
.newsletter-section {
    background: linear-gradient(rgba(0,0,0,0.02), rgba(0,0,0,0.02));
    padding: 60px 0;
    margin-top: 40px;
    border-top: 1px solid #eee;
}

.subscribe-form {
    max-width: 600px;
    margin: 0 auto;
}

.subscribe-form .form-control {
    height: 50px;
    border-radius: 25px 0 0 25px;
    padding: 0 25px;
    font-size: 1rem;
    border: 2px solid #e9ecef;
    border-right: none;
}

.subscribe-form .btn {
    border-radius: 0 25px 25px 0;
    padding: 0 35px;
    font-size: 1rem;
    height: 50px;
    background: #1a202c;
    border: none;
    transition: all 0.3s ease;
    color: white;
}

.subscribe-form .btn:hover {
    background:rgb(54, 127, 223);
    transform: translateY(-2px);
    box-shadow: 0 5px 15px rgba(52, 152, 219, 0.3);
}

.alert {
    border-radius: 15px;
    padding: 15px 25px;
    margin-bottom: 25px;
}
</style>
<script>
function confirmLogout() {
    if (confirm("Are you sure you want to logout?")) {
        window.location.href = "logout.php";
    }
}
</script>
