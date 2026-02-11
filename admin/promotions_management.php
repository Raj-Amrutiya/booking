<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('location:../login.php');
}
include_once '../includes/db.php'; // Include your database connection file

// Create a new database connection
$database = new Database();
$db = $database->getConnection();

// Handle form submission for creating a new promotion
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['create_promotion'])) {
    $promotion_code = $_POST['promotion_code'];
    $discount = $_POST['discount'];

    // Prepare and execute the query to insert the new promotion
    $query = "INSERT INTO promotions (code, discount, is_active) VALUES (?, ?, 1)"; // Assuming is_active is set to 1 by default
    $stmt = $db->prepare($query);
    $stmt->bind_param("si", $promotion_code, $discount);

    if (!($stmt->execute())) {
        echo "<p>Error creating promotion: " . $stmt->error . "</p>";
    }
}

// Handle activation and deactivation of promotions
if (isset($_GET['action']) && isset($_GET['id'])) {
    $promotion_id = $_GET['id'];
    $action = $_GET['action'];

    if ($action == 'activate') {
        $update_query = "UPDATE promotions SET is_active = 1 WHERE id = ?";
    } elseif ($action == 'deactivate') {
        $update_query = "UPDATE promotions SET is_active = 0 WHERE id = ?";
    }

    $update_stmt = $db->prepare($update_query);
    $update_stmt->bind_param("i", $promotion_id);
    if ($update_stmt->execute()) {
        echo "<p>Promotion " . ($action == 'activate' ? "activated" : "deactivated") . " successfully!</p>";
    } else {
        echo "<p>Error updating promotion: " . $update_stmt->error . "</p>";
    }
}

// Add this near the top of the PHP section
if (isset($_GET['search'])) {
    $search = "%" . $_GET['search'] . "%";
    $query = "SELECT * FROM promotions WHERE code LIKE ?";
    $stmt = $db->prepare($query);
    $stmt->bind_param("s", $search);
    $stmt->execute();
    $result = $stmt->get_result();
} else {
    // Query to select all promotions
    $query = "SELECT * FROM promotions"; // Fetch all promotions regardless of their active status
    $result = $db->query($query);
}

// HTML structure to display promotions and the form to create a new promotion
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/styles.css"> <!-- Link to your CSS file -->
    <title>Manage Promotions</title>
    <style>
        .container {
            margin-left: 250px;
            padding: 20px;
            background-color: #ffffff;
            box-shadow: 0 0 10px rgba(0, 0, 0, 0.1);
            border-radius: 8px;
        }

        .content-wrapper {
            display: flex;
            gap: 30px;
            background-color: #ffffff;
            padding: 20px;
            border-radius: 8px;
        }

        .promotions-list {
            flex: 2;
        }

        .create-promotion {
            flex: 1;
            background-color: #f8f9fa;
            padding: 1.5rem;
            border-radius: 8px;
            position: sticky;
            top: 2rem;
            height: fit-content;
            margin-top: 2.5rem;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Search Section Styles */
        .search-section {
            background-color: #f8f9fa;
            padding: 20px;
            border-radius: 8px;
            margin-bottom: 20px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.05);
        }

        .search-box {
            display: flex;
            gap: 10px;
        }

        .search-box input[type="text"] {
            flex: 1;
            padding: 12px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            transition: border-color 0.3s ease;
        }

        .search-box input[type="text"]:focus {
            border-color: #4CAF50;
            outline: none;
            box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.1);
        }

        .search-box button {
            padding: 12px 24px;
            background-color: #4CAF50;
            color: white;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: background-color 0.3s ease;
            display: flex;
            align-items: center;
            gap: 8px;
        }

        .search-box button:hover {
            background-color: #45a049;
        }

        /* Promotions List Styles */
        ul {
            list-style: none;
            padding: 0;
            margin: 0;
        }

        li {
            background-color: #ffffff;
            padding: 16px;
            margin-bottom: 12px;
            border-radius: 8px;
            border: 1px solid #e0e0e0;
            display: flex;
            justify-content: space-between;
            align-items: center;
            transition: transform 0.2s ease, box-shadow 0.2s ease;
        }

        li:hover {
            transform: translateY(-2px);
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
        }

        /* Create Promotion Form Styles */
        .create-promotion h3 {
            color: #333;
            margin-bottom: 20px;
            font-size: 1.2rem;
            padding-bottom: 10px;
            border-bottom: 2px solid #4CAF50;
        }

        .create-promotion form {
            display: grid;
            gap: 16px;
        }

        .create-promotion label {
            color: #555;
            font-weight: 500;
            font-size: 0.9rem;
            margin-bottom: 4px;
            display: block;
        }

        .create-promotion input[type="text"],
        .create-promotion input[type="number"] {
            width: 100%;
            padding: 10px;
            border: 1px solid #e0e0e0;
            border-radius: 6px;
            font-size: 14px;
            transition: all 0.3s ease;
        }

        .create-promotion input[type="text"]:focus,
        .create-promotion input[type="number"]:focus {
            border-color: #4CAF50;
            outline: none;
            box-shadow: 0 0 0 2px rgba(76, 175, 80, 0.1);
        }

        .create-promotion input[type="submit"] {
            background-color: #4CAF50;
            color: white;
            padding: 12px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 14px;
            font-weight: 500;
            transition: all 0.3s ease;
            text-transform: uppercase;
            letter-spacing: 0.5px;
        }

        .create-promotion input[type="submit"]:hover {
            background-color: #45a049;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        .create-promotion input[type="submit"]:active {
            transform: translateY(0);
        }

        /* Status Styles */
        .status-active {
            color: #4CAF50;
            font-weight: 500;
        }

        .status-inactive {
            color: #f44336;
            font-weight: 500;
        }

        /* Action Button Styles */
        .action-button {
            padding: 8px 16px;
            border-radius: 6px;
            color: white;
            text-decoration: none;
            font-size: 13px;
            font-weight: 500;
            transition: all 0.3s ease;
        }

        .activate {
            background-color: #4CAF50;
        }

        .deactivate {
            background-color: #f44336;
        }

        .action-button:hover {
            opacity: 0.9;
            transform: translateY(-1px);
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
        }

        /* Loading State */
        .loading {
            text-align: center;
            padding: 20px;
            color: #666;
            font-style: italic;
        }

        /* Responsive Design */
        @media (max-width: 1024px) {
            .content-wrapper {
                flex-direction: column;
            }

            .create-promotion {
                position: static;
                margin-top: 20px;
            }
        }
    </style>
</head>
<body>
<?php include 'sidebar.php'; ?>
    <div class="container">
        <h2>Manage Promotions</h2>
        
        <div class="search-section">
            <div class="search-box">
                <input type="text" 
                       id="search-input"
                       placeholder="Search promotions..." 
                       value="<?php echo isset($_GET['search']) ? htmlspecialchars($_GET['search']) : ''; ?>">
                <button onclick="searchPromotions()">
                    <i class="fas fa-search"></i> Search
                </button>
            </div>
        </div>

        <div class="content-wrapper">
            <div class="promotions-list">
                <h2>Available Promotions</h2>
                <div id="promotions-list">
                    <?php
                    // Initial promotions list
                    if ($result->num_rows > 0) {
                        echo "<ul>";
                        while ($row = $result->fetch_assoc()) {
                            echo "<li>";
                            echo "<div>";
                            echo "<strong>Promotion Code:</strong> " . htmlspecialchars($row['code']);
                            echo " - <strong>Discount:</strong> " . htmlspecialchars($row['discount']) . "%";
                            echo " - <strong>Status:</strong> <span class='status-" . ($row['is_active'] ? "active" : "inactive") . "'>" 
                                 . ($row['is_active'] ? "Active" : "Inactive") . "</span>";
                            echo "</div>";
                            echo "<a href='?action=" . ($row['is_active'] ? "deactivate" : "activate") 
                                 . "&id=" . $row['id'] . "' class='action-button " 
                                 . ($row['is_active'] ? "deactivate" : "activate") . "'>" 
                                 . ($row['is_active'] ? "Deactivate" : "Activate") . "</a>";
                            echo "</li>";
                        }
                        echo "</ul>";
                    } else {
                        echo "<p>No promotions found.</p>";
                    }
                    ?>
                </div>
            </div>

            <div class="create-promotion">
                <h3>Create New Promotion</h3>
                <form method="POST" action="">
                    <label for="promotion_code">Promotion Code:</label>
                    <input type="text" name="promotion_code" required>
                    <label for="discount">Discount (%):</label>
                    <input type="number" name="discount" min="0" max="100" required>
                    <input type="submit" name="create_promotion" value="Create Promotion">
                </form>
            </div>
        </div>
    </div>

<script>
let searchTimeout;

function searchPromotions(searchTerm) {
    // Show loading indicator
    document.getElementById('loading').style.display = 'inline';
    
    fetch(`search_promotions.php?search=${encodeURIComponent(searchTerm)}`)
        .then(response => response.json())
        .then(data => {
            const promotionsList = document.getElementById('promotions-list');
            if (data.length > 0) {
                let html = '<ul>';
                data.forEach(promotion => {
                    html += `
                        <li>
                            <div>
                                <strong>Promotion Code:</strong> ${promotion.code}
                                - <strong>Discount:</strong> ${promotion.discount}%
                                - <strong>Status:</strong> <span class='status-${promotion.is_active ? "active" : "inactive"}'>
                                    ${promotion.is_active ? "Active" : "Inactive"}
                                </span>
                            </div>
                            <a href='?action=${promotion.is_active ? "deactivate" : "activate"}&id=${promotion.id}' 
                               class='action-button ${promotion.is_active ? "deactivate" : "activate"}'>
                                ${promotion.is_active ? "Deactivate" : "Activate"}
                            </a>
                        </li>`;
                });
                html += '</ul>';
                promotionsList.innerHTML = html;
            } else {
                promotionsList.innerHTML = '<p>No promotions found.</p>';
            }
            // Hide loading indicator
            document.getElementById('loading').style.display = 'none';
        })
        .catch(error => {
            console.error('Error:', error);
            document.getElementById('loading').style.display = 'none';
        });
}

document.addEventListener('DOMContentLoaded', function() {
    const searchInput = document.getElementById('search-input');
    
    searchInput.addEventListener('input', function() {
        clearTimeout(searchTimeout);
        const searchTerm = this.value;
        
        // Add debounce to prevent too many requests
        searchTimeout = setTimeout(() => {
            searchPromotions(searchTerm);
        }, 300);
    });
});
</script>
</body>
</html>