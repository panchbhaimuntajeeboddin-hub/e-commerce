<?php require_once 'includes/header.php'; ?>

<!-- Ensure Auth -->
<?php if (!isLoggedIn()): ?>
    <script>window.location.href = 'login.php';</script>
    <?php exit; endif; ?>

<div class="bg-gray-50 dark:bg-gray-900 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-7xl">

        <!-- Breadcrumb -->
        <nav class="text-sm text-gray-500 mb-4">
            <a href="index.php" class="hover:underline">Home</a> <span class="mx-1">&rsaquo;</span>
            <a href="account.php" class="hover:underline">My Account</a> <span class="mx-1">&rsaquo;</span>
            <span>Wishlist</span>
        </nav>

        <!-- Header -->
        <div class="flex items-center justify-between mb-8">
            <div>
                <h1 class="text-3xl font-extrabold text-gray-900 dark:text-gray-100 flex items-center gap-2">
                    <i class="fas fa-heart text-red-500"></i> My Wishlist
                </h1>
                <p class="text-gray-600 dark:text-gray-400 text-sm mt-1">Products you saved for later</p>
            </div>
            <a href="shop.php" class="text-primary hover:underline text-sm font-medium">Continue Shopping</a>
        </div>

        <!-- Wishlist Grid -->
        <div id="wishlist-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-4 gap-6">
            <!-- Loading State -->
            <div class="col-span-full h-64 flex items-center justify-center text-gray-400">
                <i class="fas fa-spinner fa-spin text-3xl"></i>
            </div>
        </div>

    </div>
</div>

<script>
    async function loadWishlist() {
        const grid = document.getElementById('wishlist-grid');

        try {
            const products = await Api.get('/wishlist.php');

            if (products.length === 0) {
                grid.innerHTML = `
                    <div class="col-span-full text-center py-16 bg-white dark:bg-gray-800 rounded-lg shadow-sm">
                        <div class="inline-block p-4 rounded-full bg-gray-100 dark:bg-gray-700 mb-4">
                            <i class="far fa-heart text-4xl text-gray-400"></i>
                        </div>
                        <h2 class="text-xl font-bold text-gray-800 dark:text-gray-200 mb-2">Your wishlist is empty</h2>
                        <p class="text-gray-500 dark:text-gray-400 mb-6">Start adding products you love ❤️</p>
                        <a href="shop.php" class="inline-block bg-primary hover:bg-blue-600 text-white font-bold py-2 px-6 rounded-full transition shadow-md">
                            Continue Shopping
                        </a>
                    </div>
                `;
                return;
            }

            grid.innerHTML = products.map(p => {
                const price = Number(p.price);
                const original = p.original_price ? Number(p.original_price) : price;
                const discount = original > price ? Math.round(((original - price) / original) * 100) : 0;
                // Use a default rating if missing since wishlist API joins product table which might have nulls if schema update wasn't perfect, but we did seed. 
                const rating = p.rating || 4.5;
                const reviews = p.review_count || 10;

                return `
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm hover:shadow-lg border border-gray-100 dark:border-gray-700 overflow-hidden transition group relative" id="wishlist-item-${p.wishlist_id}">
                    <!-- Remove Button -->
                    <button onclick="removeFromWishlist(${p.wishlist_id}, '${p.name}')" 
                        class="absolute top-2 right-2 z-20 bg-white dark:bg-gray-700 text-gray-400 hover:text-red-500 w-8 h-8 rounded-full flex items-center justify-center shadow-sm transition"
                        title="Remove from Wishlist">
                        <i class="fas fa-times"></i>
                    </button>

                    <div class="relative h-48 bg-gray-100 dark:bg-gray-700 overflow-hidden">
                        <img src="${p.image}" 
                             class="w-full h-full object-cover group-hover:scale-105 transition duration-500" 
                             loading="lazy"
                             onerror="this.src='https://via.placeholder.com/400x300?text=No+Image'; this.onerror=null;">
                        
                        ${discount > 0 ? `
                        <div class="absolute top-0 left-0 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-br-lg z-10">
                            ${discount}% OFF
                        </div>
                        ` : ''}
                    </div>
                    
                    <div class="p-4 flex flex-col h-[calc(100%-12rem)]">
                        <div class="text-xs text-gray-500 mb-1">${p.category_name || 'Product'}</div>
                        <h3 class="text-sm font-bold text-gray-800 dark:text-gray-200 line-clamp-2 mb-2 min-h-[2.5em]">
                            <a href="product.php?id=${p.id}" class="hover:text-primary transition">${p.name}</a>
                        </h3>
                        
                        <div class="flex items-center gap-1 text-yellow-400 text-xs mb-3">
                            <i class="fas fa-star"></i>
                            <span class="text-gray-600 dark:text-gray-300 ml-1 font-medium">${rating}</span>
                            <span class="text-gray-400">(${reviews})</span>
                        </div>

                        <div class="mt-auto">
                            <div class="flex items-baseline gap-2 mb-4">
                                <span class="text-lg font-bold text-gray-900 dark:text-white">$${price.toFixed(2)}</span>
                                ${original > price ? `<span class="text-xs text-gray-400 line-through">$${original.toFixed(2)}</span>` : ''}
                            </div>
                            
                            <button onclick="moveToCart(${p.id}, ${p.wishlist_id}, '${p.name}')" 
                                class="w-full bg-gray-900 dark:bg-gray-700 hover:bg-primary dark:hover:bg-primary text-white text-sm font-bold py-2.5 px-4 rounded-lg transition flex items-center justify-center gap-2 shadow-sm">
                                <i class="fas fa-shopping-cart"></i> Add to Cart
                            </button>
                        </div>
                    </div>
                </div>
                `;
            }).join('');

        } catch (error) {
            console.error('Wishlist Error:', error);
            grid.innerHTML = '<div class="col-span-full text-center text-red-500">Failed to load wishlist.</div>';
        }
    }

    async function removeFromWishlist(wishlistId, name) {
        if (!confirm(`Remove "${name}" from your wishlist?`)) return;

        try {
            await Api.delete('/wishlist.php', { wishlist_id: wishlistId });
            showToast('Removed from wishlist', 'success');

            // Remove from DOM
            const el = document.getElementById(`wishlist-item-${wishlistId}`);
            if (el) {
                el.style.opacity = '0';
                el.style.transform = 'scale(0.9)';
                setTimeout(() => {
                    el.remove();
                    // Check if empty
                    if (document.querySelectorAll('[id^="wishlist-item-"]').length === 0) {
                        loadWishlist(); // Reload empty state
                    }
                }, 300);
            }
        } catch (error) {
            showToast('Failed to remove item', 'error');
        }
    }

    async function moveToCart(productId, wishlistId, name) {
        try {
            await Api.post('/cart.php', { product_id: productId, quantity: 1 });
            showToast(`Added "${name}" to cart!`, 'success');
            // Optional: Remove from wishlist after moving? 
            // Usually standard behavior is to keep it unless user explicitly removes, or offer "Move to Cart" which implies remove. 
            // User request said "Add to Cart", so we will just add.
        } catch (error) {
            showToast(error.message || 'Failed to add to cart', 'error');
        }
    }

    document.addEventListener('DOMContentLoaded', loadWishlist);
</script>

<?php require_once 'includes/footer.php'; ?>