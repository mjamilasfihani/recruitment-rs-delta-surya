<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View as ViewContract;

class WelcomeController extends Controller
{
    /**
     * Display the welcome page of application.
     */
    public function show(): ViewContract
    {
        return $this->render('welcome');
    }
}
