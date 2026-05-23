<!DOCTYPE html>
<html>
<head>
<title>Payment Success</title>
<style>
body {
    background: #d4ffd4;
    font-family: Arial;
    text-align: center;
    padding-top: 50px;
}
.box {
    background: white;
    padding: 30px;
    width: 400px;
    margin: auto;
    border-radius: 12px;
    box-shadow: 0 0 15px rgba(0,0,0,0.3);
}
</style>
</head>
<body>

<div class="box">
    <h1>🎉 Payment Successful</h1>
    <p>Your total amount paid: <b>₹<?php echo $_GET['amount']; ?></b></p>
    <a href="index.php">Back to Home</a>
</div>

</body>
</html>