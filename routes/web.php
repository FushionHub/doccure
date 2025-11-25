<?php

use App\Controllers\HomeController;

$router->get('/', [HomeController::class, 'index']);
$router->get('/home', [HomeController::class, 'index']);
$router->get('/index.php', [HomeController::class, 'index']);

use App\Controllers\DigitalDoctorController;
$router->get('/digital-doctor', [DigitalDoctorController::class, 'index']);
$router->post('/digital-doctor/analyze', [DigitalDoctorController::class, 'analyze']);
$router->post('/digital-doctor/chat', [DigitalDoctorController::class, 'chat']);

