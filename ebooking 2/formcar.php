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
      <h3>Add new car</h3>
      <input type="text" name="info" required placeholder="enter info">	
	  <input type="text" name="nbplace" required placeholder=" Totale Places" >
 	 <input type="text" name="heb" required placeholder="Price to pay  ">
      <input type="text" name="type" required placeholder="Add type">
      <input type="text" name="disp" required placeholder="Add Situation">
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
   $info = mysqli_real_escape_string($conn, $_POST['info']);
   $nb= mysqli_real_escape_string($conn, $_POST['nbplace']);
   $heb = mysqli_real_escape_string($conn, $_POST['heb']);
   $type = mysqli_real_escape_string($conn, $_POST['type']);
   $disp = trim(mysqli_real_escape_string($conn, $_POST['disp'])); // Trim whitespace

   // Debugging statement to inspect the value of $price
   echo "Price input: $heb<br>";

   // Validate price format
   if(!is_numeric($heb)) {
      echo "Error: Price must be a numeric value.";
   } else {
      // Continue with insertion
      // Execute a SELECT query to check if the trip already exists
      $select_query = "SELECT * FROM car WHERE info = '$info'";
      $result = mysqli_query($conn, $select_query);

      if(mysqli_num_rows($result) > 0){
         echo 'Trip already exists!';
      } else {
         $insert = "INSERT INTO car (info, nbplace, heb, type , disp) VALUES ('$info','$nb','$heb','$type','$disp')";
         if(mysqli_query($conn, $insert)){
            echo "New trip added successfully";
         } else {
            echo "Error: " . mysqli_error($conn);
         }
      }
   }
}
?>

