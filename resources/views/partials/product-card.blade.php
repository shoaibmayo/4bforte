<a href="{{ route('product.show', $product->slug) }}" class="group block relative">
    <div class="aspect-[3/4] bg-neutral-200 rounded-lg overflow-hidden mb-2 relative">
        @if($product->image)
            <img src="{{ Storage::url($product->image) }}" alt="{{ $product->name }}" class="w-full h-full object-cover group-hover:scale-105 transition duration-300">
        @else
            <div class="w-full h-full flex items-center justify-center text-neutral-400 text-sm">No image</div>
        @endif
        @if($product->has_sale)
            <span class="absolute top-2 left-2 bg-red-600 text-white text-xs font-medium px-2 py-1 rounded">Sale</span>
        @endif
    </div>
    <h3 class="font-medium text-neutral-900 group-hover:underline truncate">{{ $product->name }}</h3>
    <div class="flex items-center gap-2 mt-0.5">
        @if($product->has_sale)
            <span class="text-red-600 font-medium">${{ number_format($product->sale_price, 2) }}</span>
            <span class="text-neutral-400 text-sm line-through">${{ number_format($product->price, 2) }}</span>
        @else
            <span class="font-medium">${{ number_format($product->price, 2) }}</span>
        @endif
    </div>
</a>
