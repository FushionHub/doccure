<?php
// Developer Console
require_once __DIR__ . '/../config.php';
require_login();

// Check if user is developer
$sql = "SELECT * FROM api_keys WHERE user_id = ?";
$result = db_query($sql, [$_SESSION['user_id']], 'i');
$api_keys = [];
while ($row = $result->fetch_assoc()) {
    $api_keys[] = $row;
}

// Generate new API key
if ($_SERVER['REQUEST_METHOD'] === 'POST' && isset($_POST['generate_key'])) {
    $app_name = sanitize_input($_POST['app_name'] ?? '');
    $rate_limit = (int)($_POST['rate_limit'] ?? 1000);
    
    $api_key = bin2hex(random_bytes(32));
    $sql = "INSERT INTO api_keys (user_id, api_key, app_name, rate_limit, is_active, created_at) 
            VALUES (?, ?, ?, ?, 1, NOW())";
    db_insert($sql, [$_SESSION['user_id'], $api_key, $app_name, $rate_limit], 'issi');
    
    redirect(APP_URL . '/developer/console.php');
}

// Get API usage stats
$stats = [];
if (!empty($api_keys)) {
    $key_ids = array_column($api_keys, 'id');
    $placeholders = implode(',', array_fill(0, count($key_ids), '?'));
    $sql = "SELECT api_key_id, COUNT(*) as count, DATE(created_at) as date 
            FROM api_requests 
            WHERE api_key_id IN ($placeholders) AND created_at > DATE_SUB(NOW(), INTERVAL 7 DAY)
            GROUP BY api_key_id, DATE(created_at)";
    $result = db_query($sql, $key_ids, str_repeat('i', count($key_ids)));
    while ($row = $result->fetch_assoc()) {
        $stats[] = $row;
    }
}

$page_title = "Developer Console";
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
        .api-key-box { background: #f8f9fa; padding: 15px; border-radius: 5px; font-family: monospace; word-break: break-all; }
        .endpoint-card { border-left: 4px solid #007bff; }
        .method-get { color: #28a745; }
        .method-post { color: #007bff; }
        .code-block { background: #2d2d2d; color: #f8f8f2; padding: 15px; border-radius: 5px; overflow-x: auto; }
    </style>
</head>
<body>
    <div class="main-wrapper">
        <?php include __DIR__ . '/../includes/nav.php'; ?>
        
        <div class="content">
            <div class="container-fluid">
                
                <div class="page-header">
                    <h3 class="page-title"><i class="fas fa-code"></i> Developer Console</h3>
                    <p class="text-muted">Access Doccure API and manage your applications</p>
                </div>
                
                <div class="row">
                    <div class="col-md-8">
                        <!-- API Keys -->
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">Your API Keys</h4>
                            </div>
                            <div class="card-body">
                                <?php if (empty($api_keys)): ?>
                                <p class="text-muted">No API keys yet. Generate one to get started.</p>
                                <?php else: ?>
                                <div class="table-responsive">
                                    <table class="table table-hover">
                                        <thead>
                                            <tr>
                                                <th>App Name</th>
                                                <th>API Key</th>
                                                <th>Rate Limit</th>
                                                <th>Status</th>
                                                <th>Created</th>
                                            </tr>
                                        </thead>
                                        <tbody>
                                            <?php foreach ($api_keys as $key): ?>
                                            <tr>
                                                <td><?= esc($key['app_name']) ?></td>
                                                <td>
                                                    <div class="api-key-box">
                                                        <?= esc($key['api_key']) ?>
                                                        <button class="btn btn-sm btn-link" onclick="copyToClipboard('<?= esc($key['api_key']) ?>')">
                                                            <i class="fas fa-copy"></i>
                                                        </button>
                                                    </div>
                                                </td>
                                                <td><?= number_format($key['rate_limit']) ?>/hour</td>
                                                <td>
                                                    <span class="badge badge-<?= $key['is_active'] ? 'success' : 'danger' ?>">
                                                        <?= $key['is_active'] ? 'Active' : 'Inactive' ?>
                                                    </span>
                                                </td>
                                                <td><?= date('M d, Y', strtotime($key['created_at'])) ?></td>
                                            </tr>
                                            <?php endforeach; ?>
                                        </tbody>
                                    </table>
                                </div>
                                <?php endif; ?>
                                
                                <button class="btn btn-primary" data-toggle="modal" data-target="#generateKeyModal">
                                    <i class="fas fa-plus"></i> Generate New API Key
                                </button>
                            </div>
                        </div>
                        
                        <!-- API Documentation -->
                        <div class="card mt-4">
                            <div class="card-header">
                                <h4 class="card-title">API Endpoints</h4>
                            </div>
                            <div class="card-body">
                                
                                <div class="endpoint-card card mb-3">
                                    <div class="card-body">
                                        <h6><span class="method-get">GET</span> /api/v1?endpoint=users</h6>
                                        <p class="text-muted mb-2">Get list of all users</p>
                                        <div class="code-block">
curl -H "X-API-Key: YOUR_API_KEY" \
<?= APP_URL ?>/api/v1?endpoint=users
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="endpoint-card card mb-3">
                                    <div class="card-body">
                                        <h6><span class="method-post">POST</span> /api/v1?endpoint=ai/xray</h6>
                                        <p class="text-muted mb-2">Analyze X-Ray image with AI</p>
                                        <div class="code-block">
curl -X POST -H "X-API-Key: YOUR_API_KEY" \
-H "Content-Type: application/json" \
-d '{"image_path": "/path/to/xray.jpg"}' \
<?= APP_URL ?>/api/v1?endpoint=ai/xray
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="endpoint-card card mb-3">
                                    <div class="card-body">
                                        <h6><span class="method-post">POST</span> /api/v1?endpoint=ai/thermal</h6>
                                        <p class="text-muted mb-2">Analyze thermal image with AI</p>
                                        <div class="code-block">
curl -X POST -H "X-API-Key: YOUR_API_KEY" \
-H "Content-Type: application/json" \
-d '{"image_path": "/path/to/thermal.jpg"}' \
<?= APP_URL ?>/api/v1?endpoint=ai/thermal
                                        </div>
                                    </div>
                                </div>
                                
                                <div class="endpoint-card card mb-3">
                                    <div class="card-body">
                                        <h6><span class="method-get">GET</span> /api/v1?endpoint=stats</h6>
                                        <p class="text-muted mb-2">Get platform statistics</p>
                                        <div class="code-block">
curl -H "X-API-Key: YOUR_API_KEY" \
<?= APP_URL ?>/api/v1?endpoint=stats
                                        </div>
                                    </div>
                                </div>
                                
                                <a href="<?= APP_URL ?>/developer/docs.php" class="btn btn-outline-primary">
                                    <i class="fas fa-book"></i> Full API Documentation
                                </a>
                            </div>
                        </div>
                    </div>
                    
                    <div class="col-md-4">
                        <!-- Quick Stats -->
                        <div class="card">
                            <div class="card-header">
                                <h4 class="card-title">API Usage (7 Days)</h4>
                            </div>
                            <div class="card-body">
                                <?php if (empty($stats)): ?>
                                <p class="text-muted">No API calls yet</p>
                                <?php else: ?>
                                <canvas id="usageChart"></canvas>
                                <?php endif; ?>
                            </div>
                        </div>
                        
                        <!-- Resources -->
                        <div class="card mt-3">
                            <div class="card-header">
                                <h4 class="card-title">Resources</h4>
                            </div>
                            <div class="card-body">
                                <ul class="list-unstyled">
                                    <li class="mb-2">
                                        <a href="<?= APP_URL ?>/developer/docs.php">
                                            <i class="fas fa-book"></i> API Documentation
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="<?= APP_URL ?>/developer/examples.php">
                                            <i class="fas fa-code"></i> Code Examples
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="<?= APP_URL ?>/developer/webhooks.php">
                                            <i class="fas fa-webhook"></i> Webhooks
                                        </a>
                                    </li>
                                    <li class="mb-2">
                                        <a href="<?= APP_URL ?>/developer/support.php">
                                            <i class="fas fa-life-ring"></i> Support
                                        </a>
                                    </li>
                                </ul>
                            </div>
                        </div>
                    </div>
                </div>
            </div>
        </div>
        
        <?php include __DIR__ . '/../includes/footer.php'; ?>
    </div>
    
    <!-- Generate API Key Modal -->
    <div class="modal fade" id="generateKeyModal" tabindex="-1">
        <div class="modal-dialog">
            <div class="modal-content">
                <div class="modal-header">
                    <h5 class="modal-title">Generate New API Key</h5>
                    <button type="button" class="close" data-dismiss="modal">&times;</button>
                </div>
                <form method="POST">
                    <div class="modal-body">
                        <div class="form-group">
                            <label>Application Name</label>
                            <input type="text" name="app_name" class="form-control" required>
                        </div>
                        <div class="form-group">
                            <label>Rate Limit (requests per hour)</label>
                            <input type="number" name="rate_limit" class="form-control" value="1000" required>
                        </div>
                    </div>
                    <div class="modal-footer">
                        <button type="button" class="btn btn-secondary" data-dismiss="modal">Cancel</button>
                        <button type="submit" name="generate_key" class="btn btn-primary">Generate</button>
                    </div>
                </form>
            </div>
        </div>
    </div>
    
    <script src="<?= asset('assets/js/jquery-3.2.1.min.js') ?>"></script>
    <script src="<?= asset('assets/js/bootstrap.min.js') ?>"></script>
    <script src="https://cdn.jsdelivr.net/npm/chart.js@3.9.1/dist/chart.min.js"></script>
    
    <script>
    function copyToClipboard(text) {
        navigator.clipboard.writeText(text).then(() => {
            alert('API key copied to clipboard!');
        });
    }
    </script>
</body>
</html>
