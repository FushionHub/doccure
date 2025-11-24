<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Services\DeviceService;

class DeviceController extends Controller
{
    private $deviceService;

    public function __construct()
    {
        $this->deviceService = new DeviceService();
    }

    public function index()
    {
        $userId = $_SESSION['user_id'] ?? null;
        
        if (!$userId) {
            header('Location: /login');
            exit;
        }

        $devices = $this->deviceService->getUserDevices($userId);
        $this->render('devices/index', ['devices' => $devices]);
    }

    public function deactivate()
    {
        $userId = $_SESSION['user_id'] ?? null;
        $deviceId = $_POST['device_id'] ?? null;

        if (!$userId || !$deviceId) {
            $this->json(['error' => 'Invalid request']);
            return;
        }

        $this->deviceService->deactivateDevice($userId, $deviceId);
        $this->json(['status' => 'success']);
    }
}
