<?php
// add_patient.php
include 'config.php';

if ($_SERVER["REQUEST_METHOD"] == "POST") {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $id_number = $_POST['id_number'];
    $gender = $_POST['gender'];
    $diagnosis = $_POST['diagnosis'];
    $drug = $_POST['drug'];
    
    $sql = "INSERT INTO patients (first_name, last_name, id_number, gender, diagnosis, drug) 
            VALUES (?, ?, ?, ?, ?, ?)";
    
    $stmt = $conn->prepare($sql);
    $stmt->bind_param("ssssss", $first_name, $last_name, $id_number, $gender, $diagnosis, $drug);
    
    if ($stmt->execute()) {
        header("Location: hospital.html?success=1");
    } else {
        echo "Error: " . $stmt->error;
    }
    
    $stmt->close();
    $conn->close();
}
?>