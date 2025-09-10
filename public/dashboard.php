<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['UserName']) || !isset($_SESSION['UserEmail'])) {
    header("Location: login.php");
    exit();
}

include('../app/views/partials/header.php');
?>

<div class="max-w-6xl mx-auto px-6 py-8 space-y-10 mt-5 mb-10">
    <!-- Welcome Section -->
    <div class="text-center">
        <h1 class="text-4xl font-bold text-yellow-900">
            Welcome, <?php echo htmlspecialchars($_SESSION['UserName']); ?>!
        </h1>
    </div>

    <!-- Profile and Orders -->
    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <!-- Profile Card -->
        <div class="bg-white rounded-2xl shadow-lg p-6 flex flex-col items-center">
            <div
                class="w-24 h-24 bg-yellow-100 text-yellow-800 flex items-center justify-center rounded-full text-3xl mb-4">
                <i class="fas fa-user"></i>
            </div>
            <h2 class="text-xl font-semibold text-gray-800">
                <?php echo htmlspecialchars($_SESSION['UserName']); ?>
            </h2>
            <p class="text-sm text-gray-500 mb-4">
                <?php echo htmlspecialchars($_SESSION['UserEmail']); ?>
            </p>
            <a href="edit_profile.php"
                class="bg-yellow-600 hover:bg-yellow-700 text-white px-4 py-2 rounded-md text-sm">Edit Profile</a>

        </div>

        <!-- Recent Orders Table -->
        <div class="lg:col-span-2">
            <div class="bg-white rounded-2xl shadow-lg p-6">
                <h2 class="text-xl font-bold text-gray-800 mb-4">Recent Orders</h2>
                <div class="overflow-x-auto">
                    <table class="w-full text-sm text-left border rounded-xl overflow-hidden">
                        <thead class="bg-gray-100 text-gray-600 uppercase text-xs">
                            <tr>
                                <th class="px-4 py-2">Order #</th>
                                <th class="px-4 py-2">Date</th>
                                <th class="px-4 py-2">Items</th>
                                <th class="px-4 py-2">Total</th>
                                <th class="px-4 py-2">Status</th>
                            </tr>
                        </thead>
                        <tbody class="text-gray-700 divide-y divide-gray-200">
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium">#1043</td>
                                <td class="px-4 py-3">May 10, 2025</td>
                                <td class="px-4 py-3">Arabica Medium Roast x2</td>
                                <td class="px-4 py-3">$22.00</td>
                                <td class="px-4 py-3 text-green-600 font-semibold">Delivered</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium">#1038</td>
                                <td class="px-4 py-3">April 5, 2025</td>
                                <td class="px-4 py-3">Robusta Dark Roast x1</td>
                                <td class="px-4 py-3">$11.50</td>
                                <td class="px-4 py-3 text-green-600 font-semibold">Delivered</td>
                            </tr>
                            <tr class="hover:bg-gray-50">
                                <td class="px-4 py-3 font-medium">#1027</td>
                                <td class="px-4 py-3">March 2, 2025</td>
                                <td class="px-4 py-3">Espresso Blend x3</td>
                                <td class="px-4 py-3">$33.00</td>
                                <td class="px-4 py-3 text-yellow-600 font-semibold">Processing</td>
                            </tr>
                        </tbody>
                    </table>
                </div>
            </div>
        </div>
    </div>

    <!-- Recommended Products -->
    <div class="bg-white rounded-2xl shadow-lg p-6">
        <h2 class="text-xl font-bold text-gray-800 mb-6">Recommended for You</h2>
        <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-3 gap-6">
            <?php
            $query = "SELECT Name, Price, ItemID FROM items ORDER BY RAND() LIMIT 3";
            $result = $conn->query($query);

            if ($result && $result->num_rows > 0) {
                while ($product = $result->fetch_assoc()) {
                    $imagePath = "/ebrew-cafe/assets/images/uploads/" . $product['ItemID'] . ".png"; // Make sure image naming matches
                    echo '<div class="border rounded-xl p-4 shadow hover:shadow-md text-center transition duration-300">';
                    echo '<img src="' . $imagePath . '" alt="' . htmlspecialchars($product['Name']) . '" class="h-32 w-32 mx-auto mb-3 rounded object-cover">';
                    echo '<p class="font-semibold text-gray-800">' . htmlspecialchars($product['Name']) . '</p>';
                    echo '<p class="text-sm text-gray-500">Rs ' . number_format($product['Price'], 2) . '</p>';
                    echo '<button class="mt-3 bg-green-600 hover:bg-green-700 text-white px-4 py-1 rounded text-sm">Add to Cart</button>';
                    echo '</div>';
                }
            } else {
                echo "<p class='text-gray-600'>No recommendations available right now.</p>";
            }
            ?>
        </div>
    </div>
</div>

<?php include('../app/views/partials/footer.php'); ?>