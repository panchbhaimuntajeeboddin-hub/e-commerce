<?php
require_once 'config/db.php';
require_once 'includes/functions.php';

if ($_SERVER['REQUEST_METHOD'] === 'POST' || isset($_GET['action'])) {

    $action = $_POST['action'] ?? $_GET['action'];

    // Initialize Cart if checks fail
    if (!isset($_SESSION['cart'])) {
        $_SESSION['cart'] = [];
    }

    // ADD TO CART
    if ($action === 'add') {
        $product_id = (int) $_POST['product_id'];
        $quantity = (int) $_POST['quantity'];

        // Fetch valid product
        $stmt = $pdo->prepare("SELECT price, name, image, stock_quantity FROM products WHERE id = ?");
        $stmt->execute([$product_id]);
        $product = $stmt->fetch();

        if ($product) {
            if ($quantity <= 0)
                $quantity = 1;
            if ($quantity > $product['stock_quantity'])
                $quantity = $product['stock_quantity'];

            if (isset($_SESSION['cart'][$product_id])) {
                $_SESSION['cart'][$product_id]['quantity'] += $quantity;
            } else {
                $_SESSION['cart'][$product_id] = [
                    'name' => $product['name'],
                    'price' => $product['price'],
                    'image' => $product['image'],
                    'quantity' => $quantity
                ];
            }
            setFlash('success', 'Product added to cart!');
        }

        if (isset($_SERVER['HTTP_REFERER']) && strpos($_SERVER['HTTP_REFERER'], 'product.php') !== false) {
            redirect('cart.php'); // Redirect to cart after adding from details
        } else {
            redirect('shop.php');
        }
    }

    // REMOVE FROM CART
    if ($action === 'remove' && isset($_GET['id'])) {
        $product_id = (int) $_GET['id'];
        if (isset($_SESSION['cart'][$product_id])) {
            unset($_SESSION['cart'][$product_id]);
            setFlash('success', 'Item removed from cart.');
        }
        redirect('cart.php');
    }

    // UPDATE QUANTITY
    if ($action === 'update') {
        foreach ($_POST['qty'] as $id => $qty) {
            $id = (int) $id;
            $qty = (int) $qty;
            if ($qty <= 0) {
                unset($_SESSION['cart'][$id]);
            } elseif (isset($_SESSION['cart'][$id])) {
                $_SESSION['cart'][$id]['quantity'] = $qty;
            }
        }
        setFlash('success', 'Cart updated.');
        redirect('cart.php');
    }

    // CLEAR CART
    if ($action === 'clear') {
        $_SESSION['cart'] = [];
        setFlash('success', 'Cart cleared.');
        redirect('shop.php');
    }
} else {
    redirect('index.php');
}
?>