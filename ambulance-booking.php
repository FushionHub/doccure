<?php
// Emergency Ambulance Booking with Real-Time Tracking
require_once __DIR__ . '/config.php';
require_login();

$page_title = "Emergency Ambulance Booking";
$success = '';
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $patient_id = $_SESSION['user_id'];
    $emergency_type = sanitize_input($_POST['emergency_type'] ?? '');
    $location_lat = (float)($_POST['location_lat'] ?? 0);
    $location_lng = (float)($_POST['location_lng'] ?? 0);
    $address = sanitize_input($_POST['address'] ?? '');
    $phone = sanitize_input($_POST['phone'] ?? '');
    $notes = sanitize_input($_POST['notes'] ?? '');
    
    if (empty($emergency_type) || empty($phone)) {
        $error = 'Emergency type and phone number are required';
    } else {
        // Find nearest hospital
        $aiService = new App\Services\AIService();
        $nearest_hospital = $aiService->findNearestHospital($location_lat, $location_lng);
        
        // Book ambulance
        $sql = "INSERT INTO ambulance_bookings (patient_id, emergency_type, pickup_lat, pickup_lng, pickup_address, 
                phone, notes, hospital_id, status, created_at) 
                VALUES (?, ?, ?, ?, ?, ?, ?, ?, 'pending', NOW())";
        $booking_id = db_insert($sql, [
            $patient_id,
            $emergency_type,
            $location_lat,
            $location_lng,
            $address,
            $phone,
            $notes,
            $nearest_hospital['id']
        ], 'isddsssi');
        
        if ($booking_id) {
            // Notify hospital
            $notify_sql = "INSERT INTO notifications (user_id, type, title, message, created_at) 
                          VALUES (?, 'ambulance_request', 'Emergency Ambulance Request', ?, NOW())";
            db_insert($notify_sql, [
                $nearest_hospital['admin_id'],
                "Emergency ambulance requested. Booking ID: {$booking_id}"
            ], 'is');
            
            $success = 'Ambulance booked successfully! ETA: ' . $nearest_hospital['eta'] . ' minutes';
        } else {
            $error = 'Failed to book ambulance. Please try again.';
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($page_title) ?> - <?= SITE_NAME ?></title>
    
    <link rel="icon" href="<?= asset('assets/img/favicon.png') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/plugins/fontawesome/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
    
    <style>
        #map { height: 400px; width: 100%; border-radius: 10px; }
        .emergency-btn { padding: 20px; font-size: 18px; margin: 10px 0; }
        .tracking-info { background: #f8f9fa; padding: 20px; border-radius: 10px; margin: 20px 0; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/includes/nav.php'; ?>
    
    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-danger text-white">
                            <h4><i class="fas fa-ambulance"></i> Emergency Ambulance Booking</h4>
                        </div>
                        <div class="card-body">
                            <?php if ($success): ?>
                            <div class="alert alert-success">
                                <?= esc($success) ?>
                                <a href="<?= APP_URL ?>/track-ambulance.php?id=<?= $booking_id ?>" class="btn btn-sm btn-primary">
                                    <i class="fas fa-map-marker-alt"></i> Track Ambulance
                                </a>
                            </div>
                            <?php endif; ?>
                            
                            <?php if ($error): ?>
                            <div class="alert alert-danger"><?= esc($error) ?></div>
                            <?php endif; ?>
                            
                            <div id="map"></div>
                            
                            <form method="POST" class="mt-4">
                                <input type="hidden" name="location_lat" id="locationLat">
                                <input type="hidden" name="location_lng" id="locationLng">
                                
                                <div class="form-group">
                                    <label>Emergency Type *</label>
                                    <select name="emergency_type" class="form-control" required>
                                        <option value="">Select emergency type</option>
                                        <option value="cardiac">Cardiac Emergency</option>
                                        <option value="accident">Accident/Trauma</option>
                                        <option value="stroke">Stroke</option>
                                        <option value="breathing">Breathing Difficulty</option>
                                        <option value="pregnancy">Pregnancy Emergency</option>
                                        <option value="other">Other Emergency</option>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Pickup Address *</label>
                                    <input type="text" name="address" id="address" class="form-control" required>
                                </div>
                                
                                <div class="form-group">
                                    <label>Contact Phone *</label>
                                    <input type="tel" name="phone" class="form-control" required>
                                </div>
                                
                                <div class="form-group">
                                    <label>Additional Notes</label>
                                    <textarea name="notes" class="form-control" rows="3" placeholder="Any important information for paramedics..."></textarea>
                                </div>
                                
                                <button type="submit" class="btn btn-danger btn-block emergency-btn">
                                    <i class="fas fa-ambulance"></i> BOOK EMERGENCY AMBULANCE
                                </button>
                            </form>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>Emergency Information</h5>
                        </div>
                        <div class="card-body">
                            <div class="alert alert-warning">
                                <strong>For Life-Threatening Emergencies:</strong><br>
                                Call 911 immediately
                            </div>
                            
                            <h6>What to Expect:</h6>
                            <ul class="small">
                                <li>Ambulance dispatched immediately</li>
                                <li>Real-time tracking available</li>
                                <li>Paramedics en route</li>
                                <li>Direct to nearest hospital</li>
                                <li>Medical team notified</li>
                            </ul>
                            
                            <h6 class="mt-3">Average Response Time:</h6>
                            <p class="text-muted small">8-12 minutes in urban areas</p>
                        </div>
                    </div>
                    
                    <div class="card mt-3">
                        <div class="card-header">
                            <h5>Your Location</h5>
                        </div>
                        <div class="card-body">
                            <p id="currentLocation" class="text-muted">Detecting location...</p>
                            <button class="btn btn-sm btn-primary btn-block" onclick="getCurrentLocation()">
                                <i class="fas fa-crosshairs"></i> Update Location
                            </button>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
    
    <script src="<?= asset('assets/js/jquery-3.2.1.min.js') ?>"></script>
    <script src="<?= asset('assets/js/bootstrap.min.js') ?>"></script>
    <script src="https://maps.googleapis.com/maps/api/js?key=YOUR_GOOGLE_MAPS_API_KEY&libraries=places"></script>
    
    <script>
    let map, marker, geocoder;
    let userLat, userLng;
    
    function initMap() {
        geocoder = new google.maps.Geocoder();
        
        // Default location
        const defaultLocation = { lat: 40.7128, lng: -74.0060 }; // New York
        
        map = new google.maps.Map(document.getElementById('map'), {
            zoom: 15,
            center: defaultLocation
        });
        
        marker = new google.maps.Marker({
            position: defaultLocation,
            map: map,
            draggable: true,
            title: 'Your Location'
        });
        
        marker.addListener('dragend', function() {
            updateLocation(marker.getPosition().lat(), marker.getPosition().lng());
        });
        
        // Get current location
        getCurrentLocation();
    }
    
    function getCurrentLocation() {
        if (navigator.geolocation) {
            navigator.geolocation.getCurrentPosition(function(position) {
                userLat = position.coords.latitude;
                userLng = position.coords.longitude;
                
                const pos = { lat: userLat, lng: userLng };
                map.setCenter(pos);
                marker.setPosition(pos);
                
                updateLocation(userLat, userLng);
            }, function() {
                alert('Location access denied. Please enable location services.');
            });
        }
    }
    
    function updateLocation(lat, lng) {
        document.getElementById('locationLat').value = lat;
        document.getElementById('locationLng').value = lng;
        
        // Reverse geocode
        geocoder.geocode({ location: { lat: lat, lng: lng } }, function(results, status) {
            if (status === 'OK' && results[0]) {
                document.getElementById('address').value = results[0].formatted_address;
                document.getElementById('currentLocation').textContent = results[0].formatted_address;
            }
        });
    }
    
    // Initialize map
    initMap();
    </script>
</body>
</html>
