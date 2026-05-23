<?php
include 'config.php';

// Get values from form
$bus_id = $_POST['bus_id'];
$passenger_name = $_POST['passenger_name'];
$age = $_POST['age'];
$phone = $_POST['phone'];
$seats = $_POST['seats'];
$payment_method = $_POST['payment_method'];

// Fetch bus price
$sql = "SELECT price FROM buses WHERE id = $bus_id";
$result = mysqli_query($conn, $sql);
$row = mysqli_fetch_assoc($result);

$price = $row['price'];
$total = $price * $seats;

// Insert booking
$insert = "INSERT INTO bookings 
(bus_id, passenger_name, age, phone, seats, payment_method, payment_status) 
VALUES 
('$bus_id', '$passenger_name', '$age', '$phone', '$seats', '$payment_method', 'Paid')";

if(mysqli_query($conn, $insert)){
    header("Location: paymentsuccess.php?amount=$total");
    exit();
} else {
    echo "Error: " . mysqli_error($conn);
}
?>