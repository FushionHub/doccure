<?php

require_once __DIR__ . '/../vendor/autoload.php';

use Dotenv\Dotenv;
use App\Core\Router;

// Load environment variables
$dotenv = Dotenv::createImmutable(__DIR__ . '/../');
$dotenv->load();

// Initialize Router
$router = new Router();

// Initialize Eloquent ORM
\App\Core\Eloquent::init();

// Run Database Migrations (Dev Mode)
\App\Core\DatabaseSetup::run();


// Load Routes
require_once __DIR__ . '/../routes/web.php';

// Resolve Route