@extends('layouts.admin')

@section('title', 'Products')

@section('content')
<div class="flex flex-col sm:flex-row sm:items-center sm:justify-between gap-4 mb-8">
    <h1 class="text-2xl font-semibold">Products</h1>
    <div class="flex flex-wrap items-center gap-4">
        <form action="{{ route('admin.products.index') }}" method="GET" class="flex gap-2">
            <input type="text" name="q" value="{{ request('q') }}" placeholder="Search..." class="px-3 py-2 border border-neutral-300 rounded-lg text-sm w-48 focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
            <select name="category" class="px-3 py-2 border border-neutral-300 rounded-lg text-sm focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
                <option value="">All categories</option>
                @foreach($categories as $c)
                    <option value="{{ $c->id }}" {{ request('category') == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
                @endforeach
            </select>
            <button type="submit" class="px-4 py-2 bg-neutral-200 rounded-lg text-sm font-medium hover:bg-neutral-300">Filter</button>
        </form>
        <a href="{{ route('admin.products.create') }}" class="px-4 py-2 bg-neutral-900 text-white font-medium rounded-lg hover:bg-neutral-800">Add product</a>
    </div>
</div>
<div class="bg-white rounded-xl border border-neutral-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-neutral-50 border-b border-neutral-200">
            <tr>
                <th class="text-left p-4 font-medium">Product</th>
                <th class="text-left p-4 font-medium">Category</th>
                <th class="text-left p-4 font-medium">Price</th>
                <th class="text-left p-4 font-medium">Status</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($products as $p)
                <tr class="border-b border-neutral-100 hover:bg-neutral-50">
                    <td class="p-4">
                        <div class="flex items-center gap-3">
                            <div class="w-12 h-12 bg-neutral-200 rounded overflow-hidden flex-shrink-0">
                                @if($p->image)
                                    <img src="{{ Storage::url($p->image) }}" alt="" class="w-full h-full object-cover">
                                @endif
                            </div>
                            <span class="font-medium">{{ $p->name }}</span>
                        </div>
                    </td>
                    <td class="p-4 text-neutral-500">{{ $p->category->name }}</td>
                    <td class="p-4">${{ number_format($p->price, 2) }} @if($p->sale_price)<span class="text-red-600">${{ number_format($p->sale_price, 2) }}</span>@endif</td>
                    <td class="p-4">{{ $p->is_active ? 'Active' : 'Draft' }}</td>
                    <td class="p-4">
                        <a href="{{ route('admin.products.edit', $p) }}" class="text-neutral-900 font-medium hover:underline">Edit</a>
                        <form action="{{ route('admin.products.destroy', $p) }}" method="POST" onsubmit="return confirm('Delete this product?')" class="inline ml-2">
                            @csrf
                            @method('DELETE')
                            <button type="submit" class="text-red-600 hover:underline">Delete</button>
                        </form>
                    </td>
                </tr>
            @endforeach
        </tbody>
    </table>
</div>
<div class="mt-4">
    {{ $products->links() }}
</div>
@endsection
