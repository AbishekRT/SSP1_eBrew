<?php include('../app/views/partials/header.php'); ?>

<main class="max-w-md mx-auto mt-20 mb-20 bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4 text-center">Login</h2>

    <!-- ✅ Display feedback messages -->
    <?php if (isset($_GET['register']) && $_GET['register'] === 'success'): ?>
        <p class="bg-green-100 text-green-700 p-2 rounded text-sm text-center mb-4">
            Registration successful! Please login.
        </p>
    <?php elseif (isset($_GET['error'])): ?>
        <p class="bg-red-100 text-red-700 p-2 rounded text-sm text-center mb-4">
            <?= htmlspecialchars($_GET['error']) ?>
        </p>
    <?php endif; ?>

    <form action="../app/controllers/login_process.php" method="POST" class="space-y-4">
        <input type="email" name="email" placeholder="Email" required
            class="w-full p-2 border border-gray-300 rounded" />
        <input type="password" name="password" placeholder="Password" required
            class="w-full p-2 border border-gray-300 rounded" />
        <button type="submit" class="bg-[#2d0d1c] hover:bg-[#4a1a33] text-white px-4 py-2 rounded w-full">
            Login
        </button>
    </form>

    <p class="mt-4 text-center">Don't have an account?
        <a href="register.php" class="text-blue-600 hover:underline">Register here</a>
    </p>
</main>

<?php include('../app/views/partials/footer.php'); ?>