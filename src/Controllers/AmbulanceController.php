<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class AmbulanceController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function book()
    {
        $this->render('ambulance/book');
    }

    public function store()
    {
        $patientId = $_SESSION['user_id'] ?? null;
        $pickupAddress = $_POST['pickup_address'] ?? '';
        $destination = $_POST['destination'] ?? '';
        $emergencyLevel = $_POST['emergency_level'] ?? 'medium';

        if (!$patientId || !$pickupAddress || !$destination) {
            $this->json(['error' => 'Required fields missing']);
            return;
        }

        $stmt = $this->db->prepare("INSERT INTO ambulance_bookings (patient_id, pickup_address, destination_address, emergency_level, created_at) VALUES (:pid, :pickup, :dest, :level, NOW())");
        $stmt->execute([
            'pid' => $patientId,
            'pickup' => $pickupAddress,
            'dest' => $destination,
            'level' => $emergencyLevel
        ]);

        $bookingId = $this->db->lastInsertId();

        // Mock dispatch notification
        $this->notifyDispatch($bookingId, $emergencyLevel);

        $this->json([
            'status' => 'success',
            'booking_id' => $bookingId,
            'message' => 'Ambulance dispatched. ETA: 10 minutes'
        ]);
    }

    private function notifyDispatch($bookingId, $level)
    {
        // Mock SMS/Email to ambulance service
        error_log("Ambulance booking #$bookingId - Emergency Level: $level");
    }
}
