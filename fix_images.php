<?php
require_once 'config/db.php';

try {
    // 1. Update Mechanical Keyboard Image (ID 8)
    $stmt = $pdo->prepare("UPDATE products SET image = ? WHERE id = 8");
    $stmt->execute(['https://images.unsplash.com/photo-1511467687858-23d96c32e4ae?w=800&q=80']);
    echo "Updated Mechanical Keyboard (ID 8).\n";

    // 2. Check if Leather Shoe exists, if not Insert it
    $stmt = $pdo->query("SELECT id FROM products WHERE name LIKE '%Leather Shoe%'");
    $shoe = $stmt->fetch();

    if ($shoe) {
        $stmt = $pdo->prepare("UPDATE products SET image = ? WHERE id = ?");
        $stmt->execute(['https://images.unsplash.com/photo-1482350325005-eda5e677279b?w=800&q=80', $shoe['id']]);
        echo "Updated existing Leather Shoe (ID: " . $shoe['id'] . ").\n";
    } else {
        $stmt = $pdo->prepare("INSERT INTO products (name, slug, description, price, stock_quantity, category_id, image) VALUES (?, ?, ?, ?, ?, ?, ?)");
        // Assuming category_id 2 is Fashion (based on sample data logic, typically 1=Electronics, 2=Fashion)
        // We'll check categories map or just use 2.
        $stmt->execute([
            'Leather Oxford Shoe',
            'leather-oxford-shoe',
            'Premium handcrafted leather shoes for formal occasions.',
            149.99,
            50,
            2,
            'https://images.unsplash.com/photo-1482350325005-eda5e677279b?w=800&q=80'
        ]);
        echo "Inserted new Leather Shoe product.\n";
    }

} catch (PDOException $e) {
    echo "Error: " . $e->getMessage();
}
?>