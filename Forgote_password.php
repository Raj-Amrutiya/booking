<?php
include 'includes/db.php';
$database = new Database();
$db = $database->getConnection();

?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Book Any</title>
    <link href="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://maxcdn.bootstrapcdn.com/font-awesome/4.5.0/css/font-awesome.min.css">
    <link href="//maxcdn.bootstrapcdn.com/bootstrap/3.3.0/css/bootstrap.min.css" rel="stylesheet" id="bootstrap-css">
</head>
<style>
    <style>
    * {
        margin: 0;
        padding: 0;
        box-sizing: border-box;
        font-family: 'Times New Roman';
    }

    :root {
        --primary: #4C6EF5;
        --primary-dark: #3b5bd9;
        --primary-light: #EEF2FF;
        --white: #ffffff;
        --dark: #333333;
        --gray: #666666;
    }

    body {
        background: linear-gradient(135deg, #f6f8ff 0%, #ffffff 100%);
        min-height: 100vh;
        display: flex;
        align-items: center;
        justify-content: center;
        padding: 20px;
    }

    .container {
        width: 1000px;
        height: 600px;
        display: flex;
        box-shadow: 0 20px 50px rgba(76, 110, 245, 0.15);
        border-radius: 30px;
        overflow: hidden;
        background: var(--white);
        position: relative;
        transition: transform 0.3s ease;
    }

    .container:hover {
        transform: translateY(-5px);
    }

    .image-section {
        flex: 1;
        position: relative;
        overflow: hidden;
    }

    .image-section img {
        width: 100%;
        height: 100%;
        object-fit: cover;
        transform: scale(1.1);
        transition: transform 0.5s ease;
    }

    .container:hover .image-section img {
        transform: scale(1);
    }

    .overlay {
        position: absolute;
        top: 0;
        left: 0;
        right: 0;
        bottom: 0;
        background: linear-gradient(
            45deg, 
            rgba(76, 110, 245, 0.8),
            rgba(0, 0, 0, 0.4)
        );
        backdrop-filter: blur(5px);
    }

    .form-section {
        flex: 1;
        padding: 50px;
        display: flex;
        flex-direction: column;
        justify-content: center;
        background: linear-gradient(135deg, #ffffff 0%, #f8faff 100%);
    }

    .form-wrapper {
        max-width: 400px;
        width: 100%;
        margin: 0 auto;
        animation: slideUp 0.6s ease-out;
    }

    h2 {
        font-size: 36px;
        color: var(--dark);
        margin-bottom: 15px;
        font-weight: 600;
        background: linear-gradient(45deg, var(--primary), var(--primary-dark));
        -webkit-background-clip: text;
        -webkit-text-fill-color: transparent;
    }

    .subtitle {
        color: var(--gray);
        margin-bottom: 35px;
        font-size: 15px;
        line-height: 1.6;
    }

    .form-group {
        margin-bottom: 25px;
        position: relative;
    }

    label {
        display: block;
        margin-bottom: 10px;
        color: var(--dark);
        font-size: 14px;
        font-weight: 500;
        transform: translateY(0);
        transition: all 0.3s ease;
    }

    input[type="email"] {
        width: 100%;
        padding: 15px 20px;
        border: 2px solid #eef0f7;
        border-radius: 12px;
        font-size: 15px;
        transition: all 0.3s ease;
        background-color: #f8faff;
    }

    input[type="email"]:focus {
        border-color: var(--primary);
        box-shadow: 0 0 0 4px rgba(76, 110, 245, 0.1);
        background-color: var(--white);
    }

    .reset-button {
        width: 100%;
        padding: 16px;
        background: linear-gradient(45deg, var(--primary), var(--primary-dark));
        color: var(--white);
        border: none;
        border-radius: 12px;
        font-size: 16px;
        font-weight: 500;
        cursor: pointer;
        transition: all 0.3s ease;
        position: relative;
        overflow: hidden;
    }

    .reset-button:before {
        content: '';
        position: absolute;
        top: 0;
        left: -100%;
        width: 100%;
        height: 100%;
        background: linear-gradient(
            90deg,
            transparent,
            rgba(255, 255, 255, 0.2),
            transparent
        );
        transition: 0.5s;
    }

    .reset-button:hover:before {
        left: 100%;
    }

    .reset-button:hover {
        transform: translateY(-2px);
        box-shadow: 0 10px 20px rgba(76, 110, 245, 0.2);
    }

    .back-to-login {
        text-align: center;
        margin-top: 25px;
    }

    .back-to-login a {
        color: var(--primary);
        text-decoration: none;
        font-size: 14px;
        font-weight: 500;
        transition: all 0.3s ease;
        position: relative;
    }

    .back-to-login a:after {
        content: '';
        position: absolute;
        width: 0;
        height: 2px;
        bottom: -2px;
        left: 0;
        background: var(--primary);
        transition: width 0.3s ease;
    }

    .back-to-login a:hover:after {
        width: 100%;
    }

    .toast {
        padding: 15px 25px;
        border-radius: 12px;
        margin-top: 20px;
        font-size: 14px;
        text-align: center;
        animation: slideDown 0.5s ease-out;
        box-shadow: 0 10px 20px rgba(0, 0, 0, 0.1);
    }

    @keyframes slideUp {
        from {
            opacity: 0;
            transform: translateY(20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes slideDown {
        from {
            opacity: 0;
            transform: translateY(-20px);
        }
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    /* Enhanced Loading Animation */
    .loading-overlay {
        background: rgba(255, 255, 255, 0.95);
        backdrop-filter: blur(5px);
    }

    .loader {
        width: 60px;
        height: 60px;
        border: 3px solid var(--primary-light);
        border-top: 3px solid var(--primary);
        border-radius: 50%;
        animation: spin 1s linear infinite;
    }

    /* Modern Toast Styles */
    .bg-success {
        background: linear-gradient(45deg, #00C851, #00E676);
        color: white;
    }

    .bg-danger {
        background: linear-gradient(45deg, #ff4444, #ff6b6b);
        color: white;
    }

    /* Responsive Enhancements */
    @media (max-width: 768px) {
        .container {
            flex-direction: column;
            height: auto;
            margin: 20px;
        }

        .image-section {
            height: 250px;
        }

        .form-section {
            padding: 40px 30px;
        }
    }
</style> 
</style>

<body>

    <div class="container d-flex justify-content-center align-items-center min-vh-100">
        <div class="card shadow p-4 text-center">
            <div class="lock-icon">
                <h3><i class="fa fa-lock fa-4x"></i></h3>
            </div>
            <h2 class="text-center mb-4">Forgot Password?</h2>
            <h4>You can reset your password here.</h4>
            <br>
            <form method="POST" action="reset.php">
            <div class="form-group">
                    <div class="input-group">
                        <span class="input-group-addon"><i class="glyphicon glyphicon-envelope color-blue"></i></span>
                        <input id="email" name="email" placeholder="email address" class="form-control" type="email">
                    </div>
                </div>
                <button type="submit" class="btn btn-primary btn-block" name="send-link">Reset Password</button>
            </form>
            <div class="text-center mt-3">
                <a href="login.php">Back to Login</a>
            </div>
        </div>
    </div>
    <script src="https://code.jquery.com/jquery-3.5.1.slim.min.js"></script>
    <script src="https://cdn.jsdelivr.net/npm/@popperjs/core@2.5.2/dist/umd/popper.min.js"></script>
    <script src="https://stackpath.bootstrapcdn.com/bootstrap/4.5.2/js/bootstrap.min.js"></script>
</body>
</html>