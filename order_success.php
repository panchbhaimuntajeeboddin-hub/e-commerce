<?php
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$orderId = $_GET['id'] ?? 0;
?>

<div class="container mx-auto text-center py-20">
    <div class="bg-white p-10 rounded-lg shadow-sm max-w-lg mx-auto">
        <div class="rounded-full bg-green-100 h-24 w-24 flex items-center justify-center mx-auto mb-6">
            <i class="fas fa-check text-4xl text-green-500"></i>
        </div>

        <h1 class="text-3xl font-bold text-gray-800 mb-2">Order Placed Successfully!</h1>
        <p class="text-gray-600 mb-8">Thank you for your purchase. Your order #
            <?php echo htmlspecialchars($orderId); ?> has been received.
        </p>

        <div class="space-x-4">
            <a href="account.php" class="text-primary hover:underline">View Order</a>
            <a href="index.php"
                class="bg-primary text-white px-6 py-2 rounded-full hover:bg-blue-600 transition">Continue Shopping</a>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>