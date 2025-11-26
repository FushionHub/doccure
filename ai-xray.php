<?php
// AI X-Ray Analysis Page
require_once __DIR__ . '/config.php';
require_login();

$page_title = "AI X-Ray Analysis";
$result = null;
$error = '';

if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_FILES['xray_image'])) {
    $file = $_FILES['xray_image'];
    
    // Validate file
    $allowed_types = ['image/jpeg', 'image/png', 'image/jpg'];
    if (!in_array($file['type'], $allowed_types)) {
        $error = 'Please upload a valid image file (JPG, PNG)';
    } elseif ($file['size'] > 10485760) { // 10MB
        $error = 'File size must be less than 10MB';
    } else {
        // Create upload directory
        $upload_dir = __DIR__ . '/uploads/xrays/';
        if (!is_dir($upload_dir)) {
            mkdir($upload_dir, 0755, true);
        }
        
        // Generate unique filename
        $filename = uniqid('xray_') . '_' . time() . '.' . pathinfo($file['name'], PATHINFO_EXTENSION);
        $filepath = $upload_dir . $filename;
        
        if (move_uploaded_file($file['tmp_name'], $filepath)) {
            // Analyze X-Ray using AI
            $aiService = new App\Services\AIService();
            $analysis = $aiService->analyzeXRay($filepath);
            
            // Save to database
            $sql = "INSERT INTO ai_xray_analysis (user_id, image_path, analysis_result, confidence_score, created_at) 
                    VALUES (?, ?, ?, ?, NOW())";
            $analysis_id = db_insert($sql, [
                $_SESSION['user_id'],
                'uploads/xrays/' . $filename,
                json_encode($analysis['findings']),
                $analysis['confidence']
            ], 'issd');
            
            $result = $analysis;
            
            // Log activity
            $log_sql = "INSERT INTO activity_log (user_id, action, entity_type, entity_id, ip_address) 
                       VALUES (?, 'ai_xray_analysis', 'xray', ?, ?)";
            db_insert($log_sql, [$_SESSION['user_id'], $analysis_id, $_SERVER['REMOTE_ADDR'] ?? 'unknown'], 'iis');
        } else {
            $error = 'Failed to upload file';
        }
    }
}

// Get previous analyses
$history = [];
$history_sql = "SELECT * FROM ai_xray_analysis WHERE user_id = ? ORDER BY created_at DESC LIMIT 10";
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
        .xray-preview { max-width: 100%; max-height: 400px; margin: 20px 0; }
        .finding-card { margin: 10px 0; padding: 15px; border-left: 4px solid #007bff; }
        .confidence-high { border-color: #28a745; }
        .confidence-medium { border-color: #ffc107; }
        .confidence-low { border-color: #dc3545; }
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
                                <h4 class="card-title"><i class="fas fa-x-ray"></i> AI X-Ray Analysis</h4>
                            </div>
                            <div class="card-body">
                                <?php if ($error): ?>
                                <div class="alert alert-danger"><?= esc($error) ?></div>
                                <?php endif; ?>
                                
                                <form method="POST" enctype="multipart/form-data">
                                    <div class="form-group">
                                        <label>Upload X-Ray Image</label>
                                        <input type="file" name="xray_image" class="form-control" accept="image/*" required>
                                        <small class="form-text text-muted">Supported formats: JPG, PNG. Max size: 10MB</small>
                                    </div>
                                    <button type="submit" class="btn btn-primary">
                                        <i class="fas fa-brain"></i> Analyze with AI
                                    </button>
                                </form>
                                
                                <?php if ($result): ?>
                                <div class="mt-4">
                                    <h5>Analysis Results</h5>
                                    <div class="alert alert-info">
                                        <strong>Confidence Score:</strong> <?= number_format($result['confidence'] * 100, 1) ?>%
                                    </div>
                                    
                                    <?php foreach ($result['findings'] as $finding): ?>
                                    <div class="finding-card <?= $finding['severity'] === 'high' ? 'confidence-high' : ($finding['severity'] === 'medium' ? 'confidence-medium' : 'confidence-low') ?>">
                                        <h6><?= esc($finding['title']) ?></h6>
                                        <p><?= esc($finding['description']) ?></p>
                                        <small class="text-muted">Severity: <?= ucfirst($finding['severity']) ?></small>
                                    </div>
                                    <?php endforeach; ?>
                                    
                                    <div class="alert alert-warning mt-3">
                                        <strong>Disclaimer:</strong> This AI analysis is for informational purposes only. 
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
                                    <a href="ai-xray-view.php?id=<?= $item['id'] ?>" class="list-group-item list-group-item-action">
                                        <div class="d-flex w-100 justify-content-between">
                                            <small><?= date('M d, Y', strtotime($item['created_at'])) ?></small>
                                            <small><?= number_format($item['confidence_score'] * 100, 1) ?>%</small>
                                        </div>
                                    </a>
                                    <?php endforeach; ?>
                                </div>
                                <?php endif; ?>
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
