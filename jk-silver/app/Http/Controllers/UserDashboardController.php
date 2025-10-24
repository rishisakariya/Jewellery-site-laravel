<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class UserDashboardController extends Controller
{
    /**
     * Display the user dashboard
     * Note: This controller is already following clean architecture
     * as it only renders a view with no business logic
     */
    public function __invoke(): View
    {
        return view('dashboard.user');
    }
}


