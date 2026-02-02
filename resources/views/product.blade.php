@extends('layouts.app')

@section('title', $product->name . ' – 4BForte')

@section('content')
<div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8 py-8">
    <nav class="text-sm text-neutral-500 mb-6">
        <a href="{{ route('home') }}" class="hover:text-neutral-900">Home</a>
        <span class="mx-1">/</span>
        <a href="{{ route('category.show', $product->category->slug) }}" class="hover:text-neutral-900">{{ $product->category->name }}</a>
        <span class="mx-1">/</span>
        <span class="text-neutral-900">{{ $product->name }}</span>
    </nav>

    <div class="grid grid-cols-1 md:grid-cols-2 gap-8 lg:gap-12">
        <div class="aspect-[3/4] bg-neutral-200 rounded-xl overflow-hidden">
            @if($product->image)
                <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover">
            @else
                <div class="w-full h-full flex items-center justify-center text-neutral-400">No image</div>
            @endif
        </div>

        <div>
            @if($product->has_sale)
                <span class="inline-block bg-red-600 text-white text-xs font-medium px-2 py-1 rounded mb-2">Sale</span>
            @endif
            <h1 class="text-2xl md:text-3xl font-semibold text-neutral-900">{{ $product->name }}</h1>
            <div class="flex items-center gap-2 mt-2">
                @if($product->has_sale)
                    <span class="text-xl text-red-600 font-semibold">${{ number_format($product->sale_price, 2) }}</span>
                    <span class="text-neutral-400 line-through">${{ number_format($product->price, 2) }}</span>
                @else
                    <span class="text-xl font-semibold">${{ number_format($product->price, 2) }}</span>
                @endif
            </div>
            @if($product->short_description)
                <p class="mt-4 text-neutral-600">{{ $product->short_description }}</p>
            @endif

            <form action="{{ route('product.add-to-cart') }}" method="POST" class="mt-6">
                @csrf
                @if($product->variants->isNotEmpty())
                    <div class="mb-4">
                        <label class="block text-sm font-medium text-neutral-700 mb-2">Select option</label>
                        <div class="flex flex-wrap gap-2">
                            @foreach($product->variants as $v)
                                @if($v->stock > 0)
                                    <label class="inline-flex items-center gap-2 cursor-pointer border border-neutral-300 rounded-lg px-3 py-2 hover:border-neutral-900 has-[:checked]:border-neutral-900 has-[:checked]:ring-1 has-[:checked]:ring-neutral-900">
                                        <input type="radio" name="variant_id" value="{{ $v->id }}" required class="rounded border-neutral-300">
                                        <span class="text-sm">
                                            @if($v->color_code)
                                                <span class="inline-block w-4 h-4 rounded-full border border-neutral-300 align-middle mr-1" style="background-color: {{ $v->color_code }}"></span>
                                            @endif
                                            {{ $v->display_name }}
                                        </span>
                                    </label>
                                @endif
                            @endforeach
                        </div>
                        @if($product->variants->where('stock', '>', 0)->isEmpty())
                            <p class="text-neutral-500 text-sm">Out of stock.</p>
                        @endif
                    </div>
                @else
                    <p class="text-neutral-500 text-sm mb-4">No variants available.</p>
                @endif

                <div class="flex items-center gap-4 mb-6">
                    <label class="text-sm font-medium text-neutral-700">Quantity</label>
                    <input type="number" name="quantity" value="1" min="1" max="10" class="w-20 px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
                </div>

                <button type="submit" class="w-full md:w-auto px-8 py-3 bg-neutral-900 text-white font-medium rounded-lg hover:bg-neutral-800 transition disabled:opacity-50" {{ $product->variants->isEmpty() ? 'disabled' : '' }}>
                    Add to Cart
                </button>
            </form>

            @if($product->description)
                <div class="mt-8 pt-8 border-t border-neutral-200">
                    <h3 class="font-medium text-neutral-900 mb-2">Description</h3>
                    <div class="text-neutral-600 text-sm prose max-w-none">{{ nl2br(e($product->description)) }}</div>
                </div>
            @endif
        </div>
    </div>

    @if($related->isNotEmpty())
        <section class="mt-16">
            <h2 class="text-xl font-semibold mb-6">You May Also Like</h2>
            <div class="grid grid-cols-2 md:grid-cols-4 gap-4 md:gap-6">
                @foreach($related as $p)
                    @include('partials.product-card', ['product' => $p])
                @endforeach
            </div>
        </section>
    @endif
</div>
@endsection
