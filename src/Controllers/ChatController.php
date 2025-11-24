<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Services\AIService;

class ChatController extends Controller
{
    private $db;
    private $aiService;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
        $this->aiService = new AIService();
    }

    public function index()
    {
        // Get user's chat history
        $userId = $_SESSION['user_id'] ?? null;
        if (!$userId) {
            header('Location: /login');
            exit;
        }

        $stmt = $this->db->prepare("SELECT * FROM chat_messages WHERE sender_id = :uid OR receiver_id = :uid ORDER BY created_at DESC LIMIT 50");
        $stmt->execute(['uid' => $userId]);
        $messages = $stmt->fetchAll();

        $this->render('chat/index', ['messages' => $messages]);
    }

    public function send()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $message = $_POST['message'] ?? '';
        $receiverId = $_POST['receiver_id'] ?? null;

        if (!$userId || !$message) {
            $this->json(['error' => 'Invalid request']);
            return;
        }

        // Save user message
        $stmt = $this->db->prepare("INSERT INTO chat_messages (sender_id, receiver_id, message, created_at) VALUES (:sid, :rid, :msg, NOW())");
        $stmt->execute(['sid' => $userId, 'rid' => $receiverId, 'msg' => $message]);

        // If receiver is null or AI, get AI response
        if (!$receiverId) {
            $aiResponse = $this->aiService->chatWithDoctor($message);
            
            $stmt = $this->db->prepare("INSERT INTO chat_messages (sender_id, receiver_id, message, is_ai_response, created_at) VALUES (0, :uid, :msg, 1, NOW())");
            $stmt->execute(['uid' => $userId, 'msg' => $aiResponse]);

            $this->json(['status' => 'success', 'ai_response' => $aiResponse]);
        } else {
            $this->json(['status' => 'success']);
        }
    }
}
