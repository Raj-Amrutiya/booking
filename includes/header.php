<?php
$wallet_url = "/booking-system2/features/wallet/wallet.php";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookAny</title>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

    <style>
        * {
            font-family: 'Times New Roman';
        } 
        .nav-item.dropdown {
            position: relative;
        }
        
        .user-dropdown {
            display: none;
            position: absolute;
            right: 0;
            background-color: #fff;
            min-width: 160px;
            box-shadow: 0 8px 16px rgba(0,0,0,0.2);
            z-index: 1000;
            border-radius: 4px;
        }
        
        .user-dropdown a {
            color: #333;
            padding: 12px 16px;
            text-decoration: none;
            display: block;
        }
        
        .user-dropdown a:hover {
            background-color: #f8f9fa;
        }
        
        .user-dropdown .divider {
            height: 1px;
            background-color: #e9ecef;
            margin: 4px 0;
        }
        
        .nav-item.dropdown:hover .user-dropdown {
            display: block;
        }
    </style>
</head>
<body>

<!-- Navigation -->
<nav class="navbar navbar-expand-lg navbar-dark bg-dark">
    <div class="container">
        <a class="navbar-brand" href="/booking-system2/index.php">BookAny</a>
        <button class="navbar-toggler" type="button" data-bs-toggle="collapse" data-bs-target="#navbarNav">
            <span class="navbar-toggler-icon"></span>
        </button>
        <div class="collapse navbar-collapse" id="navbarNav">
            <ul class="navbar-nav me-auto">
                <li class="nav-item">
                    <a class="nav-link" href="http://localhost/booking-system/index.php">Home</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="http://localhost/booking-system/about.php">About</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="http://localhost/booking-system/contact.php">Contact</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="http://localhost/booking-system/features/help/help.php">Help</a>
                </li>
                <li class="nav-item">
                    <a class="nav-link" href="http://localhost/booking-system/wallet/wallet.php">Wallet</a>
                </li>
            </ul>
            <ul class="navbar-nav">
                <?php
                if(isset($_SESSION['user_id'])) {
                    // User is logged in - show user dropdown menu
                    echo '<li class="nav-item dropdown">
                            <button class="nav-link dropdown-toggle" type="button" id="navbarDropdown" 
                               data-bs-toggle="dropdown" aria-expanded="false">
                                <i class="fas fa-user"></i> ' . htmlspecialchars($_SESSION['user_name']) . '
                            </button>
                            <ul class="dropdown-menu dropdown-menu-end" aria-labelledby="navbarDropdown">
                                <li><a class="dropdown-item" href="http://localhost/booking-system/user/profile.php">My Profile</a></li>
                                <li><a class="dropdown-item" href="http://localhost/booking-system/booking/booking_history.php">My Bookings</a></li>
                                <li><hr class="dropdown-divider"></li>
                                <li><a class="dropdown-item" href="javascript:void(0);" onclick="confirmLogout()">Logout</a></li>
                            </ul>
                          </li>';
                } else {
                    // User is not logged in - show login/register buttons
                    echo '<li class="nav-item">
                            <a class="nav-link" href="http://localhost/booking-system/login.php">Login</a>
                          </li>
                          <li class="nav-item">
                            <a class="nav-link" href="http://localhost/booking-system/register.php">Register</a>
                          </li>';
                }
                ?>
            </ul>
        </div>
    </div>
</nav>

<!-- Bootstrap Bundle with Popper -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>

<script>
    function confirmLogout() {
        if (confirm("Are you sure you want to logout?")) {
            window.location.href = "http://localhost/booking-system/logout.php";
        }
    }
</script>

</body>
</html>
