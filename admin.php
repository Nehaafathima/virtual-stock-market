<?php
// admin.php
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'stock_market');

// Check if user is logged in and is admin
if (!isset($_SESSION['user']))
 {
    header("Location: login5.php");
    exit();
}

// Check for hardcoded admin or database admin flag
$isAdmin = ($_SESSION['user']['username'] === 'admin' && $_SESSION['user']['email'] === 'admin@admin.com') 
           || (isset($_SESSION['user']['is_admin']) && $_SESSION['user']['is_admin'] === true);

if (!$isAdmin) {
    header("Location: ds4.php");
    exit();
}

// Handle admin actions
$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    if (isset($_POST['action'])) {
        switch ($_POST['action']) {
            case 'update_user':
                $user_id = intval($_POST['user_id']);
                $balance = floatval($_POST['balance']);
                $is_active = isset($_POST['is_active']) ? 1 : 0;
                $is_admin = isset($_POST['is_admin']) ? 1 : 0;
                
                $stmt = $conn->prepare("UPDATE users SET balance = ?, is_active = ?, is_admin = ? WHERE user_id = ?");
                $stmt->bind_param("diii", $balance, $is_active, $is_admin, $user_id);
                if ($stmt->execute()) {
                    $message = "User updated successfully!";
                } else {
                    $message = "Error updating user: " . $conn->error;
                }
                break;
                
            case 'delete_user':
                $user_id = intval($_POST['user_id']);
                $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
                $stmt->bind_param("i", $user_id);
                if ($stmt->execute()) {
                    $message = "User deleted successfully!";
                } else {
                    $message = "Error deleting user: " . $conn->error;
                }
                break;
                
            case 'add_stock':
                $symbol = $conn->real_escape_string($_POST['symbol']);
                $name = $conn->real_escape_string($_POST['name']);
                $price = floatval($_POST['price']);
                
                $stmt = $conn->prepare("INSERT INTO stocks (symbol, name, current_price) VALUES (?, ?, ?)");
                $stmt->bind_param("ssd", $symbol, $name, $price);
                if ($stmt->execute()) {
                    $message = "Stock added successfully!";
                } else {
                    $message = "Error adding stock: " . $conn->error;
                }
                break;
                
            case 'update_stock_price':
                $stock_id = intval($_POST['stock_id']);
                $new_price = floatval($_POST['new_price']);
                
                $stmt = $conn->prepare("UPDATE stocks SET current_price = ? WHERE stock_id = ?");
                $stmt->bind_param("di", $new_price, $stock_id);
                if ($stmt->execute()) {
                    $message = "Stock price updated successfully!";
                } else {
                    $message = "Error updating stock price: " . $conn->error;
                }
                break;
        }
    }
}

// Get all users
$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");

// Get all stocks
$stocks = $conn->query("SELECT * FROM stocks ORDER BY symbol");

// Get recent transactions
$transactions = $conn->query("SELECT t.*, u.username, s.symbol 
                             FROM transactions t
                             JOIN users u ON t.user_id = u.user_id
                             JOIN stocks s ON t.stock_id = s.stock_id
                             ORDER BY t.transaction_date DESC LIMIT 50");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Dashboard</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet">
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css">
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
.card-header {
  background: transparent;
  border: none;
  color: #60a5fa;
  font-weight: 600;
}
.card-title {
  color: #94a3b8;
  font-size: 1rem;
}
.stat-card {
  border-radius: 9px;
  background: #0f172a;
  color: #60a5fa;
  min-height: 95px;
  box-shadow: 0 8px 18px rgba(0,0,0,0.19);
  font-size: 1.12rem;
}
.table, .table th, .table td {
  color: #e0e7ff;
  background: #121826;
  border: 1px solid #334155;
  font-size: 0.97rem;
}
.table thead th {
  background: #1e293b;
  color: #93c5fd;
}
.badge-success { background: #16a34a!important; }
.badge-danger { background: #ef4444!important; }
.badge-warning { background: #eab308!important; color: #444!important; }
.badge-secondary { background: #64748b!important; }
.btn-outline-primary { color: #60a5fa; border-color: #60a5fa; }
.btn-outline-primary:hover, .btn-primary {
  background: #3b82f6; color: #fff; border-color: #3b82f6;
}
.btn-outline-danger { color: #ef4444; border-color: #ef4444; }
.btn-outline-danger:hover { background: #ef4444; color: #fff; border-color: #ef4444; }
.btn-secondary { background: #334155; color: #fff; border: none; }
.modal-content { background: #1e293b; color: #e0e7ff; }
.form-label, .form-control, .form-check-label { color: #cbd5e1; background: #1e293b; }
.form-control:focus { border-color: #3b82f6; background: #0f172a; color: #e0e7ff; }
.alert-success { background: #166534; color: #a7f3d0; border: none; }
.alert-danger { background: #7f1d1d; color: #fecaca; border: none; }
.btn-close { filter: invert(1); }
hr.bg-light { border-color: #334155!important; }
::-webkit-scrollbar { width: 8px; background: #1e293b;}
::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px;}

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
                        <hr class="bg-light">
                    </div>
                    <ul class="nav flex-column">
                        <li class="nav-item">
                            <a class="nav-link active" href="#" data-bs-toggle="tab" data-bs-target="#dashboard">
                                <i class="bi bi-speedometer2 me-2"></i>Dashboard
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="adminusers.php" data-bs-toggle="tab" data-bs-target="#users">
                                <i class="bi bi-people me-2"></i>Users
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="#" data-bs-toggle="tab" data-bs-target="#stocks">
                                <i class="bi bi-graph-up me-2"></i>Stocks
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="stockpricechange.php" data-bs-toggle="tab" data-bs-target="#stocks">
                                <i class="bi bi-graph-up me-2"></i>Stocks Price
                            </a>
                        </li>
                        <li class="nav-item">
                            <a class="nav-link" href="admintransactions.php" data-bs-toggle="tab" data-bs-target="#transactions">
                                <i class="bi bi-cash-stack me-2"></i>Transactions
                            </a>
                        </li>
                        <li class="nav-item mt-4">
                            <a class="nav-link text-danger" href="logout.php">
                                <i class="bi bi-box-arrow-right me-2"></i>Logout
                            </a>
                        </li>
                    </ul>
                </div>
            </div>

            <!-- Main content -->
            <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
                <div class="d-flex justify-content-between flex-wrap flex-md-nowrap align-items-center pt-3 pb-2 mb-3 border-bottom">
                    <h1 class="h2">Admin Dashboard</h1>
                    <div class="btn-toolbar mb-2 mb-md-0">
                        <div class="btn-group me-2">
                            <button type="button" class="btn btn-sm btn-outline-secondary">Export</button>
                        </div>
                    </div>
                </div>

                <?php if ($message): ?>
                    <div class="alert alert-<?= strpos($message, 'Error') === false ? 'success' : 'danger' ?> alert-dismissible fade show">
                        <?= htmlspecialchars($message) ?>
                        <button type="button" class="btn-close" data-bs-dismiss="alert"></button>
                    </div>
                <?php endif; ?>

                <div class="tab-content">
                    <!-- Dashboard Tab -->
                    <div class="tab-pane fade show active" id="dashboard">
                        <div class="row mb-4">
                            <div class="col-md-4">
                                <div class="card text-white bg-primary stat-card mb-4">
                                    <div class="card-body">
                                        <h5 class="card-title">Total Users</h5>
                                        <h2 class="card-text">
                                            <?= $users->num_rows ?>
                                        </h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card text-white bg-success stat-card mb-4">
                                    <div class="card-body">
                                        <h5 class="card-title">Total Stocks</h5>
                                        <h2 class="card-text">
                                            <?= $stocks->num_rows ?>
                                        </h2>
                                    </div>
                                </div>
                            </div>
                            <div class="col-md-4">
                                <div class="card text-white bg-info stat-card mb-4">
                                    <div class="card-body">
                                        <h5 class="card-title">Recent Transactions</h5>
                                        <h2 class="card-text">
                                            <?= $transactions->num_rows ?>
                                        </h2>
                                    </div>
                                </div>
                            </div>
                        </div>

                        <div class="card mb-4">
                            <div class="card-header">
                                <h5>Recent Activity</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>User</th>
                                                <th>Action</th>
                                                <th>Time</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <!-- You would populate this with actual activity logs -->
                                            <tr>
                                                <td>1</td>
                                                <td>admin</td>
                                                <td>Logged in</td>
                                                <td><?= date('Y-m-d H:i:s') ?></td>
                                            </tr>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Users Tab -->
                    <div class="tab-pane fade" id="users">
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5>User Management</h5>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addUserModal">
                                    <i class="bi bi-plus"></i> Add User
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Username</th>
                                                <th>Email</th>
                                                <th>Balance</th>
                                                <th>Status</th>
                                                <th>Admin</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($user = $users->fetch_assoc()): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($user['user_id']) ?></td>
                                                <td><?= htmlspecialchars($user['username']) ?></td>
                                                <td><?= htmlspecialchars($user['email']) ?></td>
                                                <td>$<?= number_format($user['balance'], 2) ?></td>
                                                <td>
                                                    <span class="badge bg-<?= $user['is_active'] ? 'success' : 'danger' ?>">
                                                        <?= $user['is_active'] ? 'Active' : 'Inactive' ?>
                                                    </span>
                                                </td>
                                                <td>
                                                    <span class="badge bg-<?= $user['is_admin'] ? 'warning' : 'secondary' ?>">
                                                        <?= $user['is_admin'] ? 'Yes' : 'No' ?>
                                                    </span>
                                                </td>
                                                <td class="user-actions">
                                                    <button class="btn btn-sm btn-outline-primary" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#editUserModal"
                                                            data-user='<?= json_encode($user) ?>'>
                                                        <i class="bi bi-pencil"></i>
                                                    </button>
                                                    <form method="POST" style="display:inline;">
                                                        <input type="hidden" name="action" value="delete_user">
                                                        <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>">
                                                        <button type="submit" class="btn btn-sm btn-outline-danger" 
                                                                onclick="return confirm('Are you sure you want to delete this user?')">
                                                            <i class="bi bi-trash"></i>
                                                        </button>
                                                    </form>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Stocks Tab -->
                    <div class="tab-pane fade" id="stocks">
                        <div class="card mb-4">
                            <div class="card-header d-flex justify-content-between align-items-center">
                                <h5>Stock Management</h5>
                                <button class="btn btn-sm btn-primary" data-bs-toggle="modal" data-bs-target="#addStockModal">
                                    <i class="bi bi-plus"></i> Add Stock
                                </button>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>Symbol</th>
                                                <th>Name</th>
                                                <th>Price</th>
                                                <th>Actions</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($stock = $stocks->fetch_assoc()): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($stock['stock_id']) ?></td>
                                                <td><?= htmlspecialchars($stock['symbol']) ?></td>
                                                <td><?= htmlspecialchars($stock['name']) ?></td>
                                                <td>$<?= number_format($stock['current_price'], 2) ?></td>
                                                <td>
                                                    <button class="btn btn-sm btn-outline-primary" 
                                                            data-bs-toggle="modal" 
                                                            data-bs-target="#editStockModal"
                                                            data-stock='<?= json_encode($stock) ?>'>
                                                        <i class="bi bi-pencil"></i> Edit Price
                                                    </button>
                                                </td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>

                    <!-- Transactions Tab -->
                    <div class="tab-pane fade" id="transactions">
                        <div class="card mb-4">
                            <div class="card-header">
                                <h5>Recent Transactions</h5>
                            </div>
                            <div class="card-body">
                                <div class="table-responsive">
                                    <table class="table table-striped table-hover">
                                        <thead>
                                            <tr>
                                                <th>ID</th>
                                                <th>User</th>
                                                <th>Stock</th>
                                                <th>Type</th>
                                                <th>Quantity</th>
                                                <th>Price</th>
                                                <th>Total</th>
                                                <th>Date</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php while($tx = $transactions->fetch_assoc()): ?>
                                            <tr>
                                                <td><?= htmlspecialchars($tx['transaction_id']) ?></td>
                                                <td><?= htmlspecialchars($tx['username']) ?></td>
                                                <td><?= htmlspecialchars($tx['symbol']) ?></td>
                                                <td>
                                                    <span class="badge bg-<?= $tx['type'] === 'buy' ? 'success' : 'danger' ?>">
                                                        <?= ucfirst($tx['type']) ?>
                                                    </span>
                                                </td>
                                                <td><?= htmlspecialchars($tx['quantity']) ?></td>
                                                <td>$<?= number_format($tx['price'], 2) ?></td>
                                                <td>$<?= number_format($tx['price'] * $tx['quantity'], 2) ?></td>
                                                <td><?= date('M j, Y H:i', strtotime($tx['transaction_date'])) ?></td>
                                            </tr>
                                            <?php endwhile; ?>
                                        </tbody>
                                    </table>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>

    <!-- Edit User Modal -->
    <div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Edit User</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update_user">
                        <input type="hidden" name="user_id" id="editUserId">
                        
                        <div class="mb-3">
                            <label class="form-label">Username</label>
                            <input type="text" class="form-control" id="editUsername" readonly>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Email</label>
                            <input type="email" class="form-control" id="editEmail" readonly>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Balance</label>
                            <input type="number" step="0.01" class="form-control" name="balance" id="editBalance" required>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" name="is_active" id="editIsActive">
                            <label class="form-check-label" for="editIsActive">Active</label>
                        </div>
                        
                        <div class="mb-3 form-check">
                            <input type="checkbox" class="form-check-input" name="is_admin" id="editIsAdmin">
                            <label class="form-check-label" for="editIsAdmin">Admin</label>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Save changes</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Add Stock Modal -->
    <div class="modal fade" id="addStockModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Add New Stock</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="add_stock">
                        
                        <div class="mb-3">
                            <label class="form-label">Stock Symbol</label>
                            <input type="text" class="form-control" name="symbol" required maxlength="10">
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Company Name</label>
                            <input type="text" class="form-control" name="name" required>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Current Price</label>
                            <input type="number" step="0.01" class="form-control" name="price" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Add Stock</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <!-- Edit Stock Price Modal -->
    <div class="modal fade" id="editStockModal" tabindex="-1" aria-hidden="true">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Update Stock Price</h5>
                    <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <input type="hidden" name="action" value="update_stock_price">
                        <input type="hidden" name="stock_id" id="editStockId">
                        
                        <div class="mb-3">
                            <label class="form-label">Stock Symbol</label>
                            <input type="text" class="form-control" id="editStockSymbol" readonly>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Company Name</label>
                            <input type="text" class="form-control" id="editStockName" readonly>
                        </div>
                        
                        <div class="mb-3">
                            <label class="form-label">Current Price</label>
                            <input type="number" step="0.01" class="form-control" name="new_price" id="editStockPrice" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-bs-dismiss="modal">Close</button>
                        <button type="submit" class="btn btn-primary">Update Price</button>
                    </div>
                </form>
            </div>
        </div>
    </div>

    <script 