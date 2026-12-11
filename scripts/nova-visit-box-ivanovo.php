<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$blogDir = $root . '/app/data/blog';
require_once $root . '/app/blog/BlogController.php';

$from = [
    'врач может приехать в Шую и по области.' => 'врач может приехать в Иваново и по области.',
    'href="/uslugi/kapelnitsa/ot-zapoya/oblast/shuya/">Капельница от запоя в Шуе' =>
        'href="/uslugi/kapelnitsa/ot-zapoya/">Капельница от запоя в Иванове',
];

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
    $html = str_replace(array_keys($from), array_values($from), $html);
    file_put_contents($path, $html);
    BlogBody::build($html, (new BlogCatalog($blogDir))->find($slug));
    echo "visit-box Ivanovo: $slug\n";
}