@extends('layouts.admin')

@section('title', $product->exists ? 'Edit product' : 'New product')

@section('content')
<h1 class="text-2xl font-semibold mb-8">{{ $product->exists ? 'Edit product' : 'New product' }}</h1>
<form action="{{ $product->exists ? route('admin.products.update', $product) : route('admin.products.store') }}" method="POST" enctype="multipart/form-data" class="max-w-2xl space-y-6">
    @csrf
    @if($product->exists) @method('PUT') @endif
    <div>
        <label class="block text-sm font-medium text-neutral-700 mb-1">Category *</label>
        <select name="category_id" required class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
            @foreach($categories as $c)
                <option value="{{ $c->id }}" {{ old('category_id', $product->category_id) == $c->id ? 'selected' : '' }}>{{ $c->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-neutral-700 mb-1">Name *</label>
        <input type="text" name="name" value="{{ old('name', $product->name) }}" required class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-neutral-700 mb-1">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $product->slug) }}" class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
    </div>
    <div>
        <label class="block text-sm font-medium text-neutral-700 mb-1">Description</label>
        <textarea name="description" rows="4" class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">{{ old('description', $product->description) }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-medium text-neutral-700 mb-1">Short description</label>
        <input type="text" name="short_description" value="{{ old('short_description', $product->short_description) }}" class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
    </div>
    <div class="grid grid-cols-2 gap-4">
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Price *</label>
            <input type="number" name="price" step="0.01" value="{{ old('price', $product->price) }}" required class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
        </div>
        <div>
            <label class="block text-sm font-medium text-neutral-700 mb-1">Sale price</label>
            <input type="number" name="sale_price" step="0.01" value="{{ old('sale_price', $product->sale_price) }}" class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
        </div>
    </div>
    <div>
        <label class="block text-sm font-medium text-neutral-700 mb-1">Image</label>
        @if($product->image)
            <p class="text-sm text-neutral-500 mb-1">Current: <img src="{{ Storage::url($product->image) }}" alt="" class="inline w-16 h-16 object-cover rounded"></p>
        @endif
        <input type="file" name="image" accept="image/*" class="w-full px-3 py-2 border border-neutral-300 rounded-lg">
    </div>
    <div>
        <label class="block text-sm font-medium text-neutral-700 mb-1">Sort order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $product->sort_order ?? 0) }}" min="0" class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
    </div>
    <div class="flex gap-6">
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_featured" value="1" {{ old('is_featured', $product->is_featured) ? 'checked' : '' }} class="rounded border-neutral-300">
            <span class="text-sm font-medium text-neutral-700">Featured</span>
        </label>
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $product->is_active ?? true) ? 'checked' : '' }} class="rounded border-neutral-300">
            <span class="text-sm font-medium text-neutral-700">Active</span>
        </label>
    </div>

    <div class="border-t border-neutral-200 pt-6">
        <h2 class="text-lg font-medium mb-4">Variants (size / color / stock)</h2>
        <p class="text-sm text-neutral-500 mb-4">Leave empty to keep existing variants. Add rows with size, color, and stock.</p>
        <div id="variants-container" class="space-y-3">
            @php $variantsData = old('variants', $product->variants->map(fn($v) => ['id' => $v->id, 'size' => $v->size, 'color' => $v->color, 'color_code' => $v->color_code, 'stock' => $v->stock, 'sku' => $v->sku])->toArray()); @endphp
            @forelse($variantsData as $i => $v)
                <div class="flex flex-wrap gap-2 items-center p-3 bg-neutral-50 rounded-lg variant-row">
                    <input type="hidden" name="variants[{{ $i }}][id]" value="{{ $v['id'] ?? '' }}">
                    <input type="text" name="variants[{{ $i }}][size]" value="{{ $v['size'] ?? '' }}" placeholder="Size" class="w-20 px-2 py-1 border border-neutral-300 rounded text-sm">
                    <input type="text" name="variants[{{ $i }}][color]" value="{{ $v['color'] ?? '' }}" placeholder="Color" class="w-24 px-2 py-1 border border-neutral-300 rounded text-sm">
                    <input type="text" name="variants[{{ $i }}][color_code]" value="{{ $v['color_code'] ?? '' }}" placeholder="#hex" class="w-20 px-2 py-1 border border-neutral-300 rounded text-sm">
                    <input type="number" name="variants[{{ $i }}][stock]" value="{{ $v['stock'] ?? 0 }}" min="0" placeholder="Stock" class="w-20 px-2 py-1 border border-neutral-300 rounded text-sm">
                    <input type="text" name="variants[{{ $i }}][sku]" value="{{ $v['sku'] ?? '' }}" placeholder="SKU" class="w-28 px-2 py-1 border border-neutral-300 rounded text-sm">
                </div>
            @empty
                {{-- One empty row for new product --}}
                <div class="flex flex-wrap gap-2 items-center p-3 bg-neutral-50 rounded-lg variant-row">
                    <input type="hidden" name="variants[0][id]" value="">
                    <input type="text" name="variants[0][size]" placeholder="Size" class="w-20 px-2 py-1 border border-neutral-300 rounded text-sm">
                    <input type="text" name="variants[0][color]" placeholder="Color" class="w-24 px-2 py-1 border border-neutral-300 rounded text-sm">
                    <input type="text" name="variants[0][color_code]" placeholder="#hex" class="w-20 px-2 py-1 border border-neutral-300 rounded text-sm">
                    <input type="number" name="variants[0][stock]" value="0" min="0" placeholder="Stock" class="w-20 px-2 py-1 border border-neutral-300 rounded text-sm">
                    <input type="text" name="variants[0][sku]" placeholder="SKU" class="w-28 px-2 py-1 border border-neutral-300 rounded text-sm">
                </div>
            @endforelse
        </div>
        <button type="button" id="add-variant" class="mt-2 text-sm text-neutral-600 hover:text-neutral-900 font-medium">+ Add variant</button>
    </div>

    <div class="flex gap-3 pt-4">
        <button type="submit" class="px-6 py-2 bg-neutral-900 text-white font-medium rounded-lg hover:bg-neutral-800">Save</button>
        <a href="{{ route('admin.products.index') }}" class="px-6 py-2 border border-neutral-300 rounded-lg hover:bg-neutral-50">Cancel</a>
    </div>
</form>
<script>
document.getElementById('add-variant').addEventListener('click', function() {
    const container = document.getElementById('variants-container');
    const i = container.querySelectorAll('.variant-row').length;
    const div = document.createElement('div');
    div.className = 'flex flex-wrap gap-2 items-center p-3 bg-neutral-50 rounded-lg variant-row';
    div.innerHTML = `
        <input type="hidden" name="variants[${i}][id]" value="">
        <input type="text" name="variants[${i}][size]" placeholder="Size" class="w-20 px-2 py-1 border border-neutral-300 rounded text-sm">
        <input type="text" name="variants[${i}][color]" placeholder="Color" class="w-24 px-2 py-1 border border-neutral-300 rounded text-sm">
        <input type="text" name="variants[${i}][color_code]" placeholder="#hex" class="w-20 px-2 py-1 border border-neutral-300 rounded text-sm">
        <input type="number" name="variants[${i}][stock]" value="0" min="0" placeholder="Stock" class="w-20 px-2 py-1 border border-neutral-300 rounded text-sm">
        <input type="text" name="variants[${i}][sku]" placeholder="SKU" class="w-28 px-2 py-1 border border-neutral-300 rounded text-sm">
    `;
    container.appendChild(div);
});
</script>
@endsection
