<?php
session_start();
$defaultSymbol = 'TSLA';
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
    :root {
      --bg-dark: #121826;
      --bg-blue: #1e293b;
      --accent-blue: #60a5fa;
      --accent-red: #ef4444;
      --accent-green: #10b981;
      --accent-light: #cbd5e1;
      --bg-card: #283046;
    }
    html, body { height: 100%; margin: 0; padding: 0; }
    body {
      font-family: 'Inter', sans-serif;
      background: var(--bg-dark);
      color: var(--accent-light);
      min-height: 100vh;
      height: 100vh;
      margin: 0;
    }
    header {
      background: var(--bg-blue);
      color: white;
      padding: 1rem 2rem;
      display: flex;
      justify-content: space-between;
      align-items: center;
    }
    .search-bar {
      display: flex; width: 50%; margin: 0 2rem;
    }
    .search-bar input {
      flex: 1; padding: 0.5rem 1rem; border: none;
      border-radius: 20px 0 0 20px; background: #0f172a;
      color: #e0e7ff; border: 1px solid #334155;
    }
    .search-bar button {
      padding: 0.5rem 1rem; background: var(--accent-red);
      color: white; border: none;
      border-radius: 0 20px 20px 0; cursor: pointer; font-weight: 600;
      transition: background-color 0.3s;
    }
    .search-bar button:hover { background: #b91c1c; }
    nav { display: flex; align-items: center; gap: 1.5rem; }
    nav a { color: white; text-decoration: none; cursor: pointer; }
    .user-profile { position: relative; display: flex; align-items: center; gap: 0.75rem; }
    .user-greeting { font-weight: 500; color: white; }
    .user-avatar {
      width: 36px; height: 36px; border-radius: 50%;
      background: #3b82f6; color: white; display: flex; align-items: center; justify-content: center;
      font-weight: 600; cursor: pointer; transition: background 0.2s;
    }
    .user-avatar:hover { background: #2563eb; }
    .dropdown-menu {
      position: absolute; right: 0; top: 50px; background: #111827; border-radius: 8px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.8); width: 200px; padding: 0.5rem 0;
      opacity: 0; visibility: hidden; transition: all 0.2s; z-index: 100;
    }
    .user-profile:hover .dropdown-menu { opacity: 1; visibility: visible; top: 45px; }
    .dropdown-menu a {
      display: flex; align-items: center; padding: 0.75rem 1.25rem;
      color: #e0e7ff; text-decoration: none; font-size: 0.9rem;
    }
    .dropdown-menu a:hover { background: #2563eb; color: white; }
    .dropdown-menu i { margin-right: 0.75rem; width: 18px; text-align: center; color: #94a3b8; }
    .login-btn { background: #3b82f6; color: white; padding: 0.5rem 1rem; border-radius: 20px; text-decoration: none; font-weight: 500; transition: background 0.2s; }
    .login-btn:hover { background: #2563eb; }
    .hero {
      background: linear-gradient(rgba(18, 24, 38, 0.8), rgba(18, 24, 38, 0.8)), url('https://images.unsplash.com/photo-1611974789855-9c2a0a7236a3?ixlib=rb-4.0.3&auto=format&fit=crop&w=2070&q=80') center/cover;
      padding: 8rem 2rem;
      text-align: center; color: white;
    }
    .hero h1 { font-size: 3rem; margin-bottom: 1rem; }
    .hero p { font-size: 1.25rem; max-width: 800px; margin: 0 auto 2rem; }
    .hero-btn {
      background: var(--accent-red); color: white; padding: 0.75rem 2rem; border-radius: 30px;
      text-decoration: none; font-weight: 600; transition: all 0.3s; display: inline-block; cursor: pointer;
    }
    .hero-btn:hover { background: #b91c1c; transform: translateY(-2px); box-shadow: 0 4px 8px rgba(0,0,0,0.5);}
    .ticker {
      background: var(--bg-blue); padding: 1rem; display: flex; justify-content: space-around;
      color: #e0e7ff; font-weight: 600;
    }
    /* Market cards */
    .cards { display: flex; flex-wrap: wrap; justify-content: center; gap: 2rem; padding: 2rem;}
    .card {
      background: var(--bg-blue); padding: 1.5rem; border-radius: 12px;
      box-shadow: 0 4px 6px rgba(0,0,0,0.7); width: 300px; color: var(--accent-light);
      cursor: pointer; transition: transform 0.3s;
    }
    .card:hover { transform: translateY(-5px); box-shadow: 0 12px 20px rgba(0,0,0,0.9);}
    .card h3 { margin-top: 0; margin-bottom: 1rem; color: var(--accent-blue);}
    .card p { font-size: 0.95rem; line-height: 1.4;}
    .section-title { text-align: center; margin: 3rem 0 1.5rem; font-size: 2rem; color: var(--accent-blue);}
    .section-subtitle { text-align: center; color: #94a3b8; max-width: 700px; margin: 0 auto 3rem;}
    /* Features */
    .features { display: flex; flex-wrap: wrap; justify-content: center; gap: 2rem; padding: 2rem 0;}
    .feature-card {
      background: var(--bg-blue); padding: 1.25rem; border-radius: 10px; width: 280px; color: var(--accent-light);
      margin: 0.5rem 0; box-shadow: 0 4px 6px rgba(0,0,0,0.6); text-align: center; cursor: pointer; transition: transform 0.2s;
    }
    .feature-card:hover { transform: translateY(-2px); background: #182024; }
    .feature-icon { font-size: 2.5rem; color: var(--accent-blue); margin-bottom: 0.5rem;}
    /* Watchlist Table */
    .watchlist-table-wrapper { width: 100%; overflow-x: auto; }
    .watchlist-table { width: 100%; border-collapse: collapse; background: var(--bg-blue); border-radius: 8px; overflow: hidden; box-shadow: 0 4px 6px rgba(0,0,0,0.7); color: var(--accent-light);}
    .watchlist-table th, .watchlist-table td { padding: 1rem; text-align: left; border-bottom: 1px solid #334155;}
    .watchlist-table th { background: var(--bg-card); font-weight: 600; }
    .positive { color: var(--accent-green);}
    .negative { color: var(--accent-red);}
    /* Modal Styles */
    .modal { display: none; position: fixed; z-index: 1000; left: 0; top: 0; width: 100%; height: 100%; background-color: rgba(0,0,0,0.75); align-items: center; justify-content: center;}
    .modal-content { background-color: var(--bg-blue); color: var(--accent-light); padding: 2rem; border-radius: 12px; width: 400px; text-align: center; box-shadow: 0 4px 24px rgba(0,0,0,0.8);}
    .modal-buttons { display: flex; justify-content: center; gap: 1rem; margin-top: 1.5rem;}
    .modal-btn { padding: 0.75rem 1.5rem; border-radius: 30px; border: none; cursor: pointer; font-weight: 600; transition: all 0.2s;}
    .modal-btn.login { background: #3b82f6; color: white;}
    .modal-btn.login:hover { background: #2563eb;}
    .modal-btn.cancel { background: #f3f4f6; color: #4b5563;}
    .modal-btn.cancel:hover { background: #e5e7eb;}
    footer { background: var(--bg-blue); color: #94a3b8; text-align: center; padding: 2rem; margin-top: 3rem;}
    footer a { color: var(--accent-blue); text-decoration: none;}
    footer a:hover { text-decoration: underline;}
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
      <a onclick="requireLogin()">Home</a>
      <a onclick="requireLogin()">Order</a>
      <a onclick="requireLogin()">News</a>
      <a onclick="requireLogin()">Portfolio</a>
      <?php if($isLoggedIn): ?>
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
  <!-- Hero Section -->
  <section class="hero">
    <h1>Smart Investing Starts Here</h1>
    <p>Access real-time market data, advanced charting tools, and personalized insights to make informed investment decisions.</p>
    <a class="hero-btn" onclick="requireLogin()">Get Started for Free</a>
  </section>
  <!-- Market Ticker -->
  <section class="ticker">
    <span>📈 S&amp;P 500: 5,240.12 (+0.5%)</span>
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
          Tata Consumer Products (TATACONSUM): <span class="rupee">₹</span>1123.40 (+2.87%)<br>
          Bharat Electronics (BEL): <span class="rupee">₹</span>409.45 (+1.63%)<br>
          UltraTech Cement (ULTRACEMCO): <span class="rupee">₹</span>12,721 (+1.14%)
        </p>
      </div>
      <div class="card" onclick="requireLogin()">
        <h3>Top Losers 📉</h3>
        <p>
          Shriram Finance (SHRIRAMFIN): <span class="rupee">₹</span>617.20 (-6.65%)<br>
          Asian Paints (ASIANPAINT): <span class="rupee">₹</span>2,480.50 (-21.80)<br>
          Nestle India (NESTLEIND): <span class="rupee">₹</span>1,203.45 (-8.45)
        </p>
      </div>
      <div class="card" onclick="requireLogin()">
        <h3>Most Active 📊</h3>
        <p>
          Tata Steel (TATASTEEL): <span class="rupee">₹</span>172.02 (2.79M)<br>
          HDFC Bank (HDFCBANK): <span class="rupee">₹</span>966.85 (2.8M)<br>
          Bharat Electronics (BEL): <span class="rupee">₹</span>402.90 (4.45M)
        </p>
      </div>
      <div class="card" onclick="requireLogin()">
        <h3>Commodities 🛢️</h3>
        <p>
          Gold: <span class="rupee">₹</span>59,500/10g (+0.8%)<br>
          Oil: <span class="rupee">₹</span>6,350/barrel (-1.2%)<br>
          Silver: <span class="rupee">₹</span>74,500/kg (+0.5%)
        </p>
      </div>
    </div>
  </section>
  <!-- Features Section -->
  <section>
    <h2 class="section-title">Why Choose StockView?</h2>
    <p class="section-subtitle">Powerful tools to help you succeed in the markets</p>
    <div class="features">
      <div class="feature-card" onclick="requireLogin()">
        <div class="feature-icon"><i class="fas fa-chart-line"></i></div>
        <h3>Advanced Charting</h3>
        <p>Interactive charts with technical indicators, drawing tools, and multiple timeframes to analyze market trends.</p>
      </div>
      <div class="feature-card" onclick="requireLogin()">
        <div class="feature-icon"><i class="fas fa-bell"></i></div>
        <h3>Real-time Alerts</h3>
        <p>Set custom price alerts and never miss important market movements for your watched stocks.</p>
      </div>
      <div class="feature-card" onclick="requireLogin()">
        <div class="feature-icon"><i class="fas fa-newspaper"></i></div>
        <h3>Curated News</h3>
        <p>Stay informed with financial news aggregated from top sources and tailored to your portfolio.</p>
      </div>
      <div class="feature-card" onclick="requireLogin()">
        <div class="feature-icon"><i class="fas fa-chart-pie"></i></div>
        <h3>Portfolio Analytics</h3>
        <p>Detailed performance metrics, diversification analysis, and risk assessment for your investments.</p>
      </div>
      <div class="feature-card" onclick="requireLogin()">
        <div class="feature-icon"><i class="fas fa-lightbulb"></i></div>
        <h3>AI Insights</h3>
        <p>Get AI-powered stock analysis, sentiment indicators, and predictive analytics.</p>
      </div>
      <div class="feature-card" onclick="requireLogin()">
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
            <th>Price (<span class="rupee">₹</span>)</th>
            <th>Change (<span class="rupee">₹</span>)</th>
            <th>% Change</th>
            <th>Volume</th>
          </tr>
        </thead>
        <tbody>
          <tr>
            <td>RELIANCE</td>
            <td>Reliance Industries</td>
            <td><span class="rupee">₹</span>2,560.85</td>
            <td class="positive">+35.75</td>
            <td class="positive">+1.42%</td>
            <td>3.4M</td>
          </tr>
          <tr>
            <td>HDFCBANK</td>
            <td>HDFC Bank</td>
            <td><span class="rupee">₹</span>1,590.20</td>
            <td class="negative">-12.40</td>
            <td class="negative">-0.77%</td>
            <td>2.1M</td>
          </tr>
          <tr>
            <td>TCS</td>
            <td>Tata Consultancy</td>
            <td><span class="rupee">₹</span>3,870.55</td>
            <td class="positive">+42.10</td>
            <td class="positive">+1.10%</td>
            <td>1.7M</td>
          </tr>
          <tr>
            <td>INFY</td>
            <td>Infosys Ltd.</td>
            <td><span class="rupee">₹</span>1,525.70</td>
            <td class="positive">+15.80</td>
            <td class="positive">+1.05%</td>
            <td>2.8M</td>
          </tr>
          <tr>
            <td>SBIN</td>
            <td>State Bank of India</td>
            <td><span class="rupee">₹</span>625.35</td>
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
      <a href="#"><i class="fab fa-twitter"></i></a>
      <a href="#"><i class="fab fa-linkedin"></i></a>
      <a href="#"><i class="fab fa-facebook"></i></a>
      <a href="#"><i class="fab fa-instagram"></i></a>
    </div>
    <p>&copy; 2025 StockView. All rights reserved.</p>
    <p>
      <a href="#">About</a> | 
      <a href="#">Privacy</a> | 
      <a href="#">Terms</a> | 
      <a href="#">Contact</a> | 
      <a href="#">Careers</a>
    </p>
    <p style="margin-top: 1rem; font-size: 0.8rem; color: #9ca3af;">
      StockView is for educational purposes only. Not investment advice.
    </p>
  </footer>
  <!-- Login Modal -->
  <div class="modal" id="loginModal">
    <div class="modal-content">
      <h2>Login Required</h2>
      <p>Please login to access this feature and unlock the full potential of StockView.</p>
      <div class="modal-buttons">
        <button class="modal-btn cancel" onclick="closeModal()">Maybe Later</button>
        <button class="modal-btn login" onclick="redirectToLogin()">Login Now</button>
      </div>
    </div>
  </div>
  <script>
    function requireLogin() {
      <?php if(!$isLoggedIn): ?>
        document.getElementById('loginModal').style.display = 'flex';
      <?php else: ?>
        alert('You are already logged in!');
      <?php endif; ?>
    }
    function closeModal() { document.getElementById('loginModal').style.display = 'none'; }
    function redirectToLogin() { window.location.href = 'login5.php'; }
    window.onclick = function(event) {
      const modal = document.getElementById('loginModal');
      if (event.target === modal) { closeModal(); }
    }
  </script>
</body>
</html>