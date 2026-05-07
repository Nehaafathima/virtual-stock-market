<?php
session_start();
if (!isset($_SESSION['user_id'])) {
    header("Location: login5.php");
    exit;
}

$userId = $_SESSION['user_id'];

$conn = new mysqli('localhost', 'root', '', 'stock_market');
if ($conn->connect_error) {
    die("Database connection failed: " . $conn->connect_error);
}

$stmt = $conn->prepare("SELECT username, email, first_name, last_name, balance, created_at, last_login FROM users WHERE user_id = ?");
$stmt->bind_param("i", $userId);
$stmt->execute();
$stmt->store_result();

if ($stmt->num_rows === 0) {
    echo "User not found.";
    exit;
}

$stmt->bind_result($username, $email, $firstName, $lastName, $balance, $createdAt, $lastLogin);
$stmt->fetch();
$stmt->close();
$conn->close();
?>
<!DOCTYPE html>
<html lang="en">
<head>
<meta charset="UTF-8" />
<meta name="viewport" content="width=device-width, initial-scale=1" />
<title>My Profile - StockView</title>
<link href="https://fonts.googleapis.com/css2?family=Inter:wght@400;600;700&display=swap" rel="stylesheet" />
<style>
body {
    font-family: 'Inter', sans-serif;
    /* Updated background with fixed image and overlay */
    background: linear-gradient(rgba(18, 24, 38, 0.9), rgba(18, 24, 38, 0.9)), 
    url("https://wallpapers.com/images/hd/trading-wallpaper-pzxzko57qdeqory9.jpg") center/cover fixed; 
    color: #cbd5e1;
    margin: 0;
    padding: 0; /* Remove padding from body */
    min-height: 100vh;
    display: flex;
    justify-content: center;
    align-items: center; /* Center content vertically */
}

/* --- Back Button FIXED to Background Top Left --- */
.back-button {
    position: fixed; /* Anchors it to the viewport/background */
    top: 25px;
    left: 25px;
    z-index: 1000;
    
    /* Styling from your original code, adjusted for fixed position */
    display: inline-block;
    padding: 10px 24px;
    background-color: #3b82f6;
    color: white;
    font-weight: 700;
    border-radius: 10px;
    text-decoration: none;
    font-size: 1.1rem;
    transition: background-color 0.3s ease, transform 0.2s;
    box-shadow: 0 4px 10px rgba(0,0,0,0.5);
}

.back-button:hover {
    background-color: #2563eb;
    transform: translateY(-1px);
}

.profile-container {
    max-width: 480px;
    width: 90%;
    margin: 40px auto; /* Allows content to flow around fixed button */
    background: #1e293b; 
    border-radius: 15px;
    box-shadow: 0 12px 30px rgba(0,0,0,0.75);
    padding: 40px 35px;
}

h2 {
    font-size: 2.4rem;
    font-weight: 700;
    color: #60a5fa;
    margin-bottom: 36px;
    border-bottom: 4px solid #2563eb;
    padding-bottom: 12px;
    text-align: center;
}

.profile-row {
    margin-bottom: 28px;
    padding-left: 5px; /* Slight padding for visual separation */
    border-left: 3px solid #334155;
}

.profile-label {
    font-size: 1rem;
    color: #94a3b8;
    text-transform: uppercase;
    letter-spacing: 0.06em;
    font-weight: 600;
}

.profile-value {
    margin-top: 5px; /* Reduced margin */
    font-size: 1.3rem;
    font-weight: 700;
    color: #e0e7ff;
    word-wrap: break-word;
}

.balance {
    font-size: 1.8rem;
    color: #22c55e;
}

.logout {
    margin-top: 40px;
    text-align: center;
}

.logout a {
    color: #ef4444; 
    font-weight: 700;
    text-decoration: none;
    font-size: 1.1rem;
    padding: 12px 24px;
    border: 2px solid #ef4444;
    border-radius: 12px;
    display: inline-block;
    transition: all 0.3s ease;
}

.logout a:hover {
    background-color: #ef4444;
    color: #fff;
    box-shadow: 0 0 15px rgba(239, 68, 68, 0.5);
}

/* Removed .back-button-container as the button is now fixed */

@media (max-width: 480px) {
    .profile-container {
        padding: 30px 20px;
    }
    h2 {
        font-size: 2rem;
    }
    .profile-value {
        font-size: 1.1rem;
    }
    .back-button {
        top: 15px;
        left: 15px;
        padding: 8px 16px;
        font-size: 1rem;
    }
}

</style>
</head>
<body>

<!-- MOVED: The back button is placed directly inside the body and uses fixed positioning -->
<a href="ds4.php" class="back-button">← Back</a>

<div class="profile-container">
    <h2>My Profile</h2>
    <div class="profile-row">
      <div class="profile-label">Username</div>
      <div class="profile-value"><?= htmlspecialchars($username) ?></div>
    </div>
    <div class="profile-row">
      <div class="profile-label">Full Name</div>
      <div class="profile-value"><?= htmlspecialchars($firstName) ?> <?= htmlspecialchars($lastName) ?></div>
    </div>
    <div class="profile-row">
      <div class="profile-label">Email</div>
      <div class="profile-value"><?= htmlspecialchars($email) ?></div>
    </div>
    <div class="profile-row">
      <div class="profile-label">Available Balance</div>
      <div class="profile-value balance">₹<?= number_format($balance, 2) ?></div>
    </div>
    <div class="profile-row">
      <div class="profile-label">Registered On</div>
      <div class="profile-value"><?= htmlspecialchars($createdAt) ?></div>
    </div>
    <div class="profile-row">
      <div class="profile-label">Last Login</div>
      <div class="profile-value"><?= htmlspecialchars($lastLogin) ?></div>
    </div>

    <!-- Removed original back button container -->

    <div class="logout">
      <a href="logout.php">Logout</a>
    </div>
</div>
</body>
</html>