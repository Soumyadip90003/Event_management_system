<?php
session_start();
require_once 'db_connect.php';

function renderHeader($title) {
    echo '<!DOCTYPE html>
    <html lang="en">
    <head>
        <meta charset="UTF-8">
        <meta name="viewport" content="width=device-width, initial-scale=1.0">
        <title>'.$title.' - Event Management System</title>
        <link rel="stylesheet" href="style.css">
    </head>
    <body>
    <nav>
        <div class="container">
            <strong>Event System</strong>
            <div>';
                $home_link = "index.php";
                if(isset($_SESSION['role'])) {
                    if($_SESSION['role'] == 'admin') $home_link = "admin_dashboard.php";
                    elseif($_SESSION['role'] == 'vendor') $home_link = "vendor_dashboard.php";
                    elseif($_SESSION['role'] == 'user') $home_link = "user_dashboard.php";
                }
                echo '<a href="'.$home_link.'">Home</a>';
                if(isset($_SESSION['user_id'])) {
                    echo '<a href="logout.php">Logout</a>';
                }
    echo '  </div>
        </div>
    </nav>
    <div class="container">';
}

function renderFooter() {
    echo '</div>
    <script src="script.js"></script>
    </body>
    </html>';
}

function checkRole($role) {
    if(!isset($_SESSION['role']) || $_SESSION['role'] !== $role) {
        header("Location: index.php");
        exit();
    }
}
?>
