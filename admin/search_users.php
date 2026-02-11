<?php
include_once '../includes/session.php';
include_once '../includes/db.php';

// Check if user is admin
if (!isset($_SESSION['user_id'])) {
    exit('Unauthorized access');
}

// Initialize database connection
$database = new Database();
$db = $database->getConnection();

if (isset($_POST['search'])) {
    $search = '%' . $_POST['search'] . '%';
    
    $query = "SELECT 
        u.*,
        COUNT(b.id) as total_bookings,
        SUM(CASE WHEN b.status = 'completed' THEN b.price ELSE 0 END) as total_spent
    FROM users u
    LEFT JOIN bookings b ON u.id = b.user_id
    WHERE u.role != 'admin' AND u.username LIKE ?
    GROUP BY u.id
    ORDER BY u.created_at DESC";

    $stmt = $db->prepare($query);
    $stmt->bind_param("s", $search);
    $stmt->execute();
    $result = $stmt->get_result();

    while ($user = $result->fetch_assoc()) {
        ?>
        <tr>
            <td><?php echo htmlspecialchars($user['username']); ?></td>
            <td><?php echo htmlspecialchars($user['email']); ?></td>
            <td><?php echo $user['total_bookings']; ?></td>
            <td>$<?php echo number_format($user['total_spent'], 2); ?></td>
            <td>
                <span class="status-badge <?php echo $user['status']; ?>">
                    <?php echo $user['status']; ?>
                </span>
            </td>
            <td>
                <?php if ($user['status'] == 'inactive'): ?>
                    <small>
                        Banned by: Admin<br>
                    </small>
                <?php endif; ?>
            </td>
            <td>
                <form method="POST" style="display: inline;">
                    <input type="hidden" name="user_id" value="<?php echo $user['id']; ?>">
                    <input type="hidden" name="current_status" value="<?php echo $user['status']; ?>">
                    <button type="button" 
                            onclick="showBanModal(<?php echo $user['id']; ?>, '<?php echo $user['status']; ?>', '<?php echo htmlspecialchars($user['username']); ?>')" 
                            class="ban-btn <?php echo $user['status'] === 'active' ? 'active' : 'inactive'; ?>">
                        <i class="fas <?php echo $user['status'] === 'active' ? 'fa-ban' : 'fa-user-check'; ?>"></i>
                        <?php echo $user['status'] === 'active' ? 'Ban User' : 'Unban User'; ?>
                    </button>
                </form>
            </td>
        </tr>
        <?php
    }
}
?> 