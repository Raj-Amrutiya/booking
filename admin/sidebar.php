<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
<style>
    :root {
        --primary-color: #2c3e50;
        --secondary-color: #3498db;
        --success-color: #2ecc71;
        --warning-color: #f1c40f;
        --danger-color: #e74c3c;
        --light-color: #f8f9fa;
        --dark-color: #343a40;
    }

    body {
        margin: 0;
        padding: 0;
        background-color: #f5f6fa;
    }

    .dashboard-container {
        display: flex;
        min-height: 100vh;
    }

    .sidebar {
        width: 250px;
        background: #2d3748;
        padding: 25px 0;
        position: fixed;
        height: 100vh;
        left: 0;
        top: 0;
    }

    .logo-section {
        padding: 0 25px 25px;
        border-bottom: 1px solid rgba(255, 255, 255, 0.1);
        margin-bottom: 25px;
    }

    .logo-section h2 {
        color: white;
        margin: 0;
        font-size: 24px;
    }

    .menu-grid {
        display: flex;
        flex-direction: column;
        gap: 5px;
        padding: 0 15px;
    }

    .menu-item {
        display: flex;
        align-items: center;
        padding: 12px 15px;
        text-decoration: none;
        color: rgba(255, 255, 255, 0.8);
        border-radius: 8px;
        transition: all 0.3s ease;
    }

    .menu-item:hover {
        background-color: rgba(255, 255, 255, 0.1);
        color: white;
        transform: translateX(5px);
    }

    .menu-item.active {
        background-color: var(--secondary-color);
        color: white;
    }

    .menu-item i {
        margin-right: 15px;
        width: 20px;
        text-align: center;
    }

    .menu-item h3 {
        margin: 0;
        font-size: 15px;
        font-weight: 500;
    }

    .main-content {
        flex: 1;
        margin-left: 250px;
        padding: 25px;
    }

    .welcome-section {
        background: linear-gradient(135deg, var(--primary-color), var(--secondary-color));
        color: white;
        padding: 30px;
        border-radius: 12px;
        margin-bottom: 30px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.1);
    }

    .welcome-section h1 {
        margin: 0;
        font-size: 28px;
        font-weight: 600;
    }

    .welcome-section p {
        margin: 10px 0 0;
        opacity: 0.9;
    }

    .stats-grid {
        display: grid;
        grid-template-columns: repeat(auto-fit, minmax(240px, 1fr));
        gap: 25px;
        margin-bottom: 30px;
    }

    .stats-card {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.07);
        transition: transform 0.3s ease;
    }

    .stats-card:hover {
        transform: translateY(-5px);
    }

    .stats-card h4 {
        color: var(--dark-color);
        margin: 0;
        font-size: 15px;
        text-transform: uppercase;
        letter-spacing: 0.5px;
    }

    .stats-card .number {
        font-size: 32px;
        font-weight: 700;
        margin: 15px 0;
        color: var(--primary-color);
    }

    .stats-card .trend {
        font-size: 14px;
        color: var(--success-color);
    }

    .dashboard-grid {
        display: grid;
        grid-template-columns: 2fr 1fr;
        gap: 25px;
        margin-bottom: 30px;
    }

    .recent-bookings {
        background: white;
        padding: 25px;
        border-radius: 12px;
        box-shadow: 0 4px 6px rgba(0,0,0,0.07);
    }

    .recent-bookings h3 {
        margin: 0 0 20px;
        color: var(--dark-color);
    }

    .booking-table {
        width: 100%;
        border-collapse: collapse;
    }

    .booking-table th,
    .booking-table td {
        padding: 12px;
        text-align: left;
        border-bottom: 1px solid #eee;
    }

    .booking-table th {
        font-weight: 600;
        color: var(--dark-color);
    }

    .status-badge {
        padding: 5px 12px;
        border-radius: 20px;
        font-size: 12px;
        font-weight: 500;
    }

    .status-pending {
        background-color: #fff3cd;
        color: #856404;
    }

    .status-completed {
        background-color: #d4edda;
        color: #155724;
    }

    @media (max-width: 1024px) {
        .sidebar {
            width: 200px;
        }
        .main-content {
            margin-left: 200px;
        }
    }

    @media (max-width: 768px) {
        .dashboard-container {
            flex-direction: column;
        }
        .sidebar {
            width: 100%;
            height: auto;
            position: relative;
            padding: 15px 0;
        }
        .main-content {
            margin-left: 0;
        }
        .logo-section {
            padding: 0 15px 15px;
        }
        .menu-grid {
            padding: 0 10px;
        }
        .stats-grid {
            grid-template-columns: 1fr;
        }
        .admin-dashboard {
            padding: 15px;
        }
    }

    
/* Service Management Styles */
.container {
    max-width: 1200px;
    margin-left: 250px;
    padding: 20px;
}
</style>

<div class="sidebar">
    <div class="logo-section">
        <h2>Admin Panel</h2>
    </div>
    <div class="menu-grid">
        <a href="admin_dashboard.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'admin_dashboard.php' ? 'active' : ''; ?>">
            <i class="fas fa-tachometer-alt"></i>
            <h3>Dashboard</h3>
        </a>
        <a href="bookings_management.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'bookings_management.php' ? 'active' : ''; ?>">
            <i class="fas fa-calendar-check"></i>
            <h3>Bookings</h3>
        </a>
        <a href="promotions_management.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'promotions_management.php' ? 'active' : ''; ?>">
            <i class="fas fa-percentage"></i>
            <h3>Promotions</h3>
        </a>
        <a href="feedback_management.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'feedback_management.php' ? 'active' : ''; ?>">
            <i class="fas fa-comments"></i>
            <h3>Feedback</h3>
        </a>
        <a href="message_management.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'message_management.php' ? 'active' : ''; ?>">
            <i class="fas fa-envelope"></i>
            <h3>Message</h3>
        </a>
        <a href="service_management.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'service_management.php' ? 'active' : ''; ?>">
            <i class="fas fa-cogs"></i>
            <h3>Services</h3>
        </a>
        <a href="ban_user.php" class="menu-item <?php echo basename($_SERVER['PHP_SELF']) == 'ban_user.php' ? 'active' : ''; ?>">
            <i class="fas fa-sliders-h"></i>
            <h3>Ban User</h3>
        </a>
        <a href="javascript:void(0);" onclick="confirmLogout()" class="menu-item">
            <i class="fas fa-sign-out-alt"></i>
            <h3>Logout</h3>
        </a>
    </div>
</div>
<script>
function confirmLogout() {
    if (confirm("Are you sure you want to logout?")) {
        window.location.href = "../logout.php";
    }
}
</script>