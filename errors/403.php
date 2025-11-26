<?php
require_once __DIR__ . '/../config.php';
http_response_code(403);
$page_title = "403 - Access Forbidden";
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
        body { background: linear-gradient(135deg, #fa709a 0%, #fee140 100%); min-height: 100vh; display: flex; align-items: center; }
        .error-box { background: white; border-radius: 10px; padding: 50px; text-align: center; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
        .error-code { font-size: 120px; font-weight: bold; color: #fa709a; margin: 0; }
        .error-title { font-size: 32px; margin: 20px 0; color: #333; }
        .error-message { font-size: 18px; color: #666; margin-bottom: 30px; }
        .btn-home { background: #fa709a; color: white; padding: 12px 30px; border-radius: 5px; text-decoration: none; display: inline-block; margin: 5px; }
        .btn-home:hover { background: #fee140; color: #333; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="error-box">
                    <i class="fas fa-lock" style="font-size: 80px; color: #fa709a; margin-bottom: 20px;"></i>
                    <h1 class="error-code">403</h1>
                    <h2 class="error-title">Access Forbidden</h2>
                    <p class="error-message">
                        You don't have permission to access this resource.
                    </p>
                    <a href="<?= APP_URL ?>/index.php" class="btn-home">
                        <i class="fas fa-home"></i> Back to Home
                    </a>
                    <a href="<?= APP_URL ?>/login.php" class="btn-home">
                        <i class="fas fa-sign-in-alt"></i> Login
                    </a>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
