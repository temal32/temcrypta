<?php
// api/get_user_details.php
require_once 'config.php';

if (!isLoggedIn()) {
    jsonResponse(['error' => 'Unauthorized'], 401);
}

$userId = isset($_GET['id']) ? (int)$_GET['id'] : getCurrentUserId();

// Only allow getting details for the current user
if ($userId != getCurrentUserId()) {
    jsonResponse(['error' => 'Unauthorized'], 403);
}

try {
    $db = getDb();
    
    $stmt = $db->prepare('
        SELECT id, username, created_at FROM users 
        WHERE id = :id
    ');
    $stmt->bindValue(':id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    
    $user = $stmt->fetch();
    
    if (!$user) {
        jsonResponse(['error' => 'User not found'], 404);
    }
    
    jsonResponse(['user' => $user]);
} catch (Exception $e) {
    logServerError(__FILE__, $e);
    jsonResponse(['error' => 'An internal server error occurred'], 500);
}
?>