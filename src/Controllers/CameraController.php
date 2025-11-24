<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class CameraController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function session()
    {
        $this->render('camera/session');
    }

    public function startSession()
    {
        $appointmentId = $_POST['appointment_id'] ?? null;
        $sessionType = $_POST['session_type'] ?? 'video'; // video, thermal, xray, infrared

        $stmt = $this->db->prepare("INSERT INTO camera_sessions (appointment_id, session_type, started_at) VALUES (:aid, :type, NOW())");
        $stmt->execute(['aid' => $appointmentId, 'type' => $sessionType]);

        $sessionId = $this->db->lastInsertId();

        $this->json(['status' => 'success', 'session_id' => $sessionId]);
    }

    public function endSession()
    {
        $sessionId = $_POST['session_id'] ?? null;
        $recordingUrl = $_POST['recording_url'] ?? null;
        $analysisData = $_POST['analysis_data'] ?? null;

        $stmt = $this->db->prepare("UPDATE camera_sessions SET ended_at = NOW(), recording_url = :url, analysis_data = :data WHERE id = :id");
        $stmt->execute(['url' => $recordingUrl, 'data' => $analysisData, 'id' => $sessionId]);

        $this->json(['status' => 'success']);
    }
}
