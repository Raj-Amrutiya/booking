<?php
session_start();
error_reporting(E_ALL);
ini_set('display_errors', 1);

echo "<!-- Debug: Starting searchs.php -->";
echo "<!-- Debug: POST data: ";
var_dump($_POST);
echo " -->";

include "includes/db.php";

$database = new Database();
$db = $database->getConnection();

echo "<!-- Debug: Database connection established -->";

// Service configuration array
$service_config = [
    'flight' => ['ids' => "BETWEEN 1 AND 8", 'icon' => "fa-plane"],
    'train' => ['ids' => "BETWEEN 9 AND 18", 'icon' => "fa-train"],
    'car' => ['ids' => "BETWEEN 19 AND 28", 'icon' => "fa-car"],
    'hotel' => ['ids' => "BETWEEN 29 AND 38", 'icon' => "fa-hotel"],
    'pg' => ['ids' => "BETWEEN 39 AND 48", 'icon' => "fa-building"],
    'movie' => ['ids' => "BETWEEN 49 AND 58", 'icon' => "fa-film"],
    'park' => ['ids' => "BETWEEN 59 AND 68", 'icon' => "fa-tree"],
    'citytour' => ['ids' => "BETWEEN 69 AND 78", 'icon' => "fa-route"],
    'cricket' => ['ids' => "BETWEEN 79 AND 88", 'icon' => "fa-baseball-ball"],
    'bus' => ['ids' => "BETWEEN 89 AND 98", 'icon' => "fa-bus"],
    'cab' => ['ids' => "BETWEEN 99 AND 108", 'icon' => "fa-taxi"],
    'bike' => ['ids' => "BETWEEN 109 AND 118", 'icon' => "fa-motorcycle"]
];

function displayServiceCard($row, $service_type, $icon_class, $date) {
    return '<div class="service-card mb-3 p-3 border rounded shadow-sm bg-white">
                <div class="row align-items-center">
                    <div class="col-md-3">
                        <div class="d-flex align-items-center">
                            <i class="fas ' . $icon_class . ' fa-2x me-3 text-primary"></i>
                            <div>
                                <h5 class="mb-0 fw-bold">' . htmlspecialchars($row['name']) . '</h5>
                                <small class="text-muted">' . ucfirst($service_type) . '</small>
                            </div>
                        </div>
                    </div>
                    <div class="col-md-6">
                        <div class="text-center">
                            <div class="fw-bold text-dark">' . htmlspecialchars($row['location_name']) . '</div>
                            <div class="text-muted mt-1">
                                <i class="far fa-calendar-alt text-primary"></i> ' . date('d M Y', strtotime($date)) . '
                            </div>
                        </div>
                    </div>
                    <div class="col-md-2">
                        <div class="price-tag text-center">
                            <span class="text-muted small">Starting from</span><br>
                            <strong class="text-primary fs-5">₹' . number_format($row['price']) . '</strong>
                        </div>
                    </div>
                    <div class="col-md-1 text-end">
                        <a href="service_details.php?id=' . htmlspecialchars($row['id']) . '&type=' . htmlspecialchars($service_type) . '&date=' . htmlspecialchars($date) . '" 
                           class="btn btn-primary btn-sm px-4 py-2 rounded-pill">Book Now</a>
                    </div>
                </div>
            </div>';
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    echo "<!-- Debug: POST request received -->";
    
    if (!isset($_POST['type'])) {
        die("<!-- Debug: Type not set in POST data --><div class='alert alert-danger'>Service type not specified</div>");
    }

    $service_type = $_POST['type'];
    
    $config = $service_config[$service_type] ?? $service_config['train'];
    $service_ids = $config['ids'];
    $icon_class = $config['icon'];

    echo "<!-- Debug: Service IDs: " . $service_ids . " -->";

    if (in_array($service_type, ['train', 'bus', 'flight', 'cab'])) {
        // Transport services
        if (!isset($_POST['from']) || !isset($_POST['to']) || !isset($_POST['date'])) {
            die("<!-- Debug: Missing transport fields --><div class='alert alert-danger'>Please fill all required fields</div>");
        }

        $query = "SELECT r.*, s.name AS service_name, s.service_type, s.price, 
                        sch.departure_time, sch.arrival_time
                 FROM routes r
                 INNER JOIN services s ON r.service_id = s.id
                 LEFT JOIN schedules sch ON r.id = sch.routes_id
                 WHERE r.source = ? 
                 AND r.destination = ?
                 AND r.service_id {$service_ids} LIMIT 100";

        if ($stmt = $db->prepare($query)) {
            $stmt->bind_param("ss", $_POST['from'], $_POST['to']);
            
            if (!$stmt->execute()) {
                echo "<!-- Debug: SQL Error: " . $stmt->error . " -->";
                die("<div class='alert alert-danger'>Error executing search</div>");
            }
            
            $result = $stmt->get_result();
            echo "<!-- Debug: Results found: " . $result->num_rows . " -->";
            
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="service-card mb-3 p-3 border rounded shadow-sm bg-white">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas ' . $icon_class . ' fa-2x me-3 text-primary"></i>
                                        <div>
                                            <h5 class="mb-0 fw-bold">' . htmlspecialchars($row['service_name']) . '</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <div class="d-flex justify-content-between align-items-center">
                                            <div class="text-center">
                                                <h6 class="mb-0 fw-bold">' . htmlspecialchars($row['arrival_time']) . '</h6>
                                                <small class="text-muted">' . htmlspecialchars($row['source']) . '</small>
                                            </div>
                                            <div class="text-center px-3">
                                                <i class="fas fa-arrow-right text-primary"></i>
                                            </div>
                                            <div class="text-center">
                                                <h6 class="mb-0 fw-bold">' . htmlspecialchars($row['departure_time']) . '</h6>
                                                <small class="text-muted">' . htmlspecialchars($row['destination']) . '</small>
                                            </div>
                                        </div>
                                        <div class="text-muted mt-2">
                                            <i class="far fa-calendar-alt text-primary"></i> ' . date('d M Y', strtotime($_POST['date'])) . '
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="price-tag text-center">
                                        <span class="text-muted small">Starting from</span><br>
                                        <strong class="text-primary fs-5">₹' . number_format($row['price']) . '</strong>
                                    </div>
                                </div>
                                <div class="col-md-2 text-end">
                                    <a href="service_details.php?id=' . htmlspecialchars($row['id']) . '&type=' . htmlspecialchars($_POST['type']) . '&service_id=' . $row['service_id'] . '&date=' . htmlspecialchars($_POST['date']) . '" 
                                       class="btn btn-primary btn-sm px-4 py-2 rounded-pill">Book Now</a>
                                </div>
                            </div>
                        </div>';
                }
            } else {
                echo '<div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        No services found for the selected route and date.
                      </div>';
            }
            
            $result->free();
            $stmt->close();
        }
    } else {
        // Location-based services
        if (!isset($_POST['location']) || !isset($_POST['date'])) {
            echo "<!-- Debug: Location POST data: ";
            var_dump($_POST);
            echo " -->";
            die("<div class='alert alert-danger'>Please fill all required fields</div>");
        }

        $query = "SELECT DISTINCT s.*, l.id as location_id, l.service_id, l.location_name 
                FROM services s
                INNER JOIN locations l ON s.id = l.service_id
                WHERE l.service_id {$service_ids}
                AND l.location_name LIKE CONCAT(?)
                ORDER BY s.price ASC";

        echo "<!-- Debug: Location query: " . str_replace('?', "'" . $_POST['location'] . "'", $query) . " -->";

        if ($stmt = $db->prepare($query)) {
            $stmt->bind_param("s", $_POST['location']);
            
            if (!$stmt->execute()) {
                echo "<!-- Debug: SQL Error: " . $stmt->error . " -->";
                die("<div class='alert alert-danger'>Error executing search</div>");
            }
            
            $result = $stmt->get_result();
            echo "<!-- Debug: Results found: " . $result->num_rows . " -->";
            
            if ($result->num_rows > 0) {
                while ($row = $result->fetch_assoc()) {
                    echo '<div class="service-card mb-3 p-3 border rounded shadow-sm bg-white">
                            <div class="row align-items-center">
                                <div class="col-md-3">
                                    <div class="d-flex align-items-center">
                                        <i class="fas ' . $icon_class . ' fa-2x me-3 text-primary"></i>
                                        <div>
                                            <h5 class="mb-0 fw-bold">' . htmlspecialchars($row['name']) . '</h5>
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-4">
                                    <div class="text-center">
                                        <div class="fw-bold text-dark">' . htmlspecialchars($row['location_name']) . '</div>
                                        <div class="text-muted mt-2">
                                            <i class="far fa-calendar-alt text-primary"></i> ' . date('d M Y', strtotime($_POST['date'])) . '
                                        </div>
                                    </div>
                                </div>
                                <div class="col-md-3">
                                    <div class="price-tag text-center">
                                        <span class="text-muted small">Starting from</span><br>
                                        <strong class="text-primary fs-5">₹' . number_format($row['price']) . '</strong>
                                    </div>
                                </div>
                                <div class="col-md-2 text-end">
                                    <a href="service_details.php?id=' . htmlspecialchars($row['id']) . '&type=' . htmlspecialchars($_POST['type']) . '&service_id=' . $row['service_id'] . '&location_id=' . $row['location_id'] . '&date=' . htmlspecialchars($_POST['date']) . '" 
                                       class="btn btn-primary btn-sm px-4 py-2 rounded-pill">Book Now</a>
                                </div>
                            </div>
                        </div>';
                }
            } else {
                echo '<div class="alert alert-info">
                        <i class="fas fa-info-circle me-2"></i>
                        No services found at this location for the selected date.
                      </div>';
            }
            
            $result->free();
            $stmt->close();
        }
    }

    $db->close();
} else {
    die("<!-- Debug: Not a POST request --><div class='alert alert-danger'>Invalid request method</div>");
}
?>
