<?php

namespace App\Http\Controllers;

use App\Models\CartItem;
use App\Services\CartService;
use Illuminate\Http\Request;

class CartController extends Controller
{
    public function index(CartService $cartService)
    {
        $cart = $cartService->getCart();
        $cart->load(['items.productVariant.product']);
        $categories = \App\Models\Category::roots()->with('children')->get();

        return view('cart', compact('cart', 'categories'));
    }

    public function update(Request $request, CartService $cartService)
    {
        $request->validate([
            'item_id' => 'required|exists:cart_items,id',
            'quantity' => 'required|integer|min:0|max:10',
        ]);

        $cart = $cartService->getCart();
        $item = $cart->items()->findOrFail($request->item_id);
        $cartService->updateQuantity($item, (int) $request->quantity);

        return redirect()->route('cart')->with('success', 'Cart updated.');
    }

    public function remove(CartItem $item, CartService $cartService)
    {
        $cart = $cartService->getCart();
        if ($item->cart_id !== $cart->id) {
            abort(403);
        }
        $cartService->remove($item);

        return redirect()->route('cart')->with('success', 'Item removed.');
    }
}
