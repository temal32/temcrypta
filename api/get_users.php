<?php
// api/get_users.php
require_once 'config.php';

if (!isLoggedIn()) {
    jsonResponse(['error' => 'Unauthorized'], 401);
}

if ($_SERVER['REQUEST_METHOD'] !== 'GET') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

$search = $_GET['search'] ?? '';
$userId = getCurrentUserId();

try {
    $db = getDb();
    
    // Get users matching search term excluding current user
    if ($search) {
        $stmt = $db->prepare('
            SELECT id, username, public_key
            FROM users
            WHERE id != :user_id AND username LIKE :search
            ORDER BY username
        ');
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->bindValue(':search', '%' . $search . '%', PDO::PARAM_STR);
    } else {
        $stmt = $db->prepare('
            SELECT id, username, public_key
            FROM users
            WHERE id != :user_id
            ORDER BY username
        ');
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
    }
    $stmt->execute();
    
    $users = $stmt->fetchAll();
    
    jsonResponse(['users' => $users]);
} catch (Exception $e) {
    logServerError(__FILE__, $e);
    jsonResponse(['error' => 'An internal server error occurred'], 500);
}
?>