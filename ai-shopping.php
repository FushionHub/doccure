<?php
// AI Shopping Assistant
require_once __DIR__ . '/config.php';
require_once __DIR__ . '/includes/seo.php';

$page_title = "AI Shopping Assistant";
$seo_data = get_page_seo('ai-shopping');
$recommendations = [];

if ($_SERVER['REQUEST_METHOD'] === 'POST') {
    $symptoms = sanitize_input($_POST['symptoms'] ?? '');
    $budget = (float)($_POST['budget'] ?? 0);
    
    $aiService = new App\Services\AIService();
    $recommendations = $aiService->getShoppingRecommendations($symptoms, $budget);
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
</head>
<body>
    <?php include __DIR__ . '/includes/nav.php'; ?>
    
    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-md-8">
                    <div class="card">
                        <div class="card-header bg-primary text-white">
                            <h4><i class="fas fa-robot"></i> AI Shopping Assistant</h4>
                            <p class="mb-0">Get personalized medicine recommendations</p>
                        </div>
                        <div class="card-body">
                            <form method="POST">
                                <div class="form-group">
                                    <label>What are your symptoms?</label>
                                    <textarea name="symptoms" class="form-control" rows="3" placeholder="E.g., headache, fever, cough..." required></textarea>
                                </div>
                                <div class="form-group">
                                    <label>Budget (Optional)</label>
                                    <input type="number" name="budget" class="form-control" placeholder="$0.00" step="0.01">
                                </div>
                                <button type="submit" class="btn btn-primary">
                                    <i class="fas fa-search"></i> Get AI Recommendations
                                </button>
                            </form>
                            
                            <?php if (!empty($recommendations)): ?>
                            <hr>
                            <h5>AI Recommendations</h5>
                            <div class="row">
                                <?php foreach ($recommendations as $product): ?>
                                <div class="col-md-6 mb-3">
                                    <div class="card">
                                        <div class="card-body">
                                            <h6><?= esc($product['name']) ?></h6>
                                            <p class="text-muted small"><?= esc($product['description']) ?></p>
                                            <div class="d-flex justify-content-between align-items-center">
                                                <strong class="text-primary">$<?= number_format($product['price'], 2) ?></strong>
                                                <span class="badge badge-success"><?= $product['match_score'] ?>% Match</span>
                                            </div>
                                            <button class="btn btn-sm btn-primary btn-block mt-2">
                                                <i class="fas fa-cart-plus"></i> Add to Cart
                                            </button>
                                        </div>
                                    </div>
                                </div>
                                <?php endforeach; ?>
                            </div>
                            <?php endif; ?>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-4">
                    <div class="card">
                        <div class="card-header">
                            <h5>AI Features</h5>
                        </div>
                        <div class="card-body">
                            <ul class="list-unstyled">
                                <li><i class="fas fa-check text-success"></i> Symptom analysis</li>
                                <li><i class="fas fa-check text-success"></i> Smart recommendations</li>
                                <li><i class="fas fa-check text-success"></i> Price comparison</li>
                                <li><i class="fas fa-check text-success"></i> Dosage guidance</li>
                                <li><i class="fas fa-check text-success"></i> Drug interactions check</li>
                            </ul>
                        </div>
                    </div>
                </div>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/includes/footer.php'; ?>
    <script src="<?= asset('assets/js/jquery-3.2.1.min.js') ?>"></script>
    <script src="<?= asset('assets/js/bootstrap.min.js') ?>"></script>
</body>
</html>
