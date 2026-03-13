<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if (!isLoggedIn()) {
    redirect('login.php');
}

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $cart = $_SESSION['cart'] ?? [];

    if (empty($cart)) {
        redirect('cart.php');
    }

    $userId = $_SESSION['user_id'];
    $address = sanitize($_POST['address']); // Simplified address handling
    $paymentMethod = sanitize($_POST['payment_method']);
    $totalAmount = 0;

    foreach ($cart as $item) {
        $totalAmount += $item['price'] * $item['quantity'];
    }

    try {
        $pdo->beginTransaction();

        // 1. Insert Order
        $stmt = $pdo->prepare("INSERT INTO orders (user_id, total_amount, status, shipping_address, payment_method) VALUES (?, ?, 'pending', ?, ?)");
        $stmt->execute([$userId, $totalAmount, $address, $paymentMethod]);
        $orderId = $pdo->lastInsertId();

        // 2. Insert Order Items & Update Stock
        $sqlItem = "INSERT INTO order_items (order_id, product_id, quantity, price) VALUES (?, ?, ?, ?)";
        $stmtItem = $pdo->prepare($sqlItem);

        $sqlUpdateStock = "UPDATE products SET stock_quantity = stock_quantity - ? WHERE id = ?";
        $stmtUpdateStock = $pdo->prepare($sqlUpdateStock);

        foreach ($cart as $productId => $item) {
            $stmtItem->execute([$orderId, $productId, $item['quantity'], $item['price']]);
            $stmtUpdateStock->execute([$item['quantity'], $productId]);
        }

        $pdo->commit();

        // 3. Clear Cart
        unset($_SESSION['cart']);

        // 4. Redirect to Success
        redirect('order_success.php?id=' . $orderId);

    } catch (Exception $e) {
        $pdo->rollBack();
        setFlash('error', 'Order failed: ' . $e->getMessage());
        redirect('checkout.php');
    }
} else {
    redirect('index.php');
}
?>