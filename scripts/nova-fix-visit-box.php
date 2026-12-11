<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$blogDir = $root . '/app/data/blog';
require_once $root . '/app/blog/BlogController.php';

$normalize = static function (string $html): string {
    $html = preg_replace(
        '#<aside class="visit-box[^"]*"#',
        '<aside class="visit-box visit-box--nova"',
        $html
    ) ?? $html;
    return $html;
};

foreach (
    [
        'alkogol-posle-kapelnitsy-ot-zapoya',
        'ploho-posle-kapelnitsy-ot-zapoya',
        'protivopokazaniya-k-kapelnitse-ot-zapoya',
    ] as $slug
) {
    $path = "$blogDir/$slug/article.html";
    $html = file_get_contents($path);
    if (!is_string($html)) {
        continue;
    }
    $html = $normalize($html);
    file_put_contents($path, $html);
    BlogBody::build($html, (new BlogCatalog($blogDir))->find($slug));
    echo "visit-box $slug\n";
}