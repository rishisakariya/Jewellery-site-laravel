<?php

namespace App\Http\Controllers;

use App\Services\HomeService;
use Illuminate\View\View;

class HomeController extends Controller
{
    protected HomeService $homeService;

    public function __construct(HomeService $homeService)
    {
        $this->homeService = $homeService;
    }
    public function __invoke(): View
    {
        $data = $this->homeService->getHomePageData();
        
        return view('user.home', [
            'categories' => $data['categories'],
            'latestProducts' => $data['latestProducts'],
            'banners' => $data['banners']
        ]);
    }
}


