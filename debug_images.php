<?php
require_once 'config/db.php';

try {
    $stmt = $pdo->query("SELECT id, name, image FROM products LIMIT 3");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    echo "Found Products:\n";
    foreach ($products as $p) {
        echo "ID: " . $p['id'] . " | Name: " . $p['name'] . " | Image: " . $p['image'] . "\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>