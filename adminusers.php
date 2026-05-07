<?php
session_start();

$conn = new mysqli('localhost', 'root', '', 'stock_market');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Check login and admin access
if (!isset($_SESSION['user'])) {
    header("Location: login5.php");
    exit();
}

$isAdmin = ($_SESSION['user']['username'] === 'admin' && $_SESSION['user']['email'] === 'admin@admin.com') 
            || (isset($_SESSION['user']['is_admin']) && $_SESSION['user']['is_admin'] === true);

if (!$isAdmin) {
    header("Location: ds4.php");
    exit();
}

$message = '';
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['action'])) {
    if ($_POST['action'] === 'update_user') {
        $user_id = intval($_POST['user_id']);
        $balance = floatval($_POST['balance']);
        $is_active = isset($_POST['is_active']) ? 1 : 0;
        $is_admin = isset($_POST['is_admin']) ? 1 : 0;

        $stmt = $conn->prepare("UPDATE users SET balance = ?, is_active = ?, is_admin = ? WHERE user_id = ?");
        $stmt->bind_param("diii", $balance, $is_active, $is_admin, $user_id);
        $message = $stmt->execute() ? "User updated successfully!" : "Error updating user: " . $conn->error;
    } elseif ($_POST['action'] === 'delete_user') {
        $user_id = intval($_POST['user_id']);
        $stmt = $conn->prepare("DELETE FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $user_id);
        $message = $stmt->execute() ? "User deleted successfully!" : "Error deleting user: " . $conn->error;
    }
}

$users = $conn->query("SELECT * FROM users ORDER BY created_at DESC");
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="UTF-8" />
    <meta name="viewport" content="width=device-width, initial-scale=1" />
    <title>Admin Users</title>
    <link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
    <link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" />
    <style>
        /* Copy styles from admin2.php for background, sidebar, main content, tables, cards etc. */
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
        ::-webkit-scrollbar { width: 8px; background: #1e293b; }
        ::-webkit-scrollbar-thumb { background: #334155; border-radius: 4px; }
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
                    <li class="nav-item"><a class="nav-link active" href="adminusers.php"><i class="bi bi-people me-2"></i>Users</a></li>
                    <li class="nav-item"><a class="nav-link" href="adminstocks.php"><i class="bi bi-graph-up me-2"></i>Stocks</a></li>
                    <li class="nav-item"><a class="nav-link" href="stockpricechange.php"><i class="bi bi-graph-up me-2"></i>Stocks Price</a></li>
                    <li class="nav-item"><a class="nav-link" href="admintransactions.php"><i class="bi bi-cash-stack me-2"></i>Transactions</a></li>
                    <li class="nav-item mt-4"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
                </ul>
            </div>
        </div>

        <!-- Main Content -->
        <div class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
            <div class="d-flex justify-content-between align-items-center pt-3 pb-2 mb-3 border-bottom">
                <h1 class="h2">User Management</h1>
            </div>

            <?php if ($message): ?>
                <div class="alert alert-<?= strpos($message, 'Error') === false ? 'success' : 'danger' ?> alert-dismissible fade show" role="alert">
                    <?= htmlspecialchars($message) ?>
                    <button type="button" class="btn-close" data-bs-dismiss="alert" aria-label="Close"></button>
                </div>
            <?php endif; ?>

            <div class="card mb-4">
                <div class="card-body table-responsive">
                    <table class="table table-striped table-hover align-middle">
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
                            <?php while ($user = $users->fetch_assoc()): ?>
                            <tr>
                                <td><?= htmlspecialchars($user['user_id']) ?></td>
                                <td><?= htmlspecialchars($user['username']) ?></td>
                                <td><?= htmlspecialchars($user['email']) ?></td>
                                <td>$<?= number_format($user['balance'], 2) ?></td>
                                <td><span class="badge bg-<?= $user['is_active'] ? 'success' : 'danger' ?>"><?= $user['is_active'] ? 'Active' : 'Inactive' ?></span></td>
                                <td><span class="badge bg-<?= $user['is_admin'] ? 'warning' : 'secondary' ?>"><?= $user['is_admin'] ? 'Yes' : 'No' ?></span></td>
                                <td>
                                    <button class="btn btn-sm btn-outline-primary" 
                                    data-bs-toggle="modal" 
                                    data-bs-target="#editUserModal"
                                    data-user='<?= json_encode($user) ?>'>
                                        <i class="bi bi-pencil"></i>
                                    </button>
                                    <form method="POST" style="display:inline;">
                                        <input type="hidden" name="action" value="delete_user" />
                                        <input type="hidden" name="user_id" value="<?= $user['user_id'] ?>" />
                                        <button type="submit" class="btn btn-sm btn-outline-danger" onclick="return confirm('Delete this user?')">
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
</div>

<!-- Edit User Modal -->
<div class="modal fade" id="editUserModal" tabindex="-1" aria-hidden="true">
    <div class="modal-dialog">
        <form method="POST" class="modal-content">
            <div class="modal-header">
                <h5 class="modal-title">Edit User</h5>
                <button type="button" class="btn-close" data-bs-dismiss="modal" aria-label="Close"></button>
            </div>
            <div class="modal-body">
                <input type="hidden" name="action" value="update_user" />
                <input type="hidden" name="user_id" id="editUserId" />
                <div class="mb-3">
                    <label for="editUsername" class="form-label">Username</label>
                    <input type="text" class="form-control" id="editUsername" readonly />
                </div>
                <div class="mb-3">
                    <label for="editEmail" class="form-label">Email</label>
                    <input type="email" class="form-control" id="editEmail" readonly />
                </div>
                <div class="mb-3">
                    <label for="editBalance" class="form-label">Balance</label>
                    <input type="number" step="0.01" class="form-control" name="balance" id="editBalance" required />
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" name="is_active" id="editIsActive" />
                    <label class="form-check-label" for="editIsActive">Active</label>
                </div>
                <div class="form-check mb-3">
                    <input type="checkbox" class="form-check-input" name="is_admin" id="editIsAdmin" />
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

<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
<script>
    var editUserModal = document.getElementById('editUserModal');
    editUserModal.addEventListener('show.bs.modal', function (event) {
        var button = event.relatedTarget;
        var user = JSON.parse(button.getAttribute('data-user'));

        document.getElementById('editUserId').value = user.user_id;
        document.getElementById('editUsername').value = user.username;
        document.getElementById('editEmail').value = user.email;
        document.getElementById('editBalance').value = user.balance;
        document.getElementById('editIsActive').checked = (user.is_active == 1);
        document.getElementById('editIsAdmin').checked = (user.is_admin == 1);
    });
</script>
</body>
</html>