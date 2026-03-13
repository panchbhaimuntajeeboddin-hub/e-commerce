<?php require_once 'includes/header.php'; ?>

<!-- Custom Styles -->
<style>
    .support-module {
        transition: all 0.2s ease-in-out;
    }

    .support-module:hover {
        transform: translateY(-2px);
        box-shadow: 0 4px 6px -1px rgba(0, 0, 0, 0.1), 0 2px 4px -1px rgba(0, 0, 0, 0.06);
    }

    .support-module.active {
        border-left: 4px solid #3B82F6;
        /* Primary Blue */
        background-color: #EFF6FF;
        /* Blue-50 */
    }

    .fade-in {
        animation: fadeIn 0.3s ease-in-out;
    }

    @keyframes fadeIn {
        from {
            opacity: 0;
            transform: translateY(10px);
        }

        to {
            opacity: 1;
            transform: translateY(0);
        }
    }
</style>

<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-6xl">

        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-6" aria-label="Breadcrumb">
            <a href="index.php" class="hover:underline">Home</a>
            <span class="mx-1">&rsaquo;</span>
            <a href="contact.php" class="hover:underline" onclick="loadPage('default')">Contact Us</a>
            <span id="breadcrumb-current" class="hidden">
                <span class="mx-1">&rsaquo;</span>
                <span class="text-gray-800 dark:text-gray-200 font-medium" id="breadcrumb-title"></span>
            </span>
        </nav>

        <h1 class="text-3xl font-bold text-gray-800 dark:text-white mb-2">Customer Service</h1>
        <p class="text-gray-600 dark:text-gray-400 mb-8">Choose a topic below or scroll down to contact us.</p>

        <div class="flex flex-col lg:flex-row gap-8">

            <!-- Left Sidebar: Quick Solutions Modules -->
            <div class="lg:w-1/3 space-y-4">
                <h2 class="font-bold text-gray-800 dark:text-white mb-2 px-1">Quick Solutions</h2>

                <div class="space-y-3">
                    <!-- Module 1: Your Orders -->
                    <button onclick="loadPage('orders')"
                        class="support-module w-full bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 flex items-center gap-4 text-left group">
                        <div
                            class="w-10 h-10 rounded-full bg-blue-100 dark:bg-blue-900 text-blue-600 dark:text-blue-200 flex items-center justify-center text-lg">
                            <i class="fas fa-box"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 dark:text-gray-200 group-hover:text-primary transition">
                                Your Orders</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Track, return, or buy things again</p>
                        </div>
                        <i class="fas fa-chevron-right ml-auto text-gray-300"></i>
                    </button>

                    <!-- Module 2: Returns & Refunds -->
                    <button onclick="loadPage('returns')"
                        class="support-module w-full bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 flex items-center gap-4 text-left group">
                        <div
                            class="w-10 h-10 rounded-full bg-yellow-100 dark:bg-yellow-900 text-yellow-600 dark:text-yellow-200 flex items-center justify-center text-lg">
                            <i class="fas fa-undo"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 dark:text-gray-200 group-hover:text-primary transition">
                                Returns & Refunds</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Return or exchange items</p>
                        </div>
                        <i class="fas fa-chevron-right ml-auto text-gray-300"></i>
                    </button>

                    <!-- Module 3: Payment Settings -->
                    <button onclick="loadPage('payment')"
                        class="support-module w-full bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 flex items-center gap-4 text-left group">
                        <div
                            class="w-10 h-10 rounded-full bg-green-100 dark:bg-green-900 text-green-600 dark:text-green-200 flex items-center justify-center text-lg">
                            <i class="fas fa-credit-card"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 dark:text-gray-200 group-hover:text-primary transition">
                                Payment Settings</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Add or remove payment methods</p>
                        </div>
                        <i class="fas fa-chevron-right ml-auto text-gray-300"></i>
                    </button>

                    <!-- Module 4: Account Security -->
                    <button onclick="loadPage('security')"
                        class="support-module w-full bg-white dark:bg-gray-800 p-4 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 flex items-center gap-4 text-left group">
                        <div
                            class="w-10 h-10 rounded-full bg-purple-100 dark:bg-purple-900 text-purple-600 dark:text-purple-200 flex items-center justify-center text-lg">
                            <i class="fas fa-user-shield"></i>
                        </div>
                        <div>
                            <h3 class="font-bold text-gray-800 dark:text-gray-200 group-hover:text-primary transition">
                                Account Security</h3>
                            <p class="text-xs text-gray-500 dark:text-gray-400">Password and Direct-ID login</p>
                        </div>
                        <i class="fas fa-chevron-right ml-auto text-gray-300"></i>
                    </button>

                    <!-- Original "General Help" Link acting as reset -->
                    <button onclick="loadPage('default')"
                        class="w-full text-center py-2 text-sm text-primary hover:underline mt-2">
                        View General Contact Form
                    </button>
                </div>
            </div>

            <!-- Right: Dynamic Content Area -->
            <div
                class="lg:w-2/3 bg-white dark:bg-gray-800 p-6 md:p-8 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 min-h-[500px] relative">

                <!-- 1. Default: Contact Form -->
                <div id="view-default" class="view-section fade-in">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Send us a message</h2>
                    <form action="#" method="POST" class="space-y-4">
                        <!-- Same form structure as before -->
                        <div class="grid md:grid-cols-2 gap-4">
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Your
                                    Name</label>
                                <input type="text"
                                    class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-md shadow-sm focus:ring-primary focus:border-primary p-2 border"
                                    placeholder="John Doe">
                            </div>
                            <div>
                                <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Email
                                    Address</label>
                                <input type="email"
                                    class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-md shadow-sm focus:ring-primary focus:border-primary p-2 border"
                                    placeholder="john@example.com">
                            </div>
                        </div>

                        <div>
                            <label class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Issue
                                Type</label>
                            <select
                                class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-md shadow-sm focus:ring-primary focus:border-primary p-2 border">
                                <option>Order Issue</option>
                                <option>Billing / Payment</option>
                                <option>Technical Support</option>
                                <option>Returns</option>
                                <option>Other</option>
                            </select>
                        </div>

                        <div>
                            <label
                                class="block text-sm font-medium text-gray-700 dark:text-gray-300 mb-1">Message</label>
                            <textarea rows="5"
                                class="w-full border-gray-300 dark:border-gray-600 dark:bg-gray-700 rounded-md shadow-sm focus:ring-primary focus:border-primary p-2 border"
                                placeholder="Describe your issue..."></textarea>
                        </div>

                        <div class="pt-2">
                            <button type="button" onclick="showToast('Message sent! We will contact you shortly.')"
                                class="bg-yellow-400 hover:bg-yellow-500 text-gray-900 font-bold py-2 px-6 rounded-md shadow-sm transition w-full sm:w-auto">
                                Send Message
                            </button>
                        </div>
                    </form>
                </div>

                <!-- 2. Orders View -->
                <div id="view-orders" class="view-section hidden fade-in">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Your Orders</h2>

                    <?php if (!isLoggedIn()): ?>
                        <div class="text-center py-10">
                            <div class="mb-4 text-gray-400 text-5xl"><i class="fas fa-lock"></i></div>
                            <p class="text-gray-600 dark:text-gray-400 mb-4">Please login to view your orders.</p>
                            <a href="login.php"
                                class="inline-block bg-primary text-white px-6 py-2 rounded-full font-medium hover:bg-blue-600 transition">Login</a>
                        </div>
                    <?php else: ?>
                        <!-- Real Fetch Logic (Mocked for now with JS fetch call) -->
                        <div id="orders-list" class="space-y-4">
                            <div class="animate-pulse space-y-3">
                                <div class="h-20 bg-gray-100 dark:bg-gray-700 rounded"></div>
                                <div class="h-20 bg-gray-100 dark:bg-gray-700 rounded"></div>
                            </div>
                        </div>
                    <?php endif; ?>
                </div>

                <!-- 3. Returns View -->
                <div id="view-returns" class="view-section hidden fade-in">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Returns & Refunds</h2>
                    <div
                        class="bg-blue-50 dark:bg-gray-700 p-4 rounded-lg border border-blue-100 dark:border-gray-600 mb-6">
                        <h3 class="font-bold text-gray-800 dark:text-white mb-2"><i
                                class="fas fa-info-circle text-blue-500"></i> Return Policy</h3>
                        <p class="text-sm text-gray-600 dark:text-gray-300">Items can be returned within 30 days of
                            delivery. They must be unused and in original packaging.</p>
                    </div>

                    <h3 class="font-bold text-gray-800 dark:text-white mb-3">Recent Returnable Items</h3>
                    <div class="text-center py-8 border border-dashed border-gray-300 rounded-lg">
                        <p class="text-gray-500">No recent orders eligible for return.</p>
                        <button class="mt-4 text-primary font-medium hover:underline">View Return History</button>
                    </div>
                </div>

                <!-- 4. Payment View -->
                <div id="view-payment" class="view-section hidden fade-in">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Payment Settings</h2>

                    <div class="space-y-4">
                        <div class="flex items-center justify-between p-4 border rounded-lg dark:border-gray-600">
                            <div class="flex items-center gap-3">
                                <i class="fab fa-cc-visa text-3xl text-blue-600"></i>
                                <div>
                                    <p class="font-bold text-gray-800 dark:text-gray-200">Visa ending in 4242</p>
                                    <p class="text-xs text-gray-500">Expires 12/28</p>
                                </div>
                            </div>
                            <button class="text-red-500 hover:text-red-700 text-sm">Remove</button>
                        </div>

                        <button
                            class="w-full py-3 border-2 border-dashed border-gray-300 dark:border-gray-600 rounded-lg text-gray-500 hover:border-primary hover:text-primary transition flex items-center justify-center gap-2">
                            <i class="fas fa-plus"></i> Add New Payment Method
                        </button>
                    </div>
                </div>

                <!-- 5. Security View -->
                <div id="view-security" class="view-section hidden fade-in">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-4">Account Security</h2>

                    <div class="space-y-6">
                        <div>
                            <h3 class="font-bold text-gray-800 dark:text-gray-200 mb-2">Password</h3>
                            <button
                                class="px-4 py-2 border rounded hover:bg-gray-50 dark:hover:bg-gray-700 dark:border-gray-600 text-gray-700 dark:text-gray-300 text-sm">Change
                                Password</button>
                        </div>
                        <hr class="dark:border-gray-700">
                        <div>
                            <h3 class="font-bold text-gray-800 dark:text-gray-200 mb-2">Two-Step Verification</h3>
                            <div class="flex items-center justify-between">
                                <span class="text-sm text-gray-600 dark:text-gray-400">Add an extra layer of security to
                                    your account.</span>
                                <span class="text-green-600 text-sm font-bold">Enabled</span>
                            </div>
                            <button class="mt-2 text-primary text-sm hover:underline">Manage 2SV Settings</button>
                        </div>
                        <hr class="dark:border-gray-700">
                        <div>
                            <h3 class="font-bold text-gray-800 dark:text-gray-200 mb-2">Secure Devices</h3>
                            <p class="text-sm text-gray-600 dark:text-gray-400">You are currently logged in on:
                                <strong>Windows PC (Chrome)</strong></p>
                            <button class="mt-2 text-primary text-sm hover:underline">Sign out of all other
                                devices</button>
                        </div>
                    </div>
                </div>

            </div>

        </div>
    </div>
</div>

<script>
    async function loadPage(view) {
        // 1. Update UI Active State
        // Reset all modules
        document.querySelectorAll('.support-module').forEach(el => {
            el.classList.remove('active');
            el.classList.remove('ring-2', 'ring-blue-100'); // Clean up any old rings
        });

        // Find clicked button (approximate match via onclick attribute or handling event)
        // Since we pass string, we manually set active/highlight logic if needed based on the view
        // Better: We can just use the index, but let's assume the user clicked one.
        // Actually, let's just highlight based on view for visual clarity if we had IDs

        // 2. Hide all views, Show requested view
        document.querySelectorAll('.view-section').forEach(el => el.classList.add('hidden'));
        document.getElementById(`view-${view}`).classList.remove('hidden');

        // 3. Update Breadcrumb
        const breadcrumbTitle = document.getElementById('breadcrumb-title');
        const breadcrumbContainer = document.getElementById('breadcrumb-current');

        if (view === 'default') {
            breadcrumbContainer.classList.add('hidden');
        } else {
            breadcrumbContainer.classList.remove('hidden');
            let title = '';
            if (view === 'orders') title = 'Your Orders';
            if (view === 'returns') title = 'Returns & Refunds';
            if (view === 'payment') title = 'Payment Settings';
            if (view === 'security') title = 'Account Security';
            breadcrumbTitle.innerText = title;
        }

        // 4. Specific Logic (Data Fetching)
        if (view === 'orders') {
            const list = document.getElementById('orders-list');
            if (list && !list.dataset.loaded) {
                try {
                    const orders = await Api.get('/orders.php');
                    if (orders.length === 0) {
                        list.innerHTML = '<p class="text-gray-500">No orders found.</p>';
                    } else {
                        list.innerHTML = orders.map(o => `
                            <div class="border dark:border-gray-700 rounded-lg p-4 flex justify-between items-center">
                                <div>
                                    <p class="font-bold text-sm">Order #${o.id}</p>
                                    <p class="text-xs text-gray-500">${new Date(o.created_at).toLocaleDateString()}</p>
                                    <p class="font-medium text-green-600 text-sm">${o.status || 'Processing'}</p>
                                </div>
                                <div class="text-right">
                                    <p class="font-bold">$${Number(o.total_price).toFixed(2)}</p>
                                    <button class="text-primary text-xs hover:underline mt-1">View Invoice</button>
                                </div>
                            </div>
                         `).join('');
                    }
                    list.dataset.loaded = "true";
                } catch (e) {
                    // If user is not logged in or error
                    // list.innerHTML = '<p class="text-gray-500">Please login to view orders.</p>';
                }
            }
        }
    }
</script>

<?php require_once 'includes/footer.php'; ?>