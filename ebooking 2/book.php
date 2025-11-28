<?php

$servername = "localhost";
$username = "root";
$password = "";
$dbname = "user_db";

// Establish connection
$conn = mysqli_connect($servername, $username, $password, $dbname);

// Check connection
if (!$conn) {
    die("Connection failed: " . mysqli_connect_error());
}

// Handle form submission
if ($_SERVER["REQUEST_METHOD"] == "POST") {
    // Check if form fields are set
    if(isset($_POST["name"])) && isset($_POST["email"]) && isset($_POST["payment"])) {
        $name = $_POST["name"];
        $email = $_POST["email"];
        $pay = $_POST["payment"];

        // Prepare and execute the database insertion using prepared statement
        $sql = "INSERT INTO `res`(`Name`, `email`, `payment`) VALUES ('$name','$email','$payment')";
        
        // Debugging: Echo out the SQL query
        echo "SQL Query: " . $sql . "<br>";
        
        $stmt = mysqli_prepare($conn, $sql);

        // Check if prepared statement was successfully created
        if($stmt) {
            // Bind parameters
            mysqli_stmt_bind_param($stmt, "ssss", $name, $lname, $email, $pay);

            // Execute statement
            if (mysqli_stmt_execute($stmt)) {
                echo "Booking Successfully";
            } else {
                echo "Error executing statement: " . mysqli_stmt_error($stmt);
            }

            // Close statement
            mysqli_stmt_close($stmt);
        } else {
            echo "Error creating prepared statement: " . mysqli_error($conn);
        }
    } else {
        echo "Form fields are not set properly.";
    }
}

// Close connection
mysqli_close($conn);
?>
