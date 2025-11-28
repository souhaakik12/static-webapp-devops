<!DOCTYPE html>
<html lang="en">
<head>
	<meta charset="UTF-8">
	<meta name="viewport" content="width=device-width, initial-scale=1.0">

	<!-- Boxicons -->
	<link href='https://unpkg.com/boxicons@2.0.9/css/boxicons.min.css' rel='stylesheet'>
	<!-- My CSS -->
	<link rel="stylesheet" href="trpis.css">
    
	<title></title>
</head>
<body>
		<!-- CONTENT -->
		<div class="form-container">
	
		<form action="" method="post">
      <h3>Add new Agency</h3>
      <input type="text" name="name" required placeholder="enter Name">	
	  <input type="text" name="email" required placeholder=" enter Email" >
 	 <input type="Number" name="tlf" required placeholder="Enter the phone number  ">

      <input type="submit" name="submit" value="Add now" class="form-btn">
       <a href="agent.php">Go Back</a>
   </form>
   </div>
			</main>
			<!-- MAIN -->
		</section>
		<!-- CONTENT -->
</body>
</html>
<?php
@include 'connect.php';

if(isset($_POST['submit'])){
   $name = mysqli_real_escape_string($conn, $_POST['name']);
   $email= mysqli_real_escape_string($conn, $_POST['email']);
   $tlf= mysqli_real_escape_string($conn, $_POST['tlf']);

   // Debugging statement to inspect the value of $price
   echo "Phone input: $tlf<br>";

   // Validate price format
   if(!is_numeric($tlf)) {
      echo "Error: Price must be a numeric value.";
   } else {
      // Continue with insertion
      // Execute a SELECT query to check if the trip already exists
      $select_query = "SELECT * FROM agence WHERE name = '$name'";
      $result = mysqli_query($conn, $select_query);

      if(mysqli_num_rows($result) > 0){
         echo 'Trip already exists!';
      } else {
         $insert = "INSERT INTO agence (name , email ,tlf) VALUES ('$name','$email','$tlf')";
         if(mysqli_query($conn, $insert)){
            echo "New Agency added successfully";
         } else {
            echo "Error: " . mysqli_error($conn);
         }
      }
   }
}