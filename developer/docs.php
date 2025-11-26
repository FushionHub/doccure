<?php
// Developer API Documentation
require_once __DIR__ . '/../config.php';
require_login();

$page_title = "API Documentation";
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
    <link rel="stylesheet" href="//cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/styles/default.min.css">
    <script src="//cdnjs.cloudflare.com/ajax/libs/highlight.js/11.7.0/highlight.min.js"></script>
    <style>
        .api-endpoint { background: #f8f9fa; padding: 15px; border-radius: 5px; margin-bottom: 20px; border-left: 4px solid #00d0f1; }
        .method { font-weight: bold; color: #fff; padding: 3px 8px; border-radius: 3px; margin-right: 10px; font-size: 12px; }
        .get { background-color: #28a745; }
        .post { background-color: #007bff; }
        .put { background-color: #ffc107; color: #000; }
        .delete { background-color: #dc3545; }
        pre { background: #2d2d2d; color: #ccc; padding: 15px; border-radius: 5px; }
    </style>
</head>
<body>
    <?php include __DIR__ . '/../includes/nav.php'; ?>
    
    <div class="content">
        <div class="container">
            <div class="row">
                <div class="col-md-3">
                    <div class="sticky-top" style="top: 100px;">
                        <div class="list-group">
                            <a href="#intro" class="list-group-item list-group-item-action">Introduction</a>
                            <a href="#auth" class="list-group-item list-group-item-action">Authentication</a>
                            <a href="#ai" class="list-group-item list-group-item-action">AI Services</a>
                            <a href="#emergency" class="list-group-item list-group-item-action">Emergency Services</a>
                            <a href="#voice" class="list-group-item list-group-item-action">Voice & Tracking</a>
                            <a href="#users" class="list-group-item list-group-item-action">Users</a>
                            <a href="#appointments" class="list-group-item list-group-item-action">Appointments</a>
                        </div>
                    </div>
                </div>
                
                <div class="col-md-9">
                    <h1 class="mb-4">Developer API Documentation</h1>
                    
                    <section id="intro" class="mb-5">
                        <h3>Introduction</h3>
                        <p>Welcome to the Doccure API. This API allows you to integrate Doccure's advanced medical features, including AI diagnostics, emergency services, and patient management, into your own applications.</p>
                        <p>Base URL: <code><?= APP_URL ?>/api/v1</code></p>
                    </section>
                    
                    <section id="auth" class="mb-5">
                        <h3>Authentication</h3>
                        <p>All API requests require an API Key to be sent in the header.</p>
                        <div class="api-endpoint">
                            <code>X-API-Key: your_api_key_here</code>
                        </div>
                    </section>
                    
                    <section id="ai" class="mb-5">
                        <h3>AI Services</h3>
                        
                        <div class="api-endpoint">
                            <span class="method post">POST</span> <code>/ai/xray</code>
                            <p class="mt-2">Analyze X-Ray images for medical conditions.</p>
                            <pre><code class="json">{
    "image": "base64_encoded_image_string",
    "type": "chest" // chest, bone, dental
}</code></pre>
                        </div>
                        
                        <div class="api-endpoint">
                            <span class="method post">POST</span> <code>/ai/thermal</code>
                            <p class="mt-2">Analyze thermal images for fever and inflammation.</p>
                        </div>

                        <div class="api-endpoint">
                            <span class="method post">POST</span> <code>/ai/symptom-checker</code>
                            <p class="mt-2">Analyze symptoms and get diagnosis suggestions.</p>
                            <pre><code class="json">{
    "symptoms": "headache, fever, cough",
    "duration": "2 days"
}</code></pre>
                        </div>
                    </section>

                    <section id="emergency" class="mb-5">
                        <h3>Emergency Services</h3>
                        
                        <div class="api-endpoint">
                            <span class="method post">POST</span> <code>/ambulance/book</code>
                            <p class="mt-2">Book an emergency ambulance.</p>
                            <pre><code class="json">{
    "latitude": 40.7128,
    "longitude": -74.0060,
    "type": "cardiac",
    "phone": "+1234567890"
}</code></pre>
                        </div>

                        <div class="api-endpoint">
                            <span class="method get">GET</span> <code>/hospitals/nearest</code>
                            <p class="mt-2">Find nearest hospitals based on location.</p>
                            <pre><code class="bash">GET /hospitals/nearest?lat=40.7128&lng=-74.0060&specialty=cardiology</code></pre>
                        </div>
                    </section>

                    <section id="voice" class="mb-5">
                        <h3>Voice & Tracking</h3>
                        
                        <div class="api-endpoint">
                            <span class="method post">POST</span> <code>/voice/command</code>
                            <p class="mt-2">Process natural language voice commands.</p>
                            <pre><code class="json">{
    "command": "Book an appointment with Dr. Smith"
}</code></pre>
                        </div>

                        <div class="api-endpoint">
                            <span class="method post">POST</span> <code>/tracking/update</code>
                            <p class="mt-2">Update patient real-time location.</p>
                            <pre><code class="json">{
    "patient_id": 123,
    "lat": 40.7128,
    "lng": -74.0060,
    "status": "emergency"
}</code></pre>
                        </div>
                    </section>
                    
                    <section id="users" class="mb-5">
                        <h3>Users</h3>
                        <div class="api-endpoint">
                            <span class="method get">GET</span> <code>/users</code>
                            <p class="mt-2">Get list of users (Admin only).</p>
                        </div>
                        <div class="api-endpoint">
                            <span class="method get">GET</span> <code>/user/{id}</code>
                            <p class="mt-2">Get specific user details.</p>
                        </div>
                    </section>
                    
                    <section id="appointments" class="mb-5">
                        <h3>Appointments</h3>
                        <div class="api-endpoint">
                            <span class="method get">GET</span> <code>/appointments</code>
                            <p class="mt-2">Get appointments for authenticated user.</p>
                        </div>
                        <div class="api-endpoint">
                            <span class="method post">POST</span> <code>/appointments</code>
                            <p class="mt-2">Create a new appointment.</p>
                        </div>
                    </section>
                </div>
            </div>
        </div>
    </div>
    
    <?php include __DIR__ . '/../includes/footer.php'; ?>
    <script src="<?= asset('assets/js/jquery-3.2.1.min.js') ?>"></script>
    <script src="<?= asset('assets/js/bootstrap.min.js') ?>"></script>
    <script>hljs.highlightAll();</script>
</body>
</html>
