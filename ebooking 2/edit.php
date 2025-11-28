<?php
include "connect.php";
$id = $_GET["id"];

if (isset($_POST["submit"])) {
    $Type = $_POST['Type'];
    $DateD = $_POST['DateD'];
    $DateF = $_POST['DateF'];
    $Destination = $_POST['Destination'];
    $Price = $_POST['Price'];
    $stat=$_POST['Situation'];

    // Debugging: Output values to check if they are received correctly
    echo "Type: $Type<br>";
    echo "DateD: $DateD<br>";
    echo "DateF: $DateF<br>";
    echo "Destination: $Destination<br>";
    echo "Price: $Price<br>";
    echo "Status: $Stat<br>";

    // Server-side validation for date fields
    if (!empty($DateD) && !empty($DateF) && strtotime($DateD) !== false && strtotime($DateF) !== false) {
        // Dates are not empty and are valid, proceed with the update
        $sql = "UPDATE `trips` SET `Type`='$Type', `DateD`='$DateD', `DateF`='$DateF', `Destination`='$Destination', `Price`='$Price',`Situation`='$Stat'WHERE id = $id";

        $result = mysqli_query($conn, $sql);

        if ($result) {
            header("Location: List.php?msg=Data updated successfully");
            exit();
        } else {
            echo "Failed: " . mysqli_error($conn);
        }
    } else {
        // Date fields are empty or invalid
        echo "Failed: Please provide valid dates.";
    }
}
?>



<!DOCTYPE html>
<html lang="en">

<head>
  <meta charset="UTF-8">
  <meta http-equiv="X-UA-Compatible" content="IE=edge">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">

  <!-- Bootstrap -->
  <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet" integrity="sha384-rbsA2VBKQhggwzxH7pPCaAqO46MgnOM80zW1RWuH61DGLwZJEdK2Kadq2F9CUG65" crossorigin="anonymous">

  <!-- Font Awesome -->
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css" integrity="sha512-iecdLmaskl7CVkqkXNQ/ZH/XLlvWZOJyj7Yy7tcenmpD1ypASozpmT/E0iPtmFIB46ZmdtAc9eNBvH0H/ZpiBw==" crossorigin="anonymous" referrerpolicy="no-referrer" />

</head>

<body>
  <div class="container">
    <div class="text-center mb-4">
      <h3>Edit User Information</h3>
      <p class="text-muted">Click update after changing any information</p>
    </div>

    <?php
    $sql = "SELECT * FROM `trips` WHERE id = $id LIMIT 1";
    $result = mysqli_query($conn, $sql);
    $row = mysqli_fetch_assoc($result);
    ?>

    <div class="container d-flex justify-content-center">
      <form action="List.php" method="post" style="width:50vw; min-width:300px;">
        <div class="col">
          <div class="col">
            <label class="form-label">Type:</label>
            <input type="text" class="form-control" name="Type" value="<?php echo $row['Type'] ?>">
          </div>

          <div class="col">
            <label class="form-label">DateD:</label>
            <input type="date" class="form-control" name="DateD" value="<?php echo $row['DateD'] ?>">
          </div>

          <div class="col">
            <label class="form-label">DateF:</label>
            <input type="date" class="form-control" name="DateF" value="<?php echo $row['DateF'] ?>">
          </div>

          <div class="col">
            <label class="form-label">Destination:</label>
            <input type="text" class="form-control" name="Destination" value="<?php echo $row['Destination'] ?>">
          </div>

          <div class="col">
            <label class="form-label">Price:</label>
            <input type="text" class="form-control" name="Price" value="<?php echo $row['Price'] ?>">
          </div>
          <div class="col">
            <label class="form-label">Status:</label>
            <input type="text" class="form-control" name="Status" value="<?php echo $row['Situation'] ?>">
          </div>
        </div>
        <div>
          <button type="submit" class="btn btn-success" name="submit">Update</button>
          <a href="trips.php" class="btn btn-danger">Cancel</a>
        </div>
      </form>
    </div>
  </div>

  <!-- Bootstrap -->
  <script src="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/js/bootstrap.bundle.min.js" integrity="sha384-kenU1KFdBIe4zVF0s0G1M5b4hcpxyD9F7jL+jjXkk+Q2h455rYXK/7HAuoJl+0I4" crossorigin="anonymous"></script>

</body>

</html>
