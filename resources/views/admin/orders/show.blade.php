@extends('layouts.admin')

@section('title', 'Order ' . $order->order_number)

@section('content')
<div class="flex items-center justify-between mb-8">
    <h1 class="text-2xl font-semibold">Order {{ $order->order_number }}</h1>
    <form action="{{ route('admin.orders.update-status', $order) }}" method="POST" class="flex items-center gap-2">
        @csrf
        @method('PATCH')
        <select name="status" class="px-3 py-2 border border-neutral-300 rounded-lg text-sm focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
            <option value="pending" {{ $order->status === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="processing" {{ $order->status === 'processing' ? 'selected' : '' }}>Processing</option>
            <option value="shipped" {{ $order->status === 'shipped' ? 'selected' : '' }}>Shipped</option>
            <option value="delivered" {{ $order->status === 'delivered' ? 'selected' : '' }}>Delivered</option>
            <option value="cancelled" {{ $order->status === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-neutral-900 text-white text-sm font-medium rounded-lg hover:bg-neutral-800">Update status</button>
    </form>
</div>
<div class="grid grid-cols-1 lg:grid-cols-2 gap-8">
    <div class="bg-white rounded-xl border border-neutral-200 p-6">
        <h2 class="font-semibold mb-4">Customer & shipping</h2>
        <p class="text-sm text-neutral-600">{{ $order->first_name }} {{ $order->last_name }}</p>
        <p class="text-sm text-neutral-600">{{ $order->email }}</p>
        @if($order->phone)<p class="text-sm text-neutral-600">{{ $order->phone }}</p>@endif
        <p class="text-sm text-neutral-600 mt-2">{{ $order->address }}, {{ $order->city }} {{ $order->state }} {{ $order->postal_code }}, {{ $order->country }}</p>
    </div>
    <div class="bg-white rounded-xl border border-neutral-200 p-6">
        <h2 class="font-semibold mb-4">Order summary</h2>
        <ul class="space-y-2 text-sm mb-4">
            @foreach($order->items as $item)
                <li class="flex justify-between">
                    <span>{{ $item->product_name }} ({{ $item->variant_info }}) × {{ $item->quantity }}</span>
                    <span>${{ number_format($item->price * $item->quantity, 2) }}</span>
                </li>
            @endforeach
        </ul>
        <div class="border-t border-neutral-200 pt-4 space-y-1 text-sm">
            <div class="flex justify-between"><span>Subtotal</span><span>${{ number_format($order->subtotal, 2) }}</span></div>
            <div class="flex justify-between"><span>Shipping</span><span>${{ number_format($order->shipping_cost, 2) }}</span></div>
            <div class="flex justify-between font-semibold pt-2"><span>Total</span><span>${{ number_format($order->total, 2) }}</span></div>
        </div>
    </div>
</div>
<a href="{{ route('admin.orders.index') }}" class="inline-block mt-6 text-sm text-neutral-600 hover:text-neutral-900 font-medium">← Back to orders</a>
@endsection
