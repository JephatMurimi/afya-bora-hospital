<?php
// submit_registration.php

// Option A: If config.php is in the same directory
include 'config.php';

// Option B: Use absolute path (recommended)
// include __DIR__ . '/config.php';

// Option C: If you're unsure about the path
// $path = $_SERVER['DOCUMENT_ROOT'] . '/Afya Bora Hospital/config.php';
// include $path;

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate password match
    if ($_POST['password'] !== $_POST['confirm_password']) {
        die("Passwords do not match!");
    }
    
    $first_name = $_POST['first_name'];
    $second_name = $_POST['second_name'];
    $phone = $_POST['phone'];
    $gender = $_POST['gender'];
    $age = $_POST['age'];
    $password = password_hash($_POST['password'], PASSWORD_DEFAULT);
    
    $sql = "INSERT INTO malaria_research (first_name, second_name, phone_number, gender, age, password) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssis", $first_name, $second_name, $phone, $gender, $age, $password);
    
    if ($stmt->execute()) {
        echo "<h2>Registration Successful!</h2>";
        echo "<p>Thank you for registering for the Malaria Research study.</p>";
        echo '<p><a href="hospital.html">Return to Homepage</a></p>';
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
    $conn->close();
}
?>