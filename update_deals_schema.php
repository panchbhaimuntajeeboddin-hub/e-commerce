<?php
require_once 'config/db.php';

try {
    echo "Updating Schema for Deals...\n";

    // Add necessary columns if they don't exist
    $columns = $pdo->query("SHOW COLUMNS FROM products");
    $existing = $columns->fetchAll(PDO::FETCH_COLUMN);

    if (!in_array('original_price', $existing)) {
        $pdo->exec("ALTER TABLE products ADD COLUMN original_price DECIMAL(10, 2) DEFAULT NULL AFTER price");
        echo "Added 'original_price'.\n";
    }

    if (!in_array('rating', $existing)) {
        $pdo->exec("ALTER TABLE products ADD COLUMN rating DECIMAL(3, 1) DEFAULT 4.5 AFTER stock_quantity");
        echo "Added 'rating'.\n";
    }

    if (!in_array('review_count', $existing)) {
        $pdo->exec("ALTER TABLE products ADD COLUMN review_count INT DEFAULT 0 AFTER rating");
        echo "Added 'review_count'.\n";
    }

    echo "Seeding Deals Data...\n";

    // Fetch all products
    $stmt = $pdo->query("SELECT id, price FROM products");
    $products = $stmt->fetchAll();

    foreach ($products as $p) {
        // Generate random original price (10% to 50% higher)
        $increase = rand(10, 50) / 100;
        $original_price = $p['price'] * (1 + $increase);

        // Random rating 3.5 to 5.0
        $rating = rand(35, 50) / 10;

        // Random reviews 10 to 500
        $reviews = rand(10, 500);

        $update = $pdo->prepare("UPDATE products SET original_price = ?, rating = ?, review_count = ? WHERE id = ?");
        $update->execute([$original_price, $rating, $reviews, $p['id']]);
    }

    echo "Deals Data Seeded!\n";

} catch (PDOException $e) {
    die("Deals Setup Error: " . $e->getMessage());
}
?>