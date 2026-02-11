<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>BookAny</title>
        <!-- Font Awesome -->
        <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.0.0/css/all.min.css">
    
    <!-- Bootstrap CSS -->
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
    
    <!-- jQuery -->
    <script src="https://code.jquery.com/jquery-3.6.0.min.js"></script>

<link rel="stylesheet" href="index.css">
<?php include 'includes/header.php'?>
<!-- Hero Section -->
<section class="hero-section d-flex align-items-center">
    <div class="container text-center">
        <h1 class="display-4">Book Everything in One Place</h1>
        <p class="lead">Your one-stop solution for all booking needs</p>
    </div>
</section>

<section class="booking-form">
    <div class="main">
        <div class="box-container">
            <div class="box" onclick="window.location.href='search.php?type=train'">  
                <i class="fas fa-train"></i>
                <p>Train</p>
            </div>
            <div class="box" onclick="window.location.href='search.php?type=flight'">
                <i class="fas fa-plane"></i>
                <p>Flight</p>
            </div>
            <div class="box" onclick="window.location.href='search.php?type=bus'">
                <i class="fas fa-bus"></i>
                <p>Bus</p>
            </div>
            <div class="box" onclick="window.location.href='search.php?type=hotel'">
                <i class="fas fa-hotel"></i>
                <p>Hotel</p>
            </div>
            <div class="box" onclick="window.location.href='search.php?type=pg'">
                <i class="fas fa-building"></i>
                <p>PG</p>
            </div>
            <div class="box" onclick="window.location.href='search.php?type=park'">
                <i class="fas fa-tree"></i>
                <p>Park</p>
            </div>
            <div class="box" onclick="window.location.href='search.php?type=citytour'">
                <i class="fas fa-route"></i>
                <p>City Tour</p>
            </div>
            <div class="box" onclick="window.location.href='search.php?type=cricket'">
                <i class="fas fa-baseball-ball"></i>
                <p>Box Cricket</p>
            </div>
            <div class="box" onclick="window.location.href='search.php?type=cab'">
                <i class="fas fa-taxi"></i>
                <p>Taxi</p>
            </div>
            <div class="box" onclick="window.location.href='search.php?type=bike'">
                <i class="fas fa-motorcycle"></i>
                <p>Bike</p>
            </div>
            <div class="box" onclick="window.location.href='search.php?type=car'">
                <i class="fas fa-car"></i>
                <p>Car</p>
            </div>
        </div>
    </div>
</section>

<!-- Services Sections -->
<div class="container py-5">
    
    <!-- Add this after the service icons section and before the search section -->
    <div id="serviceCarousel" class="carousel slide mt-4 mb-4" data-bs-ride="carousel">
        <div class="carousel-indicators">
            <button type="button" data-bs-target="#serviceCarousel" data-bs-slide-to="0" class="active"></button>
            <button type="button" data-bs-target="#serviceCarousel" data-bs-slide-to="1"></button>
            <button type="button" data-bs-target="#serviceCarousel" data-bs-slide-to="2"></button>
            <button type="button" data-bs-target="#serviceCarousel" data-bs-slide-to="3"></button>
            <button type="button" data-bs-target="#serviceCarousel" data-bs-slide-to="4"></button>
            <button type="button" data-bs-target="#serviceCarousel" data-bs-slide-to="5"></button>
        </div>
        
        <div class="carousel-inner">
            <div class="carousel-item active">
                <img src="assets/images/kyoto.jpg" class="d-block w-100" alt="Travel">
                
            </div>
            <div class="carousel-item">
                <img src="assets/images/carasol.jpg" class="d-block w-100" alt="Hotels">
                
            </div>
            <div class="carousel-item">
                <img src="assets/images/carasole.jpg" class="d-block w-100" alt="Flights">
                
            </div>
            <div class="carousel-item">
                <img src="assets/images/train1.jpg" class="d-block w-100" alt="Flights">
                
            </div>
            <div class="carousel-item">
                <img src="assets/images/bilding.jpg" class="d-block w-100" alt="Flights">
                
            </div>
            <div class="carousel-item">
                <img src="assets/images/train3.jpg" class="d-block w-100" alt="Flights">
                
            </div>
        </div>
        
    </div>

    <!-- Add card section below carousel -->
    <div class="container mt-4">
        <div class="row">
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="assets/images/hotal.jpg" class="card-img-top" alt="Special Offers">
                    <div class="card-body">
                        <h5 class="card-title">Special Offers</h5>
                        <p class="card-text">Discover amazing deals and discounts on your favorite destinations.</p>
                        <a href="#" class="btn btn-primary">View Offers</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="assets/images/traveller-3.jpg" class="card-img-top" alt="Popular Destinations">
                    <div class="card-body">
                        <h5 class="card-title">Popular Destinations</h5>
                        <p class="card-text">Explore the most visited places and plan your next adventure.</p>
                        <a href="#" class="btn btn-primary">Explore Now</a>
                    </div>
                </div>
            </div>
            <div class="col-md-4 mb-4">
                <div class="card h-100">
                    <img src="assets/images/main.png" class="card-img-top" alt="Travel Guides">
                    <div class="card-body">
                        <h5 class="card-title">Travel Guides</h5>
                        <p class="card-text">Get expert tips and recommendations for your journey.</p>
                        <a href="#" class="btn btn-primary">Read More</a>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Add Popular Searches Section -->
    <div class="container mt-5">
        <div class="popular-searches-box p-4 bg-light rounded shadow-sm">
            <h3 class="mb-4">Most Popular Searches</h3>
            <div class="row g-3">
                <div class="col-md-6">
                    <div class="search-item p-3 bg-white rounded shadow-sm">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-plane-departure text-primary me-3"></i>
                            <div>
                                <h6 class="mb-1">Mumbai → Delhi</h6>
                                <small class="text-muted">1,234 searches today</small>
                            </div>
                            <span class="ms-auto badge bg-success">₹2,499</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="search-item p-3 bg-white rounded shadow-sm">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-hotel text-primary me-3"></i>
                            <div>
                                <h6 class="mb-1">Hotels in Goa</h6>
                                <small class="text-muted">956 searches today</small>
                            </div>
                            <span class="ms-auto badge bg-success">₹1,999/night</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="search-item p-3 bg-white rounded shadow-sm">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-bus text-primary me-3"></i>
                            <div>
                                <h6 class="mb-1">Pune → Mumbai</h6>
                                <small class="text-muted">789 searches today</small>
                            </div>
                            <span class="ms-auto badge bg-success">₹399</span>
                        </div>
                    </div>
                </div>
                <div class="col-md-6">
                    <div class="search-item p-3 bg-white rounded shadow-sm">
                        <div class="d-flex align-items-center">
                            <i class="fas fa-film text-primary me-3"></i>
                            <div>
                                <h6 class="mb-1">Pathaan Movie</h6>
                                <small class="text-muted">654 searches today</small>
                            </div>
                            <span class="ms-auto badge bg-success">₹299</span>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<style>
    *{
        font-family: 'Times New Roman';
    }
    .content-wrapper {
        display: flex;
        justify-content: space-between;
        gap: 30px;
        padding: 40px 80px;
        background-color: #f8f9fa;
    }

    .section {
        flex: 1;
        padding: 20px;
        background: white;
        border-radius: 8px;
        box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
    }

    .section h3 {
        color: #333;
        margin-bottom: 15px;
        font-size: 1.2rem;
        padding-bottom: 10px;
        border-bottom: 2px solid #4CAF50;
    }

    .section p {
        color: #666;
        line-height: 1.6;
        font-size: 0.95rem;
    }

    /* Responsive design */
    @media (max-width: 768px) {
        .content-wrapper {
            flex-direction: column;
            padding: 20px;
        }
    }
</style>

<div class="content-wrapper">
    <div class="section">
        <h3>About Our Booking Service</h3>
        <p>Welcome to our premier booking platform, where convenience meets quality service. We pride ourselves on providing a seamless booking experience for all your needs. Our user-friendly interface ensures that scheduling appointments is quick, easy, and hassle-free.</p>
    </div>

    <div class="section">
        <h3>Why Choose Us</h3>
        <p>With years of experience in the industry, we understand the importance of reliable and efficient booking services. Our platform offers real-time availability, instant confirmations, and secure payment processing. We're committed to making your booking experience as smooth as possible.</p>
    </div>

    <div class="section">
        <h3>Our Commitment</h3>
        <p>Customer satisfaction is our top priority. We continuously update our services and features based on user feedback to ensure we meet your evolving needs. Our dedicated support team is always ready to assist you with any questions or concerns.</p>
    </div>
</div>

<?php include "includes/footer.php" ?>
<!-- Scripts -->
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
function showSearchSection(serviceType) {
    const searchSection = document.getElementById('searchSection');
    searchSection.style.display = 'block';
    
    // Add show class after a brief delay for animation
    setTimeout(() => {
        searchSection.classList.add('show');
    }, 50);
    
    // Update the hidden input with the selected service type
    document.getElementById('service_type').value = serviceType;
    
    // Update form content via AJAX
    fetch('search.php', {
        method: 'POST',
        headers: {
            'Content-Type': 'application/x-www-form-urlencoded',
        },
        body: 'service_type=' + encodeURIComponent(serviceType)
    })
    .then(response => response.text())
    .then(html => {
        document.getElementById('formContent').innerHTML = html;
    });
    
    // Update the search title
    const searchTitle = document.getElementById('searchTitle');
    searchTitle.textContent = `Search ${serviceType.charAt(0).toUpperCase() + serviceType.slice(1)}`;
    
    // Handle active box state
    document.querySelectorAll('.box').forEach(box => {
        box.classList.remove('active-box');
    });
    event.currentTarget.classList.add('active-box');
}

document.getElementById('locationSearchForm').addEventListener('submit', function(e) {
    e.preventDefault();
    // Handle location search form submission
    console.log('Location search submitted');
});

$(document).ready(function() {
            // Set minimum date to today
            const today = new Date().toISOString().split('T')[0];
            $('#date').attr('min', today);

            // Prevent selecting same station
            function checkStations() {
                const from = $('#from').val();
                const to = $('#to').val();
                if (from && to && from === to) {
                    alert('Departure and Destination stations cannot be the same');
                    return false;
                }
                return true;
            }

            $('#from, #to').change(checkStations);

            // Form submission
            $('#trainSearchForm').on('submit', function(e) {
                e.preventDefault();
                
                if (!checkStations()) {
                    return;
                }

                $('.loading-spinner').css('display', 'flex');
                
                $.ajax({
                    url: 'search_trains.php',
                    method: 'POST',
                    data: $(this).serialize(),
                    success: function(response) {
                        $('#searchResults').html(response);
                    },
                    error: function() {
                        alert('Error searching for trains. Please try again.');
                    },
                    complete: function() {
                        $('.loading-spinner').hide();
                    }
                });
            });
        });

function confirmLogout() {
    if (confirm("Are you sure you want to logout?")) {
        window.location.href = "logout.php";
    }
}
</script>
</body>
</html>