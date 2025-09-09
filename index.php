<?php
$converted_amount = "";
$exchange_rate = 300; // Example: 1 USD = 300 LKR

if (isset($_POST['convert'])) {
    $from = strtoupper($_POST['from']);
    $to = strtoupper($_POST['to']);
    $amount = $_POST['amount'];

    if ($from == "USD" && $to == "LKR") {
        $converted_amount = $amount * $exchange_rate . " LKR";
    } elseif ($from == "LKR" && $to == "USD") {
        $converted_amount = $amount / $exchange_rate . " USD";
    } else {
        $converted_amount = "Conversion not supported!";
    }
}
?>

<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Currency Converter</title>
    <style>
        body {
            font-family: Arial, sans-serif;
            background: #fff;
            display: flex;
            justify-content: center;
            align-items: center;
            height: 100vh;
        }

        .converter-box {
            text-align: center;
            border: 1px solid #ddd;
            padding: 25px;
            border-radius: 10px;
            background: #fff;
            box-shadow: 0px 4px 10px rgba(0,0,0,0.1);
            width: 350px;
        }

        h2 {
            margin-bottom: 10px;
            color: #333;
        }

        .rate {
            color: green;
            font-weight: bold;
            margin-bottom: 20px;
        }

        input[type="text"], input[type="number"] {
            width: 90%;
            padding: 10px;
            margin: 8px 0;
            border: 1px solid #ccc;
            border-radius: 5px;
        }

        button {
            background: #006400;
            color: white;
            padding: 10px 20px;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            font-size: 16px;
        }

        button:hover {
            background: #008000;
        }

        .result {
            margin-top: 15px;
            font-size: 18px;
            color: #333;
        }
    </style>
</head>
<body>
    <div class="converter-box">
        <h2>Currency converter 💲</h2>
        <p class="rate">1 USD = <?= $exchange_rate ?> LKR</p>

        <form method="post">
            <input type="text" name="from" placeholder="From" required>
            <input type="text" name="to" placeholder="To" required>
            <input type="number" name="amount" placeholder="Amount" required>
            <br>
            <button type="submit" name="convert">Convert 💲</button>
        </form>

        <?php if ($converted_amount != ""): ?>
            <div class="result">
                <strong>Result:</strong> <?= $converted_amount ?>
            </div>
        <?php endif; ?>
    </div>
</body>
</html>
