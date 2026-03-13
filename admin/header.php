<?php
// Fix path relative to admin folder
require_once '../config/db.php';
require_once '../includes/functions.php';

// Check Admin Access
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    setFlash('error', 'Access denied.');
    redirect('../login.php');
}
?>
<!DOCTYPE html>
<html lang="en">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>Admin Panel - E-Shop</title>
    <script src="https://cdn.tailwindcss.com"></script>
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">
    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body class="bg-gray-100 font-sans leading-normal tracking-normal">

    <div class="flex h-screen overflow-hidden">
        <!-- Sidebar -->
        <aside class="w-64 bg-gray-800 text-white flex flex-col">
            <div class="p-4 flex items-center justify-center border-b border-gray-700">
                <span class="text-xl font-bold font-mono">ADMIN PANEL</span>
            </div>

            <nav class="flex-1 overflow-y-auto py-4">
                <ul class="space-y-1">
                    <li>
                        <a href="index.php" class="flex items-center px-6 py-3 hover:bg-gray-700 transition">
                            <i class="fas fa-tachometer-alt w-6"></i>
                            Dashboard
                        </a>
                    </li>
                    <li>
                        <a href="products.php" class="flex items-center px-6 py-3 hover:bg-gray-700 transition">
                            <i class="fas fa-box w-6"></i>
                            Products
                        </a>
                    </li>
                    <li>
                        <a href="categories.php" class="flex items-center px-6 py-3 hover:bg-gray-700 transition">
                            <i class="fas fa-tags w-6"></i>
                            Categories
                        </a>
                    </li>
                    <li>
                        <a href="orders.php" class="flex items-center px-6 py-3 hover:bg-gray-700 transition">
                            <i class="fas fa-shopping-bag w-6"></i>
                            Orders
                        </a>
                    </li>
                    <li>
                        <a href="users.php" class="flex items-center px-6 py-3 hover:bg-gray-700 transition">
                            <i class="fas fa-users w-6"></i>
                            Users
                        </a>
                    </li>
                </ul>
            </nav>

            <div class="p-4 border-t border-gray-700">
                <a href="../index.php" class="block text-gray-400 hover:text-white text-sm mb-2"><i
                        class="fas fa-external-link-alt"></i> View Site</a>
                <a href="../logout.php" class="block text-red-400 hover:text-red-300 text-sm"><i
                        class="fas fa-sign-out-alt"></i> Logout</a>
            </div>
        </aside>

        <!-- Main Content -->
        <main class="flex-1 overflow-x-hidden overflow-y-auto bg-gray-100">
            <div class="container mx-auto px-6 py-8">
                <!-- Flash Message -->
                <?php $flash = getFlash(); ?>
                <?php if ($flash): ?>
                    <div
                        class="<?php echo $flash['type'] === 'success' ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700'; ?> border px-4 py-3 rounded relative mb-6">
                        <span class="block sm:inline">
                            <?php echo $flash['message']; ?>
                        </span>
                    </div>
                <?php endif; ?>