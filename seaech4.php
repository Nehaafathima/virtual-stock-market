<?php
session_start();

// Load your stock data (change file name if needed)
require_once 'stocks2.php';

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
body { 
    font-family: 'Inter', sans-serif; 
    margin: 0; 
    background: #121826; /* dark navy background */
    color: #cad5e0; /* light grey text */
}
header { 
    background: #1e293b; /* dark blue */
    color: white; 
    padding: 1rem 2rem; 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
}
.search-bar { 
    display: flex; 
    width: 50%; 
    margin: 0 auto; 
}
.search-bar input { 
    flex: 1; 
    padding: 0.5rem 1rem; 
    border: none; 
    border-radius: 20px 0 0 20px; 
    background: #0f172a;
    color: #e0e7ff;
    border: 1px solid #334155;
}
.search-bar button { 
    padding: 0.5rem 1rem; 
    background: #ef4444; /* dark red */
    color: white; 
    border: none; 
    border-radius: 0 20px 20px 0; 
    cursor: pointer; 
    font-weight: 600;
    transition: background-color 0.3s;
}
.search-bar button:hover {
    background: #dc2626; /* brighter red */
}
nav { 
    display: flex; 
    align-items: center; 
    gap: 1.5rem; 
}
nav a { 
    color: white; 
    text-decoration: none; 
}
.user-profile { 
    position: relative; 
    display: flex; 
    align-items: center; 
    gap: 0.75rem; 
}
.user-greeting { 
    font-weight: 500; 
    color: white; 
}
.user-avatar { 
    width: 36px; 
    height: 36px; 
    border-radius: 50%; 
    background: #3b82f6; 
    color: white; 
    display: flex; 
    align-items: center; 
    justify-content: center; 
    font-weight: 600; 
    cursor: pointer; 
    transition: background 0.3s ease; 
}
.user-avatar:hover { 
    background: #2563eb; 
}
.dropdown-menu { 
    position: absolute; 
    right: 0; 
    top: 50px; 
    background: #111827; 
    border-radius: 8px; 
    box-shadow: 0 4px 6px rgba(0,0,0,0.8); 
    width: 200px; 
    padding: 0.5rem 0; 
    opacity: 0; 
    visibility: hidden; 
    transition: all 0.2s; 
    z-index: 100; 
}
.user-profile:hover .dropdown-menu { 
    opacity: 1; 
    visibility: visible; 
    top: 45px; 
}
.dropdown-menu a { 
    display: flex; 
    align-items: center; 
    padding: 0.75rem 1.25rem; 
    color: #e0e7ff; 
    text-decoration: none; 
    font-size: 0.9rem; 
}
.dropdown-menu a:hover { 
    background: #2563eb; 
}
.dropdown-menu i { 
    margin-right: 0.75rem; 
    width: 18px; 
    text-align: center; 
    color: #94a3b8; 
}
.container { 
    max-width: 1200px; 
    margin: 0 auto; 
    padding: 20px; 
}
.stock-card { 
    background: #1e293b; 
    border-radius: 12px; 
    padding: 25px; 
    box-shadow: 0 4px 12px rgba(0,0,0,0.7);
    margin-top: 30px;
    color: #cbd5e1;
}
.stock-header {
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
    margin-bottom: 20px;
}
.stock-title { 
    font-size: 24px; 
    font-weight: 600; 
    text-transform: uppercase; 
}
.stock-price { 
    font-size: 28px; 
    font-weight: 700; 
}
.stock-change { 
    font-size: 18px; 
    padding: 5px 12px; 
    border-radius: 6px; 
    margin-left: 10px; 
}
.positive { 
    background: #064e3b; 
    color: #10b981; 
}
.negative { 
    background: #7f1d1d; 
    color: #ef4444; 
}
.buy-sell-btns { 
    margin-top: 24px; 
    display: flex; 
    gap: 16px; 
}
.buy-btn {
    background: #10b981;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 12px 30px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
}
.sell-btn {
    background: #ef4444;
    color: #fff;
    border: none;
    border-radius: 6px;
    padding: 12px 30px;
    font-size: 1.1rem;
    font-weight: 600;
    cursor: pointer;
    display: flex;
    align-items: center;
    gap: 8px;
}

</style>
</head>
<body>

<header>
  <div><strong>StockView</strong></div>
  <form action="search3.php" method="GET" class="search-bar">
    <input type="text" name="symbol" placeholder="Search stocks..." value="<?= htmlspecialchars($symbol) ?>">
    <button type="submit">Search</button>
  </form>
  <nav>
    <a href="ds4.php">Home</a>
    <a href="orders.php">Orders</a>
    <a href="news.php">News</a>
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
        <!-- Buy and Sell buttons -->
        <div class="buy-sell-btns">
          <form action="markets.php" method="GET" style="display:inline;">
            <input type="hidden" name="action" value="buy">
            <input type="hidden" name="symbol" value="<?= htmlspecialchars($stock['symbol']) ?>">
            <button type="submit" class="buy-btn">
              <i class="fas fa-arrow-up"></i> Buy
            </button>
          </form>
          <form action="markets.php" method="GET" style="display:inline;">
            <input type="hidden" name="action" value="sell">
            <input type="hidden" name="symbol" value="<?= htmlspecialchars($stock['symbol']) ?>">
            <button type="submit" class="sell-btn">
              <i class="fas fa-arrow-down"></i> Sell
            </button>
        
          </form>
        </div>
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