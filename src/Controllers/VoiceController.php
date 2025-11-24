<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class VoiceController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function uploadVoiceNote()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $messageId = $_POST['message_id'] ?? null;

        if (!$userId || !isset($_FILES['voice_note'])) {
            $this->json(['error' => 'Invalid request']);
            return;
        }

        // Upload voice file
        $uploadDir = dirname(__DIR__, 2) . '/public/assets/audio/voice_notes/';
        if (!is_dir($uploadDir)) {
            mkdir($uploadDir, 0755, true);
        }

        $fileName = uniqid('voice_') . '_' . time() . '.webm';
        $targetPath = $uploadDir . $fileName;

        if (move_uploaded_file($_FILES['voice_note']['tmp_name'], $targetPath)) {
            $fileUrl = '/assets/audio/voice_notes/' . $fileName;
            
            // Save to database
            $stmt = $this->db->prepare("
                INSERT INTO voice_notes (user_id, message_id, file_url, created_at) 
                VALUES (:uid, :mid, :url, NOW())
            ");
            $stmt->execute(['uid' => $userId, 'mid' => $messageId, 'url' => $fileUrl]);

            $this->json([
                'status' => 'success',
                'voice_note_id' => $this->db->lastInsertId(),
                'url' => $fileUrl
            ]);
        } else {
            $this->json(['error' => 'Upload failed']);
        }
    }

    public function transcribeVoice()
    {
        $voiceNoteId = $_POST['voice_note_id'] ?? null;

        if (!$voiceNoteId) {
            $this->json(['error' => 'Voice note ID required']);
            return;
        }

        // Mock transcription - in production, use Whisper API
        $transcription = "This is a transcribed voice message about patient symptoms.";

        // Update database
        $stmt = $this->db->prepare("UPDATE voice_notes SET transcription = :trans WHERE id = :id");
        $stmt->execute(['trans' => $transcription, 'id' => $voiceNoteId]);

        $this->json(['status' => 'success', 'transcription' => $transcription]);
    }

    public function processVoiceCommand()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $commandText = $_POST['command'] ?? '';
        $pageContext = $_POST['page'] ?? 'unknown';

        if (!$userId || !$commandText) {
            $this->json(['error' => 'Invalid request']);
            return;
        }

        // Process voice command
        $result = $this->interpretCommand($commandText, $pageContext);

        // Log command
        $stmt = $this->db->prepare("
            INSERT INTO voice_commands (user_id, command_text, intent, action_taken, page_context, created_at) 
            VALUES (:uid, :cmd, :intent, :action, :page, NOW())
        ");
        $stmt->execute([
            'uid' => $userId,
            'cmd' => $commandText,
            'intent' => $result['intent'],
            'action' => $result['action'],
            'page' => $pageContext
        ]);

        $this->json($result);
    }

    private function interpretCommand($command, $context)
    {
        $command = strtolower($command);

        // Navigation commands
        if (strpos($command, 'go to') !== false || strpos($command, 'open') !== false) {
            if (strpos($command, 'chat') !== false) {
                return ['intent' => 'navigate', 'action' => 'redirect', 'url' => '/chat'];
            }
            if (strpos($command, 'doctor') !== false) {
                return ['intent' => 'navigate', 'action' => 'redirect', 'url' => '/digital-doctor'];
            }
            if (strpos($command, 'pharmacy') !== false) {
                return ['intent' => 'navigate', 'action' => 'redirect', 'url' => '/pharmacy'];
            }
            if (strpos($command, 'appointment') !== false) {
                return ['intent' => 'navigate', 'action' => 'redirect', 'url' => '/appointments'];
            }
        }

        // Search commands
        if (strpos($command, 'search') !== false || strpos($command, 'find') !== false) {
            $query = str_replace(['search for', 'find', 'search'], '', $command);
            return ['intent' => 'search', 'action' => 'search', 'query' => trim($query)];
        }

        // Booking commands
        if (strpos($command, 'book') !== false) {
            if (strpos($command, 'ambulance') !== false) {
                return ['intent' => 'book', 'action' => 'redirect', 'url' => '/ambulance/book'];
            }
            if (strpos($command, 'appointment') !== false) {
                return ['intent' => 'book', 'action' => 'redirect', 'url' => '/appointments/book'];
            }
        }

        // AI interaction
        if (strpos($command, 'ask') !== false || strpos($command, 'tell me') !== false) {
            $aiService = new \App\Services\AIService();
            $response = $aiService->chatWithDoctor($command);
            return ['intent' => 'ai_query', 'action' => 'ai_response', 'response' => $response];
        }

        return ['intent' => 'unknown', 'action' => 'none', 'message' => 'I didn\'t understand that command.'];
    }
}
