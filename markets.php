<?php
session_start();

// Database connection
$conn = new mysqli('localhost', 'root', '', 'stock_market');
if ($conn->connect_error) {
    die("Connection failed: " . $conn->connect_error);
}

// Login check
if (!isset($_SESSION['user_id'])) {
    header("Location: login5.php");
    exit();
}

$userId = $_SESSION['user_id'];
$username = $_SESSION['username'] ?? '';

// Get action and symbol
$action = strtolower($_GET['action'] ?? '');
$symbol = strtoupper(trim($_GET['symbol'] ?? ''));

$message = '';
$error = '';

if (!$symbol || !in_array($action, ['buy', 'sell'])) {
    $error = "Invalid request.";
} else {
    $stmt = $conn->prepare("SELECT stock_id, name, current_price FROM stocks WHERE symbol = ?");
    $stmt->bind_param("s", $symbol);
    $stmt->execute();
    $stockResult = $stmt->get_result();
    $stock = $stockResult->fetch_assoc();
    $stmt->close();

    if (!$stock) {
        $error = "Stock symbol not found.";
    }
}

if (!$error && $_SERVER["REQUEST_METHOD"] === "POST") {
    $qty = (int)($_POST['quantity'] ?? 0);
    if ($qty <= 0) {
        $error = "Please enter a valid quantity.";
    } else {
        $price = $stock['current_price'];
        $totalCost = $qty * $price;

        // Get current balance
        $stmt = $conn->prepare("SELECT balance FROM users WHERE user_id = ?");
        $stmt->bind_param("i", $userId);
        $stmt->execute();
        $stmt->bind_result($balance);
        $stmt->fetch();
        $stmt->close();

        $conn->begin_transaction();

        try {
            if ($action === "buy") {
                if ($balance < $totalCost) {
                    throw new Exception("Insufficient balance. Your available balance is ₹" . number_format($balance, 2));
                }

                $newBalance = $balance - $totalCost;
                $updateBalance = $conn->prepare("UPDATE users SET balance = ? WHERE user_id = ?");
                $updateBalance->bind_param("di", $newBalance, $userId);
                $updateBalance->execute();
                $updateBalance->close();

                $stmt = $conn->prepare("SELECT quantity, average_purchase_price FROM portfolios WHERE user_id=? AND stock_id=?");
                $stmt->bind_param("ii", $userId, $stock['stock_id']);
                $stmt->execute();
                $result = $stmt->get_result();

                if ($row = $result->fetch_assoc()) {
                    $oldQty = $row['quantity'];
                    $oldAvgPrice = $row['average_purchase_price'];
                    $newQty = $oldQty + $qty;
                    $newAvgPrice = (($oldAvgPrice * $oldQty) + ($price * $qty)) / $newQty;

                    $updatePortfolio = $conn->prepare("UPDATE portfolios SET quantity = ?, average_purchase_price = ? WHERE user_id = ? AND stock_id = ?");
                    $updatePortfolio->bind_param("idii", $newQty, $newAvgPrice, $userId, $stock['stock_id']);
                    $updatePortfolio->execute();
                    $updatePortfolio->close();
                } else {
                    $insertPortfolio = $conn->prepare("INSERT INTO portfolios (user_id, stock_id, quantity, average_purchase_price) VALUES (?, ?, ?, ?)");
                    $insertPortfolio->bind_param("iiid", $userId, $stock['stock_id'], $qty, $price);
                    $insertPortfolio->execute();
                    $insertPortfolio->close();
                }

                $insertOrder = $conn->prepare("INSERT INTO orders (user_id, stock_id, symbol, quantity, price, action) VALUES (?, ?, ?, ?, ?, 'buy')");
                $insertOrder->bind_param("iisid", $userId, $stock['stock_id'], $symbol, $qty, $price);
                $insertOrder->execute();
                $insertOrder->close();

                // Insert transaction record
                $transactionType = 'buy';
                $insertTransaction = $conn->prepare("INSERT INTO transactions (user_id, stock_id, transaction_type, quantity, price_per_share, total_amount, transaction_date) VALUES (?, ?, ?, ?, ?, ?, NOW())");
                $insertTransaction->bind_param("iisddd", $userId, $stock['stock_id'], $transactionType, $qty, $price, $totalCost);
                $insertTransaction->execute();
                $insertTransaction->close();

                $message = "Successfully bought {$qty} shares of {$symbol} at ₹" . number_format($price, 2);

            } elseif ($action === "sell") {
                $stmt = $conn->prepare("SELECT quantity FROM portfolios WHERE user_id = ? AND stock_id = ?");
                $stmt->bind_param("ii", $userId, $stock['stock_id']);
                $stmt->execute();
                $stmt->bind_result($currentQty);
                $stmt->fetch();
                $stmt->close();

                if ($currentQty < $qty) {
                    throw new Exception("You cannot sell more shares than you own. You have {$currentQty} shares.");
                }

                $newBalance = $balance + $totalCost;
                $updateBalance = $conn->prepare("UPDATE users SET balance = ? WHERE user_id = ?");
                $updateBalance->bind_param("di", $newBalance, $userId);
                $updateBalance->execute();
                $updateBalance->close();

                $newQty = $currentQty - $qty;

                if ($newQty == 0) {
                    $deletePortfolio = $conn->prepare("DELETE FROM portfolios WHERE user_id = ? AND stock_id = ?");
                    $deletePortfolio->bind_param("ii", $userId, $stock['stock_id']);
                    $deletePortfolio->execute();
                    $deletePortfolio->close();
                } else {
                    $updatePortfolio = $conn->prepare("UPDATE portfolios SET quantity = ? WHERE user_id = ? AND stock_id = ?");
                    $updatePortfolio->bind_param("iii", $newQty, $userId, $stock['stock_id']);
                    $updatePortfolio->execute();
                    $updatePortfolio->close();
                }

                $insertOrder = $conn->prepare("INSERT INTO orders (user_id, stock_id, symbol, quantity, price, action) VALUES (?, ?, ?, ?, ?, 'sell')");
                $insertOrder->bind_param("iisid", $userId, $stock['stock_id'], $symbol, $qty, $price);
                $insertOrder->execute();
                $insertOrder->close();

                // Insert transaction record
                $transactionType = 'sell';
                $insertTransaction = $conn->prepare("INSERT INTO transactions (user_id, stock_id, transaction_type, quantity, price_per_share, total_amount, transaction_date) VALUES (?, ?, ?, ?, ?, ?, NOW())");
                $insertTransaction->bind_param("iisddd", $userId, $stock['stock_id'], $transactionType, $qty, $price, $totalCost);
                $insertTransaction->execute();
                $insertTransaction->close();

                $message = "Successfully sold {$qty} shares of {$symbol} at ₹" . number_format($price, 2);
            }

            $conn->commit();
        } catch (Exception $e) {
            $conn->rollback();
            $error = $e->getMessage();
        }
    }
}

$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<title><?= ucfirst($action) ?> Stock - <?= htmlspecialchars($symbol) ?> | StockView</title>
<link href="https://fonts.googleapis.com/css2?family=Inter&display=swap" rel="stylesheet" />
<style>
body {
  background-color: #121826; /* Deep navy */
  color: #cbd5e1;
  font-family: 'Inter', sans-serif;
  margin: 0;
  padding: 24px 20px;
  min-height: 100vh;
}
.container {
  max-width: 440px;
  margin: 48px auto;
  background: #1e293b;
  padding: 28px 32px;
  border-radius: 14px;
  box-shadow: 0 8px 34px rgba(0,0,0,0.75);
}
h1 {
  color: #60a5fa;
  margin-bottom: 22px;
  font-weight: 700;
  font-size: 2rem;
  border-bottom: 3px solid #2563eb;
  padding-bottom: 10px;
}
.stock-info {
  font-size: 1.2rem;
  margin-bottom: 1.7rem;
  color: #7dd3fc;
}
form label {
  display: block;
  margin: 1.1rem 0 0.4rem;
  font-weight: 600;
  color: #94a3b8;
}
form input[type=number] {
  width: 100%;
  background: #0f172a;
  color: #e0e7ff;
  padding: 0.9rem;
  font-size: 1.12rem;
  border: 1.4px solid #334155;
  border-radius: 8px;
  margin-bottom: 0.5rem;
}
form button {
  margin-top: 1.5rem;
  width: 100%;
  font-size: 1.18rem;
  font-weight: 700;
  padding: 1.09rem;
  border: none;
  border-radius: 8px;
  cursor: pointer;
  background-color: #22c55e;
  color: #f1f5f9;
  transition: background 0.2s, color 0.2s;
}
form button[style*="background-color: #ef4444"] {
  background-color: #ef4444 !important;
}
form button:hover {
  opacity: 0.92;
}
.message {
  margin-top: 1.2rem;
  padding: 1rem;
  border-radius: 7px;
}
.error {
  background: #fee2e2;
  color: #b91c1c;
  border-left: 4px solid #ef4444;
}
.success {
  background: #dcfce7;
  color: #15803d;
  border-left: 4px solid #22c55e;
}
a.back-link {
  display: block;
  margin-top: 1.6rem;
  color: #3b82f6;
  text-decoration: none;
  font-weight: 500;
}
a.back-link:hover {
  text-decoration: underline;
}
@media (max-width: 600px) {
  .container {
    padding: 13px 7px;
  }
  h1 { font-size: 1.2rem; }
  form label,
  .stock-info { font-size: 0.97rem; }
}

</style>
</head>
<body>
<div class="container">
<?php if ($error): ?>
<div class="message error"><?= htmlspecialchars($error) ?></div>
<a href="search3.php" class="back-link">&larr; Back to search</a>
<?php elseif (!$stock): ?>
<div class="message error">Invalid stock symbol.</div>
<a href="search3.php" class="back-link">&larr; Back to search</a>
<?php else: ?>
<h1><?= ucfirst($action) ?> Stock: <?= htmlspecialchars($stock['name']) ?> (<?= htmlspecialchars($symbol) ?>)</h1>
<div class="stock-info">Current Price: ₹<?= number_format($stock['current_price'], 2) ?></div>
<?php if ($message): ?>
<div class="message success"><?= htmlspecialchars($message) ?></div>
<?php endif; ?>
<form method="post" autocomplete="off">
<label for="quantity">Quantity:</label>
<input type="number" id="quantity" name="quantity" min="1" required />
<button type="submit"><?= ucfirst($action) ?> Now</button>
</form>
<a href="search3.php?symbol=<?= urlencode($symbol) ?>" class="back-link">&larr; Back to stock details</a>
<?php endif; ?>
</div>
</body>
</html>