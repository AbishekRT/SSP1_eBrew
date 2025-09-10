<?php
require_once('../../config/db.php');

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cartID = intval($_POST['cart_id']);
    $itemID = intval($_POST['item_id']);

    if ($cartID && $itemID) {
        $stmt = $conn->prepare("DELETE FROM cart_items WHERE CartID = ? AND ItemID = ?");
        $stmt->bind_param("ii", $cartID, $itemID);
        $stmt->execute();
        $stmt->close();
    }
}

header("Location: /ebrew-cafe/public/cart.php");
exit;
