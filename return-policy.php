<?php
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="bg-blue-50 dark:bg-gray-900 py-12 md:py-20 text-center">
    <div class="container mx-auto px-6">
        <h1 class="text-3xl md:text-5xl font-bold text-gray-800 dark:text-white mb-4">Return & Refund Policy</h1>
        <p class="text-lg text-gray-600 dark:text-gray-300 max-w-2xl mx-auto">
            We want you to be completely satisfied with your purchase. Enjoy a hassle-free return process with our
            customer-first policy.
        </p>
    </div>
</section>

<!-- Main Policy Content -->
<div class="container mx-auto px-6 py-12 grid grid-cols-1 lg:grid-cols-3 gap-12">

    <!-- Left Column: Navigation/TOC (Hidden on Mobile for brevity, or can be kept) - actually sticking to full content -->
    <!-- Content Wrapper -->
    <div class="lg:col-span-3 space-y-12">

        <!-- 1. Eligibility -->
        <section id="eligibility"
            class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="flex items-center gap-4 mb-6">
                <div class="w-12 h-12 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-check-circle"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Eligibility for Returns</h2>
            </div>
            <ul class="space-y-4 text-gray-600 dark:text-gray-300 list-disc pl-6 marker:text-blue-500">
                <li>Products can be returned within <strong>7–10 days</strong> of delivery.</li>
                <li>Items must be <strong>unused, undamaged</strong>, and in their original packaging with all tags
                    intact.</li>
                <li>Any product that is returned without all original packaging and accessories, including the retail
                    box, manuals, cables, and all other items originally included with the product is not eligible for
                    refund.</li>
                <li><strong>Non-returnable items:</strong> Perishable goods (food, flowers), personal care items,
                    customized products, and digital downloads.</li>
            </ul>
        </section>

        <!-- 2. Return Process -->
        <section id="process"
            class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
            <div class="flex items-center gap-4 mb-6">
                <div
                    class="w-12 h-12 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center text-xl">
                    <i class="fas fa-undo-alt"></i>
                </div>
                <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Return Process</h2>
            </div>
            <div class="grid grid-cols-1 md:grid-cols-4 gap-6 text-center">
                <div class="relative">
                    <div
                        class="w-16 h-16 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4 border-4 border-white dark:border-gray-800 shadow-lg z-10 relative">
                        1</div>
                    <div class="hidden md:block absolute top-8 left-1/2 w-full h-1 bg-gray-200 dark:bg-gray-600 -z-0">
                    </div>
                    <h3 class="font-bold text-lg dark:text-white">Go to My Orders</h3>
                    <p class="text-sm text-gray-500">Log in to your account.</p>
                </div>
                <div class="relative">
                    <div
                        class="w-16 h-16 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4 border-4 border-white dark:border-gray-800 shadow-lg z-10 relative">
                        2</div>
                    <div class="hidden md:block absolute top-8 left-1/2 w-full h-1 bg-gray-200 dark:bg-gray-600 -z-0">
                    </div>
                    <h3 class="font-bold text-lg dark:text-white">Select Product</h3>
                    <p class="text-sm text-gray-500">Choose the item & return reason.</p>
                </div>
                <div class="relative">
                    <div
                        class="w-16 h-16 bg-gray-50 dark:bg-gray-700 text-gray-800 dark:text-white rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4 border-4 border-white dark:border-gray-800 shadow-lg z-10 relative">
                        3</div>
                    <div class="hidden md:block absolute top-8 left-1/2 w-full h-1 bg-gray-200 dark:bg-gray-600 -z-0">
                    </div>
                    <h3 class="font-bold text-lg dark:text-white">Schedule Pickup</h3>
                    <p class="text-sm text-gray-500">Choose a convenient time.</p>
                </div>
                <div class="relative">
                    <div
                        class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center text-2xl font-bold mx-auto mb-4 border-4 border-white dark:border-gray-800 shadow-lg z-10 relative">
                        4</div>
                    <h3 class="font-bold text-lg dark:text-white">Refund Processed</h3>
                    <p class="text-sm text-gray-500">After quality check.</p>
                </div>
            </div>
        </section>

        <!-- 3. Refund & Replacement -->
        <div class="grid grid-cols-1 md:grid-cols-2 gap-8">
            <section
                class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                <div class="flex items-center gap-4 mb-6">
                    <div
                        class="w-12 h-12 bg-green-100 text-green-600 rounded-full flex items-center justify-center text-xl">
                        <i class="fas fa-wallet"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Refund Policy</h2>
                </div>
                <ul class="space-y-4 text-gray-600 dark:text-gray-300">
                    <li class="flex items-start gap-2">
                        <i class="fas fa-check text-green-500 mt-1"></i>
                        <span>Refunds will be credited to the <strong>original payment method</strong>.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-check text-green-500 mt-1"></i>
                        <span>Processing time: <strong>5–7 business days</strong> after receiving the item.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-check text-green-500 mt-1"></i>
                        <span>For Cash on Delivery (COD) orders, refunds will be transferred via <strong>Bank
                                Transfer</strong> or Wallet.</span>
                    </li>
                </ul>
            </section>

            <section
                class="bg-white dark:bg-gray-800 p-8 rounded-2xl shadow-sm border border-gray-100 dark:border-gray-700">
                <div class="flex items-center gap-4 mb-6">
                    <div
                        class="w-12 h-12 bg-orange-100 text-orange-600 rounded-full flex items-center justify-center text-xl">
                        <i class="fas fa-exchange-alt"></i>
                    </div>
                    <h2 class="text-2xl font-bold text-gray-800 dark:text-white">Replacement Policy</h2>
                </div>
                <ul class="space-y-4 text-gray-600 dark:text-gray-300">
                    <li class="flex items-start gap-2">
                        <i class="fas fa-arrow-right text-orange-500 mt-1"></i>
                        <span>Eligible products can be replaced instead of refunded if damaged or defective.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-arrow-right text-orange-500 mt-1"></i>
                        <span>Replacement is subject to <strong>stock availability</strong>.</span>
                    </li>
                    <li class="flex items-start gap-2">
                        <i class="fas fa-arrow-right text-orange-500 mt-1"></i>
                        <span>If the item is out of stock, a full refund will be issued.</span>
                    </li>
                </ul>
            </section>
        </div>

        <!-- 4. Other Policies -->
        <section class="bg-gray-50 dark:bg-gray-700/50 p-8 rounded-2xl">
            <div class="grid grid-cols-1 md:grid-cols-2 gap-12">
                <div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                        <i class="fas fa-exclamation-triangle text-red-500"></i> Damaged / Wrong Item
                    </h3>
                    <p class="text-gray-600 dark:text-gray-300 mb-4">
                        If you receive a damaged or incorrect item, you must report it within <strong>24 hours</strong>
                        of delivery.
                    </p>
                    <a href="#" class="text-primary font-medium hover:underline">Upload images for faster resolution
                        &rarr;</a>
                </div>
                <div>
                    <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                        <i class="fas fa-ban text-gray-500"></i> Cancellation Policy
                    </h3>
                    <p class="text-gray-600 dark:text-gray-300">
                        Orders can be cancelled <strong>before shipment</strong>. Once the order has been shipped, our
                        standard return policy applies.
                    </p>
                </div>
            </div>
        </section>

        <!-- Customer Support -->
        <section class="bg-primary/10 border border-primary/20 p-8 rounded-2xl text-center">
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-4">Need Help with Returns?</h2>
            <p class="text-gray-600 dark:text-gray-300 mb-8 max-w-xl mx-auto">
                Our support team is available 24/7 to assist you. If you have any questions about our return policy,
                feel free to contact us.
            </p>
            <div class="flex flex-wrap justify-center gap-6 text-left">
                <div class="flex items-center gap-3 bg-white dark:bg-gray-800 px-6 py-4 rounded-xl shadow-sm">
                    <i class="fas fa-envelope text-primary text-2xl"></i>
                    <div>
                        <p class="text-xs text-gray-500">Email Us</p>
                        <p class="font-bold text-gray-800 dark:text-white">support@eshop.com</p>
                    </div>
                </div>
                <div class="flex items-center gap-3 bg-white dark:bg-gray-800 px-6 py-4 rounded-xl shadow-sm">
                    <i class="fas fa-phone-alt text-primary text-2xl"></i>
                    <div>
                        <p class="text-xs text-gray-500">Call Us</p>
                        <p class="font-bold text-gray-800 dark:text-white">+1 (234) 567-890</p>
                    </div>
                </div>
            </div>
        </section>
    </div>
</div>

<!-- CTA -->
<section class="border-t border-gray-100 dark:border-gray-800 bg-white dark:bg-gray-900 py-12">
    <div class="container mx-auto px-6 flex flex-col md:flex-row items-center justify-between gap-6">
        <div>
            <h3 class="text-2xl font-bold text-gray-800 dark:text-white">Ready to make a return?</h3>
            <p class="text-gray-600 dark:text-gray-400">Log in to your account and select the order.</p>
        </div>
        <div class="flex gap-4">
            <a href="return-request.php"
                class="bg-primary hover:bg-blue-600 text-white px-8 py-3 rounded-lg font-bold transition shadow-lg">
                Start a Return
            </a>
            <a href="contact.php"
                class="bg-gray-100 dark:bg-gray-800 text-gray-800 dark:text-white hover:bg-gray-200 dark:hover:bg-gray-700 px-8 py-3 rounded-lg font-bold transition">
                Contact Support
            </a>
        </div>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>