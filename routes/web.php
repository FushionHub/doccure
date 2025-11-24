<?php

use App\Controllers\HomeController;
use App\Controllers\DigitalDoctorController;
use App\Controllers\LegacyController;

$router->get('/', [HomeController::class, 'index']);
$router->get('/home', [HomeController::class, 'index']);
$router->get('/index.php', [HomeController::class, 'index']);

$router->get('/digital-doctor', [DigitalDoctorController::class, 'index']);
$router->post('/digital-doctor/analyze', [DigitalDoctorController::class, 'analyze']);
$router->post('/digital-doctor/chat', [DigitalDoctorController::class, 'chat']);

use App\Controllers\OnboardingController;
$router->get('/onboarding', [OnboardingController::class, 'index']);
$router->get('/onboarding/complete', [OnboardingController::class, 'complete']);

use App\Controllers\BlogController;
$router->get('/blog', [BlogController::class, 'index']);
$router->get('/blog/{slug}', [BlogController::class, 'show']);

use App\Controllers\DoctorPlanController;
$router->get('/doctor/plans', [DoctorPlanController::class, 'index']);
$router->post('/doctor/subscribe', [DoctorPlanController::class, 'subscribe']);

use App\Controllers\AdminCMSController;
$router->get('/admin/cms', [AdminCMSController::class, 'dashboard']);
$router->get('/admin/users', [AdminCMSController::class, 'manageUsers']);

use App\Controllers\PharmacyController;
$router->get('/pharmacy', [PharmacyController::class, 'index']);
$router->post('/pharmacy/add-to-cart', [PharmacyController::class, 'addToCart']);

use App\Controllers\ApiController;
$router->get('/api/v1', [ApiController::class, 'index']);
$router->get('/api/v1/doctors', [ApiController::class, 'doctors']);
$router->get('/api/v1/appointments', [ApiController::class, 'appointments']);
$router->post('/api/v1/contact', [ApiController::class, 'contact']);
$router->post('/api/v1/ambulance/book', [ApiController::class, 'bookAmbulance']);
$router->post('/api/v1/call/initiate', [ApiController::class, 'initiateCall']);
$router->post('/api/v1/therapy', [ApiController::class, 'therapy']);
$router->post('/api/v1/dentist', [ApiController::class, 'dentist']);

use App\Controllers\ContactController;
$router->get('/contact', [ContactController::class, 'index']);
$router->post('/contact/submit', [ContactController::class, 'submit']);

use App\Controllers\CallController;
$router->get('/call/voice', [CallController::class, 'voiceCall']);
$router->get('/call/video', [CallController::class, 'videoCall']);
$router->post('/call/initiate', [CallController::class, 'initiateCall']);
$router->post('/call/end', [CallController::class, 'endCall']);

use App\Controllers\AmbulanceController;
$router->get('/ambulance/book', [AmbulanceController::class, 'book']);
$router->post('/ambulance/book', [AmbulanceController::class, 'store']);

use App\Controllers\TherapyController;
$router->get('/therapy', [TherapyController::class, 'index']);
$router->post('/therapy/start', [TherapyController::class, 'startSession']);
$router->post('/therapy/chat', [TherapyController::class, 'chat']);

use App\Controllers\SubscriptionController;
$router->get('/subscriptions/plans', [SubscriptionController::class, 'plans']);
$router->post('/subscriptions/subscribe', [SubscriptionController::class, 'subscribe']);
$router->get('/subscriptions/my-subscription', [SubscriptionController::class, 'mySubscription']);

use App\Controllers\ServicePricingController;
$router->get('/pricing', [ServicePricingController::class, 'index']);
$router->post('/pricing/add', [ServicePricingController::class, 'add']);
$router->post('/pricing/update', [ServicePricingController::class, 'update']);

use App\Controllers\ProductManagementController;
$router->get('/products/manage', [ProductManagementController::class, 'index']);
$router->post('/products/add', [ProductManagementController::class, 'add']);
$router->post('/products/upload-image', [ProductManagementController::class, 'uploadImage']);

use App\Controllers\DeviceController;
$router->get('/devices', [DeviceController::class, 'index']);
$router->post('/devices/deactivate', [DeviceController::class, 'deactivate']);

// Call notification routes
$router->get('/call/notifications', [CallController::class, 'getNotifications']);
$router->post('/call/notifications/read', [CallController::class, 'markNotificationRead']);

use App\Controllers\PatientTimelineController;
$router->get('/timeline', [PatientTimelineController::class, 'index']);
$router->post('/timeline/add', [PatientTimelineController::class, 'addEvent']);

use App\Controllers\VoiceController;
$router->post('/voice/upload', [VoiceController::class, 'uploadVoiceNote']);
$router->post('/voice/transcribe', [VoiceController::class, 'transcribeVoice']);
$router->post('/voice/command', [VoiceController::class, 'processVoiceCommand']);

use App\Controllers\AIBlogController;
$router->post('/ai-blog/generate', [AIBlogController::class, 'generate']);
$router->post('/ai-blog/publish', [AIBlogController::class, 'publish']);

use App\Controllers\AuthController;
$router->post('/auth/login-otp', [AuthController::class, 'loginWithOTP']);
$router->post('/auth/verify-otp', [AuthController::class, 'verifyOTP']);
$router->post('/auth/verify-2fa', [AuthController::class, 'verify2FA']);
$router->post('/auth/enable-2fa', [AuthController::class, 'enable2FA']);
$router->post('/auth/enroll-face', [AuthController::class, 'enrollFacialRecognition']);
$router->post('/auth/verify-face', [AuthController::class, 'verifyFacialRecognition']);
$router->get('/login-face', function() { (new \App\Core\View())->render('auth/facial-login'); });

use App\Controllers\SocialController;
$router->get('/social/feed', [SocialController::class, 'feed']);
$router->post('/social/post', [SocialController::class, 'createPost']);
$router->post('/social/message', [SocialController::class, 'sendMessage']);
$router->get('/social/messages', [SocialController::class, 'getMessages']);
$router->post('/social/add-friend', [SocialController::class, 'addFriend']);
$router->post('/social/accept-friend', [SocialController::class, 'acceptFriend']);

use App\Controllers\LocationController;
$router->post('/location/update', [LocationController::class, 'updateLocation']);
$router->get('/location/nearby-hospitals', [LocationController::class, 'findNearbyHospitals']);
$router->post('/location/emergency-share', [LocationController::class, 'shareEmergencyLocation']);
$router->get('/location/directions', [LocationController::class, 'getDirections']);
$router->get('/map', function() { (new \App\Core\View())->render('location/map'); });

use App\Controllers\ChatController;
$router->get('/chat', [ChatController::class, 'index']);
$router->post('/chat/send', [ChatController::class, 'send']);

use App\Controllers\CameraController;
$router->get('/camera/session', [CameraController::class, 'session']);
$router->post('/camera/start-session', [CameraController::class, 'startSession']);
$router->post('/camera/end-session', [CameraController::class, 'endSession']);

use App\Controllers\HospitalController;
$router->get('/hospital/register', [HospitalController::class, 'register']);
$router->post('/hospital/register', [HospitalController::class, 'store']);
$router->get('/hospital/dashboard', [HospitalController::class, 'dashboard']);

// Legacy Routes
$router->get('/admin/{page}', [LegacyController::class, 'handleAdmin']);
$router->get('/{page}', [LegacyController::class, 'handle']);
$router->post('/{page}', [LegacyController::class, 'handle']);
