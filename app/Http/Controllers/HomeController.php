<?php

namespace App\Http\Controllers;

use App\Models\Product;
use App\Models\Category;
use App\Models\Service;
use App\Models\Gallery;

class HomeController extends Controller
{
    public function index()
    {
        $featuredProducts = Product::with(['category', 'primaryImage'])
            ->where('is_featured', true)
            ->where('is_active', true)
            ->take(6)
            ->get();

        $categories = Category::where('is_active', true)->take(4)->get();
        
        return view('frontend.home', compact('featuredProducts', 'categories'));
    }
}
