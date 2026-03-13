<?php
require_once __DIR__ . '/../api/config.php';

// Simple Auth Check (Session)
session_start();
if (!isset($_SESSION['user_role']) || $_SESSION['user_role'] !== 'admin') {
    jsonError('Unauthorized', 403);
}

$totalOrders = $pdo->query("SELECT COUNT(*) FROM orders")->fetchColumn();
$totalProducts = $pdo->query("SELECT COUNT(*) FROM products")->fetchColumn();
$totalUsers = $pdo->query("SELECT COUNT(*) FROM users")->fetchColumn();
$recentOrders = $pdo->query("SELECT * FROM orders ORDER BY created_at DESC LIMIT 5")->fetchAll();

jsonResponse([
    'orders_count' => $totalOrders,
    'products_count' => $totalProducts,
    'users_count' => $totalUsers,
    'recent_orders' => $recentOrders
]);
?>