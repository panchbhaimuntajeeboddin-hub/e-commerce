<?php require_once __DIR__ . '/functions.php'; ?>
<!DOCTYPE html>
<html lang="en" class="light">

<head>
    <meta charset="UTF-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title>E-Shop - Build with PHP</title>

    <!-- Dark Mode Init Script (Must be first to prevent flash) -->
    <script>
        // Check localStorage or System Preference
        if (localStorage.theme === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            document.documentElement.classList.add('dark');
        } else {
            document.documentElement.classList.remove('dark');
        }
    </script>

    <!-- Tailwind CSS with Dark Mode Config -->
    <script src="https://cdn.tailwindcss.com"></script>
    <script>
        tailwind.config = {
            darkMode: 'class', // Enable class-based dark mode
            theme: {
                extend: {
                    colors: {
                        primary: '#3b82f6',
                        secondary: '#64748b',
                    }
                }
            }
        }
    </script>

    <!-- Font Awesome -->
    <link rel="stylesheet" href="https://cdnjs.cloudflare.com/ajax/libs/font-awesome/6.4.0/css/all.min.css">

    <!-- Dynamic JS -->
    <script src="assets/js/api.js" defer></script>
    <script src="assets/js/app.js" defer></script>

    <style>
        @import url('https://fonts.googleapis.com/css2?family=Inter:wght@300;400;500;600;700&display=swap');

        body {
            font-family: 'Inter', sans-serif;
        }
    </style>
</head>

<body
    class="bg-gray-50 dark:bg-gray-900 text-gray-800 dark:text-gray-100 flex flex-col min-h-screen transition-colors duration-300">

    <!-- Navbar -->
    <nav class="bg-white dark:bg-gray-800 shadow-lg sticky top-0 z-50 transition-colors duration-300">
        <!-- Top Bar (Optional for Deals/Contact - Keeping it clean for now, just main nav) -->

        <!-- Main Navbar -->
        <div class="container mx-auto px-4">
            <div class="flex items-center justify-between h-20 gap-4">

                <!-- 1. Logo & Mobile Menu & Dropdown -->
                <div class="flex items-center gap-4">
                    <!-- Mobile Hamburger -->
                    <button id="mobile-menu-btn"
                        class="md:hidden text-2xl text-gray-600 dark:text-gray-300 focus:outline-none">
                        <i class="fas fa-bars"></i>
                    </button>

                    <!-- Logo -->
                    <a href="index.php" class="flex-shrink-0 flex items-center gap-2 group">
                        <div
                            class="w-10 h-10 bg-primary text-white rounded-lg flex items-center justify-center text-xl shadow-lg group-hover:bg-blue-600 transition">
                            <i class="fas fa-shopping-bag"></i>
                        </div>
                        <span
                            class="text-2xl font-bold bg-clip-text text-transparent bg-gradient-to-r from-gray-800 to-gray-600 dark:from-white dark:to-gray-300 hidden sm:block">
                            E-Shop
                        </span>
                    </a>

                    <!-- Desktop Categories Dropdown -->
                    <div class="hidden md:block relative group ml-4 z-50">
                        <a href="categories.php"
                            class="flex items-center gap-2 text-sm font-medium text-gray-700 dark:text-gray-200 hover:text-primary transition px-3 py-2 rounded-md hover:bg-gray-100 dark:hover:bg-gray-700">
                            <i class="fas fa-th-large"></i>
                            <span>Categories</span>
                            <i class="fas fa-chevron-down text-xs"></i>
                        </a>

                        <!-- Dropdown Menu -->
                        <div
                            class="absolute top-full left-0 w-56 bg-white dark:bg-gray-800 shadow-xl rounded-lg mt-2 py-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all duration-200 transform origin-top-left border border-gray-100 dark:border-gray-700">
                            <a href="shop.php?category=electronics"
                                class="block px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-primary transition flex items-center gap-3">
                                <i class="fas fa-laptop text-gray-400"></i> Electronics
                            </a>
                            <a href="shop.php?category=fashion"
                                class="block px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-primary transition flex items-center gap-3">
                                <i class="fas fa-tshirt text-gray-400"></i> Fashion
                            </a>
                            <a href="shop.php?category=accessories"
                                class="block px-4 py-3 text-sm text-gray-700 dark:text-gray-300 hover:bg-gray-50 dark:hover:bg-gray-700 hover:text-primary transition flex items-center gap-3">
                                <i class="fas fa-glasses text-gray-400"></i> Accessories
                            </a>
                            <div class="border-t dark:border-gray-700 my-1"></div>
                            <a href="categories.php"
                                class="block px-4 py-2 text-xs font-bold text-primary hover:underline text-center">
                                View All Categories
                            </a>
                        </div>
                    </div>
                </div>

                <!-- 2. Search Bar (Centered & Flexible) -->
                <div class="hidden md:flex flex-1 max-w-xl mx-auto">
                    <form action="shop.php" method="GET" class="w-full relative group">
                        <div class="absolute inset-y-0 left-0 pl-3 flex items-center pointer-events-none">
                            <i class="fas fa-search text-gray-400 group-focus-within:text-primary transition"></i>
                        </div>
                        <input type="text" name="search"
                            class="block w-full pl-10 pr-4 py-2.5 bg-gray-100 dark:bg-gray-700 border-transparent text-gray-900 dark:text-gray-100 placeholder-gray-500 rounded-full focus:outline-none focus:bg-white dark:focus:bg-gray-700 focus:ring-2 focus:ring-primary shadow-sm transition"
                            placeholder="Search for products, brands and more...">
                    </form>
                </div>

                <!-- 3. Right Actions -->
                <div class="flex items-center gap-3 sm:gap-5">

                    <!-- Search Icon (Mobile Only) -->
                    <button class="md:hidden text-gray-600 dark:text-gray-300 hover:text-primary">
                        <i class="fas fa-search text-xl"></i>
                    </button>

                    <!-- Links (Desktop) -->
                    <div class="hidden lg:flex items-center gap-4 text-sm font-medium text-gray-600 dark:text-gray-300">
                        <a href="about.php" class="hover:text-primary transition">About</a>
                        <a href="contact.php" class="hover:text-primary transition">Contact</a>
                        <span class="border-l h-4 dark:border-gray-600 mx-1"></span>
                        <a href="shop.php?sort=new" class="hover:text-primary transition">New Arrival</a>
                        <a href="learn-more.php" class="hover:text-primary transition font-bold text-primary">Learn
                            More</a>
                        <a href="return-policy.php" class="hover:text-primary transition">Return Policy</a>
                        <a href="deals.php" class="hover:text-red-500 transition font-bold text-red-500">Deals</a>
                    </div>

                    <!-- Dark Mode Toggle -->
                    <button id="theme-toggle"
                        class="text-gray-500 dark:text-gray-400 hover:bg-gray-100 dark:hover:bg-gray-700 focus:outline-none rounded-full p-2 transition">
                        <i id="theme-toggle-dark-icon" class="fas fa-moon hidden"></i>
                        <i id="theme-toggle-light-icon" class="fas fa-sun hidden"></i>
                    </button>

                    <!-- Wishlist -->
                    <a href="wishlist.php"
                        class="relative text-gray-600 dark:text-gray-300 hover:text-red-500 transition hidden sm:block"
                        title="Wishlist">
                        <i class="far fa-heart text-xl"></i>
                    </a>

                    <!-- Cart -->
                    <a href="cart.php" class="relative group">
                        <div class="p-2 text-gray-600 dark:text-gray-300 group-hover:text-primary transition">
                            <i class="fas fa-shopping-cart text-xl"></i>
                        </div>
                        <span id="cart-badge"
                            class="hidden absolute -top-1 -right-1 bg-red-600 text-white text-[10px] font-bold px-1.5 py-0.5 rounded-full shadow-sm border-2 border-white dark:border-gray-800">
                            0
                        </span>
                    </a>

                    <!-- Account / Login -->
                    <div class="relative ml-2">
                        <?php if (isLoggedIn()): ?>
                            <div class="relative group" id="user-menu-btn">
                                <button class="flex items-center gap-2 focus:outline-none">
                                    <img src="https://ui-avatars.com/api/?name=<?php echo urlencode($_SESSION['user_name']); ?>&background=0D8ABC&color=fff"
                                        alt="User"
                                        class="h-9 w-9 rounded-full border-2 border-gray-200 dark:border-gray-700 group-hover:border-primary transition p-0.5">
                                    <div class="hidden xl:block text-left">
                                        <div class="text-xs text-gray-500 dark:text-gray-400">Hello,</div>
                                        <div
                                            class="text-sm font-bold text-gray-800 dark:text-gray-200 truncate max-w-[100px]">
                                            <?php echo htmlspecialchars(explode(' ', $_SESSION['user_name'])[0]); ?>
                                        </div>
                                    </div>
                                    <i class="fas fa-chevron-down text-xs text-gray-400 hidden xl:block"></i>
                                </button>

                                <!-- User Dropdown -->
                                <div
                                    class="absolute right-0 mt-2 w-48 bg-white dark:bg-gray-800 rounded-lg shadow-xl py-1 hidden group-hover:block border border-gray-100 dark:border-gray-700 z-50 transform origin-top-right transition-all">
                                    <div class="px-4 py-3 border-b dark:border-gray-700">
                                        <p class="text-sm text-gray-500 dark:text-gray-400">Signed in as</p>
                                        <p class="text-sm font-bold text-gray-900 dark:text-white truncate">
                                            <?php echo htmlspecialchars($_SESSION['user_name']); ?>
                                        </p>
                                    </div>
                                    <?php if (isAdmin()): ?>
                                        <a href="admin/index.php"
                                            class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700"><i
                                                class="fas fa-cogs w-5"></i> Admin Panel</a>
                                    <?php endif; ?>
                                    <a href="account.php"
                                        class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700"><i
                                            class="fas fa-user w-5"></i> My Account</a>
                                    <a href="wishlist.php"
                                        class="block px-4 py-2 text-sm text-gray-700 dark:text-gray-200 hover:bg-gray-50 dark:hover:bg-gray-700"><i
                                            class="fas fa-heart w-5 text-red-500"></i> Wishlist</a>

                                    <div class="border-t dark:border-gray-700 my-1"></div>
                                    <a href="logout.php"
                                        class="block px-4 py-2 text-sm text-red-600 dark:text-red-400 hover:bg-red-50 dark:hover:bg-gray-700"><i
                                            class="fas fa-sign-out-alt w-5"></i> Logout</a>
                                </div>
                            </div>
                        <?php else: ?>
                            <div class="flex items-center gap-2">
                                <a href="login.php"
                                    class="flex items-center gap-2 bg-gray-100 dark:bg-gray-700 hover:bg-gray-200 dark:hover:bg-gray-600 text-gray-700 dark:text-gray-200 px-4 py-2.5 rounded-full font-medium transition text-sm">
                                    <i class="far fa-user"></i>
                                    <span class="hidden sm:inline">Login</span>
                                </a>
                                <a href="register.php"
                                    class="flex items-center gap-2 bg-primary hover:bg-blue-600 text-white px-4 py-2.5 rounded-full font-medium transition text-sm shadow-md hover:shadow-lg">
                                    <i class="fas fa-user-plus"></i>
                                    <span class="hidden sm:inline">Sign Up</span>
                                </a>
                            </div>
                        <?php endif; ?>
                    </div>
                </div>
            </div>
        </div>

        <!-- Mobile Menu (Hidden by default) -->
        <div id="mobile-menu"
            class="hidden md:hidden bg-white dark:bg-gray-800 border-t dark:border-gray-700 absolute w-full left-0 top-20 shadow-lg z-40">
            <div class="p-4 space-y-4">
                <form action="shop.php" method="GET" class="relative">
                    <input type="text" name="search"
                        class="block w-full pl-4 pr-10 py-2.5 bg-gray-100 dark:bg-gray-700 border-transparent rounded-lg focus:outline-none focus:ring-2 focus:ring-primary"
                        placeholder="Search...">
                    <button type="submit" class="absolute right-0 top-0 h-full px-4 text-gray-500">
                        <i class="fas fa-search"></i>
                    </button>
                </form>

                <div class="grid grid-cols-2 gap-2">
                    <a href="shop.php"
                        class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600">
                        <i class="fas fa-store text-primary"></i> Shop All
                    </a>
                    <a href="categories.php"
                        class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600">
                        <i class="fas fa-th-large text-green-500"></i> All Categories
                    </a>
                    <a href="shop.php?category=electronics"
                        class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600">
                        <i class="fas fa-laptop text-blue-500"></i> Electronics
                    </a>
                    <a href="shop.php?category=fashion"
                        class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600">
                        <i class="fas fa-tshirt text-pink-500"></i> Fashion
                    </a>
                    <a href="shop.php?category=accessories"
                        class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600">
                        <i class="fas fa-glasses text-purple-500"></i> Accessories
                    </a>
                    <a href="about.php"
                        class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600">
                        <i class="fas fa-info-circle text-gray-500"></i> About Us
                    </a>
                    <a href="contact.php"
                        class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600">
                        <i class="fas fa-envelope text-gray-500"></i> Contact
                    </a>
                    <a href="learn-more.php"
                        class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600">
                        <i class="fas fa-info-circle text-primary"></i> Learn More
                    </a>
                    <a href="return-policy.php"
                        class="flex items-center gap-3 p-3 rounded-lg bg-gray-50 dark:bg-gray-700 hover:bg-gray-100 dark:hover:bg-gray-600">
                        <i class="fas fa-undo text-blue-500"></i> Return Policy
                    </a>
                </div>
            </div>
        </div>
    </nav>

    <!-- Theme Toggle Logic -->
    <script>
        var themeToggleDarkIcon = document.getElementById('theme-toggle-dark-icon');
        var themeToggleLightIcon = document.getElementById('theme-toggle-light-icon');

        // Change the icons inside the button based on previous settings
        if (localStorage.getItem('theme') === 'dark' || (!('theme' in localStorage) && window.matchMedia('(prefers-color-scheme: dark)').matches)) {
            themeToggleLightIcon.classList.remove('hidden');
        } else {
            themeToggleDarkIcon.classList.remove('hidden');
        }

        var themeToggleBtn = document.getElementById('theme-toggle');

        themeToggleBtn.addEventListener('click', function () {
            // toggle icons inside button
            themeToggleDarkIcon.classList.toggle('hidden');
            themeToggleLightIcon.classList.toggle('hidden');

            // if set via local storage previously
            if (localStorage.getItem('theme')) {
                if (localStorage.getItem('theme') === 'light') {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                } else {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                }
            } else {
                if (document.documentElement.classList.contains('dark')) {
                    document.documentElement.classList.remove('dark');
                    localStorage.setItem('theme', 'light');
                } else {
                    document.documentElement.classList.add('dark');
                    localStorage.setItem('theme', 'dark');
                }
            }
        });

        // Mobile Menu Toggle
        const mobileBtn = document.getElementById('mobile-menu-btn');
        const mobileMenu = document.getElementById('mobile-menu');
        if (mobileBtn && mobileMenu) {
            mobileBtn.addEventListener('click', () => {
                mobileMenu.classList.toggle('hidden');
            });
        }

        // Global Wishlist Toggle
        async function toggleWishlist(btn, productId) {
            // Check if logged in (simple check via session cookie or just try API)
            // Ideally backend returns 401 if not logged in.

            // Optimistic UI Update
            const icon = btn.querySelector('i');
            const isFilled = icon.classList.contains('fas'); // currently filled (red)

            // Toggle visual state immediately
            if (isFilled) {
                icon.classList.remove('fas', 'text-red-500');
                icon.classList.add('far');
            } else {
                icon.classList.remove('far');
                icon.classList.add('fas', 'text-red-500');

                // Add heart beat animation
                icon.classList.add('fa-beat');
                setTimeout(() => icon.classList.remove('fa-beat'), 1000);
            }

            try {
                if (isFilled) {
                    // It was filled, so we are removing
                    await Api.delete('/wishlist.php', { product_id: productId });
                    showToast('Removed from Wishlist', 'info');
                } else {
                    // It was empty, so we are adding
                    await Api.post('/wishlist.php', { product_id: productId });
                    showToast('Added to Wishlist ❤️', 'success');
                }
            } catch (error) {
                // Revert on error
                if (isFilled) {
                    icon.classList.add('fas', 'text-red-500');
                    icon.classList.remove('far');
                } else {
                    icon.classList.add('far');
                    icon.classList.remove('fas', 'text-red-500');
                }

                if (error.status === 401) {
                    window.location.href = 'login.php';
                } else {
                    showToast(error.message || 'Failed to update wishlist', 'error');
                }
            }
        }
    </script>

    <!-- Flash Messages -->
    <?php $flash = getFlash(); ?>
    <?php if ($flash): ?>
        <div class="container mx-auto px-4 mt-4">
            <div class="<?php echo $flash['type'] === 'success' ? 'bg-green-100 border-green-400 text-green-700' : 'bg-red-100 border-red-400 text-red-700'; ?> border px-4 py-3 rounded relative"
                role="alert">
                <span class="block sm:inline"><?php echo $flash['message']; ?></span>
            </div>
        </div>
    <?php endif; ?>

    <!-- Main Content Wrapper -->
    <main class="flex-grow container mx-auto px-4 py-8">