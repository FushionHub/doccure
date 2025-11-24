<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\User; // Assuming User model exists or we use DB directly

class ApiController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    private function logApiAccess($endpoint, $method, $responseCode)
    {
        $userId = $_SESSION['user_id'] ?? null;
        $ip = $_SERVER['REMOTE_ADDR'] ?? '0.0.0.0';
        
        $stmt = $this->db->prepare("INSERT INTO api_logs (user_id, endpoint, method, ip_address, response_code, created_at) VALUES (:uid, :ep, :method, :ip, :code, NOW())");
        $stmt->execute(['uid' => $userId, 'ep' => $endpoint, 'method' => $method, 'ip' => $ip, 'code' => $responseCode]);
    }

    public function index()
    {
        $this->logApiAccess('/api/v1', 'GET', 200);
        $this->json(['message' => 'Welcome to Doccure API v1', 'status' => 'active', 'version' => '1.0']);
    }

    public function doctors()
    {
        $this->logApiAccess('/api/v1/doctors', 'GET', 200);
        
        $stmt = $this->db->query("SELECT d.id, CONCAT(u.first_name, ' ', u.last_name) as name, d.bio FROM doctors d JOIN users u ON d.user_id = u.id LIMIT 10");
        $doctors = $stmt->fetchAll();
        
        $this->json($doctors);
    }

    public function appointments()
    {
        $this->logApiAccess('/api/v1/appointments', 'GET', 200);
        
        $stmt = $this->db->query("SELECT id, patient_id, doctor_id, scheduled_at, status FROM appointments ORDER BY scheduled_at DESC LIMIT 20");
        $appointments = $stmt->fetchAll();
        
        $this->json($appointments);
    }

    public function contact()
    {
        $this->logApiAccess('/api/v1/contact', 'POST', 200);
        
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $message = $_POST['message'] ?? '';

        if (!$name || !$email || !$message) {
            $this->json(['error' => 'Required fields missing'], 400);
            return;
        }

        $aiService = new \App\Services\AIService();
        $response = $aiService->chatWithDoctor($message);

        $stmt = $this->db->prepare("INSERT INTO contact_messages (name, email, message, ai_response, created_at) VALUES (:n, :e, :m, :ai, NOW())");
        $stmt->execute(['n' => $name, 'e' => $email, 'm' => $message, 'ai' => $response]);

        $this->json(['status' => 'success', 'ai_response' => $response]);
    }

    public function bookAmbulance()
    {
        $this->logApiAccess('/api/v1/ambulance/book', 'POST', 200);
        
        $patientId = $_POST['patient_id'] ?? null;
        $pickup = $_POST['pickup_address'] ?? '';
        $destination = $_POST['destination'] ?? '';

        if (!$patientId || !$pickup || !$destination) {
            $this->json(['error' => 'Required fields missing'], 400);
            return;
        }

        $stmt = $this->db->prepare("INSERT INTO ambulance_bookings (patient_id, pickup_address, destination_address, created_at) VALUES (:pid, :p, :d, NOW())");
        $stmt->execute(['pid' => $patientId, 'p' => $pickup, 'd' => $destination]);

        $this->json(['status' => 'success', 'booking_id' => $this->db->lastInsertId()]);
    }

    public function initiateCall()
    {
        $this->logApiAccess('/api/v1/call/initiate', 'POST', 200);
        
        $callerId = $_POST['caller_id'] ?? null;
        $receiverId = $_POST['receiver_id'] ?? null;
        $callType = $_POST['call_type'] ?? 'video';

        if (!$callerId || !$receiverId) {
            $this->json(['error' => 'Required fields missing'], 400);
            return;
        }

        $roomId = uniqid('room_');
        $stmt = $this->db->prepare("INSERT INTO call_sessions (caller_id, receiver_id, call_type, room_id, started_at) VALUES (:c, :r, :t, :room, NOW())");
        $stmt->execute(['c' => $callerId, 'r' => $receiverId, 't' => $callType, 'room' => $roomId]);

        $this->json(['status' => 'success', 'room_id' => $roomId, 'session_id' => $this->db->lastInsertId()]);
    }

    public function therapy()
    {
        $this->logApiAccess('/api/v1/therapy', 'POST', 200);
        
        $message = $_POST['message'] ?? '';
        $aiService = new \App\Services\AIService();
        $response = $aiService->therapistResponse($message);

        $this->json(['response' => $response]);
    }

    public function dentist()
    {
        $this->logApiAccess('/api/v1/dentist', 'POST', 200);
        
        $message = $_POST['message'] ?? '';
        $aiService = new \App\Services\AIService();
        $response = $aiService->dentistResponse($message);

        $this->json(['response' => $response]);
    }
}
