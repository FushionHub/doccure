<?php
/**
 * Automated Task Runner - Cron Job
 * Run this file every minute: * * * * * php /path/to/cron/run-tasks.php
 */

require_once __DIR__ . '/../config.php';

// Log start
error_log("Cron: Automated tasks started at " . date('Y-m-d H:i:s'));

// Get all active automated tasks
$sql = "SELECT * FROM automated_tasks WHERE is_active = 1";
$result = db_query($sql);

if (!$result) {
    error_log("Cron: Failed to fetch automated tasks");
    exit;
}

while ($task = $result->fetch_assoc()) {
    $task_id = $task['id'];
    $task_type = $task['task_type'];
    $schedule = $task['schedule_type'];
    $last_run = $task['last_run'];
    
    // Check if task should run
    $should_run = false;
    $current_time = time();
    
    switch ($schedule) {
        case 'hourly':
            $should_run = empty($last_run) || (strtotime($last_run) + 3600 < $current_time);
            break;
        case 'daily':
            $should_run = empty($last_run) || (strtotime($last_run) + 86400 < $current_time);
            break;
        case 'weekly':
            $should_run = empty($last_run) || (strtotime($last_run) + 604800 < $current_time);
            break;
        case 'monthly':
            $should_run = empty($last_run) || (strtotime($last_run) + 2592000 < $current_time);
            break;
    }
    
    if (!$should_run) {
        continue;
    }
    
    // Execute task
    error_log("Cron: Running task #{$task_id}: {$task_type}");
    
    try {
        switch ($task_type) {
            case 'send_appointment_reminders':
                sendAppointmentReminders();
                break;
                
            case 'send_pregnancy_tips':
                sendPregnancyTips();
                break;
                
            case 'ai_blog_publish':
                publishAIBlog();
                break;
                
            case 'database_backup':
                performDatabaseBackup();
                break;
                
            case 'cleanup_old_data':
                cleanupOldData();
                break;
                
            case 'send_health_reminders':
                sendHealthReminders();
                break;
        }
        
        // Update last run time
        $update_sql = "UPDATE automated_tasks SET last_run = NOW(), run_count = run_count + 1 WHERE id = ?";
        db_query($update_sql, [$task_id], 'i');
        
        error_log("Cron: Task #{$task_id} completed successfully");
        
    } catch (Exception $e) {
        error_log("Cron: Task #{$task_id} failed: " . $e->getMessage());
    }
}

error_log("Cron: Automated tasks completed at " . date('Y-m-d H:i:s'));

// ========== TASK FUNCTIONS ==========

/**
 * Send appointment reminders
 */
function sendAppointmentReminders() {
    // Get appointments for tomorrow
    $sql = "SELECT a.*, p.email as patient_email, p.first_name as patient_name,
            d.first_name as doctor_name, d.last_name as doctor_lastname
            FROM appointments a
            JOIN users p ON a.patient_id = p.id
            JOIN users d ON a.doctor_id = d.id
            WHERE DATE(a.scheduled_at) = DATE_ADD(CURDATE(), INTERVAL 1 DAY)
            AND a.status = 'confirmed'
            AND a.reminder_sent = 0";
    
    $result = db_query($sql);
    $count = 0;
    
    while ($appointment = $result->fetch_assoc()) {
        $to = $appointment['patient_email'];
        $subject = "Appointment Reminder - Tomorrow";
        $message = "Dear {$appointment['patient_name']},\n\n";
        $message .= "This is a reminder about your appointment tomorrow with Dr. {$appointment['doctor_name']} {$appointment['doctor_lastname']}.\n\n";
        $message .= "Date & Time: " . date('F j, Y g:i A', strtotime($appointment['scheduled_at'])) . "\n\n";
        $message .= "Please arrive 10 minutes early.\n\n";
        $message .= "Best regards,\nDoccure Team";
        
        // Queue email
        $queue_sql = "INSERT INTO email_queue (recipient_email, subject, body, status, created_at) 
                     VALUES (?, ?, ?, 'pending', NOW())";
        db_insert($queue_sql, [$to, $subject, $message], 'sss');
        
        // Mark reminder as sent
        $update_sql = "UPDATE appointments SET reminder_sent = 1 WHERE id = ?";
        db_query($update_sql, [$appointment['id']], 'i');
        
        $count++;
    }
    
    error_log("Cron: Sent {$count} appointment reminders");
}

/**
 * Send weekly pregnancy tips
 */
function sendPregnancyTips() {
    // Get pregnant patients
    $sql = "SELECT u.email, u.first_name, p.pregnancy_week
            FROM users u
            JOIN pregnancy_tracking p ON u.id = p.patient_id
            WHERE p.is_active = 1";
    
    $result = db_query($sql);
    $count = 0;
    
    $aiService = new App\Services\AIService();
    
    while ($patient = $result->fetch_assoc()) {
        $week = $patient['pregnancy_week'];
        $tip = $aiService->pregnancyAssistant("week {$week} tips", $week);
        
        $to = $patient['email'];
        $subject = "Your Week {$week} Pregnancy Tips";
        $message = "Dear {$patient['first_name']},\n\n";
        $message .= "You are now in week {$week} of your pregnancy!\n\n";
        $message .= $tip . "\n\n";
        $message .= "Best regards,\nDoccure Pregnancy Care Team";
        
        // Queue email
        $queue_sql = "INSERT INTO email_queue (recipient_email, subject, body, status, created_at) 
                     VALUES (?, ?, ?, 'pending', NOW())";
        db_insert($queue_sql, [$to, $subject, $message], 'sss');
        
        $count++;
    }
    
    error_log("Cron: Sent {$count} pregnancy tips");
}

/**
 * AI Blog Auto-Publishing
 */
function publishAIBlog() {
    $aiService = new App\Services\AIService();
    
    // Topics for health blog
    $topics = [
        'Benefits of Regular Health Checkups',
        'Managing Stress for Better Health',
        'Nutrition Tips for a Healthy Lifestyle',
        'Exercise and Mental Health',
        'Sleep Hygiene: Tips for Better Rest',
        'Understanding Common Medical Symptoms',
        'Preventive Care: What You Need to Know',
        'Healthy Aging: Tips for Seniors'
    ];
    
    $topic = $topics[array_rand($topics)];
    
    // Generate blog content using AI
    $title = $topic;
    $slug = strtolower(str_replace(' ', '-', $topic));
    
    // Simulated AI-generated content
    $content = "<h2>{$title}</h2>\n\n";
    $content .= "<p>In today's fast-paced world, maintaining good health is more important than ever. ";
    $content .= "This comprehensive guide will help you understand the importance of {$topic}.</p>\n\n";
    $content .= "<h3>Key Points</h3>\n";
    $content .= "<ul>\n";
    $content .= "<li>Understanding the basics</li>\n";
    $content .= "<li>Practical tips for implementation</li>\n";
    $content .= "<li>Long-term benefits</li>\n";
    $content .= "<li>Common misconceptions</li>\n";
    $content .= "</ul>\n\n";
    $content .= "<p>Remember to consult with healthcare professionals for personalized advice.</p>";
    
    // Check if blog already exists
    $check_sql = "SELECT id FROM cms_pages WHERE slug = ?";
    $check_result = db_query($check_sql, [$slug], 's');
    
    if ($check_result && $check_result->num_rows === 0) {
        // Create new blog post
        $sql = "INSERT INTO cms_pages (title, slug, content, meta_title, meta_description, is_published, created_at) 
                VALUES (?, ?, ?, ?, ?, 1, NOW())";
        db_insert($sql, [
            $title,
            $slug,
            $content,
            $title . ' | Doccure Health Blog',
            'Learn about ' . strtolower($topic) . ' and improve your health with expert advice from Doccure.'
        ], 'sssss');
        
        error_log("Cron: Published AI blog: {$title}");
    } else {
        error_log("Cron: Blog already exists: {$title}");
    }
}

/**
 * Database backup
 */
function performDatabaseBackup() {
    $backup_dir = __DIR__ . '/../backups/';
    if (!is_dir($backup_dir)) {
        mkdir($backup_dir, 0755, true);
    }
    
    $filename = 'backup_' . date('Y-m-d_H-i-s') . '.sql';
    $filepath = $backup_dir . $filename;
    
    // Execute mysqldump
    $command = sprintf(
        'mysqldump -u%s -p%s %s > %s',
        DB_USER,
        DB_PASS,
        DB_NAME,
        $filepath
    );
    
    exec($command, $output, $return_var);
    
    if ($return_var === 0) {
        error_log("Cron: Database backup created: {$filename}");
        
        // Delete backups older than 30 days
        $files = glob($backup_dir . 'backup_*.sql');
        foreach ($files as $file) {
            if (filemtime($file) < time() - (30 * 86400)) {
                unlink($file);
            }
        }
    } else {
        error_log("Cron: Database backup failed");
    }
}

/**
 * Cleanup old data
 */
function cleanupOldData() {
    // Delete old activity logs (older than 90 days)
    $sql = "DELETE FROM activity_log WHERE created_at < DATE_SUB(NOW(), INTERVAL 90 DAY)";
    db_query($sql);
    
    // Delete old email queue (older than 30 days)
    $sql = "DELETE FROM email_queue WHERE created_at < DATE_SUB(NOW(), INTERVAL 30 DAY) AND status = 'sent'";
    db_query($sql);
    
    // Delete expired sessions
    $sql = "DELETE FROM sessions WHERE expires_at < NOW()";
    db_query($sql);
    
    error_log("Cron: Old data cleaned up");
}

/**
 * Send health reminders
 */
function sendHealthReminders() {
    // Get patients with upcoming health checkups
    $sql = "SELECT u.email, u.first_name, r.title, r.due_date
            FROM users u
            JOIN ai_recommendations r ON u.id = r.user_id
            WHERE r.status = 'pending'
            AND r.due_date = DATE_ADD(CURDATE(), INTERVAL 7 DAY)
            AND u.role = 'patient'";
    
    $result = db_query($sql);
    $count = 0;
    
    while ($reminder = $result->fetch_assoc()) {
        $to = $reminder['email'];
        $subject = "Health Reminder: " . $reminder['title'];
        $message = "Dear {$reminder['first_name']},\n\n";
        $message .= "This is a reminder about: {$reminder['title']}\n";
        $message .= "Due Date: " . date('F j, Y', strtotime($reminder['due_date'])) . "\n\n";
        $message .= "Please schedule an appointment if you haven't already.\n\n";
        $message .= "Best regards,\nDoccure Health Team";
        
        // Queue email
        $queue_sql = "INSERT INTO email_queue (recipient_email, subject, body, status, created_at) 
                     VALUES (?, ?, ?, 'pending', NOW())";
        db_insert($queue_sql, [$to, $subject, $message], 'sss');
        
        $count++;
    }
    
    error_log("Cron: Sent {$count} health reminders");
}
