<?php
include "dbase_conn.php";
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <link rel="stylesheet" href="bootstrap-5.0.2-dist/css/bootstrap.min.css">
    <title>PHP CRUD App</title>
</head>
<body>
<nav class="navbar navbar-light justify-content-center fs-3 mb-5" style="background-color:#00ff5573;">
    PHP CRUD App
</nav>

<div class="container">
    <a href="add.php" class="btn btn-outline-dark">Add New</a> <br><br><br>
    <table class="table table-hover text-center">
        <thead class="table-dark">
            <tr>
                <th scope="col">ID</th>
                <th scope="col">First Name</th>
                <th scope="col">Last Name</th>
                <th scope="col">Email</th>
                <th scope="col">Gender</th>
                <th scope="col">Course</th>
                <th scope="col">Address</th>
            </tr>
        </thead>
        <tbody>
            <?php 
            $sql = "SELECT * FROM employee";
            $result = mysqli_query($conn, $sql);
            while ($row =mysqli_fetch_assoc($result)){
                ?>
                <tr>
                    <td><?php echo $row["id"]?></td>
                    <td><?php echo $row["first_name"]?></td>
                    <td><?php echo $row["last_name"]?></td>
                    <td><?php echo $row["email"]?></td>
                    <td><?php echo $row["gender"]?></td>
                    <td><?php echo $row["course"]?></td>
                    <td><?php echo $row["address"]?></td>
                    <td></td>
                </tr>
                <?php
            }
            ?>
        </tbody>
    </table>
</div>

<script src="bootstrap-5.0.2-dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>
