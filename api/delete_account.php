<?php
// api/delete_account.php
require_once 'config.php';

if (!isLoggedIn()) {
    jsonResponse(['error' => 'Unauthorized'], 401);
}

if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
    jsonResponse(['error' => 'Method not allowed'], 405);
}

$userId = getCurrentUserId();

try {
        $db = getDb();
    
    // Start transaction
    $db->beginTransaction();
    
    // Get all conversations where the user is a member
    $stmt = $db->prepare('
        SELECT conversation_id FROM conversation_members 
        WHERE user_id = :user_id
    ');
    $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    
    $conversationIds = [];
    while ($row = $stmt->fetch()) {
        $conversationIds[] = $row['conversation_id'];
    }
    
    if (!empty($conversationIds)) {
        // Delete user's messages
        $stmt = $db->prepare('
            DELETE FROM messages 
            WHERE sender_id = :user_id
        ');
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        
        // Remove user from all conversations
        $stmt = $db->prepare('
            DELETE FROM conversation_members 
            WHERE user_id = :user_id
        ');
        $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
        $stmt->execute();
        
        // Check each conversation to see if it's empty
        foreach ($conversationIds as $conversationId) {
            $stmt = $db->prepare('
                SELECT COUNT(*) as count FROM conversation_members 
                WHERE conversation_id = :conversation_id
            ');
            $stmt->bindValue(':conversation_id', $conversationId, PDO::PARAM_INT);
            $stmt->execute();
            $row = $stmt->fetch();
            
            // If no members left, delete the conversation
            if ($row['count'] == 0) {
                // Delete all messages from conversation
                $stmt = $db->prepare('
                    DELETE FROM messages 
                    WHERE conversation_id = :conversation_id
                ');
                $stmt->bindValue(':conversation_id', $conversationId, PDO::PARAM_INT);
                $stmt->execute();
                
                // Delete the conversation
                $stmt = $db->prepare('
                    DELETE FROM conversations 
                    WHERE id = :conversation_id
                ');
                $stmt->bindValue(':conversation_id', $conversationId, PDO::PARAM_INT);
                $stmt->execute();
            }
        }
    }
    
    // Finally, delete the user
    $stmt = $db->prepare('
        DELETE FROM users 
        WHERE id = :user_id
    ');
    $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
    $stmt->execute();
    
    // Commit transaction
    $db->commit();
    
    // Destroy session
    session_destroy();
    
    jsonResponse(['success' => true]);
} catch (Exception $e) {
    // Rollback on error
    if (isset($db)) {
        $db->rollback();
    }
    logServerError(__FILE__, $e);
    jsonResponse(['error' => 'An internal server error occurred'], 500);
}
?>
