<?php
// config.php
$host = 'localhost';
$username = 'root';
$password = '';
$database = 'PatientData';

// Create connection
$conn = new mysqli($host, $username, $password, $database);

// Check connection
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Set charset to UTF-8
$conn->set_charset("utf8");

// Optional: Display success message (remove in production)
// echo "Database connected successfully!";
?>