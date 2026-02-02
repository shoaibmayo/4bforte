@extends('layouts.app')

@section('title', '4BForte – Clothing Brand')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    {{-- Hero --}}
    <section class="relative rounded-2xl overflow-hidden bg-neutral-200 aspect-[21/9] mb-12 flex items-center justify-center">
        <div class="text-center px-4">
            <h1 class="text-4xl md:text-5xl font-semibold tracking-tight text-neutral-900">New Collection</h1>
            <p class="mt-2 text-lg text-neutral-600">Essential pieces for your wardrobe</p>
            <a href="{{ route('category.show', 'men') }}" class="inline-block mt-6 px-6 py-3 bg-neutral-900 text-white font-medium rounded-lg hover:bg-neutral-800 transition">Shop Now</a>
        </div>
    </section>

    {{-- Featured --}}
    <section class="mb-16">
        <h2 class="text-2xl font-semibold mb-6">Featured Products</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            @foreach($featured as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>

    {{-- New Arrivals --}}
    <section>
        <h2 class="text-2xl font-semibold mb-6">New Arrivals</h2>
        <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
            @foreach($newArrivals as $product)
                @include('partials.product-card', ['product' => $product])
            @endforeach
        </div>
    </section>
</div>
@endsection
