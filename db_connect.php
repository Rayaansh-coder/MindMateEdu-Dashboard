<?php
// Database credentials
$servername = "sql204.byethost7.com";
$username = "b7_42555246";
$password = "Rayaansh@23"; // Keep your working password here
$dbname = "b7_42555246_mindmate";

// Establish database connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check if the connection failed
if (!$conn) {
    die("Database Connection Failed: " . mysqli_connect_error());
}

// Success message removed to keep the frontend dashboard UI clean!
?>