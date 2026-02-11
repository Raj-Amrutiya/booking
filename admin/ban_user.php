<?php
include_once '../includes/session.php';
include_once '../includes/db.php';

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

// Handle ban/unban action
if (isset($_POST['toggle_ban'])) {
    $user_id = $_POST['user_id'];
    $new_status = $_POST['current_status'] === 'active' ? 'inactive' : 'active';
    
    $update_query = "UPDATE users SET 
                    status = ?
                    WHERE id = ?";
    $stmt = $db->prepare($update_query);
    $stmt->bind_param("ss", $new_status, $user_id);
    
    if ($stmt->execute()) {
        $_SESSION['success_message'] = "User status updated successfully.";
    } else {
        $_SESSION['error_message'] = "Error updating user status.";
    }
}

// Add these queries for the counters
$total_users_query = "SELECT COUNT(*) as count FROM users WHERE role != 'admin'";
$active_users_query = "SELECT COUNT(*) as count FROM users WHERE role != 'admin' AND status = 'active'";
$banned_users_query = "SELECT COUNT(*) as count FROM users WHERE role != 'admin' AND status = 'inactive'";
$total_bookings_query = "SELECT COUNT(*) as count FROM bookings";

$total_users = $db->query($total_users_query)->fetch_assoc()['count'];
$active_users = $db->query($active_users_query)->fetch_assoc()['count'];
$banned_users = $db->query($banned_users_query)->fetch_assoc()['count'];
$total_bookings = $db->query($total_bookings_query)->fetch_assoc()['count'];

// Fetch users with their details
$users_query = "SELECT 
    u.*,
    COUNT(b.id) as total_bookings,
    SUM(CASE WHEN b.status = 'completed' THEN b.total_price ELSE 0 END) as total_spent,
    u.username as banned_by_admin
FROM users u
LEFT JOIN bookings b ON u.id = b.user_id
WHERE u.role != 'admin'
GROUP BY u.id
ORDER BY u.created_at DESC";

$users_result = $db->query($users_query);
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>User Management - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .dashboard-container {
            display: flex;
            min-height: 100vh;
        }

        .main-content {
            flex: 1;
            margin-left: 250px;
            padding: 25px;
        }

        .user-management {
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.07);
        }

        .page-header {
            display: flex;
            justify-content: space-between;
            align-items: center;
            margin-bottom: 20px;
        }

        .user-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
        }

        .user-table th,
        .user-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .user-table th {
            background-color: #f8f9fa;
            font-weight: 600;
            color: #2c3e50;
        }

        .user-table tr:hover {
            background-color: #f8f9fa;
        }

        .ban-btn {
            padding: 6px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .ban-btn.ban {
            background-color: #e74c3c;
            color: white;
        }

        .ban-btn.unban {
            background-color: #2ecc71;
            color: white;
        }

        .user-status {
            padding: 4px 8px;
            border-radius: 4px;
            font-size: 12px;
            font-weight: 500;
        }

        .user-status.banned {
            background-color: #ffebee;
            color: #e74c3c;
        }

        .user-status.active {
            background-color: #e8f5e9;
            color: #2ecc71;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
            z-index: 1000;
        }

        .modal-content {
            background-color: white;
            padding: 25px;
            border-radius: 12px;
            width: 400px;
            position: absolute;
            top: 50%;
            left: 50%;
            transform: translate(-50%, -50%);
        }

        .modal-header {
            margin-bottom: 20px;
        }

        .modal-body {
            margin-bottom: 20px;
        }

        .modal-footer {
            display: flex;
            justify-content: flex-end;
            gap: 10px;
        }

        .form-group {
            margin-bottom: 15px;
        }

        .form-group label {
            display: block;
            margin-bottom: 5px;
            font-weight: 500;
        }

        .form-group textarea {
            width: 100%;
            padding: 8px;
            border: 1px solid #ddd;
            border-radius: 4px;
            resize: vertical;
        }

        .alert {
            padding: 12px;
            border-radius: 4px;
            margin-bottom: 20px;
        }

        .alert-success {
            background-color: #d4edda;
            color: #155724;
            border: 1px solid #c3e6cb;
        }

        .alert-error {
            background-color: #f8d7da;
            color: #721c24;
            border: 1px solid #f5c6cb;
        }

        @media (max-width: 1024px) {
            .main-content {
                margin-left: 200px;
            }
        }

        @media (max-width: 768px) {
            .dashboard-container {
                flex-direction: column;
            }
            .main-content {
                margin-left: 0;
            }
            .user-management {
                padding: 15px;
            }
            
            .user-table {
                display: block;
                overflow-x: auto;
            }
        }

        .stats-grid {
            display: grid;
            grid-template-columns: repeat(4, 1fr);
            gap: 20px;
            margin-bottom: 30px;
        }

        .stat-card {
            background: white;
            padding: 20px;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.07);
        }

        .stat-card h3 {
            margin: 0 0 10px 0;
            color: #666;
            font-size: 14px;
            font-weight: 500;
        }

        .stat-card .number {
            font-size: 24px;
            font-weight: 600;
            color: #2c3e50;
            margin-bottom: 5px;
        }

        .stat-card .icon {
            float: right;
            font-size: 24px;
            color: #3498db;
        }

        @media (max-width: 1200px) {
            .stats-grid {
                grid-template-columns: repeat(2, 1fr);
            }
        }

        @media (max-width: 768px) {
            .stats-grid {
                grid-template-columns: 1fr;
            }
        }

        .search-section {
            margin: 0 0 30px 0;
            padding: 25px;
            background: white;
            border-radius: 12px;
            box-shadow: 0 4px 6px rgba(0,0,0,0.07);
        }

        .search-bar {
            position: relative;
            max-width: 600px;
            margin: 0 auto;
        }

        .search-icon {
            position: absolute;
            left: 20px;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-color);
            font-size: 18px;
            opacity: 0.7;
            transition: all 0.3s ease;
        }

        #searchInput {
            width: 100%;
            padding: 15px 25px 15px 50px;
            border: 2px solid #eee;
            border-radius: 12px;
            font-size: 16px;
            color: var(--dark-color);
            transition: all 0.3s ease;
            background-color: var(--light-color);
        }

        #searchInput::placeholder {
            color: #95a5a6;
            font-size: 15px;
        }

        #searchInput:focus {
            outline: none;
            border-color: var(--secondary-color);
            box-shadow: 0 0 0 3px rgba(52, 152, 219, 0.1);
            background-color: white;
        }

        #searchInput:focus + .search-icon {
            color: var(--secondary-color);
            opacity: 1;
        }

        /* Loading State */
        .search-bar.loading .search-icon {
            animation: spin 1s linear infinite;
        }

        @keyframes spin {
            0% { transform: translateY(-50%) rotate(0deg); }
            100% { transform: translateY(-50%) rotate(360deg); }
        }

        /* Responsive Styles */
        @media (max-width: 768px) {
            .search-section {
                padding: 15px;
                margin-bottom: 20px;
            }

            #searchInput {
                padding: 12px 20px 12px 40px;
                font-size: 14px;
            }

            .search-icon {
                left: 15px;
                font-size: 16px;
            }
        }
    </style>
</head>
<body>
<div class="dashboard-container">
    <?php include 'sidebar.php'; ?>
    <div class="main-content">
        <div class="user-management">
            <div class="page-header">
                <h2>User Management</h2>            
            </div>

            <!-- Add Stats Grid -->
            <div class="stats-grid">
                <div class="stat-card">
                    <i class="fas fa-users icon"></i>
                    <h3>Total Users</h3>
                    <div class="number"><?php echo $total_users; ?></div>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-user-check icon"></i>
                    <h3>Active Users</h3>
                    <div class="number"><?php echo $active_users; ?></div>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-user-slash icon"></i>
                    <h3>Banned Users</h3>
                    <div class="number"><?php echo $banned_users; ?></div>
                </div>
                
                <div class="stat-card">
                    <i class="fas fa-calendar-check icon"></i>
                    <h3>Total Bookings</h3>
                    <div class="number"><?php echo $total_bookings; ?></div>
                </div>
            </div>

            <!-- Update the search section HTML -->
            <div class="search-section">
                <div class="search-bar">
                    <input type="text" 
                           id="searchInput" 
                           placeholder="Search users by username..."
                           autocomplete="off">
                    <i class="fas fa-search search-icon"></i>
                </div>
            </div>

            <table class="user-table">
                <thead>
                    <tr>
                        <th>User</th>
                        <th>Email</th>
                        <th>Total Bookings</th>
                        <th>Total Spent</th>
                        <th>Status</th>
                        <th>Ban Details</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody>
                    <?php while($user = $users_result->fetch_assoc()): ?>
                    <tr>
                        <td><?php echo htmlspecialchars($user['username']); ?></td>
                        <td><?php echo htmlspecialchars($user['email']); ?></td>
                        <td><?php echo $user['total_bookings']; ?></td>
                        <td>$<?php echo number_format($user['total_spent'], 2); ?></td>
                        <td>
                            <span class="user-status <?php echo $user['status']; ?>">
                                <?php echo $user['status']; ?>
                            </span>
                        </td>
                        <td>
                            <?php if (!($user['status'] == 'active')): ?>
                                <small>
                                    Banned by: Admin<br>
                                </small>
                            <?php endif; ?>
                        </td>
                        <td>
                            <button onclick="showBanModal(<?php echo $user['id']; ?>, '<?php echo $user['status']; ?>', '<?php echo htmlspecialchars($user['username']); ?>')" 
                                    class="ban-btn <?php echo $user['status']; ?>">
                                <?php echo $user['status'] === 'active' ? 'Ban' : 'Unban'; ?> User
                            </button>
                        </td>
                    </tr>
                    <?php endwhile; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<!-- Ban Confirmation Modal -->
<div id="banModal" class="modal">
    <div class="modal-content">
        <div class="modal-header">
            <h3 id="modalTitle">Ban User</h3>
        </div>
        <form id="banForm" method="POST">
            <input type="hidden" name="return_url" id="returnUrl">
            <div class="modal-body">
                <input type="hidden" name="user_id" id="userId">
                <input type="hidden" name="current_status" id="currentStatus">
                                    
                <p id="confirmationText"></p>
            </div>
            <div class="modal-footer">
                <button type="button" onclick="closeModal()" class="ban-btn" style="background-color: #95a5a6;">Cancel</button>
                <button type="submit" name="toggle_ban" class="ban-btn ban">Confirm</button>
            </div>
        </form>
    </div>
</div>

<script>
    function showBanModal(userId, currentStatus, userName) {
        const modal = document.getElementById('banModal');
        const modalTitle = document.getElementById('modalTitle');
        const confirmationText = document.getElementById('confirmationText');
        
        document.getElementById('userId').value = userId;
        document.getElementById('currentStatus').value = currentStatus;
        
        if (currentStatus === 'active') {
            modalTitle.textContent = 'Ban User';
            confirmationText.textContent = `Are you sure you want to ban ${userName}?`;
        } else {
            modalTitle.textContent = 'Unban User';
            confirmationText.textContent = `Are you sure you want to unban ${userName}?`;
        }
        
        modal.style.display = 'block';
    }

    function closeModal() {
        document.getElementById('banModal').style.display = 'none';
    }

    // Close modal when clicking outside
    window.onclick = function(event) {
        const modal = document.getElementById('banModal');
        if (event.target == modal) {
            modal.style.display = 'none';
        }
    }

    // Update the JavaScript to show loading state
    document.getElementById('searchInput').addEventListener('keyup', function() {
        const searchBar = this.parentElement;
        const searchIcon = searchBar.querySelector('.search-icon');
        const searchValue = this.value;
        
        // Show loading state
        searchIcon.classList.remove('fa-search');
        searchIcon.classList.add('fa-spinner');
        searchBar.classList.add('loading');

        // Create FormData object
        const formData = new FormData();
        formData.append('search', searchValue);

        // Send AJAX request
        fetch('search_users.php', {
            method: 'POST',
            body: formData
        })
        .then(response => response.text())
        .then(data => {
            // Update the table body with search results
            document.querySelector('.user-table tbody').innerHTML = data;
            
            // Remove loading state
            searchIcon.classList.remove('fa-spinner');
            searchIcon.classList.add('fa-search');
            searchBar.classList.remove('loading');
        })
        .catch(error => {
            console.error('Error:', error);
            // Remove loading state on error
            searchIcon.classList.remove('fa-spinner');
            searchIcon.classList.add('fa-search');
            searchBar.classList.remove('loading');
        });
    });
</script>
</body>
</html>

