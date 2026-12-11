<?php
declare(strict_types=1);

/**
 * Все правки вёрстки трёх статей Nova — один прогон после polish + series.
 */

$root = dirname(__DIR__);
$blogDir = $root . '/app/data/blog';
require_once $root . '/app/blog/BlogController.php';

$slugs = [
    'alkogol-posle-kapelnitsy-ot-zapoya',
    'ploho-posle-kapelnitsy-ot-zapoya',
    'protivopokazaniya-k-kapelnitse-ot-zapoya',
];

$stripArtifacts = static function (string $html): string {
    $html = str_replace('<hr class="nova-divider" aria-hidden="true">', '', $html);
    $patterns = [
        '#<div class="visual-step[^>]*>.*?</div>#su',
        '#<figure class="clinical-graphic"[^>]*>.*?</figure>#su',
        '#<figure class="documentary"[^>]*>.*?</figure>#su',
        '#<div class="guide"><details[^>]*>.*?</details></div>#su',
        '#<nav class="topic-cluster"[^>]*>.*?(?=<aside class="visit-box">)#su',
        '#<p class="topic-cluster__lede">[^<]*</p>#u',
        '#<p class="nova-series__intro">[^<]*</p>#u',
    ];
    foreach ($patterns as $pattern) {
        $html = preg_replace($pattern, '', $html) ?? $html;
    }
    return preg_replace('#(<a class="topic-link"[^>]*>)\s*<img[^>]*>#su', '$1', $html) ?? $html;
};

$prepCheckboxes = static function (string $html): string {
    if (str_contains($html, 'prep-list--check')) {
        return $html;
    }
    return preg_replace_callback(
        '#<ul class="prep-list">(.*?)</ul>#su',
        static function (array $m): string {
            $items = preg_replace_callback(
                '#<li>(.*?)</li>#su',
                static fn (array $li): string => '<li><label class="prep-list__label">'
                    . '<input type="checkbox" class="prep-list__check">'
                    . '<span class="prep-list__content">' . $li[1] . '</span></label></li>',
                $m[1]
            );
            return '<ul class="prep-list prep-list--check">' . $items . '</ul>';
        },
        $html,
        1
    ) ?? $html;
};

foreach ($slugs as $slug) {
    $path = "$blogDir/$slug/article.html";
    $html = file_get_contents($path);
    if (!is_string($html)) {
        throw new RuntimeException("Cannot read $path");
    }
    $html = $stripArtifacts($html);
    $html = $prepCheckboxes($html);
    $html = preg_replace(
        '#<aside class="visit-box[^"]*"#',
        '<aside class="visit-box visit-box--nova"',
        $html
    ) ?? $html;
    file_put_contents($path, $html);
    $article = (new BlogCatalog($blogDir))->find($slug);
    BlogBody::build($html, $article);
    echo "Final pass $slug\n";
}

echo "Done final pass\n";