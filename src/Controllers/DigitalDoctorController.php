<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Services\AIService;

class DigitalDoctorController extends Controller
{
    private $aiService;

    public function __construct()
    {
        $this->aiService = new AIService();
    }

    public function index()
    {
        $this->render('digital-doctor/index');
    }

    public function analyze()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $symptoms = $input['symptoms'] ?? '';
        
        $result = $this->aiService->analyzeSymptoms($symptoms);
        $this->json($result);
    }

    public function chat()
    {
        $input = json_decode(file_get_contents('php://input'), true);
        $message = $input['message'] ?? '';
        
        $response = $this->aiService->chatWithDoctor($message);
        $this->json(['response' => $response]);
    }
}
