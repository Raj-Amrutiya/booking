<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('location:../login.php');
}
include_once '../includes/db.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Fetch dashboard statistics
$query = "SELECT 
    COUNT(*) as total_bookings,
    SUM(CASE WHEN DATE(created_at) = CURDATE() THEN 1 ELSE 0 END) as today_bookings,
    SUM(CASE WHEN status = 'pending' THEN 1 ELSE 0 END) as pending_bookings,
    SUM(CASE WHEN status = 'confirmed' THEN total_price ELSE 0 END) as total_revenue,
    SUM(CASE WHEN DATE(created_at) >= DATE_SUB(CURDATE(), INTERVAL 7 DAY) THEN 1 ELSE 0 END) as weekly_bookings
FROM bookings";

$result = $db->query($query);
$stats = $result->fetch_assoc();

// Get recent bookings
$recent_query = "SELECT b.*, u.username as username, s.name 
                 FROM bookings b 
                 LEFT JOIN users u ON b.user_id = u.id 
                 LEFT JOIN services s ON b.service_id = s.id 
                 ORDER BY b.created_at DESC LIMIT 5";
$recent_result = $db->query($recent_query);
?>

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
        background: var(--primary-color);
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
</style>

<div class="dashboard-container">
    <?php include 'sidebar.php'; ?>
    
    <div class="main-content">
        <div class="welcome-section">
            <h1>Welcome, Admin</h1>
            <p>Here's what's happening with your business today</p>
        </div>

        <div class="stats-grid">
            <div class="stats-card">
                <h4>Total Bookings</h4>
                <div class="number"><?php echo $stats['total_bookings']; ?></div>
                <div class="trend">↑ 12% vs last week</div>
            </div>
            <div class="stats-card">
                <h4>Today's Bookings</h4>
                <div class="number"><?php echo $stats['today_bookings']; ?></div>
                <div class="trend">↑ 5% vs yesterday</div>
            </div>
            <div class="stats-card">
                <h4>Pending Bookings</h4>
                <div class="number"><?php echo $stats['pending_bookings']; ?></div>
                <div class="trend">Requires attention</div>
            </div>
            <div class="stats-card">
                <h4>Total Revenue</h4>
                <div class="number">$<?php echo number_format($stats['total_revenue'], 2); ?></div>
                <div class="trend">↑ 8% vs last month</div>
            </div>
        </div>

        <div class="dashboard-grid">
            <div class="recent-bookings">
                <h3>Recent Bookings</h3>
                <table class="booking-table">
                    <thead>
                        <tr>
                            <th>Customer</th>
                            <th>Service</th>
                            <th>Date</th>
                            <th>Status</th>
                        </tr>
                    </thead>
                    <tbody>
                        <?php while($booking = $recent_result->fetch_assoc()): ?>
                        <tr>
                            <td><?php echo htmlspecialchars($booking['username']); ?></td>
                            <td><?php echo htmlspecialchars($booking['name']); ?></td>
                            <td><?php echo date('M d, Y', strtotime($booking['created_at'])); ?></td>
                            <td>
                                <span class="status-badge status-<?php echo strtolower($booking['status']); ?>">
                                    <?php echo ucfirst($booking['status']); ?>
                                </span>
                            </td>
                        </tr>
                        <?php endwhile; ?>
                    </tbody>
                </table>
            </div>
        </div>
    </div>
</div>