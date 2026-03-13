<?php
// We need to connect without DB first to create it if it doesn't exist
$host = 'localhost';
$username = 'root';
$password = 'root';

try {
    $pdo = new PDO("mysql:host=$host", $username, $password);
    $pdo->setAttribute(PDO::ATTR_ERRMODE, PDO::ERRMODE_EXCEPTION);

    // Create DB if not exists
    $pdo->exec("CREATE DATABASE IF NOT EXISTS ecommerce_db");
    $pdo->exec("USE ecommerce_db");

    // Load structure if tables don't exist
    $chk = $pdo->query("SHOW TABLES LIKE 'products'");
    if ($chk->rowCount() == 0) {
        if (file_exists('database.sql')) {
            $sql = file_get_contents('database.sql');
            $pdo->exec($sql);
            echo "Database structure imported.\n";
        }
        if (file_exists('database_v2.sql')) {
            $sqlv2 = file_get_contents('database_v2.sql');
            $pdo->exec($sqlv2);
            echo "V2 Database structure imported.\n";
        }
    }

    // 2. Initial Data - Admin User
    echo "Checking Admin User...\n";
    $password_hash = password_hash('admin123', PASSWORD_DEFAULT);
    // Use INSERT IGNORE to avoid duplicate error
    $pdo->exec("INSERT IGNORE INTO users (name, email, password_hash, role) VALUES ('Admin', 'admin@example.com', '$password_hash', 'admin')");

    // 4. Sample Products with Unsplash Images
    echo "Seeding Products...\n";
    $products = [
        // Electronics
        ['id' => 1, 'category_id' => 1, 'name' => 'Wireless Headphones', 'slug' => 'wireless-headphones', 'description' => 'Premium noise cancelling over-ear headphones.', 'price' => 199.99, 'stock' => 50, 'image' => 'https://images.unsplash.com/photo-1505740420928-5e560c06d30e?w=800&q=80'],
        ['id' => 2, 'category_id' => 1, 'name' => 'Smartphone Pro', 'slug' => 'smartphone-pro', 'description' => 'Latest flagship smartphone with 5G.', 'price' => 899.00, 'stock' => 20, 'image' => 'https://images.unsplash.com/photo-1511707171634-5f897ff02aa9?w=800&q=80'],
        ['id' => 7, 'category_id' => 1, 'name' => '4K Monitor', 'slug' => '4k-monitor', 'description' => 'Ultra HD stunning display for professionals.', 'price' => 350.00, 'stock' => 15, 'image' => 'https://images.unsplash.com/photo-1527443224154-c4a3942d3acf?w=800&q=80'],
        ['id' => 8, 'category_id' => 1, 'name' => 'Mechanical Keyboard', 'slug' => 'mechanical-keyboard', 'description' => 'RGB backlit mechanical keyboard.', 'price' => 89.99, 'stock' => 40, 'image' => 'https://images.unsplash.com/photo-1587829741301-3dd803025210?w=800&q=80'],
        ['id' => 9, 'category_id' => 1, 'name' => 'Smart Watch', 'slug' => 'smart-watch', 'description' => 'Track your fitness and stay connected.', 'price' => 129.50, 'stock' => 30, 'image' => 'https://images.unsplash.com/photo-1546868871-7041f2a55e12?w=800&q=80'],

        // Fashion
        ['id' => 3, 'category_id' => 2, 'name' => 'Leather Jacket', 'slug' => 'leather-jacket', 'description' => 'Genuine leather jacket, vintage style.', 'price' => 149.99, 'stock' => 15, 'image' => 'https://images.unsplash.com/photo-1551028919-ac412800dfb3?w=800&q=80'],
        ['id' => 4, 'category_id' => 2, 'name' => 'Running Sneakers', 'slug' => 'running-sneakers', 'description' => 'Lightweight and comfortable for long runs.', 'price' => 79.99, 'stock' => 100, 'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?w=800&q=80'],
        ['id' => 10, 'category_id' => 2, 'name' => 'Denim Jeans', 'slug' => 'denim-jeans', 'description' => 'Classic blue denim jeans.', 'price' => 49.99, 'stock' => 60, 'image' => 'https://images.unsplash.com/photo-1542272454315-4c01d7abdf4a?w=800&q=80'],
        ['id' => 11, 'category_id' => 2, 'name' => 'Casual T-Shirt', 'slug' => 'casual-tshirt', 'description' => '100% Cotton soft white t-shirt.', 'price' => 19.99, 'stock' => 200, 'image' => 'https://images.unsplash.com/photo-1521572163474-6864f9cf17ab?w=800&q=80'],

        // Accessories
        ['id' => 5, 'category_id' => 3, 'name' => 'Minimalist Watch', 'slug' => 'minimalist-watch', 'description' => 'Elegant design for every occasion.', 'price' => 120.00, 'stock' => 30, 'image' => 'https://images.unsplash.com/photo-1524592094714-0f0654e20314?w=800&q=80'],
        ['id' => 6, 'category_id' => 3, 'name' => 'Aviator Sunglasses', 'slug' => 'aviator-sunglasses', 'description' => 'Classic frames with UV protection.', 'price' => 25.00, 'stock' => 200, 'image' => 'https://images.unsplash.com/photo-1572635196237-14b3f281503f?w=800&q=80'],
        ['id' => 12, 'category_id' => 3, 'name' => 'Leather Wallet', 'slug' => 'leather-wallet', 'description' => 'Handcrafted brown leather wallet.', 'price' => 45.00, 'stock' => 50, 'image' => 'https://images.unsplash.com/photo-1627123424574-18bd75f3194c?w=800&q=80'],
    ];

    $stmt = $pdo->prepare("INSERT INTO products (id, category_id, name, slug, description, price, stock_quantity, image) VALUES (?, ?, ?, ?, ?, ?, ?, ?) ON DUPLICATE KEY UPDATE name=VALUES(name), image=VALUES(image), price=VALUES(price), description=VALUES(description)");

    foreach ($products as $p) {
        $stmt->execute([$p['id'], $p['category_id'], $p['name'], $p['slug'], $p['description'], $p['price'], $p['stock'], $p['image']]);
    }

    echo "Setup/Update Complete!\n";

} catch (PDOException $e) {
    die("DB Setup Error: " . $e->getMessage());
}
?>