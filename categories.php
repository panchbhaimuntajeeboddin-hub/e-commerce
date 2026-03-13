<?php require_once 'includes/header.php'; ?>

<!-- Custom Styles for Category Page -->
<style>
    .hide-scrollbar::-webkit-scrollbar {
        display: none;
    }

    .hide-scrollbar {
        -ms-overflow-style: none;
        scrollbar-width: none;
    }

    .category-card:hover {
        transform: translateY(-2px);
    }

    .active-category {
        border-left: 4px solid #3B82F6;
        background-color: #EFF6FF;
    }

    /* Mobile Search Bar Sticky */
    .sticky-search {
        position: sticky;
        top: 64px;
        /* Below global header */
        z-index: 40;
    }

    @media (max-width: 768px) {
        .sticky-search {
            top: 0;
            /* If we hide global header on mobile, or just stack */
        }
    }
</style>

<div class="bg-gray-50 dark:bg-gray-900 min-h-screen pb-20">

    <!-- 🔍 Top Search Bar (Mobile Focused) -->
    <div class="bg-white dark:bg-gray-800 p-4 sticky-search shadow-sm md:hidden">
        <div
            class="relative flex items-center w-full h-12 rounded-lg focus-within:shadow-lg bg-gray-100 dark:bg-gray-700 overflow-hidden">
            <div class="grid place-items-center h-full w-12 text-gray-400">
                <i class="fas fa-search"></i>
            </div>
            <input class="peer h-full w-full outline-none text-sm text-gray-700 dark:text-gray-200 pr-2 bg-transparent"
                type="text" id="cat-search" placeholder="Search or ask a question..." />
            <div class="flex items-center pr-4 gap-3 text-gray-500">
                <button><i class="fas fa-camera"></i></button>
                <button><i class="fas fa-microphone"></i></button>
            </div>
        </div>
    </div>

    <!-- Main Content Grid -->
    <div class="container mx-auto max-w-7xl md:py-8 flex gap-6">

        <!-- ⭐ Top Picks Sidebar (Desktop Only) -->
        <aside class="hidden md:block w-64 bg-white dark:bg-gray-800 rounded-lg shadow-sm h-fit sticky top-24 overflow-hidden">
            <div class="p-4 font-bold text-gray-700 dark:text-gray-200 border-b dark:border-gray-700">Top Picks</div>
            <nav class="flex flex-col text-sm text-gray-600 dark:text-gray-400">
                <button onclick="filterCategories('all')" class="sidebar-link w-full text-left p-4 hover:bg-gray-50 dark:hover:bg-gray-700 font-medium flex items-center justify-between active-category" data-group="all">
                    <span>For You</span>
                    <i class="fas fa-chevron-right text-xs"></i>
                </button>
                <button onclick="filterCategories('electronics')" class="sidebar-link w-full text-left p-4 hover:bg-gray-50 dark:hover:bg-gray-700 flex items-center justify-between" data-group="electronics">
                    <span>Mobiles & Electronics</span>
                </button>
                <button onclick="filterCategories('fashion')" class="sidebar-link w-full text-left p-4 hover:bg-gray-50 dark:hover:bg-gray-700 flex items-center justify-between" data-group="fashion">
                    <span>Fashion & Beauty</span>
                </button>
                <button onclick="filterCategories('home')" class="sidebar-link w-full text-left p-4 hover:bg-gray-50 dark:hover:bg-gray-700 flex items-center justify-between" data-group="home">
                    <span>Home & Furniture</span>
                </button>
                <button onclick="filterCategories('deals')" class="sidebar-link w-full text-left p-4 hover:bg-gray-50 dark:hover:bg-gray-700 flex items-center justify-between" data-group="deals">
                    <span>Deals & Savings</span>
                    <span class="bg-red-100 text-red-600 text-xs px-2 py-0.5 rounded-full">New</span>
                </button>
            </nav>
        </aside>

        <!-- 🧩 Main Category Grid + Explore -->
        <main class="flex-1 w-full">

            <!-- Top Categories -->
            <div class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 md:p-6 mb-6 min-h-[400px]">
                <h2 class="text-xl font-bold text-gray-800 dark:text-white mb-6" id="category-title">Top Categories For You</h2>

                <div class="grid grid-cols-3 sm:grid-cols-4 lg:grid-cols-6 gap-x-4 gap-y-8" id="category-grid">
                    <!-- Injected via JS -->
                </div>
            </div>

            <!-- 🚀 Explore More Section -->
            <div class="bg-gradient-to-r from-indigo-50 to-blue-50 dark:from-gray-800 dark:to-gray-700 rounded-lg shadow-sm p-4 md:p-6 mb-6">
                <h3 class="text-lg font-bold text-gray-800 dark:text-white mb-4 flex items-center gap-2">
                    Explore More <i class="fas fa-rocket text-indigo-500"></i>
                </h3>

                <div class="flex gap-4 overflow-x-auto hide-scrollbar pb-2">
                    <!-- Prime Card -->
                    <a href="#" class="flex-shrink-0 w-36 h-24 bg-gradient-to-br from-blue-500 to-blue-700 rounded-xl relative overflow-hidden shadow-lg group">
                        <div class="absolute inset-0 flex flex-col items-center justify-center text-white">
                            <i class="fas fa-crown text-2xl mb-1 group-hover:scale-110 transition"></i>
                            <span class="font-bold">Prime</span>
                        </div>
                        <div class="absolute -bottom-4 -right-4 w-12 h-12 bg-white opacity-20 rounded-full"></div>
                    </a>

                    <!-- Budget Picks -->
                    <a href="#" class="flex-shrink-0 w-36 h-24 bg-white dark:bg-gray-900 rounded-xl relative overflow-hidden shadow border border-gray-100 dark:border-gray-600 group hover:border-primary transition">
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <i class="fas fa-tag text-2xl text-green-500 mb-1"></i>
                            <span class="font-bold text-gray-800 dark:text-white text-sm">Under $50</span>
                        </div>
                    </a>

                    <!-- Business -->
                    <a href="#" class="flex-shrink-0 w-36 h-24 bg-white dark:bg-gray-900 rounded-xl relative overflow-hidden shadow border border-gray-100 dark:border-gray-600 group hover:border-primary transition">
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <i class="fas fa-briefcase text-2xl text-gray-600 dark:text-gray-300 mb-1"></i>
                            <span class="font-bold text-gray-800 dark:text-white text-sm">Business</span>
                        </div>
                    </a>

                    <!-- Gifts -->
                    <a href="#" class="flex-shrink-0 w-36 h-24 bg-white dark:bg-gray-900 rounded-xl relative overflow-hidden shadow border border-gray-100 dark:border-gray-600 group hover:border-primary transition">
                        <div class="absolute inset-0 flex flex-col items-center justify-center">
                            <i class="fas fa-gift text-2xl text-red-500 mb-1"></i>
                            <span class="font-bold text-gray-800 dark:text-white text-sm">Gifts</span>
                        </div>
                    </a>
                </div>
            </div>

            <!-- 🛍️ Dynamic Product Display Area -->
            <div id="dynamic-products-section" class="bg-white dark:bg-gray-800 rounded-lg shadow-sm p-4 md:p-6 min-h-[500px] hidden">
                 <div class="flex items-center justify-between mb-6">
                    <h2 class="text-xl font-bold text-gray-800 dark:text-white" id="products-title">Featured Products</h2>
                    <a href="shop.php" class="text-primary text-sm font-medium hover:underline">View All</a>
                 </div>

                 <!-- Loader -->
                 <div id="products-loader" class="hidden py-12 text-center">
                     <i class="fas fa-spinner fa-spin text-4xl text-primary"></i>
                     <p class="mt-4 text-gray-500">Finding the best items for you...</p>
                 </div>

                 <!-- Grid -->
                 <div id="dynamic-products-grid" class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4">
                     <!-- Injected via JS -->
                 </div>
            </div>

        </main>
    </div>

    <!-- 🧭 Bottom Navigation Bar (Mobile) -->
    <div
        class="md:hidden fixed bottom-0 left-0 w-full bg-white dark:bg-gray-800 border-t dark:border-gray-700 flex justify-between items-center px-6 py-3 z-50 text-gray-500 dark:text-gray-400 text-xs font-medium">
        <a href="index.php" class="flex flex-col items-center gap-1 hover:text-primary transition">
            <i class="fas fa-home text-lg"></i>
            <span>Home</span>
        </a>
        <a href="account.php" class="flex flex-col items-center gap-1 hover:text-primary transition">
            <i class="fas fa-user text-lg"></i>
            <span>You</span>
        </a>
        <a href="categories.php" class="flex flex-col items-center gap-1 text-primary">
            <i class="fas fa-th-large text-lg"></i>
            <span>Categories</span>
        </a>
        <a href="cart.php" class="flex flex-col items-center gap-1 hover:text-primary transition relative">
            <i class="fas fa-shopping-cart text-lg"></i>
            <span>Cart</span>
            <!-- Badge -->
            <span id="mobile-cart-badge"
                class="absolute -top-1 -right-1 w-4 h-4 bg-red-500 text-white rounded-full flex items-center justify-center text-[10px] hidden">0</span>
        </a>
        <a href="#" class="flex flex-col items-center gap-1 hover:text-primary transition">
            <i class="fas fa-bars text-lg"></i>
            <span>Menu</span>
        </a>
    </div>
</div>

<script>
    // Data for Categories with Query Params
    const categoryGroups = {
        all: [
            {name: 'Mobiles', icon: 'fa-mobile-alt', bg: 'bg-blue-100 text-blue-600', params: {category: 'electronics', search: 'mobile'}},
            {name: 'Fashion', icon: 'fa-tshirt', bg: 'bg-pink-100 text-pink-600', params: {category: 'fashion'}},
            {name: 'Electronics', icon: 'fa-laptop', bg: 'bg-gray-100 text-gray-600', params: {category: 'electronics'}},
            {name: 'Travel', icon: 'fa-plane', bg: 'bg-sky-100 text-sky-600', params: {search: 'travel'}},
            {name: 'Deals', icon: 'fa-percentage', bg: 'bg-red-100 text-red-600', params: {deals: '1', sort: 'discount_desc'}},
            {name: 'Home', icon: 'fa-home', bg: 'bg-orange-100 text-orange-600', params: {search: 'home'}},
            {name: 'Needs', icon: 'fa-shopping-basket', bg: 'bg-green-100 text-green-600', params: {search: 'needs'}},
            {name: 'Beauty', icon: 'fa-magic', bg: 'bg-purple-100 text-purple-600', params: {search: 'beauty'}},
            {name: 'Furniture', icon: 'fa-couch', bg: 'bg-yellow-100 text-yellow-600', params: {search: 'furniture'}},
            {name: 'Toys', icon: 'fa-gamepad', bg: 'bg-teal-100 text-teal-600', params: {search: 'toys'}},
            {name: 'Bills', icon: 'fa-file-invoice-dollar', bg: 'bg-indigo-100 text-indigo-600', params: {search: 'bills'}},
            {name: 'More', icon: 'fa-th', bg: 'bg-gray-50 text-gray-500', params: {}}
        ],
        electronics: [
            {name: 'Mobiles', icon: 'fa-mobile-alt', bg: 'bg-blue-100 text-blue-600', params: {search: 'mobile'}},
            {name: 'Laptops', icon: 'fa-laptop', bg: 'bg-gray-100 text-gray-600', params: {search: 'laptop'}},
            {name: 'Accessories', icon: 'fa-headphones', bg: 'bg-purple-100 text-purple-600', params: {category: 'accessories'}},
            {name: 'Cameras', icon: 'fa-camera', bg: 'bg-teal-100 text-teal-600', params: {search: 'camera'}},
            {name: 'Gaming', icon: 'fa-gamepad', bg: 'bg-red-100 text-red-600', params: {search: 'game'}},
            {name: 'Smart Home', icon: 'fa-wifi', bg: 'bg-green-100 text-green-600', params: {search: 'smart'}},
        ],
        fashion: [
            {name: 'Men', icon: 'fa-tshirt', bg: 'bg-blue-100 text-blue-600', params: {category: 'fashion', search: 'men'}},
            {name: 'Women', icon: 'fa-female', bg: 'bg-pink-100 text-pink-600', params: {category: 'fashion', search: 'women'}},
            {name: 'Kids', icon: 'fa-child', bg: 'bg-yellow-100 text-yellow-600', params: {category: 'fashion', search: 'kids'}},
            {name: 'Shoes', icon: 'fa-shoe-prints', bg: 'bg-orange-100 text-orange-600', params: {search: 'shoe'}},
            {name: 'Beauty', icon: 'fa-magic', bg: 'bg-purple-100 text-purple-600', params: {search: 'beauty'}},
            {name: 'Watches', icon: 'fa-clock', bg: 'bg-indigo-100 text-indigo-600', params: {search: 'watch'}},
        ],
        home: [
             {name: 'Furniture', icon: 'fa-couch', bg: 'bg-yellow-100 text-yellow-600', params: {search: 'furniture'}},
            {name: 'Decor', icon: 'fa-paint-roller', bg: 'bg-pink-100 text-pink-600', params: {search: 'decor'}},
            {name: 'Kitchen', icon: 'fa-utensils', bg: 'bg-red-100 text-red-600', params: {search: 'kitchen'}},
            {name: 'Lighting', icon: 'fa-lightbulb', bg: 'bg-yellow-200 text-yellow-800', params: {search: 'light'}},
            {name: 'Tools', icon: 'fa-tools', bg: 'bg-gray-100 text-gray-800', params: {search: 'tools'}},
            {name: 'Plants', icon: 'fa-leaf', bg: 'bg-green-100 text-green-600', params: {search: 'plant'}},
        ],
        deals: [
             {name: 'Top Deals', icon: 'fa-fire', bg: 'bg-red-100 text-red-600', params: {deals: '1', sort: 'discount_desc'}},
             {name: 'Clearance', icon: 'fa-tags', bg: 'bg-yellow-100 text-yellow-600', params: {deals: '1', sort: 'price_asc'}},
             {name: 'Under $50', icon: 'fa-dollar-sign', bg: 'bg-green-100 text-green-600', params: {deals: '1', max_price: '50'}},
             {name: 'New', icon: 'fa-clock', bg: 'bg-blue-100 text-blue-600', params: {deals: '1', sort: 'new'}},
        ]
    };

    function filterCategories(group) {
        // 1. Update Grid Icons
        const grid = document.getElementById('category-grid');
        const title = document.getElementById('category-title');
        const data = categoryGroups[group] || categoryGroups['all'];
        
        let titleText = "Top Categories For You";
        if(group === 'electronics') titleText = "Mobiles, Computers & Tech";
        if(group === 'fashion') titleText = "Fashion, Beauty & Lifestyle";
        if(group === 'home') titleText = "Home, Kitchen & Furniture";
        if(group === 'deals') titleText = "Top Deals & Big Savings";

        title.textContent = titleText;

        grid.style.opacity = '0';
        setTimeout(() => {
            grid.innerHTML = data.map(c => `
                <button onclick='selectCategory(this, ${JSON.stringify(c.name)}, ${JSON.stringify(c.params)})' 
                    class="flex flex-col items-center group category-card w-full text-center">
                    <div class="w-16 h-16 md:w-20 md:h-20 rounded-full ${c.bg} flex items-center justify-center text-2xl md:text-3xl shadow-sm group-hover:shadow-md transition-all duration-300 transform group-hover:scale-110 icon-container">
                        <i class="fas ${c.icon}"></i>
                    </div>
                    <span class="mt-3 text-xs md:text-sm font-medium text-gray-700 dark:text-gray-300 leading-tight">
                        ${c.name}
                    </span>
                </button>
            `).join('');
            grid.style.opacity = '1';
        }, 200);

         // 2. Update Sidebar Active State
         const links = document.querySelectorAll('.sidebar-link');
        links.forEach(link => {
            if(link.dataset.group === group) {
                link.classList.add('active-category', 'bg-blue-50', 'dark:bg-gray-700');
                if(!link.querySelector('.fa-chevron-right')) {
                    const arrow = document.createElement('i');
                    arrow.className = 'fas fa-chevron-right text-xs';
                    link.appendChild(arrow);
                }
            } else {
                link.classList.remove('active-category', 'bg-blue-50', 'dark:bg-gray-700');
                 const arrow = link.querySelector('.fa-chevron-right');
                 if(arrow) arrow.remove();
            }
        });
    }

    // ⚡ Interactive Product Loading
    let activeCard = null;

    async function selectCategory(element, name, params) {
        // UI Interaction
        const iconContainer = element.querySelector('.icon-container');
        
        // Reset previous active
        if(activeCard && activeCard !== iconContainer) {
            activeCard.classList.remove('ring-4', 'ring-blue-200');
        }
        
        // Set new active
        iconContainer.classList.add('ring-4', 'ring-blue-200');
        activeCard = iconContainer;

        // Show Section
        const section = document.getElementById('dynamic-products-section');
        const grid = document.getElementById('dynamic-products-grid');
        const loader = document.getElementById('products-loader');
        const title = document.getElementById('products-title');
        
        section.classList.remove('hidden');
        title.innerText = `Featured in ${name}`;
        
        // Scroll to section smoothly if mobile
        if(window.innerWidth < 768) {
            section.scrollIntoView({ behavior: 'smooth', block: 'start' });
        }

        // Fetch Data
        grid.innerHTML = '';
        loader.classList.remove('hidden');

        try {
            // Construct Query
            const searchParams = new URLSearchParams(params);
            const response = await Api.get('/products.php?' + searchParams.toString());
            
            loader.classList.add('hidden');
            
            if(response.length === 0) {
                 grid.innerHTML = `<div class="col-span-full text-center text-gray-500 py-10">
                    <p>No products found in this category yet.</p>
                    <a href="shop.php" class="text-primary text-sm hover:underline mt-2">Browse all products</a>
                 </div>`;
                 return;
            }

            // Render Products
            response.slice(0, 8).forEach(p => {
                const card = document.createElement('div');
                card.className = "bg-white dark:bg-gray-700 rounded-lg shadow-sm border border-gray-100 dark:border-gray-600 overflow-hidden flex flex-col group";
                card.innerHTML = `
                    <div class="relative h-40 overflow-hidden bg-gray-100 dark:bg-gray-800">
                        <img src="${p.image}" class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                        ${p.price < 50 ? '<span class="absolute top-2 left-2 bg-red-500 text-white text-[10px] font-bold px-2 py-0.5 rounded">SALE</span>' : ''}
                    </div>
                    <div class="p-3 flex flex-col flex-grow">
                        <div class="flex items-center gap-1 text-yellow-400 text-xs mb-1">
                            <i class="fas fa-star"></i>
                            <span class="text-gray-500 dark:text-gray-400">(4.5)</span>
                        </div>
                        <h3 class="text-xs md:text-sm font-bold text-gray-800 dark:text-gray-200 mb-1 line-clamp-2 leading-tight">${p.name}</h3>
                        <div class="mt-auto flex items-center justify-between">
                            <span class="text-sm md:text-base font-bold text-black dark:text-white">$${Number(p.price).toFixed(2)}</span>
                            <button onclick="addToCart(${p.id})" class="text-primary hover:bg-blue-50 dark:hover:bg-gray-600 p-2 rounded-full transition">
                                <i class="fas fa-cart-plus"></i>
                            </button>
                        </div>
                    </div>
                    <a href="product.php?id=${p.id}" class="absolute inset-0 z-0"></a>
                    <div class="absolute bottom-3 right-3 z-10">
                         <!-- Cart button overlay -->
                    </div>
                `;
                grid.appendChild(card);
                // Re-bind click event for button to prevent navigation
                const btn = card.querySelector('button');
                btn.onclick = (e) => {
                    e.stopPropagation();
                    e.preventDefault();
                    addToCart(p.id);
                }
            });

        } catch (error) {
            console.error('Error fetching products:', error);
            loader.classList.add('hidden');
            grid.innerHTML = `<div class="col-span-full text-center text-red-500">Failed to load products.</div>`;
        }
    }

    // Initialize logic
    document.addEventListener('DOMContentLoaded', () => {
         filterCategories('all');
         
         // Mobile Badge Sync
        const obs = new MutationObserver((mutations) => {
            const mainBadge = document.getElementById('cart-badge');
            const mobileBadge = document.getElementById('mobile-cart-badge');
            if (mainBadge && mobileBadge) {
                mobileBadge.innerText = mainBadge.innerText;
                if (!mainBadge.classList.contains('hidden')) {
                    mobileBadge.classList.remove('hidden');
                } else {
                    mobileBadge.classList.add('hidden');
                }
            }
        });

        const mainBadge = document.getElementById('cart-badge');
        if (mainBadge) {
            obs.observe(mainBadge, { attributes: true, childList: true, subtree: true });
        }
    });

</script>

<?php require_once 'includes/footer.php'; ?>