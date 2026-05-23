<?php
include 'config.php';

if (!isset($_GET['bus_id'])) {
    die("No bus selected!");
}

$bus_id = $_GET['bus_id'];
$result = $conn->query("SELECT * FROM buses WHERE id=$bus_id");

if ($result->num_rows == 0) {
    die("Bus not found!");
}

$bus = $result->fetch_assoc();
?>

<!DOCTYPE html>
<html>
<head>
    <title>Book Ticket</title>
    <style>
        body {
            background: #eef2f3;
            font-family: Arial;
        }
        .container {
            width: 450px;
            margin: 50px auto;
            background: white;
            padding: 25px;
            border-radius: 12px;
            box-shadow: 0 0 10px rgba(0,0,0,0.2);
        }
        input, select {
            width: 100%;
            padding: 10px;
            margin-top: 10px;
        }
        button {
            width: 100%;
            padding: 12px;
            margin-top: 15px;
            background: green;
            border: none;
            color: white;
            font-size: 18px;
            border-radius: 8px;
        }
    </style>
</head>
<body>

<div class="container">
    <h2>Booking for: <?= $bus['bus_name']; ?></h2>

    <form action="payment.php" method="POST">

        <input type="hidden" name="bus_id" value="<?= $bus['id']; ?>">
        <input type="hidden" name="price" value="<?= $bus['price']; ?>">

        <label>Customer Name</label>
        <input type="text" name="customer_name" required>

        <label>Age</label>
        <input type="number" name="age" required>

        <label>Contact Number</label>
        <input type="text" name="contact" required>

        <label>Number of Seats</label>
        <input type="number" name="seats" id="seats" required>

        <label>Total Price</label>
        <input type="text" id="total" disabled>

        <button type="submit">Proceed to Payment</button>
    </form>
</div>

<script>
    let price = <?= $bus['price']; ?>;
    let seatsInput = document.getElementById("seats");
    let totalInput = document.getElementById("total");

    seatsInput.addEventListener("input", function() {
        totalInput.value = seatsInput.value * price;
    });
</script>

</body>
</html>