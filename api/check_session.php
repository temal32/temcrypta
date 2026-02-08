<?php
// api/check_session.php
require_once 'config.php';

if (!isLoggedIn()) {
    jsonResponse(['error' => 'Unauthorized'], 401);
} else {
    // Get user data
    $db = getDb();
    $stmt = $db->prepare('SELECT id, username, public_key FROM users WHERE id = :id');
    $stmt->bindValue(':id', $_SESSION['user_id'], PDO::PARAM_INT);
    $stmt->execute();
    $user = $stmt->fetch();
    
    if (!$user) {
        // Invalid user in session
        session_destroy();
        jsonResponse(['error' => 'Invalid user session'], 401);
    }

    touchCurrentSessionActivity((int) $user['id']);
    
    jsonResponse([
        'loggedIn' => true,
        'user' => [
            'id' => $user['id'],
            'username' => $user['username']
        ]
    ]);
}
?>
