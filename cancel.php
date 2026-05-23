<?php
$connect = mysqli_connect("localhost", "root", "", "mybus");

if (!$connect) {
    die("Database Connection Failed!");
}

$id = $_GET['id'];

// Get booking details (bus_id + seats)
$get = mysqli_query($connect, "SELECT * FROM bookings WHERE id = $id");
$data = mysqli_fetch_assoc($get);

$bus_id = $data['bus_id'];
$seats = $data['seats'];

// Delete the booking
mysqli_query($connect, "DELETE FROM bookings WHERE id = $id");

// Add back the seats to bus table
mysqli_query($connect, "UPDATE buses SET seats = seats + $seats WHERE id = $bus_id");

?>

<!DOCTYPE html>
<html>
<head>
    <title>Booking Cancelled</title>
    <style>
        body {
            background: #f1f5f9;
            font-family: Arial;
            text-align: center;
            padding-top: 80px;
        }
        .box {
            background: #ffffff;
            width: 350px;
            margin: auto;
            padding: 25px;
            border-radius: 15px;
            box-shadow: 0 0 15px rgba(0,0,0,0.2);
        }
        h2 {
            color: red;
            margin-bottom: 20px;
        }
        a {
            background: #007bff;
            color: white;
            padding: 10px 16px;
            border-radius: 6px;
            text-decoration: none;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>❌ Booking Cancelled</h2>
    <p>Your booking has been successfully removed.</p>

    <a href="mybookings.php">Back to My Bookings</a>
</div>

</body>
</html>