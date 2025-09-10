<?php
session_start();
require_once('../../config/db.php');

if (!isset($_SESSION['UserID'])) {
    header("Location: /ebrew-cafe/public/login.php");
    exit;
}

$userID = $_SESSION['UserID'];
$productID = intval($_POST['product_id']);
$quantity = intval($_POST['quantity']);

// 1. Check if user has a cart, if not, create one
$cartCheck = $conn->query("SELECT CartID FROM carts WHERE UserID = $userID");
if ($cartCheck->num_rows === 0) {
    $conn->query("INSERT INTO carts (UserID) VALUES ($userID)");
    $cartID = $conn->insert_id;
} else {
    $cartRow = $cartCheck->fetch_assoc();
    $cartID = $cartRow['CartID'];
}

// 2. Check if the item is already in cart
$itemCheck = $conn->query("SELECT Quantity FROM cart_items WHERE CartID = $cartID AND ItemID = $productID");

if ($itemCheck->num_rows > 0) {
    // Update quantity
    $conn->query("UPDATE cart_items SET Quantity = Quantity + $quantity WHERE CartID = $cartID AND ItemID = $productID");
} else {
    // Insert new item
    $conn->query("INSERT INTO cart_items (CartID, ItemID, Quantity) VALUES ($cartID, $productID, $quantity)");
}

header("Location: /ebrew-cafe/public/cart.php");
exit;
