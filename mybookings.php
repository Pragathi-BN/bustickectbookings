<?php
include "db.php";

$buses = mysqli_query($conn, "SELECT * FROM buses");
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Bus</title>
    <link rel="stylesheet" href="style.css">
</head>

<body>

<div class="box">
    <h2>Bus Booking</h2>

    <form action="result.php" method="POST">

        <label>Your Name:</label>
        <input type="text" name="name" required>

        <label>Select Bus:</label>
        <select name="busid" required>
            <?php while($row = mysqli_fetch_assoc($buses)) { ?>
                <option value="<?= $row['id'] ?>">
                    <?= $row['bus_name'] ?> (Seats: <?= $row['available_seats'] ?>)
                </option>
            <?php } ?>
        </select>

        <label>No. of Seats:</label>
        <input type="number" name="seats" min="1" required>

        <button type="submit">Confirm Booking</button>

    </form>

</div>

</body>
</html>