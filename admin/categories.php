<?php
require_once 'header.php';

// Handle Add/Edit/Delete
if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $name = sanitize($_POST['name']);
    $slug = strtolower(str_replace(' ', '-', $name));

    if (isset($_POST['id'])) {
        // Update
        $pdo->prepare("UPDATE categories SET name = ?, slug = ? WHERE id = ?")
            ->execute([$name, $slug, $_POST['id']]);
        setFlash('success', 'Category updated.');
    } else {
        // Add
        $pdo->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)")
            ->execute([$name, $slug]);
        setFlash('success', 'Category added.');
    }
    redirect('categories.php');
}

if (isset($_GET['delete'])) {
    $pdo->prepare("DELETE FROM categories WHERE id = ?")->execute([$_GET['delete']]);
    setFlash('success', 'Category deleted.');
    redirect('categories.php');
}

$categories = $pdo->query("SELECT * FROM categories")->fetchAll();
?>

<div class="flex justify-between items-center mb-6">
    <h3 class="text-3xl font-medium text-gray-700">Categories</h3>
</div>

<div class="flex gap-8">
    <!-- Add/Edit Form -->
    <div class="w-1/3 bg-white p-6 rounded-lg shadow-sm h-fit">
        <h4 class="text-lg font-bold mb-4">Add Category</h4>
        <form action="" method="POST">
            <div class="mb-4">
                <label class="block text-gray-700 text-sm font-bold mb-2">Name</label>
                <input type="text" name="name"
                    class="w-full px-3 py-2 border rounded-lg focus:outline-none focus:border-primary" required>
            </div>
            <button type="submit"
                class="w-full bg-primary text-white py-2 rounded shadow hover:bg-blue-600 transition">Save</button>
        </form>
    </div>

    <!-- List -->
    <div class="w-2/3 bg-white shadow-sm rounded-lg overflow-hidden">
        <table class="min-w-full leading-normal">
            <thead>
                <tr>
                    <th
                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Name</th>
                    <th
                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-left text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Slug</th>
                    <th
                        class="px-5 py-3 border-b-2 border-gray-200 bg-gray-50 text-right text-xs font-semibold text-gray-600 uppercase tracking-wider">
                        Actions</th>
                </tr>
            </thead>
            <tbody>
                <?php foreach ($categories as $cat): ?>
                    <tr>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <p class="text-gray-900 whitespace-no-wrap font-medium">
                                <?php echo htmlspecialchars($cat['name']); ?>
                            </p>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm">
                            <code
                                class="text-gray-600 bg-gray-100 px-2 py-1 rounded text-xs"><?php echo htmlspecialchars($cat['slug']); ?></code>
                        </td>
                        <td class="px-5 py-5 border-b border-gray-200 bg-white text-sm text-right">
                            <a href="categories.php?delete=<?php echo $cat['id']; ?>"
                                class="text-red-600 hover:text-red-900" onclick="return confirm('Delete this category?')"><i
                                    class="fas fa-trash"></i></a>
                        </td>
                    </tr>
                <?php endforeach; ?>
            </tbody>
        </table>
    </div>
</div>

</div>
</main>
</div>
</body>

</html>