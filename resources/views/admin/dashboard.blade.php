@extends('layouts.admin')

@section('title', 'Dashboard')

@section('content')
<h1 class="text-2xl font-semibold mb-8">Dashboard</h1>
<div class="grid grid-cols-1 md:grid-cols-4 gap-6 mb-12">
    <div class="bg-white rounded-xl border border-neutral-200 p-6">
        <p class="text-sm text-neutral-500">Orders today</p>
        <p class="text-2xl font-semibold mt-1">{{ $stats['orders_today'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-neutral-200 p-6">
        <p class="text-sm text-neutral-500">Total orders</p>
        <p class="text-2xl font-semibold mt-1">{{ $stats['orders_total'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-neutral-200 p-6">
        <p class="text-sm text-neutral-500">Products</p>
        <p class="text-2xl font-semibold mt-1">{{ $stats['products'] }}</p>
    </div>
    <div class="bg-white rounded-xl border border-neutral-200 p-6">
        <p class="text-sm text-neutral-500">Categories</p>
        <p class="text-2xl font-semibold mt-1">{{ $stats['categories'] }}</p>
    </div>
</div>
<h2 class="text-lg font-semibold mb-4">Recent orders</h2>
<div class="bg-white rounded-xl border border-neutral-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-neutral-50 border-b border-neutral-200">
            <tr>
                <th class="text-left p-4 font-medium">Order</th>
                <th class="text-left p-4 font-medium">Customer</th>
                <th class="text-left p-4 font-medium">Total</th>
                <th class="text-left p-4 font-medium">Status</th>
                <th class="text-left p-4 font-medium">Date</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @forelse($recentOrders as $order)
                <tr class="border-b border-neutral-100 hover:bg-neutral-50">
                    <td class="p-4 font-medium">{{ $order->order_number }}</td>
                    <td class="p-4">{{ $order->email }}</td>
                    <td class="p-4">${{ number_format($order->total, 2) }}</td>
                    <td class="p-4"><span class="px-2 py-1 rounded text-xs bg-neutral-200">{{ $order->status }}</span></td>
                    <td class="p-4">{{ $order->created_at->format('M j, Y') }}</td>
                    <td class="p-4"><a href="{{ route('admin.orders.show', $order) }}" class="text-neutral-900 font-medium hover:underline">View</a></td>
                </tr>
            @empty
                <tr><td colspan="6" class="p-8 text-neutral-500 text-center">No orders yet.</td></tr>
            @endforelse
        </tbody>
    </table>
</div>
@endsection
