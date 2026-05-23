<!DOCTYPE html>
<html>
<head>
    <title>Confirm Booking</title>
    <style>
        body {
            font-family: Arial;
            background: #dbeafe;
            margin: 0;
            padding: 0;
        }

        .box {
            max-width: 500px;
            margin: 60px auto;
            background: white;
            padding: 30px;
            border-radius: 15px;
            box-shadow: 0 10px 20px rgba(0,0,0,0.15);
        }

        h2 {
            text-align: center;
            color: #2563eb;
        }

        .detail {
            background: #f3f4f6;
            padding: 10px 15px;
            border-radius: 8px;
            margin: 10px 0;
        }

        button {
            width: 100%;
            padding: 12px;
            background: #2563eb;
            color: white;
            border: none;
            font-size: 18px;
            border-radius: 8px;
            margin-top: 20px;
            cursor: pointer;
        }

        button:hover {
            background: #1e3a8a;
        }
    </style>
</head>

<body>

<div class="box">
    <h2>Confirm Your Booking</h2>

    <div class="detail">Bus: <?= $_POST['bus_name'] ?></div>
    <div class="detail">From: <?= $_POST['from'] ?></div>
    <div class="detail">To: <?= $_POST['to'] ?></div>
    <div class="detail">Date: <?= $_POST['date'] ?></div>

    <form action="success.php" method="POST">
        <input type="hidden" name="bus_name" value="<?= $_POST['bus_name'] ?>">
        <input type="hidden" name="from" value="<?= $_POST['from'] ?>">
        <input type="hidden" name="to" value="<?= $_POST['to'] ?>">
        <input type="hidden" name="date" value="<?= $_POST['date'] ?>">

        <button type="submit">Confirm Booking</button>
    </form>
</div>

</body>
</html>