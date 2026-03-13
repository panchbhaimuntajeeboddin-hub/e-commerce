<?php
require_once 'header.php';

$product = [
    'id' => '',
    'name' => '',
    'slug' => '',
    'description' => '',
    'price' => '',
    'stock_quantity' => '',
    'category_id' => '',
    'image' => ''
];
$isEdit = false;

// Load Product if Edit
if (isset($_GET['id'])) {
    $isEdit = true;
    $stmt = $pdo->prepare("SELECT * FROM products WHERE id = ?");
    $stmt->execute([$_GET['id']]);
    $product = $stmt->fetch();
}

// Handle Form Submission
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $slug = strtolower(str_replace(' ', '-', $name)); // Simple slug generation
    $description = sanitize($_POST['description']);
    $price = (float) $_POST['price'];
    $stock = (int) $_POST['stock_quantity'];
    $categoryId = (int) $_POST['category_id'];
    $image = $_POST['image_url']; // Assuming URL input for simplicity as per requirements (realistic upload is nice but complex)

    // Handle Upload if provided (simple version)
    // For this demo, we will stick to URL or simple logic basically.
    // If a file was meant to be uploaded, we would target $_FILES.

    if ($isEdit) {
        $sql = "UPDATE products SET name=?, slug=?, description=?, price=?, stock_quantity=?, category_id=?, image=? WHERE id=?";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $slug, $description, $price, $stock, $categoryId, $image, $product['id']]);
        setFlash('success', 'Product updated.');
    } else {
        $sql = "INSERT INTO products (name, slug, description, price, stock_quantity, category_id, image) VALUES (?, ?, ?, ?, ?, ?, ?)";
        $stmt = $pdo->prepare($sql);
        $stmt->execute([$name, $slug, $description, $price, $stock, $categoryId, $image]);
        setFlash('success', 'Product created.');
    }
    redirect('products.php');
}

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>

<div class="max-w-3xl mx-auto bg-white p-8 rounded-lg shadow-sm">
    <h3 class="text-2xl font-bold mb-6 text-gray-800">
        <?php echo $isEdit ? 'Edit Product' : 'Add New Product'; ?>
    </h3>

    <form action="" method="POST">
        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Product Name</label>
            <input type="text" name="name" value="<?php echo htmlspecialchars($product['name']); ?>"
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-primary" required>
        </div>

        <div class="grid grid-cols-2 gap-4 mb-4">
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Price</label>
                <input type="number" step="0.01" name="price" value="<?php echo htmlspecialchars($product['price']); ?>"
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-primary" required>
            </div>
            <div>
                <label class="block text-gray-700 text-sm font-bold mb-2">Stock</label>
                <input type="number" name="stock_quantity"
                    value="<?php echo htmlspecialchars($product['stock_quantity']); ?>"
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-primary" required>
            </div>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Category</label>
            <select name="category_id"
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-primary">
                <?php foreach ($categories as $cat): ?>
                    <option value="<?php echo $cat['id']; ?>" <?php echo $product['category_id'] == $cat['id'] ? 'selected' : ''; ?>>
                        <?php echo htmlspecialchars($cat['name']); ?>
                    </option>
                <?php endforeach; ?>
            </select>
        </div>

        <div class="mb-4">
            <label class="block text-gray-700 text-sm font-bold mb-2">Image URL</label>
            <input type="text" name="image_url" value="<?php echo htmlspecialchars($product['image']); ?>"
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-primary"
                placeholder="http://..." required>
        </div>

        <div class="mb-6">
            <label class="block text-gray-700 text-sm font-bold mb-2">Description</label>
            <textarea name="description" rows="5"
                class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-primary"
                required><?php echo htmlspecialchars($product['description']); ?></textarea>
        </div>

        <div class="flex justify-end gap-4">
            <a href="products.php"
                class="bg-gray-500 text-white px-4 py-2 rounded hover:bg-gray-600 transition">Cancel</a>
            <button type="submit" class="bg-primary text-white px-6 py-2 rounded shadow hover:bg-blue-600 transition">
                <?php echo $isEdit ? 'Update Product' : 'Create Product'; ?>
            </button>
        </div>
    </form>
</div>

</div>
</main>
</div>
</body>

</html>