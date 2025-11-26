<?php
// Admin - Send Email/Broadcast
require_once __DIR__ . '/../config.php';
require_admin();

$success = '';
$error = '';

// Handle email sending
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['send_email'])) {
    $recipient_type = sanitize_input($_POST['recipient_type'] ?? '');
    $subject = sanitize_input($_POST['subject'] ?? '');
    $message = $_POST['message'] ?? ''; // Allow HTML
    $template_id = isset($_POST['template_id']) ? (int)$_POST['template_id'] : null;
    
    if (empty($subject) || empty($message)) {
        $error = 'Subject and message are required';
    } else {
        // Get recipients based on type
        $recipients = [];
        
        switch ($recipient_type) {
            case 'all':
                $sql = "SELECT id, email, first_name, last_name FROM users WHERE email IS NOT NULL";
                break;
            case 'doctors':
                $sql = "SELECT id, email, first_name, last_name FROM users WHERE role = 'doctor' AND email IS NOT NULL";
                break;
            case 'patients':
                $sql = "SELECT id, email, first_name, last_name FROM users WHERE role = 'patient' AND email IS NOT NULL";
                break;
            case 'hospitals':
                $sql = "SELECT id, email, first_name, last_name FROM users WHERE role = 'hospital' AND email IS NOT NULL";
                break;
            case 'pharmacy':
                $sql = "SELECT id, email, first_name, last_name FROM users WHERE role = 'pharmacy' AND email IS NOT NULL";
                break;
            case 'specific':
                $specific_emails = sanitize_input($_POST['specific_emails'] ?? '');
                $emails = array_filter(array_map('trim', explode(',', $specific_emails)));
                foreach ($emails as $email) {
                    if (validate_email($email)) {
                        $recipients[] = ['email' => $email, 'name' => ''];
                    }
                }
                break;
        }
        
        if ($recipient_type !== 'specific') {
            $result = db_query($sql);
            if ($result) {
                while ($row = $result->fetch_assoc()) {
                    $recipients[] = [
                        'email' => $row['email'],
                        'name' => $row['first_name'] . ' ' . $row['last_name']
                    ];
                }
            }
        }
        
        // Queue emails
        $queued = 0;
        foreach ($recipients as $recipient) {
            $personalized_message = str_replace('{{name}}', $recipient['name'], $message);
            
            $sql = "INSERT INTO email_queue (recipient_email, recipient_name, subject, body, template_id, status) 
                    VALUES (?, ?, ?, ?, ?, 'pending')";
            if (db_insert($sql, [
                $recipient['email'],
                $recipient['name'],
                $subject,
                $personalized_message,
                $template_id
            ], 'sssii')) {
                $queued++;
            }
        }
        
        // Save broadcast record
        $broadcast_sql = "INSERT INTO broadcast_messages (sender_id, recipient_type, message_type, subject, message, status, recipients_count) 
                         VALUES (?, ?, 'email', ?, ?, 'sent', ?)";
        db_insert($broadcast_sql, [
            $_SESSION['user_id'],
            $recipient_type,
            $subject,
            $message,
            $queued
        ], 'isssi');
        
        // Log activity
        $log_sql = "INSERT INTO activity_log (user_id, action, entity_type, ip_address) 
                   VALUES (?, 'broadcast_email', 'email', ?)";
        db_insert($log_sql, [$_SESSION['user_id'], $_SERVER['REMOTE_ADDR'] ?? 'unknown'], 'is');
        
        $success = "Email queued for $queued recipients. They will be sent shortly.";
    }
}

// Get email templates
$templates = [];
$template_sql = "SELECT * FROM email_templates WHERE is_active = 1 ORDER BY template_name";
$template_result = db_query($template_sql);
if ($template_result) {
    while ($row = $template_result->fetch_assoc()) {
        $templates[] = $row;
    }
}

// Get recent broadcasts
$broadcasts = [];
$broadcast_sql = "SELECT b.*, u.first_name, u.last_name 
                  FROM broadcast_messages b
                  JOIN users u ON b.sender_id = u.id
                  WHERE b.message_type = 'email'
                  ORDER BY b.created_at DESC
                  LIMIT 10";
$broadcast_result = db_query($broadcast_sql);
if ($broadcast_result) {
    while ($row = $broadcast_result->fetch_assoc()) {
        $broadcasts[] = $row;
    }
}

$page_title = "Send Email";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0, user-scalable=0">
    <title><?= esc($page_title) ?> - <?= SITE_NAME ?></title>
    
    <link rel="shortcut icon" type="image/x-icon" href="<?= APP_URL ?>/admin/assets/img/favicon.png">
    <link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/bootstrap.min.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/font-awesome.min.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/feathericon.min.css">
    <link rel="stylesheet" href="<?= APP_URL ?>/admin/assets/css/style.css">
</head>
<body>

<div class="main-wrapper">
    <?php include __DIR__ . '/includes/header.php'; ?>
    <?php include __DIR__ . '/includes/sidebar.php'; ?>
    
    <div class="page-wrapper">
        <div class="content container-fluid">
        
            <!-- Page Header -->
            <div class="page-header">
                <div class="row">
                    <div class="col-sm-12">
                        <h3 class="page-title">Send Email / Broadcast</h3>
                        <ul class="breadcrumb">
                            <li class="breadcrumb-item"><a href="<?= APP_URL ?>/admin/dashboard.php">Dashboard</a></li>
                            <li class="breadcrumb-item active">Send Email</li>
                        </ul>
                    </div>
                </div>
            </div>
            <!-- /Page Header -->
            
            <?php if ($success): ?>
            <div class="alert alert-success alert-dismissible fade show">
                <?= esc($success) ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
            <?php endif; ?>
            
            <?php if ($error): ?>
            <div class="alert alert-danger alert-dismissible fade show">
                <?= esc($error) ?>
                <button type="button" class="close" data-dismiss="alert">&times;</button>
            </div>
            <?php endif; ?>
            
            <div class="row">
                <div class="col-md-8">
                    <!-- Email Form -->
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Compose Email</h4>
                        </div>
                        <div class="card-body">
                            <form method="POST" action="">
                                <div class="form-group">
                                    <label>Recipients</label>
                                    <select name="recipient_type" id="recipient_type" class="form-control" required>
                                        <option value="">Select Recipients</option>
                                        <option value="all">All Users</option>
                                        <option value="doctors">All Doctors</option>
                                        <option value="patients">All Patients</option>
                                        <option value="hospitals">All Hospitals</option>
                                        <option value="pharmacy">All Pharmacies</option>
                                        <option value="specific">Specific Emails</option>
                                    </select>
                                </div>
                                
                                <div class="form-group" id="specific_emails_group" style="display:none;">
                                    <label>Email Addresses (comma separated)</label>
                                    <textarea name="specific_emails" class="form-control" rows="3" placeholder="email1@example.com, email2@example.com"></textarea>
                                </div>
                                
                                <div class="form-group">
                                    <label>Email Template (Optional)</label>
                                    <select name="template_id" id="template_id" class="form-control">
                                        <option value="">No Template</option>
                                        <?php foreach ($templates as $template): ?>
                                        <option value="<?= $template['id'] ?>" 
                                                data-subject="<?= esc($template['subject']) ?>"
                                                data-body="<?= esc($template['body']) ?>">
                                            <?= esc($template['template_name']) ?>
                                        </option>
                                        <?php endforeach; ?>
                                    </select>
                                </div>
                                
                                <div class="form-group">
                                    <label>Subject *</label>
                                    <input type="text" name="subject" id="subject" class="form-control" required>
                                </div>
                                
                                <div class="form-group">
                                    <label>Message *</label>
                                    <textarea name="message" id="message" class="form-control" rows="10" required></textarea>
                                    <small class="form-text text-muted">
                                        Available variables: {{name}}, {{email}}
                                    </small>
                                </div>
                                
                                <div class="form-group">
                                    <button type="submit" name="send_email" class="btn btn-primary">
                                        <i class="fa fa-paper-plane"></i> Send Email
                                    </button>
                                    <button type="reset" class="btn btn-secondary">Reset</button>
                                </div>
                            </form>
                        </div>
                    </div>
                    <!-- /Email Form -->
                </div>
                
                <div class="col-md-4">
                    <!-- Recent Broadcasts -->
                    <div class="card">
                        <div class="card-header">
                            <h4 class="card-title">Recent Broadcasts</h4>
                        </div>
                        <div class="card-body">
                            <div class="activity-feed">
                                <?php foreach ($broadcasts as $broadcast): ?>
                                <div class="feed-item">
                                    <div class="feed-date"><?= date('M d, Y', strtotime($broadcast['created_at'])) ?></div>
                                    <span class="feed-text">
                                        <strong><?= esc($broadcast['subject']) ?></strong><br>
                                        <small>To: <?= ucfirst($broadcast['recipient_type']) ?> (<?= $broadcast['recipients_count'] ?> recipients)</small><br>
                                        <small class="text-muted">By: <?= esc($broadcast['first_name'] . ' ' . $broadcast['last_name']) ?></small>
                                    </span>
                                </div>
                                <?php endforeach; ?>
                            </div>
                        </div>
                    </div>
                    <!-- /Recent Broadcasts -->
                </div>
            </div>
            
        </div>            
    </div>
</div>

<script src="<?= APP_URL ?>/admin/assets/js/jquery-3.2.1.min.js"></script>
<script src="<?= APP_URL ?>/admin/assets/js/popper.min.js"></script>
<script src="<?= APP_URL ?>/admin/assets/js/bootstrap.min.js"></script>
<script src="<?= APP_URL ?>/admin/assets/plugins/slimscroll/jquery.slimscroll.min.js"></script>
<script src="<?= APP_URL ?>/admin/assets/js/script.js"></script>

<script>
$(document).ready(function() {
    // Show/hide specific emails field
    $('#recipient_type').change(function() {
        if ($(this).val() === 'specific') {
            $('#specific_emails_group').show();
        } else {
            $('#specific_emails_group').hide();
        }
    });
    
    // Load template
    $('#template_id').change(function() {
        var selected = $(this).find(':selected');
        if (selected.val()) {
            $('#subject').val(selected.data('subject'));
            $('#message').val(selected.data('body'));
        }
    });
});
</script>

</body>
</html>
