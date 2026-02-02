@extends('layouts.app')

@section('title', 'Checkout – 4BForte')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <h1 class="text-2xl font-semibold mb-8">Checkout</h1>

    <form action="{{ route('checkout.store') }}" method="POST" class="grid grid-cols-1 lg:grid-cols-3 gap-8">
        @csrf
        <div class="lg:col-span-2 space-y-6">
            <div class="bg-white border border-neutral-200 rounded-lg p-6">
                <h2 class="font-semibold mb-4">Contact & Shipping</h2>
                <div class="grid grid-cols-1 sm:grid-cols-2 gap-4">
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">First name *</label>
                        <input type="text" name="first_name" value="{{ old('first_name', auth()->user()?->name) }}" required class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
                        @error('first_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Last name *</label>
                        <input type="text" name="last_name" value="{{ old('last_name') }}" required class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
                        @error('last_name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Email *</label>
                        <input type="email" name="email" value="{{ old('email', auth()->user()?->email) }}" required class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
                        @error('email')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Phone</label>
                        <input type="text" name="phone" value="{{ old('phone', auth()->user()?->phone) }}" class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
                        @error('phone')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Address *</label>
                        <input type="text" name="address" value="{{ old('address', auth()->user()?->address) }}" required class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
                        @error('address')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">City *</label>
                        <input type="text" name="city" value="{{ old('city') }}" required class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
                        @error('city')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">State / Province</label>
                        <input type="text" name="state" value="{{ old('state') }}" class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
                        @error('state')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Postal code *</label>
                        <input type="text" name="postal_code" value="{{ old('postal_code') }}" required class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
                        @error('postal_code')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div>
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Country *</label>
                        <select name="country" required class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
                            <option value="US" {{ old('country', 'US') === 'US' ? 'selected' : '' }}>United States</option>
                            <option value="CA" {{ old('country') === 'CA' ? 'selected' : '' }}>Canada</option>
                            <option value="GB" {{ old('country') === 'GB' ? 'selected' : '' }}>United Kingdom</option>
                        </select>
                        @error('country')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                    <div class="sm:col-span-2">
                        <label class="block text-sm font-medium text-neutral-700 mb-1">Order notes</label>
                        <textarea name="notes" rows="2" class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">{{ old('notes') }}</textarea>
                        @error('notes')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
                    </div>
                </div>
            </div>
        </div>
        <div>
            <div class="bg-white border border-neutral-200 rounded-lg p-6 sticky top-24">
                <h2 class="font-semibold mb-4">Order summary</h2>
                <ul class="space-y-2 text-sm mb-4">
                    @foreach($cart->items as $item)
                        @php $v = $item->productVariant; @endphp
                        <li class="flex justify-between">
                            <span>{{ $v->product->name }} ({{ $v->display_name }}) × {{ $item->quantity }}</span>
                            <span>${{ number_format($item->subtotal, 2) }}</span>
                        </li>
                    @endforeach
                </ul>
                <div class="border-t border-neutral-200 pt-4 space-y-1 text-sm">
                    <div class="flex justify-between"><span>Subtotal</span><span>${{ number_format($cart->subtotal, 2) }}</span></div>
                    <div class="flex justify-between text-neutral-500"><span>Shipping</span><span>$9.99 <span class="text-xs">(Free over $75)</span></span></div>
                    <div class="flex justify-between font-semibold pt-2"><span>Total</span><span>${{ number_format($cart->subtotal + ($cart->subtotal >= 75 ? 0 : 9.99), 2) }}</span></div>
                </div>
                <button type="submit" class="mt-6 w-full px-6 py-3 bg-neutral-900 text-white font-medium rounded-lg hover:bg-neutral-800">Place Order</button>
            </div>
        </div>
    </form>
</div>
@endsection
