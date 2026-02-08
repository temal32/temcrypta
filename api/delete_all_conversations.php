<?php
// api/delete_all_conversations.php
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
    
    $count = count($conversationIds);
    
    if ($count > 0) {
        // Delete messages from all conversations
        foreach ($conversationIds as $conversationId) {
            $stmt = $db->prepare('
                DELETE FROM messages 
                WHERE conversation_id = :conversation_id
            ');
            $stmt->bindValue(':conversation_id', $conversationId, PDO::PARAM_INT);
            $stmt->execute();
            
            // Delete user from conversation members
            $stmt = $db->prepare('
                DELETE FROM conversation_members 
                WHERE conversation_id = :conversation_id AND user_id = :user_id
            ');
            $stmt->bindValue(':conversation_id', $conversationId, PDO::PARAM_INT);
            $stmt->bindValue(':user_id', $userId, PDO::PARAM_INT);
            $stmt->execute();
            
            // Check if conversation is now empty
            $stmt = $db->prepare('
                SELECT COUNT(*) as count FROM conversation_members 
                WHERE conversation_id = :conversation_id
            ');
            $stmt->bindValue(':conversation_id', $conversationId, PDO::PARAM_INT);
            $stmt->execute();
            $row = $stmt->fetch();
            
            // If no members left, delete the conversation
            if ($row['count'] == 0) {
                $stmt = $db->prepare('
                    DELETE FROM conversations 
                    WHERE id = :conversation_id
                ');
                $stmt->bindValue(':conversation_id', $conversationId, PDO::PARAM_INT);
                $stmt->execute();
            }
        }
    }
    
    // Commit transaction
    $db->commit();
    
    jsonResponse(['success' => true, 'count' => $count]);
} catch (Exception $e) {
    // Rollback on error
    if (isset($db)) {
        $db->rollback();
    }
    logServerError(__FILE__, $e);
    jsonResponse(['error' => 'An internal server error occurred'], 500);
}
?>
