<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;

class LocationController extends Controller
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function updateLocation()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $latitude = $_POST['latitude'] ?? null;
        $longitude = $_POST['longitude'] ?? null;
        $locationType = $_POST['location_type'] ?? 'current';

        if (!$userId || !$latitude || !$longitude) {
            $this->json(['error' => 'Invalid request']);
            return;
        }

        // Get address from coordinates (using Google Maps Geocoding API)
        $address = $this->reverseGeocode($latitude, $longitude);

        // Deactivate previous current location
        if ($locationType === 'current') {
            $stmt = $this->db->prepare("UPDATE user_locations SET is_active = 0 WHERE user_id = :uid AND location_type = 'current'");
            $stmt->execute(['uid' => $userId]);
        }

        // Save new location
        $stmt = $this->db->prepare("
            INSERT INTO user_locations (user_id, latitude, longitude, address, location_type, created_at) 
            VALUES (:uid, :lat, :lng, :addr, :type, NOW())
        ");
        $stmt->execute([
            'uid' => $userId,
            'lat' => $latitude,
            'lng' => $longitude,
            'addr' => $address,
            'type' => $locationType
        ]);

        $this->json(['status' => 'success', 'address' => $address]);
    }

    public function findNearbyHospitals()
    {
        $latitude = $_GET['latitude'] ?? null;
        $longitude = $_GET['longitude'] ?? null;
        $radius = $_GET['radius'] ?? 5; // km

        if (!$latitude || !$longitude) {
            $this->json(['error' => 'Location required']);
            return;
        }

        // Find hospitals within radius using Haversine formula
        $stmt = $this->db->prepare("
            SELECT h.*, ul.latitude, ul.longitude, u.first_name as hospital_name,
            (6371 * acos(cos(radians(:lat)) * cos(radians(ul.latitude)) * 
            cos(radians(ul.longitude) - radians(:lng)) + sin(radians(:lat)) * 
            sin(radians(ul.latitude)))) AS distance
            FROM hospitals h
            JOIN users u ON h.user_id = u.id
            LEFT JOIN user_locations ul ON h.user_id = ul.user_id AND ul.location_type = 'hospital'
            HAVING distance < :radius
            ORDER BY distance ASC
            LIMIT 20
        ");
        $stmt->execute(['lat' => $latitude, 'lng' => $longitude, 'radius' => $radius]);
        $hospitals = $stmt->fetchAll();

        $this->json($hospitals);
    }

    public function shareEmergencyLocation()
    {
        $patientId = $_SESSION['user_id'] ?? null;
        $latitude = $_POST['latitude'] ?? null;
        $longitude = $_POST['longitude'] ?? null;
        $emergencyType = $_POST['emergency_type'] ?? 'general';

        if (!$patientId || !$latitude || !$longitude) {
            $this->json(['error' => 'Invalid request']);
            return;
        }

        // Create emergency location share
        $stmt = $this->db->prepare("
            INSERT INTO emergency_location_shares (patient_id, latitude, longitude, emergency_type, created_at) 
            VALUES (:pid, :lat, :lng, :type, NOW())
        ");
        $stmt->execute([
            'pid' => $patientId,
            'lat' => $latitude,
            'lng' => $longitude,
            'type' => $emergencyType
        ]);

        $shareId = $this->db->lastInsertId();

        // Notify nearby hospitals and emergency services
        $this->notifyEmergencyServices($latitude, $longitude, $shareId);

        $this->json(['status' => 'success', 'share_id' => $shareId]);
    }

    public function getDirections()
    {
        $origin = $_GET['origin'] ?? null;
        $destination = $_GET['destination'] ?? null;

        if (!$origin || !$destination) {
            $this->json(['error' => 'Origin and destination required']);
            return;
        }

        // Return Google Maps directions URL
        $directionsUrl = "https://www.google.com/maps/dir/?api=1&origin=" . urlencode($origin) . "&destination=" . urlencode($destination);

        $this->json(['directions_url' => $directionsUrl]);
    }

    private function reverseGeocode($latitude, $longitude)
    {
        // Mock reverse geocoding - in production, use Google Maps Geocoding API
        $apiKey = $_ENV['GOOGLE_MAPS_API_KEY'] ?? '';
        
        if ($apiKey) {
            $url = "https://maps.googleapis.com/maps/api/geocode/json?latlng=$latitude,$longitude&key=$apiKey";
            $response = file_get_contents($url);
            $data = json_decode($response, true);
            
            if ($data['status'] === 'OK' && !empty($data['results'])) {
                return $data['results'][0]['formatted_address'];
            }
        }

        return "Location: $latitude, $longitude";
    }

    private function notifyEmergencyServices($latitude, $longitude, $shareId)
    {
        // Mock notification - in production, send to emergency dispatch system
        error_log("Emergency location shared: Lat $latitude, Lng $longitude, Share ID: $shareId");
    }
}
