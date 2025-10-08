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
        $latestProducts = Product::where('is_active', true)->latest()->take(8)->get();
        $banners = Banner::where('is_active', true)->orderBy('position')->orderBy('id')->take(3)->get();
        return view('user.home', compact('categories', 'latestProducts', 'banners'));
    }
}


