<?php
// Front controller for refactor scaffold
require_once __DIR__ . '/../src/Bootstrap.php';

use App\Router;

$router = new Router();

// Basic routes (can be extended)
$router->get('/login', function () {
    include __DIR__ . '/../login.php';
});

$router->post('/login', function () {
    include __DIR__ . '/../login.php';
});

// Dispatch - this will fallback to including php files at project root
$router->dispatch();

?>