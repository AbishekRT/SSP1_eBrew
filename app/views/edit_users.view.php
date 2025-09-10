<?php include('../app/views/partials/header.php'); ?>

<div class="max-w-xl mx-auto mt-12 mb-24 bg-white p-6 shadow rounded-xl">
    <h2 class="text-2xl font-bold mb-6 text-yellow-900">Edit User</h2>
    <form action="edit_user.php" method="POST" class="space-y-4">
        <input type="hidden" name="id" value="<?= $user['UserID'] ?>">

        <div>
            <label class="block mb-1 text-sm font-medium">Full Name</label>
            <input type="text" name="fullname" value="<?= htmlspecialchars($user['FullName']) ?>" required
                class="w-full p-2 border rounded">
        </div>

        <div>
            <label class="block mb-1 text-sm font-medium">Email</label>
            <input type="email" name="email" value="<?= htmlspecialchars($user['Email']) ?>" required
                class="w-full p-2 border rounded">
        </div>

        <div>
            <label class="block mb-1 text-sm font-medium">Phone</label>
            <input type="text" name="phone" value="<?= htmlspecialchars($user['Phone']) ?>"
                class="w-full p-2 border rounded">
        </div>

        <div>
            <label class="block mb-1 text-sm font-medium">Delivery Address</label>
            <textarea name="address"
                class="w-full p-2 border rounded"><?= htmlspecialchars($user['DeliveryAddress']) ?></textarea>
        </div>

        <div>
            <label class="block mb-1 text-sm font-medium">Role</label>
            <select name="role" class="w-full p-2 border rounded" required>
                <option value="customer" <?= $user['Role'] === 'customer' ? 'selected' : '' ?>>Customer</option>
                <option value="admin" <?= $user['Role'] === 'admin' ? 'selected' : '' ?>>Admin</option>
            </select>
        </div>

        <div>
            <label class="block mb-1 text-sm font-medium">New Password (leave blank to keep current)</label>
            <input type="password" name="password" class="w-full p-2 border rounded">
        </div>

        <button type="submit" class="bg-yellow-900 hover:bg-yellow-800 text-white px-4 py-2 rounded font-semibold">
            Update User
        </button>
    </form>
</div>

<?php include('../app/views/partials/footer.php'); ?>