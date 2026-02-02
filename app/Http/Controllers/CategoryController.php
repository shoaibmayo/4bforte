<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use Illuminate\Http\Request;

class CategoryController extends Controller
{
    public function show(string $slug, Request $request)
    {
        $category = Category::where('slug', $slug)->where('is_active', true)->firstOrFail();
        $categories = Category::roots()->with('children')->get();

        $query = $category->products()->with('category');
        if ($request->filled('sort')) {
            match ($request->sort) {
                'price_asc' => $query->orderBy('price'),
                'price_desc' => $query->orderBy('price', 'desc'),
                'newest' => $query->orderBy('created_at', 'desc'),
                default => $query->orderBy('sort_order'),
            };
        } else {
            $query->orderBy('sort_order');
        }
        $products = $query->paginate(12)->withQueryString();

        return view('category', compact('category', 'categories', 'products'));
    }
}
