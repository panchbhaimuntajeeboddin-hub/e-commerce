<?php
require_once 'config.php';

// Helper to get or create cart
function getCartId($pdo)
{
    $userId = $_SESSION['user_id'] ?? null;
    $sessionToken = $_SESSION['session_token'] ?? null;

    if (!$sessionToken) {
        $sessionToken = bin2hex(random_bytes(16));
        $_SESSION['session_token'] = $sessionToken;
    }

    $sql = "SELECT id FROM carts WHERE ";
    $params = [];

    if ($userId) {
        $sql .= "user_id = ?";
        $params[] = $userId;
    } else {
        $sql .= "session_token = ? AND user_id IS NULL";
        $params[] = $sessionToken;
    }

    $stmt = $pdo->prepare($sql);
    $stmt->execute($params);
    $cartId = $stmt->fetchColumn();

    if (!$cartId) {
        $stmt = $pdo->prepare("INSERT INTO carts (user_id, session_token) VALUES (?, ?)");
        $stmt->execute([$userId, $sessionToken]);
        $cartId = $pdo->lastInsertId();
    }

    return $cartId;
}

$method = $_SERVER['REQUEST_METHOD'];
$cartId = getCartId($pdo);

if ($method === 'GET') {
    $stmt = $pdo->prepare("
        SELECT ci.*, p.name, p.price, p.image 
        FROM cart_items ci 
        JOIN products p ON ci.product_id = p.id 
        WHERE ci.cart_id = ?
    ");
    $stmt->execute([$cartId]);
    $items = $stmt->fetchAll();

    $total = 0;
    foreach ($items as $item) {
        $total += $item['price'] * $item['quantity'];
    }

    jsonResponse([
        'items' => $items,
        'count' => count($items),
        'total' => $total
    ]);
}

if ($method === 'POST') {
    $data = getJsonInput();
    $productId = $data['product_id'] ?? 0;
    $quantity = $data['quantity'] ?? 1;

    if (!$productId)
        jsonError('Product ID required');

    // Check if item exists
    $stmt = $pdo->prepare("SELECT id, quantity FROM cart_items WHERE cart_id = ? AND product_id = ?");
    $stmt->execute([$cartId, $productId]);
    $existing = $stmt->fetch();

    if ($existing) {
        $stmt = $pdo->prepare("UPDATE cart_items SET quantity = quantity + ? WHERE id = ?");
        $stmt->execute([$quantity, $existing['id']]);
    } else {
        $stmt = $pdo->prepare("INSERT INTO cart_items (cart_id, product_id, quantity) VALUES (?, ?, ?)");
        $stmt->execute([$cartId, $productId, $quantity]);
    }

    jsonResponse(['message' => 'Added to cart']);
}

if ($method === 'PUT') {
    $data = getJsonInput();
    $itemId = $data['id'] ?? 0; // Cart Item ID
    $quantity = $data['quantity'] ?? 1;

    if ($quantity <= 0) {
        $stmt = $pdo->prepare("DELETE FROM cart_items WHERE id = ? AND cart_id = ?");
        $stmt->execute([$itemId, $cartId]);
    } else {
        $stmt = $pdo->prepare("UPDATE cart_items SET quantity = ? WHERE id = ? AND cart_id = ?");
        $stmt->execute([$quantity, $itemId, $cartId]);
    }

    jsonResponse(['message' => 'Cart updated']);
}

if ($method === 'DELETE') {
    $data = getJsonInput();
    $itemId = $data['id'] ?? 0;

    $stmt = $pdo->prepare("DELETE FROM cart_items WHERE id = ? AND cart_id = ?");
    $stmt->execute([$itemId, $cartId]);

    jsonResponse(['message' => 'Item removed']);
}

jsonError('Method not allowed', 405);
?>