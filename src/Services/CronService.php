<?php

namespace App\Services;

use App\Core\Database;

class CronService
{
    private $db;

    public function __construct()
    {
        $this->db = Database::getInstance()->getConnection();
    }

    public function runScheduledJobs()
    {
        $stmt = $this->db->query("SELECT * FROM cron_jobs WHERE status = 'active' AND (next_run IS NULL OR next_run <= NOW())");
        $jobs = $stmt->fetchAll();

        foreach ($jobs as $job) {
            $this->executeJob($job);
        }
    }

    private function executeJob($job)
    {
        try {
            switch ($job['job_type']) {
                case 'subscription_renewal':
                    $this->renewSubscriptions();
                    break;
                case 'notification_cleanup':
                    $this->cleanupNotifications();
                    break;
                case 'backup':
                    $this->performBackup();
                    break;
                case 'analytics':
                    $this->generateAnalytics();
                    break;
                case 'daily_emails':
                    $this->sendDailyEmails();
                    break;
                case 'auto_blog':
                    $this->autoPublishBlogs();
                    break;
            }

            // Update job status
            $nextRun = $this->calculateNextRun($job['schedule']);
            $stmt = $this->db->prepare("UPDATE cron_jobs SET last_run = NOW(), next_run = :next, status = 'active' WHERE id = :id");
            $stmt->execute(['next' => $nextRun, 'id' => $job['id']]);

        } catch (\Exception $e) {
            $stmt = $this->db->prepare("UPDATE cron_jobs SET status = 'failed' WHERE id = :id");
            $stmt->execute(['id' => $job['id']]);
            error_log("Cron job {$job['job_name']} failed: " . $e->getMessage());
        }
    }

    private function renewSubscriptions()
    {
        // Auto-renew expired subscriptions
        $stmt = $this->db->query("
            SELECT * FROM user_subscriptions 
            WHERE status = 'active' AND auto_renew = 1 AND expires_at <= NOW()
        ");
        $subscriptions = $stmt->fetchAll();

        foreach ($subscriptions as $sub) {
            $newExpiry = $sub['billing_cycle'] === 'yearly' 
                ? date('Y-m-d H:i:s', strtotime('+1 year'))
                : date('Y-m-d H:i:s', strtotime('+1 month'));

            $stmt = $this->db->prepare("UPDATE user_subscriptions SET expires_at = :exp WHERE id = :id");
            $stmt->execute(['exp' => $newExpiry, 'id' => $sub['id']]);
        }
    }

    private function cleanupNotifications()
    {
        // Delete read notifications older than 30 days
        $stmt = $this->db->query("DELETE FROM call_notifications WHERE is_read = 1 AND created_at < DATE_SUB(NOW(), INTERVAL 30 DAY)");
    }

    private function performBackup()
    {
        // Mock backup logic
        error_log("Database backup performed at " . date('Y-m-d H:i:s'));
    }

    private function generateAnalytics()
    {
        // Mock analytics generation
        error_log("Analytics generated at " . date('Y-m-d H:i:s'));
    }

    private function sendDailyEmails()
    {
        $emailService = new \App\Services\EmailService();
        
        // Get all patients
        $stmt = $this->db->query("SELECT id FROM users WHERE role = 'patient'");
        $patients = $stmt->fetchAll();

        foreach ($patients as $patient) {
            $emailService->sendDailySummary($patient['id']);
        }

        // Send queued emails
        $emailService->sendQueuedEmails();
    }

    private function autoPublishBlogs()
    {
        $blogController = new \App\Controllers\AIBlogController();
        $blogController->autoPublish();
    }

    private function calculateNextRun($schedule)
    {
        // Parse cron schedule (simplified)
        // Format: "hourly", "daily", "weekly", "monthly"
        switch ($schedule) {
            case 'hourly':
                return date('Y-m-d H:i:s', strtotime('+1 hour'));
            case 'daily':
                return date('Y-m-d H:i:s', strtotime('+1 day'));
            case 'weekly':
                return date('Y-m-d H:i:s', strtotime('+1 week'));
            case 'monthly':
                return date('Y-m-d H:i:s', strtotime('+1 month'));
            default:
                return date('Y-m-d H:i:s', strtotime('+1 hour'));
        }
    }
}
