<?php
/**
 * Email Queue Processor - Cron Job
 * Run this file every minute: * * * * * php /path/to/cron/process-emails.php
 */

require_once __DIR__ . '/../config.php';

// Log start
error_log("Cron: Email processor started at " . date('Y-m-d H:i:s'));

// Get pending emails from queue (limit 50 per run to avoid overload)
$sql = "SELECT * FROM email_queue WHERE status = 'pending' ORDER BY created_at ASC LIMIT 50";
$result = db_query($sql);

if (!$result) {
    error_log("Cron: Failed to fetch email queue");
    exit;
}

$sent_count = 0;
$failed_count = 0;

while ($email = $result->fetch_assoc()) {
    $email_id = $email['id'];
    $to = $email['recipient_email'];
    $subject = $email['subject'];
    $body = $email['body'];
    
    // Update status to 'sending'
    $update_sql = "UPDATE email_queue SET status = 'sending' WHERE id = ?";
    db_query($update_sql, [$email_id], 'i');
    
    try {
        // Send email
        $success = sendEmail($to, $subject, $body);
        
        if ($success) {
            // Mark as sent
            $update_sql = "UPDATE email_queue SET status = 'sent', sent_at = NOW() WHERE id = ?";
            db_query($update_sql, [$email_id], 'i');
            $sent_count++;
            
            error_log("Cron: Email sent to {$to}");
        } else {
            // Mark as failed
            $update_sql = "UPDATE email_queue SET status = 'failed', error_message = 'Failed to send' WHERE id = ?";
            db_query($update_sql, [$email_id], 'i');
            $failed_count++;
            
            error_log("Cron: Email failed to {$to}");
        }
        
    } catch (Exception $e) {
        // Mark as failed with error message
        $error_message = $e->getMessage();
        $update_sql = "UPDATE email_queue SET status = 'failed', error_message = ? WHERE id = ?";
        db_query($update_sql, [$error_message, $email_id], 'si');
        $failed_count++;
        
        error_log("Cron: Email error to {$to}: {$error_message}");
    }
    
    // Small delay to avoid overwhelming mail server
    usleep(100000); // 0.1 second
}

error_log("Cron: Email processor completed. Sent: {$sent_count}, Failed: {$failed_count}");

/**
 * Send email function
 */
function sendEmail($to, $subject, $body) {
    // Email headers
    $headers = [];
    $headers[] = 'From: ' . SITE_NAME . ' <noreply@doccure.com>';
    $headers[] = 'Reply-To: support@doccure.com';
    $headers[] = 'X-Mailer: PHP/' . phpversion();
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-Type: text/html; charset=UTF-8';
    
    // Convert plain text to HTML if needed
    if (strip_tags($body) === $body) {
        $body = nl2br($body);
        $body = "<html><body style='font-family: Arial, sans-serif;'>{$body}</body></html>";
    }
    
    // Send email using PHP mail() function
    // In production, use SMTP or email service like SendGrid, Mailgun, etc.
    $success = mail($to, $subject, $body, implode("\r\n", $headers));
    
    return $success;
}

/**
 * Alternative: Send via SMTP (uncomment and configure for production)
 */
/*
function sendEmailSMTP($to, $subject, $body) {
    require_once __DIR__ . '/../vendor/phpmailer/phpmailer/src/PHPMailer.php';
    require_once __DIR__ . '/../vendor/phpmailer/phpmailer/src/SMTP.php';
    require_once __DIR__ . '/../vendor/phpmailer/phpmailer/src/Exception.php';
    
    $mail = new PHPMailer\PHPMailer\PHPMailer(true);
    
    try {
        // Server settings
        $mail->isSMTP();
        $mail->Host       = $_ENV['SMTP_HOST'];
        $mail->SMTPAuth   = true;
        $mail->Username   = $_ENV['SMTP_USERNAME'];
        $mail->Password   = $_ENV['SMTP_PASSWORD'];
        $mail->SMTPSecure = PHPMailer\PHPMailer\PHPMailer::ENCRYPTION_STARTTLS;
        $mail->Port       = $_ENV['SMTP_PORT'];
        
        // Recipients
        $mail->setFrom('noreply@doccure.com', SITE_NAME);
        $mail->addAddress($to);
        
        // Content
        $mail->isHTML(true);
        $mail->Subject = $subject;
        $mail->Body    = $body;
        $mail->AltBody = strip_tags($body);
        
        $mail->send();
        return true;
    } catch (Exception $e) {
        error_log("SMTP Error: {$mail->ErrorInfo}");
        return false;
    }
}
*/
