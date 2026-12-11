<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$path = $root . '/app/data/blog/protivopokazaniya-k-kapelnitse-ot-zapoya/article.html';
$html = file_get_contents($path);
if (!is_string($html)) {
    fwrite(STDERR, "Cannot read protiv article\n");
    exit(1);
}

$html = str_replace(
    'nova-kapelnitsa--ledger',
    'nova-kapelnitsa--flow',
    $html
);

$html = str_replace(
    '<p>Если рвота не прекращается или возникло выраженное возбуждение, даже без перечисленных экстренных признаков нужна срочная медицинская оценка. Не пытайтесь самостоятельно определить причину ухудшения и не ждите, пока человек протрезвеет.<sup><a class="blog-citation" href="#source-4" aria-label="Источник 4">[4]</a></sup></p><div class="decision-map">',
    '<p>Если рвота не прекращается или возникло выраженное возбуждение, даже без перечисленных экстренных признаков нужна срочная медицинская оценка. Не пытайтесь самостоятельно определить причину ухудшения и не ждите, пока человек протрезвеет.<sup><a class="blog-citation" href="#source-4" aria-label="Источник 4">[4]</a></sup></p></div><div class="decision-map">',
    $html
);

$markdownRows = [
    '<p>|Решение врача|Что меняется в лечении|</p>',
    '<p>|Жидкость не нужно вводить в вену|Жидкость внутривенно не вводят. При легком синдроме отмены жидкость обычно восполняют питьем, если врач установил, что человек может безопасно глотать и удерживать выпитое.<sup><a class="blog-citation" href="#source-1" aria-label="Источник 1">[1]</a></sup><sup><a class="blog-citation" href="#source-2" aria-label="Источник 2">[2]</a></sup>|</p>',
    '<p>|Раствор, его объем или лекарство не подходят|Врач пересматривает состав, объем или способ введения. При необходимости подбирает замену противопоказанному препарату.<sup><a class="blog-citation" href="#source-1" aria-label="Источник 1">[1]</a></sup><sup><a class="blog-citation" href="#source-2" aria-label="Источник 2">[2]</a></sup><sup><a class="blog-citation" href="#source-3" aria-label="Источник 3">[3]</a></sup><sup><a class="blog-citation" href="#source-8" aria-label="Источник 8">[8]</a></sup>|</p>',
    '<p>|Лечение вне стационара небезопасно|Помощь продолжают в медицинском учреждении. Там тоже можно поставить капельницу, если она нужна и состав подходит.<sup><a class="blog-citation" href="#source-1" aria-label="Источник 1">[1]</a></sup><sup><a class="blog-citation" href="#source-4" aria-label="Источник 4">[4]</a></sup>|</p>',
];
foreach ($markdownRows as $row) {
    $html = str_replace($row, '', $html);
}

$fluidTable = '<div aria-label="Когда важны сердце, почки и объём инфузии" class="guide-scroll" role="region" tabindex="0"><table class="article-table"><thead><tr><th>Ситуация</th><th>Что учитывает врач</th></tr></thead><tbody><tr><td data-label="Ситуация">Сердце и почки</td><td data-label="Учёт">Риск перегрузки жидкостью — объём и скорость инфузии</td></tr><tr><td data-label="Ситуация">Одышка при введении</td><td data-label="Учёт">Срочная оценка, при тяжёлой — 103/112</td></tr><tr><td data-label="Ситуация">Диабет</td><td data-label="Учёт">Уровень глюкозы и состав раствора</td></tr></tbody></table></div>';

if (!str_contains($html, 'aria-label="Когда важны сердце')) {
    $html = str_replace(
        '<h2 id="заболевания-и-состояния-ограничивающие-инфузию">Заболевания и состояния, ограничивающие инфузию</h2>',
        '<h2 id="заболевания-и-состояния-ограничивающие-инфузию">Заболевания и состояния, ограничивающие инфузию</h2>' . $fluidTable,
        $html
    );
}

file_put_contents($path, $html);
echo "Fixed protiv layout\n";