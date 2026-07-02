<?php
$host = "localhost";
$user = "root";
$password = "";
$database = "hostel_management";

$conn = mysqli_connect($host, $user, $password, $database);

if(!$conn){
    die("Database Connection Failed");
}
?>