<?php
session_start();
require_once '../config/db.php';

if (!isset($_SESSION['UserID'])) {
    header("Location: login.php");
    exit();
}

$userID = $_SESSION['UserID'];
$message = '';

// Update logic
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $fullName = trim($_POST['FullName']);
    $phone = trim($_POST['Phone']);
    $address = trim($_POST['DeliveryAddress']);

    $stmt = $conn->prepare("UPDATE users SET FullName = ?, Phone = ?, DeliveryAddress = ? WHERE UserID = ?");
    $stmt->bind_param("sssi", $fullName, $phone, $address, $userID);

    if ($stmt->execute()) {
        $message = "Profile updated successfully!";
        $_SESSION['UserName'] = $fullName; // Update session
    } else {
        $message = "Error updating profile.";
    }
}

// Fetch current data
$stmt = $conn->prepare("SELECT FullName, Email, Phone, DeliveryAddress FROM users WHERE UserID = ?");
$stmt->bind_param("i", $userID);
$stmt->execute();
$result = $stmt->get_result();
$user = $result->fetch_assoc();
?>

<?php include('../app/views/partials/header.php'); ?>


<div class="max-w-xl mx-auto px-6 py-10 mt-10 mb-20 bg-white rounded-2xl shadow-md">
    <div class="flex items-center justify-between mb-6">
        <h2 class="text-3xl font-bold text-yellow-900">Edit Profile</h2>
        <a href="dashboard.php"
            class="text-sm bg-gray-200 hover:bg-gray-300 text-gray-800 px-4 py-2 rounded-md transition">
            ← Back to Dashboard
        </a>
    </div>

    <?php if ($message): ?>
        <div class="mb-6 p-4 rounded-md bg-green-100 text-green-800 border border-green-300">
            <?= htmlspecialchars($message) ?>
        </div>
    <?php endif; ?>

    <form method="post" class="space-y-6">
        <!-- Full Name -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Full Name</label>
            <input type="text" name="FullName" value="<?= htmlspecialchars($user['FullName']) ?>" required
                class="w-full border-gray-300 rounded-md shadow-sm p-3 focus:ring-yellow-500 focus:border-yellow-500">
        </div>

        <!-- Email -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Email (unchangeable)</label>
            <input type="email" value="<?= htmlspecialchars($user['Email']) ?>" disabled
                class="w-full bg-gray-100 text-gray-500 border-gray-300 rounded-md p-3">
        </div>

        <!-- Phone -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Phone</label>
            <input type="text" name="Phone" value="<?= htmlspecialchars($user['Phone']) ?>"
                class="w-full border-gray-300 rounded-md shadow-sm p-3 focus:ring-yellow-500 focus:border-yellow-500">
        </div>

        <!-- Address -->
        <div>
            <label class="block text-sm font-medium text-gray-700 mb-1">Delivery Address</label>
            <textarea name="DeliveryAddress" rows="3"
                class="w-full border-gray-300 rounded-md shadow-sm p-3 focus:ring-yellow-500 focus:border-yellow-500"><?= htmlspecialchars($user['DeliveryAddress']) ?></textarea>
        </div>

        <!-- Submit Button -->
        <div class="flex justify-end pt-4">
            <button type="submit" class="bg-yellow-600 hover:bg-yellow-700 text-white px-6 py-2 rounded-md transition">
                Save Changes
            </button>
        </div>
    </form>
</div>

</div>

<?php include('../app/views/partials/footer.php'); ?>