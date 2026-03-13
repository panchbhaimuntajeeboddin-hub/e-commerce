<?php
require_once 'includes/header.php';
require_once 'config/db.php';

if (!isLoggedIn()) {
    echo "<script>window.location.href='login.php?redirect=return-request.php';</script>";
    exit;
}

$user_id = $_SESSION['user_id'];

// Fetch eligible orders (last 30 days)
$stmt = $pdo->prepare("
    SELECT o.id, o.created_at, o.total_amount, 
           (SELECT COUNT(*) FROM order_items WHERE order_id = o.id) as item_count 
    FROM orders o 
    WHERE o.user_id = ? 
    ORDER BY o.created_at DESC
");
$stmt->execute([$user_id]);
$orders = $stmt->fetchAll(PDO::FETCH_ASSOC);

// If order_id is passed in URL
$selected_order_id = isset($_GET['order_id']) ? $_GET['order_id'] : null;
?>

<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-10">
    <div class="container mx-auto px-4 max-w-3xl">

        <!-- Header -->
        <div class="mb-8 text-center">
            <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">Return Item</h1>
            <p class="text-gray-600 dark:text-gray-400">Select your return details to continue</p>
        </div>

        <form id="return-form" class="space-y-6">

            <!-- 1. Order Selection -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 border border-gray-100 dark:border-gray-700">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                    <span
                        class="bg-primary text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">1</span>
                    Select Order
                </h3>

                <?php if (empty($orders)): ?>
                    <div class="text-center py-6 text-gray-500">
                        <i class="fas fa-box-open text-4xl mb-3 block"></i>
                        No recent orders found eligible for return.
                    </div>
                <?php else: ?>
                    <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Order ID</label>
                    <select id="order_id" name="order_id" required
                        class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg shadow-sm focus:ring-primary focus:border-primary py-2.5">
                        <option value="">-- Select an Order --</option>
                        <?php foreach ($orders as $order): ?>
                            <option value="<?php echo $order['id']; ?>" <?php echo $selected_order_id == $order['id'] ? 'selected' : ''; ?>>
                                Order #
                                <?php echo $order['id']; ?> -
                                <?php echo date('M d, Y', strtotime($order['created_at'])); ?> ($
                                <?php echo $order['total_amount']; ?>)
                            </option>
                        <?php endforeach; ?>
                    </select>
                <?php endif; ?>
            </div>

            <!-- 2. Return Type -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 border border-gray-100 dark:border-gray-700">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                    <span
                        class="bg-primary text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">2</span>
                    Return Type
                </h3>
                <div class="space-y-3">
                    <label
                        class="flex items-center p-3 border dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <input type="radio" name="return_type" value="refund"
                            class="h-4 w-4 text-primary focus:ring-primary" checked>
                        <div class="ml-3">
                            <span class="block text-sm font-medium text-gray-900 dark:text-white">Return for
                                Refund</span>
                            <span class="block text-xs text-gray-500">Get your money back to original payment
                                method</span>
                        </div>
                    </label>
                    <label
                        class="flex items-center p-3 border dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <input type="radio" name="return_type" value="replacement"
                            class="h-4 w-4 text-primary focus:ring-primary">
                        <div class="ml-3">
                            <span class="block text-sm font-medium text-gray-900 dark:text-white">Return for
                                Replacement</span>
                            <span class="block text-xs text-gray-500">Get a new item if damaged or defective</span>
                        </div>
                    </label>
                    <label
                        class="flex items-center p-3 border dark:border-gray-600 rounded-lg cursor-pointer hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                        <input type="radio" name="return_type" value="exchange"
                            class="h-4 w-4 text-primary focus:ring-primary">
                        <div class="ml-3">
                            <span class="block text-sm font-medium text-gray-900 dark:text-white">Exchange
                                Product</span>
                            <span class="block text-xs text-gray-500">Change size or color</span>
                        </div>
                    </label>
                </div>
            </div>

            <!-- 3. Validation & Details -->
            <div class="bg-white dark:bg-gray-800 rounded-xl shadow-sm p-6 border border-gray-100 dark:border-gray-700">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                    <span
                        class="bg-primary text-white w-6 h-6 rounded-full flex items-center justify-center text-xs">3</span>
                    Reason & Details
                </h3>

                <div class="space-y-4">
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Reason for
                            Return</label>
                        <select name="reason" required
                            class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg shadow-sm focus:ring-primary focus:border-primary py-2.5">
                            <option value="">-- Select Reason --</option>
                            <option value="damaged">Damaged product</option>
                            <option value="wrong_item">Wrong item received</option>
                            <option value="size_issue">Size / fit issue</option>
                            <option value="quality">Quality not as expected</option>
                            <option value="missing">Missing items</option>
                            <option value="other">Other</option>
                        </select>
                    </div>

                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Additional
                            Comments</label>
                        <textarea name="details" rows="3"
                            class="block w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 dark:text-white rounded-lg shadow-sm focus:ring-primary focus:border-primary p-2 placeholder-gray-400"
                            placeholder="Please provide more details..."></textarea>
                    </div>

                    <!-- Pickup Type -->
                    <div>
                        <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-2">Pickup
                            Method</label>
                        <div class="flex gap-4">
                            <label class="inline-flex items-center">
                                <input type="radio" name="pickup_type" value="pickup" checked
                                    class="text-primary focus:ring-primary">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">Doorstep Pickup</span>
                            </label>
                            <label class="inline-flex items-center">
                                <input type="radio" name="pickup_type" value="dropoff"
                                    class="text-primary focus:ring-primary">
                                <span class="ml-2 text-gray-700 dark:text-gray-300">Self Drop-off</span>
                            </label>
                        </div>
                    </div>
                </div>
            </div>

            <!-- Terms & Submit -->
            <div class="flex items-start gap-3 mt-4">
                <div class="flex items-center h-5">
                    <input id="confirm" name="confirm" type="checkbox" required
                        class="focus:ring-primary h-4 w-4 text-primary border-gray-300 rounded">
                </div>
                <div class="text-sm">
                    <label for="confirm" class="font-medium text-gray-700 dark:text-gray-300">I confirm the product is
                        unused and in original condition</label>
                    <p class="text-gray-500">Read our <a href="return-policy.php"
                            class="text-primary hover:underline">Return Policy</a> for more info.</p>
                </div>
            </div>

            <div class="flex gap-4 pt-4">
                <button type="button" onclick="window.history.back()"
                    class="w-1/3 bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-white font-bold py-3 rounded-xl hover:bg-gray-200 dark:hover:bg-gray-600 transition">
                    Cancel
                </button>
                <button type="submit"
                    class="w-2/3 bg-primary hover:bg-blue-600 text-white font-bold py-3 rounded-xl shadow-lg transition flex justify-center items-center gap-2">
                    <span>Submit Return Request</span>
                    <i class="fas fa-arrow-right"></i>
                </button>
            </div>
        </form>
    </div>
</div>

<script>
    document.getElementById('return-form').addEventListener('submit', async function (e) {
        e.preventDefault();

        const btn = this.querySelector('button[type="submit"]');
        const originalText = btn.innerHTML;
        btn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Submitting...';
        btn.disabled = true;

        const formData = new FormData(this);
        const data = Object.fromEntries(formData.entries());

        try {
            const response = await fetch('api/returns.php', {
                method: 'POST',
                headers: {
                    'Content-Type': 'application/json'
                },
                body: JSON.stringify(data)
            });

            const result = await response.json();

            if (response.ok) {
                window.location.href = `return-success.php?id=${result.return_id}&date=${result.pickup_date}`;
            } else {
                alert('Error: ' + (result.error || 'Something went wrong'));
                btn.innerHTML = originalText;
                btn.disabled = false;
            }
        } catch (error) {
            console.error('Error:', error);
            alert('Failed to submit request. Please try again.');
            btn.innerHTML = originalText;
            btn.disabled = false;
        }
    });
</script>

<?php require_once 'includes/footer.php'; ?>