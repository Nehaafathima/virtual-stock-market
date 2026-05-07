<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login5.php");
    exit();
}

$userId = $_SESSION['user_id'];

// DB connection
$conn = new mysqli('localhost', 'root', '', 'stock_market');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch aggregate buy orders grouped by stock symbol
$sql = "
SELECT s.symbol, s.name AS company_name, p.quantity AS total_qty, p.average_purchase_price AS avg_price
FROM portfolios p
JOIN stocks s ON p.stock_id = s.stock_id
WHERE p.user_id = ?
ORDER BY s.name
";

$stmt = $conn->prepare($sql);
$stmt->bind_param("i", $userId);
$stmt->execute();
$result = $stmt->get_result();

$orders = [];
while ($row = $result->fetch_assoc()) {
    $orders[] = $row;
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title>My Orders - StockView</title>
<link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet" />
<style>
body {
            font-family: 'Inter', sans-serif;
            /* Using your requested background image and overlay */
            background: linear-gradient(rgba(18, 24, 38, 0.8), rgba(18, 24, 38, 0.8)), 
            url("https://img.freepik.com/free-vector/gradient-stock-market-concept_23-2149166910.jpg?semt=ais_incoming&w=740&q=80") center/cover fixed; 
            margin: 0;
            padding: 0; /* Removing fixed padding for better responsiveness */
            color: #cbd5e1;
            min-height: 100vh;
            display: flex;
            justify-content: center;
            align-items: center;
        }

        /* --- Back Button FIXED to Background Top Left --- */
        .back-button {
            position: fixed; /* Anchors it to the viewport/background */
            top: 20px;
            left: 20px;
            z-index: 1000;

            /* Styling from your original code, adjusted for button element */
            padding: 10px 20px;
            background-color: #3b82f6;
            color: white;
            font-weight: 700;
            border: none; /* Important for button element */
            border-radius: 10px;
            cursor: pointer;
            font-size: 1.1rem;
            transition: background-color 0.23s ease, transform 0.2s;
            box-shadow: 0 4px 10px rgba(0,0,0,0.5);
        }
        .back-button:hover {
            background-color: #2563eb;
            transform: scale(1.02);
        }
        /* (The .back-row style was removed as fixed positioning makes it obsolete) */


        .container {
            max-width: 900px;
            width: 90%;
            margin: 4rem auto; /* Added margin for non-full screen views */
            background: #1e293b;
            padding: 2rem;
            border-radius: 12px;
            box-shadow: 0 8px 24px rgba(0,0,0,0.7);
        }
        h1 {
            margin-top: 0;
            margin-bottom: 1.5rem;
            font-weight: 700;
            font-size: 2rem;
            color: #60a5fa;
            border-bottom: 2px solid #60a5fa;
            padding-bottom: 10px;
        }
        table {
            width: 100%;
            border-collapse: collapse;
            color: #cbd5e1;
            margin-top: 1.5rem;
        }
        thead tr {
            background-color: #283046;
        }
        table th,
        table td {
            padding: 12px 15px;
            border: 1px solid #334155;
            text-align: left;
        }
        table th {
            font-weight: 600;
            font-size: 1rem;
            color: #94a3b8;
        }
        tbody tr:nth-child(even) {
            background-color: #1a2536;
        }
        tbody tr:hover {
            background-color: #2c3a50;
        }

        button {
            padding: 8px 14px;
            margin-right: 8px;
            font-weight: 600;
            font-size: 0.95rem;
            border: none;
            border-radius: 6px;
            cursor: pointer;
            transition: background-color 0.3s ease, transform 0.2s;
        }
        button:active {
            transform: scale(0.98);
        }

        .buy-btn {
            background-color: #10b981;
            color: white;
        }
        .buy-btn:hover {
            background-color: #059669;
        }
        .sell-btn {
            background-color: #ef4444;
            color: white;
        }
        .sell-btn:hover {
            background-color: #b91c1c;
        }
        .no-orders {
            text-align: center;
            padding: 50px 10px;
            font-size: 1.2rem;
            color: #64748b;
        }

        @media (max-width: 600px) {
            .container {
                padding: 1rem;
                width: 95%;
                margin: 60px auto 20px auto;
            }
            h1 {
                font-size: 1.5rem;
            }
            table th,
            table td {
                padding: 8px 10px;
                font-size: 0.85rem;
            }
            .back-button {
                top: 10px;
                left: 10px;
                padding: 8px 16px;
                font-size: 1rem;
            }
        }
</style>
</head>
<body>
<div class="container">
  <h1>My Stock Orders</h1>
  <?php if (count($orders) === 0): ?>
    <div class="no-orders">No buy orders found. Start investing now!</div>
  <?php else: ?>
  <table>
    <thead>
      <tr>
        <th>Symbol</th>
        <th>Company</th>
        <th>Total Quantity</th>
        <th>Avg. Buy Price (₹)</th>
        <th>Actions</th>
      </tr>
    </thead>
    <tbody>
      <?php foreach ($orders as $order): ?>
      <tr>
        <td><?= htmlspecialchars($order['symbol']) ?></td>
        <td><?= htmlspecialchars($order['company_name']) ?></td>
        <td><?= number_format($order['total_qty'], 2) ?></td>
        <td>₹<?= number_format($order['avg_price'], 2) ?></td>
        <td>
          <form action="markets.php" method="GET" style="display:inline;">
            <input type="hidden" name="action" value="buy" />
            <input type="hidden" name="symbol" value="<?= htmlspecialchars($order['symbol']) ?>" />
            <button class="buy-btn" type="submit">Buy More</button>
          </form>
          <form action="markets.php" method="GET" style="display:inline;">
            <input type="hidden" name="action" value="sell" />
            <input type="hidden" name="symbol" value="<?= htmlspecialchars($order['symbol']) ?>" />
            <button class="sell-btn" type="submit">Sell</button>
          </form>
        </td>
      </tr>
      <?php endforeach; ?>
    </tbody>
  </table>
  <?php endif; ?>
  <div class="back-row">
    <a href="ds4.php" class="back-button">&#8592; Back</a>
  </div>
</div>
</body>
</html>