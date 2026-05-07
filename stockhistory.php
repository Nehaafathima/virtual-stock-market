<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login.php");
    exit;
}
$conn = new mysqli('localhost', 'root', '', 'stock_market_game');
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}
$userId = $_SESSION['user_id'];

$sql = "SELECT t.transaction_type, t.quantity, t.price_per_share, t.total_amount, t.transaction_date,
               s.symbol, s.name
        FROM transactions t
        JOIN stocks s ON t.stock_id = s.stock_id
        WHERE t.user_id = ?
        ORDER BY t.transaction_date DESC";
$stmt = $conn->prepare($sql);
$stmt->bind_param('i', $userId);
$stmt->execute();
$result = $stmt->get_result();
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Stock History - Stock Market Game</title>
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
        max-width: 900px;
        width: 94vw;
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
        padding: 14px 14px;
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
    .buy { color: #22c55e; font-weight: 600; }
    .sell { color: #ef4444; font-weight: 600; }
    .back-button {
        position: fixed;
        top: 24px;
        left: 24px;
        z-index: 10;
        background: #4982ecff;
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
        .container { padding: 10px; width: 98vw; }
        h1 { font-size: 1.2rem; }
        th, td { padding: 8px 4px; font-size: 0.97rem; }
        .back-button { top: 10px; left: 10px; font-size: 0.95rem; padding: 0.34rem 0.75rem; }
    }
</style>

</head>
<body>
    <button onclick="history.back()" class="back-button" aria-label="Go back">← Back</button>
    <div class="container">
        <h1>Your Stock Trade History</h1>
        <?php if ($result->num_rows === 0): ?>
            <p>No trades made yet.</p>
        <?php else: ?>
            <table>
                <thead>
                    <tr>
                        <th>Type</th>
                        <th>Stock</th>
                        <th>Symbol</th>
                        <th>Quantity</th>
                        <th>Price per Share (₹)</th>
                        <th>Total Amount (₹)</th>
                        <th>Date & Time</th>
                    </tr>
                </thead>
                <tbody>
                <?php while ($row = $result->fetch_assoc()): ?>
                    <tr>
                        <td class="<?= strtolower(htmlspecialchars($row['transaction_type'])) ?>">
                            <?= ucfirst(htmlspecialchars($row['transaction_type'])) ?>
                        </td>
                        <td><?= htmlspecialchars($row['name']) ?></td>
                        <td><?= htmlspecialchars($row['symbol']) ?></td>
                        <td><?= htmlspecialchars($row['quantity']) ?></td>
                        <td><?= number_format($row['price_per_share'], 2) ?></td>
                        <td><?= number_format($row['total_amount'], 2) ?></td>
                        <td><?= date('d M Y, H:i', strtotime($row['transaction_date'])) ?></td>
                    </tr>
                <?php endwhile; ?>
                </tbody>
            </table>
        <?php endif; ?>
    </div>
</body>
</html>
<?php
$stmt->close();
$conn->close();
?>