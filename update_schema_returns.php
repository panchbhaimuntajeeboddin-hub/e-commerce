<?php
require_once 'config/db.php';

try {
    $sql = "
    CREATE TABLE IF NOT EXISTS returns (
        id INT AUTO_INCREMENT PRIMARY KEY,
        user_id INT NOT NULL,
        order_id INT NOT NULL,
        return_type ENUM('refund', 'replacement', 'exchange') NOT NULL,
        reason VARCHAR(255) NOT NULL,
        details TEXT,
        pickup_type ENUM('pickup', 'dropoff') DEFAULT 'pickup',
        refund_method VARCHAR(50) DEFAULT NULL,
        images TEXT, -- JSON array of image paths
        status ENUM('pending', 'approved', 'rejected', 'completed') DEFAULT 'pending',
        created_at TIMESTAMP DEFAULT CURRENT_TIMESTAMP,
        FOREIGN KEY (user_id) REFERENCES users(id) ON DELETE CASCADE,
        FOREIGN KEY (order_id) REFERENCES orders(id) ON DELETE CASCADE
    );";

    $pdo->exec($sql);
    echo "Returns table created successfully.";

} catch (PDOException $e) {
    die("DB Error: " . $e->getMessage());
}
?>