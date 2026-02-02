<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', 'Admin') – 4BForte</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Instrument Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } } }</script>
    @endif
</head>
<body class="bg-neutral-100 text-neutral-900 antialiased font-sans min-h-screen">
    <div class="flex">
        <aside class="w-64 min-h-screen bg-neutral-900 text-neutral-300 flex flex-col">
            <div class="p-4 border-b border-neutral-800">
                <a href="{{ route('admin.dashboard') }}" class="text-lg font-semibold text-white">4BForte Admin</a>
            </div>
            <nav class="p-4 space-y-1">
                <a href="{{ route('admin.dashboard') }}" class="block px-3 py-2 rounded-lg hover:bg-neutral-800 {{ request()->routeIs('admin.dashboard') ? 'bg-neutral-800 text-white' : '' }}">Dashboard</a>
                <a href="{{ route('admin.categories.index') }}" class="block px-3 py-2 rounded-lg hover:bg-neutral-800 {{ request()->routeIs('admin.categories.*') ? 'bg-neutral-800 text-white' : '' }}">Categories</a>
                <a href="{{ route('admin.products.index') }}" class="block px-3 py-2 rounded-lg hover:bg-neutral-800 {{ request()->routeIs('admin.products.*') ? 'bg-neutral-800 text-white' : '' }}">Products</a>
                <a href="{{ route('admin.orders.index') }}" class="block px-3 py-2 rounded-lg hover:bg-neutral-800 {{ request()->routeIs('admin.orders.*') ? 'bg-neutral-800 text-white' : '' }}">Orders</a>
            </nav>
            <div class="mt-auto p-4 border-t border-neutral-800">
                <a href="{{ route('home') }}" class="block px-3 py-2 rounded-lg hover:bg-neutral-800 text-sm">View Store</a>
                <form action="{{ route('logout') }}" method="POST" class="mt-2">
                    @csrf
                    <button type="submit" class="block w-full text-left px-3 py-2 rounded-lg hover:bg-neutral-800 text-sm">Logout</button>
                </form>
            </div>
        </aside>
        <main class="flex-1 p-8">
            @if(session('success'))
                <p class="mb-4 text-sm text-green-600 bg-green-50 px-4 py-2 rounded-lg inline-block">{{ session('success') }}</p>
            @endif
            @if(session('error'))
                <p class="mb-4 text-sm text-red-600 bg-red-50 px-4 py-2 rounded-lg inline-block">{{ session('error') }}</p>
            @endif
            @yield('content')
        </main>
    </div>
</body>
</html>
