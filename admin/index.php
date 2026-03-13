<?php require_once 'header.php'; ?>

<h3 class="text-3xl font-medium text-gray-700 mb-6">Dashboard <span class="text-sm font-normal text-gray-500">(Live
        Updates)</span></h3>

<div id="stats-container" class="grid grid-cols-1 md:grid-cols-3 gap-6 mb-8">
    <!-- Stats injected via JS -->
    <div class="animate-pulse bg-gray-200 h-32 rounded-lg"></div>
    <div class="animate-pulse bg-gray-200 h-32 rounded-lg"></div>
    <div class="animate-pulse bg-gray-200 h-32 rounded-lg"></div>
</div>

<h4 class="text-xl font-bold text-gray-700 mb-4">Recent Orders</h4>
<div class="bg-white shadow-sm rounded-lg overflow-hidden">
    <table class="min-w-full leading-normal">
        <thead>
            <tr>
                <th
                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    ID</th>
                <th
                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Amount</th>
                <th
                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Status</th>
                <th
                    class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                    Date</th>
            </tr>
        </thead>
        <tbody id="recent-orders-body">
            <!-- JS Injected -->
        </tbody>
    </table>
</div>

<script>
    // Reuse the Api class from main assets, assuming we include it in admin header or here
    // Since Admin header might not have it, let's include it or assume path
</script>
<script src="../assets/js/api.js"></script>
<script>
    // Override API_BASE for Admin context if needed, or use relative
    // api.js uses http://localhost:8000/api which works fine

    document.addEventListener('DOMContentLoaded', loadStats);
    setInterval(loadStats, 30000); // Live update every 30s

    async function loadStats() {
        try {
            // We need to bypass the class if it's not loaded correctly, or just fetch
            const response = await fetch('http://localhost:8000/api/admin_stats.php');
            const data = await response.json();

            // Render Cards
            const container = document.getElementById('stats-container');
            container.innerHTML = `
            <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-blue-500">
                <div class="flex items-center">
                    <div class="p-3 rounded-full bg-blue-100 text-blue-500"><i class="fas fa-shopping-bag text-2xl"></i></div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500 font-medium">Total Orders</p>
                        <p class="text-2xl font-semibold text-gray-700">${data.orders_count}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-green-500">
                 <div class="flex items-center">
                    <div class="p-3 rounded-full bg-green-100 text-green-500"><i class="fas fa-box text-2xl"></i></div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500 font-medium">Products</p>
                        <p class="text-2xl font-semibold text-gray-700">${data.products_count}</p>
                    </div>
                </div>
            </div>
            <div class="bg-white rounded-lg shadow-sm p-6 border-l-4 border-yellow-500">
                 <div class="flex items-center">
                    <div class="p-3 rounded-full bg-yellow-100 text-yellow-500"><i class="fas fa-users text-2xl"></i></div>
                    <div class="ml-4">
                        <p class="text-sm text-gray-500 font-medium">Users</p>
                        <p class="text-2xl font-semibold text-gray-700">${data.users_count}</p>
                    </div>
                </div>
            </div>
        `;

            // Render Table
            const tbody = document.getElementById('recent-orders-body');
            tbody.innerHTML = '';
            data.recent_orders.forEach(order => {
                const tr = document.createElement('tr');
                tr.innerHTML = `
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">#${order.id}</td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm font-bold">$${Number(order.total_amount).toFixed(2)}</td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                    <span class="inline-block px-3 py-1 text-xs font-bold rounded-full ${order.status === 'paid' ? 'bg-green-100 text-green-800' : 'bg-yellow-100 text-yellow-800'}">
                        ${order.status}
                    </span>
                </td>
                <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-gray-500">${new Date(order.created_at).toLocaleDateString()}</td>
             `;
                tbody.appendChild(tr);
            });

        } catch (e) {
            console.error('Stats Load Error', e);
        }
    }
</script>

</div>
</main>
</div>
</body>

</html>