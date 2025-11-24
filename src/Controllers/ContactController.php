<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Core\Database;
use App\Services\AIService;

class ContactController extends Controller
{
    private $db;
    private $aiService;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
        $this->aiService = new AIService();
    }

    public function index()
    {
        $this->render('contact/index');
    }

    public function submit()
    {
        $name = $_POST['name'] ?? '';
        $email = $_POST['email'] ?? '';
        $phone = $_POST['phone'] ?? '';
        $subject = $_POST['subject'] ?? '';
        $message = $_POST['message'] ?? '';

        if (!$name || !$email || !$message) {
            $this->json(['error' => 'Required fields missing']);
            return;
        }

        // Get AI response
        $aiResponse = $this->aiService->chatWithDoctor($message);

        // Save to database
        $stmt = $this->db->prepare("INSERT INTO contact_messages (name, email, phone, subject, message, ai_response, created_at) VALUES (:name, :email, :phone, :subj, :msg, :ai, NOW())");
        $stmt->execute([
            'name' => $name,
            'email' => $email,
            'phone' => $phone,
            'subj' => $subject,
            'msg' => $message,
            'ai' => $aiResponse
        ]);

        // Send email (mock)
        $this->sendEmail($email, $subject, $message, $aiResponse);

        $this->json(['status' => 'success', 'ai_response' => $aiResponse]);
    }

    private function sendEmail($to, $subject, $message, $aiResponse)
    {
        // Mock email sending
        // In production: use PHPMailer or similar
        $headers = "From: support@doccure.com\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        
        $body = "
            <h2>Thank you for contacting Doccure</h2>
            <p><strong>Your Message:</strong> $message</p>
            <p><strong>AI Response:</strong> $aiResponse</p>
            <p>A human representative will follow up if needed.</p>
        ";

        // mail($to, "Re: $subject", $body, $headers);
        
        // Log email sent
        error_log("Email sent to $to: $subject");
    }
}
