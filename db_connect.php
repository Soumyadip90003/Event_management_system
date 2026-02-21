<?php
$host = 'localhost';
$dbname = 'event_management';
$username = 'root';
$password = '';

// Create connection
$conn = mysqli_connect($host, $username, $password);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Create database if it doesn't exist (helpful for setup)
$sql = "CREATE DATABASE IF NOT EXISTS $dbname";
if (!mysqli_query($conn, $sql)) {
    die("Error creating database: " . mysqli_error($conn));
}

// Select the database
mysqli_select_db($conn, $dbname);

// Helper for closing
function db_close($conn) {
    mysqli_close($conn);
}
?>
