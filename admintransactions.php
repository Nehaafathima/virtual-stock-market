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

// Fetch recent transactions joined with user and stock data
$sql = "SELECT t.order_id, u.username, s.symbol, t.action, t.quantity, t.price, t.order_date
        FROM orders t
        JOIN users u ON t.user_id = u.user_id
        JOIN stocks s ON t.stock_id = s.stock_id
        ORDER BY t.order_date DESC
        LIMIT 50";

$transactions = $conn->query($sql);
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Transactions</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" />
    <style>
        body {
            background: #121826;
            font-family: 'Inter', sans-serif;
            color: #cbd5e1;
            margin: 0;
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
        /* Table styling for dark theme */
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
        .badge-buy { background-color: #16a34a; }  /* Green for buy */
        .badge-sell { background-color: #ef4444; } /* Red for sell */
        @media (max-width: 900px) {
            .sidebar { width: 100%; position: static; min-height: auto;}
            .main-content { padding: 12px 2px 20px 2px; }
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
                    <li class="nav-item"><a class="nav-link" href="adminstocks.php"><i class="bi bi-graph-up me-2"></i>Stocks</a></li>
                    <li class="nav-item"><a class="nav-link" href="stockpricechange.php"><i class="bi bi-graph-up me-2"></i>Stocks Price</a></li>
                    <li class="nav-item"><a class="nav-link active" href="admintransactions.php"><i class="bi bi-cash-stack me-2"></i>Transactions</a></li>
                    <li class="nav-item mt-4"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>
        <!-- Main content -->
        <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
            <h1 class="pt-3 pb-3 border-bottom">Recent Transactions</h1>
            <div class="card">
                <div class="card-body table-responsive">
                    <table class="table table-striped table-hover align-middle">
                        <thead>
                            <tr>
                                <th>Order ID</th>
                                <th>User</th>
                                <th>Stock</th>
                                <th>Action</th>
                                <th>Quantity</th>
                                <th>Price</th>
                                <th>Total</th>
                                <th>Date</th>
                            </tr>
                        </thead>
                        <tbody>
                            <?php if ($transactions && $transactions->num_rows > 0): ?>
                                <?php while ($tx = $transactions->fetch_assoc()): ?>
                                    <tr>
                                        <td><?= htmlspecialchars($tx['order_id']) ?></td>
                                        <td><?= htmlspecialchars($tx['username']) ?></td>
                                        <td><?= htmlspecialchars($tx['symbol']) ?></td>
                                        <td>
                                            <span class="badge <?= strtolower($tx['action']) === 'buy' ? 'badge-buy' : 'badge-sell' ?>">
                                                <?= ucfirst(htmlspecialchars($tx['action'])) ?>
                                            </span>
                                        </td>
                                        <td><?= htmlspecialchars($tx['quantity']) ?></td>
                                        <td>₹<?= number_format($tx['price'], 2) ?></td>
                                        <td>₹<?= number_format($tx['price'] * $tx['quantity'], 2) ?></td>
                                        <td><?= date('M j, Y H:i', strtotime($tx['order_date'])) ?></td>
                                    </tr>
                                <?php endwhile; ?>
                            <?php else: ?>
                                <tr>
                                    <td colspan="8" class="text-center">No transactions found</td>
                                </tr>
                            <?php endif; ?>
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