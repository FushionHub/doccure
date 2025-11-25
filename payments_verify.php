<?php
// payments_verify.php
// Unified verification endpoint for Paystack and Flutterwave
header('Content-Type: application/json');
try {
    $body = file_get_contents('php://input');
    $data = json_decode($body, true) ?: $_POST;
    if (empty($data['provider']) || empty($data['reference'])) {
        throw new Exception('Missing provider or reference');
    }
    $provider = $data['provider'];
    $reference = $data['reference'];
    // load config and helpers
    $payments = require __DIR__ . '/config/payments.php';
    require_once __DIR__ . '/includes/queries.php';
    require_once __DIR__ . '/includes/mailer.php';
    $pdo = getPDO();

    if ($provider === 'paystack') {
        $url = 'https://api.paystack.co/transaction/verify/' . urlencode($reference);
        $ch = curl_init($url);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $payments['paystack']['secret_key']]);
        $resp = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        if ($code !== 200)
            throw new Exception('Paystack verification failed');
        $json = json_decode($resp, true);
        if (empty($json['data']['status']) || $json['data']['status'] !== 'success') {
            throw new Exception('Payment not successful');
        }
        $amount = $json['data']['amount'] / 100.0; // Paystack uses kobo
    } elseif ($provider === 'flutterwave') {
        // Try verifying by id or tx_ref
        $secret = $payments['flutterwave']['secret_key'];
        // first try as transaction id
        $url1 = 'https://api.flutterwave.com/v3/transactions/' . urlencode($reference) . '/verify';
        $ch = curl_init($url1);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $secret]);
        $resp = curl_exec($ch);
        $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
        curl_close($ch);
        $json = json_decode($resp, true);
        if ($code === 200 && !empty($json['data']['status']) && $json['data']['status'] === 'successful') {
            $amount = $json['data']['amount'];
        } else {
            // fallback: verify by tx_ref via query
            $url2 = 'https://api.flutterwave.com/v3/transactions/verify_by_reference?tx_ref=' . urlencode($reference);
            $ch = curl_init($url2);
            curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
            curl_setopt($ch, CURLOPT_HTTPHEADER, ['Authorization: Bearer ' . $secret]);
            $resp = curl_exec($ch);
            $code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
            curl_close($ch);
            $json = json_decode($resp, true);
            if ($code !== 200 || empty($json['status']) || $json['status'] !== 'success') {
                throw new Exception('Flutterwave verification failed');
            }
            $amount = $json['data'][0]['amount'] ?? $json['data']['amount'] ?? 0;
        }
    } else {
        throw new Exception('Unsupported provider');
    }

    // at this point payment was successful; create or find patient and appointment
    $patient_name = trim($data['name'] ?? ($data['customer_name'] ?? 'Guest'));
    $patient_email = trim($data['email'] ?? ($data['customer_email'] ?? ''));
    $patient_phone = trim($data['phone'] ?? ($data['customer_phone'] ?? ''));
    $doctor_id = isset($data['doctor_id']) ? (int) $data['doctor_id'] : 0;
    $scheduled = $data['scheduled'] ?? null;
    if (!$patient_email)
        throw new Exception('Missing customer email');
    if (!$doctor_id || !$scheduled)
        throw new Exception('Missing doctor or scheduled time');

    $patientId = getOrCreatePatient($pdo, $patient_name, $patient_email, $patient_phone);
    $apptId = createAppointment($pdo, $patientId, $doctor_id, $scheduled, 30, $amount, 'Paid via ' . $provider, 'confirmed');
    $invoiceId = createInvoice($pdo, $apptId, $amount, 'paid', date('Y-m-d H:i:s'));

    // send simple confirmation emails (best-effort)
    $subject = 'Appointment Confirmed — #' . $apptId;
    $body = "<p>Dear " . htmlspecialchars($patient_name) . ",</p><p>Your appointment (ID: #APT" . sprintf('%04d', $apptId) . ") with doctor ID " . htmlspecialchars($doctor_id) . " is confirmed for " . htmlspecialchars($scheduled) . ".</p><p>Invoice: #INV" . sprintf('%04d', $invoiceId) . " - Amount: " . number_format($amount, 2) . "</p>";
    @sendHtmlEmail($patient_email, $subject, $body, 'Doccure');

    echo json_encode(['success' => true, 'appointment_id' => $apptId, 'invoice_id' => $invoiceId]);
    exit;
} catch (Exception $e) {
    http_response_code(400);
    echo json_encode(['success' => false, 'error' => $e->getMessage()]);
    exit;
}
