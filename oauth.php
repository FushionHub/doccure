<?php
// OAuth Social Login Handler
require_once __DIR__ . '/config.php';

$provider = sanitize_input($_GET['provider'] ?? '');
$code = sanitize_input($_GET['code'] ?? '');
$error = sanitize_input($_GET['error'] ?? '');

// OAuth Configuration
$oauth_config = [
    'google' => [
        'client_id' => $_ENV['GOOGLE_CLIENT_ID'] ?? '',
        'client_secret' => $_ENV['GOOGLE_CLIENT_SECRET'] ?? '',
        'redirect_uri' => APP_URL . '/oauth.php?provider=google',
        'auth_url' => 'https://accounts.google.com/o/oauth2/v2/auth',
        'token_url' => 'https://oauth2.googleapis.com/token',
        'user_url' => 'https://www.googleapis.com/oauth2/v2/userinfo',
        'scope' => 'email profile'
    ],
    'linkedin' => [
        'client_id' => $_ENV['LINKEDIN_CLIENT_ID'] ?? '',
        'client_secret' => $_ENV['LINKEDIN_CLIENT_SECRET'] ?? '',
        'redirect_uri' => APP_URL . '/oauth.php?provider=linkedin',
        'auth_url' => 'https://www.linkedin.com/oauth/v2/authorization',
        'token_url' => 'https://www.linkedin.com/oauth/v2/accessToken',
        'user_url' => 'https://api.linkedin.com/v2/me',
        'email_url' => 'https://api.linkedin.com/v2/emailAddress?q=members&projection=(elements*(handle~))',
        'scope' => 'r_liteprofile r_emailaddress'
    ],
    'apple' => [
        'client_id' => $_ENV['APPLE_CLIENT_ID'] ?? '',
        'client_secret' => $_ENV['APPLE_CLIENT_SECRET'] ?? '',
        'redirect_uri' => APP_URL . '/oauth.php?provider=apple',
        'auth_url' => 'https://appleid.apple.com/auth/authorize',
        'token_url' => 'https://appleid.apple.com/auth/token',
        'scope' => 'name email'
    ],
    'microsoft' => [
        'client_id' => $_ENV['MICROSOFT_CLIENT_ID'] ?? '',
        'client_secret' => $_ENV['MICROSOFT_CLIENT_SECRET'] ?? '',
        'redirect_uri' => APP_URL . '/oauth.php?provider=microsoft',
        'auth_url' => 'https://login.microsoftonline.com/common/oauth2/v2.0/authorize',
        'token_url' => 'https://login.microsoftonline.com/common/oauth2/v2.0/token',
        'user_url' => 'https://graph.microsoft.com/v1.0/me',
        'scope' => 'openid profile email'
    ]
];

// Check if provider is valid
if (!isset($oauth_config[$provider])) {
    redirect(APP_URL . '/login.php?error=invalid_provider');
}

$config = $oauth_config[$provider];

// Handle OAuth error
if ($error) {
    redirect(APP_URL . '/login.php?error=' . urlencode($error));
}

// Step 1: Redirect to OAuth provider
if (!$code) {
    $params = [
        'client_id' => $config['client_id'],
        'redirect_uri' => $config['redirect_uri'],
        'response_type' => 'code',
        'scope' => $config['scope']
    ];
    
    if ($provider === 'apple') {
        $params['response_mode'] = 'form_post';
    }
    
    $auth_url = $config['auth_url'] . '?' . http_build_query($params);
    header('Location: ' . $auth_url);
    exit;
}

// Step 2: Exchange code for access token
$token_params = [
    'client_id' => $config['client_id'],
    'client_secret' => $config['client_secret'],
    'code' => $code,
    'redirect_uri' => $config['redirect_uri'],
    'grant_type' => 'authorization_code'
];

$ch = curl_init($config['token_url']);
curl_setopt($ch, CURLOPT_POST, true);
curl_setopt($ch, CURLOPT_POSTFIELDS, http_build_query($token_params));
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, ['Accept: application/json']);
$token_response = curl_exec($ch);
$http_code = curl_getinfo($ch, CURLINFO_HTTP_CODE);
curl_close($ch);

if ($http_code !== 200) {
    error_log("OAuth token error for $provider: " . $token_response);
    redirect(APP_URL . '/login.php?error=token_failed');
}

$token_data = json_decode($token_response, true);
$access_token = $token_data['access_token'] ?? '';

if (!$access_token) {
    redirect(APP_URL . '/login.php?error=no_token');
}

// Step 3: Get user info
$ch = curl_init($config['user_url']);
curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
curl_setopt($ch, CURLOPT_HTTPHEADER, [
    'Authorization: Bearer ' . $access_token,
    'Accept: application/json'
]);
$user_response = curl_exec($ch);
curl_close($ch);

$user_data = json_decode($user_response, true);

// Extract user information based on provider
$email = '';
$first_name = '';
$last_name = '';
$social_id = '';

switch ($provider) {
    case 'google':
        $email = $user_data['email'] ?? '';
        $first_name = $user_data['given_name'] ?? '';
        $last_name = $user_data['family_name'] ?? '';
        $social_id = $user_data['id'] ?? '';
        break;
        
    case 'linkedin':
        // Get email separately for LinkedIn
        $ch = curl_init($config['email_url']);
        curl_setopt($ch, CURLOPT_RETURNTRANSFER, true);
        curl_setopt($ch, CURLOPT_HTTPHEADER, [
            'Authorization: Bearer ' . $access_token,
            'Accept: application/json'
        ]);
        $email_response = curl_exec($ch);
        curl_close($ch);
        $email_data = json_decode($email_response, true);
        $email = $email_data['elements'][0]['handle~']['emailAddress'] ?? '';
        
        $first_name = $user_data['localizedFirstName'] ?? '';
        $last_name = $user_data['localizedLastName'] ?? '';
        $social_id = $user_data['id'] ?? '';
        break;
        
    case 'apple':
        $email = $user_data['email'] ?? '';
        $name_parts = explode(' ', $user_data['name'] ?? '');
        $first_name = $name_parts[0] ?? '';
        $last_name = $name_parts[1] ?? '';
        $social_id = $user_data['sub'] ?? '';
        break;
        
    case 'microsoft':
        $email = $user_data['mail'] ?? $user_data['userPrincipalName'] ?? '';
        $first_name = $user_data['givenName'] ?? '';
        $last_name = $user_data['surname'] ?? '';
        $social_id = $user_data['id'] ?? '';
        break;
}

if (!$email || !$social_id) {
    redirect(APP_URL . '/login.php?error=no_email');
}

// Step 4: Create or login user
$sql = "SELECT * FROM users WHERE email = ?";
$result = db_query($sql, [$email], 's');

if ($result && $result->num_rows > 0) {
    // User exists - login
    $user = $result->fetch_assoc();
    
    // Update social ID
    $column = $provider . '_id';
    $update_sql = "UPDATE users SET $column = ? WHERE id = ?";
    db_query($update_sql, [$social_id, $user['id']], 'si');
    
    // Set session
    session_regenerate_id(true);
    $_SESSION['user_id'] = $user['id'];
    $_SESSION['user_role'] = $user['role'];
    $_SESSION['user_name'] = $user['first_name'] . ' ' . $user['last_name'];
    $_SESSION['user_email'] = $user['email'];
    
    // Log activity
    $log_sql = "INSERT INTO activity_log (user_id, action, ip_address) VALUES (?, ?, ?)";
    db_insert($log_sql, [$user['id'], 'oauth_login_' . $provider, $_SERVER['REMOTE_ADDR'] ?? 'unknown'], 'iss');
    
    // Redirect based on role
    if ($user['role'] === 'admin') {
        redirect(APP_URL . '/admin/dashboard.php');
    } elseif ($user['role'] === 'doctor') {
        redirect(APP_URL . '/doctor-dashboard.php');
    } else {
        redirect(APP_URL . '/patient-dashboard.php');
    }
} else {
    // Create new user
    $column = $provider . '_id';
    $insert_sql = "INSERT INTO users (first_name, last_name, email, $column, role, is_verified, created_at) 
                   VALUES (?, ?, ?, ?, 'patient', 1, NOW())";
    $user_id = db_insert($insert_sql, [$first_name, $last_name, $email, $social_id], 'ssss');
    
    if ($user_id) {
        // Set session
        session_regenerate_id(true);
        $_SESSION['user_id'] = $user_id;
        $_SESSION['user_role'] = 'patient';
        $_SESSION['user_name'] = $first_name . ' ' . $last_name;
        $_SESSION['user_email'] = $email;
        
        // Log activity
        $log_sql = "INSERT INTO activity_log (user_id, action, ip_address) VALUES (?, ?, ?)";
        db_insert($log_sql, [$user_id, 'oauth_registration_' . $provider, $_SERVER['REMOTE_ADDR'] ?? 'unknown'], 'iss');
        
        redirect(APP_URL . '/patient-dashboard.php');
    } else {
        redirect(APP_URL . '/login.php?error=registration_failed');
    }
}
