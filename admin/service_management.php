<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('location:../login.php');
}
include_once '../includes/db.php'; // Include your database connection file

$database = new Database();
$db = $database->getConnection();

// Handle service deletion
if (isset($_GET['action']) && $_GET['action'] == 'delete' && isset($_GET['id'])) {
    $service_id = $_GET['id'];
    $delete_query = "DELETE FROM services WHERE id = ?";
    $delete_stmt = $db->prepare($delete_query);
    $delete_stmt->bind_param("i", $service_id);

    if ($delete_stmt->execute()) {
        echo "<p>Service deleted successfully!</p>";
    } else {
        echo "<p>Error deleting service: " . $delete_stmt->error . "</p>";
    }
}

// Search functionality
$search_query = "";
if (isset($_GET['search'])) {
    $search_query = $_GET['search'];
}

// Fetch all services based on the search query
$query = "SELECT * FROM services WHERE service_type LIKE ? OR service_type LIKE ?";
$search_param = "%" . $search_query . "%";
$stmt = $db->prepare($query);
$stmt->bind_param("ss", $search_param, $search_param);
$stmt->execute();
$result = $stmt->get_result();
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/5.15.4/css/all.min.css">
    <style>
        .container {
            margin-left: 250px;
            padding: 20px;
            background-color: #ffffff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .container h2 {
            color: #333;
            border-bottom: 2px solid #007bff;
            padding-bottom: 10px;
            margin-bottom: 30px;
        }

        /* Search Form */
        .search-form {
            background: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 30px;
        }

        .search-form input[type="text"] {
            width: 70%;
            padding: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            margin-right: 10px;
        }

        .search-form input[type="submit"] {
            padding: 10px 20px;
            background: #007bff;
            color: white;
            border: none;
            border-radius: 4px;
            cursor: pointer;
            transition: background 0.3s;
        }

        .search-form input[type="submit"]:hover {
            background: #0056b3;
        }

        /* Services List */
        .services-list {
            list-style: none;
            padding: 0;
        }

        .service-item {
            background: white;
            padding: 15px;
            margin-bottom: 10px;
            border: 1px solid #ddd;
            border-radius: 4px;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: box-shadow 0.3s;
        }

        .service-item:hover {
            box-shadow: 0 2px 5px rgba(0,0,0,0.1);
        }

        .service-info {
            flex-grow: 1;
        }

        .service-actions {
            display: flex;
            gap: 10px;
        }

        .action-link {
            padding: 6px 12px;
            border-radius: 4px;
            text-decoration: none;
            transition: background 0.3s;
        }

        .edit-link {
            background: #28a745;
            color: white;
        }

        .edit-link:hover {
            background: #218838;
        }

        .delete-link {
            background: #dc3545;
            color: white;
        }

        .delete-link:hover {
            background: #c82333;
        }

        .add-service-link {
            display: inline-block;
            margin-top: 20px;
            padding: 10px 20px;
            background-color: #28a745;
            color: white;
            text-decoration: none;
            border-radius: 4px;
        }

        .add-service-link:hover {
            background-color: #218838;
        }

        .back-link {
            display: inline-block;
            margin-top: 10px;
            color: #6c757d;
            text-decoration: none;
        }

        .back-link:hover {
            color: #5a6268;
            text-decoration: underline;
        }

        .loading {
            text-align: center;
            padding: 20px;
            color: #666;
        }

        .loading:after {
            content: '...';
            animation: dots 1s steps(5, end) infinite;
        }

        @keyframes dots {
            0%, 20% { content: '.'; }
            40% { content: '..'; }
            60% { content: '...'; }
            80%, 100% { content: ''; }
        }

        /* Enhanced Search Button Styles */
        .search-button {
            position: absolute;
            right: 250px;
            top: 145px;
            transform: translateY(-50%);
            padding: 10px 20px;
            background: linear-gradient(to right, #007bff, #0056b3);
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: all 0.3s ease;
            font-weight: 500;
            display: flex;
            align-items: center;
            gap: 8px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .search-button:hover {
            background: linear-gradient(to right, #0056b3, #004494);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.2);
            transform: translateY(-52%);
        }

        .search-button:active {
            transform: translateY(-48%);
            box-shadow: 0 1px 2px rgba(0, 0, 0, 0.2);
        }

        .search-button i {
            font-size: 14px;
        }

        /* Responsive adjustments for the button */
        @media (max-width: 768px) {
            .search-button {
                position: relative;
                right: 0;
                top: 0;
                transform: none;
                width: 100%;
                margin-top: 10px;
                justify-content: center;
            }

            .search-button:hover,
            .search-button:active {
                transform: none;
            }
        }
    </style>
    <title>Current Services</title>
</head>
<body>
<?php include 'sidebar.php'; ?>

    <div class="container">
        <h2>Current Services</h2>

        <div class="search-container">
            <form method="GET" action="" class="search-form" id="searchForm">
                <div class="search-wrapper">
                    <i class="fas fa-search search-icon"></i>
                    <input type="text" 
                           name="search" 
                           id="searchInput"
                           value="<?php echo htmlspecialchars($search_query); ?>" 
                           placeholder="Search by Service Type or Name"
                           class="search-input">
                    <button type="submit" class="search-button">
                        <i class="fas fa-search"></i> Search
                    </button>
                </div>
            </form>
        <a href="service_add.php" class="add-service-link">Add New Service</a>

        </div>


        <div id="searchResults">
            <?php
            // Move the existing results display code here
            if ($result->num_rows > 0) {
                echo "<ul class='services-list'>";
                while ($row = $result->fetch_assoc()) {
                    echo "<li class='service-item'>";
                    echo "<div class='service-info'>";
                    echo "Service ID: " . htmlspecialchars($row['id']) . " - Name: " . htmlspecialchars($row['name']) . " - Price: $" . number_format($row['price'], 2);
                    echo "</div>";
                    echo "<div class='service-actions'>";
                    echo "<a href='service_add.php?action=edit&id=" . $row['id'] . "' class='action-link edit-link'>Edit</a>";
                    echo "<a href='?action=delete&id=" . $row['id'] . "' onclick='return confirm(\"Are you sure you want to delete this service?\");' class='action-link delete-link'>Delete</a>";
                    echo "</div>";
                    echo "</li>";
                }
                echo "</ul>";
            } else {
                echo "<p>No services found.</p>";
            }
            ?>
        </div>

    </div>

    <script>
    document.addEventListener('DOMContentLoaded', function() {
        const searchInput = document.getElementById('searchInput');
        const searchResults = document.getElementById('searchResults');
        let searchTimeout;

        searchInput.addEventListener('input', function() {
            clearTimeout(searchTimeout);
            searchTimeout = setTimeout(performSearch, 300); // Debounce the search
        });

        function performSearch() {
            const searchQuery = searchInput.value;
            
            // Show loading state
            searchResults.innerHTML = '<div class="loading">Searching...</div>';

            fetch(`search_services.php?search=${encodeURIComponent(searchQuery)}`)
                .then(response => response.text())
                .then(data => {
                    searchResults.innerHTML = data;
                })
                .catch(error => {
                    console.error('Error:', error);
                    searchResults.innerHTML = '<p>Error performing search. Please try again.</p>';
                });
        }

        // Prevent form submission and use AJAX instead
        document.getElementById('searchForm').addEventListener('submit', function(e) {
            e.preventDefault();
            performSearch();
        });
    });
    </script>
</body>
</html>