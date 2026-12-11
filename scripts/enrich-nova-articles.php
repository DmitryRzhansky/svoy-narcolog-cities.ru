<?php
declare(strict_types=1);

/**
 * Enrich Nova kapelnitsa articles: remove duplicate cover figures, add guide blocks.
 * Run: php scripts/enrich-nova-articles.php
 */

$root = dirname(__DIR__);
$dir = $root . '/app/data/blog';

$stripCoverFigure = static function (string $html, string $slug): string {
    $pattern = '#<figure><img src="/assets/images/blog/' . preg_quote($slug, '#') . '\.webp"[^>]*>.*?</figure>#';
    return preg_replace($pattern, '', $html) ?? $html;
};

$alkogol = file_get_contents("$dir/alkogol-posle-kapelnitsy-ot-zapoya/article.html");
$ploho = file_get_contents("$dir/ploho-posle-kapelnitsy-ot-zapoya/article.html");
$protiv = file_get_contents("$dir/protivopokazaniya-k-kapelnitse-ot-zapoya/article.html");

$alkogol = $stripCoverFigure($alkogol, 'alkogol-posle-kapelnitsy-ot-zapoya');
$ploho = $stripCoverFigure($ploho, 'ploho-posle-kapelnitsy-ot-zapoya');
$protiv = $stripCoverFigure($protiv, 'protivopokazaniya-k-kapelnitse-ot-zapoya');

$alkogol = preg_replace(
    '#<h2 id="что-делать-если-уже-выпили-после-капельницы">Что делать, если уже выпили после капельницы</h2><ul>#u',
    '<h2 id="что-делать-если-уже-выпили-после-капельницы">Что делать, если уже выпили после капельницы</h2>'
    . '<div class="visit-grounds"><p class="visit-grounds__title"><strong>Выберите сценарий и действуйте сразу</strong></p><ul>',
    $alkogol,
    1
) ?? $alkogol;

$alkogol = preg_replace(
    '#</li></ul><p>После вызова скорой оставайтесь рядом#u',
    '</li></ul></div><ol class="intake-steps"><li><strong>Оставайтесь рядом</strong></li><li><strong>Следите за дыханием</strong></li><li><strong>Уложите на бок при необходимости</strong></li></ol><p>После вызова скорой оставайтесь рядом',
    $alkogol,
    1
) ?? $alkogol;

$alkogol = preg_replace(
    '#<p>При разговоре с врачом сообщите то, что вам известно:</p><ul>#u',
    '<aside class="visit-consultation"><strong>Чек-лист для звонка врачу</strong><p>Сообщите по пунктам — так быстрее оценят риск:</p><ul class="prep-list">',
    $alkogol,
    1
) ?? $alkogol;

$alkogolIcons = [
    '<li>когда перед лечением' => '<li><span class="clinical-icon ic-clock" aria-hidden="true"></span><strong>Отказ от алкоголя</strong> когда перед лечением',
    '<li>когда закончилась капельница' => '<li><span class="clinical-icon ic-drop" aria-hidden="true"></span><strong>Окончание капельницы</strong> когда закончилась капельница',
    '<li>что, когда и примерно сколько он выпил' => '<li><span class="clinical-icon ic-first-aid-kit" aria-hidden="true"></span><strong>Что выпили после</strong> что, когда и примерно сколько он выпил',
    '<li>какие лекарства' => '<li><span class="clinical-icon ic-heart" aria-hidden="true"></span><strong>Лекарства</strong> какие лекарства',
    '<li>проводилось ли кодирование' => '<li><span class="clinical-icon ic-hospital" aria-hidden="true"></span><strong>Кодирование</strong> проводилось ли кодирование',
    '<li>какие симптомы' => '<li><span class="clinical-icon ic-ambulance" aria-hidden="true"></span><strong>Симптомы</strong> какие симптомы',
    '<li>были ли раньше' => '<li><span class="clinical-icon ic-hospital" aria-hidden="true"></span><strong>Отмена в прошлом</strong> были ли раньше',
];
foreach ($alkogolIcons as $from => $to) {
    $alkogol = str_replace($from, $to, $alkogol);
}

$alkogol = preg_replace(
    '#</ul><p>Если состав капельницы#u',
    '</ul></aside><p>Если состав капельницы',
    $alkogol,
    1
) ?? $alkogol;

$asamTable = '<div aria-label="Ориентиры по срокам отмены" class="guide-scroll" role="region" tabindex="0"><table class="article-table"><thead><tr><th>Срок после сокращения употребления</th><th>Что может проявиться</th></tr></thead><tbody><tr><td data-label="Срок">6–24 часа</td><td data-label="Проявления">Симптомы отмены: тревога, дрожь, потливость, нарушения сна</td></tr><tr><td data-label="Срок">8–48 часов</td><td data-label="Проявления">Возможны судороги — это не срок «можно пить»</td></tr><tr><td data-label="Срок">Несколько суток</td><td data-label="Проявления">Риск тяжёлого осложнения отмены с нарушением сознания</td></tr></tbody></table></div>';

$alkogol = preg_replace(
    '#<h2 id="сколько-нельзя-пить-алкоголь-после-капельницы">#u',
    $asamTable . '<h2 id="сколько-нельзя-пить-алкоголь-после-капельницы">',
    $alkogol,
    1
) ?? $alkogol;

$decisionCard = static function (string $icon, string $title, string $text): string {
    return '<div class="decision-card"><span class="decision-card__icon clinical-icon ' . $icon . '" aria-hidden="true"></span>'
        . '<div class="decision-card__body"><strong>' . $title . '</strong><p>' . $text . '</p></div></div>';
};

$riskMap = '<div class="decision-map"><strong>Три уровня риска при новой порции алкоголя</strong>'
    . $decisionCard('ic-drop', 'Повторное опьянение', 'Спиртное снова вызывает интоксикацию — капельница это не отменяет.')
    . $decisionCard('ic-heart', 'Лекарства + алкоголь', 'Седативные средства усиливают сонливость и могут угнетать дыхание.')
    . $decisionCard('ic-hospital', 'Дисульфирам', 'После кодирования даже малый объём спиртного может дать опасную реакцию.')
    . '</div>';

$alkogol = preg_replace(
    '#<h2 id="что-будет-если-выпить-после-капельницы">#u',
    '<h2 id="что-будет-если-выпить-после-капельницы">',
    $alkogol,
    1
) ?? $alkogol;
$alkogol = preg_replace(
    '#(ид="что-будет-если-выпить-после-капельницы">Что будет, если выпить после капельницы</h2>)<p>#u',
    '$1' . $riskMap . '<p>',
    $alkogol,
    1
) ?? $alkogol;

// --- ploho ---
$ploho = preg_replace(
    '#<p><strong>Немедленно вызывайте скорую помощь по номеру 103 или 112</strong>, если появился хотя бы один из следующих признаков:</p><ul>#u',
    '<div class="visit-alert" role="note"><p><strong>Немедленно вызывайте скорую помощь по номеру 103 или 112</strong>, если появился хотя бы один из следующих признаков:</p></div>'
    . '<div class="visit-grounds"><p class="visit-grounds__title"><strong>Признаки, при которых нельзя ждать</strong></p><ul>',
    $ploho,
    1
) ?? $ploho;

// Close visit-grounds before "Если медработник еще рядом"
if (str_contains($ploho, 'class="visit-grounds"')) {
    $ploho = preg_replace(
        '#</li></ul><p>Если медработник еще рядом#u',
        '</li></ul></div><p>Если медработник еще рядом',
        $ploho,
        1
    ) ?? $ploho;
}

$ploho = preg_replace(
    '#<p>До прибытия помощи оставайтесь рядом#u',
    '<div class="urgent-note"><p><strong>До прибытия помощи</strong> оставайтесь рядом',
    $ploho,
    1
) ?? $ploho;
$ploho = preg_replace(
    '#после приступа проверьте дыхание\.</li></ul><p>Если у человека нарушено сознание#u',
    'после приступа проверьте дыхание.</li></ul></div><p>Если у человека нарушено сознание',
    $ploho,
    1
) ?? $ploho;

$durationTable = '<div aria-label="Сколько может длиться недомогание" class="guide-scroll" role="region" tabindex="0"><table class="article-table"><thead><tr><th>Ориентир</th><th>Что важно помнить</th></tr></thead><tbody><tr><td data-label="Ориентир">2–5 дней</td><td data-label="Памятка">Типичная длительность неосложнённой отмены — отсчёт от последнего алкоголя, не от капельницы</td></tr><tr><td data-label="Ориентир">Ночь → утро</td><td data-label="Памятка">Симптомы могут вернуться даже после вечернего облегчения</td></tr><tr><td data-label="Ориентир">Любой момент</td><td data-label="Памятка">Опасные признаки требуют 103/112 независимо от «срока»</td></tr></tbody></table></div>';

$ploho = preg_replace(
    '#<h2 id="сколько-длится-плохое-состояние#u',
    $durationTable . '<h2 id="сколько-длится-плохое-состояние',
    $ploho,
    1
) ?? $ploho;

$bpMap = '<div class="decision-map"><strong>Давление после капельницы: два разных сценария</strong>'
    . $decisionCard('ic-heart', 'Сниженное давление', 'Может быть связано с обезвоживанием или лекарствами. При обмороке или нарушении дыхания — скорая.')
    . $decisionCard('ic-ambulance', 'Повышенное давление', 'Часто сопутствует отмене, но по одному тонометру нельзя исключить опасное состояние.')
    . '</div>';

$ploho = preg_replace(
    '#<h2 id="давление-после-капельницы-от-запоя">#u',
    $bpMap . '<h2 id="давление-после-капельницы-от-запoya">',
    $ploho,
    1
) ?? $ploho;

// fix typo in id - should match existing id
$ploho = str_replace('давление-после-капельницы-от-запoya', 'давление-после-капельницы-от-запоя', $ploho);

// --- protivopokazaniya ---
$protiv = preg_replace(
    '#<p><strong>Когда нужно вызвать скорую помощь\.</strong> Немедленно звоните 103 или 112, не дожидаясь домашней капельницы, при любом из этих признаков:</p><ul>#u',
    '<div class="visit-alert" role="note"><p><strong>Когда нужно вызвать скорую помощь.</strong> Не ждите домашней капельницы при любом из признаков ниже — звоните 103 или 112.</p></div>'
    . '<div class="visit-grounds"><p class="visit-grounds__title"><strong>Сначала скорая, потом капельница</strong></p><ul>',
    $protiv,
    1
) ?? $protiv;

if (str_contains($protiv, 'class="visit-grounds"')) {
    $protiv = preg_replace(
        '#</li></ul><p>Если рвота не прекращается#u',
        '</li></ul></div><p>Если рвота не прекращается',
        $protiv,
        1
    ) ?? $protiv;
}

$homeMap = '<div class="decision-map"><strong>Когда домашняя капельница не подходит</strong>'
    . $decisionCard('ic-hospital', 'Тяжёлая отмена', 'Средняя и тяжёлая степень, судороги, нет эффекта от амбулаторной помощи.')
    . $decisionCard('ic-ambulance', 'Травма головы', 'После удара или падения на фоне опьянения нужен стационар.')
    . $decisionCard('ic-heart', 'Сердце и почки', 'Риск перегрузки жидкостью — врач может ограничить объём или выбрать стационар.')
    . '</div>';

$protiv = preg_replace(
    '#<h2 id="когда-нельзя-ограничиваться-капельницей-на-дому">#u',
    $homeMap . '<h2 id="когда-нельзя-ограничиваться-капельницей-на-дому">',
    $protiv,
    1
) ?? $protiv;

$decisionTable = '<div aria-label="Решения врача вместо капельницы" class="guide-scroll" role="region" tabindex="0"><table class="article-table"><thead><tr><th>Решение врача</th><th>Что меняется</th></tr></thead><tbody><tr><td data-label="Решение">Жидкость не нужна в вену</td><td data-label="Изменения">Восполнение через рот при безопасном глотании</td></tr><tr><td data-label="Решение">Другой раствор или объём</td><td data-label="Изменения">Пересмотр состава или замена препарата</td></tr><tr><td data-label="Решение">Небезопасно дома</td><td data-label="Изменения">Помощь в медучреждении под наблюдением</td></tr></tbody></table></div>';

$protiv = preg_replace(
    '#<h2 id="если-капельница-не-нужна-или-не-подходит">#u',
    $decisionTable . '<h2 id="если-капельница-не-нужна-или-не-подходит">',
    $protiv,
    1
) ?? $protiv;

foreach ([
    'alkogol-posle-kapelnitsy-ot-zapoya' => $alkogol,
    'ploho-posle-kapelnitsy-ot-zapoya' => $ploho,
    'protivopokazaniya-k-kapelnitse-ot-zapoya' => $protiv,
] as $slug => $html) {
    if (!str_contains($html, 'nova-related') && !str_contains($html, 'nova-series')) {
        fwrite(STDERR, "Warning: related articles missing in $slug (run nova-rebuild-series.php)\n");
    }
    if (str_contains($html, '<figure><img src="/assets/images/blog/' . $slug)) {
        fwrite(STDERR, "Warning: cover figure still in $slug\n");
    }
    file_put_contents("$dir/$slug/article.html", $html);
    echo "Enriched $slug\n";
}

require $root . '/app/blog/BlogController.php';
foreach (['alkogol-posle-kapelnitsy-ot-zapoya', 'ploho-posle-kapelnitsy-ot-zapoya', 'protivopokazaniya-k-kapelnitse-ot-zapoya'] as $slug) {
    $a = (new BlogCatalog($dir))->find($slug);
    if (!$a) {
        throw new RuntimeException("Article $slug not found");
    }
    BlogBody::build(file_get_contents("$dir/$slug/article.html"), $a);
}
echo "BlogBody validation OK\n";
passthru(PHP_BINARY . ' ' . escapeshellarg(__DIR__ . '/enrich-nova-articles-v2.php'));
passthru(PHP_BINARY . ' ' . escapeshellarg(__DIR__ . '/nova-layout-polish.php'));
passthru(PHP_BINARY . ' ' . escapeshellarg(__DIR__ . '/nova-rebuild-series.php'));
passthru(PHP_BINARY . ' ' . escapeshellarg(__DIR__ . '/nova-final-pass.php'));
passthru(PHP_BINARY . ' ' . escapeshellarg(__DIR__ . '/nova-unwrap-auto-panels.php'));