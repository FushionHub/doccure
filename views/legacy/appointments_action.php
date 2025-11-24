<?php
// appointments_action.php
// Endpoint to accept or cancel appointments and notify patient & doctor by email.

header('Content-Type: application/json; charset=utf-8');

// ensure we have a PDO provider - prefer includes/db.php, fallback to config/database.php
if (file_exists(__DIR__ . '/includes/db.php')) {
    require_once __DIR__ . '/includes/db.php';
} elseif (file_exists(__DIR__ . '/config/database.php')) {
    require_once __DIR__ . '/config/database.php';
} else {
    // attempt to require queries which may itself include DB; keep for backwards compat
}
require_once __DIR__ . '/includes/queries.php';
require_once __DIR__ . '/includes/mailer.php';

try {
    if ($_SERVER['REQUEST_METHOD'] !== 'POST') {
        throw new RuntimeException('Invalid request method');
    }

    $action = $_POST['action'] ?? null; // 'accept' or 'cancel'
    $appointmentId = isset($_POST['appointment_id']) ? (int) $_POST['appointment_id'] : 0;
    if (!$action || !$appointmentId) {
        throw new InvalidArgumentException('Missing parameters');
    }

    $pdo = getPDO();

    // Map actions to statuses
    $map = [
        'accept' => 'confirmed',
        'cancel' => 'cancelled',
        'complete' => 'completed'
    ];

    if (!isset($map[$action])) {
        throw new InvalidArgumentException('Unknown action');
    }

    $newStatus = $map[$action];

    // Update status
    $ok = updateAppointmentStatus($pdo, $appointmentId, $newStatus);
    if (!$ok) {
        throw new RuntimeException('Failed to update appointment status');
    }

    // Fetch appointment details to email
    $appt = getAppointmentById($pdo, $appointmentId);
    if (!$appt) {
        throw new RuntimeException('Appointment not found after update');
    }

    // Build simple HTML email
    $apptTime = date('d M Y, h:i A', strtotime($appt['scheduled_at']));
    $patientName = htmlspecialchars(($appt['patient_first'] ?? '') . ' ' . ($appt['patient_last'] ?? ''));
    $doctorName = htmlspecialchars((($appt['doctor_first'] ?? '') . ' ' . ($appt['doctor_last'] ?? '')) ?: 'Doctor');

    $subject = sprintf('Appointment %s - #%d', ucfirst($newStatus), $appt['id']);

    $html = "<html><body>";
    $html .= "<h2>Appointment " . htmlspecialchars(ucfirst($newStatus)) . "</h2>";
    $html .= "<p>Appointment ID: <strong>#" . (int) $appt['id'] . "</strong></p>";
    $html .= "<p>Patient: <strong>" . $patientName . "</strong></p>";
    $html .= "<p>Doctor: <strong>" . $doctorName . "</strong></p>";
    $html .= "<p>Scheduled At: <strong>" . $apptTime . "</strong></p>";
    if (!empty($appt['fee'])) {
        $html .= "<p>Fee: <strong>$" . number_format($appt['fee'], 2) . "</strong></p>";
    }
    if (!empty($appt['notes'])) {
        $html .= "<p>Notes: " . nl2br(htmlspecialchars($appt['notes'])) . "</p>";
    }
    $html .= "<p>Status: <strong>" . htmlspecialchars(ucfirst($newStatus)) . "</strong></p>";
    $html .= "</body></html>";

    // Send emails
    $fromEmail = 'no-reply@localhost';
    $fromName = 'Doccure';

    // Patient email
    $patientEmail = $appt['patient_email'] ?? null;
    if ($patientEmail) {
        sendHtmlEmail($patientEmail, $subject, $html, $fromName, $fromEmail);
    }

    // Doctor email
    $doctorEmail = $appt['doctor_email'] ?? null;
    if ($doctorEmail) {
        sendHtmlEmail($doctorEmail, $subject, $html, $fromName, $fromEmail);
    }

    echo json_encode(['success' => true, 'status' => $newStatus]);

} catch (Throwable $e) {
    // Log error to a file for debugging
    $logDir = __DIR__ . '/logs';
    if (!is_dir($logDir))
        @mkdir($logDir, 0755, true);
    $logFile = $logDir . '/appointments_action.log';
    $msg = '[' . date('c') . '] ' . $e->getMessage() . "\n" . $e->getTraceAsString() . "\n\n";
    @file_put_contents($logFile, $msg, FILE_APPEND);

    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
}

?>