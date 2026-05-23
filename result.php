<?php
include "config.php";

$from = $_POST['from_city'];
$to = $_POST['to_city'];
$date = $_POST['travel_date'];

$sql = "SELECT * FROM buses 
        WHERE from_city='$from' 
        AND to_city='$to' 
        AND travel_date='$date'";

$result = mysqli_query($conn, $sql);
?>

<!DOCTYPE html>
<html>
<head>
    <title>Available Buses</title>
    <style>
        body {
            font-family: Arial;
            background: #f4f4f9;
            padding: 20px;
        }
        .bus-card {
            background: white;
            padding: 15px;
            border-radius: 10px;
            margin-bottom: 20px;
            box-shadow: 0 4px 10px rgba(0,0,0,0.1);
        }
        h2 {
            color: #333;
        }
        .btn-book {
            display: inline-block;
            background: #007bff;
            color: white;
            padding: 10px 18px;
            margin-top: 10px;
            border-radius: 6px;
            text-decoration: none;
            font-weight: bold;
        }
        .btn-book:hover {
            background: #0056c1;
        }
    </style>
</head>
<body>

<h2>Available Buses</h2>

<?php
if (mysqli_num_rows($result) > 0) {
    while ($row = mysqli_fetch_assoc($result)) {

        echo "<div class='bus-card'>";
        echo "<b>Bus Name:</b> " . $row['bus_name'] . "<br>";
        echo "<b>Price:</b> ₹ " . $row['price'] . "<br>";
        echo "<b>Available Seats:</b> " . $row['available_seats'] . "<br><br>";

        // BOOK NOW button
        echo "<a class='btn-book' href='book.php?bus_id=" . $row['id'] . "'>BOOK NOW</a>";

        echo "</div>";
    }
} else {
    echo "<p>No buses found!</p>";
}
?>

</body>
</html>