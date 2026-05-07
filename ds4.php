<?php
session_start();
// Set default stock symbol
$defaultSymbol = 'TSLA';

// Check if user is logged in
$isLoggedIn = isset($_SESSION['user_id']);
$username = isset($_SESSION['username']) ? $_SESSION['username'] : '';
$userInitial = $username ? strtoupper(substr($username, 0, 1)) : '';
?>
<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StockView - Market Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
  <style>
body { 
    margin: 0; 
    font-family: 'Inter', sans-serif; 
    background: #121826; /* deep dark navy background */
    color: #d1d5db; /* light gray text */
}
header { 
    background: #1e293b; /* darker navy */
    color: white; 
    padding: 1rem 2rem; 
    display: flex; 
    justify-content: space-between; 
    align-items: center; 
}
.search-bar { 
    display: flex; 
    width: 50%; 
    margin: 0 2rem; 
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
    font-weight: 600;
}
.hero { 
    background: linear-gradient(rgba(18, 24, 38, 0.8), rgba(18, 24, 38, 0.8)), 
    url('https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?ixlib=rb-4.0.3&ixid=M3wxMjA3fDB8MHxwaG90by1wYWdlfHx8fGVufDB8fHx8fA%3D%3D&auto=format&fit=crop&w=2070&q=80') center/cover; 
    padding: 8rem 2rem; 
    text-align: center; 
    color: white;
}
.hero h1 { 
    font-size: 3rem; 
    margin-bottom: 1rem; 
}
.hero p { 
    font-size: 1.25rem; 
    max-width: 800px; 
    margin: 0 auto 2rem; 
}
.hero-btn {
    background: #ef4444; /* dark red */
    color: white;
    padding: 0.75rem 2rem;
    border-radius: 30px;
    text-decoration: none;
    font-weight: 600;
    transition: all 0.3s;
    display: inline-block;
}
.hero-btn:hover {
    background: #dc2626;
    transform: translateY(-2px);
    box-shadow: 0 4px 8px rgba(0,0,0,0.5);
}
.ticker { 
    background: #1e293b; 
    padding: 1rem; 
    display: flex; 
    justify-content: space-around; 
    color: #e0e7ff;
    font-weight: 600;
}
.cards { 
    display: flex; 
    flex-wrap: wrap; 
    justify-content: center; 
    gap: 2rem; 
    padding: 2rem; 
}
.card { 
    background: #1e293b; 
    padding: 1.5rem; 
    border-radius: 12px; 
    box-shadow: 0 4px 6px rgba(0,0,0,0.7); 
    width: 300px; 
    color: #cbd5e1;
    cursor: pointer;
    transition: transform 0.3s;
}
.card:hover {
    transform: translateY(-6px);
    box-shadow: 0 12px 20px rgba(0,0,0,0.9);
}
.card h3 { 
    margin-top: 0; 
    margin-bottom: 1rem;
    color: #60a5fa;
}
.card p { 
    font-size: 0.95rem; 
    line-height: 1.4; 
}
.section-title { 
    text-align: center; 
    margin: 3rem 0 1.5rem; 
    font-size: 2rem; 
    color: #60a5fa;
}
.section-subtitle { 
    text-align: center; 
    color: #94a3b8; 
    max-width: 700px; 
    margin: 0 auto 3rem; 
}
footer { 
    background: #1e293b; 
    color: #94a3b8; 
    text-align: center; 
    padding: 2rem; 
    margin-top: 3rem; 
    font-size: 0.9rem;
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
    transition: all 0.2s;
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
    color: white;
}
.dropdown-menu i {
    margin-right: 0.75rem;
    width: 18px;
    text-align: center;
    color: #94a3b8;
}
.login-btn {
    background: #3b82f6;
    color: white;
    padding: 0.5rem 1rem;
    border-radius: 20px;
    text-decoration: none;
    font-weight: 500;
    transition: background 0.2s;
}
.login-btn:hover {
    background: #2563eb;
}
.features {
    display: flex;
    justify-content: center;
    flex-wrap: wrap;
    gap: 2rem;
    padding: 2rem;
    max-width: 1200px;
    margin: 0 auto;
}
.feature-card {
    background: #1e293b;
    border-radius: 12px;
    padding: 2rem;
    width: 350px;
    box-shadow: 0 4px 6px rgba(0,0,0,0.7);
    transition: transform 0.3s;
    color: #cbd5e1;
}
.feature-card:hover {
    transform: translateY(-5px);
    box-shadow: 0 12px 20px rgba(0,0,0,0.9);
}
.feature-icon {
    font-size: 2.5rem;
    color: #3b82f6;
    margin-bottom: 1rem;
}
.market-news {
    background: #1e293b;
    padding: 3rem 2rem;
    color: #cbd5e1;
}
.news-grid {
    display: grid;
    grid-template-columns: repeat(auto-fill, minmax(300px, 1fr));
    gap: 2rem;
    max-width: 1200px;
    margin: 0 auto;
}
.news-card {
    background: #1e293b;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0,0,0,0.7);
    color: #cbd5e1;
}
.news-image {
    height: 180px;
    background-size: cover;
    background-position: center;
}
.news-content {
    padding: 1.5rem;
}
.news-date {
    color: #94a3b8;
    font-size: 0.85rem;
    margin-bottom: 0.5rem;
}
.watchlist {
    max-width: 1200px;
    margin: 3rem auto;
    padding: 0 2rem;
}
.watchlist-table {
    width: 100%;
    border-collapse: collapse;
    background: #1e293b;
    border-radius: 8px;
    overflow: hidden;
    box-shadow: 0 4px 6px rgba(0,0,0,0.7);
    color: #cbd5e1;
}
.watchlist-table th, 
.watchlist-table td {
    padding: 1rem;
    text-align: left;
    border-bottom: 1px solid #334155;
}
.watchlist-table th {
    background: #283046;
    font-weight: 600;
}
.positive {
    color: #10b981;
}
.negative {
    color: #ef4444;
}

  </style>
</head>
<body>
  <!-- Header with Search Bar -->
  <header>
    <div><strong>StockView</strong></div>
    <form action="search3.php" method="GET" class="search-bar">
      <input type="text" name="symbol" placeholder="Search stocks..." value="<?= htmlspecialchars($_GET['symbol'] ?? '') ?>">
      <button type="submit">Search</button>
    </form>
    <nav>
      <a href="ds4.php">Home</a>
      <a href="orders.php">Orders</a>
      <a href="watchlists.php">Watchlist</a>
      <a href="news.php">News</a>
      <a href="portfolio.php">Portfolio</a>
      
 
        <div class="user-profile">
          <span class="user-greeting"><?= htmlspecialchars($username) ?></span>
          <div class="user-avatar"><?= $userInitial ?></div>
          <div class="dropdown-menu">
            <a href="profile.php"><i class="fas fa-user"></i> My Profile</a>
            <a href="settings.php"><i class="fas fa-cog"></i> Settings</a>
            <a href="stockhistory.php"><i class="fas fa-cog"></i> History</a>
            <a href="stockprice.php"><i class="fas fa-cog"></i> Price</a>
            <a href="support.php"><i class= "fas fa-cog"></i> Customer support</a>
            <a href="logout.php"><i class="fas fa-sign-out-alt"></i> Logout</a>
          </div>
        </div>

    </nav>
  </header>

  <!-- Hero Section with Trading Background -->
  <section class="hero">
    <h1>Smart Investing Starts Here</h1>
    <p>Access real-time market data, advanced charting tools, and personalized insights to make informed investment decisions.</p>
    
  </section>

  <!-- Market Ticker -->
  <section class="ticker">
    <span>📈 S&P 500: 5,240.12 (+0.5%)</span>
    <span>📉 NASDAQ: 14,245.82 (-0.2%)</span>
    <span>📊 DOW: 33,872.35 (+0.3%)</span>
    <span>💰 BTC: $42,350.75 (+3.2%)</span>
    <span>🌍 FTSE 100: 7,542.30 (+0.8%)</span>
  </section>

  <!-- Market Highlights -->
<section>
  <h2 class="section-title">Market Highlights (India)</h2>
  <p class="section-subtitle">Top movers and most active stocks in rupees</p>
  <div class="cards">
    <div class="card" onclick="requireLogin()">
      <h3>Top Gainers 📈</h3>
      <p>
        Tata Consumer Products (TATACONSUM): ₹1123.40 (+2.87%)<br>
        Bharat Electronics (BEL): ₹409.45 (+1.63%)<br>
        UltraTech Cement (ULTRACEMCO): ₹12,721 (+1.14%)
      </p>
    </div>
    <div class="card" onclick="requireLogin()">
      <h3>Top Losers 📉</h3>
      <p>
        Shriram Finance (SHRIRAMFIN): ₹617.20 (-6.65%)<br>
        Asian Paints (ASIANPAINT): ₹2,480.50 (-21.80)<br>
        Nestle India (NESTLEIND): ₹1,203.45 (-8.45)
      </p>
    </div>
    <div class="card" onclick="requireLogin()">
      <h3>Most Active 📊</h3>
      <p>
        Tata Steel (TATASTEEL): ₹172.02 (2.79M)<br>
        HDFC Bank (HDFCBANK): ₹966.85 (2.8M)<br>
        Bharat Electronics (BEL): ₹402.90 (4.45M)
      </p>
    </div>
    <div class="card" onclick="requireLogin()">
      <h3>Commodities 🛢️</h3>
      <p>
        Gold: ₹59,500/10g (+0.8%)<br>
        Oil: ₹6,350/barrel (-1.2%)<br>
        Silver: ₹74,500/kg (+0.5%)
      </p>
    </div>
  </div>
</section>


  <!-- Features Section -->
  <section>
    <h2 class="section-title">Why Choose StockView?</h2>
    <p class="section-subtitle">Powerful tools to help you succeed in the markets</p>
    <div class="features">
      <div class="feature-card">
        <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
        <h3>Advanced Charting</h3>
        <p>Interactive charts with technical indicators, drawing tools, and multiple timeframes to analyze market trends.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon"><i class="fas fa-bell"></i></div>
        <h3>Real-time Alerts</h3>
        <p>Set custom price alerts and never miss important market movements for your watched stocks.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon"><i class="fas fa-newspaper"></i></div>
        <h3>Curated News</h3>
        <p>Stay informed with financial news aggregated from top sources and tailored to your portfolio.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon"><i class="fas fa-chart-pie"></i></div>
        <h3>Portfolio Analytics</h3>
        <p>Detailed performance metrics, diversification analysis, and risk assessment for your investments.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon"><i class="fas fa-lightbulb"></i></div>
        <h3>AI Insights</h3>
        <p>Get AI-powered stock analysis, sentiment indicators, and predictive analytics.</p>
      </div>
      <div class="feature-card">
        <div class="feature-icon"><i class="fas fa-mobile-alt"></i></div>
        <h3>Mobile Friendly</h3>
        <p>Access your portfolio and market data anywhere with our responsive mobile interface.</p>
      </div>
    </div>
  </section>


  <!-- Market News Section -->
<section class="marketnews">
  <h2 class="section-title">Popular Stocks</h2>
  <p class="section-subtitle">Track these high-interest stocks in your watchlist</p>
  <div class="watchlist-table-wrapper">
    <table class="watchlist-table">
      <thead>
        <tr>
          <th>Symbol</th>
          <th>Company</th>
          <th>Price (₹)</th>
          <th>Change (₹)</th>
          <th>% Change</th>
          <th>Volume</th>
        </tr>
      </thead>
      <tbody>
        <tr>
          <td>RELIANCE</td>
          <td>Reliance Industries</td>
          <td>₹2,560.85</td>
          <td class="positive">+35.75</td>
          <td class="positive">+1.42%</td>
          <td>3.4M</td>
        </tr>
        <tr>
          <td>HDFCBANK</td>
          <td>HDFC Bank</td>
          <td>₹1,590.20</td>
          <td class="negative">-12.40</td>
          <td class="negative">-0.77%</td>
          <td>2.1M</td>
        </tr>
        <tr>
          <td>TCS</td>
          <td>Tata Consultancy</td>
          <td>₹3,870.55</td>
          <td class="positive">+42.10</td>
          <td class="positive">+1.10%</td>
          <td>1.7M</td>
        </tr>
        <tr>
          <td>INFY</td>
          <td>Infosys Ltd.</td>
          <td>₹1,525.70</td>
          <td class="positive">+15.80</td>
          <td class="positive">+1.05%</td>
          <td>2.8M</td>
        </tr>
        <tr>
          <td>SBIN</td>
          <td>State Bank of India</td>
          <td>₹625.35</td>
          <td class="negative">-4.60</td>
          <td class="negative">-0.73%</td>
          <td>4.5M</td>
        </tr>
      </tbody>
    </table>
  </div>
</section>

  <!-- Footer -->
  <footer>
    <div style="display: flex; justify-content: center; gap: 2rem; margin-bottom: 1.5rem;">
      <a href="#" style="color:#9ca3af; text-decoration: none;"><i class="fab fa-twitter"></i></a>
      <a href="#" style="color:#9ca3af; text-decoration: none;"><i class="fab fa-linkedin"></i></a>
      <a href="#" style="color:#9ca3af; text-decoration: none;"><i class="fab fa-facebook"></i></a>
      <a href="#" style="color:#9ca3af; text-decoration: none;"><i class="fab fa-instagram"></i></a>
    </div>
    <p>&copy; 2025 StockView. All rights reserved.</p>
    <p>
      <a href="#" style="color:#9ca3af; text-decoration: none; margin: 0 0.5rem;">About</a> | 
      <a href="#" style="color:#9ca3af; text-decoration: none; margin: 0 0.5rem;">Privacy</a> | 
      <a href="#" style="color:#9ca3af; text-decoration: none; margin: 0 0.5rem;">Terms</a> | 
      <a href="#" style="color:#9ca3af; text-decoration: none; margin: 0 0.5rem;">Contact</a> | 
    </p>
    <p style="margin-top: 1rem; font-size: 0.8rem; color: #9ca3af;">
      StockView is for educational purposes only. Not investment advice.
    </p>
  </footer>
</body>
</html>