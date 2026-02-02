@extends('layouts.app')

@section('title', 'Cart – 4BForte')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-semibold mb-8">Shopping Cart</h1>

    @if($cart->items->isEmpty())
        <p class="text-neutral-500 py-12">Your cart is empty.</p>
        <a href="{{ route('home') }}" class="inline-block px-6 py-3 bg-neutral-900 text-white font-medium rounded-lg hover:bg-neutral-800">Continue Shopping</a>
    @else

    <div class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        <div class="lg:col-span-2 space-y-4">
            @foreach($cart->items as $item)
                @php $v = $item->productVariant; $p = $v->product; @endphp
                <div class="flex gap-4 p-4 bg-white border border-neutral-200 rounded-lg">
                    <div class="w-24 h-24 flex-shrink-0 bg-neutral-200 rounded overflow-hidden">
                        @if($p->image)
                            <img src="{{ Storage::url($p->image) }}" alt="{{ $p->name }}" class="w-full h-full object-cover">
                        @else
                            <div class="w-full h-full flex items-center justify-center text-neutral-400 text-xs">No image</div>
                        @endif
                    </div>
                    <div class="flex-1 min-w-0">
                        <a href="{{ route('product.show', $p->slug) }}" class="font-medium text-neutral-900 hover:underline">{{ $p->name }}</a>
                        <p class="text-sm text-neutral-500">{{ $v->display_name }}</p>
                        <p class="mt-1 font-medium">${{ number_format($v->price, 2) }}</p>
                    </div>
                    <div class="flex items-center gap-2">
                        <form action="{{ route('cart.update') }}" method="POST" class="flex items-center gap-1">
                            @csrf
                            <input type="hidden" name="item_id" value="{{ $item->id }}">
                            <input type="number" name="quantity" value="{{ $item->quantity }}" min="1" max="10" class="w-14 px-2 py-1 border border-neutral-300 rounded text-sm">
                            <button type="submit" class="text-sm text-neutral-600 hover:text-neutral-900">Update</button>
                        </form>
                        <form action="{{ route('cart.remove', $item) }}" method="POST" onsubmit="return confirm('Remove this item?')">
                            @csrf
                            <button type="submit" class="text-sm text-red-600 hover:text-red-700">Remove</button>
                        </form>
                    </div>
                    <div class="text-right font-medium">${{ number_format($item->subtotal, 2) }}</div>
                </div>
            @endforeach
        </div>
        <div>
            <div class="bg-white border border-neutral-200 rounded-lg p-6 sticky top-24">
                <h2 class="font-semibold text-lg mb-4">Summary</h2>
                <div class="space-y-2 text-sm">
                    <div class="flex justify-between"><span>Subtotal</span><span>${{ number_format($cart->subtotal, 2) }}</span></div>
                    <div class="flex justify-between text-neutral-500"><span>Shipping</span><span>Calculated at checkout</span></div>
                </div>
                <a href="{{ route('checkout') }}" class="mt-6 w-full block text-center px-6 py-3 bg-neutral-900 text-white font-medium rounded-lg hover:bg-neutral-800">Proceed to Checkout</a>
                <a href="{{ route('home') }}" class="mt-3 block text-center text-sm text-neutral-600 hover:text-neutral-900">Continue Shopping</a>
            </div>
        </div>
    </div>
    @endif
</div>
@endsection
