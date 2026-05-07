<?php
session_start();
$conn = new mysqli('localhost', 'root', '', 'stock_market_game');
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$sql = "SELECT symbol, name, current_price, day_high, day_low, volume, last_updated FROM stocks ORDER BY name ASC";
$result = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Stock Prices - Stock Market Game</title>
    <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
    <style>
        html, body {
            height: 100%;
            margin: 0;
            padding: 0;
        }
        body {
            background: #121826;
            color: #cad5e0;
            font-family: 'Inter', Arial, sans-serif;
            min-height: 100vh;
            height: 100vh;
            margin: 0;
            display: flex;
            justify-content: center;
            align-items: center;
            position: relative;
        }
        .container {
            max-width: 950px;
            width: 97vw;
            background: #1e293b;
            border-radius: 14px;
            box-shadow: 0 0 30px rgba(0,0,0,0.7);
            padding: 32px 32px;
            margin: 0;
        }
        h1 {
            color: #60a5fa;
            font-weight: 700;
            font-size: 2.2rem;
            margin-bottom: 24px;
            border-bottom: 3px solid #2563eb;
            padding-bottom: 10px;
            text-align: left;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            color: #cad5e0;
        }
        th, td {
            padding: 13px 14px;
            text-align: left;
            border-bottom: 1px solid #334155;
        }
        th {
            background: #283046;
            font-weight: 700;
        }
        tbody tr {
            background: #182433;
            transition: background-color 0.2s;
        }
        tbody tr:hover {
            background: #2563eb;
            color: #fff;
        }
        .rupee {
            font-weight: 700;
            color: #94f2c0;
            margin-right: 4px;
        }
        .back-button {
            position: fixed;
            top: 24px;
            left: 24px;
            z-index: 10;
            background: #ef4444;
            color: #fff;
            border: none;
            border-radius: 12px;
            padding: 0.45rem 1.1rem;
            font-weight: 600;
            font-size: 1rem;
            cursor: pointer;
            box-shadow: 0 2px 12px rgba(0,0,0,0.11);
            transition: background 0.18s;
            outline: none;
        }
        .back-button:hover {
            background: #dc2626;
        }
        @media (max-width: 600px) {
            .container { padding: 9px; width: 98vw; }
            h1 { font-size: 1.2rem; }
            th, td { padding: 7px 4px; font-size: 0.97rem;}
            .back-button { top: 10px; left: 10px; font-size: 0.94rem; padding: 0.33rem 0.72rem; }
        }
    </style>
</head>
<body>
    <button onclick="history.back()" class="back-button" aria-label="Go back">← Back</button>
    <div class="container">
        <h1>Stock Prices</h1>
        <?php if ($result->num_rows === 0): ?>
            <p>No stock data available.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Name</th>
                        <th>Symbol</th>
                        <th>Current Price</th>
                        <th>Day High</th>
                        <th>Day Low</th>
                        <th>Volume</th>
                        <th>Last Updated</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['symbol']) ?></td>
                        <td><span class="rupee">₹</span><?= number_format($row['current_price'], 2) ?></td>
                        <td><span class="rupee">₹</span><?= number_format($row['day_high'], 2) ?></td>
                        <td><span class="rupee">₹</span><?= number_format($row['day_low'], 2) ?></td>
                        <td><?= htmlspecialchars($row['volume']) ?></td>
                        <td><?= htmlspecialchars($row['last_updated']) ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
$conn->close();
?>