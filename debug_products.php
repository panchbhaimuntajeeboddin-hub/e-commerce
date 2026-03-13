<?php
require_once 'config/db.php';

try {
    $stmt = $pdo->query("SELECT id, name, image FROM products ORDER BY id DESC LIMIT 5");
    $products = $stmt->fetchAll(PDO::FETCH_ASSOC);

    foreach ($products as $p) {
        echo "ID: " . $p['id'] . "\n";
        echo "Name: " . $p['name'] . "\n";
        echo "Image: " . $p['image'] . "\n";
        echo "--------------------------\n";
    }
} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>