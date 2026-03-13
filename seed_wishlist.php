<?php
require_once 'config/db.php';

try {
    echo "Seeding Wishlist Data...\n";

    // 1. Ensure Categories Exist
    $categories = [
        'fashion' => 'Fashion',
        'food' => 'Food & Groceries',
        'electronics' => 'Electronics'
    ];

    $catIds = [];

    foreach ($categories as $slug => $name) {
        $stmt = $pdo->prepare("SELECT id FROM categories WHERE slug = ?");
        $stmt->execute([$slug]);
        $cat = $stmt->fetch();

        if (!$cat) {
            $pdo->prepare("INSERT INTO categories (name, slug) VALUES (?, ?)")
                ->execute([$name, $slug]);
            $catIds[$slug] = $pdo->lastInsertId();
            echo "Created Category: $name\n";
        } else {
            $catIds[$slug] = $cat['id'];
        }
    }

    // 2. Ensure Products Exist (Shoes, Food)
    $products = [
        [
            'name' => 'Nike Air Max Running Shoes',
            'description' => 'Premium comfort running shoes with air cushioning.',
            'price' => 129.99,
            'original_price' => 159.99,
            'category_id' => $catIds['fashion'],
            'image' => 'https://images.unsplash.com/photo-1542291026-7eec264c27ff?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxfDB8MXxyYW5kb218MHx8c2hvZXN8fHx8fHwxNjg4NTQ4ODQ4&ixlib=rb-4.0.3&q=80&w=1080',
            'rating' => 4.8,
            'review_count' => 120
        ],
        [
            'name' => 'Organic Fresh Apples (1kg)',
            'description' => 'Farm fresh organic apples, sweet and crunchy.',
            'price' => 4.99,
            'original_price' => 6.99,
            'category_id' => $catIds['food'],
            'image' => 'https://images.unsplash.com/photo-1560806887-1e4cd0b6cbd6?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxfDB8MXxyYW5kb218MHx8YXBwbGV8fHx8fHwxNjg4NTQ4ODQ4&ixlib=rb-4.0.3&q=80&w=1080',
            'rating' => 4.9,
            'review_count' => 50
        ],
        [
            'name' => 'Leather Formal Shoes',
            'description' => 'Classic brown leather formal shoes for men.',
            'price' => 89.99,
            'original_price' => 119.99,
            'category_id' => $catIds['fashion'],
            'image' => 'https://images.unsplash.com/photo-1614252369475-531eba835eb1?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxfDB8MXxyYW5kb218MHx8bGVhdGhlciBzaG9lc3x8fHx8fDE2ODg1NDg4NDg&ixlib=rb-4.0.3&q=80&w=1080',
            'rating' => 4.5,
            'review_count' => 85
        ],
        [
            'name' => 'Gourmet Dark Chocolate',
            'description' => 'Rich 70% dark chocolate bar.',
            'price' => 9.99,
            'original_price' => 12.99,
            'category_id' => $catIds['food'],
            'image' => 'https://images.unsplash.com/photo-1511381939415-e44015466834?crop=entropy&cs=tinysrgb&fit=max&fm=jpg&ixid=MnwxfDB8MXxyYW5kb218MHx8Y2hvY29sYXRlfHx8fHwxNjg4NTQ4ODQ4&ixlib=rb-4.0.3&q=80&w=1080',
            'rating' => 4.7,
            'review_count' => 200
        ]
    ];

    $productIds = [];

    foreach ($products as $p) {
        // Check if product exists by name
        $stmt = $pdo->prepare("SELECT id FROM products WHERE name = ?");
        $stmt->execute([$p['name']]);
        $prod = $stmt->fetch();

        if (!$prod) {
            $slug = strtolower(trim(preg_replace('/[^A-Za-z0-9-]+/', '-', $p['name'])));
            $stmt = $pdo->prepare("INSERT INTO products (name, slug, description, price, original_price, category_id, image, rating, review_count, stock_quantity) VALUES (?, ?, ?, ?, ?, ?, ?, ?, ?, 100)");
            $stmt->execute([$p['name'], $slug, $p['description'], $p['price'], $p['original_price'], $p['category_id'], $p['image'], $p['rating'], $p['review_count']]);
            $productIds[] = $pdo->lastInsertId();
            echo "Created Product: {$p['name']}\n";
        } else {
            $productIds[] = $prod['id'];
        }
    }

    // 3. Add to Wishlist for Admin (ID 1)
    $userId = 1;

    // Also try to find a user if ID 1 doesn't exist (e.g. if we just created users and keys are different)
    // But assuming standard setup where admin is 1.

    foreach ($productIds as $pid) {
        try {
            $stmt = $pdo->prepare("INSERT INTO wishlist (user_id, product_id) VALUES (?, ?)");
            $stmt->execute([$userId, $pid]);
            echo "Added Product ID $pid to Wishlist for User $userId\n";
        } catch (PDOException $e) {
            if ($e->getCode() == 23000) {
                echo "Product ID $pid already in Wishlist for User $userId\n";
            } else {
                echo "Error adding to wishlist: " . $e->getMessage() . "\n";
            }
        }
    }

    echo "Wishlist Seeding Complete!\n";

} catch (PDOException $e) {
    die("Seeding Error: " . $e->getMessage());
}
?>