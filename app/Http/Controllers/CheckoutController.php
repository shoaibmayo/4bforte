<?php

namespace App\Http\Controllers;

use App\Models\Order;
use App\Services\CartService;
use Illuminate\Http\Request;
use Illuminate\Support\Facades\DB;

class CheckoutController extends Controller
{
    public function index(CartService $cartService)
    {
        $cart = $cartService->getCart();
        $cart->load(['items.productVariant.product']);
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }
        $categories = \App\Models\Category::roots()->with('children')->get();

        return view('checkout', compact('cart', 'categories'));
    }

    public function store(Request $request, CartService $cartService)
    {
        $validated = $request->validate([
            'email' => 'required|email',
            'first_name' => 'required|string|max:255',
            'last_name' => 'required|string|max:255',
            'phone' => 'nullable|string|max:50',
            'address' => 'required|string',
            'city' => 'required|string|max:100',
            'state' => 'nullable|string|max:100',
            'postal_code' => 'required|string|max:20',
            'country' => 'required|string|size:2',
            'notes' => 'nullable|string|max:500',
        ]);

        $cart = $cartService->getCart();
        $cart->load(['items.productVariant.product']);
        if ($cart->items->isEmpty()) {
            return redirect()->route('cart')->with('error', 'Your cart is empty.');
        }
        foreach ($cart->items as $item) {
            if ($item->productVariant->stock < $item->quantity) {
                return redirect()->route('cart')->with('error', $item->productVariant->product->name . ' (' . $item->productVariant->display_name . ') has insufficient stock.');
            }
        }

        $subtotal = $cart->subtotal;
        $shippingCost = $subtotal >= 75 ? 0 : 9.99;
        $tax = 0;
        $total = $subtotal + $shippingCost + $tax;

        DB::beginTransaction();
        try {
            $order = Order::create([
                'order_number' => Order::generateOrderNumber(),
                'user_id' => auth()->id(),
                'email' => $validated['email'],
                'phone' => $validated['phone'] ?? null,
                'first_name' => $validated['first_name'],
                'last_name' => $validated['last_name'],
                'address' => $validated['address'],
                'city' => $validated['city'],
                'state' => $validated['state'] ?? null,
                'postal_code' => $validated['postal_code'],
                'country' => $validated['country'],
                'subtotal' => $subtotal,
                'shipping_cost' => $shippingCost,
                'tax' => $tax,
                'total' => $total,
                'status' => 'pending',
                'notes' => $validated['notes'] ?? null,
            ]);

            foreach ($cart->items as $item) {
                $variant = $item->productVariant;
                $product = $variant->product;
                $order->items()->create([
                    'product_id' => $product->id,
                    'product_variant_id' => $variant->id,
                    'product_name' => $product->name,
                    'variant_info' => $variant->display_name,
                    'sku' => $variant->sku,
                    'quantity' => $item->quantity,
                    'price' => $variant->price,
                ]);
                $variant->decrement('stock', $item->quantity);
            }

            $cartService->clear();
            DB::commit();
        } catch (\Throwable $e) {
            DB::rollBack();
            throw $e;
        }

        return redirect()->route('checkout.confirmation', $order)->with('success', 'Order placed successfully.');
    }

    public function confirmation(Order $order)
    {
        if ($order->user_id && $order->user_id !== auth()->id()) {
            abort(403);
        }
        $order->load('items');
        $categories = \App\Models\Category::roots()->with('children')->get();

        return view('checkout-confirmation', compact('order', 'categories'));
    }
}
