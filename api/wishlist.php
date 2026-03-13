<?php
require_once 'config.php';

// Ensure user is logged in
if (!isset($_SESSION['user_id'])) {
    jsonError('Unauthorized', 401);
}

$user_id = $_SESSION['user_id'];
$method = $_SERVER['REQUEST_METHOD'];

// GET: List Wishlist Items
if ($method === 'GET') {
    $stmt = $pdo->prepare("
        SELECT w.id as wishlist_id, p.*, c.name as category_name, w.created_at as saved_at 
        FROM wishlist w 
        JOIN products p ON w.product_id = p.id 
        LEFT JOIN categories c ON p.category_id = c.id
        WHERE w.user_id = ? 
        ORDER BY w.created_at DESC
    ");
    $stmt->execute([$user_id]);
    $items = $stmt->fetchAll();
    jsonResponse($items);
}

// POST: Add to Wishlist
if ($method === 'POST') {
    $data = getJsonInput();
    $product_id = $data['product_id'] ?? null;

    if (!$product_id) {
        jsonError('Product ID required');
    }

    try {
        $stmt = $pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
        $stmt->execute([$user_id, $product_id]);
        jsonResponse(['message' => 'Added to wishlist']);
    } catch (PDOException $e) {
        if ($e->getCode() == 23000) { // Duplicate entry
            jsonResponse(['message' => 'Already in wishlist']);
        }
        jsonError('Failed to add to wishlist', 500);
    }
}

// DELETE: Remove from Wishlist
if ($method === 'DELETE') {
    $data = getJsonInput();
    $product_id = $data['product_id'] ?? null;
    $wishlist_id = $data['wishlist_id'] ?? null; // Can delete by either ID

    if (!$product_id && !$wishlist_id) {
        jsonError('Product ID or Wishlist ID required');
    }

    if ($product_id) {
        $stmt = $pdo->prepare("DELETE FROM wishlist WHERE user_id = ? AND product_id = ?");
        $stmt->execute([$user_id, $product_id]);
    } else {
        $stmt = $pdo->prepare("DELETE FROM wishlist WHERE id = ? AND user_id = ?");
        $stmt->execute([$wishlist_id, $user_id]);
    }

    if ($stmt->rowCount() > 0) {
        jsonResponse(['message' => 'Removed from wishlist']);
    } else {
        jsonError('Item not found', 404);
    }
}

jsonError('Method not allowed', 405);
?>