<?php require_once 'includes/header.php'; ?>

<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-12">
    <div class="container mx-auto px-4 max-w-6xl">
        <h1 class="text-3xl font-bold mb-8 text-gray-800 dark:text-white flex items-center gap-3">
            <i class="fas fa-shopping-cart text-primary"></i> Shopping Cart
        </h1>

        <!-- Loading Handler -->
        <div id="cart-loading" class="flex justify-center items-center h-64">
            <div class="animate-spin rounded-full h-12 w-12 border-b-2 border-primary"></div>
        </div>

        <!-- Empty State -->
        <div id="cart-empty" class="hidden text-center py-20 bg-white dark:bg-gray-800 rounded-2xl shadow-sm">
            <div class="mb-6 text-gray-300 dark:text-gray-600">
                <i class="fas fa-shopping-basket text-6xl"></i>
            </div>
            <h2 class="text-2xl font-bold text-gray-800 dark:text-white mb-2">Your cart is empty</h2>
            <p class="text-gray-500 dark:text-gray-400 mb-8">Looks like you haven't added anything yet.</p>
            <a href="shop.php"
                class="inline-flex items-center gap-2 bg-primary hover:bg-blue-600 text-white px-8 py-3 rounded-full font-bold transition transform hover:scale-105 shadow-lg">
                Start Shopping <i class="fas fa-arrow-right"></i>
            </a>
        </div>

        <!-- Cart Content -->
        <div id="cart-content" class="hidden flex flex-col lg:flex-row gap-8">

            <!-- Left: Cart Items -->
            <div class="lg:w-2/3 space-y-4" id="cart-items-container">
                <!-- Items injected here -->
            </div>

            <!-- Right: Summary -->
            <div class="lg:w-1/3">
                <div
                    class="bg-white dark:bg-gray-800 rounded-2xl shadow-sm p-6 sticky top-24 border border-gray-100 dark:border-gray-700">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6">Order Summary</h2>

                    <div class="space-y-3 text-gray-600 dark:text-gray-300 border-b dark:border-gray-700 pb-6">
                        <div class="flex justify-between">
                            <span>Subtotal</span>
                            <span class="font-medium text-gray-900 dark:text-white" id="summary-subtotal">$0.00</span>
                        </div>
                        <div class="flex justify-between">
                            <span class="flex items-center gap-1">Tax <span
                                    class="text-xs text-gray-400">(10%)</span></span>
                            <span class="font-medium text-gray-900 dark:text-white" id="summary-tax">$0.00</span>
                        </div>
                        <div class="flex justify-between">
                            <span>Shipping</span>
                            <span class="font-medium text-green-500">Free</span>
                        </div>
                    </div>

                    <div class="flex justify-between items-center py-6">
                        <span class="text-lg font-bold text-gray-800 dark:text-white">Total</span>
                        <span class="text-2xl font-bold text-primary" id="summary-total">$0.00</span>
                    </div>

                    <div class="space-y-3">
                        <button onclick="window.location.href='checkout.php'"
                            class="w-full bg-primary hover:bg-blue-600 text-white py-4 rounded-xl font-bold shadow-lg hover:shadow-xl transition-all transform hover:-translate-y-1 flex justify-center items-center gap-2">
                            Proceed to Checkout <i class="fas fa-lock"></i>
                        </button>
                        <a href="shop.php"
                            class="block w-full text-center text-gray-500 dark:text-gray-400 font-medium hover:text-primary transition py-2">
                            <i class="fas fa-arrow-left mr-1"></i> Continue Shopping
                        </a>
                    </div>
                </div>
            </div>
        </div>
    </div>
</div>

<script>
    document.addEventListener('DOMContentLoaded', initCart);

    let cartData = { items: [], total: 0 };
    const TAX_RATE = 0.10;

    async function initCart() {
        await fetchCart();
    }

    async function fetchCart() {
        try {
            const res = await Api.get('/cart.php');
            cartData = res;
            render();
        } catch (e) {
            console.error(e);
            showToast('Failed to load cart', 'error');
        } finally {
            document.getElementById('cart-loading').classList.add('hidden');
        }
    }

    function render() {
        const emptyEl = document.getElementById('cart-empty');
        const contentEl = document.getElementById('cart-content');
        const itemsContainer = document.getElementById('cart-items-container');

        if (!cartData.items || cartData.items.length === 0) {
            emptyEl.classList.remove('hidden');
            contentEl.classList.add('hidden');
            return;
        }

        emptyEl.classList.add('hidden');
        contentEl.classList.remove('hidden');

        // Render Items
        itemsContainer.innerHTML = cartData.items.map(item => `
        <div class="bg-white dark:bg-gray-800 rounded-xl p-4 sm:p-6 shadow-sm border border-gray-100 dark:border-gray-700 flex flex-col sm:flex-row items-center gap-6 transition-all hover:shadow-md" id="item-${item.id}">
            <!-- Image -->
            <div class="w-24 h-24 flex-shrink-0 bg-gray-100 rounded-lg overflow-hidden">
                <img src="${item.image}" alt="${item.name}" class="w-full h-full object-cover">
            </div>

            <!-- Details -->
            <div class="flex-grow text-center sm:text-left">
                <h3 class="font-bold text-lg text-gray-800 dark:text-white mb-1">
                    <a href="product.php?id=${item.product_id}" class="hover:text-primary transition">${item.name}</a>
                </h3>
                <p class="text-gray-500 dark:text-gray-400 text-sm mb-2">Price: $${Number(item.price).toFixed(2)}</p>
            </div>

            <!-- Controls -->
            <div class="flex flex-col sm:flex-row items-center gap-6">
                <!-- Quantity -->
                <div class="flex items-center gap-3 bg-gray-50 dark:bg-gray-700 rounded-lg p-1">
                    <button onclick="changeQty(${item.id}, -1)" 
                        class="w-8 h-8 flex items-center justify-center rounded-md bg-white dark:bg-gray-600 text-gray-600 dark:text-white shadow-sm hover:bg-gray-100 dark:hover:bg-gray-500 transition disabled:opacity-50"
                        ${item.quantity <= 1 ? 'disabled' : ''}>
                        <i class="fas fa-minus text-xs"></i>
                    </button>
                    <span class="w-8 text-center font-bold text-gray-800 dark:text-white">${item.quantity}</span>
                    <button onclick="changeQty(${item.id}, 1)" 
                        class="w-8 h-8 flex items-center justify-center rounded-md bg-white dark:bg-gray-600 text-gray-600 dark:text-white shadow-sm hover:bg-gray-100 dark:hover:bg-gray-500 transition">
                        <i class="fas fa-plus text-xs"></i>
                    </button>
                </div>

                <!-- Total -->
                <div class="text-right w-24">
                    <div class="font-bold text-lg text-gray-800 dark:text-white">$${(item.price * item.quantity).toFixed(2)}</div>
                </div>

                <!-- Delete -->
                <button onclick="removeItem(${item.id})" class="text-gray-400 hover:text-red-500 transition p-2" title="Remove Item">
                    <i class="fas fa-trash-alt"></i>
                </button>
            </div>
        </div>
    `).join('');

        renderTotals();
    }

    function renderTotals() {
        const subtotal = cartData.items.reduce((sum, item) => sum + (item.price * item.quantity), 0);
        const tax = subtotal * TAX_RATE;
        const total = subtotal + tax;

        document.getElementById('summary-subtotal').textContent = '$' + subtotal.toFixed(2);
        document.getElementById('summary-tax').textContent = '$' + tax.toFixed(2);
        document.getElementById('summary-total').textContent = '$' + total.toFixed(2);
    }

    async function changeQty(itemId, change) {
        const itemIndex = cartData.items.findIndex(i => i.id == itemId);
        if (itemIndex === -1) return;

        const item = cartData.items[itemIndex];
        const newQty = parseInt(item.quantity) + change;

        if (newQty < 1) return;

        // Optimistic Update
        const originalQty = item.quantity;
        item.quantity = newQty;

        // Partial re-render (or just update values could be better, but rerender is safe for now)
        render();

        // Specific loading feedback (optional, maybe global spinner is enough? lets keep it subtle)

        try {
            await Api.put('/cart.php', { id: itemId, quantity: newQty });
            updateCartBadge();
        } catch (e) {
            // Revert on error
            item.quantity = originalQty;
            render();
            showToast(e.message || 'Failed to update quantity', 'error');
        }
    }

    async function removeItem(itemId) {
        if (!confirm('Are you sure you want to remove this item?')) return;

        // Optimistic removal
        const originalItems = [...cartData.items];
        cartData.items = cartData.items.filter(i => i.id != itemId);
        render();

        try {
            await Api.delete('/cart.php', { id: itemId });
            updateCartBadge();
            showToast('Item removed');
        } catch (e) {
            // Revert
            cartData.items = originalItems;
            render();
            showToast('Failed to remove item', 'error');
        }
    }
</script>

<?php require_once 'includes/footer.php'; ?>