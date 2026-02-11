<?php
include_once '../includes/session.php';
include_once '../includes/db.php';
?>

<!DOCTYPE html>
<html>
<head>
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

        .feedback-section {
            margin-top: 20px;
        }

        .feedback-table {
            width: 100%;
            border-collapse: collapse;
            margin-top: 20px;
            background-color: white;
            box-shadow: 0 1px 3px rgba(0, 0, 0, 0.2);
        }

        .feedback-table th,
        .feedback-table td {
            padding: 12px;
            text-align: left;
            border-bottom: 1px solid #ddd;
        }

        .feedback-table th {
            background-color: #f5f5f5;
            font-weight: bold;
        }

        .feedback-table tr:hover {
            background-color: #f9f9f9;
        }

        .delete-btn {
            padding: 8px 12px;
            background-color: #ff4444;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            font-size: 14px;
        }

        .delete-btn:hover {
            background-color: #cc0000;
        }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
    <div class="container">
        <div class="header">
            <h2>Manage Feedback</h2>
        </div>

        <div class="search-section">
            <h3>Search Feedback</h3>
            <div class="search-box">
                <input type="text" 
                       id="searchInput" 
                       placeholder="Search by User ID or Feedback content">
                <button onclick="searchFeedback()">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
        </div>

        <div class="feedback-section">
            <table class="feedback-table">
                <thead>
                    <tr>
                        <th>Feedback ID</th>
                        <th>User ID</th>
                        <th>Comment</th>
                        <th>Action</th>
                    </tr>
                </thead>
                <tbody id="feedbackTableBody">
                <?php
                $database = new Database();
                $db = $database->getConnection();
                
                $query = "SELECT * FROM feedback";
                $result = $db->query($query);

                if ($result->num_rows > 0) {
                    while ($row = $result->fetch_assoc()) {
                        echo "<tr>";
                        echo "<td>" . htmlspecialchars($row['id']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['user_id']) . "</td>";
                        echo "<td>" . htmlspecialchars($row['comment']) . "</td>";
                        echo "<td>
                                <form method='POST' action='remove_feedback.php' style='display: inline;'>
                                    <input type='hidden' name='feedback_id' value='" . $row['id'] . "'>
                                    <button type='submit' class='delete-btn' onclick='return confirm(\"Are you sure you want to remove this feedback?\");'>
                                        <i class='fas fa-trash'></i> Remove
                                    </button>
                                </form>
                            </td>";
                        echo "</tr>";
                    }
                } else {
                    echo "<tr><td colspan='4'>No feedback found.</td></tr>";
                }
                ?>
                </tbody>
            </table>
        </div>
    </div>

    <script>
    function searchFeedback() {
        const searchValue = document.getElementById('searchInput').value;
        const tableBody = document.getElementById('feedbackTableBody');
        
        // Show loading state
        tableBody.innerHTML = '<tr><td colspan="4" style="text-align: center;">Loading...</td></tr>';

        // Add timestamp to prevent caching
        fetch('search_feedback.php?search=' + encodeURIComponent(searchValue) + '&t=' + Date.now())
            .then(response => {
                if (!response.ok) {
                    throw new Error('Network response was not ok');
                }
                return response.text();
            })
            .then(data => {
                tableBody.innerHTML = data;
            })
            .catch(error => {
                console.error('Error:', error);
                tableBody.innerHTML = '<tr><td colspan="4" style="text-align: center;">Error loading results</td></tr>';
            });
    }

    // Add event listener for real-time search with debounce
    let searchTimeout;
    document.getElementById('searchInput').addEventListener('input', function() {
        clearTimeout(searchTimeout);
        searchTimeout = setTimeout(searchFeedback, 500); // Wait 500ms after user stops typing
    });

    // Also keep the Enter key functionality
    document.getElementById('searchInput').addEventListener('keyup', function(e) {
        if (e.key === 'Enter') {
            clearTimeout(searchTimeout);
            searchFeedback();
        }
    });
    </script>
</body>
</html>