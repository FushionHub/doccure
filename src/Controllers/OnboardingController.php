<?php

namespace App\Controllers;

use App\Core\Controller;

class OnboardingController extends Controller
{
    public function index()
    {
        $this->render('onboarding/index');
    }

    public function complete()
    {
        // Set session flag or update user profile
        $_SESSION['onboarding_complete'] = true;
        header('Location: /');
        exit;
    }
}
