<?php
include "dbase_conn.php";

if (isset($_POST["submit"])) {
    $first_name = $_POST['first_name'];
    $last_name = $_POST['last_name'];
    $email = $_POST['email'];
    $gender = isset($_POST['gender']) ? $_POST['gender'] : '';
    $course = $_POST['course'];
    $address = $_POST['address'];

    $sql = "INSERT INTO `employee` (`id`, `first_name`, `last_name`, `email`, `gender`, `course`, `address`) 
            VALUES (NULL, '$first_name', '$last_name', '$email', '$gender', '$course', '$address')";

    $result = mysqli_query($conn, $sql);

    if ($result) {
        header("Location: home.php?msg=New record created successfully");
        exit;
    } else {
        echo "Failed: " . mysqli_error($conn);
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>PHP and MYSQL App</title>
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
</head>
<body>
<nav class="navbar navbar-light justify-content-center fs-3 mb-5" style="background-color:#4682b4; color: white">PHP and MySQL App</nav>
<div class="container">
    <div class="text-center mb-4"> 
        <h3>Add Employee</h3>
        <p class="text-muted">Accomplish the form below</p>
    </div> 
    <div class="container d-flex justify-content-center"> 
        <form action="" method="post" style="width: 50vw; min-width: 300px;">
        <div class="row mb-3">
            <div class="col">
                <label class="form-label">First Name: </label>
                <input type="text" class="form-control" name="first_name" placeholder="Your First Name" required>
            </div>
            <div class="col">
                <label class="form-label">Last Name: </label>
                <input type="text" class="form-control" name="last_name" placeholder="Your Last Name" required> 
            </div>
        </div>

        <div class="mb-3">
            <label class="form-label">Email:</label>
            <input type="email" class="form-control" name="email" placeholder="Your Email" required> 
        </div>

        <div class="form-group mb-3">
            <label class="form-label">GENDER:</label> <br>
            <input type="radio" class="form-check-input" name="gender" id="male" value="Male" required>&nbsp;
            <label for="male" class="form-input-label">Male</label>&nbsp;

            <input type="radio" class="form-check-input" name="gender" id="female" value="Female" required>&nbsp;
            <label for="female" class="form-input-label">Female</label>
        </div>

        <div class="mb-3">
            <label class="form-label">Course:</label>
            <input type="text" class="form-control" name="course" placeholder="Your Course" required>
        </div>

        <div class="mb-3">
            <label class="form-label">Address:</label>
            <textarea class="form-control" name="address" rows="3" placeholder="Your Address" required></textarea>
        </div>

        <div style="display: flex; justify-content: center;">
            <button type="submit" class="btn btn-primary" name="submit">SAVE</button>&nbsp;
            <a href="home.php" class="btn btn-outline-warning">CANCEL</a>
        </div>
        </form>
    </div>
</div>
    
<script src="bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
