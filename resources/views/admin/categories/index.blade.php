@extends('layouts.admin')

@section('title', 'Categories')

@section('content')
<div class="flex items-center justify-between mb-8">
    <h1 class="text-2xl font-semibold">Categories</h1>
    <a href="{{ route('admin.categories.create') }}" class="px-4 py-2 bg-neutral-900 text-white font-medium rounded-lg hover:bg-neutral-800">Add category</a>
</div>
<div class="bg-white rounded-xl border border-neutral-200 overflow-hidden">
    <table class="w-full text-sm">
        <thead class="bg-neutral-50 border-b border-neutral-200">
            <tr>
                <th class="text-left p-4 font-medium">Name</th>
                <th class="text-left p-4 font-medium">Slug</th>
                <th class="text-left p-4 font-medium">Parent</th>
                <th class="text-left p-4 font-medium">Sort</th>
                <th class="text-left p-4 font-medium">Active</th>
                <th></th>
            </tr>
        </thead>
        <tbody>
            @foreach($categories as $cat)
                <tr class="border-b border-neutral-100 hover:bg-neutral-50">
                    <td class="p-4 font-medium">{{ $cat->name }}</td>
                    <td class="p-4 text-neutral-500">{{ $cat->slug }}</td>
                    <td class="p-4">{{ $cat->parent?->name ?? '—' }}</td>
                    <td class="p-4">{{ $cat->sort_order }}</td>
                    <td class="p-4">{{ $cat->is_active ? 'Yes' : 'No' }}</td>
                    <td class="p-4 flex gap-2">
                        <a href="{{ route('admin.categories.edit', $cat) }}" class="text-neutral-900 font-medium hover:underline">Edit</a>
                        <form action="{{ route('admin.categories.destroy', $cat) }}" method="POST" onsubmit="return confirm('Delete this category?')" class="inline">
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
@endsection
