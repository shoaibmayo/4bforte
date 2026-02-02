@extends('layouts.admin')

@section('title', 'Orders')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <h1 class="text-2xl font-semibold">Orders</h1>
    <form action="{{ route('admin.orders.index') }}" method="GET" class="flex gap-2">
        <input type="text" name="q" value="{{ request('q') }}" placeholder="Order # or email..." class="px-3 py-2 border border-neutral-300 rounded-lg text-sm w-48 focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
        <select name="status" class="px-3 py-2 border border-neutral-300 rounded-lg text-sm focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
            <option value="">All statuses</option>
            <option value="pending" {{ request('status') === 'pending' ? 'selected' : '' }}>Pending</option>
            <option value="processing" {{ request('status') === 'processing' ? 'selected' : '' }}>Processing</option>
            <option value="shipped" {{ request('status') === 'shipped' ? 'selected' : '' }}>Shipped</option>
            <option value="delivered" {{ request('status') === 'delivered' ? 'selected' : '' }}>Delivered</option>
            <option value="cancelled" {{ request('status') === 'cancelled' ? 'selected' : '' }}>Cancelled</option>
        </select>
        <button type="submit" class="px-4 py-2 bg-neutral-200 rounded-lg text-sm font-medium hover:bg-neutral-300">Filter</button>
    </form>
</div>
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
            @foreach($orders as $order)
                <tr class="border-b border-neutral-100 hover:bg-neutral-50">
                    <td class="p-4 font-medium">{{ $order->order_number }}</td>
                    <td class="p-4">{{ $order->email }}</td>
                    <td class="p-4">${{ number_format($order->total, 2) }}</td>
                    <td class="p-4"><span class="px-2 py-1 rounded text-xs bg-neutral-200">{{ $order->status }}</span></td>
                    <td class="p-4">{{ $order->created_at->format('M j, Y H:i') }}</td>
                    <td class="p-4"><a href="{{ route('admin.orders.show', $order) }}" class="text-neutral-900 font-medium hover:underline">View</a></td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $orders->links() }}
</div>
@endsection
