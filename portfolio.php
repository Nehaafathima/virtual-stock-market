<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header('Location: login5.php');
    exit();
}

$user_id = $_SESSION['user_id'];

// DB connection
$conn = new mysqli('localhost', 'root', '', 'stock_market');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Fetch portfolio data with stock information for logged-in user
$stmt = $conn->prepare("SELECT p.*, s.symbol, s.name, s.current_price 
                        FROM portfolios p 
                        JOIN stocks s ON p.stock_id = s.stock_id 
                        WHERE p.user_id = ?");
$stmt->bind_param("i", $user_id);
$stmt->execute();
$result = $stmt->get_result();

$holdings = [];
$total_invested = 0;
$current_value = 0;

while ($row = $result->fetch_assoc()) {
    $invested = $row['quantity'] * $row['average_purchase_price'];
    $current = $row['quantity'] * $row['current_price'];
    $pnl = $current - $invested;
    $pnl_percentage = $invested != 0 ? ($pnl / $invested) * 100 : 0;

    $holdings[] = [
        'symbol' => $row['symbol'],
        'quantity' => $row['quantity'],
        'avg_price' => $row['average_purchase_price'],
        'ltp' => $row['current_price'],
        'invested_amount' => $invested,
        'current_value' => $current,
        'pnl' => $pnl,
        'pnl_percentage' => $pnl_percentage
    ];

    $total_invested += $invested;
    $current_value += $current;
}

$overall_pnl = $current_value - $total_invested;
$overall_pnl_percentage = $total_invested != 0 ? ($overall_pnl / $total_invested) * 100 : 0;

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8"/>
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Portfolio</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
<style>
body {
    font-family: 'Inter', sans-serif;
    margin: 0;
    padding: 0; /* Changed to 0 as button is fixed and content is centered */
    /* Updated: Added image, overlay, and 'fixed' scrolling */
    background: linear-gradient(rgba(18, 24, 38, 0.85), rgba(18, 24, 38, 0.85)), 
    url("https://img.freepik.com/free-vector/gradient-stock-market-concept_23-2149166910.jpg?semt=ais_incoming&w=740&q=80") center/cover fixed; 
    color: #cbd5e1; /* light grey */
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center; /* Center content vertically */
}
.container {
    max-width: 900px;
    width: 90%;
    margin: 4rem auto; /* Ensures space at the top for the fixed button */
    background-color: #1e293b; /* dark blue-gray */
    padding: 25px 30px;
    border-radius: 10px;
    box-shadow: 0 8px 24px rgba(0,0,0,0.7);
    position: relative;
}
h1 {
    color: #60a5fa; /* bright blue */
    border-bottom: 3px solid #2563eb;
    padding-bottom: 10px;
    margin-top: 0;
}
h2 {
    color: #94a3b8; /* light grey-blue */
    margin-top: 30px;
}
.summary {
    display: flex;
    justify-content: space-around;
    background-color: #0f172a;
    padding: 20px;
    border-radius: 10px;
    margin-bottom: 30px;
}
.summary-item {
    text-align: center;
    flex: 1;
    color: #cbd5e1;
}
.summary-label {
    font-weight: 700;
    color: #94a3b8;
    text-transform: uppercase;
    margin-bottom: 5px;
    font-size: 0.85rem;
}
.summary-value {
    font-size: 1.5rem;
    font-weight: 700;
}
.positive {
    color: #10b981; /* green */
}
.negative {
    color: #ef4444; /* red */
}
.holding {
    border: 1px solid #334155;
    border-radius: 10px;
    padding: 20px;
    margin-bottom: 20px;
    background-color: #0f172a;
    color: #cbd5e1;
    transition: box-shadow 0.2s;
}
.holding:hover {
    box-shadow: 0 0 15px rgba(96, 165, 250, 0.2);
}
.holding-header {
    display: flex;
    justify-content: space-between;
    align-items: center;
    margin-bottom: 15px;
    border-bottom: 1px dashed #334155;
    padding-bottom: 8px;
}
.holding-name {
    font-weight: 700;
    font-size: 1.3rem;
    color: #60a5fa;
}
.holding-pnl {
    font-weight: 700;
    font-size: 1.1rem;
}
.holding-pnl.positive {
    color: #10b981;
}
.holding-pnl.negative {
    color: #ef4444;
}
.holding-details {
    display: flex;
    justify-content: space-between;
    color: #94a3b8;
    font-size: 0.95rem;
    margin-bottom: 8px;
}
.holding-details div {
    flex: 1;
    padding-right: 10px;
}
.holding-details span {
    font-weight: 600;
}

/* --- Back Button FIXED to Background Top Left --- */
/* The element is moved outside the container in HTML */
.back-button {
    /* New Positioning: fixed to the viewport */
    position: fixed; 
    top: 20px;
    left: 20px;
    z-index: 1000;
    
    display: inline-block;
    padding: 10px 20px; /* Adjusted padding */
    background-color: #3b82f6;
    color: white;
    font-weight: 700;
    border-radius: 10px;
    text-decoration: none;
    transition: background-color 0.3s ease, transform 0.2s;
    box-shadow: 0 4px 10px rgba(0,0,0,0.5);
}
.back-button:hover {
    background-color: #2563eb;
    transform: translateY(-1px);
}
/* Removed .back-button-container style */


@media (max-width: 600px) {
    body {
        align-items: flex-start;
    }
    .container {
        padding: 15px;
        margin-top: 60px; /* Clear space for fixed button */
    }
    .summary {
        flex-direction: column;
    }
    .summary-item {
        border-bottom: 1px dashed #334155;
        padding: 10px 0;
    }
    .summary-item:last-child {
        border-bottom: none;
    }
    .holding-details {
        flex-direction: column;
    }
    .holding-details div {
        padding-right: 0;
        margin-bottom: 5px;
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

<a href="ds4.php" class="back-button">← Back</a>

<div class="container">
    <h1>My Portfolio</h1>

    <div class="summary">
        <div class="summary-item">
            <div class="summary-label">Invested Amount</div>
            <div class="summary-value">₹<?= number_format($total_invested, 2) ?></div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Current Value</div>
            <div class="summary-value">₹<?= number_format($current_value, 2) ?></div>
        </div>
        <div class="summary-item">
            <div class="summary-label">Overall P&L</div>
            <div class="summary-value <?= $overall_pnl >= 0 ? 'positive' : 'negative' ?>">
                ₹<?= ($overall_pnl >= 0 ? '+' : '') . number_format($overall_pnl, 2) ?><br>
                <?= ($overall_pnl_percentage >= 0 ? '+' : '') . number_format($overall_pnl_percentage, 2) ?>%
            </div>
        </div>
    </div>

    <?php if (empty($holdings)): ?>
        <p style="text-align: center; color: #94a3b8;">You currently have no stocks in your portfolio.</p>
    <?php else: ?>
        <?php foreach ($holdings as $holding): ?>
            <div class="holding">
                <div class="holding-header">
                    <div class="holding-name"><?= htmlspecialchars($holding['symbol']) ?></div>
                    <div class="holding-pnl <?= $holding['pnl'] >= 0 ? 'positive' : 'negative' ?>">
                        ₹<?= ($holding['pnl'] >= 0 ? '+' : '') . number_format($holding['pnl'], 2) ?>
                    </div>
                </div>
                <div class="holding-details">
                    <div>Qty: <span><?= number_format($holding['quantity'], 0) ?></span></div>
                    <div>Avg. Price: <span>₹<?= number_format($holding['avg_price'], 2) ?></span></div>
                    <div class="<?= $holding['pnl_percentage'] >= 0 ? 'positive' : 'negative' ?>">
                        Change: <span><?= ($holding['pnl_percentage'] >= 0 ? '+' : '') . number_format($holding['pnl_percentage'], 2) ?>%</span>
                    </div>
                </div>
                <div class="holding-details">
                    <div>Invested: <span>₹<?= number_format($holding['invested_amount'], 2) ?></span></div>
                    <div>
                        LTP: <span>₹<?= number_format($holding['ltp'], 2) ?></span>
                        <span class="<?= ($holding['ltp'] - $holding['avg_price']) >= 0 ? 'positive' : 'negative' ?>">
                            (<?= (($holding['ltp'] - $holding['avg_price']) >= 0 ? '+' : '') . number_format((($holding['ltp'] - $holding['avg_price']) / $holding['avg_price']) * 100, 2) ?>%)
                        </span>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    <?php endif; ?>
    
    </div>
</body>
</html>