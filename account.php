<?php
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

$userId = $_SESSION['user_id'];
$stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
$stmt->execute([$userId]);
$orders = $stmt->fetchAll();
?>

<div class="container mx-auto py-10">
    <h1 class="text-3xl font-bold mb-8 text-gray-800">My Account</h1>

    <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
        <!-- Sidebar -->
        <div class="md:col-span-1">
            <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100">
                <div class="flex items-center space-x-3 mb-6">
                    <div
                        class="bg-gray-200 rounded-full h-12 w-12 flex items-center justify-center text-gray-500 text-xl font-bold">
                        <?php echo strtoupper(substr($_SESSION['user_name'], 0, 1)); ?>
                    </div>
                    <div>
                        <p class="font-bold text-gray-800">
                            <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                        </p>
                        <p class="text-xs text-gray-500">Customer</p>
                    </div>
                </div>

                <ul class="space-y-2">
                    <li><a href="#" class="block text-primary font-bold">Order History</a></li>
                    <li><a href="#" class="block text-gray-600 hover:text-primary">Profile Settings</a></li>
                    <li><a href="#" class="block text-gray-600 hover:text-primary">Addresses</a></li>
                    <li><a href="logout.php" class="block text-red-500 hover:text-red-700">Logout</a></li>
                </ul>
            </div>
        </div>

       
        <div class="md:col-span-3">
            <h2 class="text-xl font-bold mb-4 text-gray-800">Order History</h2>

            <?php if (count($orders) > 0): ?>
                <div class="space-y-4">
                    <?php foreach ($orders as $order): ?>
                        <div class="bg-white border border-gray-200 rounded-lg p-6 shadow-sm">
                            <div class="flex flex-col md:flex-row justify-between md:items-center mb-4 border-b pb-4">
                                <div>
                                    <span class="font-bold text-gray-800">Order #
                                        <?php echo $order['id']; ?>
                                    </span>
                                    <p class="text-sm text-gray-500">
                                        <?php echo date('M d, Y', strtotime($order['created_at'])); ?>
                                    </p>
                                </div>
                                <div class="mt-2 md:mt-0">
                                    <span
                                        class="inline-block px-3 py-1 text-xs font-bold rounded-full 
                                    <?php echo $order['status'] === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'; ?>">
                                        <?php echo ucfirst($order['status']); ?>
                                    </span>
                                    <span class="ml-4 font-bold text-gray-800">
                                        <?php echo formatPrice($order['total_amount']); ?>
                                    </span>
                                </div>
                            </div>

                            <!-- Order Items Preview -->
                            <div class="mt-4">
                                <?php
                                $stmtItems = $pdo->prepare("SELECT oi.*, p.name FROM order_items oi LEFT JOIN products p ON oi.product_id = p.id WHERE order_id = ?");
                                $stmtItems->execute([$order['id']]);
                                $items = $stmtItems->fetchAll();
                                ?>
                                <ul class="text-sm text-gray-600 space-y-1">
                                    <?php foreach ($items as $item): ?>
                                        <li>
                                            <span class="font-medium">
                                                <?php echo $item['quantity']; ?>x
                                            </span>
                                            <?php echo htmlspecialchars($item['name']); ?>
                                        </li>
                                    <?php endforeach; ?>
                                </ul>
                            </div>
                        </div>
                    <?php endforeach; ?>
                </div>
            <?php else: ?>
                <div class="bg-white p-8 rounded-lg shadow-sm text-center">
                    <p class="text-gray-500 mb-4">You haven't placed any orders yet.</p>
                    <a href="shop.php" class="bg-primary text-white px-4 py-2 rounded">Start Shopping</a>
                </div>
            <?php endif; ?>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>