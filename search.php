<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

include "includes/db.php";
$database = new Database();
$db = $database->getConnection();

// Check if the user is logged in
if (!isset($_SESSION['user_id'])) {
    // Store the intended destination in session
    $_SESSION['redirect_after_login'] = 'train.php';
}

// Get the service type from URL parameter
$service_type = isset($_GET['type']) ? $_GET['type'] : 'train';
echo "<!-- Debug: Service type: " . $service_type . " -->";

// Update service IDs and icons based on service type
switch($service_type) {
    case 'flight':
        $service_ids = "BETWEEN 1 AND 8";
        $icon_class = "fa-plane";        
        break;
    case 'train':
        $service_ids = "BETWEEN 9 AND 18";
        $icon_class = "fa-train";
        break;
    case 'car':
        $service_ids = "BETWEEN 19 AND 28";
        $icon_class = "fa-car";
        break;
    case 'hotel':
        $service_ids = "BETWEEN 29 AND 38";
        $icon_class = "fa-hotel";
        break;
    case 'pg':
        $service_ids = "BETWEEN 39 AND 48";
        $icon_class = "fa-building";
        break;
    case 'movie':
        $service_ids = "BETWEEN 49 AND 58";
        $icon_class = "fa-film";
        break;
    case 'park':
        $service_ids = "BETWEEN 59 AND 68";
        $icon_class = "fa-tree";
        break;
    case 'citytour':
        $service_ids = "BETWEEN 69 AND 78";
        $icon_class = "fa-route";
        break;
    case 'cricket':
        $service_ids = "BETWEEN 79 AND 88";
        $icon_class = "fa-baseball-ball";
        break;
    case 'bus':
        $service_ids = "BETWEEN 89 AND 98";
        $icon_class = "fa-bus";
        break;
    case 'cab':
        $service_ids = "BETWEEN 99 AND 108";
        $icon_class = "fa-taxi";
        break;
    case 'bike':
        $service_ids = "BETWEEN 109 AND 118";
        $icon_class = "fa-motorcycle";        
        $icon_class = "fa-car";
        break;
    default:
        $service_ids = "BETWEEN 9 AND 18"; // Default to train
        $icon_class = "fa-train";
        $service_type = 'train';
}

echo "<!-- Debug: Service IDs: " . $service_ids . " -->";
echo "<!-- Debug: Icon class: " . $icon_class . " -->";

// Update page title based on service type
function getServiceTitle($type) {
    $titles = [
        'train' => 'Train Booking',
        'bus' => 'Bus Booking',
        'flight' => 'Flight Booking',
        'hotel' => 'Hotel Booking',
        'pg' => 'PG Booking',
        'movie' => 'Movie Ticket Booking',
        'park' => 'Park Ticket Booking',
        'citytour' => 'City Tour Booking',
        'cricket' => 'Box Cricket Booking',
        'cab' => 'Cab Booking',
        'bike' => 'Bike Rental',
        'car' => 'Car Rental'
    ];
    return isset($titles[$type]) ? $titles[$type] : 'Train Booking';
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?php echo getServiceTitle($service_type); ?> - Book Your Journey</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>  
    *{
       font-family: 'Times New Roman';
    } 
        :root {
            --primary-color: #FF5722;
            --secondary-color: #F4511E;
            --accent-color: #FBE9E7;
        }

        body {
            background: url('https://images.unsplash.com/photo-1566073771259-6a8506099945') no-repeat center center fixed;
            background-size: cover;
            color: #333;
        }

        .search-container {
            max-width: 1200px;
            margin: 2rem auto;
            padding: 0 1rem;
            background: rgba(255, 255, 255, 0.8);
            border-radius: 15px;
        }

        .search-header {
            text-align: center;
            margin-bottom: 3rem;
            color: #333;
        }

        .search-header h1 {
            font-size: 2.5rem;
            font-weight: 700;
            margin-bottom: 1rem;
        }

        .search-header p {
            font-size: 1.1rem;
            color: #666;
        }

        .search-card {
            background: white;
            border-radius: 15px;
            box-shadow: 0 8px 30px rgba(0,0,0,0.1);
            padding: 2rem;
            margin-bottom: 2rem;
        }

        .form-group {
            margin-bottom: 1.5rem;
        }

        .form-label {
            font-weight: 600;
            color: #333;
            margin-bottom: 0.5rem;
        }

        .form-select, .form-control {
            height: 3.2rem;
            border-radius: 8px;
            border: 2px solid #e0e0e0;
            padding: 0.5rem 1rem;
            font-size: 1rem;
            transition: all 0.3s ease;
        }

        .form-select:focus, .form-control:focus {
            border-color: var(--primary-color);
            box-shadow: 0 0 0 0.2rem rgba(255, 87, 34, 0.25);
        }

        .station-icon {
            position: absolute;
            right: 1rem;
            top: 50%;
            transform: translateY(-50%);
            color: var(--primary-color);
        }

        .search-button {
            background: linear-gradient(45deg, var(--primary-color), var(--secondary-color));
            color: white;
            padding: 1rem 3rem;
            font-size: 1.1rem;
            border: none;
            border-radius: 50px;
            cursor: pointer;
            transition: all 0.3s ease;
            width: 100%;
            max-width: 300px;
            margin: 1rem auto;
            display: block;
        }

        .search-button:hover {
            transform: translateY(-2px);
            box-shadow: 0 5px 20px rgba(255, 87, 34, 0.4);
        }

        .search-button i {
            margin-right: 10px;
        }

        .results-container {
            margin-top: 2rem;
        }

        .train-card {
            background: white;
            border-radius: 12px;
            padding: 1.5rem;
            margin-bottom: 1rem;
            box-shadow: 0 2px 15px rgba(0,0,0,0.05);
            transition: all 0.3s ease;
        }

        .train-card:hover {
            transform: translateY(-3px);
            box-shadow: 0 5px 20px rgba(0,0,0,0.1);
        }

        @media (max-width: 768px) {
            .search-header h1 {
                font-size: 2rem;
            }

            .search-card {
                padding: 1.5rem;
            }

            .form-select, .form-control {
                height: 2.8rem;
            }
        }

        .loading-spinner {
            display: none;
            position: fixed;
            top: 0;
            left: 0;
            width: 100%;
            height: 100%;
            background: rgba(255,255,255,0.8);
            z-index: 9999;
            justify-content: center;
            align-items: center;
        }

        .spinner-border {
            width: 3rem;
            height: 3rem;
            color: var(--primary-color);
        }

        .service-selector {
            margin-bottom: 20px;
        }

        .service-selector select {
            width: 200px;
            padding: 8px;
            border-radius: 4px;
            border: 1px solid #ddd;
        }

        .service-selector label {
            display: block;
            margin-bottom: 5px;
            font-weight: 600;
        }
    </style>
</head>
<body>
    <?php include 'includes/header.php'; ?>
    <div class="search-container">
        <div class="search-header">
            <h1><i class="fas <?php echo $icon_class; ?>"></i> <?php echo getServiceTitle($service_type); ?></h1>
            <p>Find and book your perfect <?php echo strtolower(getServiceTitle($service_type)); ?> journey</p>
        </div>

<?php      
if (in_array($service_type, ['train', 'bus', 'flight', 'cab'])) {
    // For transportation services
    $source_query = "SELECT DISTINCT source FROM routes WHERE service_id {$service_ids} ORDER BY source";
    $dest_query = "SELECT DISTINCT destination FROM routes WHERE service_id {$service_ids} ORDER BY destination";
    
    echo "<!-- Debug: Transport form queries: 
        Source: " . $source_query . "
        Dest: " . $dest_query . " -->";
        
    // Transportation form layout
    echo '<form method="post" id="transportSearchForm">
            <div class="row">
                <div class="col-md-4">
                    <div class="form-group position-relative">
                        <label for="from" class="form-label">From</label>
                        <select class="form-select" id="from" name="from" required>
                            <option value="">Select Departure Location</option>';
                            $result = $db->query($source_query);
                            while($row = $result->fetch_assoc()) {
                                echo "<option value='" . htmlspecialchars($row['source']) . "'>" 
                                     . htmlspecialchars($row['source']) . "</option>";
                            }
    echo            '</select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group position-relative">
                        <label for="to" class="form-label">To</label>
                        <select class="form-select" id="to" name="to" required>
                            <option value="">Select Destination</option>';
                            $result = $db->query($dest_query);
                            while($row = $result->fetch_assoc()) {
                                echo "<option value='" . htmlspecialchars($row['destination']) . "'>" 
                                     . htmlspecialchars($row['destination']) . "</option>";
                            }
    echo            '</select>
                    </div>
                </div>
                <div class="col-md-4">
                    <div class="form-group">
                        <label for="date" class="form-label">Journey Date</label>
                        <input type="date" class="form-control" id="date" name="date" required
                               min="' . date('Y-m-d') . '">
                    </div>
                </div>
            </div>';
} else {
    // For location-based services
    // Debug the query
    
    
    $source_query = "SELECT DISTINCT location_name FROM locations WHERE service_id {$service_ids} ORDER BY location_name";
    
    // Add error checking
    if (!($result = $db->query($source_query))) {
        echo "<!-- Query Error: " . $db->error . " -->";
    }
    
    // Location-based form layout
    echo '<form method="post" id="transportSearchForm">
            <div class="row">
                <div class="col-md-6">
                    <div class="form-group position-relative">
                        <label for="location" class="form-label">Select Location</label>
                        <select class="form-select" id="location" name="location" required>
                            <option value="">Choose Location</option>';
                            $result = $db->query($source_query);
                            if ($result) {
                                while($row = $result->fetch_assoc()) {
                                    echo "<option value='" . htmlspecialchars($row['location_name']) . "'>" 
                                         . htmlspecialchars($row['location_name']) . "</option>";
                                }
                            } else {
                                echo "<!-- No results found -->";
                            }
    echo            '</select>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="form-group">
                        <label for="date" class="form-label">Date</label>
                        <input type="date" class="form-control" id="date" name="date" required
                               min="' . date('Y-m-d') . '">
                    </div>
                </div>
            </div>';
}

// Common button for all forms
echo        '<div class="row mt-4">
                <div class="col-12 text-center">
                    <button type="submit" class="search-button">
                        <i class="fas fa-search"></i> Search ' . getServiceTitle($service_type) . '
                    </button>
                </div>
            </div>
        </form>';
?>
        <div id="searchResults" class="results-container"></div>
    </div>

    <div class="loading-spinner">
        <div class="spinner-border" role="status">
            <span class="visually-hidden">Loading...</span>
        </div>
    </div>

    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.1.3/dist/js/bootstrap.bundle.min.js"></script>
    <script>
    function updateServiceType(type) {
        // Redirect to the same page with the new service type
        window.location.href = 'train.php?type=' + type;
    }

    // Add this new code
    $(document).ready(function() {
        $('#transportSearchForm').on('submit', function(e) {
            e.preventDefault();
            
            // Show loading spinner
            $('.loading-spinner').css('display', 'flex');
            
            // Get form data based on service type
            const serviceType = '<?php echo $service_type; ?>';
            let formData;
            
            if (['train', 'bus', 'flight', 'cab'].includes(serviceType)) {
                formData = {
                    from: $('#from').val(),
                    to: $('#to').val(),
                    date: $('#date').val(),
                    type: serviceType
                };
            } else {
                formData = {
                    location: $('#location').val(),
                    date: $('#date').val(),
                    type: serviceType
                };
            }
            
            // Make AJAX call to search endpoint
            $.ajax({
                url: 'search-backend.php',
                type: 'POST',
                data: formData,
                success: function(response) {
                    // Hide loading spinner
                    $('.loading-spinner').hide();
                    // Display results
                    $('#searchResults').html(response);
                },
                error: function(xhr, status, error) {
                    // Hide loading spinner
                    $('.loading-spinner').hide();
                    // Display error message
                    $('#searchResults').html('<div class="alert alert-danger">Error: Unable to fetch results. Please try again.</div>');
                    console.error('Search error:', error);
                }
            });
        });
    });
    </script>
   
</body>
<?php include 'includes/footer.php'; ?>  
</html>