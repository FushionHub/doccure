<?php
require_once __DIR__ . '/../config.php';
http_response_code(401);
$page_title = "401 - Unauthorized";
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1.0">
    <title><?= esc($page_title) ?> - <?= SITE_NAME ?></title>
    <link rel="icon" href="<?= asset('assets/img/favicon.png') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/plugins/fontawesome/css/all.min.css') ?>">
    <style>
        body { background: linear-gradient(135deg, #4facfe 0%, #00f2fe 100%); min-height: 100vh; display: flex; align-items: center; }
        .error-box { background: white; border-radius: 10px; padding: 50px; text-align: center; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
        .error-code { font-size: 120px; font-weight: bold; color: #4facfe; margin: 0; }
        .error-title { font-size: 32px; margin: 20px 0; color: #333; }
        .error-message { font-size: 18px; color: #666; margin-bottom: 30px; }
        .btn-home { background: #4facfe; color: white; padding: 12px 30px; border-radius: 5px; text-decoration: none; display: inline-block; margin: 5px; }
        .btn-home:hover { background: #00f2fe; color: white; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="error-box">
                    <i class="fas fa-user-lock" style="font-size: 80px; color: #4facfe; margin-bottom: 20px;"></i>
                    <h1 class="error-code">401</h1>
                    <h2 class="error-title">Unauthorized Access</h2>
                    <p class="error-message">
                        You need to be logged in to access this page.
                    </p>
                    <a href="<?= APP_URL ?>/login.php" class="btn-home">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                    <a href="<?= APP_URL ?>/register.php" class="btn-home">
                        <i class="fas fa-user-plus"></i> Register
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
