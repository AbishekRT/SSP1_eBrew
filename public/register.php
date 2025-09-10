<?php include('../app/views/partials/header.php'); ?>

<main class="max-w-md mx-auto mt-10 mb-10 bg-white p-6 rounded shadow">
    <h2 class="text-2xl font-bold mb-4 text-center">Create an Account</h2>
    <form action="../app/controllers/register_process.php" method="POST" class="space-y-4">
        <!-- Full Name -->
        <input type="text" name="full_name" placeholder="Full Name" required
            class="w-full p-2 border border-gray-300 rounded" />

        <!-- Email -->
        <input type="email" name="email" placeholder="Email" required
            class="w-full p-2 border border-gray-300 rounded" />

        <!-- Password -->
        <input type="password" name="password" placeholder="Password" required
            class="w-full p-2 border border-gray-300 rounded" />

        <!-- Phone Number -->
        <input type="text" name="phone" placeholder="Phone Number" class="w-full p-2 border border-gray-300 rounded" />

        <!-- Delivery Address -->
        <textarea name="address" placeholder="Delivery Address"
            class="w-full p-2 border border-gray-300 rounded"></textarea>

        <!-- Submit Button -->
        <button type="submit" class="bg-[#2d0d1c] hover:bg-[#4a1a33] text-white px-4 py-2 rounded w-full">
            Create Account
        </button>

    </form>

    <p class="mt-4 text-center">Already have an account?
        <a href="login.php" class="text-blue-600 hover:underline">Login here</a>
    </p>
</main>

<?php include('../app/views/partials/footer.php'); ?>