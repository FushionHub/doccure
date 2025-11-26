<?php
// AI Facial Recognition Login
require_once __DIR__ . '/../config.php';
require_once __DIR__ . '/../includes/seo.php';

$page_title = "Facial Recognition Login";
$seo_data = get_page_seo('ai-facial-login');
$error = '';
$success = '';

// Handle facial recognition login
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['facial_data'])) {
    $facial_data = $_POST['facial_data'];
    $email = sanitize_input($_POST['email'] ?? '');
    
    if (empty($email)) {
        $error = 'Email is required for facial recognition setup';
    } else {
        // Process facial recognition
        $aiService = new App\Services\AIService();
        $result = $aiService->processFacialLogin($facial_data, $email);
        
        if ($result['success']) {
            // Set session
            session_regenerate_id(true);
            $_SESSION['user_id'] = $result['user_id'];
            $_SESSION['user_role'] = $result['role'];
            $_SESSION['user_name'] = $result['name'];
            $_SESSION['user_email'] = $result['email'];
            
            // Log activity
            $log_sql = "INSERT INTO activity_log (user_id, action, ip_address) VALUES (?, 'facial_login', ?)";
            db_insert($log_sql, [$result['user_id'], $_SERVER['REMOTE_ADDR'] ?? 'unknown'], 'is');
            
            // Redirect
            if ($result['role'] === 'admin') {
                redirect(APP_URL . '/admin/dashboard.php');
            } elseif ($result['role'] === 'doctor') {
                redirect(APP_URL . '/doctor-dashboard.php');
            } else {
                redirect(APP_URL . '/patient-dashboard.php');
            }
        } else {
            $error = $result['message'];
        }
    }
}
?>
<!DOCTYPE html>
<html lang="en">
<head>
    <meta charset="utf-8">
    <?php generate_seo_meta($seo_data); ?>
    
    <link rel="icon" href="<?= asset('assets/img/favicon.png') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/bootstrap.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/plugins/fontawesome/css/all.min.css') ?>">
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
    
    <style>
        .facial-container { background: linear-gradient(135deg, #667eea 0%, #764ba2 100%); min-height: 100vh; display: flex; align-items: center; }
        .facial-box { background: white; border-radius: 15px; padding: 40px; box-shadow: 0 20px 60px rgba(0,0,0,0.3); }
        #video { width: 100%; max-width: 400px; border-radius: 10px; border: 3px solid #667eea; }
        #canvas { display: none; }
        .scan-overlay { position: relative; }
        .scan-line { position: absolute; width: 100%; height: 2px; background: #667eea; animation: scan 2s infinite; }
        @keyframes scan { 0%, 100% { top: 0; } 50% { top: 100%; } }
        .face-detected { border-color: #28a745 !important; }
    </style>
</head>
<body>
    <div class="facial-container">
        <div class="container">
            <div class="row justify-content-center">
                <div class="col-md-8">
                    <div class="facial-box text-center">
                        <i class="fas fa-user-lock" style="font-size: 60px; color: #667eea; margin-bottom: 20px;"></i>
                        <h2>Facial Recognition Login</h2>
                        <p class="text-muted">Secure, passwordless authentication using AI</p>
                        
                        <?php if ($error): ?>
                        <div class="alert alert-danger"><?= esc($error) ?></div>
                        <?php endif; ?>
                        
                        <div class="mt-4 mb-4">
                            <div class="scan-overlay">
                                <video id="video" autoplay></video>
                                <div class="scan-line"></div>
                            </div>
                            <canvas id="canvas"></canvas>
                        </div>
                        
                        <form method="POST" id="facialForm">
                            <input type="hidden" name="facial_data" id="facialData">
                            
                            <div class="form-group">
                                <input type="email" name="email" class="form-control" placeholder="Enter your email" required>
                                <small class="form-text text-muted">For first-time setup or verification</small>
                            </div>
                            
                            <button type="button" id="captureBtn" class="btn btn-primary btn-lg btn-block">
                                <i class="fas fa-camera"></i> Capture & Login
                            </button>
                            
                            <div class="mt-3">
                                <a href="<?= APP_URL ?>/login.php" class="text-muted">
                                    <i class="fas fa-arrow-left"></i> Use Password Instead
                                </a>
                            </div>
                        </form>
                        
                        <div class="mt-4">
                            <h6>How it works:</h6>
                            <div class="row text-left">
                                <div class="col-md-4">
                                    <i class="fas fa-camera text-primary"></i>
                                    <small>1. Position your face</small>
                                </div>
                                <div class="col-md-4">
                                    <i class="fas fa-brain text-primary"></i>
                                    <small>2. AI analyzes features</small>
                                </div>
                                <div class="col-md-4">
                                    <i class="fas fa-check text-primary"></i>
                                    <small>3. Instant login</small>
                                </div>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <script src="<?= asset('assets/js/jquery-3.2.1.min.js') ?>"></script>
    <script src="<?= asset('assets/js/bootstrap.min.js') ?>"></script>
    
    <script>
    const video = document.getElementById('video');
    const canvas = document.getElementById('canvas');
    const captureBtn = document.getElementById('captureBtn');
    const facialForm = document.getElementById('facialForm');
    const facialData = document.getElementById('facialData');
    
    // Access webcam
    navigator.mediaDevices.getUserMedia({ video: true })
        .then(stream => {
            video.srcObject = stream;
        })
        .catch(err => {
            alert('Camera access denied. Please allow camera access for facial recognition.');
            console.error(err);
        });
    
    // Capture face
    captureBtn.addEventListener('click', function() {
        canvas.width = video.videoWidth;
        canvas.height = video.videoHeight;
        const ctx = canvas.getContext('2d');
        ctx.drawImage(video, 0, 0);
        
        // Get image data
        const imageData = canvas.toDataURL('image/jpeg', 0.8);
        facialData.value = imageData;
        
        // Visual feedback
        video.classList.add('face-detected');
        captureBtn.innerHTML = '<i class="fas fa-spinner fa-spin"></i> Processing...';
        captureBtn.disabled = true;
        
        // Submit form
        setTimeout(() => {
            facialForm.submit();
        }, 1000);
    });
    </script>
</body>
</html>
