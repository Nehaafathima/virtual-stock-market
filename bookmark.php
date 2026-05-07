<?php
session_start();
if (!isset($_SESSION['user_id']) || empty($_POST['stock_id'])) {
    header("Location: search3.php");
    exit;
}

$userId = $_SESSION['user_id'];
$stockId = intval($_POST['stock_id']);

$conn = new mysqli('localhost', 'root', '', 'stock_market');

if (isset($_POST['add_bookmark'])) {
    $stmt = $conn->prepare("INSERT IGNORE INTO watchlists (user_id, stock_id, date_added) VALUES (?, ?, NOW())");
    $stmt->bind_param("ii", $userId, $stockId);
    $stmt->execute();
    $stmt->close();
} elseif (isset($_POST['remove_bookmark'])) {
    $stmt = $conn->prepare("DELETE FROM watchlists WHERE user_id = ? AND stock_id = ?");
    $stmt->bind_param("ii", $userId, $stockId);
    $stmt->execute();
    $stmt->close();
}
$conn->close();
header("Location: " . $_SERVER['HTTP_REFERER']);
exit;