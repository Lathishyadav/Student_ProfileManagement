<?php
// config.php - Database connection configuration
$servername = "localhost";
$username = "root";
$password = ""; // No password for XAMPP by default
$dbname = "profile"; // Your database name

// Create a new mysqli connection
$conn = new mysqli($servername, $username, $password, $dbname);

// Check for connection errors
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}
