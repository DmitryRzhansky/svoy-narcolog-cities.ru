<?php
declare(strict_types=1);

if (PHP_SAPI !== 'cli') { exit; }
require __DIR__ . '/../../app/blog/BlogController.php';

function check(bool $ok, string $message): void {
    if (!$ok) { throw new RuntimeException($message); }
}

$root = dirname(__DIR__, 2);
$catalog = new BlogCatalog($root . '/app/data/blog');
$terms = $catalog->glossary();
foreach ($catalog->all() as $a) {
    $body = $catalog->body($a);
    $html = $body['body'] . implode('', array_column($a['faq'], 'answer')) . implode('', $a['summary']);
    preg_match_all('/href="#source-(\d+)"/', $html, $matches);
    foreach ($matches[1] as $n) {
        check(isset($a['sources'][$n - 1]), "Missing source $n");
    }
    preg_match_all('/data-blog-term="([^"]+)"/', $html, $matches);
    foreach ($matches[1] as $term) {
        check(isset($terms[$term]), "Missing term $term");
    }
    preg_match_all('~src="/blog/[^/]+/media/([^"]+)"~', $html . ' src="' . $a['cover'] . '"', $matches);
    foreach ($matches[1] as $image) {
        check(is_file($root . '/assets/images/' . rawurldecode($image)), "Missing image $image");
    }
    foreach (array_merge($a['styles'], $a['scripts']) as $asset) {
        check(is_file($root . $asset), "Missing asset $asset");
    }
}

$dir = sys_get_temp_dir() . '/blog-test-' . bin2hex(random_bytes(8));
mkdir($dir);
putenv('BLOG_VIEWS_DATABASE=' . $dir . '/views.sqlite3');
try {
    file_put_contents($dir . '/glossary.json', '{}');
    $person = ['name' => 'Test', 'name_genitive' => 'Test', 'role' => 'Test', 'photo' => '/test.webp'];
    file_put_contents($dir . '/doctors.json', json_encode(['a' => $person, 'b' => $person]));
    for ($i = 1; $i <= 11; $i++) {
        $folder = "$dir/test-$i";
        mkdir($folder);
        file_put_contents("$folder/meta.json", json_encode([
            'title' => "Test $i", 'description' => 'Intro', 'published_at' => '2026-01-01',
            'status' => $i === 11 ? 'draft' : 'published', 'day_order' => $i,
            'cover' => '/assets/images/blog/help.webp', 'cover_alt' => 'Test', 'summary' => ['Intro'],
            'author' => 'a', 'reviewer' => 'b',
        ]));
        file_put_contents("$folder/article.html", '<h2>Раздел</h2><h3>Пример</h3><h2>Раздел</h2>');
    }
    $test = new BlogCatalog($dir);
    $controller = new BlogController($test);
    $first = $controller->resolve('/blog/');
    $next = $controller->resolve('/blog/page-2/');
    check(count($first['articles']) === 9 && count($next['articles']) === 1, 'Pagination');
    check($first['articles'][0]['slug'] === 'test-10', 'Order');
    check($controller->resolve('/blog/page-3/') === false && !$test->find('test-11'), 'Hidden routes');
    $seo = BlogSeo::page([], $next, '/blog/page-2/');
    foreach ([$next['heading'], $seo['title'], $seo['description']] as $text) {
        check(str_contains(mb_strtolower($text), 'страница 2'), 'Page suffix');
    }
    check(array_keys($test->selections('/vrachi/')) === ['a'], 'Author only');
    $path = '/blog/test-1/';
    $detail = $controller->resolve($path);
    check(array_column($detail['toc'], 'number') === ['1.', '1.1.', '2.'], 'TOC numbering');
    check(count(array_unique(array_column($detail['toc'], 'id'))) === 3, 'Unique anchors');
    $schema = json_decode(BlogSeo::schema(BlogSeo::page([], $detail, $path), $detail), true);
    $nodes = array_column($schema['@graph'], null, '@id');
    check(count($nodes) === count($schema['@graph']), 'Unique graph IDs');
    $post = $nodes[$schema['@graph'][0]['mainEntity']['@id']];
    check($post['@type'] === 'BlogPosting', 'Article schema');
    check($nodes[$post['author']['@id']]['url'] === BlogCatalog::BASE . '/vrachi/a/', 'Author profile');
    check($nodes[$schema['@graph'][0]['reviewedBy']['@id']]['url'] === BlogCatalog::BASE . '/vrachi/b/', 'Reviewer profile');
    check($detail['views'] === 1 && $controller->resolve($path)['views'] === 2, 'Count each GET');
    $_SERVER['REQUEST_METHOD'] = 'HEAD';
    check($controller->resolve($path)['views'] === 2, 'Ignore HEAD');
    echo "Blog checks passed\n";
} finally {
    foreach (glob("$dir/*") as $file) {
        if (is_dir($file)) {
            unlink("$file/meta.json");
            unlink("$file/article.html");
            rmdir($file);
        } else {
            unlink($file);
        }
    }
    rmdir($dir);
}
