<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Services\AIService;

class TherapyController extends Controller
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
        $this->render('therapy/index');
    }

    public function startSession()
    {
        $patientId = $_SESSION['user_id'] ?? null;
        $sessionType = $_POST['session_type'] ?? 'ai_therapy';
        $category = $_POST['category'] ?? 'emotional';

        if (!$patientId) {
            $this->json(['error' => 'Not authenticated']);
            return;
        }

        $stmt = $this->db->prepare("INSERT INTO therapy_sessions (patient_id, session_type, therapy_category, status, created_at) VALUES (:pid, :type, :cat, 'in_progress', NOW())");
        $stmt->execute(['pid' => $patientId, 'type' => $sessionType, 'cat' => $category]);

        $sessionId = $this->db->lastInsertId();

        $this->json(['status' => 'success', 'session_id' => $sessionId]);
    }

    public function chat()
    {
        $sessionId = $_POST['session_id'] ?? null;
        $message = $_POST['message'] ?? '';

        // AI Therapist Response
        $response = $this->aiService->therapistResponse($message);

        $this->json(['response' => $response]);
    }
}
