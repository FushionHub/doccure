<?php

namespace App\Controllers;

use App\Core\Controller;
use App\Models\Specialty;
use App\Models\Doctor;
use App\Models\Feature;

class HomeController extends Controller
{
    public function index()
    {
        $specialtyModel = new Specialty();
        $doctorModel = new Doctor();
        $featureModel = new Feature();

        try {
            $specialties = $specialtyModel->getAll();
            $doctors = $doctorModel->getFeatured(8);
            $features = $featureModel->getActive();
        } catch (\Exception $e) {
            $specialties = [];
            $doctors = [];
            $features = [];
            // Log error
        }

        $this->render('home', [
            'specialties' => $specialties,
            'doctors' => $doctors,
            'features' => $features
        ]);
    }
}
