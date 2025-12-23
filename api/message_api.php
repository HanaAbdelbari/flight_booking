<?php
session_start();
require_once '../includes/db.php';
require_once '../includes/functions.php';

header('Content-Type: application/json');

$action = $_POST['action'] ?? $_GET['action'] ?? '';

try {
    $db = getDB();
    
    if (!isset($_SESSION['user_id'])) {
        throw new Exception('Unauthorized');
    }
    
    $userId = $_SESSION['user_id'];
    $userType = $_SESSION['type'];
    
    switch ($action) {
        case 'get_conversations':
            if ($userType === 'company') {
                // Get all passengers who messaged this company
                $q = $db->prepare("SELECT DISTINCT u.id, u.name,
                                   (SELECT content FROM messages 
                                    WHERE (sender_id = u.id AND receiver_id = ?) OR (sender_id = ? AND receiver_id = u.id) 
                                    ORDER BY time DESC LIMIT 1) as last_message,
                                   (SELECT time FROM messages 
                                    WHERE (sender_id = u.id AND receiver_id = ?) OR (sender_id = ? AND receiver_id = u.id) 
                                    ORDER BY time DESC LIMIT 1) as last_message_time
                                   FROM users u
                                   JOIN messages m ON (m.sender_id = u.id AND m.receiver_id = ?) OR (m.sender_id = ? AND m.receiver_id = u.id)
                                   WHERE u.type = 'passenger'
                                   ORDER BY last_message_time DESC");
                $q->execute([$userId, $userId, $userId, $userId, $userId, $userId]);
            } else {
                // Get all companies
                $q = $db->prepare("SELECT DISTINCT u.id, u.name,
                                   (SELECT content FROM messages 
                                    WHERE (sender_id = u.id AND receiver_id = ?) OR (sender_id = ? AND receiver_id = u.id) 
                                    ORDER BY time DESC LIMIT 1) as last_message,
                                   (SELECT time FROM messages 
                                    WHERE (sender_id = u.id AND receiver_id = ?) OR (sender_id = ? AND receiver_id = u.id) 
                                    ORDER BY time DESC LIMIT 1) as last_message_time
                                   FROM users u
                                   LEFT JOIN messages m ON (m.sender_id = u.id AND m.receiver_id = ?) OR (m.sender_id = ? AND m.receiver_id = u.id)
                                   WHERE u.type = 'company'
                                   ORDER BY last_message_time DESC");
                $q->execute([$userId, $userId, $userId, $userId, $userId, $userId]);
            }
            
            $conversations = $q->fetchAll();
            
            echo json_encode(['success' => true, 'conversations' => $conversations]);
            break;
            
        case 'get_messages':
            $conversationId = intval($_GET['conversation_id'] ?? 0);
            
            if ($conversationId <= 0) {
                throw new Exception('Invalid conversation ID');
            }
            
            $q = $db->prepare("SELECT m.*, 
                               sender.name as sender_name,
                               (m.sender_id = ?) as is_sender
                               FROM messages m
                               JOIN users sender ON m.sender_id = sender.id
                               WHERE (m.sender_id = ? AND m.receiver_id = ?) OR (m.sender_id = ? AND m.receiver_id = ?)
                               ORDER BY m.time ASC");
            $q->execute([$userId, $userId, $conversationId, $conversationId, $userId]);
            $messages = $q->fetchAll();
            
            // Mark as read
            $q = $db->prepare("UPDATE messages SET is_read = 1 WHERE receiver_id = ? AND sender_id = ?");
            $q->execute([$userId, $conversationId]);
            
            echo json_encode(['success' => true, 'messages' => $messages]);
            break;
            
        case 'send_message':
            $receiverId = intval($_POST['receiver_id'] ?? 0);
            $content = clean($_POST['content'] ?? '');
            
            if ($receiverId <= 0 || empty($content)) {
                throw new Exception('Please enter a message and select a recipient!');
            }
            
            $q = $db->prepare("INSERT INTO messages (sender_id, receiver_id, content) VALUES (?, ?, ?)");
            $q->execute([$userId, $receiverId, $content]);
            
            echo json_encode(['success' => true, 'message' => 'Message sent successfully!']);
            break;
            
        default:
            throw new Exception('Invalid action');
    }
    
} catch (Exception $e) {
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}
?>

