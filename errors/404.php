<?php
require_once __DIR__ . '/../config.php';
http_response_code(404);
$page_title = "404 - Page Not Found";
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
        body { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }
        .error-box { background: white; border-radius: 10px; padding: 50px; text-align: center; box-shadow: 0 10px 40px rgba(0,0,0,0.1); }
        .error-code { font-size: 120px; font-weight: bold; color: #667eea; margin: 0; }
        .error-title { font-size: 32px; margin: 20px 0; color: #333; }
        .error-message { font-size: 18px; color: #666; margin-bottom: 30px; }
        .btn-home { background: #667eea; color: white; padding: 12px 30px; border-radius: 5px; text-decoration: none; display: inline-block; }
        .btn-home:hover { background: #764ba2; color: white; text-decoration: none; }
    </style>
</head>
<body>
    <div class="container">
        <div class="row justify-content-center">
            <div class="col-md-8">
                <div class="error-box">
                    <i class="fas fa-exclamation-triangle" style="font-size: 80px; color: #ffc107; margin-bottom: 20px;"></i>
                    <h1 class="error-code">404</h1>
                    <h2 class="error-title">Page Not Found</h2>
                    <p class="error-message">
                        Oops! The page you are looking for doesn't exist or has been moved.
                    </p>
                    <a href="<?= APP_URL ?>/index.php" class="btn-home">
                        <i class="fas fa-home"></i> Back to Home
                    </a>
                    <div style="margin-top: 30px;">
                        <p style="color: #999; font-size: 14px;">
                            Need help? <a href="<?= APP_URL ?>/contact.php" style="color: #667eea;">Contact Support</a>
                        </p>
                    </div>
                </div>
            </div>
        </div>
    </div>
</body>
</html>
