<?php
declare(strict_types=1);

/**
 * Visual layer v2: chapters, graphics, topic cluster — без правки абзацев статьи.
 */

$root = dirname(__DIR__);
$blogDir = $root . '/app/data/blog';
require_once $root . '/app/blog/BlogController.php';

$slugs = [
    'alkogol-posle-kapelnitsy-ot-zapoya',
    'ploho-posle-kapelnitsy-ot-zapoya',
    'protivopokazaniya-k-kapelnitse-ot-zapoya',
];

$stripStockImages = static function (string $html): string {
    $patterns = [
        '#<div class="visual-step[^>]*>\s*<img[^>]*>\s*<div>.*?</div>\s*</div>#su',
        '#<figure class="clinical-graphic"[^>]*>.*?</figure>#su',
        '#<figure class="documentary"[^>]*>.*?</figure>#su',
        '#<hr class="nova-divider" aria-hidden="true">\s*(?=<figure class="clinical-graphic")#su',
    ];
    foreach ($patterns as $pattern) {
        $html = preg_replace($pattern, '', $html) ?? $html;
    }
    return preg_replace('#(<a class="topic-link"[^>]*>)\s*<img[^>]*>#su', '$1', $html) ?? $html;
};

$pullQuotes = [
    'alkogol-posle-kapelnitsy-ot-zapoya' => [
        'Безопасного для всех срока в часах или днях после окончания капельницы нет.',
    ],
    'ploho-posle-kapelnitsy-ot-zapoya' => [
        'Единого срока недомогания после капельницы нет.',
    ],
    'protivopokazaniya-k-kapelnitse-ot-zapoya' => [
        'Отказ от капельницы не означает отказа от медицинской помощи.',
    ],
];

$wrapChapters = static function (string $html): string {
    if (str_contains($html, 'class="nova-kapelnitsa"')) {
        $html = preg_replace('#^<div class="nova-kapelnitsa">\s*<div class="nova-intro">#', '', $html) ?? $html;
        $html = preg_replace('#</div>\s*$#', '', $html) ?? $html;
    }
    $parts = preg_split('/(?=<h2 )/u', $html) ?: [$html];
    $intro = array_shift($parts);
    $out = '<div class="nova-kapelnitsa"><div class="nova-intro">' . $intro . '</div>';
    foreach ($parts as $part) {
        $out .= '<section class="nova-chapter">' . $part . '</section>';
    }
    return $out . '</div>';
};

$highlightSentences = static function (string $html, string $slug, array $all): string {
    foreach ($all[$slug] ?? [] as $sentence) {
        if (str_contains($html, 'nova-pull')) {
            continue;
        }
        $escaped = preg_quote($sentence, '#');
        $html = preg_replace(
            '#<p>(' . $escaped . ')#u',
            '<p class="nova-pull">$1',
            $html,
            1
        ) ?? $html;
    }
    return $html;
};

foreach ($slugs as $slug) {
    $path = "$blogDir/$slug/article.html";
    $html = file_get_contents($path);
    if (!is_string($html)) {
        throw new RuntimeException("Cannot read $path");
    }
    $html = $stripStockImages($html);
    $html = $wrapChapters($html);
    $html = $highlightSentences($html, $slug, $pullQuotes);

    file_put_contents($path, $html);
    $article = (new BlogCatalog($blogDir))->find($slug);
    BlogBody::build($html, $article);
    echo "v2 $slug\n";
}

foreach ($slugs as $slug) {
    $metaPath = "$blogDir/$slug/meta.json";
    $meta = json_decode(file_get_contents($metaPath), true, 512, JSON_THROW_ON_ERROR);
    $styles = $meta['styles'] ?? [];
    if (!in_array('/assets/css/blog/nova-kapelnitsa.css', $styles, true)) {
        $styles[] = '/assets/css/blog/nova-kapelnitsa.css';
        $meta['styles'] = $styles;
        file_put_contents($metaPath, json_encode($meta, JSON_UNESCAPED_UNICODE | JSON_PRETTY_PRINT | JSON_UNESCAPED_SLASHES) . "\n");
    }
}

echo "Done v2\n";