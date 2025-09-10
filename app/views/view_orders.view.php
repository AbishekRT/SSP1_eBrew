<?php include('../app/views/partials/header.php'); ?>

<div class="max-w-6xl mx-auto px-4 py-6">
    <h1 class="text-3xl font-bold text-yellow-900 mb-6">View Orders</h1>

    <div class="bg-white p-6 rounded-2xl shadow-lg overflow-x-auto">
        <h3 class="text-xl font-semibold text-gray-800 mb-4">Existing Orders</h3>

        <table class="min-w-full table-auto border border-gray-200">
            <thead class="bg-gray-100 text-gray-700 text-sm uppercase text-left">
                <tr>
                    <th class="px-4 py-2 border-b">Order ID</th>
                    <th class="px-4 py-2 border-b">Customer Name</th>
                    <th class="px-4 py-2 border-b">Total</th>
                    <th class="px-4 py-2 border-b">Status</th>
                    <th class="px-4 py-2 border-b text-center">Actions</th>
                </tr>
            </thead>
            <tbody class="text-gray-800 text-sm">
                <!-- Sample Order Rows -->
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 border-b">1001</td>
                    <td class="px-4 py-3 border-b">Alice Smith</td>
                    <td class="px-4 py-3 border-b">$34.50</td>
                    <td class="px-4 py-3 border-b">Pending</td>
                    <td class="px-4 py-3 border-b text-center">
                        <a href="view_order.php?id=1" class="text-blue-600 hover:text-blue-800 mx-2" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="delete_order.php?id=1001" class="text-red-600 hover:text-red-800 mx-2" title="Delete"
                            onclick="return confirm('Are you sure you want to delete this order?');">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 border-b">1002</td>
                    <td class="px-4 py-3 border-b">Brian Johnson</td>
                    <td class="px-4 py-3 border-b">$58.00</td>
                    <td class="px-4 py-3 border-b">Shipped</td>
                    <td class="px-4 py-3 border-b text-center">
                        <a href="view_order.php?id=1" class="text-blue-600 hover:text-blue-800 mx-2" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="delete_order.php?id=1002" class="text-red-600 hover:text-red-800 mx-2" title="Delete"
                            onclick="return confirm('Are you sure you want to delete this order?');">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 border-b">1003</td>
                    <td class="px-4 py-3 border-b">Clara Lee</td>
                    <td class="px-4 py-3 border-b">$15.75</td>
                    <td class="px-4 py-3 border-b">Cancelled</td>
                    <td class="px-4 py-3 border-b text-center">
                        <a href="view_order.php?id=1" class="text-blue-600 hover:text-blue-800 mx-2" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="delete_order.php?id=1003" class="text-red-600 hover:text-red-800 mx-2" title="Delete"
                            onclick="return confirm('Are you sure you want to delete this order?');">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 border-b">1004</td>
                    <td class="px-4 py-3 border-b">Daniel Green</td>
                    <td class="px-4 py-3 border-b">$42.99</td>
                    <td class="px-4 py-3 border-b">Delivered</td>
                    <td class="px-4 py-3 border-b text-center">
                        <a href="view_order.php?id=1" class="text-blue-600 hover:text-blue-800 mx-2" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="delete_order.php?id=1004" class="text-red-600 hover:text-red-800 mx-2" title="Delete"
                            onclick="return confirm('Are you sure you want to delete this order?');">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
                <tr class="hover:bg-gray-50">
                    <td class="px-4 py-3 border-b">1005</td>
                    <td class="px-4 py-3 border-b">Emily White</td>
                    <td class="px-4 py-3 border-b">$27.30</td>
                    <td class="px-4 py-3 border-b">Processing</td>
                    <td class="px-4 py-3 border-b text-center">
                        <a href="view_order.php?id=1" class="text-blue-600 hover:text-blue-800 mx-2" title="View">
                            <i class="fas fa-eye"></i>
                        </a>
                        <a href="delete_order.php?id=1005" class="text-red-600 hover:text-red-800 mx-2" title="Delete"
                            onclick="return confirm('Are you sure you want to delete this order?');">
                            <i class="fas fa-trash-alt"></i>
                        </a>
                    </td>
                </tr>
            </tbody>
        </table>
    </div>
</div>

<?php include('../app/views/partials/footer.php'); ?>