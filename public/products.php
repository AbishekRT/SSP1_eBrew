<?php include('../app/views/partials/header.php'); ?>
<?php include('../config/db.php'); ?>

<!-- Hero Banner -->
<div class="relative w-full h-80 sm:h-[500px]">
    <img src="/ebrew-cafe/assets/images/B1.png" alt="Hero Image" class="w-full h-full object-cover">
    <div class="absolute inset-0 bg-black/40 flex items-center justify-center">
        <div class="text-center text-white px-4">
            <h1 class="text-3xl sm:text-5xl font-bold">Ebrew Café</h1>
            <p class="text-lg mt-2">Handpicked brews, delivered with care</p>
        </div>
    </div>
</div>

<!-- Product Sections -->
<section class="max-w-7xl mx-auto px-6 py-16 space-y-20">

    <?php
    $sql = "SELECT * FROM items LIMIT 8";
    $result = $conn->query($sql);

    $productsHtml = '';

    if ($result && $result->num_rows > 0) {
        while ($product = $result->fetch_assoc()) {
            $productsHtml .= '
                <a href="product_details.php?id=' . $product['ItemID'] . '" class="group bg-white rounded-lg shadow hover:shadow-lg transition p-4 text-center w-full max-w-[200px]">
                    <div class="aspect-w-1 aspect-h-1">
                        <img src="' . htmlspecialchars($product['Image']) . '" alt="' . htmlspecialchars($product['Name']) . '" class="w-full h-full object-contain rounded">
                    </div>
                    <h3 class="text-sm font-semibold text-gray-800 mt-4 group-hover:text-red-600 transition">' . htmlspecialchars($product['Name']) . '</h3>
                    <p class="text-red-600 font-bold mt-2">Rs. ' . htmlspecialchars($product['Price']) . '</p>
                </a>
            ';
        }
    } else {
        $productsHtml = '<p class="text-gray-500">No products available.</p>';
    }

    $categories = ['Featured Collection', 'Best Sellers', 'New Arrivals'];

    foreach ($categories as $category) {
        echo '
        <div>
            <h2 class="text-2xl font-bold text-gray-900 mb-6 flex items-center">
                <span class="w-2 h-6 bg-red-600 inline-block mr-3 rounded"></span>' . $category . '
            </h2>
            <div class="grid grid-cols-2 sm:grid-cols-3 md:grid-cols-4 gap-10 justify-items-center">
                ' . $productsHtml . '
            </div>
        </div>';
    }
    ?>

</section>

<?php include('../app/views/partials/footer.php'); ?>