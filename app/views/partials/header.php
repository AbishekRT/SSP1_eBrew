<!-- includes/header.php -->
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <title>eBrew Café</title>
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.5.0/css/all.min.css">
</head>

<body class="bg-white text-gray-900">

    <?php
    if (session_status() === PHP_SESSION_NONE) {
        session_start();
    }

    $isAdmin = isset($_SESSION['UserRole']) && $_SESSION['UserRole'] === 'admin';
    $dashboardPath = $isAdmin ? '/ebrew-cafe/public/admin_dashboard.php' : '/ebrew-cafe/public/dashboard.php';
    ?>

    <!-- Primary Header Navigation -->
    <nav class="border-b border-gray-100 bg-white shadow-sm">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 h-16 flex items-center justify-between">
            <!-- Logo (non-clickable for admin) -->
            <?php if ($isAdmin): ?>
                <span class="text-xl sm:text-2xl font-bold text-yellow-900 tracking-wide">eBrew</span>
            <?php else: ?>
                <a href="/ebrew-cafe/public/index.php"
                    class="text-xl sm:text-2xl font-bold text-yellow-900 tracking-wide">eBrew</a>
            <?php endif; ?>



            <!-- Navigation Links (Customer only) -->
            <?php if (!$isAdmin): ?>
                <div class="hidden md:flex space-x-6 text-sm font-medium text-gray-800">
                    <a href="/ebrew-cafe/public/index.php" class="hover:text-yellow-900 transition">Home</a>
                    <a href="/ebrew-cafe/public/products.php" class="hover:text-yellow-900 transition">Products</a>
                    <a href="/ebrew-cafe/public/faq.php" class="hover:text-yellow-900 transition">FAQ</a>
                </div>
            <?php endif; ?>

            <!-- Right Side Icons -->
            <div class="flex items-center space-x-4 text-gray-700">
                <?php if (!isset($_SESSION['UserID'])): ?>
                    <!-- Not logged in -->
                    <a href="/ebrew-cafe/public/login.php" class="hover:text-yellow-900 text-sm font-medium">Login</a>
                    <a href="/ebrew-cafe/public/register.php" class="hover:text-yellow-900 text-sm font-medium">Register</a>
                <?php else: ?>
                    <!-- Logged in -->
                    <a href="/ebrew-cafe/public/logout.php" class="hover:text-yellow-900 text-sm font-medium">Logout</a>

                    <?php if (!$isAdmin): ?>
                        <!-- Cart icon for customers -->
                        <a href="/ebrew-cafe/public/cart.php" class="text-xl hover:text-yellow-900">
                            <i class="fas fa-shopping-cart"></i>
                        </a>
                    <?php endif; ?>

                    <!-- Dashboard/Profile icon -->
                    <a href="<?= $dashboardPath ?>" class="text-xl hover:text-yellow-900">
                        <i class="fas fa-user-circle"></i>
                    </a>
                <?php endif; ?>
            </div>
        </div>
    </nav>

    <!-- Secondary Nav for mobile only (optional collapse) -->
    <?php if (!$isAdmin): ?>
        <div class="md:hidden border-b border-gray-100 px-4 py-2 text-sm font-medium text-gray-700 bg-white">
            <div class="flex space-x-6 justify-center">
                <a href="/ebrew-cafe/public/index.php" class="hover:text-yellow-900">Home</a>
                <a href="/ebrew-cafe/public/products.php" class="hover:text-yellow-900">Products</a>
                <a href="/ebrew-cafe/public/faq.php" class="hover:text-yellow-900">FAQ</a>
            </div>
        </div>
    <?php endif; ?>