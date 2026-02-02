<?php

namespace App\Services;

use App\Models\Cart;
use App\Models\CartItem;
use App\Models\ProductVariant;
use Illuminate\Support\Facades\Auth;
use Illuminate\Support\Facades\DB;
use Illuminate\Support\Facades\Session;

class CartService
{
    public function getCart(): Cart
    {
        $cart = $this->resolveCart();
        if (! $cart) {
            $cart = $this->createCart();
        }
        return $cart;
    }

    protected function resolveCart(): ?Cart
    {
        if (Auth::check()) {
            $cart = Auth::user()->cart;
            if ($cart) {
                $this->mergeSessionCartInto($cart);
                return $cart;
            }
            $sessionCart = Cart::where('session_id', $this->sessionId())->first();
            if ($sessionCart) {
                $sessionCart->update(['user_id' => Auth::id(), 'session_id' => null]);
                return $sessionCart->fresh();
            }
            return null;
        }
        return Cart::where('session_id', $this->sessionId())->first();
    }

    protected function createCart(): Cart
    {
        $cart = new Cart;
        if (Auth::check()) {
            $cart->user_id = Auth::id();
        } else {
            $cart->session_id = $this->sessionId();
        }
        $cart->save();
        return $cart;
    }

    protected function sessionId(): string
    {
        if (! Session::has('cart_session_id')) {
            Session::put('cart_session_id', str()->uuid()->toString());
        }
        return Session::get('cart_session_id');
    }

    protected function mergeSessionCartInto(Cart $userCart): void
    {
        $sessionCart = Cart::where('session_id', $this->sessionId())->where('id', '!=', $userCart->id)->first();
        if (! $sessionCart) {
            return;
        }
        foreach ($sessionCart->items as $item) {
            $existing = $userCart->items()->where('product_variant_id', $item->product_variant_id)->first();
            if ($existing) {
                $existing->update(['quantity' => $existing->quantity + $item->quantity]);
            } else {
                $item->update(['cart_id' => $userCart->id]);
            }
        }
        $sessionCart->items()->delete();
        $sessionCart->delete();
    }

    public function add(ProductVariant $variant, int $quantity = 1): CartItem
    {
        $cart = $this->getCart();
        $item = $cart->items()->where('product_variant_id', $variant->id)->first();
        if ($item) {
            $item->increment('quantity', $quantity);
            return $item->fresh();
        }
        return $cart->items()->create([
            'product_variant_id' => $variant->id,
            'quantity' => $quantity,
        ]);
    }

    public function updateQuantity(CartItem $item, int $quantity): bool
    {
        if ($quantity <= 0) {
            return $item->delete();
        }
        return $item->update(['quantity' => $quantity]);
    }

    public function remove(CartItem $item): bool
    {
        return $item->delete();
    }

    public function clear(): void
    {
        $cart = $this->getCart();
        $cart->items()->delete();
    }

    public function itemCount(): int
    {
        $cart = $this->resolveCart();
        return $cart ? $cart->item_count : 0;
    }
}
