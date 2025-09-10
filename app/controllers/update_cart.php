<?php
session_start();
require_once('../../config/db.php');

if (!isset($_SESSION['UserID'])) {
    header("Location: /ebrew-cafe/public/login.php");
    exit;
}

$userID = $_SESSION['UserID'];
$cartID = intval($_POST['cart_id']);
$itemID = intval($_POST['item_id']);
$action = $_POST['action']; // 'increment' or 'decrement'

// Get current quantity
$res = $conn->query("SELECT Quantity FROM cart_items WHERE CartID = $cartID AND ItemID = $itemID");
if (!$res || $res->num_rows === 0) {
    header("Location: /ebrew-cafe/public/cart.php");
    exit;
}

$current = intval($res->fetch_assoc()['Quantity']);

// Only update if valid
if ($action === 'increment') {
    $newQty = $current + 1;
} elseif ($action === 'decrement') {
    $newQty = max(1, $current - 1); // Never below 1
} else {
    $newQty = $current;
}

// Update (but never delete)
$stmt = $conn->prepare("UPDATE cart_items SET Quantity = ? WHERE CartID = ? AND ItemID = ?");
$stmt->bind_param("iii", $newQty, $cartID, $itemID);
$stmt->execute();
$stmt->close();

header("Location: /ebrew-cafe/public/cart.php");
exit;
