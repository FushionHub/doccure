<?php
// AI Infrared Thermal Imaging Analysis
require_once __DIR__ . '/config.php';
require_login();

$page_title = "AI Infrared Thermal Analysis";
$result = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['thermal_image'])) {
    $file = $_FILES['thermal_image'];
    
    // Validate file
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
    if (!in_array($file['type'], $allowed_types)) {
        $error = 'Please upload a valid image file (JPG, PNG)';
    } elseif ($file['size'] > 10485760) { // 10MB
        $error = 'File size must be less than 10MB';
    } else {
        // Create upload directory
        $upload_dir = __DIR__ . '/uploads/thermal/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Generate unique filename
        $filename = uniqid('thermal_') . '_' . time() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
        $filepath = $upload_dir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            // Analyze thermal image using AI
            $aiService = new App\Services\AIService();
            $analysis = $aiService->analyzeThermalImage($filepath);
            
            // Save to database
            $sql = "INSERT INTO ai_thermal_analysis (user_id, image_path, analysis_result, temperature_data, anomalies_detected, confidence_score, created_at) 
                    VALUES (?, ?, ?, ?, ?, ?, NOW())";
            $analysis_id = db_insert($sql, [
                $_SESSION['user_id'],
                'uploads/thermal/' . $filename,
                json_encode($analysis['findings']),
                json_encode($analysis['temperature_data']),
                $analysis['anomalies_count'],
                $analysis['confidence']
            ], 'issidi');
            
            $result = $analysis;
            
            // Log activity
            $log_sql = "INSERT INTO activity_log (user_id, action, entity_type, entity_id, ip_address) 
                       VALUES (?, 'ai_thermal_analysis', 'thermal', ?, ?)";
            db_insert($log_sql, [$_SESSION['user_id'], $analysis_id, $_SERVER['REMOTE_ADDR'] ?? 'unknown'], 'iis');
        } else {
            $error = 'Failed to upload file';
        }
    }
}

// Get previous analyses
$history = [];
$history_sql = "SELECT * FROM ai_thermal_analysis WHERE user_id = ? ORDER BY created_at DESC LIMIT 10";
$history_result = db_query($history_sql, [$_SESSION['user_id']], 'i');
if ($history_result) {
    while ($row = $history_result->fetch_assoc()) {
        $history[] = $row;
    }
}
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
    <link rel="stylesheet" href="<?= asset('assets/css/style.css') ?>">
    
    <style>
        .thermal-preview { max-width: 100%; max-height: 400px; margin: 20px 0; }
        .temp-zone { padding: 15px; margin: 10px 0; border-radius: 5px; }
        .temp-normal { background: linear-gradient(135deg, #4CAF50 0%, #8BC34A 100%); color: white; }
        .temp-elevated { background: linear-gradient(135deg, #FF9800 0%, #FFC107 100%); color: white; }
        .temp-high { background: linear-gradient(135deg, #F44336 0%, #E91E63 100%); color: white; }
        .temp-scale { display: flex; height: 30px; border-radius: 5px; overflow: hidden; margin: 20px 0; }
        .temp-scale div { flex: 1; display: flex; align-items: center; justify-content: center; color: white; font-size: 12px; }
    </style>
</head>
<body>
    <div class="main-wrapper">
        <?php include __DIR__ . '/includes/nav.php'; ?>
        
        <div class="content">
            <div class="container-fluid">
                <div class="row">
                    <div class="col-md-8">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title"><i class="fas fa-thermometer-half"></i> AI Infrared Thermal Analysis</h4>
                                <p class="text-muted mb-0">Advanced thermal imaging for fever detection and inflammation analysis</p>
                            </div>
                            <div class="card-body">
                                <?php if ($error): ?>
                                <div class="alert alert-danger"><?= esc($error) ?></div>
                                <?php endif; ?>
                                
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label>Upload Thermal Image</label>
                                        <input type="file" name="thermal_image" class="form-control" accept="image/*" required>
                                        <small class="form-text text-muted">Supported formats: JPG, PNG. Max size: 10MB</small>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-brain"></i> Analyze with AI
                                    </button>
                                </form>
                                
                                <?php if ($result): ?>
                                <div class="mt-4">
                                    <h5>Thermal Analysis Results</h5>
                                    
                                    <!-- Temperature Scale -->
                                    <div class="temp-scale">
                                        <div style="background: #4CAF50;">Normal<br>36-37°C</div>
                                        <div style="background: #8BC34A;">Warm<br>37-37.5°C</div>
                                        <div style="background: #FFC107;">Elevated<br>37.5-38°C</div>
                                        <div style="background: #FF9800;">High<br>38-39°C</div>
                                        <div style="background: #F44336;">Very High<br>>39°C</div>
                                    </div>
                                    
                                    <div class="alert alert-info">
                                        <strong>Overall Status:</strong> <?= esc($result['overall_status']) ?><br>
                                        <strong>Confidence Score:</strong> <?= number_format($result['confidence'] * 100, 1) ?>%<br>
                                        <strong>Anomalies Detected:</strong> <?= $result['anomalies_count'] ?>
                                    </div>
                                    
                                    <!-- Temperature Zones -->
                                    <?php foreach ($result['temperature_data'] as $zone): ?>
                                    <div class="temp-zone temp-<?= $zone['status'] ?>">
                                        <h6><i class="fas fa-map-marker-alt"></i> <?= esc($zone['area']) ?></h6>
                                        <p class="mb-1">
                                            <strong>Temperature:</strong> <?= $zone['temperature'] ?>°C<br>
                                            <strong>Status:</strong> <?= ucfirst($zone['status']) ?>
                                        </p>
                                    </div>
                                    <?php endforeach; ?>
                                    
                                    <!-- Findings -->
                                    <h6 class="mt-4">Detailed Findings</h6>
                                    <?php foreach ($result['findings'] as $finding): ?>
                                    <div class="alert alert-<?= $finding['severity'] === 'high' ? 'danger' : ($finding['severity'] === 'medium' ? 'warning' : 'info') ?>">
                                        <h6><?= esc($finding['title']) ?></h6>
                                        <p class="mb-1"><?= esc($finding['description']) ?></p>
                                        <small><strong>Recommendation:</strong> <?= esc($finding['recommendation']) ?></small>
                                    </div>
                                    <?php endforeach; ?>
                                    
                                    <div class="alert alert-warning mt-3">
                                        <strong>Medical Disclaimer:</strong> This AI thermal analysis is for screening purposes only. 
                                        Please consult with a qualified healthcare professional for proper diagnosis and treatment.
                                    </div>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Previous Analyses</h4>
                            </div>
                            <div class="card-body">
                                <?php if (empty($history)): ?>
                                <p class="text-muted">No previous analyses</p>
                                <?php else: ?>
                                <div class="list-group">
                                    <?php foreach ($history as $item): ?>
                                    <a href="ai-thermal-view.php?id=<?= $item['id'] ?>" class="list-group-item list-group-item-action">
                                        <div class="d-flex w-100 justify-content-between">
                                            <small><?= date('M d, Y', strtotime($item['created_at'])) ?></small>
                                            <span class="badge badge-<?= $item['anomalies_detected'] > 0 ? 'warning' : 'success' ?>">
                                                <?= $item['anomalies_detected'] ?> anomalies
                                            </span>
                                        </div>
                                    </a>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <div class="card mt-3">
                            <div class="card-header">
                                <h4 class="card-title">About Thermal Imaging</h4>
                            </div>
                            <div class="card-body">
                                <p class="text-muted small">
                                    Infrared thermal imaging detects heat patterns and temperature variations in the body. 
                                    It's useful for:
                                </p>
                                <ul class="small">
                                    <li>Fever detection</li>
                                    <li>Inflammation identification</li>
                                    <li>Blood flow assessment</li>
                                    <li>Pain point localization</li>
                                    <li>Injury evaluation</li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php include __DIR__ . '/includes/footer.php'; ?>
    </div>
    
    <script src="<?= asset('assets/js/jquery-3.2.1.min.js') ?>"></script>
    <script src="<?= asset('assets/js/bootstrap.min.js') ?>"></script>
</body>
</html>
