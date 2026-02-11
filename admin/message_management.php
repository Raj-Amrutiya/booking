<?php
require_once '../includes/db.php';
include_once '../includes/session.php';
$page_title = "Message Management";

try {
    $database = new Database();
    $db = $database->getConnection();
    
    // Handle message deletion
    if (isset($_POST['delete']) && isset($_POST['message_id'])) {
        $stmt = $db->prepare("DELETE FROM contact_messages WHERE id = ?");
        $stmt->bind_param("i", $_POST['message_id']);
        
        if ($stmt->execute()) {
            $_SESSION['success_message'] = "Message deleted successfully.";
        } else {
            $_SESSION['error_message'] = "Error deleting message.";
        }
        
        header('Location: message_management.php');
        exit;
    }

    // Handle marking as read/unread
    if (isset($_POST['toggle_read']) && isset($_POST['message_id'])) {
        $stmt = $db->prepare("UPDATE contact_messages SET is_read = NOT is_read WHERE id = ?");
        $stmt->bind_param("i", $_POST['message_id']);
        $stmt->execute();
    }

    // Modify the message fetching logic to include search
    $search = isset($_GET['search']) ? trim($_GET['search']) : '';
    
    if ($search) {
        $query = "SELECT * FROM contact_messages WHERE 
                  LOWER(name) LIKE LOWER(?) OR 
                  LOWER(email) LIKE LOWER(?) OR 
                  LOWER(subject) LIKE LOWER(?) OR 
                  LOWER(message) LIKE LOWER(?) 
                  ORDER BY submitted_at DESC";
        $search_param = "%$search%";
        $stmt = $db->prepare($query);
        $stmt->bind_param("ssss", $search_param, $search_param, $search_param, $search_param);
    } else {
        $query = "SELECT * FROM contact_messages ORDER BY submitted_at DESC";
        $stmt = $db->prepare($query);
    }
    
    $stmt->execute();
    $result = $stmt->get_result();
    
} catch (Exception $e) {
    $_SESSION['error_message'] = "Database error: " . $e->getMessage();
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Message Management - Admin Panel</title>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .container {
            margin-left: 250px;
            padding: 20px;
            background-color: #ffffff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .header {
            text-align: center;
            margin-bottom: 30px;
        }

        .search-section {
            margin-bottom: 30px;
            padding: 20px;
            background-color: #f5f5f5;
            border-radius: 5px;
        }

        .search-box {
            display: flex;
            gap: 10px;
        }

        .search-box input[type="text"] {
            flex: 1;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        .search-box button {
            padding: 10px 20px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .search-box button:hover {
            background-color: #45a049;
        }

        /* Table Styles */
        .messages-table, .promotions-table, .services-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: white;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }

        .messages-table th,
        .messages-table td,
        .promotions-table th,
        .promotions-table td,
        .services-table th,
        .services-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .messages-table th,
        .promotions-table th,
        .services-table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }

        .messages-table tr:hover,
        .promotions-table tr:hover,
        .services-table tr:hover {
            background-color: #f9f9f9;
        }

        /* Button Styles */
        .btn {
            padding: 8px 12px;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
            margin: 0 5px;
        }

        .btn-view {
            background-color: #007bff;
            color: white;
        }

        .btn-edit {
            background-color: #28a745;
            color: white;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
        }

        .btn:hover {
            opacity: 0.9;
        }

        .message-management {
            margin-left: 250px;
            padding: 20px;
            background-color: #ffffff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .messages-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background: #fff;
            box-shadow: 0 1px 3px rgba(0,0,0,0.1);
        }

        .messages-table th,
        .messages-table td {
            padding: 12px 15px;
            text-align: left;
            border-bottom: 1px solid #eee;
        }

        .messages-table th {
            background-color: #f8f9fa;
            font-weight: 600;
        }

        .messages-table tr:hover {
            background-color: #f5f5f5;
        }

        .message-actions {
            display: flex;
            gap: 10px;
        }

        .btn-view {
            background-color: #007bff;
            color: white;
        }

        .btn-delete {
            background-color: #dc3545;
            color: white;
        }

        .btn-read {
            background-color: #28a745;
            color: white;
        }

        .btn-unread {
            background-color: #6c757d;
            color: white;
        }

        .pagination {
            display: flex;
            justify-content: center;
            gap: 10px;
            margin-top: 20px;
        }

        .page-link {
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            color: #007bff;
            text-decoration: none;
        }

        .page-link.active {
            background-color: #007bff;
            color: white;
            border-color: #007bff;
        }

        .message-unread {
            font-weight: bold;
        }

        .modal {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background-color: rgba(0,0,0,0.5);
        }

        .modal-content {
            position: relative;
            background-color: #fff;
            margin: 10% auto;
            padding: 20px;
            width: 80%;
            max-width: 600px;
            border-radius: 5px;
        }

        .close {
            position: absolute;
            right: 20px;
            top: 10px;
            font-size: 28px;
            cursor: pointer;
        }

        .message-details {
            margin-top: 20px;
        }

        .message-header {
            margin-bottom: 15px;
            padding-bottom: 15px;
            border-bottom: 1px solid #eee;
        }

        .message-body {
            white-space: pre-wrap;
        }

        .search-container {
            margin: 20px 0;
        }

        .search-form {
            display: flex;
            gap: 10px;
            max-width: 600px;
        }

        .search-input {
            flex: 1;
            padding: 8px 12px;
            border: 1px solid #ddd;
            border-radius: 4px;
            font-size: 14px;
        }

        .btn-search {
            background-color: #007bff;
            color: white;
        }

        .btn-clear {
            background-color: #6c757d;
            color: white;
            text-decoration: none;
            display: inline-flex;
            align-items: center;
        }

        .message-preview {
            max-width: 300px;
            white-space: nowrap;
            overflow: hidden;
            text-overflow: ellipsis;
        }

        .search-results {
            margin-top: 10px;
            color: #666;
            font-style: italic;
        }
        
        .btn-clear:hover {
            background-color: #5a6268;
        }
    </style>
</head>
<body>
    <?php include 'sidebar.php'; ?>

    <div class="message-management">
        <h1>Message Management</h1>
        
        <?php include '../includes/alert.php'; ?>

        <!-- Add search form -->
        <div class="search-container">
            <div class="search-form">
                <input type="text" name="search" placeholder="Search messages..." 
                       value="<?php echo htmlspecialchars($search); ?>" class="search-input" id="searchInput">
                <button type="button" class="btn btn-search" id="searchButton">
                    <i class="fas fa-search"></i> Search
                </button>
                <button type="button" class="btn btn-clear" id="clearButton" style="display: none;">
                    <i class="fas fa-times"></i> Clear
                </button>
            </div>
        </div>

        <table class="messages-table">
            <thead>
                <tr>
                    <th>Date</th>
                    <th>Name</th>
                    <th>Email</th>
                    <th>Subject</th>
                    <th>Message</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr class="<?php echo $row['is_read'] ? '' : 'message-unread'; ?>">
                        <td><?php echo date('Y-m-d H:i', strtotime($row['submitted_at'])); ?></td>
                        <td><?php echo htmlspecialchars($row['name']); ?></td>
                        <td><?php echo htmlspecialchars($row['email']); ?></td>
                        <td><?php echo htmlspecialchars($row['subject']); ?></td>
                        <td class="message-preview"><?php echo htmlspecialchars(substr($row['message'], 0, 100)) . (strlen($row['message']) > 100 ? '...' : ''); ?></td>
                        <td class="message-actions">
                            <button class="btn btn-view" onclick="viewMessage(<?php echo $row['id']; ?>)">
                                <i class="fas fa-eye"></i>
                            </button>
                            <form method="POST" style="display: inline;">
                                <input type="hidden" name="message_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="toggle_read" value="1">
                                <button type="submit" class="btn <?php echo $row['is_read'] ? 'btn-unread' : 'btn-read'; ?>">
                                    <i class="fas <?php echo $row['is_read'] ? 'fa-envelope' : 'fa-envelope-open'; ?>"></i>
                                </button>
                            </form>
                            <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this message?');">
                                <input type="hidden" name="message_id" value="<?php echo $row['id']; ?>">
                                <input type="hidden" name="delete" value="1">
                                <button type="submit" class="btn btn-delete">
                                    <i class="fas fa-trash"></i>
                                </button>
                            </form>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>
    </div>

    <!-- Message View Modal -->
    <div id="messageModal" class="modal">
        <div class="modal-content">
            <span class="close">&times;</span>
            <div id="messageDetails" class="message-details"></div>
        </div>
    </div>

    <script>
        function viewMessage(messageId) {
            fetch(`get_message.php?id=${messageId}`)
                .then(response => response.json())
                .then(data => {
                    const modal = document.getElementById('messageModal');
                    const details = document.getElementById('messageDetails');
                    
                    details.innerHTML = `
                        <div class="message-header">
                            <h2>${data.subject}</h2>
                            <p><strong>From:</strong> ${data.name} (${data.email})</p>
                            <p><strong>Phone:</strong> ${data.phone || 'Not provided'}</p>
                            <p><strong>Date:</strong> ${new Date(data.created_at).toLocaleString()}</p>
                        </div>
                        <div class="message-body">${data.message}</div>
                    `;
                    
                    modal.style.display = 'block';
                })
                .catch(error => console.error('Error:', error));
        }

        // Close modal when clicking the X or outside the modal
        document.querySelector('.close').onclick = function() {
            document.getElementById('messageModal').style.display = 'none';
        }

        window.onclick = function(event) {
            const modal = document.getElementById('messageModal');
            if (event.target == modal) {
                modal.style.display = 'none';
            }
        }

        // Add AJAX search functionality
        const searchInput = document.getElementById('searchInput');
        const searchButton = document.getElementById('searchButton');
        const clearButton = document.getElementById('clearButton');
        const messagesTableBody = document.querySelector('.messages-table tbody');
        
        let searchTimeout;

        function performSearch() {
            const searchTerm = searchInput.value.trim();
            clearButton.style.display = searchTerm ? 'inline-block' : 'none';
            
            // Show loading state
            messagesTableBody.innerHTML = '<tr><td colspan="6" style="text-align: center;">Loading...</td></tr>';
            
            fetch(`ajax_search_messages.php?search=${encodeURIComponent(searchTerm)}`, {
                headers: {
                    'X-Requested-With': 'XMLHttpRequest'
                }
            })
            .then(response => response.json())
            .then(data => {
                if (data.success) {
                    updateTable(data.messages);
                } else {
                    throw new Error(data.error);
                }
            })
            .catch(error => {
                messagesTableBody.innerHTML = `<tr><td colspan="6" style="text-align: center; color: red;">Error: ${error.message}</td></tr>`;
            });
        }

        function updateTable(messages) {
            messagesTableBody.innerHTML = messages.map(message => `
                <tr class="${message.is_read ? '' : 'message-unread'}">
                    <td>${message.submitted_at}</td>
                    <td>${message.name}</td>
                    <td>${message.email}</td>
                    <td>${message.subject}</td>
                    <td class="message-preview">${message.message}</td>
                    <td class="message-actions">
                        <button class="btn btn-view" onclick="viewMessage(${message.id})">
                            <i class="fas fa-eye"></i>
                        </button>
                        <form method="POST" style="display: inline;">
                            <input type="hidden" name="message_id" value="${message.id}">
                            <input type="hidden" name="toggle_read" value="1">
                            <button type="submit" class="btn ${message.is_read ? 'btn-unread' : 'btn-read'}">
                                <i class="fas ${message.is_read ? 'fa-envelope' : 'fa-envelope-open'}"></i>
                            </button>
                        </form>
                        <form method="POST" style="display: inline;" onsubmit="return confirm('Are you sure you want to delete this message?');">
                            <input type="hidden" name="message_id" value="${message.id}">
                            <input type="hidden" name="delete" value="1">
                            <button type="submit" class="btn btn-delete">
                                <i class="fas fa-trash"></i>
                            </button>
                        </form>
                    </td>
                </tr>
            `).join('');
        }

        // Add event listeners
        searchInput.addEventListener('input', () => {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 300);
        });

        searchButton.addEventListener('click', performSearch);

        clearButton.addEventListener('click', () => {
            searchInput.value = '';
            performSearch();
        });

        // Initial load
        performSearch();
    </script>
</body>
</html> 