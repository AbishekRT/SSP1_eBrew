<?php include('../app/views/partials/header.php'); ?>

<div class="max-w-xl mx-auto mt-12 bg-white p-6 shadow rounded-xl">
        <h2 class="text-2xl font-bold mb-6">Edit Product</h2>
        <form action="edit_product.php" method="POST" enctype="multipart/form-data" class="space-y-4">
                <input type="hidden" name="id" value="<?= $product['ItemID'] ?>">
                <div><label>Name</label><input type="text" name="name" value="<?= htmlspecialchars($product['Name']) ?>"
                                required class="w-full p-2 border rounded"></div>
                <div><label>Description</label><textarea name="description" required
                                class="w-full p-2 border rounded"><?= htmlspecialchars($product['Description']) ?></textarea>
                </div>
                <div><label>Price (Rs.)</label><input type="number" step="0.01" name="price"
                                value="<?= htmlspecialchars($product['Price']) ?>" required
                                class="w-full p-2 border rounded"></div>
                <div><label>Tasting Notes</label><textarea name="tasting_notes"
                                class="w-full p-2 border rounded"><?= htmlspecialchars($product['TastingNotes']) ?></textarea>
                </div>
                <div><label>Shipping & Returns</label><textarea name="shipping_returns"
                                class="w-full p-2 border rounded"><?= htmlspecialchars($product['ShippingAndReturns']) ?></textarea>
                </div>
                <div><label>Roast Date</label><input type="date" name="roast_date"
                                value="<?= htmlspecialchars($product['RoastDates']) ?>"
                                class="w-full p-2 border rounded"></div>
                <div><label>Replace Image (optional)</label><input type="file" name="image"
                                class="w-full p-2 border rounded">
                </div>
                <button type="submit" class="bg-blue-600 hover:bg-blue-700 text-white px-4 py-2 rounded">Update
                        Product</button>
        </form>
</div>

<?php include('../app/views/partials/footer.php'); ?>