<?php
include 'connect.php';

// Check if connection is successful
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Validate and sanitize input data
    $name = isset($_POST['name']) ? $_POST['name'] : '';
    $email = isset($_POST['email']) ? $_POST['email'] : '';
    $payment_method = '';

    if(isset($_POST['payment'])) {
        $payment_method = $_POST['payment'];
    } else {
        $payment_method = ""; // Default value if 'payment' is not set in the POST data
    }
    
    // Insert data into the database
    $sql = "INSERT INTO res ( name, email, payment) VALUES ('$name', '$email', '$payment_method')";

    if ($conn->query($sql) === TRUE) {
        echo "Registration successful!";
    } else {
        echo "Error: " . $conn->error;
    }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>Travel Booking Form</title>
  <link rel="stylesheet" href="bfc.css">
</head>
<body>
<div class="container">
    <div class="title">Registration</div>
    <div class="content">
        <form method="POST" action="index.php"; >
            <div class="user-details">
                <div class="input-box">
                    <span class="details">Full Name</span>
                    <input type="text" name="name" placeholder="Enter your name" required>
                </div>

                <div class="input-box">
                    <span class="details">Email</span>
                    <input type="email" name="email" placeholder="Enter your email" required>
                </div>
                <div class="input-box">
                <span class="details">Payment Method</span>
<div class="payment-options">
    <input type="checkbox" id="paypal" name="payment" value="PayPal">
    <label for="paypal">PayPal</label>
    <input type="checkbox" id="creditcard" name="payment" value="Credit Card">
    <label for="creditcard">Credit Card</label>
    <input type="checkbox" id="banktransfer" name="payment" value="Bank Transfer">
    <label for="banktransfer">Bank Transfer</label>
</div>

                </div>
            </div>
            <div class="button">
                <input type="submit" value="Register">
            </div>
        </form>
    </div>
</div>

</body>
</html>
