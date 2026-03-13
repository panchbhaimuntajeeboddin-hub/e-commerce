<?php
require_once 'config/db.php';

try {
    echo "Updating Schema for Wishlist...\n";

    // Create Wishlist Table if not exists
    $pdo->exec("CREATE TABLE IF NOT EXISTS wishlist (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT,
        product_id INT,
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        UNIQUE KEY unique_wishlist (user_id, product_id),
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (product_id) REFERENCES products(id) ON DELETE CASCADE
    )");
    echo "Wishlist Table Checked/Created.\n";

    echo "Wishlist Schema Update Complete!\n";

} catch (PDOException $e) {
    die("Wishlist Setup Error: " . $e->getMessage());
}
?>