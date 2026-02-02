<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <meta name="csrf-token" content="{{ csrf_token() }}">
    <title>@yield('title', '4BForte – Clothing Brand')</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Instrument Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } } }</script>
    @endif
    @stack('styles')
</head>
<body class="bg-neutral-50 text-neutral-900 antialiased font-sans min-h-screen flex flex-col">
    <header class="sticky top-0 z-50 bg-white border-b border-neutral-200">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="flex items-center justify-between h-16">
                <a href="{{ route('home') }}" class="text-xl font-semibold tracking-tight">4BForte</a>
                <nav class="hidden md:flex items-center gap-8">
                    @foreach($navCategories ?? [] as $cat)
                        @if($cat->children->isEmpty())
                            <a href="{{ route('category.show', $cat->slug) }}" class="text-sm font-medium text-neutral-600 hover:text-neutral-900">{{ $cat->name }}</a>
                        @else
                            <div class="relative group">
                                <button class="text-sm font-medium text-neutral-600 hover:text-neutral-900 flex items-center gap-1">
                                    {{ $cat->name }}
                                    <svg class="w-4 h-4" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M19 9l-7 7-7-7" /></svg>
                                </button>
                                <div class="absolute top-full left-0 pt-2 opacity-0 invisible group-hover:opacity-100 group-hover:visible transition-all">
                                    <div class="bg-white border border-neutral-200 rounded-lg shadow-lg py-2 min-w-[180px]">
                                        <a href="{{ route('category.show', $cat->slug) }}" class="block px-4 py-2 text-sm hover:bg-neutral-50">All {{ $cat->name }}</a>
                                        @foreach($cat->children as $child)
                                            <a href="{{ route('category.show', $child->slug) }}" class="block px-4 py-2 text-sm text-neutral-600 hover:bg-neutral-50">{{ $child->name }}</a>
                                        @endforeach
                                    </div>
                                </div>
                            </div>
                        @endif
                    @endforeach
                </nav>
                <div class="flex items-center gap-4">
                    @auth
                        @if(auth()->user()->is_admin)
                            <a href="{{ route('admin.dashboard') }}" class="text-sm text-neutral-600 hover:text-neutral-900">Admin</a>
                        @endif
                        <form action="{{ route('logout') }}" method="POST" class="inline">
                            @csrf
                            <button type="submit" class="text-sm text-neutral-600 hover:text-neutral-900">Logout</button>
                        </form>
                    @else
                        <a href="{{ route('login') }}" class="text-sm text-neutral-600 hover:text-neutral-900">Login</a>
                        <a href="{{ route('register') }}" class="text-sm text-neutral-600 hover:text-neutral-900">Register</a>
                    @endauth
                    <a href="{{ route('cart') }}" class="relative p-2 text-neutral-600 hover:text-neutral-900">
                        <svg class="w-6 h-6" fill="none" stroke="currentColor" viewBox="0 0 24 24"><path stroke-linecap="round" stroke-linejoin="round" stroke-width="2" d="M16 11V7a4 4 0 00-8 0v4M5 9h14l1 12H4L5 9z" /></svg>
                        @if(($cartCount ?? 0) > 0)
                            <span class="absolute -top-0.5 -right-0.5 bg-neutral-900 text-white text-xs w-4 h-4 rounded-full flex items-center justify-center">{{ $cartCount }}</span>
                        @endif
                    </a>
                </div>
            </div>
        </div>
    </header>

    @if(session('success'))
        <div class="max-w-7xl mx-auto px-4 py-2">
            <p class="text-sm text-green-600 bg-green-50 px-4 py-2 rounded-lg">{{ session('success') }}</p>
        </div>
    @endif
    @if(session('error'))
        <div class="max-w-7xl mx-auto px-4 py-2">
            <p class="text-sm text-red-600 bg-red-50 px-4 py-2 rounded-lg">{{ session('error') }}</p>
        </div>
    @endif

    <main class="flex-1">
        @yield('content')
    </main>

    <footer class="bg-neutral-900 text-neutral-300 py-12 mt-16">
        <div class="max-w-7xl mx-auto px-4 sm:px-6 lg:px-8">
            <div class="grid grid-cols-1 md:grid-cols-4 gap-8">
                <div>
                    <span class="text-white font-semibold">4BForte</span>
                    <p class="mt-2 text-sm">Quality clothing for everyday life.</p>
                </div>
                <div>
                    <h4 class="text-white font-medium mb-3">Shop</h4>
                    @foreach($navCategories ?? [] as $cat)
                        <a href="{{ route('category.show', $cat->slug) }}" class="block text-sm hover:text-white mb-1">{{ $cat->name }}</a>
                    @endforeach
                </div>
                <div>
                    <h4 class="text-white font-medium mb-3">Help</h4>
                    <a href="{{ route('docs.index') }}" class="block text-sm hover:text-white mb-1">Documentation</a>
                    <a href="#" class="block text-sm hover:text-white mb-1">Shipping</a>
                    <a href="#" class="block text-sm hover:text-white mb-1">Returns</a>
                    <a href="#" class="block text-sm hover:text-white mb-1">Contact</a>
                </div>
                <div>
                    <h4 class="text-white font-medium mb-3">Newsletter</h4>
                    <p class="text-sm mb-2">Subscribe for updates and offers.</p>
                    <form class="flex gap-2">
                        <input type="email" placeholder="Your email" class="flex-1 px-3 py-2 bg-neutral-800 border border-neutral-700 rounded text-sm focus:outline-none focus:ring-1 focus:ring-white">
                        <button type="submit" class="px-4 py-2 bg-white text-neutral-900 text-sm font-medium rounded hover:bg-neutral-100">Subscribe</button>
                    </form>
                </div>
            </div>
            <div class="border-t border-neutral-800 mt-8 pt-8 text-sm text-neutral-500 text-center">
                &copy; {{ date('Y') }} 4BForte. All rights reserved.
            </div>
        </div>
    </footer>
    @stack('scripts')
</body>
</html>
