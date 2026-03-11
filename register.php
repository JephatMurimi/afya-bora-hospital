<?php
// database connection
include "config.php"; 

if ($_SERVER["REQUEST_METHOD"] == "POST") {

    $fullname = $_POST['first_name'];
    $email    = $_POST['second_name'];
    $phone    = $_POST['phone_number'];
    $gender   = $_POST['gender'];
    $gender   = $_POST['password'];
    $gender   = $_POST['registration_date'];

    $sql = "INSERT INTO patients (first_name, second_name, phone_number, gender, password, registration_date)
            VALUES ('$first_name', '$second_name', '$phone_number', '$gender' '$password', '$registration_date')";

    if (mysqli_query($conn, $sql)) {
        echo "<script>alert('Registration successful');</script>";
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Malaria Research Registration - Afya Bora Hospital</title>
    <link rel="stylesheet" href="style.css">
</head>
<body>
    <!-- Header Section -->
    <header>
        <div class="logo-container">
             <img src="C:/xampp/htdocs/Hospital/Hospital.png" alt= "Afya Bora logo" class="logo-container">
            <h1 class="hospital-name">Afya Bora Hospital</h1>
        </div>
        
        <nav>
            <ul>
                <li><a href="hospital.html">Home</a></li>
                <li>
                    <a href="#">Departments</a>
                    <div class="dropdown-content">
                        <a href="departments/emergency.html">Emergency Department</a>
                        <a href="departments/outpatient.html">Outpatient Services</a>
                    </div>
                </li>
                <li>
                    <a href="#">Services Offered</a>
                    <div class="dropdown-content">
                        <a href="services/consultation.html">Medical Consultation</a>
                        <a href="services/pharmacy.html">Pharmacy Services</a>
                    </div>
                </li>
                <li>
                    <a href="#">Careers</a>
                    <div class="dropdown-content">
                        <a href="careers/doctor.html">Doctor Positions</a>
                        <a href="careers/nurse.html">Nurse Positions</a>
                    </div>
                </li>
            </ul>
        </nav>
    </header>

    <!-- Main Body Section -->
    <main>
        <div class="registration-form">
            <h1>Causes Of Malaria Registration Form</h1>
            
            <form action="submit_registration.php" method="POST" onsubmit="return validateForm()">
                <div class="form-group">
                    <label for="first_name">First Name:</label>
                    <input type="text" id="first_name" name="first_name" required 
                           pattern="[A-Za-z\s]+" title="Only letters and spaces allowed">
                </div>
                
                <div class="form-group">
                    <label for="second_name">Second Name:</label>
                    <input type="text" id="second_name" name="second_name" required
                           pattern="[A-Za-z\s]+" title="Only letters and spaces allowed">
                </div>
                
                <div class="form-group">
                    <label for="phone">Phone Number:</label>
                    <input type="tel" id="phone" name="phone" required
                           pattern="[0-9]{10,15}" title="Please enter a valid phone number (10-15 digits)">
                </div>
                
                <div class="form-group">
                    <label>Gender:</label>
                    <div class="radio-group">
                        <label>
                            <input type="radio" name="gender" value="Male" required> Male
                        </label>
                        <label>
                            <input type="radio" name="gender" value="Female"> Female
                        </label>
                        <label>
                            <input type="radio" name="gender" value="Other"> Other
                        </label>
                    </div>
                </div>
                
                <div class="form-group">
                    <label for="age">Age:</label>
                    <input type="number" id="age" name="age" required 
                           min="18" max="100" title="Age must be between 18 and 100">
                </div>
                
                <div class="form-group">
                    <label for="password">Password:</label>
                    <input type="password" id="password" name="password" required
                           minlength="8" title="Password must be at least 8 characters">
                </div>
                
                <div class="form-group">
                    <label for="confirm_password">Confirm Password:</label>
                    <input type="password" id="confirm_password" name="confirm_password" required>
                </div>
                
                <div class="button-group">
                    <button type="submit">Submit Registration</button>
                    <button type="reset">Reset Form</button>
                </div>
            </form>
        </div>
    </main>

    <!-- Footer Section -->
    <footer>
        <div class="contact-info">
            <h3>Contact Us</h3>
            <p><strong>Phone:</strong> +254 700 000 000</p>
            <p><strong>Email:</strong> info@afyaborahospital.co.ke</p>
            <p><strong>Postal Address:</strong> P.O. Box 12345-00100, Nairobi, Kenya</p>
        </div>
        
        <marquee behavior="scroll" direction="left">Quick recovery</marquee>
    </footer>

    <script>
    function validateForm() {
        var password = document.getElementById("password").value;
        var confirm_password = document.getElementById("confirm_password").value;
        
        if (password != confirm_password) {
            alert("Passwords do not match!");
            return false;
        }
        return true;
    }
    </script>
</body>
</html>