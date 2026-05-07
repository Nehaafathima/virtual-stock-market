<!DOCTYPE html>
<html lang="en">
<head>
  <meta charset="UTF-8">
  <meta name="viewport" content="width=device-width, initial-scale=1.0">
  <title>StockView - Market Dashboard</title>
  <link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet">
  <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
  <style>
    /* Simplified CSS */
    body { margin: 0; font-family: 'Inter', sans-serif; background: #f9fafb; color: #111827; }
    header { background: #1f2937; color: white; padding: 1rem 2rem; display: flex; justify-content: space-between; }
    nav a { color: white; margin: 0 1rem; text-decoration: none; }
    .hero { background: url('https://images.unsplash.com/photo-1581092160612-0d4aa2fdd57a') center/cover; padding: 6rem 2rem; text-align: center; }
    .search-box, .chart-box { background: white; padding: 2rem; margin: 2rem auto; max-width: 800px; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); }
    .ticker { background: #f3f4f6; padding: 1rem; display: flex; justify-content: space-around; }
    .cards { display: flex; flex-wrap: wrap; justify-content: center; gap: 2rem; padding: 2rem; }
    .card { background: white; padding: 2rem; border-radius: 12px; box-shadow: 0 4px 10px rgba(0,0,0,0.1); width: 300px; }
    footer { background: #1f2937; color: white; text-align: center; padding: 2rem; margin-top: 3rem; }
    button { padding: 0.75rem 1.5rem; border-radius: 6px; cursor: pointer; }
    .blue-btn { background: #3b82f6; color: white; border: none; }
    .white-btn { background: white; color: #3b82f6; border: 2px solid #3b82f6; }
    input { padding: 0.75rem 1rem; width: 60%; border: 1px solid #d1d5db; border-radius: 6px; }
  </style>
</head>
<body>
  <!-- Header -->
  <header>
    <div><strong>StockView</strong></div>
    <nav>
      <a href="#">Home</a><a href="#">Markets</a><a href="#">News</a>
      <a href="#">Portfolio</a><a href="#">Watchlist</a><a href="#">Learn</a>
      <a href="#">Login</a>
    </nav>
  </header>

  <!-- Hero Section -->
  <section class="hero">
    <h1 style="color:black">Track the Markets. Grow Your Wealth.</h1>
    <p>Real-time stock data, expert insights, and personalized tools.</p>
    <button class="blue-btn">Start Tracking</button>
    <button class="white-btn">Learn Investing</button>
  </section>

  <!-- Stock Search -->
  <div class="search-box">
    <h2>Stock Search</h2>
    <p>Enter a stock symbol to view detailed price data</p>
    <div style="display:flex;gap:10px;justify-content:center;margin-top:1rem">
      <input type="text" id="stockSymbol" placeholder="e.g. TSLA, AAPL, MSFT">
      <button class="blue-btn" onclick="fetchStockData()">Search</button>
    </div>
  </div>

  <!-- Chart -->
  <div class="chart-box">
    <h2 id="chartTitle">Stock Price Chart</h2>
    <canvas id="stockChart"></canvas>
  </div>

  <!-- Market Ticker -->
  <section class="ticker">
    <span>📈 S&P 500: 5,240.12</span>
    <span>📉 NASDAQ: 14,245.82</span>
    <span>📊 DOW JONES: 33,872.35</span>
    <span>🔥 Gainers: AAPL, TSLA</span>
    <span>📉 Losers: NVDA, AMZN</span>
  </section>

  <!-- Market Highlights -->
  <section style="text-align:center;padding:3rem 2rem">
    <h2>Market Highlights</h2>
    <div class="cards">
      <div class="card"><h3>Top Gainers 📈</h3><p>TSLA +6.8%<br>AAPL +5.1%</p></div>
      <div class="card"><h3>Top Losers 📉</h3><p>NVDA -4.3%<br>AMZN -3.7%</p></div>
      <div class="card"><h3>Most Active 📊</h3><p>GOOG, TSLA, META</p></div>
    </div>
  </section>

  <!-- Footer -->
  <footer>
    <p>&copy; 2025 StockView. All rights reserved.</p>
    <p><a href="#" style="color:#9ca3af">About</a> | <a href="#" style="color:#9ca3af">Privacy</a> | <a href="#" style="color:#9ca3af">Contact</a></p>
  </footer>

  <script>
    // Simple Chart Implementation
    let stockChart = null;
    const ctx = document.getElementById('stockChart').getContext('2d');
    
    function fetchStockData() {
      const symbol = document.getElementById('stockSymbol').value.trim().toUpperCase() || 'TSLA';
      document.getElementById('chartTitle').textContent = `${symbol} Stock Price`;
      
      // Mock data - replace with real API call
      const labels = Array.from({length: 24}, (_,i) => {
        const d = new Date(); d.setHours(d.getHours()-23+i); 
        return d.toLocaleTimeString([],{hour:'2-digit',minute:'2-digit'});
      });
      const data = labels.map(() => 200 + (Math.random()*100-50));
      
      if (stockChart) stockChart.destroy();
      
      stockChart = new Chart(ctx, {
        type: 'line',
        data: {
          labels: labels,
          datasets: [{
            label: `${symbol} Price ($)`,
            data: data,
            borderColor: '#3b82f6',
            backgroundColor: 'rgba(59,130,246,0.1)',
            tension: 0.1,
            fill: true
          }]
        },
        options: {
          scales: {
            x: { title: { display: true, text: 'Time' } },
            y: { title: { display: true, text: 'Price ($)' } }
          }
        }
      });
    }
    
    // Initialize on load
    window.onload = fetchStockData;
  </script>
</body>
</html>