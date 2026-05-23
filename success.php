<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <title>Booking Successful</title>

    <style>
        body {
            font-family: Arial, sans-serif;
            background: linear-gradient(135deg, #7be495, #72c6ef);
            height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
            margin: 0;
        }

        .card {
            background: white;
            width: 420px;
            padding: 35px;
            border-radius: 18px;
            text-align: center;
            box-shadow: 0 10px 25px rgba(0,0,0,0.2);
            animation: pop 0.5s ease-in-out;
        }

        @keyframes pop {
            from { transform: scale(0.8); opacity: 0; }
            to { transform: scale(1); opacity: 1; }
        }

        .tick {
            font-size: 70px;
            color: #28a745;
        }

        a {
            display: inline-block;
            margin-top: 25px;
            padding: 12px 25px;
            background: #28a745;
            color: white;
            border-radius: 8px;
            text-decoration: none;
            font-size: 17px;
            transition: 0.2s;
        }

        a:hover {
            background: #1e7e34;
        }
    </style>
</head>

<body>

    <div class="card">
        <div class="tick">✔</div>
        <h1>Booking Confirmed!</h1>
        <p>Your bus ticket has been successfully booked.</p>

        <a href="search.php">Back to Search</a>
    </div>

</body>
</html>
