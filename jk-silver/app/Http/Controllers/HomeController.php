<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\Banner;
use Illuminate\View\View;

class HomeController extends Controller
{
    public function __invoke(): View
    {
        $categories = Category::orderBy('name')->get();
        // Get 12 latest active products (2 rows of 6)
        $latestProducts = Product::where('is_active', true)
            ->with('category')
            ->latest()
            ->take(12)
            ->get();
        $banners = Banner::where('is_active', true)->orderBy('position')->orderBy('id')->take(3)->get();
        return view('user.home', compact('categories', 'latestProducts', 'banners'));
    }
}


