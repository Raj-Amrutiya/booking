<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Terms & Conditions - BookAny</title>
    
    <!-- CSS Libraries -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    
    <style>
          *{
       font-family: 'Times New Roman';
    } 
        :root {
            --primary: #2c3e50;
            --secondary: #3498db;
            --accent: #e74c3c;
            --light: #ecf0f1;
            --dark: #2c3e50;
        }

        .terms-header {
            background: linear-gradient(rgba(0,0,0,0.7), rgba(0,0,0,0.7)),
                        url('https://images.unsplash.com/photo-1566073771259-6a8506099945');
            height: 30vh;
            background-size: cover;
            color: white;
            display: flex;
            align-items: center;
            justify-content: center;
        }

        .terms-content {
            padding: 50px 0;
        }

        .terms-section {
            margin-bottom: 40px;
        }

        .terms-section h2 {
            color: var(--primary);
            border-left: 4px solid var(--secondary);
            padding-left: 15px;
            margin-bottom: 20px;
        }

        .terms-section p {
            line-height: 1.8;
            color: #666;
        }

        .terms-section ul {
            padding-left: 20px;
            margin-bottom: 20px;
        }

        .terms-section li {
            margin-bottom: 10px;
            color: #666;
        }

        .highlight-box {
            background-color: #f8f9fa;
            border-left: 4px solid var(--secondary);
            padding: 20px;
            margin: 20px 0;
            border-radius: 0 5px 5px 0;
        }

        .contact-info {
            background-color: var(--light);
            padding: 30px;
            border-radius: 10px;
            margin-top: 40px;
        }

        .contact-info h3 {
            color: var(--primary);
            margin-bottom: 20px;
        }

        .last-updated {
            font-style: italic;
            color: #888;
            margin-top: 40px;
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="#">BookAny</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="contact.php">Contact</a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <?php if(isset($_SESSION['user_id'])): ?>
                    <li class="nav-item dropdown">
                        <a class="nav-link dropdown-toggle" href="#" id="navbarDropdown" role="button" data-bs-toggle="dropdown">
                            <i class="fas fa-user"></i> <?php echo htmlspecialchars($_SESSION['username']); ?>
                        </a>
                        <ul class="dropdown-menu dropdown-menu-end">
                            <li><a class="dropdown-item" href="profile.php">My Profile</a></li>
                            <li><a class="dropdown-item" href="my_bookings.php">My Bookings</a></li>
                            <li><hr class="dropdown-divider"></li>
                            <li><a class="dropdown-item" href="logout.php">Logout</a></li>
                        </ul>
                    </li>
                <?php else: ?>
                    <li class="nav-item">
                        <a class="nav-link" href="login.php">Login</a>
                    </li>
                    <li class="nav-item">
                        <a class="nav-link" href="register.php">Register</a>
                    </li>
                <?php endif; ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Header -->
<header class="terms-header">
    <div class="container text-center">
        <h1>Terms & Conditions</h1>
    </div>
</header>

<!-- Terms Content -->
<div class="container terms-content">
    <div class="terms-section">
        <h2>1. Acceptance of Terms</h2>
        <p>By accessing and using BookAny's services, you agree to be bound by these Terms and Conditions. If you do not agree to these terms, please do not use our services.</p>
        
        <div class="highlight-box">
            <p><strong>Important:</strong> Please read these terms carefully before using our booking services.</p>
        </div>
    </div>

    <div class="terms-section">
        <h2>2. Booking and Cancellation</h2>
        <ul>
            <li><strong>Booking Confirmation:</strong> All bookings are subject to availability and confirmation.</li>
            <li><strong>Cancellation Policy:</strong> Cancellations must be made at least 24 hours before the scheduled service.</li>
            <li><strong>Refund Policy:</strong> Refunds will be processed according to the specific service provider's policies.</li>
            <li><strong>Modification:</strong> Booking modifications are subject to availability and may incur additional charges.</li>
        </ul>
    </div>

    <div class="terms-section">
        <h2>3. User Responsibilities</h2>
        <p>Users are responsible for:</p>
        <ul>
            <li>Providing accurate and complete information during booking</li>
            <li>Maintaining the confidentiality of their account credentials</li>
            <li>Complying with all applicable laws and regulations</li>
            <li>Ensuring they meet all requirements for their booked services</li>
        </ul>
    </div>

    <div class="terms-section">
        <h2>4. Payment Terms</h2>
        <p>All payments must be made through our secure payment gateway. We accept various payment methods including credit cards, debit cards, and net banking.</p>
        
        <div class="highlight-box">
            <p><strong>Security Notice:</strong> We use industry-standard encryption to protect your payment information.</p>
        </div>
    </div>

    <div class="terms-section">
        <h2>5. Privacy Policy</h2>
        <p>We are committed to protecting your privacy. Your personal information will be handled as described in our Privacy Policy.</p>
    </div>

    <div class="contact-info">
        <h3>Questions About Our Terms?</h3>
        <p>If you have any questions about these terms and conditions, please contact us:</p>
        <ul>
            <li>Email: legal@bookany.com</li>
            <li>Phone: +1 234 567 890</li>
            <li>Address: 123 Booking Street, City, Country</li>
        </ul>
    </div>

    <p class="last-updated">Last Updated: <?php echo date('F d, Y'); ?></p>
</div>

<!-- Footer -->
<footer class="bg-dark text-light py-4">
    <div class="container">
        <div class="row">
            <div class="col-md-4">
                <h5>About BookAny</h5>
                <p>Your comprehensive booking platform for all services.</p>
            </div>
            <div class="col-md-4">
                <h5>Quick Links</h5>
                <ul class="list-unstyled">
                    <li><a href="about.php" class="text-light">About Us</a></li>
                    <li><a href="contact.php" class="text-light">Contact</a></li>
                    <li><a href="terms.php" class="text-light">Terms & Conditions</a></li>
                </ul>
            </div>
            <div class="col-md-4">
                <h5>Contact Us</h5>
                <p>Email: contact@bookany.com<br>
                Phone: +1 234 567 890</p>
            </div>
        </div>
    </div>
</footer>

<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html> 