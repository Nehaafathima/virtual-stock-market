<?php
session_start();

// Load your stock data (change file name if needed)
require_once 'stocks2.php'; // or 'stocks2.php'

// Get stock symbol from search
$symbol = strtoupper(trim($_GET['symbol'] ?? ''));

// Logged-in user variables
$isLoggedIn  = isset($_SESSION['user_id']);
$username    = isset($_SESSION['username']) ? $_SESSION['username'] : '';
$userInitial = $username ? strtoupper(substr($username, 0, 1)) : '';

// Find stock function
function getStockBySymbol($stocks, $symbol) {
    foreach ($stocks as $stock) {
        if ($stock['symbol'] === $symbol) {
            return $stock;
        }
    }
    return null;
}

$stock = $symbol ? getStockBySymbol($stocks, $symbol) : null;

// Generate last 15 days labels
$labels = [];
for ($i = 14; $i >= 0; $i--) {
    $labels[] = date('M d', strtotime("-$i days"));
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title><?= htmlspecialchars($symbol ?: 'Stock Search') ?> - StockView</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@300;400;600&display=swap" rel="stylesheet" />
<link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
<script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
<style>
body { font-family: 'Inter', sans-serif; margin: 0; background: #f8fafc; color: #1e293b; }
header { background: #1f2937; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; align-items: center; }
.search-bar { display: flex; width: 50%; margin: 0 auto; }
.search-bar input { flex: 1; padding: 0.5rem 1rem; border: none; border-radius: 20px 0 0 20px; }
.search-bar button { padding: 0.5rem 1rem; background: #3b82f6; color: white; border: none; border-radius: 0 20px 20px 0; cursor: pointer; }
nav { display: flex; align-items: center; gap: 1.5rem; }
nav a { color: white; text-decoration: none; }
.user-profile { position: relative; display: flex; align-items: center; gap: 0.75rem; }
.user-greeting { font-weight: 500; }
.user-avatar { width: 36px; height: 36px; border-radius: 50%; background: #3b82f6; display: flex; align-items: center; justify-content: center; color: white; font-weight: 600; cursor: pointer; }
.dropdown-menu { position: absolute; right: 0; top: 50px; background: white; border-radius: 8px; box-shadow: 0 4px 6px rgba(0,0,0,0.1); width: 200px; padding: 0.5rem 0; opacity: 0; visibility: hidden; transition: all 0.2s; z-index: 100; }
.user-profile:hover .dropdown-menu { opacity: 1; visibility: visible; top: 45px; }
.dropdown-menu a { display: flex; align-items: center; padding: 0.75rem 1.25rem; color: #111827; text-decoration: none; font-size: 0.9rem; }
.dropdown-menu a:hover { background: #f3f4f6; }
.dropdown-menu i { margin-right: 0.75rem; width: 18px; text-align: center; color: #6b7280; }
.search-header { background: white; padding: 15px 0; box-shadow: 0 2px 4px rgba(0,0,0,0.05); position: sticky; top: 0; z-index: 10; }
.container { max-width: 1200px; margin: 0 auto; padding: 20px; }
.stock-card { background: white; border-radius: 12px; padding: 25px; box-shadow: 0 4px 6px rgba(0,0,0,0.05); margin-top: 30px;}
.stock-header { display: flex; justify-content: space-between; align-items: center; margin-bottom: 20px; }
.stock-title { font-size: 24px; font-weight: 600; text-transform: uppercase; }
.stock-price { font-size: 28px; font-weight: 700; }
.stock-change { font-size: 18px; padding: 5px 12px; border-radius: 6px; margin-left: 10px; }
.positive { background: #ecfdf5; color: #10b981; }
.negative { background: #fef2f2; color: #ef4444; }
</style>
</head>
<body>

<header>
  <div><strong>StockView</strong></div>
  <form action="search2.php" method="GET" class="search-bar">
    <input type="text" name="symbol" placeholder="Search stocks..." value="<?= htmlspecialchars($symbol) ?>">
    <button type="submit">Search</button>
  </form>
  <nav>
    <a href="ds4.php">Home</a>
    <a href="#">Markets</a>
    <a href="#">News</a>
    <a href="portfolio.php">Portfolio</a>
    <?php if ($isLoggedIn): ?>
      <div class="user-profile">
        <span class="user-greeting"><?= htmlspecialchars($username) ?></span>
        <div class="user-avatar"><?= $userInitial ?></div>
        <div class="dropdown-menu">
          <a href="profile.php"><i class="fas fa-user"></i> My Profile</a>
          <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
          <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
        </div>
      </div>
    <?php else: ?>
      <a href="login5.php" class="login-btn">Login</a>
    <?php endif; ?>
  </nav>
</header>

<div class="container">
<?php if ($stock): ?>
    <?php
    $prices = $stock['prices'];
    $today = end($prices);
    $yesterday = $prices[count($prices)-2];
    $change = $today - $yesterday;
    $percentChange = ($yesterday != 0) ? ($change / $yesterday) * 100 : 0;
    ?>
    <div class="stock-card">
        <div class="stock-header">
            <div class="stock-title"><?= htmlspecialchars($stock['company_name']) ?> (<?= htmlspecialchars($stock['symbol']) ?>)</div>
            <div>
                <span class="stock-price">₹<?= number_format($today, 2) ?></span>
                <span class="stock-change <?= $change >= 0 ? 'positive' : 'negative' ?>">
                    <?= $change >= 0 ? '+' : '' ?><?= number_format($change, 2) ?>
                    (<?= $percentChange >= 0 ? '+' : '' ?><?= number_format($percentChange, 2) ?>%)
                </span>
            </div>
        </div>
        <canvas id="stockChart" height="200"></canvas>
    </div>
    <script>
    const ctx = document.getElementById('stockChart').getContext('2d');
    new Chart(ctx, {
        type: 'line',
        data: {
            labels: <?= json_encode($labels) ?>,
            datasets: [{
                label: 'Price (₹)',
                data: <?= json_encode($prices) ?>,
                borderColor: '#2563eb',
                backgroundColor: 'rgba(37, 99, 235, 0.1)',
                tension: 0.1,
                fill: true
            }]
        },
        options: {
            responsive: true,
            plugins: { legend: { display: false } }
        }
    });
    </script>
<?php elseif ($symbol): ?>
    <div class="stock-card">
        <p>No dummy stock found for "<strong><?= htmlspecialchars($symbol) ?></strong>".</p>
    </div>
<?php else: ?>
    <div class="stock-card">
        <p>Enter a symbol above to search for a stock.</p>
    </div>
<?php endif; ?>
</div>

</body>
</html>