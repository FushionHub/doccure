<?php
require_once __DIR__ . '/../config.php';
http_response_code(500);
$page_title = "500 - Internal Server Error";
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
        body { background: linear-gradient(135deg, #f093fb 0%, #f5576c 100%); min-height: 100vh; display: flex; align-items: center; }
        .error-box { background: white; border-radius: 10px; padding: 50px; text-align: center; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
        .error-code { font-size: 120px; font-weight: bold; color: #f5576c; margin: 0; }
        .error-title { font-size: 32px; margin: 20px 0; color: #333; }
        .error-message { font-size: 18px; color: #666; margin-bottom: 30px; }
        .btn-home { background: #f5576c; color: white; padding: 12px 30px; border-radius: 5px; text-decoration: none; display: inline-block; margin: 5px; }
        .btn-home:hover { background: #f093fb; color: white; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="error-box">
                    <i class="fas fa-server" style="font-size: 80px; color: #dc3545; margin-bottom: 20px;"></i>
                    <h1 class="error-code">500</h1>
                    <h2 class="error-title">Internal Server Error</h2>
                    <p class="error-message">
                        Something went wrong on our end. We're working to fix it!
                    </p>
                    <a href="<?= APP_URL ?>/index.php" class="btn-home">
                        <i class="fas fa-home"></i> Back to Home
                    </a>
                    <a href="javascript:location.reload()" class="btn-home">
                        <i class="fas fa-redo"></i> Try Again
                    </a>
                    <div style="margin-top: 30px;">
                        <p style="color: #999; font-size: 14px;">
                            Error persists? <a href="<?= APP_URL ?>/contact.php" style="color: #f5576c;">Contact Support</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
