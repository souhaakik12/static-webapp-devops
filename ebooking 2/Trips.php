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
      <h3>Add new</h3>
      <input type="text" name="Type" required placeholder="enter Type">	
	  <input type="date" name="DateD" required placeholder=" take off date" >
 	 <input type="date" name="DateF" required placeholder="enter the landing date ">
      <input type="text" name="Destination" required placeholder="Add Destination">
      <input type="text" name="Price" required placeholder="Add Value">
      <input type="text" name="Status" required placeholder="Add status">
      <input type="submit" name="submit" value="Add now" class="form-btn">
       <a href="admin.php">Go Back</a>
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
   $type = mysqli_real_escape_string($conn, $_POST['Type']);
   $dated = mysqli_real_escape_string($conn, $_POST['DateD']);
   $datef = mysqli_real_escape_string($conn, $_POST['DateF']);
   $des = mysqli_real_escape_string($conn, $_POST['Destination']);
   $price = trim(mysqli_real_escape_string($conn, $_POST['Price'])); // Trim whitespace
   $stat = mysqli_real_escape_string($conn, $_POST['Situation']);

   // Debugging statement to inspect the value of $price
   echo "Price input: $price<br>";

   // Validate price format
   if(!is_numeric($price)) {
      echo "Error: Price must be a numeric value.";
   } else {
      // Continue with insertion
      // Execute a SELECT query to check if the trip already exists
      $select_query = "SELECT * FROM trips WHERE Type = '$type'";
      $result = mysqli_query($conn, $select_query);

      if(mysqli_num_rows($result) > 0){
         echo 'Trip already exists!';
      } else {
         $insert = "INSERT INTO trips (Type, DateD, DateF, Destination, Price,Situation) VALUES ('$type','$dated','$datef','$des','$price','$stat')";
         if(mysqli_query($conn, $insert)){
            echo "New trip added successfully";
         } else {
            echo "Error: " . mysqli_error($conn);
         }
      }
   }
}
?>

