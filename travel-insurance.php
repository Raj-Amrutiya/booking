<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Travel Insurance</title>
    <?php
    include 'includes/header.php';
    ?>
    <style>
          *{
       font-family: 'Times New Roman';
    } 
        body {
            font-family: 'Times New Roman';
            background-color: #f0f8ff;
            color: #333;
            margin: 0;
            padding: 0;
        }
        .header {
            background-color: #f0f8ff;
            color: black;
            padding: 20px;
            text-align: center;
        }
        .container {
            padding: 20px;
        }
        .card {
            background-color: white;
            border: 1px solid #ddd;
            border-radius: 5px;
            box-shadow: 0 2px 4px rgba(0, 0, 0, 0.1);
            margin-bottom: 20px;
            padding: 20px;
        }
        .card h2 {
            color:rgb(0, 0, 0);
        }
        .footer {
            background-color: #1e90ff;
            color: white;
            padding: 10px;
            text-align: center;
            position: fixed;
            width: 100%;
            bottom: 0;
        }
    </style>
</head>
<body>
    <div class="header">
        <h1>Travel Insurance</h1>
    </div>
    <div class="container">
        <div class="card">
            <h2>Why You Need Travel Insurance</h2>
            <p>Travel insurance provides peace of mind by protecting you from unexpected events such as trip cancellations, medical emergencies, and lost luggage.</p>
        </div>
        <div class="card">
            <h2>Our Plans</h2>
            <p>We offer a variety of plans to suit your needs, whether you're traveling domestically or internationally. Choose the plan that's right for you and travel with confidence.</p>
        </div>
        <div class="card">
            <h2>Contact Us</h2>
            <p>If you have any questions about our travel insurance plans, please don't hesitate to contact us. We're here to help you find the best coverage for your trip.</p>
        </div>
    </div>
    <?php
    include 'includes/footer.php';
    ?>
</body>
</html>