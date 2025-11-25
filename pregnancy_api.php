<?php
// API Endpoint for Pregnancy AI
require_once __DIR__ . '/config.php';

header('Content-Type: application/json');

// Get JSON input
$input = json_decode(file_get_contents('php://input'), true);
$message = $input['message'] ?? '';
$week = $input['week'] ?? null;

try {
    // Use AIService
    $aiService = new App\Services\AIService();
    $response = $aiService->pregnancyAssistant($message, $week);
    echo json_encode(['response' => $response]);
} catch (Exception $e) {
    http_response_code(500);
    echo json_encode(['error' => $e->getMessage()]);
}
exit;
