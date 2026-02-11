<?php
include 'includes/db.php';
session_start();
$database = new Database();
$db = $database->getConnection();

include 'includes/header.php';
if (isset($_GET['id'])) {
    $service_id = $_GET['service_id'];
    $route_id = $_GET['id'];
    if(isset($_GET['date'])){   
        $date = $_GET['date'];
    }
    $service_type = $_GET['type'];
    if (in_array($service_type, ['train', 'bus', 'flight', 'cab'])) {
    // Fetch service details
    $serviceQuery = "SELECT services.*, routes.id as route_id
              FROM services
              INNER JOIN routes ON services.id = routes.service_id
              WHERE services.id = ? AND routes.id = ?";
              
    if ($stmtService = $db->prepare($serviceQuery)) {
        $stmtService->bind_param("ii", $service_id, $route_id);
        $stmtService->execute();
        $serviceResult = $stmtService->get_result();
        
        if ($serviceResult->num_rows > 0) {
            $service = $serviceResult->fetch_assoc();
            
            // Display service details
            echo '<div class="service-details-container">
                    <div class="service-header">
                        <!-- Carousel Start -->
                        <div id="serviceCarousel' . $service['id'] . '" class="carousel slide" data-bs-ride="carousel">
                            <div class="carousel-indicators">
                                <button type="button" data-bs-target="#serviceCarousel' . $service['id'] . '" data-bs-slide-to="0" class="active"></button>
                                <button type="button" data-bs-target="#serviceCarousel' . $service['id'] . '" data-bs-slide-to="1"></button>
                                <button type="button" data-bs-target="#serviceCarousel' . $service['id'] . '" data-bs-slide-to="2"></button>
                            </div>
                            <div class="carousel-inner">
                                <div class="carousel-item active">
                                    <img src="assets/images/image1.jpg" class="d-block w-100" alt="Service Image 1">
                                    <div class="carousel-caption">
                                        <h2>' . htmlspecialchars($service['name']) . '</h2>
                                        <p class="service-type">' . ucfirst(htmlspecialchars($service['service_type'])) . '</p>
                                        <p class="price">Price: ₹' . number_format($service['price']) . '</p>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <img src="assets/images/image2.jpg" class="d-block w-100" alt="Service Image 2">
                                    <div class="carousel-caption">
                                        <h2>' . htmlspecialchars($service['name']) . '</h2>
                                    </div>
                                </div>
                                <div class="carousel-item">
                                    <img src="assets/images/image3.jpg" class="d-block w-100" alt="Service Image 3">
                                    <div class="carousel-caption">
                                        <h2>' . htmlspecialchars($service['name']) . '</h2>
                                    </div>
                                </div>
                            </div>
                            <button class="carousel-control-prev" type="button" data-bs-target="#serviceCarousel' . $service['id'] . '" data-bs-slide="prev">
                                <span class="carousel-control-prev-icon"></span>
                                <span class="visually-hidden">Previous</span>
                            </button>
                            <button class="carousel-control-next" type="button" data-bs-target="#serviceCarousel' . $service['id'] . '" data-bs-slide="next">
                                <span class="carousel-control-next-icon"></span>
                                <span class="visually-hidden">Next</span>
                            </button>
                        </div>
                        <!-- Carousel End -->
                    </div>';

            // Fetch routes for this service
            $routeQuery = "SELECT * FROM routes WHERE id = ?";
            if ($stmtRoute = $db->prepare($routeQuery)) {
                $stmtRoute->bind_param("i", $route_id);
                $stmtRoute->execute();
                $routeResult = $stmtRoute->get_result();

                if ($routeResult->num_rows > 0) {
                    echo '<div class="routes-container">';
                    
                    while ($route = $routeResult->fetch_assoc()) {
                        echo '<div class="route-card">
                                <h4>Route Details</h4>
                                <div class="route-info">
                                    <p><strong>From:</strong> ' . htmlspecialchars($route['source']) . '</p>
                                    <p><strong>To:</strong> ' . htmlspecialchars($route['destination']) . '</p>
                                </div>';

                        // Fetch schedules for this route
                        $scheduleQuery = "SELECT * FROM schedules 
                            WHERE id = ?";
                        if ($stmtSchedule = $db->prepare($scheduleQuery)) {
                            $stmtSchedule->bind_param("i", $route['id']);
                            $stmtSchedule->execute();
                            $scheduleResult = $stmtSchedule->get_result();

                            if ($scheduleResult->num_rows > 0) {
                                echo '<div class="schedule-container">
                                        <h5>Available Schedules</h5>
                                        <div class="schedule-list">';
                                
                                while ($schedule = $scheduleResult->fetch_assoc()) {
                                    echo '<div class="schedule-item">
                                            <div class="time-info">
                                                <span class="departure">' . $schedule['arrival_time'] . '</span>
                                                <i class="fas fa-arrow-right"></i>
                                                <span class="arrival">' . $schedule['departure_time'] . '</span>
                                            </div>
                                            <form action="seats.php" method="GET" class="d-inline">
                                                <input type="hidden" name="route_id" value="' . $route['id'] . '">
                                                <input type="hidden" name="schedule_id" value="' . $schedule['id'] . '">
                                                <input type="hidden" name="service_id" value="' . $service['id'] . '">
                                                <input type="hidden" name="from" value="' . htmlspecialchars($route['source']) . '">
                                                <input type="hidden" name="to" value="' . htmlspecialchars($route['destination']) . '">
                                                <input type="hidden" name="departure" value="' . htmlspecialchars($schedule['departure_time']) . '">
                                                <input type="hidden" name="arrival" value="' . htmlspecialchars($schedule['arrival_time']) . '">
                                                <input type="hidden" name="price" value="' . $service['price'] . '">
                                                <input type="hidden" name="date" value="' . htmlspecialchars($date) . '">
                                                <input type="hidden" name="type" value="' . htmlspecialchars($service['service_type']) . '">
                                                <input type="hidden" name="service_name" value="' . htmlspecialchars($service['name']) . '">
                                                <button type="submit" class="btn btn-primary btn-sm book-btn">
                                                    <i class="fas fa-ticket-alt me-1"></i>
                                                    Book Now
                                                </button>
                                            </form>
                                          </div>';
                                }
                                
                                echo '</div></div>';
                            } else {
                                echo '<p class="no-schedule">No schedules available for this route.</p>';
                            }
                            $stmtSchedule->close();
                        }
                        
                        echo '</div>'; // Close route-card
                    }
                    
                    echo '</div>'; // Close routes-container
                } else {
                    echo '<p class="no-routes">No routes available for this service.</p>';
                }
                $stmtRoute->close();
            }
            
            echo '</div>'; // Close service-details-container
        } else {
            echo '<div class="alert alert-warning">Service not found.</div>';
        }
        $stmtService->close();
    } else {
        echo '<div class="alert alert-danger">Invalid service type. Please select a valid service type (train, bus, flight, or cab).</div>';
    }
} else {
    // Fetch service details for non-transportation services
    $serviceQuery = "SELECT s.*, l.id as location_id, l.location_name, v.id as venue_id, v.number, v.availability
                    FROM services s
                    INNER JOIN locations l ON s.id = l.service_id
                    INNER JOIN venue v ON l.id = v.locations_id
                    WHERE s.id = ? AND l.id = ? and v.availability = '1';";
              
    if ($stmtService = $db->prepare($serviceQuery)) {
        $stmtService->bind_param("ii", $_GET['service_id'], $_GET['location_id']);
        $stmtService->execute();
        $serviceResult = $stmtService->get_result();
        
        if ($serviceResult->num_rows > 0) {
            $service = $serviceResult->fetch_assoc();
            
            echo '<div class="service-details-container">
                <div class="service-header">
                    <!-- Carousel Start -->
                    <div id="serviceCarousel' . $service['id'] . '" class="carousel slide" data-bs-ride="carousel">
                        <div class="carousel-indicators">
                            <button type="button" data-bs-target="#serviceCarousel' . $service['id'] . '" data-bs-slide-to="0" class="active"></button>
                            <button type="button" data-bs-target="#serviceCarousel' . $service['id'] . '" data-bs-slide-to="1"></button>
                            <button type="button" data-bs-target="#serviceCarousel' . $service['id'] . '" data-bs-slide-to="2"></button>
                        </div>
                        <div class="carousel-inner">
                            <div class="carousel-item active">
                                <img src="assets/images/' . $service['service_type'] . '1.jpg" class="d-block w-100" alt="Service Image 1">
                                <div class="carousel-caption">
                                    <h2>' . htmlspecialchars($service['name']) . '</h2>
                                    <p class="service-type">' . ucfirst(htmlspecialchars($service['service_type'])) . '</p>
                                    <p class="price">Price: ₹' . number_format($service['price']) . '</p>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="assets/images/' . $service['service_type'] . '2.jpg" class="d-block w-100" alt="Service Image 2">
                                <div class="carousel-caption">
                                    <h2>' . htmlspecialchars($service['name']) . '</h2>
                                </div>
                            </div>
                            <div class="carousel-item">
                                <img src="assets/images/' . $service['service_type'] . '3.jpg" class="d-block w-100" alt="Service Image 3">
                                <div class="carousel-caption">
                                    <h2>' . htmlspecialchars($service['name']) . '</h2>
                                </div>
                            </div>
                        </div>
                        <button class="carousel-control-prev" type="button" data-bs-target="#serviceCarousel' . $service['id'] . '" data-bs-slide="prev">
                            <span class="carousel-control-prev-icon"></span>
                            <span class="visually-hidden">Previous</span>
                        </button>
                        <button class="carousel-control-next" type="button" data-bs-target="#serviceCarousel' . $service['id'] . '" data-bs-slide="next">
                            <span class="carousel-control-next-icon"></span>
                            <span class="visually-hidden">Next</span>
                        </button>
                    </div>
                    <!-- Carousel End -->
                </div>
                
                <div class="location-details">
                    <div class="route-card">
                        <h4>Location Details</h4>
                        <div class="route-info">
                            <p><strong>Location:</strong> ' . htmlspecialchars($service['location_name']) . '</p>
                            <p><strong>Address:</strong> ' . htmlspecialchars($service['location_name']) . '</p>
                            <p><strong>City:</strong> ' . htmlspecialchars($service['location_name']) . '</p>
                        </div>
                        
                        <div class="operating-hours">
                            <h5>Operating Hours</h5>
                            <div class="time-slots">
                                <p><strong>Opens:</strong> <span class="time">09:00 AM</span></p>
                                <p><strong>Closes:</strong> <span class="time">11:00 PM</span></p>
                                <p class="note">* Service available during operating hours only</p>
                            </div>
                        </div>

                        <div class="booking-section mt-4">
                                <div class="booking-summary mb-4">
                                    <h5>Booking Summary</h5>
                                    <div class="card">
                                        <div class="card-body">
                                            <div class="row">
                                                <div class="col-md-6">
                                                    <p><strong>Service:</strong> ' . htmlspecialchars($service['name']) . '</p>
                                                </div>
                                                <div class="col-md-6">
                                                    <p><strong>Location:</strong> ' . htmlspecialchars($service['location_name']) . '</p>
                                                    <p><strong>Price:</strong> ₹' . number_format($service['price']) . '</p>
                                                </div>
                                            </div>
                                        </div>
                                    </div>
                                </div>

                                <div class="d-grid gap-2">
                                    <form action="booking.php" method="POST" class="d-inline">
                                        <input type="hidden" name="route_id" value="' . $service['location_id'] . '">
                                        <input type="hidden" name="service_id" value="' . $service['id'] . '">
                                        <input type="hidden" name="from" value="' . htmlspecialchars($service['location_name']) . '">
                                        <input type="hidden" name="price" value="' . $service['price'] . '">
                                        <input type="hidden" name="date" value="' . htmlspecialchars($date) . '">
                                        <input type="hidden" name="type" value="' . htmlspecialchars($service['service_type']) . '">
                                        <input type="hidden" name="service_name" value="' . htmlspecialchars($service['name']) . '">
                                        
                                        <!-- Added Venue Information -->
                                        <input type="hidden" name="venue_id" value="' . $service['venue_id'] . '">
                                        <input type="hidden" name="venue_number" value="' . htmlspecialchars($service['number']) . '">
                                        <input type="hidden" name="venue_availability" value="' . $service['availability'] . '">

                                        <button type="submit" class="btn btn-primary btn-sm book-btn">
                                            <i class="fas fa-ticket-alt me-1"></i>
                                            Book Now
                                        </button>
                                    </form>
                                </div>
                        </div>
                    </div>
                </div>
            </div>';
        } else {
            echo '<div class="alert alert-warning">No availability for this service.</div>';
        }
        $stmtService->close();
    }
}
}
$db->close();
?>
<style>
  *{
       font-family: 'Times New Roman';
    } 
body {
    font-family: 'Arial', sans-serif;
    background-color: #f8f9fa;
    color: #333;
    margin: 0;
    padding: 0;
}

.service-details-container {
    padding: 20px;
    max-width: 1200px;
    margin: 0 auto;
    background: #fff;
    border-radius: 10px;
    box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
}

.service-header {
    padding: 0;
    border-radius: 10px;
    overflow: hidden;
    margin-bottom: 2rem;
}

.carousel {
    border-radius: 10px;
}

.carousel-item {
    height: 400px;
    background-color: #000;
}

.carousel-item img {
    height: 100%;
    object-fit: cover;
    opacity: 0.7;
}

.carousel-caption {
    background: rgba(0, 0, 0, 0.5);
    border-radius: 10px;
    padding: 20px;
    bottom: 50%;
    transform: translateY(50%);
}

.carousel-caption h2 {
    font-size: 2.5rem;
    margin-bottom: 10px;
    text-shadow: 2px 2px 4px rgba(0, 0, 0, 0.5);
}

.carousel-caption .service-type {
    font-size: 1.2rem;
    margin-bottom: 10px;
    color: #f8f9fa;
}

.carousel-caption .price {
    font-size: 1.3rem;
    font-weight: bold;
    color: rgb(118, 175, 206);
    background: rgba(255, 255, 255, 0.1);
    padding: 10px;
    border-radius: 5px;
    display: inline-block;
    margin-top: 10px;
}

.carousel-indicators {
    bottom: 20px;
}

.carousel-control-prev,
.carousel-control-next {
    width: 5%;
    opacity: 0.7;
}

.carousel-control-prev:hover,
.carousel-control-next:hover {
    opacity: 1;
}

/* Route Card Styles */
.route-card {
    background: white;
    border-radius: 10px;
    padding: 25px;
    margin-bottom: 25px;
    box-shadow: 0 2px 10px rgba(0,0,0,0.1);
    border: 1px solid #eee;
}

.route-card h4 {
    color: #333;
    font-size: 1.4rem;
    margin-bottom: 20px;
    padding-bottom: 10px;
    border-bottom: 2px solid rgb(118, 175, 206);
}

.route-info {
    display: flex;
    justify-content: space-between;
    align-items: center;
    background:rgb(243, 245, 245);
    padding: 20px;
    border-radius: 8px;
    margin-bottom: 20px;
}

.route-info p {
    margin: 0;
    font-size: 1.1rem;
    color: #555;
}

.route-info strong {
    color: #333;
    margin-right: 8px;
}

/* Schedule Styles */
.schedule-container {
    margin-top: 25px;
}

.schedule-container h5 {
    color: #444;
    font-size: 1.2rem;
    margin-bottom: 15px;
}

.schedule-list {
    background: rgb(243, 245, 245);
    border-radius: 8px;
    overflow: hidden;
}

.schedule-item {
    display: flex;
    justify-content: space-between;
    align-items: center;
    padding: 15px 20px;
    border-bottom: 1px solid #eee;
    transition: background-color 0.3s ease;
}

.schedule-item:last-child {
    border-bottom: none;
}

.schedule-item:hover {
    background-color: #f0f0f0;
}

.time-info {
    display: flex;
    align-items: center;
    gap: 20px;
    font-size: 1.1rem;
    color: #333;
}

.time-info .fas.fa-arrow-right {
    color: rgb(118, 175, 206);
}

.departure, .arrival {
    font-weight: 500;
}

/* Button Styles */
.book-btn {
    background-color: rgb(41, 101, 134);
    color: white;
    padding: 10px 20px;
    border-radius: 6px;
    text-decoration: none;
    font-weight: 500;
    display: flex;
    align-items: center;
    gap: 8px;
    text-align: center;
    justify-content: center;
    transition: all 0.3s ease;
}

.book-btn:hover {
    background-color:rgb(41, 101, 134);
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.1);
}

.book-btn i {
    font-size: 0.9rem;
}

/* No Schedule Styles */
.no-schedule {
    text-align: center;
    padding: 20px;
    color: #666;
    font-style: italic;
    background: #f8f9fa;
    border-radius: 8px;
}

/* Operating Hours Styles */
.operating-hours {
    background: #f8f9fa;
    padding: 15px;
    border-radius: 8px;
    margin: 20px 0;
}

.operating-hours h5 {
    color: #333;
    margin-bottom: 15px;
    font-size: 1.1rem;
}

.time-slots {
    display: flex;
    flex-wrap: wrap;
    gap: 20px;
}

.time-slots p {
    margin: 0;
    color: #555;
}

.time-slots .time {
    color: #296586;
    font-weight: 500;
}

.time-slots .note {
    width: 100%;
    font-size: 0.9rem;
    color: #666;
    font-style: italic;
    margin-top: 10px;
}

/* Advanced Styles */
@media (max-width: 768px) {
    .carousel-caption {
        bottom: 30%;
        transform: translateY(30%);
    }

    .carousel-caption h2 {
        font-size: 2rem;
    }

    .carousel-caption .service-type,
    .carousel-caption .price {
        font-size: 1rem;
    }

    .route-card h4 {
        font-size: 1.2rem;
    }

    .route-info p {
        font-size: 1rem;
    }

    .schedule-container h5 {
        font-size: 1rem;
    }

    .time-info {
        font-size: 1rem;
    }

    .book-btn {
        padding: 8px 16px;
        font-size: 0.9rem;
    }
}

@media (max-width: 576px) {
    .carousel-caption {
        bottom: 20%;
        transform: translateY(20%);
    }

    .carousel-caption h2 {
        font-size: 1.5rem;
    }

    .carousel-caption .service-type,
    .carousel-caption .price {
        font-size: 0.9rem;
    }

    .route-card h4 {
        font-size: 1rem;
    }

    .route-info p {
        font-size: 0.9rem;
    }

    .schedule-container h5 {
        font-size: 0.9rem;
    }

    .time-info {
        font-size: 0.9rem;
    }

    .book-btn {
        padding: 6px 12px;
        font-size: 0.8rem;
    }
}
</style>