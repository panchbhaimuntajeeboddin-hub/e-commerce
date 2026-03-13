<?php require_once 'includes/header.php'; ?>

<div class="flex flex-col md:flex-row gap-8">
    <!-- Sidebar Filters -->
    <aside class="w-full md:w-1/4">
        <div class="bg-white p-6 rounded-lg shadow-sm border border-gray-100 sticky top-24">
            <h3 class="text-lg font-bold mb-4 border-b pb-2">Filters</h3>

            <div class="space-y-4">
                <div>
                    <label class="block text-sm font-medium text-gray-700">Search</label>
                    <input type="text" id="search-input" class="w-full border rounded p-2"
                        placeholder="Product name...">
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Category</label>
                    <select id="category-select" class="w-full border rounded p-2">
                        <option value="">All Categories</option>
                        <option value="electronics">Electronics</option>
                        <option value="fashion">Fashion</option>
                        <option value="accessories">Accessories</option>
                    </select>
                </div>

                <div>
                    <label class="block text-sm font-medium text-gray-700">Max Price</label>
                    <input type="range" id="price-range" min="0" max="1000" step="10" class="w-full">
                    <div class="text-right text-sm text-gray-500" id="price-display">$1000</div>
                </div>
            </div>
        </div>
    </aside>

    <!-- Product Grid -->
    <main class="w-full md:w-3/4">
        <h1 class="text-2xl font-bold text-gray-800 mb-6">Shop</h1>

        <!-- Loading Spinner -->
        <div id="loading" class="hidden text-center py-10">
            <i class="fas fa-spinner fa-spin text-4xl text-primary"></i>
        </div>

        <div id="product-grid" class="grid grid-cols-1 sm:grid-cols-2 lg:grid-cols-3 gap-6">
            <!-- Products injected here via JS -->
        </div>
    </main>
</div>

<!-- Dynamic Script -->
<script>
    document.addEventListener('DOMContentLoaded', () => {
        loadProducts();

        const searchInput = document.getElementById('search-input');
        const categorySelect = document.getElementById('category-select');
        const priceRange = document.getElementById('price-range');
        const priceDisplay = document.getElementById('price-display');

        searchInput.addEventListener('input', debounce(loadProducts, 500));
        categorySelect.addEventListener('change', loadProducts);
        priceRange.addEventListener('input', (e) => {
            priceDisplay.textContent = '$' + e.target.value;
            loadProducts();
        });
    });

    async function loadProducts() {
        const search = document.getElementById('search-input').value;
        const category = document.getElementById('category-select').value;
        const maxPrice = document.getElementById('price-range').value;

        document.getElementById('loading').classList.remove('hidden');
        document.getElementById('product-grid').innerHTML = '';

        try {
            const query = new URLSearchParams({ search, category, max_price: maxPrice });
            const products = await Api.get(`/products.php?${query.toString()}`);

            const grid = document.getElementById('product-grid');

            if (products.length === 0) {
                grid.innerHTML = `<div class="col-span-full text-center text-gray-500 py-10">No products found.</div>`;
                return;
            }

            products.forEach(p => {
                const card = document.createElement('div');
                card.className = "bg-white rounded-lg shadow-sm hover:shadow-md transition border border-gray-100 overflow-hidden flex flex-col";
                card.innerHTML = `
                <div class="relative h-64 overflow-hidden bg-gray-100 group">
                    <img src="${p.image}" class="w-full h-full object-cover">
                    <!-- Wishlist Button -->
                    <button onclick="toggleWishlist(this, ${p.id})" 
                        class="absolute top-3 right-3 w-8 h-8 rounded-full bg-white/90 hover:bg-white shadow-sm flex items-center justify-center transition transform hover:scale-110 z-10">
                        <i class="${p.in_wishlist == 1 ? 'fas text-red-500' : 'far text-gray-400'} fa-heart text-lg"></i>
                    </button>
                </div>
                <div class="p-4 flex flex-col flex-grow">
                    <div class="text-xs text-gray-500 mb-1">${p.category_name || 'Product'}</div>
                    <h3 class="text-gray-800 font-bold mb-1 truncate">${p.name}</h3>
                    <p class="text-primary font-bold mb-4">$${Number(p.price).toFixed(2)}</p>
                    <button onclick="addToCart(${p.id})" class="mt-auto w-full bg-primary text-white py-2 rounded hover:bg-blue-600 transition flex items-center justify-center gap-2">
                         <i class="fas fa-shopping-cart"></i> Add to Cart
                    </button>
                    <a href="product.php?id=${p.id}" class="text-center text-xs text-gray-500 mt-2 hover:underline">View Details</a>
                </div>
            `;
                grid.appendChild(card);
            });
        } catch (e) {
            console.error(e);
            showToast('Global Error loading products', 'error');
        } finally {
            document.getElementById('loading').classList.add('hidden');
        }
    }

    function debounce(func, wait) {
        let timeout;
        return function executedFunction(...args) {
            const later = () => {
                clearTimeout(timeout);
                func(...args);
            };
            clearTimeout(timeout);
            timeout = setTimeout(later, wait);
        };
    }
</script>

<?php require_once 'includes/footer.php'; ?>