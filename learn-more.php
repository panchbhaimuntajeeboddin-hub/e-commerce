<?php
require_once 'includes/header.php';
?>

<!-- Hero Section -->
<section class="relative bg-white dark:bg-gray-800 overflow-hidden">
    <div class="container mx-auto px-6 md:px-12 py-16 md:py-24 grid grid-cols-1 md:grid-cols-2 gap-12 items-center">
        <!-- Text Content -->
        <div class="space-y-6 z-10 order-2 md:order-1">
            <h1 class="text-4xl md:text-6xl font-extrabold text-gray-900 dark:text-white leading-tight">
                Learn More About Our <span class="text-primary">E-Commerce Platform</span>
            </h1>
            <p class="text-lg text-gray-600 dark:text-gray-300 max-w-lg">
                Experience fast shopping, secure payments, and trusted sellers. We bring the best products directly to
                your doorstep with just a few clicks.
            </p>
            <div class="flex items-center gap-4 pt-4">
                <a href="shop.php"
                    class="bg-primary hover:bg-blue-600 text-white px-8 py-3.5 rounded-full font-bold text-lg transition transform hover:scale-105 shadow-lg">
                    Shop Now
                </a>
                <a href="register.php"
                    class="bg-gray-100 dark:bg-gray-700 text-gray-800 dark:text-gray-200 hover:bg-gray-200 dark:hover:bg-gray-600 px-8 py-3.5 rounded-full font-bold text-lg transition">
                    Create Account
                </a>
            </div>
        </div>
        <!-- Image Content -->
        <div class="relative order-1 md:order-2 flex justify-center">
            <div class="relative w-full max-w-lg">
                <div
                    class="absolute top-0 -left-4 w-72 h-72 bg-purple-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob">
                </div>
                <div
                    class="absolute top-0 -right-4 w-72 h-72 bg-yellow-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-2000">
                </div>
                <div
                    class="absolute -bottom-8 left-20 w-72 h-72 bg-pink-300 rounded-full mix-blend-multiply filter blur-xl opacity-70 animate-blob animation-delay-4000">
                </div>
                <img src="https://images.unsplash.com/photo-1556742049-0cfed4f7a07d?ixlib=rb-1.2.1&auto=format&fit=crop&w=800&q=80"
                    alt="Shopping Experience"
                    class="relative rounded-2xl shadow-2xl transform hover:scale-105 transition duration-500">
            </div>
        </div>
    </div>
</section>

<!-- Platform Overview -->
<section class="py-16 bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-6 text-center max-w-4xl">
        <h2 class="text-3xl font-bold text-gray-800 dark:text-gray-100 mb-6">Redefining Your Shopping Experience</h2>
        <p class="text-xl text-gray-600 dark:text-gray-400 leading-relaxed">
            Our platform is designed with one goal in mind: to provide a seamless, enjoyable, and reliable online
            shopping experience.
            We combine cutting-edge technology with user-centric design to ensure you find exactly what you need at the
            best prices.
        </p>
    </div>
</section>

<!-- Key Features Section -->
<section class="py-16 bg-white dark:bg-gray-800">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center text-gray-800 dark:text-gray-100 mb-12">Key Features</h2>
        <div class="grid grid-cols-1 md:grid-cols-3 gap-8">
            <!-- Feature 1 -->
            <div
                class="p-8 rounded-2xl bg-gray-50 dark:bg-gray-700 hover:bg-blue-50 dark:hover:bg-gray-600 transition duration-300 text-center group">
                <div
                    class="w-16 h-16 bg-blue-100 text-blue-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl group-hover:scale-110 transition">
                    <i class="fas fa-shopping-cart"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-3">Smart Shopping Cart</h3>
                <p class="text-gray-600 dark:text-gray-300">Dynamically add or remove products with instant updates and
                    total calculations.</p>
            </div>
            <!-- Feature 2 -->
            <div
                class="p-8 rounded-2xl bg-gray-50 dark:bg-gray-700 hover:bg-red-50 dark:hover:bg-gray-600 transition duration-300 text-center group">
                <div
                    class="w-16 h-16 bg-red-100 text-red-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl group-hover:scale-110 transition">
                    <i class="fas fa-heart"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-3">Wishlist & Save</h3>
                <p class="text-gray-600 dark:text-gray-300">Save items for later and get notified when your favorite
                    products go on sale.</p>
            </div>
            <!-- Feature 3 -->
            <div
                class="p-8 rounded-2xl bg-gray-50 dark:bg-gray-700 hover:bg-yellow-50 dark:hover:bg-gray-600 transition duration-300 text-center group">
                <div
                    class="w-16 h-16 bg-yellow-100 text-yellow-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl group-hover:scale-110 transition">
                    <i class="fas fa-bolt"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-3">Hot Deals</h3>
                <p class="text-gray-600 dark:text-gray-300">Access exclusive flash sales and limited-time offers updated
                    daily.</p>
            </div>
            <!-- Feature 4 -->
            <div
                class="p-8 rounded-2xl bg-gray-50 dark:bg-gray-700 hover:bg-green-50 dark:hover:bg-gray-600 transition duration-300 text-center group">
                <div
                    class="w-16 h-16 bg-green-100 text-green-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl group-hover:scale-110 transition">
                    <i class="fas fa-truck"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-3">Fast Delivery</h3>
                <p class="text-gray-600 dark:text-gray-300">Reliable shipping network ensuring your products arrive
                    safely and on time.</p>
            </div>
            <!-- Feature 5 -->
            <div
                class="p-8 rounded-2xl bg-gray-50 dark:bg-gray-700 hover:bg-purple-50 dark:hover:bg-gray-600 transition duration-300 text-center group">
                <div
                    class="w-16 h-16 bg-purple-100 text-purple-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl group-hover:scale-110 transition">
                    <i class="fas fa-lock"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-3">Secure Payment</h3>
                <p class="text-gray-600 dark:text-gray-300">Encrypted transactions and multiple payment gateways for
                    worry-free shopping.</p>
            </div>
            <!-- Feature 6 -->
            <div
                class="p-8 rounded-2xl bg-gray-50 dark:bg-gray-700 hover:bg-indigo-50 dark:hover:bg-gray-600 transition duration-300 text-center group">
                <div
                    class="w-16 h-16 bg-indigo-100 text-indigo-600 rounded-full flex items-center justify-center mx-auto mb-6 text-2xl group-hover:scale-110 transition">
                    <i class="fas fa-headset"></i>
                </div>
                <h3 class="text-xl font-bold text-gray-800 dark:text-white mb-3">24/7 Support</h3>
                <p class="text-gray-600 dark:text-gray-300">Our dedicated support team is always ready to assist you
                    with any inquiries.</p>
            </div>
        </div>
    </div>
</section>

<!-- How Shopping Works -->
<section class="py-16 bg-gray-50 dark:bg-gray-900">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center text-gray-800 dark:text-gray-100 mb-12">How it Works</h2>
        <div class="flex flex-col md:flex-row justify-center items-center gap-8 relative">
            <!-- Connecting Line (Desktop) -->
            <div
                class="hidden md:block absolute top-1/2 left-0 w-full h-1 bg-gray-200 dark:bg-gray-700 -z-10 transform -translate-y-1/2">
            </div>

            <!-- Step 1 -->
            <div
                class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg w-full md:w-64 text-center z-10 border border-gray-100 dark:border-gray-700">
                <div
                    class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center text-xl font-bold mx-auto mb-4">
                    1</div>
                <h4 class="font-bold text-lg mb-2 dark:text-white">Browse</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400">Explore thousands of products across various
                    categories.</p>
            </div>

            <!-- Step 2 -->
            <div
                class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg w-full md:w-64 text-center z-10 border border-gray-100 dark:border-gray-700">
                <div
                    class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center text-xl font-bold mx-auto mb-4">
                    2</div>
                <h4 class="font-bold text-lg mb-2 dark:text-white">Select</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400">View details and add your favorite items to cart or
                    wishlist.</p>
            </div>

            <!-- Step 3 -->
            <div
                class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg w-full md:w-64 text-center z-10 border border-gray-100 dark:border-gray-700">
                <div
                    class="w-12 h-12 bg-primary text-white rounded-full flex items-center justify-center text-xl font-bold mx-auto mb-4">
                    3</div>
                <h4 class="font-bold text-lg mb-2 dark:text-white">Checkout</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400">Securely pay using your preferred method.</p>
            </div>

            <!-- Step 4 -->
            <div
                class="bg-white dark:bg-gray-800 p-6 rounded-xl shadow-lg w-full md:w-64 text-center z-10 border border-gray-100 dark:border-gray-700">
                <div
                    class="w-12 h-12 bg-success bg-green-500 text-white rounded-full flex items-center justify-center text-xl font-bold mx-auto mb-4">
                    4</div>
                <h4 class="font-bold text-lg mb-2 dark:text-white">Delivery</h4>
                <p class="text-sm text-gray-600 dark:text-gray-400">Track your order until it arrives at your doorstep.
                </p>
            </div>
        </div>
    </div>
</section>

<!-- Why Choose Us -->
<section class="py-16 bg-white dark:bg-gray-800">
    <div class="container mx-auto px-6">
        <h2 class="text-3xl font-bold text-center text-gray-800 dark:text-gray-100 mb-12">Why Choose Us?</h2>
        <div class="grid grid-cols-1 md:grid-cols-2 lg:grid-cols-4 gap-6">
            <div class="flex items-start gap-4 p-4 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                <i class="fas fa-check-circle text-green-500 text-2xl mt-1"></i>
                <div>
                    <h4 class="font-bold text-lg dark:text-white">Verified Sellers</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">We vet every seller to ensure authenticity.</p>
                </div>
            </div>
            <div class="flex items-start gap-4 p-4 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                <i class="fas fa-undo text-blue-500 text-2xl mt-1"></i>
                <div>
                    <h4 class="font-bold text-lg dark:text-white">Easy Returns</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">30-day hassle-free return policy.</p>
                </div>
            </div>
            <div class="flex items-start gap-4 p-4 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                <i class="fas fa-headset text-purple-500 text-2xl mt-1"></i>
                <div>
                    <h4 class="font-bold text-lg dark:text-white">24/7 Support</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">Always here to help you.</p>
                </div>
            </div>
            <div class="flex items-start gap-4 p-4 rounded-lg hover:bg-gray-50 dark:hover:bg-gray-700 transition">
                <i class="fas fa-wallet text-yellow-500 text-2xl mt-1"></i>
                <div>
                    <h4 class="font-bold text-lg dark:text-white">Secure Payments</h4>
                    <p class="text-sm text-gray-600 dark:text-gray-400">UPI, Cards, and Wallet options.</p>
                </div>
            </div>
        </div>
    </div>
</section>

<!-- Trust & Security -->
<section class="py-16 bg-gray-900 text-white relative overflow-hidden">
    <div class="absolute inset-0 bg-blue-900 opacity-20"></div>
    <div class="container mx-auto px-6 text-center relative z-10">
        <h2 class="text-3xl font-bold mb-8">Trust & Security</h2>
        <div class="flex flex-wrap justify-center gap-12">
            <div class="flex flex-col items-center gap-3">
                <i class="fas fa-shield-alt text-4xl text-green-400"></i>
                <span class="font-medium text-lg">Data Protection</span>
            </div>
            <div class="flex flex-col items-center gap-3">
                <i class="fas fa-lock text-4xl text-yellow-400"></i>
                <span class="font-medium text-lg">SSL Encrypted</span>
            </div>
            <div class="flex flex-col items-center gap-3">
                <i class="fas fa-user-secret text-4xl text-purple-400"></i>
                <span class="font-medium text-lg">Privacy First</span>
            </div>
        </div>
    </div>
</section>

<!-- CTA Section -->
<section class="py-20 bg-gradient-to-r from-primary to-blue-600 text-white text-center">
    <div class="container mx-auto px-6">
        <h2 class="text-4xl font-bold mb-4">Start your smart shopping journey today</h2>
        <p class="text-xl mb-8 text-blue-100">Join thousands of happy customers and experience the difference.</p>
        <div class="flex justify-center gap-4">
            <a href="register.php"
                class="bg-white text-primary hover:bg-gray-100 px-8 py-3.5 rounded-full font-bold text-lg transition shadow-xl">
                Sign Up Now
            </a>
            <a href="deals.php"
                class="bg-transparent border-2 border-white hover:bg-white/10 text-white px-8 py-3.5 rounded-full font-bold text-lg transition">
                Explore Deals
            </a>
        </div>
    </div>
</section>

<style>
    @keyframes blob {
        0% {
            transform: translate(0px, 0px) scale(1);
        }

        33% {
            transform: translate(30px, -50px) scale(1.1);
        }

        66% {
            transform: translate(-20px, 20px) scale(0.9);
        }

        100% {
            transform: translate(0px, 0px) scale(1);
        }
    }

    .animate-blob {
        animation: blob 7s infinite;
    }

    .animation-delay-2000 {
        animation-delay: 2s;
    }

    .animation-delay-4000 {
        animation-delay: 4s;
    }
</style>

<?php require_once 'includes/footer.php'; ?>