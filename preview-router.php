<?php
declare(strict_types=1);

function view_path(string $view): string
{
    return __DIR__ . '/resources/views/' . str_replace('.', '/', $view) . '.blade.php';
}

function asset(string $path): string
{
    return '/assets/' . ltrim($path, '/');
}

function url(string $path = '/'): string
{
    return '/' . ltrim($path, '/');
}

function render_expression(string $expression): string
{
    $expression = trim($expression);

    if (preg_match("/^asset\\('([^']+)'\\)$/", $expression, $matches)) {
        return htmlspecialchars(asset($matches[1]), ENT_QUOTES, 'UTF-8');
    }

    if (preg_match("/^url\\('([^']*)'\\)$/", $expression, $matches)) {
        return htmlspecialchars(url($matches[1]), ENT_QUOTES, 'UTF-8');
    }

    return '';
}

function compile_blade_fragment(string $content, array $sections, array $stacks): string
{
    $content = preg_replace_callback("/@include\\('([^']+)'\\)/", function ($matches) use ($sections, $stacks) {
        return render_view($matches[1], $sections, $stacks);
    }, $content);

    $content = preg_replace_callback("/@yield\\('([^']+)'(?:,\\s*'([^']*)')?\\)/", function ($matches) use ($sections, $stacks) {
        $value = $sections[$matches[1]] ?? ($matches[2] ?? '');

        return compile_blade_fragment($value, $sections, $stacks);
    }, $content);

    $content = preg_replace_callback("/@stack\\('([^']+)'\\)/", function ($matches) use ($stacks) {
        $items = $stacks[$matches[1]] ?? [];

        return implode("\n", array_map(function ($item) use ($stacks) {
            return compile_blade_fragment($item, [], $stacks);
        }, $items));
    }, $content);

    $content = preg_replace_callback('/\\{\\{\\s*(.*?)\\s*\\}\\}/', function ($matches) {
        return render_expression($matches[1]);
    }, $content);

    return $content;
}

function render_view(string $view, array $sections = [], array $stacks = []): string
{
    $path = view_path($view);

    if (!is_file($path)) {
        http_response_code(500);
        return 'View not found: ' . htmlspecialchars($view, ENT_QUOTES, 'UTF-8');
    }

    $content = file_get_contents($path);

    preg_match_all("/@section\\('([^']+)',\\s*'([^']*)'\\)/", $content, $inlineSections, PREG_SET_ORDER);
    foreach ($inlineSections as $section) {
        $sections[$section[1]] = $section[2];
    }
    $content = preg_replace("/@section\\('([^']+)',\\s*'([^']*)'\\)/", '', $content);

    preg_match_all("/@section\\('([^']+)'\\)(.*?)@endsection/s", $content, $blockSections, PREG_SET_ORDER);
    foreach ($blockSections as $section) {
        $sections[$section[1]] = trim($section[2]);
    }
    $content = preg_replace("/@section\\('([^']+)'\\)(.*?)@endsection/s", '', $content);

    preg_match_all("/@push\\('([^']+)'\\)(.*?)@endpush/s", $content, $pushes, PREG_SET_ORDER);
    foreach ($pushes as $push) {
        $stacks[$push[1]][] = trim($push[2]);
    }
    $content = preg_replace("/@push\\('([^']+)'\\)(.*?)@endpush/s", '', $content);

    if (preg_match("/@extends\\('([^']+)'\\)/", $content, $extends)) {
        return render_view($extends[1], $sections, $stacks);
    }

    return compile_blade_fragment($content, $sections, $stacks);
}

$path = parse_url($_SERVER['REQUEST_URI'], PHP_URL_PATH) ?: '/';

if ($path !== '/' && file_exists(__DIR__ . $path)) {
    return false;
}

$routes = [
    '/' => 'pages.home',
    '/privacy-policy' => 'pages.privacy-policy',
    '/terms-and-conditions' => 'pages.terms-and-conditions',
    '/refund-and-cancellation-policy' => 'pages.refund-and-cancellation-policy',
    '/disclaimer' => 'pages.disclaimer',
];

if (!isset($routes[$path])) {
    http_response_code(404);
    echo 'Page not found';
    exit;
}

echo render_view($routes[$path]);
