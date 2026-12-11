<?php
declare(strict_types=1);

/**
 * Убирает hr-разделители, разбивает длинные секции на панели (без правки текста).
 */

$root = dirname(__DIR__);
$blogDir = $root . '/app/data/blog';
require_once $root . '/app/blog/BlogController.php';

$slugs = [
    'alkogol-posle-kapelnitsy-ot-zapoya',
    'ploho-posle-kapelnitsy-ot-zapoya',
    'protivopokazaniya-k-kapelnitse-ot-zapoya',
];

$panelOpen = static fn(string $mod): string => '<div class="nova-panel nova-panel--' . $mod . '">';
$panelClose = '</div>';

$wrapChtoBudetPanels = static function (string $html) use ($panelOpen, $panelClose): string {
    if (!str_contains($html, 'id="что-будет-если-выпить-после-капельницы"')) {
        return $html;
    }
    if (str_contains($html, 'nova-panel-stack--risks-body')) {
        return $html;
    }
    $pattern = '#(</div></div>\s*)(<p>Капельница не защищает.*?</p>\s*)(<p>Особый риск возникает.*?</p>\s*)(<p>В пиве и вине.*?</p>\s*)(<p>Даже если после первой порции.*?</p>\s*)(<p>В одном исследовании.*?</p>\s*)(<p>Если помимо вывода.*?</p>)#su';
    return preg_replace(
        $pattern,
        '$1<div class="nova-panel-stack nova-panel-stack--risks-body" role="list">'
        . $panelOpen('intox') . '$2' . $panelClose
        . $panelOpen('sedative') . '$3' . $panelClose
        . $panelOpen('beer') . '$4' . $panelClose
        . $panelOpen('relapse') . '$5' . $panelClose
        . $panelOpen('study') . '$6' . $panelClose
        . $panelOpen('disulfiram') . '$7' . $panelClose
        . '</div>',
        $html,
        1
    ) ?? $html;
};

$wrapSkolkoPanels = static function (string $html) use ($panelOpen, $panelClose): string {
    $needle = '<h2 id="сколько-нельзя-пить-алкоголь-после-капельницы">';
    if (!str_contains($html, $needle)) {
        return $html;
    }
    if (str_contains($html, 'nova-panel-stack')) {
        return $html;
    }
    $pattern = '#(<h2 id="сколько-нельзя-пить-алкоголь-после-капельницы">[^<]+</h2>\s*)(<p(?: class="nova-pull")?>.*?</p>\s*)(<p>.*?</p>\s*)(<p>.*?</p>\s*)(<p>.*?</p>\s*)(<p>.*?</p>\s*)(<p>.*?</p>\s*)#su';
    return preg_replace(
        $pattern,
        '$1$2<div class="nova-panel-stack" role="list">'
        . $panelOpen('symptoms') . '$3' . $panelClose
        . $panelOpen('timeline') . '$4' . $panelClose
        . $panelOpen('meds') . '$5' . $panelClose
        . $panelOpen('goal') . '$6' . $panelClose
        . '</div>$7',
        $html,
        1
    ) ?? $html;
};

$riskMap = '<div class="decision-map"><strong>Три уровня риска при новой порции алкоголя</strong>'
    . '<div class="decision-card"><span class="decision-card__icon clinical-icon ic-drop" aria-hidden="true"></span><div class="decision-card__body"><strong>Повторное опьянение</strong><p>Спиртное снова вызывает интоксикацию — капельница это не отменяет.</p></div></div>'
    . '<div class="decision-card"><span class="decision-card__icon clinical-icon ic-heart" aria-hidden="true"></span><div class="decision-card__body"><strong>Лекарства + алкоголь</strong><p>Седативные средства усиливают сонливость и могут угнетать дыхание.</p></div></div>'
    . '<div class="decision-card"><span class="decision-card__icon clinical-icon ic-hospital" aria-hidden="true"></span><div class="decision-card__body"><strong>Дисульфирам</strong><p>После кодирования даже малый объём спиртного может дать опасную реакцию.</p></div></div></div>';

foreach ($slugs as $slug) {
    $path = "$blogDir/$slug/article.html";
    $html = file_get_contents($path);
    if (!is_string($html)) {
        throw new RuntimeException("Cannot read $path");
    }
    $html = str_replace('<hr class="nova-divider" aria-hidden="true">', '', $html);
    if ($slug === 'alkogol-posle-kapelnitsy-ot-zapoya') {
        if (!str_contains($html, 'Три уровня риска при новой порции')) {
            $html = preg_replace(
                '#(id="что-будет-если-выпить-после-капельницы">[^<]+</h2>)<p>#u',
                '$1' . $riskMap . '<p>',
                $html,
                1
            ) ?? $html;
        }
    }
    file_put_contents($path, $html);
    $article = (new BlogCatalog($blogDir))->find($slug);
    BlogBody::build($html, $article);
    echo "Polished $slug\n";
}

echo "Done polish\n";