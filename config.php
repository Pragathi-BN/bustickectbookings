<?php
$host = "localhost";
$user = "root";
$pass = "";
$dbname = "mybus";

$conn = mysqli_connect("localhost", "root", "Pragathi@3426", "mybus");

if(!$conn){
    die("Database Connection Failed: " . mysqli_connect_error());
}
?>