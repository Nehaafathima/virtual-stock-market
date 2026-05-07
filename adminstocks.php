<?php
session_start();

$conn = new mysqli('localhost', 'root', '', 'stock_market');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check login and admin access
if (!isset($_SESSION['user'])) {
    header("Location: login6.php");
    exit();
}

$isAdmin = ($_SESSION['user']['username'] === 'admin' && $_SESSION['user']['email'] === 'admin@admin.com') 
            || (isset($_SESSION['user']['is_admin']) && $_SESSION['user']['is_admin'] === true);

if (!$isAdmin) {
    header("Location: ds2.php");
    exit();
}

// Get total number of stocks
$stockCountResult = $conn->query("SELECT COUNT(*) AS total_stocks FROM stocks");
$totalStocks = 0;
if ($stockCountResult) {
    $row = $stockCountResult->fetch_assoc();
    $totalStocks = $row['total_stocks'];
}

// Get stocks for dropdown
$stocksList = $conn->query("SELECT stock_id, symbol, name FROM stocks ORDER BY symbol");

// Get users and the stocks they bought with quantities
$sql = "SELECT u.user_id, u.username, s.symbol, SUM(o.quantity) AS total_quantity
        FROM users u
        LEFT JOIN orders o ON u.user_id = o.user_id AND o.action = 'buy'
        LEFT JOIN stocks s ON o.stock_id = s.stock_id
        GROUP BY u.user_id, s.symbol
        ORDER BY u.username, s.symbol";

$result = $conn->query($sql);

$usersStocks = [];
if ($result) {
    while ($row = $result->fetch_assoc()) {
        $userId = $row['user_id'];
        if (!isset($usersStocks[$userId])) {
            $usersStocks[$userId] = [
                'username' => $row['username'],
                'stocks' => []
            ];
        }
        if ($row['symbol'] !== null) {
            $usersStocks[$userId]['stocks'][] = [
                'symbol' => $row['symbol'],
                'quantity' => $row['total_quantity']
            ];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Stocks</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" />
    <style>
        body {
            background: #121826;
            font-family: 'Inter', sans-serif;
            color: #cbd5e1;
        }
        .sidebar {
            min-height: 100vh;
            background: #1e293b;
            padding-top: 32px;
        }
        .sidebar .nav-link {
            color: #a0aec0;
            font-size: 1.07rem;
            padding: 10px 20px;
            border-radius: 6px;
            margin-bottom: 6px;
            transition: background 0.15s, color 0.15s;
        }
        .sidebar .nav-link.active, .sidebar .nav-link:hover {
            background: #3b82f6;
            color: #fff;
        }
        .sidebar .nav-link.text-danger { color: #ef4444; }
        .sidebar .nav-link.text-danger:hover { background: #ef4444; color: #fff; }
        .main-content {
            padding: 24px 10px 30px 10px;
        }
        .card {
            background: #1e293b;
            color: #cbd5e1;
            border-radius: 10px;
            border: none;
            box-shadow: 0 2px 12px rgba(0,0,0,0.5);
        }
        /* Dark themed table */
        table, th, td {
            background: #1e293b !important;
            color: #cbd5e1 !important;
            border: 1px solid #334155;
            font-size: 0.97rem;
        }
        thead th {
            background: #22304a !important;
            color: #93c5fd !important;
        }
        tr:nth-child(even) td {
            background: #182135 !important;
        }
        tr:nth-child(odd) td {
            background: #1e293b !important;
        }
        .btn-outline-primary { color: #60a5fa; border-color: #60a5fa; }
        .btn-outline-primary:hover, .btn-primary {
            background: #3b82f6; color: #fff; border-color: #3b82f6;
        }
        .btn-secondary { background: #334155; color: #fff; border: none; }
        /* Dropdown styling */
        .custom-dropdown {
            background: #1e293b;
            color: #cbd5e1;
            border: 1px solid #334155;
            border-radius: 8px;
            padding: 8px 12px;
            font-size: 1rem;
            transition: border-color 0.3s ease;
            box-shadow: 0 2px 8px rgba(0,0,0,0.25);
            cursor: pointer;
            width: 100%;
            max-width: 400px;
            margin-bottom: 20px;
        }
        .custom-dropdown:hover, .custom-dropdown:focus {
            border-color: #3b82f6;
            outline: none;
            background: #0f172a;
            color: #93c5fd;
        }
        .custom-dropdown option {
            background: #1e293b;
            color: #cbd5e1;
        }
        .no-stocks {
            color: #64748b !important;
            font-style: italic;
            background: #1e293b !important;
        }
    </style>
</head>
<body>
<div class="container-fluid">
    <div class="row">

        <!-- Sidebar -->
        <div class="col-md-3 col-lg-2 d-md-block sidebar bg-dark">
            <div class="position-sticky pt-3">
                <div class="text-center mb-4">
                    <h4 class="text-white">Admin Panel</h4>
                    <hr class="bg-light" />
                </div>
                <ul class="nav flex-column">
                    <li class="nav-item"><a class="nav-link" href="admin.php"><i class="bi bi-speedometer2 me-2"></i>Dashboard</a></li>
                    <li class="nav-item"><a class="nav-link" href="adminusers.php"><i class="bi bi-people me-2"></i>Users</a></li>
                    <li class="nav-item"><a class="nav-link active" href="adminstocks.php"><i class="bi bi-graph-up me-2"></i>Stocks</a></li>
                    <li class="nav-item"><a class="nav-link" href="stockpricechange.php"><i class="bi bi-graph-up me-2"></i>Stocks Price</a></li>
                    <li class="nav-item"><a class="nav-link" href="admintransactions.php"><i class="bi bi-cash-stack me-2"></i>Transactions</a></li>
                    <li class="nav-item mt-4"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>

        <!-- Main content -->
        <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
            <h1 class="pt-3 pb-3 border-bottom">Stocks Overview</h1>

            <div class="card p-3 mb-4">
                <h5>Total Stocks: <?= $totalStocks ?></h5>
            </div>



            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead>
                            <tr>
                                <th>User</th>
                                <th>Stock Symbol</th>
                                <th>Quantity Bought</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php foreach ($usersStocks as $userStocks): ?>
                                <?php if (count($userStocks['stocks']) > 0): ?>
                                    <?php foreach ($userStocks['stocks'] as $index => $stock): ?>
                                        <tr>
                                            <?php if ($index === 0): ?>
                                                <td rowspan="<?= count($userStocks['stocks']) ?>"><?= htmlspecialchars($userStocks['username']) ?></td>
                                            <?php endif; ?>
                                            <td><?= htmlspecialchars($stock['symbol']) ?></td>
                                            <td><?= htmlspecialchars($stock['quantity']) ?></td>
                                        </tr>
                                    <?php endforeach; ?>
                                <?php else: ?>
                                    <tr>
                                        <td><?= htmlspecialchars($userStocks['username']) ?></td>
                                        <td class="no-stocks" colspan="2">No stocks bought</td>
                                    </tr>
                                <?php endif; ?>
                            <?php endforeach; ?>
                        </tbody>
                    </table>
                </div>
            </div>

        </div>
    </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>
</html>