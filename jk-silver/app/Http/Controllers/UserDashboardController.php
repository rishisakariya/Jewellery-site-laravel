<?php

namespace App\Http\Controllers;

use Illuminate\View\View;

class UserDashboardController extends Controller
{
    public function __invoke(): View
    {
        return view('dashboard.user');
    }
}


