@extends('layouts.admin')

@section('title', $category->exists ? 'Edit category' : 'New category')

@section('content')
<h1 class="text-2xl font-semibold mb-8">{{ $category->exists ? 'Edit category' : 'New category' }}</h1>
<form action="{{ $category->exists ? route('admin.categories.update', $category) : route('admin.categories.store') }}" method="POST" class="max-w-xl space-y-6">
    @csrf
    @if($category->exists) @method('PUT') @endif
    <div>
        <label class="block text-sm font-medium text-neutral-700 mb-1">Name *</label>
        <input type="text" name="name" value="{{ old('name', $category->name) }}" required class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
        @error('name')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-neutral-700 mb-1">Slug</label>
        <input type="text" name="slug" value="{{ old('slug', $category->slug) }}" class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
        @error('slug')<p class="text-red-500 text-xs mt-1">{{ $message }}</p>@enderror
    </div>
    <div>
        <label class="block text-sm font-medium text-neutral-700 mb-1">Parent</label>
        <select name="parent_id" class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
            <option value="">None</option>
            @foreach($parents as $p)
                <option value="{{ $p->id }}" {{ old('parent_id', $category->parent_id) == $p->id ? 'selected' : '' }}>{{ $p->name }}</option>
            @endforeach
        </select>
    </div>
    <div>
        <label class="block text-sm font-medium text-neutral-700 mb-1">Description</label>
        <textarea name="description" rows="3" class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">{{ old('description', $category->description) }}</textarea>
    </div>
    <div>
        <label class="block text-sm font-medium text-neutral-700 mb-1">Sort order</label>
        <input type="number" name="sort_order" value="{{ old('sort_order', $category->sort_order ?? 0) }}" min="0" class="w-full px-3 py-2 border border-neutral-300 rounded-lg focus:ring-2 focus:ring-neutral-900 focus:border-transparent">
    </div>
    <div>
        <label class="flex items-center gap-2 cursor-pointer">
            <input type="checkbox" name="is_active" value="1" {{ old('is_active', $category->is_active ?? true) ? 'checked' : '' }} class="rounded border-neutral-300">
            <span class="text-sm font-medium text-neutral-700">Active</span>
        </label>
    </div>
    <div class="flex gap-3">
        <button type="submit" class="px-6 py-2 bg-neutral-900 text-white font-medium rounded-lg hover:bg-neutral-800">Save</button>
        <a href="{{ route('admin.categories.index') }}" class="px-6 py-2 border border-neutral-300 rounded-lg hover:bg-neutral-50">Cancel</a>
    </div>
</form>
@endsection
