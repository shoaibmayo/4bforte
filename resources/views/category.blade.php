@extends('layouts.app')

@section('title', $category->name . ' – 4BForte')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <div class="flex flex-col md:flex-row md:items-center md:justify-between gap-4 mb-8">
        <h1 class="text-2xl md:text-3xl font-semibold">{{ $category->name }}</h1>
        @if($category->description)
            <p class="text-neutral-600 max-w-xl">{{ $category->description }}</p>
        @endif
        <form method="GET" class="flex gap-2">
            <input type="hidden" name="sort" value="{{ request('sort') }}">
            <select name="sort" onchange="this.form.submit()" class="px-3 py-2 border border-neutral-300 rounded-lg text-sm focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
                <option value="">Sort by</option>
                <option value="newest" {{ request('sort') === 'newest' ? 'selected' : '' }}>Newest</option>
                <option value="price_asc" {{ request('sort') === 'price_asc' ? 'selected' : '' }}>Price: Low to High</option>
                <option value="price_desc" {{ request('sort') === 'price_desc' ? 'selected' : '' }}>Price: High to Low</option>
            </select>
        </form>
    </div>

    @if($products->isEmpty())
        <p class="text-neutral-500 py-12">No products in this category yet.</p>
    @else
        <div class="grid grid-cols-2 md:grid-cols-3 lg:grid-cols-4 gap-4 md:gap-6">
            @foreach($products as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
        <div class="mt-8">
            {{ $products->links() }}
        </div>
    @endif
</div>
@endsection
