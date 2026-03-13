<?php
require_once 'includes/header.php';
require_once 'includes/functions.php';

// Redirect if not logged in
if (!isLoggedIn()) {
    header("Location: login.php?redirect=return-request.php");
    exit;
}
?>

<div class="container mx-auto px-4 py-16 flex justify-center items-center min-h-[60vh]">
    <div
        class="bg-white dark:bg-gray-800 rounded-2xl shadow-xl p-8 md:p-12 text-center max-w-lg w-full border border-gray-100 dark:border-gray-700">
        <div
            class="w-20 h-20 bg-green-100 text-green-600 rounded-full flex items-center justify-center text-4xl mx-auto mb-6 animate-bounce-short">
            <i class="fas fa-check"></i>
        </div>

        <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">Request Submitted!</h1>
        <p class="text-gray-600 dark:text-gray-300 mb-8">
            Your return request has been initiated successfully. We will review the details and update you shortly.
        </p>

        <div class="bg-gray-50 dark:bg-gray-700/50 rounded-xl p-6 mb-8 text-left space-y-3">
            <div class="flex justify-between">
                <span class="text-gray-500 dark:text-gray-400">Return ID:</span>
                <span class="font-bold text-gray-800 dark:text-white" id="return-id">#PENDING</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500 dark:text-gray-400">Status:</span>
                <span class="font-bold text-yellow-500">Request Initiated</span>
            </div>
            <div class="flex justify-between">
                <span class="text-gray-500 dark:text-gray-400">Pickup Estimation:</span>
                <span class="font-bold text-gray-800 dark:text-white" id="pickup-date">--</span>
            </div>
        </div>

        <div class="space-y-4">
            <a href="account.php"
                class="block w-full bg-primary hover:bg-blue-600 text-white font-bold py-3 rounded-xl transition shadow-lg">
                View My Orders
            </a>
            <a href="index.php"
                class="block w-full bg-gray-100 dark:bg-gray-700 text-gray-700 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600 font-bold py-3 rounded-xl transition">
                Continue Shopping
            </a>
        </div>
    </div>
</div>

<script>
    // Extract params from URL
    const urlParams = new URLSearchParams(window.location.search);
    const returnId = urlParams.get('id');
    const pickupDate = urlParams.get('date');

    if (returnId) {
        document.getElementById('return-id').textContent = '#' + returnId;
    }
    if (pickupDate) {
        document.getElementById('pickup-date').textContent = new Date(pickupDate).toLocaleDateString('en-US', { weekday: 'short', month: 'short', day: 'numeric' });
    }
</script>

<?php require_once 'includes/footer.php'; ?>