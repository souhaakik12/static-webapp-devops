<?php
include "connect.php"; // Include database connection

// Handle Create (Add New Car)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['add'])) {
    $info = $_POST['info'];
    $nbplace = $_POST['nbplace'];
    $heb = $_POST['heb'];
    $type = $_POST['type'];
    $disp = $_POST['disp'];

    $sql = "INSERT INTO car (info, nbplace, heb, type, disp) VALUES ('$info', '$nbplace', '$heb', '$type', '$disp')";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?msg=Car added successfully!");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Handle Update (Edit Existing Car)
if ($_SERVER['REQUEST_METHOD'] == 'POST' && isset($_POST['update'])) {
    $id = $_POST['id'];
    $info = $_POST['info'];
    $nbplace = $_POST['nbplace'];
    $heb = $_POST['heb'];
    $type = $_POST['type'];
    $disp = $_POST['disp'];

    $sql = "UPDATE car SET info='$info', nbplace='$nbplace', heb='$heb', type='$type', disp='$disp' WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?msg=Car updated successfully!");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Handle Delete
if (isset($_GET['delete'])) {
    $id = $_GET['delete'];
    $sql = "DELETE FROM car WHERE id=$id";
    if (mysqli_query($conn, $sql)) {
        header("Location: index.php?msg=Car deleted successfully!");
    } else {
        echo "Error: " . mysqli_error($conn);
    }
}

// Fetch all cars
$cars = mysqli_query($conn, "SELECT * FROM car");
?>

<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>CRUD Table</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.2.3/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
</head>

<body>
    <div class="container mt-4">
        <h1 class="text-center">Car Management</h1>

        <?php if (isset($_GET['msg'])) : ?>
            <div class="alert alert-success"><?php echo $_GET['msg']; ?></div>
        <?php endif; ?>

        <!-- Add New Car Form -->
        <h3>Add New Car</h3>
        <form method="POST" class="row g-3">
            <div class="col-md-2">
                <input type="text" name="info" placeholder="Info" class="form-control" required>
            </div>
            <div class="col-md-2">
                <input type="number" name="nbplace" placeholder="Seats" class="form-control" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="heb" placeholder="Heb" class="form-control" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="type" placeholder="Type" class="form-control" required>
            </div>
            <div class="col-md-2">
                <input type="text" name="disp" placeholder="Status" class="form-control" required>
            </div>
            <div class="col-md-2">
                <button type="submit" name="add" class="btn btn-success">Add Car</button>
            </div>
        </form>

        <!-- Cars Table -->
        <h3 class="mt-4">Cars List</h3>
        <table class="table table-hover text-center">
            <thead class="table-dark">
                <tr>
                    <th>ID</th>
                    <th>Info</th>
                    <th>Seats</th>
                    <th>Heb</th>
                    <th>Type</th>
                    <th>Status</th>
                    <th>Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php while ($row = mysqli_fetch_assoc($cars)) : ?>
                    <tr>
                        <td><?php echo $row['id']; ?></td>
                        <td><?php echo $row['info']; ?></td>
                        <td><?php echo $row['nbplace']; ?></td>
                        <td><?php echo $row['heb']; ?></td>
                        <td><?php echo $row['type']; ?></td>
                        <td><?php echo $row['disp']; ?></td>
                        <td>
                            <a href="index.php?edit=<?php echo $row['id']; ?>" class="btn btn-warning btn-sm">Edit</a>
                            <a href="index.php?delete=<?php echo $row['id']; ?>" class="btn btn-danger btn-sm" onclick="return confirm('Are you sure?');">Delete</a>
                        </td>
                    </tr>
                <?php endwhile; ?>
            </tbody>
        </table>

        <!-- Edit Car Form -->
        <?php if (isset($_GET['edit'])) : 
            $id = $_GET['edit'];
            $car = mysqli_fetch_assoc(mysqli_query($conn, "SELECT * FROM car WHERE id=$id"));
        ?>
            <h3>Edit Car</h3>
            <form method="POST" class="row g-3">
                <input type="hidden" name="id" value="<?php echo $car['id']; ?>">
                <div class="col-md-2">
                    <input type="text" name="info" value="<?php echo $car['info']; ?>" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <input type="number" name="nbplace" value="<?php echo $car['nbplace']; ?>" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <input type="text" name="heb" value="<?php echo $car['heb']; ?>" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <input type="text" name="type" value="<?php echo $car['type']; ?>" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <input type="text" name="disp" value="<?php echo $car['disp']; ?>" class="form-control" required>
                </div>
                <div class="col-md-2">
                    <button type="submit" name="update" class="btn btn-primary">Update Car</button>
                </div>
            </form>
        <?php endif; ?>
    </div>
</body>

</html>
