<?php

namespace App\Http\Controllers;

use Illuminate\Support\Facades\File;

class DocsController extends Controller
{
    protected array $docSlugs = [
        'README' => 'Documentation',
        'getting-started' => 'Getting Started',
        'architecture' => 'Architecture',
        'user-guide' => 'User Guide',
        'admin-guide' => 'Admin Guide',
        'configuration' => 'Configuration',
        'deployment' => 'Deployment',
        'development' => 'Development',
    ];

    public function index()
    {
        return $this->show('README');
    }

    public function show(string $page)
    {
        $docsPath = base_path('docs');
        $safePage = preg_replace('/[^a-z0-9\-]/i', '', $page);
        if ($safePage === '' || strtolower($safePage) === 'readme' || strtolower($safePage) === 'index') {
            $file = $docsPath . DIRECTORY_SEPARATOR . 'README.md';
        } else {
            $file = $docsPath . DIRECTORY_SEPARATOR . $safePage . '.md';
        }

        if (! File::exists($file) || ! File::isFile($file)) {
            abort(404, 'Documentation page not found.');
        }

        $content = File::get($file);
        $html = $this->markdownToHtml($content);
        $currentPage = ($safePage === '' || strtolower($safePage) === 'readme' || strtolower($safePage) === 'index') ? 'index' : $safePage;
        $title = $this->docSlugs[$currentPage] ?? ($currentPage === 'index' ? ($this->docSlugs['README'] ?? 'Documentation') : ucfirst(str_replace('-', ' ', $currentPage)));

        return view('docs.show', [
            'content' => $html,
            'title' => $title,
            'currentPage' => $currentPage,
            'pages' => $this->getPages(),
        ]);
    }

    protected function getPages(): array
    {
        $pages = [];
        foreach ($this->docSlugs as $slug => $label) {
            $file = base_path('docs') . DIRECTORY_SEPARATOR . ($slug === 'README' ? 'README.md' : $slug . '.md');
            if (File::exists($file)) {
                $pages[$slug === 'README' ? 'index' : $slug] = $label;
            }
        }
        return $pages;
    }

    protected function markdownToHtml(string $markdown): string
    {
        if (class_exists(\League\CommonMark\Environment\Environment::class) && class_exists(\League\CommonMark\Extension\GithubFlavoredMarkdownExtension::class)) {
            $config = ['html_input' => 'strip', 'allow_unsafe_links' => false];
            $environment = new \League\CommonMark\Environment\Environment($config);
            $environment->addExtension(new \League\CommonMark\Extension\CommonMark\CommonMarkCoreExtension());
            $environment->addExtension(new \League\CommonMark\Extension\GithubFlavoredMarkdownExtension());
            $converter = new \League\CommonMark\MarkdownConverter($environment);
            return $converter->convert($markdown)->getContent();
        }
        if (class_exists(\League\CommonMark\CommonMarkConverter::class)) {
            $converter = new \League\CommonMark\CommonMarkConverter([
                'html_input' => 'strip',
                'allow_unsafe_links' => false,
            ]);
            return $converter->convert($markdown)->getContent();
        }

        return $this->simpleMarkdownToHtml($markdown);
    }

    protected function simpleMarkdownToHtml(string $markdown): string
    {
        $html = htmlspecialchars($markdown, ENT_QUOTES, 'UTF-8');
        $html = preg_replace('/^### (.+)$/m', '<h3>$1</h3>', $html);
        $html = preg_replace('/^## (.+)$/m', '<h2>$1</h2>', $html);
        $html = preg_replace('/^# (.+)$/m', '<h1>$1</h1>', $html);
        $html = preg_replace('/\*\*(.+?)\*\*/s', '<strong>$1</strong>', $html);
        $html = preg_replace('/\[([^\]]+)\]\(([^)]+)\)/', '<a href="$2" class="text-blue-600 hover:underline">$1</a>', $html);
        $html = preg_replace('/^- (.+)$/m', '<li>$1</li>', $html);
        $html = preg_replace('/(<li>.*<\/li>\n?)+/s', '<ul class="list-disc list-inside mb-4">$0</ul>', $html);
        $html = preg_replace('/^(\d+)\. (.+)$/m', '<li>$2</li>', $html);
        $html = preg_replace('/(<li>.*<\/li>\n?)+/s', '<ol class="list-decimal list-inside mb-4">$0</ol>', $html);
        $html = preg_replace('/\n\n+/', '</p><p class="mb-4">', $html);
        $html = '<p class="mb-4">' . $html . '</p>';
        $html = preg_replace('/<p class="mb-4"><(h[1-3]|ul|ol|table)/', '<$1', $html);
        $html = preg_replace('/<\/(h[1-3]|ul|ol|table)><\/p>/', '</$1>', $html);
        return $html;
    }
}
