<?php

namespace App\Controllers;

use Core\IoTManager;
use Core\Auth;
use Core\View;
use Core\CSRF;

class IoTController extends Controller
{
    private $iotManager;

    public function __construct()
    {
        parent::__construct();
        $this->iotManager = IoTManager::getInstance();
    }

    /**
     * IoT devices page
     */
    public function devices()
    {
        $user = Auth::user();
        $devices = [];
        
        if ($user) {
            $devices = $this->iotManager->getUserDevices($user->id);
        }

        View::render('iot/devices', [
            'title' => 'IoT Cihazlar',
            'user' => $user,
            'devices' => $devices,
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Akıllı evcil hayvan cihazları'
        ]);
    }

    /**
     * IoT dashboard
     */
    public function dashboard()
    {
        $user = Auth::user();
        $dashboardData = [];
        
        if ($user) {
            $dashboardData = $this->iotManager->getDashboardData($user->id);
        }

        View::render('iot/dashboard', [
            'title' => 'IoT Dashboard',
            'user' => $user,
            'dashboardData' => $dashboardData,
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'IoT cihaz yönetim paneli'
        ]);
    }

    /**
     * Connect new device
     */
    public function connectDevice()
    {
        if (!Auth::check()) {
            $this->json(['error' => 'Authentication required'], 401);
            return;
        }

        CSRF::verifyToken();

        $deviceName = $_POST['device_name'] ?? '';
        $deviceType = $_POST['device_type'] ?? '';
        $deviceSerial = $_POST['device_serial'] ?? '';

        if (empty($deviceName) || empty($deviceType)) {
            $this->json(['error' => 'Device name and type are required'], 400);
            return;
        }

        try {
            $deviceId = $this->iotManager->connectDevice(
                Auth::user()->id,
                $deviceName,
                $deviceType,
                $deviceSerial
            );

            $this->json([
                'success' => true,
                'device_id' => $deviceId,
                'message' => 'Device connected successfully'
            ]);
        } catch (\Exception $e) {
            $this->json(['error' => $e->getMessage()], 500);
        }
    }

    /**
     * Get device data
     */
    public function getDeviceData($deviceId)
    {
        if (!Auth::check()) {
            $this->json(['error' => 'Authentication required'], 401);
            return;
        }

        $data = $this->iotManager->getDeviceData($deviceId, Auth::user()->id);
        $this->json(['success' => true, 'data' => $data]);
    }
}
