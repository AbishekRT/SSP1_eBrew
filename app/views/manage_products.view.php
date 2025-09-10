<?php include('../app/views/partials/header.php'); ?>

<div class="max-w-7xl mx-auto px-6 py-12 grid grid-cols-1 lg:grid-cols-3 gap-8">
    <!-- Add Product Form -->
    <div class="lg:col-span-1 bg-white p-6 rounded-xl shadow-md">
        <h2 class="text-2xl font-bold mb-6">Add New Product</h2>
        <form action="manage_products.php" method="POST" enctype="multipart/form-data" class="space-y-4">
            <div>
                <label class="block text-sm mb-1">Name</label>
                <input name="name" type="text" required class="w-full p-2 border rounded" />
            </div>
            <div>
                <label class="block text-sm mb-1">Description</label>
                <textarea name="description" rows="3" required class="w-full p-2 border rounded"></textarea>
            </div>
            <div>
                <label class="block text-sm mb-1">Price (Rs.)</label>
                <input name="price" type="number" step="0.01" required class="w-full p-2 border rounded" />
            </div>
            <div>
                <label class="block text-sm mb-1">Tasting Notes</label>
                <textarea name="tasting_notes" rows="2" class="w-full p-2 border rounded"></textarea>
            </div>
            <div>
                <label class="block text-sm mb-1">Shipping & Returns</label>
                <textarea name="shipping_returns" rows="2" class="w-full p-2 border rounded"></textarea>
            </div>
            <div>
                <label class="block text-sm mb-1">Roast Date</label>
                <input name="roast_date" type="date" class="w-full p-2 border rounded" />
            </div>
            <div>
                <label class="block text-sm mb-1">Image</label>
                <input name="image" type="file" accept="image/*" class="w-full p-2 border rounded" />
            </div>
            <button type="submit" class="w-full bg-green-600 hover:bg-green-700 text-white p-2 rounded font-semibold">
                Add Product
            </button>
        </form>
    </div>

    <!-- Display Products -->
    <div class="lg:col-span-2">
        <h2 class="text-2xl font-bold mb-6">Existing Products</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <?php foreach ($products as $p): ?>
                <div class="bg-white rounded-xl shadow p-4 flex flex-col">
                    <img src="<?= htmlspecialchars($p['Image'] ?: '/assets/images/placeholder.png') ?>"
                        alt="<?= htmlspecialchars($p['Name']) ?>" class="h-40 w-full object-cover rounded mb-4">
                    <h3 class="font-semibold text-lg"><?= htmlspecialchars($p['Name']) ?></h3>
                    <p class="text-sm text-gray-600 mb-2 truncate"><?= htmlspecialchars($p['Description']) ?></p>
                    <p class="font-bold mb-4">Rs.<?= number_format($p['Price'], 2) ?></p>
                    <div class="mt-auto flex justify-between text-sm">
                        <a href="edit_product.php?id=<?= $p['ItemID'] ?>" class="text-blue-600 hover:underline">Edit</a>
                        <a href="delete_product.php?id=<?= $p['ItemID'] ?>"
                            onclick="return confirm('Delete <?= htmlspecialchars($p['Name']) ?>?')"
                            class="text-red-600 hover:underline">Delete</a>
                    </div>
                </div>
            <?php endforeach; ?>
        </div>
    </div>
</div>

<?php include('../app/views/partials/footer.php'); ?>


