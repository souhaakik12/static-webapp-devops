<?php
include 'connect.php';
$query ="SELECT * FROM agence";
$result= mysqli_query($conn, $query); 
?>

<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <title>Attendance Dashboard</title>
  <link rel="stylesheet" href="agent dashboard.css">
</head>
<body>
  <div class="container">
    <nav>
      <ul>
        <li><span class="nav-item">Welcome MyAdmin</span></li>
        <li><a href="#"><i class="fas fa-menorah"></i><span class="nav-item">Home</span></a></li>
        <li><a href="NA.php"><i class="fas fa-menorah"></i><span class="nav-item">Add New</span></a></li>
        <li><a href="" class="logout"><i class="fas fa-sign-out-alt"></i><span class="nav-item">Log out</span></a></li>
      </ul>
    </nav>

    <section class="main">
      <section class="attendance">
        <div class="attendance-list">
          <h1>Attendance List</h1>
          <table class="table">
            <thead>
              <tr>
                <th>ID</th>
                <th>Name</th>
                <th>Phone</th>
              </tr>
            </thead>
            <tbody>
              <?php
              while ($row = mysqli_fetch_assoc($result)) {
              ?>
              <tr>
                <td><?php echo $row['id']; ?></td>
                <td><?php echo $row['name']; ?></td>
                <td><?php echo $row['tlf']; ?></td>
              </tr>
              <?php
              }
              ?>
            </tbody>
          </table>
        </div>
      </section>
    </section>
  </div>
</body>
</html>
