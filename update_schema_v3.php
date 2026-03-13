<?php
require_once 'config/db.php';

try {
    echo "Updating Schema...\n";

    // Add mobile column to users if not exists
    $columns = $pdo->query("SHOW COLUMNS FROM users LIKE 'mobile'");
    if ($columns->rowCount() == 0) {
        $pdo->exec("ALTER TABLE users ADD COLUMN mobile VARCHAR(20) DEFAULT NULL AFTER email");
        echo "Added 'mobile' column to 'users' table.\n";
    } else {
        echo "'mobile' column already exists.\n";
    }

    echo "Schema Update Complete!\n";

} catch (PDOException $e) {
    die("Schema Update Error: " . $e->getMessage());
}
?>