<?php

namespace App\Controllers;

use Core\VRARManager;
use Core\Auth;
use Core\View;

class VRARController extends Controller
{
    private $vrArManager;

    public function __construct()
    {
        parent::__construct();
        $this->vrArManager = VRARManager::getInstance();
    }

    /**
     * VR/AR experience page
     */
    public function experience()
    {
        View::render('vr-ar/experience', [
            'title' => 'VR/AR Deneyimi',
            'user' => Auth::user(),
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Sanal gerçeklik ve artırılmış gerçeklik deneyimi'
        ]);
    }

    /**
     * 3D models page
     */
    public function models3d()
    {
        $models = $this->vrArManager->getAvailableModels();
        
        View::render('vr-ar/3d-models', [
            'title' => '3D Modeller',
            'user' => Auth::user(),
            'models' => $models,
            'site_name' => 'PetShop Marketplace',
            'site_description' => '3D pet modelleri ve sanal deneyimler'
        ]);
    }

    /**
     * Virtual adoption page
     */
    public function virtualAdoption()
    {
        View::render('vr-ar/virtual-adoption', [
            'title' => 'Sanal Evlat Edinme',
            'user' => Auth::user(),
            'site_name' => 'PetShop Marketplace',
            'site_description' => 'Sanal pet evlat edinme deneyimi'
        ]);
    }
}
