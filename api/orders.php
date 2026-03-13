<?php
require_once 'config.php';

$method = $_SERVER['REQUEST_METHOD'];

if (!isset($_SESSION['user_id'])) {
    jsonError('Unauthorized', 401);
}

$userId = $_SESSION['user_id'];

if ($method === 'GET') {
    $stmt = $pdo->prepare("SELECT * FROM orders WHERE user_id = ? ORDER BY created_at DESC");
    $stmt->execute([$userId]);
    $orders = $stmt->fetchAll();


    jsonResponse($orders);
}

// Place Order
if ($method === 'POST') {
    $data = getJsonInput();
    $address = sanitize($data['address'] ?? '');
    $paymentMethod = sanitize($data['payment_method'] ?? 'card');

    if (!$address)
        jsonError('Address required');

    // Get Cart items
    // Since we now have DB carts, we need to fetch them
    // Assuming we have a helper or can query cart table

    // Find active cart
    $stmt = $pdo->prepare("SELECT id FROM carts WHERE user_id = ? ORDER BY created_at DESC LIMIT 1");
    $stmt->execute([$userId]);
    $cartId = $stmt->fetchColumn();

    if (!$cartId)
        jsonError('Cart empty or not found');

    $stmt = $pdo->prepare("
        SELECT ci.*, p.price 
        FROM cart_items ci 
        JOIN products p ON ci.product_id = p.id 
        WHERE ci.cart_id = ?
    ");
    $stmt->execute([$cartId]);
    $items = $stmt->fetchAll();

    if (empty($items))
        jsonError('Cart is empty');

    $totalAmount = 0;
    foreach ($items as $item) {
        $totalAmount += $item['price'] * $item['quantity'];
    }

    try {
        $pdo->beginTransaction();

        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status, shipping_address, payment_method) VALUES (?, ?, 'pending', ?, ?)");
        $stmt->execute([$userId, $totalAmount, $address, $paymentMethod]);
        $orderId = $pdo->lastInsertId();

        $stmtItem = $pdo->prepare("INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)");

        foreach ($items as $item) {
            $stmtItem->execute([$orderId, $item['product_id'], $item['quantity'], $item['price']]);
        }

        // Clear Cart logic (Delete items or delete cart)
        $pdo->prepare("DELETE FROM cart_items WHERE cart_id = ?")->execute([$cartId]);

        $pdo->commit();
        jsonResponse(['message' => 'Order placed successfully', 'order_id' => $orderId]);

    } catch (Exception $e) {
        $pdo->rollBack();
        jsonError('Order failed: ' . $e->getMessage(), 500);
    }
}

jsonError('Method not allowed', 405);
?>