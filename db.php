<?php
$servername = "localhost";   // Change if using hosting
$username   = "root";        // DB username
$password   = "";            // DB password
$dbname     = "poseperfect"; // Database name

// Create connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check connection
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
?>
