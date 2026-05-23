<!DOCTYPE html>
<html>
<head>
    <title>Search Buses</title>
    <style>
        body{
            font-family: Arial;
            background: linear-gradient(to right, #6a11cb, #2575fc);
            color: white;
            text-align: center;
        }
        .box{
            margin: 80px auto;
            width: 400px;
            background: rgba(255,255,255,0.1);
            padding: 30px;
            border-radius: 15px;
            backdrop-filter: blur(5px);
        }
        input, button{
            width: 90%;
            padding: 12px;
            margin: 10px 0;
            border-radius: 8px;
            border: none;
            font-size: 16px;
        }
        button{
            background: #00ff99;
            font-weight: bold;
            cursor: pointer;
        }
    </style>
</head>
<body>

<div class="box">
    <h2>Search Bus</h2>

    <form action="result.php" method="POST">
        <input type="text" name="from_city" placeholder="From City" required>
        <input type="text" name="to_city" placeholder="To City" required>
        <input type="date" name="travel_date" required>
        <button type="submit">Search</button>
    </form>
</div>

</body>
</html>