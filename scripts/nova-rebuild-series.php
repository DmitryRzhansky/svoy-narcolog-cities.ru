<?php
declare(strict_types=1);

/**
 * Вставляет по одной карточке связанной статьи в релевантные места текста.
 */

$root = dirname(__DIR__);
$blogDir = $root . '/app/data/blog';
require_once $root . '/app/blog/BlogController.php';

$config = [
    'alkogol-posle-kapelnitsy-ot-zapoya' => [
        'links' => [
            [
                'href' => '/blog/ploho-posle-kapelnitsy-ot-zapoya/',
                'icon' => 'ic-ambulance',
                'hint' => 'Стало хуже после капельницы',
                'title' => 'Плохо после капельницы от запоя',
            ],
            [
                'href' => '/blog/protivopokazaniya-k-kapelnitse-ot-zapoya/',
                'icon' => 'ic-hospital',
                'hint' => 'Перед повторной процедурой',
                'title' => 'Противопоказания к&nbsp;капельнице',
            ],
        ],
        'place' => [
            ['marker' => '<h2 id="что-делать-если-уже-выпили-после-капельницы">', 'link' => 0, 'pos' => 'before'],
            ['marker' => '<div class="decision-map"><strong>Три уровня риска при новой порции алкоголя</strong>', 'link' => 1, 'pos' => 'after'],
        ],
    ],
    'ploho-posle-kapelnitsy-ot-zapoya' => [
        'links' => [
            [
                'href' => '/blog/alkogol-posle-kapelnitsy-ot-zapoya/',
                'icon' => 'ic-drop',
                'hint' => 'Алкоголь после процедуры',
                'title' => 'Алкоголь после капельницы',
            ],
            [
                'href' => '/blog/protivopokazaniya-k-kapelnitse-ot-zapoya/',
                'icon' => 'ic-hospital',
                'hint' => 'Кому нельзя или опасно',
                'title' => 'Противопоказания к&nbsp;капельнице',
            ],
        ],
        'place' => [
            ['marker' => '<p>Если после процедуры человек снова выпил алкоголь', 'link' => 0, 'pos' => 'before'],
            ['marker' => '<p>Повторный осмотр не означает, что человеку снова поставят капельницу', 'link' => 1, 'pos' => 'before'],
        ],
    ],
    'protivopokazaniya-k-kapelnitse-ot-zapoya' => [
        'links' => [
            [
                'href' => '/blog/alkogol-posle-kapelnitsy-ot-zapoya/',
                'icon' => 'ic-drop',
                'hint' => 'Если снова выпили',
                'title' => 'Алкоголь после капельницы',
            ],
            [
                'href' => '/blog/ploho-posle-kapelnitsy-ot-zapoya/',
                'icon' => 'ic-ambulance',
                'hint' => 'Если стало хуже',
                'title' => 'Плохо после капельницы',
            ],
        ],
        'place' => [
            ['marker' => '<h2 id="риски-лекарств-и-венозного-катетера">', 'link' => 1, 'pos' => 'before'],
            ['marker' => '<p class="nova-pull">Отказ от капельницы не означает отказа от медицинской помощи.</p>', 'link' => 0, 'pos' => 'after'],
        ],
    ],
];

$slugFromHref = static function (string $href): string {
    $path = trim(parse_url($href, PHP_URL_PATH) ?: $href, '/');
    return preg_replace('#^blog/#', '', $path) ?? $path;
};

$buildCard = static function (array $link, BlogCatalog $catalog) use ($slugFromHref): string {
    $target = $catalog->find($slugFromHref($link['href']));
    $titleRaw = (string) ($link['title'] ?? '');
    if (!str_contains($titleRaw, '&nbsp;')) {
        $titleRaw = (string) ($target['title'] ?? $titleRaw);
        $titleRaw = preg_replace('/\s+к\s+/', ' к&nbsp;', $titleRaw, 1) ?? $titleRaw;
        $titleRaw = preg_replace('/\s+от\s+/', ' от&nbsp;', $titleRaw, 1) ?? $titleRaw;
    }
    $titleParts = explode('&nbsp;', $titleRaw);
    $titleSafe = implode('&nbsp;', array_map(
        static fn (string $part): string => htmlspecialchars($part, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8'),
        $titleParts
    ));

    $cover = $target['cover'] ?? '';
    $coverAlt = htmlspecialchars((string) ($target['cover_alt'] ?? strip_tags($titleRaw)), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    $coverW = (int) ($target['cover_width'] ?? 800);
    $coverH = (int) ($target['cover_height'] ?? 450);
    $img = $cover !== ''
        ? '<img class="nova-series__cover" src="' . htmlspecialchars($cover, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '" alt="' . $coverAlt . '" width="' . $coverW . '" height="' . $coverH . '" loading="lazy" decoding="async">'
        : '<span class="nova-series__icon clinical-icon ' . $link['icon'] . '" aria-hidden="true"></span>';

    return '<aside class="nova-related" aria-label="См. также: ' . htmlspecialchars(strip_tags($titleRaw), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">'
        . '<a class="nova-series__card" href="' . htmlspecialchars($link['href'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '">'
        . $img
        . '<span class="nova-series__body">'
        . '<span class="nova-series__hint">' . htmlspecialchars($link['hint'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') . '</span>'
        . '<span class="nova-series__name">' . $titleSafe . '</span>'
        . '</span><span class="read-arrow" aria-hidden="true"></span></a></aside>';
};

$stripSeries = static function (string $html): string {
    $html = preg_replace('#<aside class="nova-series"[^>]*>.*?</aside>#su', '', $html) ?? $html;
    $html = preg_replace('#<aside class="nova-related"[^>]*>.*?</aside>#su', '', $html) ?? $html;
    $html = preg_replace('#<nav class="topic-cluster"[^>]*>.*?(?=<aside class="visit-box")#su', '', $html) ?? $html;
    $html = preg_replace('#<p class="nova-series__intro">[^<]*</p>#u', '', $html) ?? $html;
    return preg_replace('#</div><aside class="visit-box">#', '<aside class="visit-box">', $html) ?? $html;
};

$catalog = new BlogCatalog($blogDir);

foreach ($config as $slug => $cfg) {
    $path = "$blogDir/$slug/article.html";
    $html = file_get_contents($path);
    if (!is_string($html)) {
        throw new RuntimeException("Cannot read $path");
    }
    $html = $stripSeries($html);

    foreach ($cfg['place'] as $place) {
        $idx = (int) $place['link'];
        $marker = $place['marker'];
        $card = $buildCard($cfg['links'][$idx], $catalog);
        if (!str_contains($html, $marker)) {
            fwrite(STDERR, "Warning: marker not found in $slug\n");
            continue;
        }
        if (($place['pos'] ?? 'before') === 'after') {
            $pos = strpos($html, $marker);
            if ($pos === false) {
                continue;
            }
            $end = $pos + strlen($marker);
            $html = substr($html, 0, $end) . $card . substr($html, $end);
        } else {
            $html = str_replace($marker, $card . $marker, $html);
        }
    }

    file_put_contents($path, $html);
    BlogBody::build($html, $catalog->find($slug));
    echo "Inline series $slug\n";
}

echo "Done series\n";