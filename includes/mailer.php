<?php
// includes/mailer.php

/**
 * Send an HTML email using PHP mail().
 * This is a simple helper. For production use, prefer a library like PHPMailer and SMTP.
 *
 * @param string $to
 * @param string $subject
 * @param string $htmlBody
 * @param string $fromName
 * @param string $fromEmail
 * @return bool
 */
function sendHtmlEmail(string $to, string $subject, string $htmlBody, string $fromName = 'Doccure', string $fromEmail = 'no-reply@localhost'): bool
{
    $headers = [];
    $headers[] = 'MIME-Version: 1.0';
    $headers[] = 'Content-type: text/html; charset=utf-8';
    $headers[] = 'From: ' . sprintf('%s <%s>', $fromName, $fromEmail);
    $headers[] = 'Reply-To: ' . $fromEmail;

    // Use mail() — note: on XAMPP you may need to configure sendmail or use an external SMTP relay
    return mail($to, $subject, $htmlBody, implode("\r\n", $headers));
}

?>