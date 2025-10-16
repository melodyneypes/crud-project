<?php
$servername = "localhost";
$username = "root";
$password = "";
$dbname= "crud_lab_jam";
$conn = mysqli_connect($servername, $username, $password, $dbname);
if(!$conn){
    die("Connection failed".mysqli_connect_error());
}
    echo "Connected successfully";
?>