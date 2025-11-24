<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class CallController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function voiceCall()
    {
        $this->render('call/voice');
    }

    public function videoCall()
    {
        $this->render('call/video');
    }

    public function initiateCall()
    {
        $callerId = $_SESSION['user_id'] ?? null;
        $receiverId = $_POST['receiver_id'] ?? null;
        $callType = $_POST['call_type'] ?? 'video'; // voice or video

        if (!$callerId || !$receiverId) {
            $this->json(['error' => 'Invalid request']);
            return;
        }

        // Generate unique room ID
        $roomId = uniqid('room_');

        $stmt = $this->db->prepare("INSERT INTO call_sessions (caller_id, receiver_id, call_type, room_id, started_at) VALUES (:cid, :rid, :type, :room, NOW())");
        $stmt->execute(['cid' => $callerId, 'rid' => $receiverId, 'type' => $callType, 'room' => $roomId]);

        $sessionId = $this->db->lastInsertId();

        // Create notification for receiver
        $stmt = $this->db->prepare("INSERT INTO call_notifications (call_session_id, receiver_id, notification_type, created_at) VALUES (:sid, :rid, 'incoming', NOW())");
        $stmt->execute(['sid' => $sessionId, 'rid' => $receiverId]);

        $this->json([
            'status' => 'success',
            'session_id' => $sessionId,
            'room_id' => $roomId,
            'signaling_server' => 'wss://signaling.doccure.com' // Mock WebRTC signaling server
        ]);
    }

    public function getNotifications()
    {
        $userId = $_SESSION['user_id'] ?? null;
        
        $stmt = $this->db->prepare("
            SELECT cn.*, cs.caller_id, cs.call_type, u.first_name, u.last_name 
            FROM call_notifications cn 
            JOIN call_sessions cs ON cn.call_session_id = cs.id 
            JOIN users u ON cs.caller_id = u.id 
            WHERE cn.receiver_id = :uid AND cn.is_read = 0
        ");
        $stmt->execute(['uid' => $userId]);
        $notifications = $stmt->fetchAll();

        $this->json($notifications);
    }

    public function markNotificationRead()
    {
        $notificationId = $_POST['notification_id'] ?? null;
        
        $stmt = $this->db->prepare("UPDATE call_notifications SET is_read = 1 WHERE id = :id");
        $stmt->execute(['id' => $notificationId]);

        $this->json(['status' => 'success']);
    }

    public function endCall()
    {
        $sessionId = $_POST['session_id'] ?? null;
        $duration = $_POST['duration'] ?? 0;

        $stmt = $this->db->prepare("UPDATE call_sessions SET ended_at = NOW(), duration_seconds = :dur WHERE id = :id");
        $stmt->execute(['dur' => $duration, 'id' => $sessionId]);

        $this->json(['status' => 'success']);
    }
}
