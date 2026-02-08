<?php
echo "Testing database connection...\n";

try {
    require_once 'api/config.php';
    echo "Config loaded successfully\n";
    
    $db = getDb();
    echo "Database connection established\n";
    
    $stmt = $db->prepare('SELECT COUNT(*) as count FROM users');
    $stmt->execute();
    $result = $stmt->fetch();
    echo "Users count: " . $result['count'] . "\n";
    
} catch (Exception $e) {
    echo "Error: " . $e->getMessage() . "\n";
}
?>
