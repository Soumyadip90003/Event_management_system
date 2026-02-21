<?php
session_start();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Event Management System</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <div class="container hero">
        <h1>Event Management System</h1>
        <p>Welcome to our professional event management platform. Please login to continue.</p>

        <div class="login-options">
            <a href="admin_login.php" class="btn btn-primary big-btn">Admin Login</a>
            <a href="vendor_login.php" class="btn btn-secondary big-btn">Vendor Login</a>
            <a href="user_login.php" class="btn btn-primary big-btn">User Login</a>
        </div>

        <div class="mt-20">
            <p>Don't have an account?</p>
            <a href="admin_signup.php">Admin Sign Up</a> | 
            <a href="user_signup.php">User Sign Up</a>
        </div>
    </div>
    <script src="script.js"></script>
</body>
</html>
