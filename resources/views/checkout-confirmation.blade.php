@extends('layouts.app')

@section('title', 'Order Confirmation – 4BForte')

@section('content')
<div class="max-w-2xl mx-auto px-4 sm:px-6 lg:px-8 py-12">
    <div class="bg-white border border-neutral-200 rounded-xl p-8 text-center">
        <h1 class="text-2xl font-semibold text-neutral-900 mb-2">Thank you for your order</h1>
        <p class="text-neutral-600 mb-6">Order number: <strong>{{ $order->order_number }}</strong></p>
        <p class="text-sm text-neutral-500 mb-8">We've sent a confirmation to {{ $order->email }}.</p>
        <div class="text-left bg-neutral-50 rounded-lg p-6 mb-8">
            <h2 class="font-medium mb-3">Order details</h2>
            <ul class="space-y-2 text-sm">
                @foreach($order->items as $item)
                    <li class="flex justify-between"><span>{{ $item->product_name }} ({{ $item->variant_info }}) × {{ $item->quantity }}</span><span>${{ number_format($item->price * $item->quantity, 2) }}</span></li>
                @endforeach
            </ul>
            <div class="border-t border-neutral-200 mt-4 pt-4 flex justify-between font-medium"><span>Total</span><span>${{ number_format($order->total, 2) }}</span></div>
        </div>
        <a href="{{ route('home') }}" class="inline-block px-6 py-3 bg-neutral-900 text-white font-medium rounded-lg hover:bg-neutral-800">Continue Shopping</a>
    </div>
</div>
@endsection
