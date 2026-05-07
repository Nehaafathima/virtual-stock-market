<?php
session_start();

if (!isset($_SESSION['user_id'])) {
    header("Location: login5.php");
    exit;
}

$userId = $_SESSION['user_id'];
$conn = new mysqli('localhost', 'root', '', 'stock_market_game');
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$sql = "SELECT s.symbol, s.name, s.current_price, w.date_added
        FROM watchlists w
        JOIN stocks s ON w.stock_id = s.stock_id
        WHERE w.user_id = ?
        ORDER BY w.date_added DESC";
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
<title>My Watchlist - StockView</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet" />
<style>
/* New Background Image */
body {
    /* PASTE YOUR NEW BACKGROUND IMAGE LINK HERE */
    background: linear-gradient(rgba(18, 24, 38, 0.8), rgba(18, 24, 38, 0.8)), 
    url("https://img.freepik.com/free-vector/gradient-stock-market-concept_23-2149166910.jpg?semt=ais_incoming&w=740&q=80") center/cover fixed; 
    color: #cad5e0;
    font-family: 'Inter', sans-serif;
    margin: 0;
    padding: 0; /* Changed to 0 to make positioning easier */
    display: flex; /* Added for centering */
    justify-content: center; /* Added for centering */
    align-items: center; /* Added for centering */
    min-height: 100vh; /* Added for centering */
    position: relative; /* Added for button positioning */
}
.container {
    max-width: 900px;
    margin: auto;
    background: #1e293b;
    border-radius: 12px;
    box-shadow: 0 0 30px rgba(0,0,0,0.7);
    padding: 32px; /* Adjusted padding to simplify */
    position: relative;
    width: 90%; /* Added for better mobile support */
}
h1 {
    color: #60a5faff;
    font-weight: 700;
    font-size: 2.2rem;
    margin-bottom: 24px;
    border-bottom: 3px solid #2563eb;
    padding-bottom: 10px;
    text-align: left;
}
/* Back button moved to top-left of the PAGE */
.back-button {
    position: fixed; /* Changed to fixed to stay in the viewport */
    top: 20px;
    left: 20px;
    /* Removed the previous container-relative positioning */
    background: #60a5faff;
    color: white;
    border: none;
    border-radius: 12px;
    padding: 0.4rem 0.9rem;
    font-weight: 600;
    cursor: pointer;
    font-size: 1rem;
    transition: background-color 0.3s ease;
    z-index: 1000; /* Ensure it stays on top */
}
.back-button:hover {
    background: #2563eb;
}
table {
    width: 100%;
    border-collapse: collapse;
    color: #cad5e0;
}
th, td {
    padding: 14px;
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
a {
    color: #60a5fa;
    text-decoration: none;
}
a:hover {
    text-decoration: underline;
}
@media (max-width: 600px) {
    body { 
        padding: 0;
        /* Adjusted min-height for mobile */
        min-height: 100vh;
        align-items: flex-start; /* Start content from the top on mobile */
    }
    .container { 
        padding: 12px; 
        margin-top: 70px; /* Push container down to clear the fixed button */
    }
    h1 { font-size: 1.4rem;}
    th, td { padding: 8px 4px; font-size: 0.96rem;}
    .back-button {
        top: 12px;
        left: 12px;
        padding: 0.3rem 0.7rem;
        font-size: 0.9rem;
    }
}
</style>
</head>
<body>
<button onclick="history.back()" class="back-button" aria-label="Go back">← Back</button>

<div class="container">
    <h1>My Watchlist</h1>
    <?php if ($result->num_rows === 0): ?>
      <p>No stocks bookmarked yet. Go to <a href="search3.php">Search</a> and bookmark your favorite stocks!</p>
    <?php else: ?>
      <table>
        <thead>
          <tr>
            <th>Symbol</th>
            <th>Company Name</th>
            <th>Current Price (₹)</th>
            <th>Date Added</th>
          </tr>
        </thead>
        <tbody>
          <?php while ($row = $result->fetch_assoc()): ?>
          <tr>
            <td><a href="search3.php?symbol=<?= htmlspecialchars($row['symbol']) ?>"><?= htmlspecialchars($row['symbol']) ?></a></td>
            <td><?= htmlspecialchars($row['name']) ?></td>
            <td><?= number_format($row['current_price'], 2) ?></td>
            <td><?= date('d M Y', strtotime($row['date_added'])) ?></td>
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
