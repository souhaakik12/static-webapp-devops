<?php

include 'connect.php';

session_start();

if(isset($_POST['submit'])){

   $email = mysqli_real_escape_string($conn, $_POST['email']);
   $pass = md5($_POST['password']);

   $select = "SELECT * FROM user_form WHERE email = '$email'";
   $result = mysqli_query($conn, $select);

   if(mysqli_num_rows($result) == 1){
      $row = mysqli_fetch_array($result);
      
      // Verify password
      if($row['password'] == $pass){

         if($row['user_type'] == 'admin'){
            $_SESSION['admin_name'] = $row['name'];
            header('location: agent.php');
         }elseif($row['user_type'] == 'user'){
            $_SESSION['user_name'] = $row['name'];
            header('location: index.php');
         }else{
            $_SESSION['user_name'] = $row['name'];
            header('location: admin.php');
         }

      } else {
         $error[] = 'Incorrect password!';
      }
     
   }else{
      $error[] = 'User not found!';
   }
}
?>


<!DOCTYPE html>
<html lang="en">
<head>
   <meta charset="UTF-8">
   <meta http-equiv="X-UA-Compatible" content="IE=edge">
   <meta name="viewport" content="width=device-width, initial-scale=1.0">
   <title>login form</title>

   <!-- custom css file link  -->
   <link rel="stylesheet" href="css/user.css">

</head>
<body>
   
<div class="form-container">

   <form action="" method="post">
      <h3>login now</h3>
      <?php
      if(isset($error)){
         foreach($error as $error){
            echo '<span class="error-msg">'.$error.'</span>';
         };
      };
      ?>
      <input type="email" name="email" required placeholder="enter your email">
      <input type="password" name="password" required placeholder="enter your password">
      <input type="submit" name="submit" value="login now" class="form-btn">
      <select name="user_type">
         <option value="user">user</option>
         <option value="admin">admin</option>
         <option value="agent">agent</option>
      </select>
      <p>don't have an account? <a href="register.php">register now</a></p>
   </form>

</div>

</body>
</html>