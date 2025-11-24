<?php

namespace App\Services;

use App\Core\Database;

class EmailService
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function sendDailySummary($userId)
    {
        // Get patient timeline for today
        $stmt = $this->db->prepare("
            SELECT * FROM patient_timeline 
            WHERE patient_id = :uid AND DATE(created_at) = CURDATE()
        ");
        $stmt->execute(['uid' => $userId]);
        $events = $stmt->fetchAll();

        if (empty($events)) {
            return; // No events today
        }

        // Get user info
        $stmt = $this->db->prepare("SELECT email, first_name FROM users WHERE id = :uid");
        $stmt->execute(['uid' => $userId]);
        $user = $stmt->fetch();

        // Build email content
        $subject = "Your Daily Health Summary - " . date('F j, Y');
        $body = $this->buildDailySummaryEmail($user['first_name'], $events);

        // Queue email
        $this->queueEmail($userId, $subject, $body, 'daily_summary');
    }

    public function queueEmail($userId, $subject, $body, $type = 'general')
    {
        $stmt = $this->db->prepare("
            INSERT INTO email_notifications (user_id, subject, body, notification_type, scheduled_at) 
            VALUES (:uid, :subj, :body, :type, NOW())
        ");
        $stmt->execute([
            'uid' => $userId,
            'subj' => $subject,
            'body' => $body,
            'type' => $type
        ]);
    }

    public function sendQueuedEmails()
    {
        $stmt = $this->db->query("
            SELECT * FROM email_notifications 
            WHERE status = 'pending' AND scheduled_at <= NOW() 
            LIMIT 50
        ");
        $emails = $stmt->fetchAll();

        foreach ($emails as $email) {
            $this->sendEmail($email);
        }
    }

    private function sendEmail($email)
    {
        // Get user email
        $stmt = $this->db->prepare("SELECT email FROM users WHERE id = :uid");
        $stmt->execute(['uid' => $email['user_id']]);
        $user = $stmt->fetch();

        if (!$user) {
            $this->markEmailFailed($email['id']);
            return;
        }

        // Send email (using PHP mail or SMTP)
        $headers = "From: Doccure Health <noreply@doccure.com>\r\n";
        $headers .= "Content-Type: text/html; charset=UTF-8\r\n";
        $headers .= "X-Mailer: PHP/" . phpversion();

        $success = mail($user['email'], $email['subject'], $email['body'], $headers);

        if ($success) {
            $this->markEmailSent($email['id']);
        } else {
            $this->markEmailFailed($email['id']);
        }
    }

    private function markEmailSent($emailId)
    {
        $stmt = $this->db->prepare("UPDATE email_notifications SET status = 'sent', sent_at = NOW() WHERE id = :id");
        $stmt->execute(['id' => $emailId]);
    }

    private function markEmailFailed($emailId)
    {
        $stmt = $this->db->prepare("UPDATE email_notifications SET status = 'failed' WHERE id = :id");
        $stmt->execute(['id' => $emailId]);
    }

    private function buildDailySummaryEmail($name, $events)
    {
        $html = "
        <html>
        <head>
            <style>
                body { font-family: Arial, sans-serif; }
                .header { background: #09e5ab; color: white; padding: 20px; }
                .event { border-left: 3px solid #09e5ab; padding: 10px; margin: 10px 0; }
                .footer { background: #f5f5f5; padding: 15px; text-align: center; }
            </style>
        </head>
        <body>
            <div class='header'>
                <h2>Hello $name,</h2>
                <p>Here's your daily health summary for " . date('F j, Y') . "</p>
            </div>
            <div style='padding: 20px;'>
                <h3>Today's Activity</h3>";
        
        foreach ($events as $event) {
            $html .= "
                <div class='event'>
                    <strong>{$event['title']}</strong><br>
                    <small>" . date('g:i A', strtotime($event['created_at'])) . "</small><br>
                    <p>{$event['description']}</p>
                </div>";
        }

        $html .= "
            </div>
            <div class='footer'>
                <p>Stay healthy! - Doccure Team</p>
                <p><a href='https://doccure.com/timeline'>View Full Timeline</a></p>
            </div>
        </body>
        </html>";

        return $html;
    }
}
