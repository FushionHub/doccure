<?php
// Developer API Endpoint
header('Content-Type: application/json');
require_once __DIR__ . '/../config.php';

// API Authentication
$api_key = $_SERVER['HTTP_X_API_KEY'] ?? $_GET['api_key'] ?? '';

if (empty($api_key)) {
    http_response_code(401);
    echo json_encode(['error' => 'API key required', 'code' => 'MISSING_API_KEY']);
    exit;
}

// Validate API key
$sql = "SELECT * FROM api_keys WHERE api_key = ? AND is_active = 1";
$result = db_query($sql, [$api_key], 's');

if (!$result || $result->num_rows === 0) {
    http_response_code(401);
    echo json_encode(['error' => 'Invalid API key', 'code' => 'INVALID_API_KEY']);
    exit;
}

$api_user = $result->fetch_assoc();

// Rate limiting
$rate_limit_sql = "SELECT COUNT(*) as count FROM api_requests 
                   WHERE api_key_id = ? AND created_at > DATE_SUB(NOW(), INTERVAL 1 HOUR)";
$rate_result = db_query($rate_limit_sql, [$api_user['id']], 'i');
$rate_data = $rate_result->fetch_assoc();

if ($rate_data['count'] >= ($api_user['rate_limit'] ?? 1000)) {
    http_response_code(429);
    echo json_encode(['error' => 'Rate limit exceeded', 'code' => 'RATE_LIMIT_EXCEEDED']);
    exit;
}

// Log API request
$log_sql = "INSERT INTO api_requests (api_key_id, endpoint, method, ip_address, created_at) 
            VALUES (?, ?, ?, ?, NOW())";
db_insert($log_sql, [
    $api_user['id'],
    $_SERVER['REQUEST_URI'],
    $_SERVER['REQUEST_METHOD'],
    $_SERVER['REMOTE_ADDR'] ?? 'unknown'
], 'isss');

// Get request data
$method = $_SERVER['REQUEST_METHOD'];
$endpoint = $_GET['endpoint'] ?? '';
$data = json_decode(file_get_contents('php://input'), true) ?? $_POST;

// API Response Helper
function apiResponse($data, $status = 200) {
    http_response_code($status);
    echo json_encode([
        'success' => $status < 400,
        'data' => $data,
        'timestamp' => date('c')
    ]);
    exit;
}

function apiError($message, $code = 'ERROR', $status = 400) {
    http_response_code($status);
    echo json_encode([
        'success' => false,
        'error' => $message,
        'code' => $code,
        'timestamp' => date('c')
    ]);
    exit;
}

// Route API requests
switch ($endpoint) {
    
    // ========== USER MANAGEMENT ==========
    case 'users':
        if ($method === 'GET') {
            $role = $_GET['role'] ?? null;
            $sql = "SELECT id, first_name, last_name, email, role, created_at FROM users";
            if ($role) {
                $sql .= " WHERE role = ?";
                $result = db_query($sql, [$role], 's');
            } else {
                $result = db_query($sql);
            }
            $users = [];
            while ($row = $result->fetch_assoc()) {
                $users[] = $row;
            }
            apiResponse($users);
        }
        break;
    
    case 'user':
        $user_id = $_GET['id'] ?? null;
        if (!$user_id) apiError('User ID required', 'MISSING_ID');
        
        if ($method === 'GET') {
            $sql = "SELECT id, first_name, last_name, email, role, phone, created_at FROM users WHERE id = ?";
            $result = db_query($sql, [$user_id], 'i');
            if ($result && $result->num_rows > 0) {
                apiResponse($result->fetch_assoc());
            } else {
                apiError('User not found', 'NOT_FOUND', 404);
            }
        }
        break;
    
    // ========== APPOINTMENTS ==========
    case 'appointments':
        if ($method === 'GET') {
            $sql = "SELECT a.*, 
                    p.first_name as patient_name, p.last_name as patient_lastname,
                    d.first_name as doctor_name, d.last_name as doctor_lastname
                    FROM appointments a
                    LEFT JOIN users p ON a.patient_id = p.id
                    LEFT JOIN users d ON a.doctor_id = d.id
                    ORDER BY a.scheduled_at DESC LIMIT 100";
            $result = db_query($sql);
            $appointments = [];
            while ($row = $result->fetch_assoc()) {
                $appointments[] = $row;
            }
            apiResponse($appointments);
        } elseif ($method === 'POST') {
            $required = ['patient_id', 'doctor_id', 'scheduled_at'];
            foreach ($required as $field) {
                if (empty($data[$field])) apiError("$field is required", 'MISSING_FIELD');
            }
            
            $sql = "INSERT INTO appointments (patient_id, doctor_id, scheduled_at, status, created_at) 
                    VALUES (?, ?, ?, 'pending', NOW())";
            $id = db_insert($sql, [
                $data['patient_id'],
                $data['doctor_id'],
                $data['scheduled_at']
            ], 'iis');
            
            apiResponse(['id' => $id, 'message' => 'Appointment created'], 201);
        }
        break;
    
    // ========== AI FEATURES ==========
    case 'ai/xray':
        if ($method === 'POST') {
            if (empty($data['image_path'])) apiError('image_path required', 'MISSING_FIELD');
            
            $aiService = new App\Services\AIService();
            $analysis = $aiService->analyzeXRay($data['image_path']);
            apiResponse($analysis);
        }
        break;
    
    case 'ai/dental':
        if ($method === 'POST') {
            if (empty($data['image_path'])) apiError('image_path required', 'MISSING_FIELD');
            
            $aiService = new App\Services\AIService();
            $analysis = $aiService->analyzeDentalImage($data['image_path']);
            apiResponse($analysis);
        }
        break;
    
    case 'ai/thermal':
        if ($method === 'POST') {
            if (empty($data['image_path'])) apiError('image_path required', 'MISSING_FIELD');
            
            $aiService = new App\Services\AIService();
            $analysis = $aiService->analyzeThermalImage($data['image_path']);
            apiResponse($analysis);
        }
        break;
    
    case 'ai/patient-analysis':
        if ($method === 'POST') {
            if (empty($data['patient_id'])) apiError('patient_id required', 'MISSING_FIELD');
            
            $aiService = new App\Services\AIService();
            $analysis = $aiService->analyzePatientRecords($data['patient_id']);
            apiResponse($analysis);
        }
        break;
    
    case 'ai/doctor-tasks':
        if ($method === 'POST') {
            if (empty($data['doctor_id'])) apiError('doctor_id required', 'MISSING_FIELD');
            
            $aiService = new App\Services\AIService();
            $tasks = $aiService->generateDoctorTasks($data['doctor_id']);
            apiResponse($tasks);
        }
        break;
    
    case 'ai/hospital-resources':
        if ($method === 'POST') {
            if (empty($data['hospital_id'])) apiError('hospital_id required', 'MISSING_FIELD');
            
            $aiService = new App\Services\AIService();
            $resources = $aiService->analyzeHospitalResources($data['hospital_id']);
            apiResponse($resources);
        }
        break;
    
    // ========== PRODUCTS (E-COMMERCE) ==========
    case 'products':
        if ($method === 'GET') {
            $category = $_GET['category'] ?? null;
            $sql = "SELECT * FROM products WHERE is_active = 1";
            if ($category) {
                $sql .= " AND category_id = ?";
                $result = db_query($sql, [$category], 'i');
            } else {
                $result = db_query($sql);
            }
            $products = [];
            while ($row = $result->fetch_assoc()) {
                $products[] = $row;
            }
            apiResponse($products);
        }
        break;
    
    // ========== STATISTICS ==========
    case 'stats':
        $stats = [
            'total_users' => 0,
            'total_doctors' => 0,
            'total_patients' => 0,
            'total_appointments' => 0,
            'total_products' => 0
        ];
        
        $sql = "SELECT COUNT(*) as count FROM users";
        $result = db_query($sql);
        $stats['total_users'] = $result->fetch_assoc()['count'];
        
        $sql = "SELECT COUNT(*) as count FROM users WHERE role = 'doctor'";
        $result = db_query($sql);
        $stats['total_doctors'] = $result->fetch_assoc()['count'];
        
        $sql = "SELECT COUNT(*) as count FROM users WHERE role = 'patient'";
        $result = db_query($sql);
        $stats['total_patients'] = $result->fetch_assoc()['count'];
        
        $sql = "SELECT COUNT(*) as count FROM appointments";
        $result = db_query($sql);
        $stats['total_appointments'] = $result->fetch_assoc()['count'];
        
        $sql = "SELECT COUNT(*) as count FROM products";
        $result = db_query($sql);
        $stats['total_products'] = $result->fetch_assoc()['count'];
        
        apiResponse($stats);
        break;
    
    // ========== API INFO ==========
    case 'info':
        apiResponse([
            'name' => 'Doccure API',
            'version' => '1.0.0',
            'endpoints' => [
                'users' => 'GET /api/v1?endpoint=users',
                'user' => 'GET /api/v1?endpoint=user&id={id}',
                'appointments' => 'GET/POST /api/v1?endpoint=appointments',
                'ai/xray' => 'POST /api/v1?endpoint=ai/xray',
                'ai/dental' => 'POST /api/v1?endpoint=ai/dental',
                'ai/thermal' => 'POST /api/v1?endpoint=ai/thermal',
                'ai/patient-analysis' => 'POST /api/v1?endpoint=ai/patient-analysis',
                'ai/doctor-tasks' => 'POST /api/v1?endpoint=ai/doctor-tasks',
                'ai/hospital-resources' => 'POST /api/v1?endpoint=ai/hospital-resources',
                'products' => 'GET /api/v1?endpoint=products',
                'stats' => 'GET /api/v1?endpoint=stats'
            ]
        ]);
        break;
    
    default:
        apiError('Endpoint not found', 'INVALID_ENDPOINT', 404);
}
