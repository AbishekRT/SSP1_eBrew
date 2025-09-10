<?php include('../app/views/partials/header.php'); ?>
<?php include('../config/db.php'); ?>


<?php
if (!isset($_GET['id'])) {
    echo "<p class='text-center text-red-600'>Product not found.</p>";
    include('../app/views/partials/footer.php');
    exit;
}

$productID = intval($_GET['id']);
$sql = "SELECT * FROM items WHERE ItemID = $productID";
$result = $conn->query($sql);

if (!$result || $result->num_rows === 0) {
    echo "<p class='text-center text-red-600'>Product not found.</p>";
    include('../app/views/partials/footer.php');
    exit;
}

$product = $result->fetch_assoc();
?>

<main class="max-w-7xl mx-auto px-6 py-10 grid grid-cols-1 md:grid-cols-2 gap-10">
    <!-- Product Image -->
    <div class="flex justify-center items-start">
        <img src="<?= htmlspecialchars($product['Image']) ?>" alt="<?= htmlspecialchars($product['Name']) ?>"
            class="w-full max-w-xs object-cover">
    </div>

    <!-- Product Details -->
    <div class="space-y-6">
        <div>
            <h1 class="text-2xl font-semibold text-gray-900"><?= htmlspecialchars($product['Name']) ?></h1>
            <p class="text-lg font-medium text-gray-800 mt-1">Rs.<?= htmlspecialchars($product['Price']) ?></p>
        </div>

        <p class="text-gray-700 leading-relaxed"><?= nl2br(htmlspecialchars($product['Description'])) ?></p>

        <hr class="border-gray-300">

        <div class="space-y-4 text-sm text-gray-700">
            <div>
                <p class="font-bold">Taste Notes</p>
                <p><?= nl2br(htmlspecialchars($product['TastingNotes'])) ?></p>
            </div>
            <div>
                <p class="font-bold">Shipping and Returns</p>
                <p><?= nl2br(htmlspecialchars($product['ShippingAndReturns'])) ?></p>
            </div>
            <div>
                <p class="font-bold">Roast Date</p>
                <p><?= htmlspecialchars($product['RoastDates']) ?></p>
            </div>
        </div>

        <!-- Quantity and Buy Form -->
        <form action="/ebrew-cafe/app/controllers/add_to_cart.php" method="POST"
            class="flex items-center space-x-4 mt-6">
            <div class="flex items-center border border-gray-300 rounded">
                <button type="button" class="px-3 py-2 text-xl font-bold text-gray-800 hover:bg-gray-100"
                    onclick="changeQuantity(-1)">−</button>
                <input type="text" name="quantity" id="quantity" value="1" readonly
                    class="w-10 text-center text-lg font-semibold border-l border-r border-gray-300">
                <button type="button" class="px-3 py-2 text-xl font-bold text-gray-800 hover:bg-gray-100"
                    onclick="changeQuantity(1)">+</button>
            </div>
            <input type="hidden" name="product_id" value="<?= $product['ItemID'] ?>">
            <input type="hidden" name="product_name" value="<?= htmlspecialchars($product['Name']) ?>">
            <input type="hidden" name="price" value="<?= $product['Price'] ?>">
            <button type="submit" class="bg-[#cc0000] hover:bg-[#a30000] text-white font-semibold px-6 py-2 rounded">
                Buy Now
            </button>
        </form>
    </div>
</main>

<script>
    function changeQuantity(delta) {
        const qtyInput = document.getElementById('quantity');
        let qty = parseInt(qtyInput.value);
        qty = isNaN(qty) ? 1 : qty + delta;
        if (qty < 1) qty = 1;
        qtyInput.value = qty;
    }
</script>

<?php include('../app/views/partials/footer.php'); ?>