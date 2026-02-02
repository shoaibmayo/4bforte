<?php

namespace App\Http\Controllers;

use App\Models\Category;
use App\Models\Product;
use App\Models\ProductVariant;
use App\Services\CartService;
use Illuminate\Http\Request;

class ProductController extends Controller
{
    public function show(string $slug)
    {
        $product = Product::where('slug', $slug)->where('is_active', true)->with(['category', 'variants'])->firstOrFail();
        $categories = Category::roots()->with('children')->get();
        $related = Product::active()->where('category_id', $product->category_id)->where('id', '!=', $product->id)->take(4)->get();

        return view('product', compact('product', 'categories', 'related'));
    }

    public function addToCart(Request $request, CartService $cart)
    {
        $request->validate([
            'variant_id' => 'required|exists:product_variants,id',
            'quantity' => 'required|integer|min:1|max:10',
        ]);

        $variant = ProductVariant::with('product')->findOrFail($request->variant_id);
        if ($variant->stock < $request->quantity) {
            return back()->with('error', 'Not enough stock.');
        }
        $cart->add($variant, (int) $request->quantity);

        return redirect()->route('cart')->with('success', 'Added to cart.');
    }
}
