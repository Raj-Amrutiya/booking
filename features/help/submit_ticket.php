<?php
include_once '../../includes/session.php';
include_once '../../includes/db.php';

if ($_SERVER['REQUEST_METHOD'] == 'POST') {
    $issue = $_POST['issue'];

    // Submit ticket logic here
    echo "Support ticket submitted successfully.";
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Submit Ticket</title>
    <style>
          *{
       font-family: 'Times New Roman';
    } 
        body {
            background-color: #f8f9fa;
            color: #333;
            margin: 0;
            padding: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .container {
            background: white;
            padding: 30px;
            border-radius: 10px;
            box-shadow: 0 4px 8px rgba(0, 0, 0, 0.1);
            max-width: 500px;
            width: 100%;
        }

        h2 {
            font-size: 2rem;
            margin-bottom: 20px;
            text-align: center;
            color: #007bff;
        }

        form {
            display: flex;
            flex-direction: column;
        }

        label {
            font-size: 1rem;
            margin-bottom: 5px;
            color: #333;
        }

        textarea {
            resize: vertical;
            min-height: 150px;
            padding: 10px;
            font-size: 1rem;
            border-radius: 5px;
            border: 2px solid #e9ecef;
            margin-bottom: 20px;
            transition: all 0.3s ease;
        }

        textarea:focus {
            border-color: #007bff;
            box-shadow: 0 0 5px rgba(0, 123, 255, 0.3);
        }

        input[type="submit"] {
            background-color: #007bff;
            color: white;
            border: none;
            padding: 10px 20px;
            font-size: 1rem;
            border-radius: 5px;
            cursor: pointer;
            transition: all 0.3s ease;
        }

        input[type="submit"]:hover {
            background-color: #0056b3;
            transform: translateY(-2px);
            box-shadow: 0 5px 15px rgba(0, 123, 255, 0.3);
        }
    </style>
</head>
<body>
    <div class="container">
        <h2>Submit a Support Ticket</h2>
        <form method="POST" action="submit_ticket.php">
            <label for="issue">Describe your issue:</label>
            <textarea name="issue" id="issue" required></textarea>
            <input type="submit" value="Submit Ticket">
        </form>
    </div>
</body>
</html>