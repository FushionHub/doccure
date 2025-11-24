<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class PatientTimelineController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function index()
    {
        $patientId = $_GET['patient_id'] ?? $_SESSION['user_id'];
        
        $stmt = $this->db->prepare("
            SELECT pt.*, u.first_name, u.last_name 
            FROM patient_timeline pt 
            LEFT JOIN users u ON pt.created_by = u.id 
            WHERE pt.patient_id = :pid 
            ORDER BY pt.created_at DESC
        ");
        $stmt->execute(['pid' => $patientId]);
        $timeline = $stmt->fetchAll();

        $this->render('timeline/index', ['timeline' => $timeline]);
    }

    public function addEvent()
    {
        $patientId = $_POST['patient_id'] ?? null;
        $eventType = $_POST['event_type'] ?? 'note';
        $title = $_POST['title'] ?? '';
        $description = $_POST['description'] ?? '';
        $metadata = $_POST['metadata'] ?? null;
        $createdBy = $_SESSION['user_id'] ?? null;

        if (!$patientId || !$title) {
            $this->json(['error' => 'Invalid request']);
            return;
        }

        $stmt = $this->db->prepare("
            INSERT INTO patient_timeline (patient_id, event_type, title, description, metadata, created_by, created_at) 
            VALUES (:pid, :type, :title, :desc, :meta, :by, NOW())
        ");
        $stmt->execute([
            'pid' => $patientId,
            'type' => $eventType,
            'title' => $title,
            'desc' => $description,
            'meta' => $metadata ? json_encode($metadata) : null,
            'by' => $createdBy
        ]);

        $this->json(['status' => 'success', 'event_id' => $this->db->lastInsertId()]);
    }

    public function getDailySummary($patientId)
    {
        $stmt = $this->db->prepare("
            SELECT * FROM patient_timeline 
            WHERE patient_id = :pid AND DATE(created_at) = CURDATE()
        ");
        $stmt->execute(['pid' => $patientId]);
        return $stmt->fetchAll();
    }
}
