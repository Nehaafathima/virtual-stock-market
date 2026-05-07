<?php
$conn = new mysqli('localhost', 'root', '', 'stock_market_game');
$message = "";
$currentPrice = 0;
$stock_id = 0;
// If a stock selected, fetch current price
if (isset($_POST['stock_id_select'])) {
    $stock_id = intval($_POST['stock_id_select']);
    $stmt = $conn->prepare("SELECT current_price FROM stocks WHERE stock_id = ?");
    $stmt->bind_param("i", $stock_id);
    $stmt->execute();
    $stmt->bind_result($currentPrice);
    $stmt->fetch();
    $stmt->close();
}
// If form submitted to update price
if (isset($_POST['stock_id_update']) && isset($_POST['new_price'])) {
    $stock_id = intval($_POST['stock_id_update']);
    $new_price = floatval($_POST['new_price']);
    $stmt = $conn->prepare("UPDATE stocks SET current_price = ? WHERE stock_id = ?");
    $stmt->bind_param("di", $new_price, $stock_id);
    if ($stmt->execute()) {
        $message = "Stock price updated successfully!";
        $currentPrice = $new_price;
    } else {
        $message = "Failed to update stock price: " . $stmt->error;
    }
    $stmt->close();
}
// Fetch all stocks for dropdown
$stocks = $conn->query("SELECT stock_id, symbol, name FROM stocks ORDER BY symbol");
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>Update Stock Price</title>
<link href="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/css/bootstrap.min.css" rel="stylesheet" />
<link rel="stylesheet" href="https://cdn.jsdelivr.net/npm/bootstrap-icons@1.10.0/font/bootstrap-icons.css" />
<style>
body {
  background: #121826;
  color: #cbd5e1;
  font-family: 'Inter', sans-serif;
  margin: 0;
  padding: 0;
  overflow-x: hidden;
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
  display: block;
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
h2 {
  margin-bottom: 20px;
  color: #60a5fa;
  text-align: left;
}

label {
  display: block;
  margin-bottom: 8px;
  font-weight: 600;
  color: #60a5fa;
}

select, input[type=number] {
  width: 100%;
  padding: 10px;
  border-radius: 8px;
  border: 1px solid #334155;
  background: #0f172a;
  color: #cbd5e1;
  font-size: 1rem;
  margin-bottom: 20px;
  transition: border-color 0.3s ease;
}

select:hover, select:focus,
input[type=number]:hover, input[type=number]:focus {
  border-color: #3b82f6;
  outline: none;
  background: #1e293b;
}

button {
  background: #3b82f6;
  color: white;
  padding: 12px 0;
  width: 100%;
  border: none;
  border-radius: 8px;
  font-size: 1.1rem;
  cursor: pointer;
  font-weight: 600;
}

button:hover {
  background: #2563eb;
}

.message {
  margin-bottom: 15px;
  padding: 10px;
  border-radius: 6px;
  background: #166534;
  color: #a7f3d0;
  text-align: center;
}

</style>
<script>
function submitSelect() {
  document.getElementById('stockFormSelect').submit();
}
</script>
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
          <li class="nav-item"><a class="nav-link active" href="stockpricechange"><i class="bi bi-graph-up me-2"></i>Stocks Price</a></li>
          <li class="nav-item"><a class="nav-link" href="admintransactions.php"><i class="bi bi-cash-stack me-2"></i>Transactions</a></li>
          <li class="nav-item mt-4"><a class="nav-link text-danger" href="logout.php"><i class="bi bi-box-arrow-right me-2"></i>Logout</a></li>
        </ul>
      </div>
    </div>

    <!-- Main content -->
    <main class="col-md-9 ms-sm-auto col-lg-10 px-md-4 main-content">
      <h2>Update Stock Price</h2>

      <?php if ($message): ?>
        <div class="message"><?= htmlspecialchars($message) ?></div>
      <?php endif; ?>

      <!-- Form to select stock and fetch current price -->
      <form method="post" id="stockFormSelect">
        <label for="stock_id_select">Select Stock</label>
        <select name="stock_id_select" id="stock_id_select" onchange="submitSelect()" required>
          <option value="" disabled <?= $stock_id == 0 ? 'selected' : '' ?>>Choose a stock</option>
          <?php foreach($stocks as $stock): ?>
            <option value="<?= $stock['stock_id'] ?>" <?= $stock['stock_id'] == $stock_id ? 'selected' : '' ?>>
              <?= htmlspecialchars($stock['symbol'] . ' - ' . $stock['name']) ?>
            </option>
          <?php endforeach; ?>
        </select>
      </form>

      <?php if ($stock_id > 0): ?>
      <!-- Form to update price -->
      <form method="post" id="stockFormUpdate">
        <input type="hidden" name="stock_id_update" value="<?= $stock_id ?>" />
        <label>Current Price</label>
        <input type="number" value="<?= $currentPrice ?>" disabled />
        <label>New Price</label>
        <input type="number" step="0.01" min="0" name="new_price" placeholder="Enter new price" required />
        <button type="submit">Update Price</button>
      </form>
      <?php endif; ?>

    </main>
  </div>
</div>
<script src="https://cdn.jsdelivr.net/npm/bootstrap@5.3.0/dist/js/bootstrap.bundle.min.js"></script>
</body>