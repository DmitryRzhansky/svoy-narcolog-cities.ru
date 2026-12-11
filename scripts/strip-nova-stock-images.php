<?php
declare(strict_types=1);

/** Убирает декоративные блоки со стоковыми картинками из /assets/images/blog/ */

$root = dirname(__DIR__);
$blogDir = $root . '/app/data/blog';
require_once $root . '/app/blog/BlogController.php';

$slugs = [
    'alkogol-posle-kapelnitsy-ot-zapoya',
    'ploho-posle-kapelnitsy-ot-zapoya',
    'protivopokazaniya-k-kapelnitse-ot-zapoya',
];

$strip = static function (string $html): string {
    $patterns = [
        '#<div class="visual-step[^>]*>\s*<img[^>]*>\s*<div>.*?</div>\s*</div>#su',
        '#<figure class="clinical-graphic"[^>]*>.*?</figure>#su',
        '#<figure class="documentary"[^>]*>.*?</figure>#su',
        '#<hr class="nova-divider" aria-hidden="true">\s*(?=<figure class="clinical-graphic")#su',
    ];
    foreach ($patterns as $pattern) {
        $html = preg_replace($pattern, '', $html) ?? $html;
    }
    $html = preg_replace('#(<a class="topic-link"[^>]*>)\s*<img[^>]*>#su', '$1', $html) ?? $html;
    $html = preg_replace('#\s{2,}#u', ' ', $html) ?? $html;
    return $html;
};

foreach ($slugs as $slug) {
    $path = "$blogDir/$slug/article.html";
    $html = $strip(file_get_contents($path));
    file_put_contents($path, $html);
    $article = (new BlogCatalog($blogDir))->find($slug);
    BlogBody::build($html, $article);
    echo "Stripped $slug\n";
}