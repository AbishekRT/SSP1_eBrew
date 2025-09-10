<?php include '../app/views/partials/header.php'; ?>
<?php include '../config/db.php'; ?>

<div class="min-h-screen font-sans bg-[#F9F6F1] p-10 text-[#2D1B12]">
    <h1 class="text-3xl font-bold mb-10 text-center">Admin Dashboard</h1>

    <!-- Dashboard Summary Cards -->
    <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6 mb-12">
        <!-- Total Sales -->
        <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200 text-center">
            <h2 class="text-lg font-semibold mb-2">Total Sales</h2>
            <p class="text-2xl font-bold text-[#7C4D2B]">Rs.0</p>
        </div>

        <!-- Number of Orders -->
        <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200 text-center">
            <h2 class="text-lg font-semibold mb-2">Total Orders</h2>
            <p class="text-2xl font-bold text-[#7C4D2B]">0</p>
        </div>

        <!-- Total Products -->

        <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200 text-center">
            <h2 class="text-lg font-semibold mb-2">Total Products</h2>
            <p class="text-2xl font-bold text-[#7C4D2B]"><?= $totalProducts ?></p>
        </div>

        <!-- Top Selling Product -->
        <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200 text-center">
            <h2 class="text-lg font-semibold mb-2">Top Selling Product</h2>
            <p class="text-md font-bold text-gray-800">Espresso Blend</p>
        </div>
    </div>

    <!-- Navigation Cards -->
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-12">
        <?php
        $cards = [
            [
                'title' => 'Manage Products',
                'desc' => 'Add, edit, or delete coffee products.',
                'link' => 'manage_products.php'
            ],
            [
                'title' => 'Manage Users',
                'desc' => 'Handle customer and admin accounts.',
                'link' => 'manage_users.php'
            ],
            [
                'title' => 'View Orders',
                'desc' => 'Track and manage customer orders.',
                'link' => 'view_orders.php'
            ]
        ];

        foreach ($cards as $card): ?>
            <div class="bg-white p-6 rounded-xl shadow-md hover:shadow-lg transition border border-gray-100">
                <h3 class="font-bold text-xl mb-2"><?= $card['title'] ?></h3>
                <p class="mb-4 text-gray-700"><?= $card['desc'] ?></p>
                <a href="<?= $card['link'] ?>" class="text-[#7C4D2B] hover:underline font-medium">
                    Go to <?= $card['title'] ?>
                </a>
            </div>
        <?php endforeach; ?>
    </div>

    <!-- Sales Overview Chart (Placeholder) -->
    <div class="bg-white p-6 rounded-xl shadow-md border border-gray-200">
        <h2 class="text-xl font-semibold mb-4">Sales Overview</h2>
        <div class="w-full h-64 bg-gray-100 flex items-center justify-center text-gray-500">
            Sales chart coming soon...
        </div>
    </div>
</div>

<?php include '../app/views/partials/footer.php'; ?>