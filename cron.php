<?php
// Cron Job Runner
// Add this to your server's crontab: * * * * * php /path/to/doccure/cron.php

require_once __DIR__ . '/vendor/autoload.php';

use Dotenv\Dotenv;
use App\Services\CronService;

// Load environment
$dotenv = Dotenv::createImmutable(__DIR__);
$dotenv->load();

// Initialize Eloquent
\App\Core\Eloquent::init();

// Run cron jobs
$cronService = new CronService();
$cronService->runScheduledJobs();

echo "Cron jobs executed at " . date('Y-m-d H:i:s') . "\n";
