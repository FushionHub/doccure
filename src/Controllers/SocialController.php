<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class SocialController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function feed()
    {
        $userId = $_SESSION['user_id'] ?? null;
        
        // Get posts from friends and own posts
        $stmt = $this->db->prepare("
            SELECT sp.*, u.first_name, u.last_name, u.profile_image 
            FROM social_posts sp 
            JOIN users u ON sp.user_id = u.id 
            WHERE sp.user_id = :uid 
            OR sp.user_id IN (
                SELECT connected_user_id FROM social_connections 
                WHERE user_id = :uid AND status = 'accepted'
            )
            ORDER BY sp.created_at DESC 
            LIMIT 50
        ");
        $stmt->execute(['uid' => $userId]);
        $posts = $stmt->fetchAll();

        $this->render('social/feed', ['posts' => $posts]);
    }

    public function createPost()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $content = $_POST['content'] ?? '';
        $privacy = $_POST['privacy'] ?? 'friends';

        if (!$userId || !$content) {
            $this->json(['error' => 'Invalid request']);
            return;
        }

        $stmt = $this->db->prepare("
            INSERT INTO social_posts (user_id, content, privacy, created_at) 
            VALUES (:uid, :content, :privacy, NOW())
        ");
        $stmt->execute(['uid' => $userId, 'content' => $content, 'privacy' => $privacy]);

        $this->json(['status' => 'success', 'post_id' => $this->db->lastInsertId()]);
    }

    public function sendMessage()
    {
        $senderId = $_SESSION['user_id'] ?? null;
        $receiverId = $_POST['receiver_id'] ?? null;
        $message = $_POST['message'] ?? '';

        if (!$senderId || !$receiverId || !$message) {
            $this->json(['error' => 'Invalid request']);
            return;
        }

        $stmt = $this->db->prepare("
            INSERT INTO direct_messages (sender_id, receiver_id, message, created_at) 
            VALUES (:sid, :rid, :msg, NOW())
        ");
        $stmt->execute(['sid' => $senderId, 'rid' => $receiverId, 'msg' => $message]);

        $this->json(['status' => 'success', 'message_id' => $this->db->lastInsertId()]);
    }

    public function getMessages()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $otherUserId = $_GET['user_id'] ?? null;

        $stmt = $this->db->prepare("
            SELECT dm.*, u.first_name, u.last_name 
            FROM direct_messages dm 
            JOIN users u ON dm.sender_id = u.id 
            WHERE (dm.sender_id = :uid AND dm.receiver_id = :other) 
            OR (dm.sender_id = :other AND dm.receiver_id = :uid)
            ORDER BY dm.created_at ASC
        ");
        $stmt->execute(['uid' => $userId, 'other' => $otherUserId]);
        $messages = $stmt->fetchAll();

        $this->json($messages);
    }

    public function addFriend()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $friendId = $_POST['friend_id'] ?? null;

        if (!$userId || !$friendId) {
            $this->json(['error' => 'Invalid request']);
            return;
        }

        $stmt = $this->db->prepare("
            INSERT INTO social_connections (user_id, connected_user_id, connection_type, status, created_at) 
            VALUES (:uid, :fid, 'friend', 'pending', NOW())
        ");
        $stmt->execute(['uid' => $userId, 'fid' => $friendId]);

        $this->json(['status' => 'success']);
    }

    public function acceptFriend()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $friendId = $_POST['friend_id'] ?? null;

        $stmt = $this->db->prepare("
            UPDATE social_connections 
            SET status = 'accepted' 
            WHERE user_id = :fid AND connected_user_id = :uid
        ");
        $stmt->execute(['uid' => $userId, 'fid' => $friendId]);

        $this->json(['status' => 'success']);
    }
}
