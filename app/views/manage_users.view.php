<?php include('../app/views/partials/header.php'); ?>

<div class="max-w-6xl mx-auto px-4 py-8">
    <h1 class="text-3xl font-bold text-yellow-900 mb-6">Manage Users</h1>

    <div class="bg-white shadow-md rounded-lg overflow-hidden">
        <div class="p-4 border-b">
            <h3 class="text-xl font-semibold text-gray-800">Existing Users</h3>
        </div>
        <div class="overflow-x-auto">
            <table class="min-w-full table-auto text-sm">
                <thead class="bg-gray-100 text-gray-600 uppercase text-left">
                    <tr>
                        <th class="px-6 py-3">Name</th>
                        <th class="px-6 py-3">Email</th>
                        <th class="px-6 py-3">Role</th>
                        <th class="px-6 py-3 text-center">Actions</th>
                    </tr>
                </thead>
                <tbody class="text-gray-700">
                    <?php if (!empty($users)): ?>
                        <?php foreach ($users as $user): ?>
                            <tr class="border-t hover:bg-gray-50">
                                <td class="px-6 py-4"><?= htmlspecialchars($user['FullName']) ?></td>
                                <td class="px-6 py-4"><?= htmlspecialchars($user['Email']) ?></td>
                                <td class="px-6 py-4 capitalize">
                                    <?= !empty($user['Role']) ? htmlspecialchars($user['Role']) : 'customer' ?>
                                </td>
                                <td class="px-6 py-4 text-center">
                                    <a href="edit_user.php?id=<?= $user['UserID'] ?>"
                                        class="text-blue-600 hover:text-blue-800 mx-2" title="Edit">
                                        <i class="fas fa-pen"></i>
                                    </a>
                                    <a href="manage_users.php?delete=<?= $user['UserID'] ?>"
                                        class="text-red-600 hover:text-red-800 mx-2" title="Delete"
                                        onclick="return confirm('Are you sure you want to delete this user?');">
                                        <i class="fas fa-trash"></i>
                                    </a>
                                </td>
                            </tr>
                        <?php endforeach; ?>
                    <?php else: ?>
                        <tr>
                            <td colspan="4" class="px-6 py-4 text-center text-gray-500">No users found.</td>
                        </tr>
                    <?php endif; ?>
                </tbody>
            </table>
        </div>
    </div>
</div>

<?php include('../app/views/partials/footer.php'); ?>