<?php
// API Endpoint for Pregnancy AI
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
$message = isset($input['message']) ? sanitize_input($input['message']) : '';
$week = isset($input['week']) ? (int)$input['week'] : null;

// Validate week number
if ($week !== null && ($week < 1 || $week > 42)) {
    http_response_code(400);
    echo json_encode(['error' => 'Week must be between 1 and 42']);
    exit;
}

// Rate limiting (if user is logged in)
if (is_logged_in()) {
    $user_id = $_SESSION['user_id'];
    
    // Check rate limit (100 requests per hour)
    $sql = "SELECT COUNT(*) as count FROM rate_limits 
            WHERE user_id = ? AND feature = 'pregnancy_api' 
            AND window_start > DATE_SUB(NOW(), INTERVAL 1 HOUR)";
    $result = db_query($sql, [$user_id], 'i');
    
    if ($result) {
        $row = $result->fetch_assoc();
        if ($row['count'] >= 100) {
            http_response_code(429);
            echo json_encode(['error' => 'Rate limit exceeded. Please try again later.']);
            exit;
        }
    }
    
    // Log the request
    $log_sql = "INSERT INTO rate_limits (user_id, feature, request_count, window_start) 
                VALUES (?, 'pregnancy_api', 1, NOW()) 
                ON DUPLICATE KEY UPDATE request_count = request_count + 1";
    db_insert($log_sql, [$user_id], 'i');
    
    // Save pregnancy tracking if week is provided
    if ($week !== null) {
        $check_sql = "SELECT id FROM pregnancy_tracking WHERE user_id = ?";
        $check_result = db_query($check_sql, [$user_id], 'i');
        
        if ($check_result && $check_result->num_rows > 0) {
            // Update existing record
            $update_sql = "UPDATE pregnancy_tracking SET current_week = ?, updated_at = NOW() WHERE user_id = ?";
            db_query($update_sql, [$week, $user_id], 'ii');
        } else {
            // Create new record
            $insert_sql = "INSERT INTO pregnancy_tracking (user_id, current_week) VALUES (?, ?)";
            db_insert($insert_sql, [$user_id, $week], 'ii');
        }
    }
}

try {
    // Use AIService
    $aiService = new App\Services\AIService();
    $response = $aiService->pregnancyAssistant($message, $week);
    
    // Log activity
    if (is_logged_in()) {
        $activity_sql = "INSERT INTO activity_log (user_id, action, entity_type, ip_address) 
                        VALUES (?, 'pregnancy_api_query', 'pregnancy', ?)";
        db_insert($activity_sql, [$_SESSION['user_id'], $_SERVER['REMOTE_ADDR'] ?? 'unknown'], 'is');
    }
    
    echo json_encode(['response' => $response, 'success' => true]);
} catch (Exception $e) {
    error_log("Pregnancy API Error: " . $e->getMessage());
    http_response_code(500);
    echo json_encode(['error' => 'An error occurred. Please try again later.', 'success' => false]);
}
exit;
