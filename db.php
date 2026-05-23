<?php
$conn = mysqli_connect("localhost", "root", "Pragathi@3426", "mybus");

if(!$conn){
    die("Database Error: " . mysqli_connect_error());
}
?>