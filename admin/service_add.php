<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header('location:../login.php');
}
include_once '../includes/db.php'; // Include your database connection file
$database = new Database();
$db = $database->getConnection();

// Handle form submission for adding a new service
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add_service'])) {
    $service_type = htmlspecialchars(trim($_POST['service_type']));
    $name = htmlspecialchars(trim($_POST['name']));
    $price = floatval($_POST['price']);
    $location = htmlspecialchars(trim($_POST['location']));
    $seats_input = $_POST['seats'];
    $source = htmlspecialchars(trim($_POST['source']));
    $destination = htmlspecialchars(trim($_POST['destination']));
    $descriptions_input = htmlspecialchars(trim($_POST['descriptions']));
    if (is_array($seats_input)) {
        $seats_input = implode(',', $seats_input);  // Convert the array to a comma-separated string
    }
    
    $seats = array_map('trim', explode(',', $seats_input));
        $descriptions = array_map('trim', explode(',', $descriptions_input));

    // Prepare and execute the query to insert the new service
    $query = "INSERT INTO services (service_type, name, price) VALUES (?, ?, ?)";
    $stmt = $db->prepare($query);
    $stmt->bind_param("ssd", $service_type, $name, $price);

    if ($stmt->execute()) {
        $service_id = $stmt->insert_id; // Get the last inserted service ID

        // Insert location
        $location_query = "INSERT INTO locations (service_id, location_name) VALUES (?, ?)";
        $location_stmt = $db->prepare($location_query);
        $location_stmt->bind_param("is", $service_id, $location);
        $location_stmt->execute();

        // Insert seats
        foreach ($seats as $seat) {
            if (!empty($seat)) { // Ensure seat number is not empty
                $seat_query = "INSERT INTO seats (service_id, number) VALUES (?, ?)";
                $seat_stmt = $db->prepare($seat_query);
                $seat_stmt->bind_param("is", $service_id, $seat);
                $seat_stmt->execute();
            }
        }

        // Insert drought information
        $drought_query = "INSERT INTO routes (service_id, source, destination) VALUES (?, ?, ?)";
        $drought_stmt = $db->prepare($drought_query);
        $drought_stmt->bind_param("iss", $service_id, $source, $destination);
        $drought_stmt->execute();

        // Insert descriptions
        foreach ($descriptions as $description) {
            if (!empty($description)) {
                $description_query = "INSERT INTO descriptions (service_id, description) VALUES (?, ?)";
                $description_stmt = $db->prepare($description_query);
                $description_stmt->bind_param("is", $service_id, $description);
                $description_stmt->execute();
            }
        }

        // Handle image uploads
        if (isset($_FILES['images'])) {
            $image_dir = '../uploads/'; // Directory to save images
            foreach ($_FILES['images']['tmp_name'] as $key => $tmp_name) {
                $image_name = basename($_FILES['images']['name'][$key]);
                $target_file = $image_dir . $image_name;

                // Move the uploaded file to the target directory
                if (move_uploaded_file($tmp_name, $target_file)) {
                    // Insert image path into the database
                    $image_query = "INSERT INTO images (service_id, image_path) VALUES (?, ?)";
                    $image_stmt = $db->prepare($image_query);
                    $image_stmt->bind_param("is", $service_id, $target_file);
                    $image_stmt->execute();
                }
            }
        }

        $_SESSION['message'] = "Service added successfully!";
        header("Location: services_management.php"); // Redirect to current services page
        exit();
    } else {
        $_SESSION['error'] = "Error adding service: " . $stmt->error;
    }
}

// Handle edit action
if (isset($_GET['action']) && $_GET['action'] == 'edit' && isset($_GET['id'])) {
    
    $service_id = $_GET['id'];
    $edit_query = "SELECT * FROM services WHERE id = ?";
    $edit_stmt = $db->prepare($edit_query);
    $edit_stmt->bind_param("i", $service_id);
    $edit_stmt->execute();
    $edit_result = $edit_stmt->get_result();

    if ($edit_result->num_rows > 0) {
        $edit_row = $edit_result->fetch_assoc();


        // Fetch locations
        $location_query = "SELECT location_name FROM locations WHERE service_id = ?";
        $location_stmt = $db->prepare($location_query);
        $location_stmt->bind_param("i", $service_id);
        $location_stmt->execute();
        $location_result = $location_stmt->get_result();
        $locations = [];
        while ($location = $location_result->fetch_assoc()) {
            $locations[] = $location['location_name'];
        }

        // Fetch seats
        $seats_query = "SELECT number FROM seats WHERE route_id = ?";
        $seats_stmt = $db->prepare($seats_query);
        $seats_stmt->bind_param("i", $service_id);
        $seats_stmt->execute();
        $seats_result = $seats_stmt->get_result();
        $seats = [];
        while ($seat = $seats_result->fetch_assoc()) {
            $seats[] = $seat['number'];
        }

        // Fetch drought information
        $drought_query = "SELECT source, destination FROM routes WHERE service_id = ?";
        $drought_stmt = $db->prepare($drought_query);
        $drought_stmt->bind_param("i", $service_id);
        $drought_stmt->execute();
        $drought_result = $drought_stmt->get_result();
        $drought = $drought_result->fetch_assoc();

        // Fetch descriptions
        $description_query = "SELECT description FROM descriptions WHERE service_id = ?";
        $description_stmt = $db->prepare($description_query);
        $description_stmt->bind_param("i", $service_id);
        $description_stmt->execute();
        $description_result = $description_stmt->get_result();
        $descriptions = [];
        while ($description = $description_result->fetch_assoc()) {
            $descriptions[] = $description['description'];
        }

        // Fetch images
        $image_query = "SELECT image_path FROM images WHERE service_id = ?";
        $image_stmt = $db->prepare($image_query);
        $image_stmt->bind_param("i", $service_id);
        $image_stmt->execute();
        $image_result = $image_stmt->get_result();
        $images = [];
        while ($image = $image_result->fetch_assoc()) {
            $images[] = $image['image_path'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="../../css/styles.css">
    <title><?php echo isset($edit_row) ? 'Edit Service' : 'Add Service'; ?></title>
    <style>
        /* General Styles */
body {
    font-family: 'Poppins', sans-serif;
    background-color: #f0f8ff; /* Light Blue Background */
    margin: 0;
    padding: 0;
    display: flex;
    justify-content: center;
    align-items: center;
    height: 100vh;
}

/* Container */
.container {
    width: 50%;
    background: #ffffff;
    padding: 30px;
    border-radius: 12px;
    box-shadow: 0px 5px 15px rgba(0, 0, 255, 0.2);
    animation: fadeIn 0.6s ease-in-out;
}

/* Heading */
h2 {
    text-align: center;
    color: #007bff;
    font-size: 24px;
    font-weight: bold;
}

/* Form Styling */
form {
    display: flex;
    flex-direction: column;
}

/* Labels */
label {
    margin-top: 15px;
    font-weight: 600;
    color: #0056b3;
}

/* Inputs & Select */
input, select {
    width: 100%;
    padding: 12px;
    margin-top: 5px;
    border: 2px solid #007bff;
    border-radius: 6px;
    font-size: 16px;
    background-color: #f8faff;
    transition: all 0.3s ease-in-out;
}

/* Focus Effect */
input:focus, select:focus {
    outline: none;
    border-color: #0056b3;
    box-shadow: 0px 0px 8px rgba(0, 123, 255, 0.5);
}

/* Buttons */
button {
    margin-top: 20px;
    padding: 12px;
    border: none;
    background: linear-gradient(45deg, #007bff, #0056b3);
    color: white;
    font-size: 18px;
    font-weight: bold;
    border-radius: 6px;
    cursor: pointer;
    transition: 0.3s ease-in-out;
}

button:hover {
    background: linear-gradient(45deg, #0056b3, #003d82);
    box-shadow: 0px 5px 10px rgba(0, 0, 255, 0.3);
}

/* Navigation Buttons */
.next, .prev {
    background: linear-gradient(45deg, #00b3ff, #0073e6);
}

.next:hover, .prev:hover {
    background: linear-gradient(45deg, #0073e6, #0056b3);
}

/* Step-based Form */
.step {
    display: none;
}

.step.active {
    display: block;
}

/* Message Styling */
.success {
    color: #007bff;
    font-weight: bold;
    text-align: center;
    font-size: 18px;
}

.error {
    color: red;
    font-weight: bold;
    text-align: center;
    font-size: 18px;
}

/* Animated Buttons */
#add_seat {
    background: #007bff;
    transition: all 0.3s ease-in-out;
}

#add_seat:hover {
    background: #0056b3;
}

/* Remove Button */
.remove-seat {
    margin-left: 10px;
    background-color: red;
    color: white;
    border: none;
    cursor: pointer;
    padding: 6px;
    border-radius: 4px;
    transition: all 0.3s ease-in-out;
}

.remove-seat:hover {
    background-color: darkred;
}

/* Animations */
@keyframes fadeIn {
    from {
        opacity: 0;
        transform: translateY(-20px);
    }
    to {
        opacity: 1;
        transform: translateY(0);
    }
}

/* Responsive Design */
@media (max-width: 768px) {
    .container {
        width: 80%;
        padding: 20px;
    }
}

@media (max-width: 480px) {
    .container {
        width: 90%;
    }

    button {
        font-size: 16px;
    }
}
        .step {
            display: none;
        }
        .step.active {
            display: block;
        }
        .hidden {
            display: none;
        }
        .seat-input {
            margin-bottom: 10px;
        }
        .remove-seat {
            margin-left: 10px;
            background-color: red;
            color: white;
            border: none;
            cursor: pointer;
        }
        .remove-seat:hover {
            background-color: darkred;
        }
    </style>
</head>
<body>
    <div class="container">
        <h2><?php echo isset($edit_row) ? 'Edit Service' : 'Add New Service'; ?></h2>

        <?php
        if (isset($_SESSION['message'])) {
            echo "<p class='success'>" . htmlspecialchars($_SESSION['message']) . "</p>";
            unset($_SESSION['message']);
        }
        if (isset($_SESSION['error'])) {
            echo "<p class='error'>" . htmlspecialchars($_SESSION['error']) . "</p>";
            unset($_SESSION['error']);
        }
        ?>

        <form method="POST" action="" enctype="multipart/form-data">
            <input type="hidden" name="service_id" value="<?php echo isset($edit_row) ? htmlspecialchars($edit_row['id']) : ''; ?>">

            <!-- Step 1 -->
            <div class="step active">
                <label for="name">Service Name:</label>
                <input type="text" name="name" value="<?php echo isset($edit_row) ? htmlspecialchars($edit_row['name']) : ''; ?>" required>

                <label for="service_type">Service Type:</label>
                <select name="service_type" id="service_type" required>
                    <!-- Populate options -->
                    <?php
                    $types = [
                        'bus', 'train', 'flight', 'taxi', 'car_rental', 
                        'bike_rental', 'hotel', 'PG', 'movie', 'park', 
                        'city_tour', 'cricket', 'bus_pass', 'metro_pass'
                    ];
                    foreach ($types as $type) {
                        $selected = isset($edit_row) && $edit_row['service_type'] === $type ? 'selected' : '';
                        echo "<option value='$type' $selected>" . ucfirst(str_replace('_', ' ', $type)) . "</option>";
                    }
                    ?>
                </select>

                <label for="price">Price:</label>
                <input type="number" name="price" value="<?php echo isset($edit_row) ? htmlspecialchars($edit_row['price']) : ''; ?>" step="0.01" required>

                <button type="button" class="next">Next</button>
            </div>

            <!-- Step 2 -->
            <div class="step">
                <div id="route_fields" class="hidden">
                    <label for="source">Source:</label>
                    <input type="text" name="source" placeholder="Enter source location">
                    <label for="destination">Destination:</label>
                    <input type="text" name="destination" placeholder="Enter destination location">
                </div>

                <div id="location_fields" class="hidden">
                    <label for="location">Location Name:</label>
                    <input type="text" name="location" placeholder="Enter location name">
                </div>

                <button type="button" class="prev">Previous</button>
                <button type="button" class="next">Next</button>
            </div>

            <!-- Step 3 -->
            <div class="step">
                <label>Seats:</label>
                <div id="seatsSection">
                    <input type="text" name="seats[]" required placeholder="Enter seat (e.g., 1A)">
                </div>
                <button type="button" id="add_seat">Add Seat</button>

                <label for="descriptions">Service Descriptions (comma-separated):</label>
                <input type="text" name="descriptions" value="<?php echo isset($descriptions) ? htmlspecialchars(implode(',', $descriptions)) : ''; ?>" required>

                <button type="button" class="prev">Previous</button>
                <button type="button" class="next">Next</button>
            </div>

            <!-- Step 4 -->
            <div class="step">
                <label for="images">Upload Images:</label>
                <input type="file" name="images[]" multiple accept="image/*">

                <button type="button" class="prev">Previous</button>
                <button type="submit" name="add_service">Submit</button>
            </div>
        </form>
    </div>

    <script>
        const steps = document.querySelectorAll('.step');
        const serviceType = document.getElementById("service_type");
        const routeFields = document.getElementById("route_fields");
        const locationFields = document.getElementById("location_fields");
        const addSeatButton = document.getElementById("add_seat");
        const seatsSection = document.getElementById("seatsSection");
        const nextButtons = document.querySelectorAll('.next');
        const prevButtons = document.querySelectorAll('.prev');

        document.addEventListener("DOMContentLoaded", function() {
            function toggleFields() {
                const selectedType = serviceType.value;

                if (["bus", "train", "flight", "city_tour"].includes(selectedType)) {
                    routeFields.classList.remove("hidden");
                    locationFields.classList.add("hidden");
                } else {
                    routeFields.classList.add("hidden");
                    locationFields.classList.remove("hidden");
                }
            }

            toggleFields();
            serviceType.addEventListener("change", toggleFields);
        });

        let currentStep = 0;

        function showStep(step) {
            steps.forEach((s, index) => {
                s.classList.toggle('active', index === step);
            });
        }

        nextButtons.forEach(button => {
            button.addEventListener('click', () => {
                if (currentStep < steps.length - 1) {
                    currentStep++;
                    showStep(currentStep);
                }
            });
        });

        prevButtons.forEach(button => {
            button.addEventListener('click', () => {
                if (currentStep > 0) {
                    currentStep--;
                    showStep(currentStep);
                }
            });
        });

        addSeatButton.addEventListener('click', () => {
            const newSeatInput = document.createElement('div');
            newSeatInput.classList.add('seat-input');

            const seatInput = document.createElement('input');
            seatInput.type = 'text';
            seatInput.name = 'seats[]';
            seatInput.placeholder = 'Enter seat (e.g., 1A)';

            const removeButton = document.createElement('button');
            removeButton.type = 'button';
            removeButton.textContent = 'Remove';
            removeButton.classList.add('remove-seat');

            // Add remove functionality
            removeButton.addEventListener('click', () => {
                newSeatInput.remove();
            });

            newSeatInput.appendChild(seatInput);
            newSeatInput.appendChild(removeButton);
            seatsSection.appendChild(newSeatInput);
        });

        showStep(currentStep);
    </script>
</body>
</html>
