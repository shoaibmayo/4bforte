<!DOCTYPE html>
<html lang="{{ str_replace('_', '-', app()->getLocale()) }}">
<head>
    <meta charset="utf-8">
    <meta name="viewport" content="width=device-width, initial-scale=1">
    <title>{{ $title }} – 4BForte Docs</title>
    <link rel="preconnect" href="https://fonts.bunny.net">
    <link href="https://fonts.bunny.net/css?family=instrument-sans:400,500,600,700" rel="stylesheet" />
    @if (file_exists(public_path('build/manifest.json')) || file_exists(public_path('hot')))
        @vite(['resources/css/app.css', 'resources/js/app.js'])
    @else
        <script src="https://cdn.tailwindcss.com"></script>
        <script>tailwind.config = { theme: { extend: { fontFamily: { sans: ['Instrument Sans', 'ui-sans-serif', 'system-ui', 'sans-serif'] } } } }</script>
    @endif
    <style>
        .docs-content h1 { font-size: 1.875rem; font-weight: 600; margin-bottom: 1rem; margin-top: 1.5rem; }
        .docs-content h2 { font-size: 1.5rem; font-weight: 600; margin-bottom: 0.75rem; margin-top: 1.5rem; border-bottom: 1px solid #e5e7eb; padding-bottom: 0.25rem; }
        .docs-content h3 { font-size: 1.25rem; font-weight: 600; margin-bottom: 0.5rem; margin-top: 1rem; }
        .docs-content p { margin-bottom: 0.75rem; line-height: 1.625; }
        .docs-content ul { list-style-type: disc; margin-left: 1.5rem; margin-bottom: 1rem; }
        .docs-content ol { list-style-type: decimal; margin-left: 1.5rem; margin-bottom: 1rem; }
        .docs-content li { margin-bottom: 0.25rem; }
        .docs-content table { width: 100%; min-width: 320px; border-collapse: collapse; margin-bottom: 1.5rem; font-size: 0.9375rem; box-shadow: 0 1px 3px 0 rgb(0 0 0 / 0.1); border-radius: 0.5rem; overflow: hidden; }
        .docs-content th, .docs-content td { border: 1px solid #e5e7eb; padding: 0.625rem 0.875rem; text-align: left; vertical-align: top; }
        .docs-content th { background: #f3f4f6; font-weight: 600; color: #111827; white-space: nowrap; }
        .docs-content td { background: #fff; }
        .docs-content tr:nth-child(even) td { background: #f9fafb; }
        .docs-content tbody tr:hover td { background: #f3f4f6; }
        .docs-content .docs-table-wrap { overflow-x: auto; margin-bottom: 1.5rem; -webkit-overflow-scrolling: touch; }
        .docs-content .docs-table-wrap table { margin-bottom: 0; }
        .docs-content code { background: #f3f4f6; padding: 0.125rem 0.375rem; border-radius: 0.25rem; font-size: 0.875em; }
        .docs-content pre { background: #1f2937; color: #f9fafb; padding: 1rem; border-radius: 0.5rem; overflow-x: auto; margin-bottom: 1rem; }
        .docs-content pre code { background: none; padding: 0; color: inherit; }
        .docs-content a { color: #2563eb; }
        .docs-content a:hover { text-decoration: underline; }
        .docs-content hr { border: 0; border-top: 1px solid #e5e7eb; margin: 1.5rem 0; }
        .docs-content blockquote { border-left: 4px solid #d1d5db; padding-left: 1rem; margin: 1rem 0; color: #6b7280; }
    </style>
</head>
<body class="bg-neutral-50 text-neutral-900 antialiased font-sans min-h-screen">
    <div class="flex">
        <aside class="w-64 min-h-screen bg-white border-r border-neutral-200 p-6 sticky top-0">
            <a href="{{ route('home') }}" class="text-sm text-neutral-500 hover:text-neutral-900 mb-4 inline-block">← Back to Store</a>
            <h2 class="font-semibold text-neutral-900 mb-4">Documentation</h2>
            <nav class="space-y-1">
                @foreach($pages as $slug => $label)
                    <a href="{{ route('docs.show', $slug === 'index' ? 'index' : $slug) }}" class="block py-1.5 px-2 text-sm rounded {{ ($currentPage === ($slug === 'index' ? 'README' : $slug)) ? 'bg-neutral-100 font-medium text-neutral-900' : 'text-neutral-600 hover:text-neutral-900 hover:bg-neutral-50' }}">
                        {{ $label }}
                    </a>
                @endforeach
            </nav>
        </aside>
        <main class="flex-1 min-w-0 max-w-3xl p-8 pb-16 overflow-x-auto">
            <div class="docs-content prose prose-neutral">
                {!! $content !!}
            </div>
        </main>
    </div>
</body>
</html>
