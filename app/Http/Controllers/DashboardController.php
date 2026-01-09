<?php

namespace App\Http\Controllers;

use Illuminate\Contracts\View\View as ViewContract;

class DashboardController extends Controller
{
    /**
     * Display the dashboard page of logged in users.
     */
    public function show(): ViewContract
    {
        return $this->render('dashboard');
    }
}
