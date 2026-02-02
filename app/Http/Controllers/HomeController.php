<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;

class HomeController extends Controller
{
    public function __invoke()
    {
        $categories = Category::roots()->with('children')->get();
        $featured = Product::with('category')->featured()->take(8)->get();
        $newArrivals = Product::active()->latest()->take(8)->get();

        return view('home', compact('categories', 'featured', 'newArrivals'));
    }
}
