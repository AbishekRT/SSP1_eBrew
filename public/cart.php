<?php
session_start();
require_once('../config/db.php');
include('../app/views/partials/header.php');

if (!isset($_SESSION['UserID'])) {
    header("Location: /ebrew-cafe/public/login.php");
    exit;
}

$userID = $_SESSION['UserID'];
$cartRes = $conn->query("SELECT CartID FROM carts WHERE UserID = $userID");
$cartID = ($cartRes && $cartRes->num_rows) ? $cartRes->fetch_assoc()['CartID'] : null;

$cartItems = [];
$subtotal = 0.00;

if ($cartID) {
    $sql = "
      SELECT i.ItemID, i.Name, i.Price, i.Image, ci.Quantity
      FROM cart_items ci
      JOIN items i ON ci.ItemID = i.ItemID
      WHERE ci.CartID = $cartID
    ";
    $res = $conn->query($sql);
    while ($row = $res->fetch_assoc()) {
        $cartItems[] = $row;
        $subtotal += $row['Price'] * $row['Quantity'];
    }
}
?>

<div class="max-w-7xl mx-auto px-4 py-12">
    <h2 class="text-3xl font-bold mb-8">Your Cart</h2>

    <?php if (empty($cartItems)): ?>
        <div class="flex flex-col items-center justify-center text-center py-20 px-4 bg-gray-50 rounded-lg shadow-sm">
            <img src="https://cdn-icons-png.flaticon.com/512/2038/2038854.png" alt="Empty Cart"
                class="w-28 h-28 mb-6 opacity-80">
            <h2 class="text-3xl font-bold text-yellow-900 mb-2">Your Cart is Empty</h2>
            <p class="text-gray-600 mb-6 max-w-md">Looks like you haven’t added anything to your cart yet. Discover our
                handcrafted coffee selections and start building your perfect brew!</p>
            <a href="/ebrew-cafe/public/products.php"
                class="bg-blue-600 hover:bg-blue-700 text-white px-6 py-3 rounded text-sm font-semibold transition">
                Explore Products
            </a>
        </div>
    <?php else: ?>

        <div class="grid lg:grid-cols-3 gap-8">
            <!-- Cart Items -->
            <div class="lg:col-span-2 space-y-6">
                <?php foreach ($cartItems as $item): ?>
                    <div class="flex flex-col md:flex-row items-center justify-between border rounded-lg p-4 shadow-sm">
                        <!-- Image + Name -->
                        <div class="flex items-center gap-4 w-full md:w-1/3 mb-4 md:mb-0">
                            <img src="<?= htmlspecialchars($item['Image']) ?>" alt="<?= htmlspecialchars($item['Name']) ?>"
                                class="w-16 h-16 object-cover border rounded">
                            <p class="font-semibold"><?= htmlspecialchars($item['Name']) ?></p>
                        </div>

                        <!-- Price -->
                        <p class="font-bold text-xl text-center w-full md:w-1/3 mb-4 md:mb-0">
                            Rs.<?= number_format($item['Price'], 2) ?>
                        </p>

                        <!-- Qty controls + Delete -->
                        <div class="flex justify-center md:justify-end items-center space-x-2 w-full md:w-1/3">
                            <!-- Decrement -->
                            <form action="/ebrew-cafe/app/controllers/update_cart.php" method="POST">
                                <input type="hidden" name="cart_id" value="<?= $cartID ?>">
                                <input type="hidden" name="item_id" value="<?= $item['ItemID'] ?>">
                                <input type="hidden" name="action" value="decrement">
                                <button type="submit" class="px-3 py-1 rounded bg-gray-200 hover:bg-gray-300 text-lg"
                                    <?= $item['Quantity'] <= 1 ? 'disabled class="opacity-50 cursor-not-allowed px-3 py-1 rounded bg-gray-100 text-lg"' : '' ?>>
                                    −
                                </button>
                            </form>

                            <!-- Quantity -->
                            <span class="px-3"><?= $item['Quantity'] ?></span>

                            <!-- Increment -->
                            <form action="/ebrew-cafe/app/controllers/update_cart.php" method="POST">
                                <input type="hidden" name="cart_id" value="<?= $cartID ?>">
                                <input type="hidden" name="item_id" value="<?= $item['ItemID'] ?>">
                                <input type="hidden" name="action" value="increment">
                                <button type="submit" class="px-3 py-1 rounded bg-gray-200 hover:bg-gray-300 text-lg">+</button>
                            </form>

                            <!-- Delete (Close icon) -->
                            <form action="/ebrew-cafe/app/controllers/delete_cart_item.php" method="POST"
                                onsubmit="return confirm('Are you sure you want to remove this item?');">
                                <input type="hidden" name="cart_id" value="<?= $cartID ?>">
                                <input type="hidden" name="item_id" value="<?= $item['ItemID'] ?>">
                                <button type="submit"
                                    class="p-2 rounded-full bg-red-100 hover:bg-red-200 text-red-600 transition"
                                    title="Remove Item">
                                    <svg xmlns="http://www.w3.org/2000/svg" class="w-5 h-5" fill="none" viewBox="0 0 24 24"
                                        stroke="currentColor" stroke-width="2">
                                        <path stroke-linecap="round" stroke-linejoin="round" d="M6 18L18 6M6 6l12 12" />
                                    </svg>
                                </button>
                            </form>
                        </div>

                    </div>
                <?php endforeach; ?>

                <!-- Subtotal below items on mobile -->
                <div class="block lg:hidden text-right mt-4">
                    <p class="text-lg font-semibold">
                        Subtotal: <span class="text-[#2d0d1c]">Rs.<?= number_format($subtotal, 2) ?></span>
                    </p>
                </div>
            </div>

            <!-- Summary Box -->
            <div class="bg-gray-100 p-6 rounded-lg shadow-md h-fit">
                <h3 class="text-xl font-semibold mb-4">
                    Summary (<?= count($cartItems) ?> item<?= count($cartItems) > 1 ? 's' : '' ?>)
                </h3>

                <div class="flex justify-between mb-2 text-sm">
                    <span>Subtotal</span>
                    <span>Rs.<?= number_format($subtotal, 2) ?></span>
                </div>
                <div class="flex justify-between mb-2 text-sm">
                    <span>Shipping</span><span>–</span>
                </div>
                <div class="flex justify-between mb-4 text-sm">
                    <span>Est. Taxes</span><span>–</span>
                </div>

                <hr class="border-gray-300 mb-4">

                <div class="flex justify-between font-bold text-lg mb-6">
                    <span>Total</span>
                    <span>Rs.<?= number_format($subtotal, 2) ?></span>
                </div>

                <form action="checkout.php" method="GET">
                    <button type="submit"
                        class="w-full bg-blue-600 hover:bg-blue-700 text-white py-2 rounded font-semibold">
                        Checkout
                    </button>
                </form>
            </div>
        </div>
    <?php endif; ?>
</div>

<?php include('../app/views/partials/footer.php'); ?>