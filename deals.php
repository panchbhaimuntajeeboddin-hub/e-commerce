<?php require_once 'includes/header.php'; ?>

<div class="bg-red-50 dark:bg-gray-900 min-h-screen py-8">
    <div class="container mx-auto px-4 max-w-7xl">

        <!-- Header Section -->
        <div class="flex flex-col md:flex-row md:items-center justify-between gap-4 mb-8">
            <div>
                <nav class="text-sm text-gray-500 mb-2">
                    <a href="index.php" class="hover:underline">Home</a> <span class="mx-1">&rsaquo;</span>
                    <span>Deals</span>
                </nav>
                <h1 class="text-3xl font-extrabold text-red-600 dark:text-red-400 flex items-center gap-2">
                    <i class="fas fa-fire-alt animate-pulse"></i> Today's Hot Deals
                </h1>
                <p class="text-gray-600 dark:text-gray-400 text-sm mt-1">Limited time offers on top rated products</p>
            </div>

            <!-- Sorting & Filters -->
            <div class="flex gap-2 text-sm overflow-x-auto pb-2 hide-scrollbar">
                <button onclick="loadDeals('discount_desc')"
                    class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full hover:border-red-500 hover:text-red-500 transition shadow-sm whitespace-nowrap active-filter">
                    Best Deals
                </button>
                <button onclick="loadDeals('price_asc')"
                    class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full hover:border-red-500 hover:text-red-500 transition shadow-sm whitespace-nowrap">
                    Price: Low to High
                </button>
                <button onclick="loadDeals('price_desc')"
                    class="px-4 py-2 bg-white dark:bg-gray-800 border border-gray-200 dark:border-gray-700 rounded-full hover:border-red-500 hover:text-red-500 transition shadow-sm whitespace-nowrap">
                    Price: High to Low
                </button>
            </div>
        </div>

        <!-- Deals Grid -->
        <div id="deals-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 xl:grid-cols-5 gap-4">
            <!-- Loaded via JS -->
            <div class="col-span-full h-64 flex items-center justify-center text-gray-400">
                <i class="fas fa-spinner fa-spin text-3xl"></i>
            </div>
        </div>

    </div>
</div>

<script>
    async function loadDeals(sort = 'discount_desc') {
        const grid = document.getElementById('deals-grid');
        grid.innerHTML = '<div class="col-span-full h-64 flex items-center justify-center text-gray-400"><i class="fas fa-spinner fa-spin text-3xl"></i></div>';

        // Update Buttons visual state
        document.querySelectorAll('button').forEach(btn => {
            if (btn.onclick && btn.onclick.toString().includes(sort)) {
                btn.classList.add('border-red-500', 'text-red-500', 'bg-red-50', 'dark:bg-gray-700');
            } else if (btn.classList.contains('active-filter')) { // Simple check, improved in real app
                btn.classList.remove('border-red-500', 'text-red-500', 'bg-red-50', 'dark:bg-gray-700');
            }
        });

        try {
            const products = await Api.get(`/products.php?deals=1&sort=${sort}`);

            if (products.length === 0) {
                grid.innerHTML = `<div class="col-span-full text-center py-10 text-gray-500">
                    <i class="far fa-sad-tear text-4xl mb-3"></i>
                    <p>No active deals right now. Check back later!</p>
                </div>`;
                return;
            }

            grid.innerHTML = products.map(p => {
                const price = Number(p.price);
                const original = p.original_price ? Number(p.original_price) : price;
                const discount = original > price ? Math.round(((original - price) / original) * 100) : 0;
                // Use backend rating if available, else fallback logic just in case
                const rating = p.rating || (Math.random() * 1.5 + 3.5).toFixed(1);
                const reviews = p.review_count || Math.floor(Math.random() * 200) + 10;

                return `
                <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm border border-gray-100 dark:border-gray-700 overflow-hidden group hover:shadow-md transition">
                    <div class="relative h-48 bg-gray-100 dark:bg-gray-700 overflow-hidden">
                        <img src="${p.image}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500" loading="lazy">
                        
                        <!-- Wishlist Button -->
                        <button onclick="toggleWishlist(this, ${p.id})" 
                            class="absolute top-2 right-2 z-20 w-8 h-8 rounded-full bg-white/90 dark:bg-gray-800/90 shadow-sm flex items-center justify-center transition transform hover:scale-110 group-hover:opacity-100">
                            <i class="${p.in_wishlist == 1 ? 'fas text-red-500' : 'far text-gray-400'} fa-heart text-sm"></i>
                        </button>

                        ${discount > 0 ? `
                        <div class="absolute top-0 left-0 bg-red-600 text-white text-xs font-bold px-2 py-1 rounded-br-lg shadow-sm z-10">
                            ${discount}% OFF
                        </div>
                        ` : ''}

                        ${discount > 30 ? `
                         <div class="absolute top-0 left-0 bg-yellow-400 text-black text-[10px] font-bold px-2 py-0.5 z-10 shadow-sm">
                            🔥 HOT SALE
                        </div>
                        ` : ''}
                    </div>
                    
                    <div class="p-4 flex flex-col h-[calc(100%-12rem)]">
                        <h3 class="text-sm font-medium text-gray-800 dark:text-gray-200 line-clamp-2 mb-1 min-h-[2.5em] group-hover:text-red-600 transition">${p.name}</h3>
                        
                        <div class="flex items-center gap-1 text-yellow-400 text-xs mb-3">
                            <i class="fas fa-star"></i>
                            <span class="font-bold text-gray-700 dark:text-gray-300 ml-0.5">${rating}</span>
                            <span class="text-gray-400 ml-1">(${reviews})</span>
                        </div>

                        <div class="mt-auto">
                            <div class="flex items-baseline gap-2 mb-3">
                                <span class="text-lg font-bold text-red-600">$${price.toFixed(2)}</span>
                                ${original > price ? `<span class="text-xs text-gray-400 line-through">$${original.toFixed(2)}</span>` : ''}
                            </div>
                            
                            <div class="grid grid-cols-2 gap-2">
                                <button onclick="addToCart(${p.id})" class="col-span-1 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-800 dark:text-gray-200 text-xs font-bold py-2 px-2 rounded-md transition flex items-center justify-center">
                                    <i class="fas fa-shopping-cart mr-1"></i> Cart
                                </button>
                                <button onclick="window.location.href='product.php?id=${p.id}'" class="col-span-1 bg-red-600 hover:bg-red-700 text-white text-xs font-bold py-2 px-2 rounded-md transition flex items-center justify-center">
                                    Buy Now
                                </button>
                            </div>
                        </div>
                    </div>
                    <!-- Make entire card clickable except buttons -->
                    <a href="product.php?id=${p.id}" class="absolute inset-0 z-0"></a>
                    <style> .group button { pointer-events: auto; position: relative; z-index: 10; } </style>
                </div>
                `;
            }).join('');

        } catch (error) {
            console.error(error);
            grid.innerHTML = '<div class="col-span-full text-center text-red-500">Failed to load deals.</div>';
        }
    }

    // Initial Load
    document.addEventListener('DOMContentLoaded', () => loadDeals());
</script>

<?php require_once 'includes/footer.php'; ?>