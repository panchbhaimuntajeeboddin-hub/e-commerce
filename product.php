<?php
require_once 'config/db.php';
require_once 'includes/header.php';

if (!isset($_GET['id'])) {
    redirect('shop.php');
}

$id = $_GET['id'];
$stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
$stmt->execute([$id]);
$product = $stmt->fetch();

if (!$product) {
    redirect('shop.php');
}
?>

<div class="bg-white rounded-lg shadow-sm overflow-hidden p-6 md:p-10">
    <div class="md:flex -mx-4">
        <!-- Image Gallery -->
        <div class="md:w-1/2 px-4 mb-8 md:mb-0">
            <div class="rounded-lg overflow-hidden bg-gray-100 mb-4 h-96 flex items-center justify-center">
                <?php if ($product['image']): ?>
                    <img src="<?php echo htmlspecialchars($product['image']); ?>"
                        alt="<?php echo htmlspecialchars($product['name']); ?>" class="h-full w-full object-contain">
                <?php else: ?>
                    <i class="fas fa-image text-4xl text-gray-300"></i>
                <?php endif; ?>
            </div>
        </div>

        <!-- Product Details -->
        <div class="md:w-1/2 px-4">
            <div class="mb-4">
                <span class="text-gray-500 text-sm font-medium tracking-wide uppercase">
                    <?php echo htmlspecialchars($product['category_name']); ?>
                </span>
                <h1 class="text-3xl font-bold text-gray-800 mb-2">
                    <?php echo htmlspecialchars($product['name']); ?>
                </h1>

                <div class="flex items-center mb-4">
                    <div class="flex text-yellow-400 text-sm mr-2">
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star"></i>
                        <i class="fas fa-star-half-alt"></i>
                    </div>
                    <span class="text-gray-500 text-sm">(4.5/5 reviews)</span>
                </div>

                <div class="text-4xl text-primary font-bold mb-6">
                    <?php echo formatPrice($product['price']); ?>
                </div>

                <p class="text-gray-600 mb-8 leading-relaxed">
                    <?php echo nl2br(htmlspecialchars($product['description'])); ?>
                </p>

                <?php if ($product['stock_quantity'] > 0): ?>
                    <form action="cart_action.php" method="POST" class="flex flex-col sm:flex-row gap-4">
                        <input type="hidden" name="action" value="add">
                        <input type="hidden" name="product_id" value="<?php echo $product['id']; ?>">

                        <div class="flex items-center border border-gray-300 rounded-md w-32">
                            <button type="button" onclick="this.parentNode.querySelector('input[type=number]').stepDown()"
                                class="px-3 py-2 text-gray-600 hover:bg-gray-100 border-r border-gray-300 focus:outline-none">
                                <i class="fas fa-minus text-xs"></i>
                            </button>
                            <input type="number" name="quantity" value="1" min="1"
                                max="<?php echo $product['stock_quantity']; ?>"
                                class="w-full text-center border-none focus:outline-none py-2 h-full appearance-none">
                            <button type="button" onclick="this.parentNode.querySelector('input[type=number]').stepUp()"
                                class="px-3 py-2 text-gray-600 hover:bg-gray-100 border-l border-gray-300 focus:outline-none">
                                <i class="fas fa-plus text-xs"></i>
                            </button>
                        </div>

                        <button type="submit"
                            class="flex-1 bg-primary text-white font-bold py-3 px-6 rounded-md shadow hover:bg-blue-600 transition flex items-center justify-center gap-2">
                            <i class="fas fa-shopping-cart"></i> Add to Cart
                        </button>
                    </form>
                    <p class="text-green-600 text-sm mt-3"><i class="fas fa-check-circle"></i> In Stock (
                        <?php echo $product['stock_quantity']; ?> available)
                    </p>
                <?php else: ?>
                    <button disabled
                        class="w-full bg-gray-300 text-gray-500 font-bold py-3 px-6 rounded-md cursor-not-allowed">
                        Out of Stock
                    </button>
                <?php endif; ?>
            </div>

            <hr class="my-6 border-gray-200">

            <div class="grid grid-cols-2 gap-4 text-sm text-gray-600">
                <div class="flex items-center gap-2"><i class="fas fa-truck text-primary"></i> Free Shipping</div>
                <div class="flex items-center gap-2"><i class="fas fa-shield-alt text-primary"></i> 1 Year Warranty
                </div>
                <div class="flex items-center gap-2"><i class="fas fa-undo text-primary"></i> 30 Days Return</div>
                <div class="flex items-center gap-2"><i class="fas fa-lock text-primary"></i> Secure Payment</div>
            </div>
        </div>
    </div>
</div>

<?php require_once 'includes/footer.php'; ?>