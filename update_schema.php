<?php
require_once 'config/db.php';

try {
    $sql = file_get_contents('database_v2.sql');
    $pdo->exec($sql);
    echo "Database schema updated successfully for V2 features! (Carts, Wishlist tables created)\n";
} catch (PDOException $e) {
    die("DB Update Error: " . $e->getMessage());
}
?>