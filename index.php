<?php
require_once 'config/db.php';
require_once 'includes/header.php';
$stmt = $pdo->query("SELECT * FROM products ORDER BY created_at DESC LIMIT 8");
$featured_products = $stmt->fetchAll();
?>

<section class="mb-10 relative group">
    <div id="hero-slider"
        class="relative bg-white dark:bg-gray-800 rounded-2xl shadow-md overflow-hidden min-h-[350px] md:h-[400px] border border-gray-100 dark:border-gray-700">
        <div id="slides-wrapper" class="absolute inset-0 flex transition-transform duration-700 ease-out h-full">

           
            <div class="min-w-full relative h-full flex items-center bg-gray-50 dark:bg-gray-800">
                <div class="container mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-2 gap-8 items-center h-full">
                   
                    <div class="space-y-4 z-10 order-2 md:order-1 py-6">
                        <span
                            class="inline-block py-1 px-2.5 rounded bg-red-100 text-red-600 text-xs font-bold tracking-wider animate-fade-in-up">HOT
                            DEALS</span>
                        <h2
                            class="text-3xl md:text-5xl font-bold text-gray-900 dark:text-white leading-tight animate-fade-in-up delay-100">
                            Nike Air Max <br> <span class="text-red-500">20% OFF</span>
                        </h2>
                        <p
                            class="text-sm md::text-base text-gray-600 dark:text-gray-300 max-w-sm animate-fade-in-up delay-200">
                            Ultimate comfort. Limited time offer.
                        </p>
                        <div class="flex items-center gap-4 animate-fade-in-up delay-300">
                            <a href="shop.php?category=fashion"
                                class="bg-gray-900 dark:bg-primary text-white hover:bg-gray-800 px-6 py-2.5 rounded-full font-bold text-sm transition transform hover:scale-105 inline-flex items-center gap-2 shadow-lg">
                                Shop Now
                            </a>
                            <span class="text-lg font-bold text-gray-900 dark:text-white">$99.99</span>
                        </div>
                    </div>
            
                    <div class="relative h-full flex items-center justify-center order-1 md:order-2">
                        <img src="https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&q=80"
                            class="max-h-[250px] md:max-h-[320px] w-auto object-contain drop-shadow-2xl animate-fade-in-right transform rotate-[-12deg] hover:rotate-0 transition duration-500">
                    </div>
                </div>
            </div>

           
            <div class="min-w-full relative h-full flex items-center bg-blue-50 dark:bg-gray-900">
                <div class="container mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-2 gap-8 items-center h-full">
                    <div class="space-y-4 z-10 order-2 md:order-1 py-6">
                        <span
                            class="inline-block py-1 px-2.5 rounded bg-blue-100 text-blue-600 text-xs font-bold tracking-wider">NEW
                            ARRIVAL</span>
                        <h2 class="text-3xl md:text-5xl font-bold text-gray-900 dark:text-white leading-tight">
                            Smart Tech <br> <span class="text-blue-500">Evolved</span>
                        </h2>
                        <p class="text-sm md::text-base text-gray-600 dark:text-gray-300 max-w-sm">
                            Next-gen productivity tools.
                        </p>
                        <div class="flex items-center gap-4 mt-4">
                            <a href="shop.php?category=electronics"
                                class="bg-blue-600 text-white hover:bg-blue-700 px-6 py-2.5 rounded-full font-bold text-sm transition transform hover:scale-105 inline-flex items-center gap-2 shadow-lg">
                                View Deal
                            </a>
                        </div>
                    </div>
                    <div class="relative h-full flex items-center justify-center order-1 md:order-2">
                        <img src="https://images.unsplash.com/photo-1593642702821-c8da6771f0c6?w=800&q=80"
                            class="max-h-[250px] md:max-h-[320px] w-auto object-contain drop-shadow-xl animate-fade-in-right">
                    </div>
                </div>
            </div>

       
            <div class="min-w-full relative h-full flex items-center bg-purple-50 dark:bg-gray-800">
                <div class="container mx-auto px-6 md:px-12 grid grid-cols-1 md:grid-cols-2 gap-8 items-center h-full">
                    <div class="space-y-4 z-10 order-2 md:order-1 py-6">
                        <span
                            class="inline-block py-1 px-2.5 rounded bg-purple-100 text-purple-600 text-xs font-bold tracking-wider">TRENDING</span>
                        <h2 class="text-3xl md:text-5xl font-bold text-gray-900 dark:text-white leading-tight">
                            Urban <span class="text-purple-500">Essentials</span>
                        </h2>
                        <p class="text-sm md::text-base text-gray-600 dark:text-gray-300 max-w-sm">
                            Curated styles for the city.
                        </p>
                        <div class="flex items-center gap-4 mt-4">
                            <a href="shop.php?category=accessories"
                                class="bg-purple-600 text-white hover:bg-purple-700 px-6 py-2.5 rounded-full font-bold text-sm transition transform hover:scale-105 inline-flex items-center gap-2 shadow-lg">
                                Shop Now
                            </a>
                        </div>
                    </div>
                    <div class="relative h-full flex items-center justify-center order-1 md:order-2">
                        <img src="https://images.unsplash.com/photo-1576053139778-7e32f2ae3cfd?w=800&q=80"
                            class="max-h-[250px] md:max-h-[320px] w-auto object-contain drop-shadow-xl animate-fade-in-right">
                    </div>
                </div>
            </div>
        </div>

      
        <button id="prev-slide"
            class="absolute left-2 top-1/2 transform -translate-y-1/2 bg-white/80 hover:bg-white text-gray-800 p-2 rounded-full shadow-md backdrop-blur transition hidden md:block z-20">
            <i class="fas fa-chevron-left text-lg"></i>
        </button>
        <button id="next-slide"
            class="absolute right-2 top-1/2 transform -translate-y-1/2 bg-white/80 hover:bg-white text-gray-800 p-2 rounded-full shadow-md backdrop-blur transition hidden md:block z-20">
            <i class="fas fa-chevron-right text-lg"></i>
        </button>

        
        <div class="absolute bottom-4 left-6 md:left-12 flex gap-2 z-20">
            <button
                class="w-2 h-2 rounded-full bg-gray-800 dark:bg-white transition-all duration-300 scale-125 slide-dot"
                data-index="0"></button>
            <button
                class="w-2 h-2 rounded-full bg-gray-400 dark:bg-gray-600 hover:bg-gray-600 dark:hover:bg-gray-300 transition-all duration-300 slide-dot"
                data-index="1"></button>
            <button
                class="w-2 h-2 rounded-full bg-gray-400 dark:bg-gray-600 hover:bg-gray-600 dark:hover:bg-gray-300 transition-all duration-300 slide-dot"
                data-index="2"></button>
        </div>
    </div>
</section>

<style>
    .animate-fade-in-up {
        animation: fadeInUp 0.6s ease-out forwards;
        opacity: 0;
        transform: translateY(10px);
    }

    .animate-fade-in-right {
        animation: fadeInRight 0.8s ease-out forwards;
        opacity: 0;
        transform: translateX(20px);
    }

    .delay-100 {
        animation-delay: 0.1s;
    }

    .delay-200 {
        animation-delay: 0.2s;
    }

    .delay-300 {
        animation-delay: 0.3s;
    }

    @keyframes fadeInUp {
        to {
            opacity: 1;
            transform: translateY(0);
        }
    }

    @keyframes fadeInRight {
        to {
            opacity: 1;
            transform: translateX(0);
        }
    }
</style>

<script>
    document.addEventListener('DOMContentLoaded', () => {
        const wrapper = document.getElementById('slides-wrapper');
        const slides = wrapper.children;
        const prevBtn = document.getElementById('prev-slide');
        const nextBtn = document.getElementById('next-slide');
        const dots = document.querySelectorAll('.slide-dot');
        let currentIndex = 0;
        const totalSlides = slides.length;
        let slideInterval;

        function updateSlide() {
            wrapper.style.transform = `translateX(-${currentIndex * 100}%)`;

            // Update dots
            dots.forEach((dot, idx) => {
                const isActive = idx === currentIndex;
                dot.className = `w-2 h-2 rounded-full transition-all duration-300 slide-dot ${isActive ? 'bg-gray-800 dark:bg-white scale-125' : 'bg-gray-400 dark:bg-gray-600 hover:bg-gray-600'}`;
            });

            // Re-trigger animations
            const activeSlide = slides[currentIndex];
            const animatedElements = activeSlide.querySelectorAll('.animate-fade-in-up, .animate-fade-in-right');
            animatedElements.forEach(el => {
                el.style.animation = 'none';
                el.offsetHeight;
                el.style.animation = null;
            });
        }

        function nextSlide() {
            currentIndex = (currentIndex + 1) % totalSlides;
            updateSlide();
        }

        function prevSlide() {
            currentIndex = (currentIndex - 1 + totalSlides) % totalSlides;
            updateSlide();
        }

        function startAutoSlide() {
            slideInterval = setInterval(nextSlide, 6000);
        }

        function resetTimer() {
            clearInterval(slideInterval);
            startAutoSlide();
        }

        if (nextBtn) nextBtn.addEventListener('click', () => { nextSlide(); resetTimer(); });
        if (prevBtn) prevBtn.addEventListener('click', () => { prevSlide(); resetTimer(); });

        dots.forEach(dot => {
            dot.addEventListener('click', (e) => {
                currentIndex = parseInt(e.target.dataset.index);
                updateSlide();
                resetTimer();
            });
        });

        startAutoSlide();
    });
</script>

<section class="mb-12">
    <h2 class="text-2xl font-bold mb-6 text-gray-800">Shop by Category</h2>
    <div class="grid grid-cols-1 md:grid-cols-3 gap-6">
        <a href="shop.php?category=electronics" class="group relative rounded-xl overflow-hidden shadow-sm h-48 block">
            <img src="https://images.unsplash.com/photo-1498049794561-7780e7231661?w=500&q=80"
                class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500"
                alt="Electronics">
            <div
                class="absolute inset-0 bg-black/40 group-hover:bg-black/50 transition flex items-center justify-center">
                <h3 class="text-white text-2xl font-bold border-2 border-white px-6 py-2 rounded-lg">Electronics</h3>
            </div>
        </a>
        <a href="shop.php?category=fashion" class="group relative rounded-xl overflow-hidden shadow-sm h-48 block">
            <img src="https://images.unsplash.com/photo-1445205170230-053b83016050?w=500&q=80"
                class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500"
                alt="Fashion">
            <div
                class="absolute inset-0 bg-black/40 group-hover:bg-black/50 transition flex items-center justify-center">
                <h3 class="text-white text-2xl font-bold border-2 border-white px-6 py-2 rounded-lg">Fashion</h3>
            </div>
        </a>
        <a href="shop.php?category=accessories" class="group relative rounded-xl overflow-hidden shadow-sm h-48 block">
            <img src="https://images.unsplash.com/photo-1576053139778-7e32f2ae3cfd?w=500&q=80"
                class="absolute inset-0 w-full h-full object-cover group-hover:scale-105 transition duration-500"
                alt="Accessories">
            <div
                class="absolute inset-0 bg-black/40 group-hover:bg-black/50 transition flex items-center justify-center">
                <h3 class="text-white text-2xl font-bold border-2 border-white px-6 py-2 rounded-lg">Accessories</h3>
            </div>
        </a>
    </div>
</section>


<section class="mb-12">
    <div class="flex justify-between items-end mb-6">
        <h2 class="text-2xl font-bold text-gray-800">Featured Products</h2>
        <a href="shop.php" class="text-primary hover:underline font-medium">View All</a>
    </div>

    <div class="grid grid-cols-1 sm:grid-cols-2 md:grid-cols-4 gap-6">
        <?php foreach ($featured_products as $product): ?>
            <div
                class="bg-white rounded-lg shadow-sm hover:shadow-md transition duration-300 border border-gray-100 overflow-hidden group">
                <div class="relative h-48 overflow-hidden">
                    <img src="<?php echo htmlspecialchars($product['image']); ?>"
                        alt="<?php echo htmlspecialchars($product['name']); ?>"
                        class="w-full h-full object-cover group-hover:scale-105 transition duration-500">
                    <?php if ($product['stock_quantity'] <= 0): ?>
                        <div class="absolute top-2 right-2 bg-red-500 text-white text-xs font-bold px-2 py-1 rounded">Out of
                            Stock</div>
                    <?php endif; ?>
                </div>
                <div class="p-4">
                    <p class="text-xs text-gray-500 mb-1">Category</p>
                    <h3 class="text-gray-800 font-bold mb-2 truncate">
                        <?php echo htmlspecialchars($product['name']); ?>
                    </h3>
                    <div class="flex items-center justify-between">
                        <span class="text-primary font-bold text-lg">
                            <?php echo formatPrice($product['price']); ?>
                        </span>
                        <a href="product.php?id=<?php echo $product['id']; ?>"
                            class="w-8 h-8 rounded-full bg-gray-100 text-gray-600 flex items-center justify-center hover:bg-primary hover:text-white transition">
                            <i class="fas fa-arrow-right text-xs"></i>
                        </a>
                    </div>
                </div>
            </div>
        <?php endforeach; ?>
    </div>
</section>

<?php require_once 'includes/footer.php'; ?>