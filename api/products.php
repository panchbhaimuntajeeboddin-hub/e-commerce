<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];
$id = $_GET['id'] ?? null;

if ($method === 'GET') {
    if ($id) {
        // Single Product
        $stmt = $pdo->prepare("SELECT p.*, c.name as category_name FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE p.id = ?");
        $stmt->execute([$id]);
        $product = $stmt->fetch();

        if ($product) {
            jsonResponse($product);
        } else {
            jsonError('Product not found', 404);
        }
    } else {
        // List Products with Filters
        $category = $_GET['category'] ?? '';
        $search = $_GET['search'] ?? '';
        $min_price = $_GET['min_price'] ?? 0;
        $max_price = $_GET['max_price'] ?? 1000000;

        $user_id = $_SESSION['user_id'] ?? 0;

        $sql = "SELECT p.*, c.name as category_name, 
                (SELECT COUNT(*) FROM wishlist w WHERE w.product_id = p.id AND w.user_id = ?) as in_wishlist
                FROM products p LEFT JOIN categories c ON p.category_id = c.id WHERE 1=1";
        $params = [$user_id];

        if ($category) {
            $sql .= " AND c.slug = ?";
            $params[] = $category;
        }

        if ($search) {
            $sql .= " AND (p.name LIKE ? OR p.description LIKE ?)";
            $params[] = "%$search%";
            $params[] = "%$search%";
        }

        if ($min_price) {
            $sql .= " AND p.price >= ?";
            $params[] = $min_price;
        }

        if ($max_price) {
            $sql .= " AND p.price <= ?";
            $params[] = $max_price;
        }

        // New: Filter for Deals
        $deals = $_GET['deals'] ?? false;
        if ($deals) {
            $sql .= " AND p.original_price > p.price";
        }

        // New: Sort Options
        $sort = $_GET['sort'] ?? '';
        if ($sort === 'price_asc') {
            $sql .= " ORDER BY p.price ASC";
        } elseif ($sort === 'price_desc') {
            $sql .= " ORDER BY p.price DESC";
        } elseif ($sort === 'discount_desc') {
            // Sort by discount amount (approx)
            $sql .= " ORDER BY (p.original_price - p.price) DESC";
        } else {
            $sql .= " ORDER BY p.created_at DESC";
        }

        $stmt = $pdo->prepare($sql);
        $stmt->execute($params);
        $products = $stmt->fetchAll();

        jsonResponse($products);
    }
}

jsonError('Method not allowed', 405);
?>