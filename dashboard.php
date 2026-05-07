<?php
session_start();
if(!isset($_SESSION['user'])) {
    header('Location: login1.php');
    exit();
}

// Sample stock data - in real app you'd fetch from API
$stocks = [
    'AAPL' => ['name' => 'Apple Inc.', 'price' => 175.25, 'change' => 1.25],
    'GOOG' => ['name' => 'Alphabet Inc.', 'price' => 135.75, 'change' => -0.50],
    'TSLA' => ['name' => 'Tesla Inc.', 'price' => 210.50, 'change' => 5.75],
    'MSFT' => ['name' => 'Microsoft', 'price' => 305.20, 'change' => 2.30],
    'AMZN' => ['name' => 'Amazon', 'price' => 125.40, 'change' => -1.20]
];
?>
<!DOCTYPE html>
<html>
<head>
    <title>Dashboard - Stock Game</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <script src="https://cdn.jsdelivr.net/npm/chart.js"></script>
    <style>
        .stock-card {
            transition: transform 0.2s;
        }
        .stock-card:hover {
            transform: translateY(-5px);
        }
        .positive {
            color: #28a745;
        }
        .negative {
            color: #dc3545;
        }
    </style>
</head>
<body>
    <nav class="navbar navbar-expand-lg navbar-dark bg-dark">
        <div class="container">
            <a class="navbar-brand" href="#">Stock Game</a>
            <div class="navbar-nav ms-auto">
                <span class="nav-link">Welcome, <?php echo $_SESSION['user']; ?></span>
                <a class="nav-link" href="logout.php">Logout</a>
            </div>
        </div>
    </nav>
    
    <div class="container mt-4">
        <h2>Your Dashboard</h2>
        
        <div class="card mb-4">
            <div class="card-body">
                <h5>Account Balance: $10,000.00</h5>
            </div>
        </div>
        
        <h4 class="mb-3">Market Overview</h4>
        <div class="row">
            <?php foreach($stocks as $symbol => $stock): ?>
            <div class="col-md-4 mb-4">
                <div class="card stock-card h-100">
                    <div class="card-body">
                        <div class="d-flex justify-content-between">
                            <div>
                                <h5><?php echo $symbol; ?></h5>
                                <p class="text-muted mb-1"><?php echo $stock['name']; ?></p>
                            </div>
                            <!-- Stock logo from API -->
                            <img src="https://financialmodelingprep.com/image-stock/<?php echo $symbol; ?>.png" 
                                 alt="<?php echo $symbol; ?> logo" 
                                 style="width: 50px; height: 50px; object-fit: contain"
                                 onerror="this.src='https://via.placeholder.com/50'">
                        </div>
                        
                        <div class="mt-3">
                            <h4>$<?php echo number_format($stock['price'], 2); ?></h4>
                            <span class="<?php echo $stock['change'] >= 0 ? 'positive' : 'negative'; ?>">
                                <?php echo $stock['change'] >= 0 ? '+' : ''; ?>
                                <?php echo number_format($stock['change'], 2); ?> 
                                (<?php echo number_format(($stock['change']/$stock['price'])*100, 2); ?>%)
                            </span>
                        </div>
                        
                        <!-- Mini chart -->
                        <div class="mt-3" style="height: 100px;">
                            <canvas id="chart-<?php echo $symbol; ?>"></canvas>
                        </div>
                        
                        <a href="market.php?stock=<?php echo $symbol; ?>" class="btn btn-primary mt-2 w-100">Trade</a>
                    </div>
                </div>
            </div>
            <?php endforeach; ?>
        </div>
    </div>

    <script>
        // Generate random chart data for each stock
        document.addEventListener('DOMContentLoaded', function() {
            <?php foreach($stocks as $symbol => $stock): ?>
            const ctx<?php echo $symbol; ?> = document.getElementById('chart-<?php echo $symbol; ?>');
            new Chart(ctx<?php echo $symbol; ?>, {
                type: 'line',
                data: {
                    labels: ['9:30', '10:00', '10:30', '11:00', '11:30', '12:00'],
                    datasets: [{
                        label: 'Price',
                        data: [
                            <?php echo $stock['price'] - $stock['change'] * 3; ?>,
                            <?php echo $stock['price'] - $stock['change'] * 2; ?>,
                            <?php echo $stock['price'] - $stock['change']; ?>,
                            <?php echo $stock['price'] + $stock['change'] * 0.5; ?>,
                            <?php echo $stock['price'] + $stock['change'] * 1.5; ?>,
                            <?php echo $stock['price'] + $stock['change'] * 2; ?>
                        ],
                        borderColor: '<?php echo $stock['change'] >= 0 ? "#28a745" : "#dc3545"; ?>',
                        borderWidth: 2,
                        fill: false,
                        tension: 0.4,
                        pointRadius: 0
                    }]
                },
                options: {
                    responsive: true,
                    maintainAspectRatio: false,
                    plugins: {
                        legend: { display: false }
                    },
                    scales: {
                        x: { display: false },
                        y: { display: false }
                    }
                }
            });
            <?php endforeach; ?>
        });
    </script>
</body>
</html>