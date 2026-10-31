<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
if (isset($legacyLandingContextReady)) { return; }

$legacyPath = parse_url((string) ($page['canonical'] ?? ''), PHP_URL_PATH);
$legacyServices = [
    'vyzov-narkologa' => ['name' => 'Вызов нарколога', 'category' => 'outreach', 'outreach' => true],
    'kapelnitsa-ot-zapoya' => ['name' => 'Капельница от запоя', 'category' => 'outreach', 'outreach' => true],
    'vyvod-iz-zapoya' => ['name' => 'Вывод из запоя', 'category' => 'alcohol_treatment', 'outreach' => true],
    'kodirovanie-ot-alkogolya' => ['name' => 'Кодирование от алкоголя', 'category' => 'alcohol_treatment', 'outreach' => false],
];
$legacyCities = [
    '' => ['key' => 'ivanovo', 'name' => 'Иваново', 'prep' => 'Иванове'],
    'oblast/shuya/' => ['key' => 'shuya', 'name' => 'Шуя', 'prep' => 'Шуе'],
    'oblast/kineshma/' => ['key' => 'kineshma', 'name' => 'Кинешма', 'prep' => 'Кинешме'],
    'oblast/kokhma/' => ['key' => 'kokhma', 'name' => 'Кохма', 'prep' => 'Кохме'],
    'oblast/furmanov/' => ['key' => 'furmanov', 'name' => 'Фурманов', 'prep' => 'Фурманове'],
    'oblast/privolzhsk/' => ['key' => 'privolzhsk', 'name' => 'Приволжск', 'prep' => 'Приволжске'],
    'oblast/' => ['key' => 'oblast', 'name' => 'Ивановская область', 'prep' => 'Ивановской области'],
];

if (!is_string($legacyPath) || preg_match('~^/uslugi/([^/]+)/~', $legacyPath, $legacyMatch) !== 1
    || !isset($legacyServices[$legacyMatch[1]])) {
    $legacyLandingContextReady = false;
    return;
}

$legacyBase = '/uslugi/' . $legacyMatch[1] . '/';
$legacySuffix = substr($legacyPath, strlen($legacyBase));
$legacyService = $legacyServices[$legacyMatch[1]];
$legacyCity = $legacyCities[$legacySuffix] ?? $legacyCities[''];
$legacyAllServices = [
    'vyzov-narkologa' => ['title' => 'Вызов врача-нарколога', 'text' => 'Если нужна помощь по адресу, специалист сначала уточнит состояние пациента и возможность выезда.'],
    'kapelnitsa-ot-zapoya' => ['title' => 'Капельница от запоя', 'text' => 'Необходимость инфузионной терапии и её состав врач определяет после осмотра.'],
    'vyvod-iz-zapoya' => ['title' => 'Вывод из запоя', 'text' => 'Формат помощи при длительном употреблении зависит от самочувствия, сопутствующих заболеваний и риска осложнений.'],
    'kodirovanie-ot-alkogolya' => ['title' => 'Кодирование от алкоголя', 'text' => 'Метод и возможность кодирования обсуждаются с врачом после оценки состояния и предыдущего лечения.'],
];
$legacyServiceRelations = [
    'vyzov-narkologa' => 'В зависимости от состояния врач может предложить осмотр на дому, медицинскую помощь при запое или дальнейшее лечение алкогольной зависимости.',
    'kapelnitsa-ot-zapoya' => 'После оценки состояния врач объяснит, достаточно ли помощи на дому, нужен ли вывод из запоя под наблюдением и когда можно обсуждать лечение зависимости.',
    'vyvod-iz-zapoya' => 'После стабилизации состояния можно обсудить дальнейшее лечение алкогольной зависимости, включая амбулаторную программу и кодирование при наличии показаний.',
    'kodirovanie-ot-alkogolya' => 'Если требуется помощь до процедуры или после неё, врач может обсудить выезд, медицинскую помощь при запое и последовательное лечение зависимости.',
];
$legacyRelatedTitle = [
    'vyzov-narkologa' => 'Наркологическая помощь в ' . $legacyCity['prep'],
    'kapelnitsa-ot-zapoya' => 'Что может потребоваться после капельницы в ' . $legacyCity['prep'],
    'vyvod-iz-zapoya' => 'Дальнейшее лечение алкогольной зависимости в ' . $legacyCity['prep'],
    'kodirovanie-ot-alkogolya' => 'Другие этапы помощи при алкогольной зависимости в ' . $legacyCity['prep'],
][$legacyMatch[1]];

$serviceContent = [
    'service_name' => $legacyService['name'],
    'location_name' => $legacyCity['name'],
    'location_prepositional' => $legacyCity['prep'],
    'related_title' => $legacyRelatedTitle,
    'related_intro' => $legacyServiceRelations[$legacyMatch[1]],
];
$isOutreach = $legacyService['outreach'];
$related = [];
foreach ($legacyAllServices as $slug => $item) {
    if ($slug === $legacyMatch[1]) { continue; }
    $related[] = [
        'title' => $item['title'],
        'url' => '/uslugi/' . $slug . '/' . $legacySuffix,
        'slug' => $slug,
        'category' => $legacyServices[$slug]['category'],
        'description' => $item['text'],
    ];
}

$serviceEscape = static fn($value): string => htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$serviceHrefIsSafe = static fn($value): bool => is_string($value) && preg_match('~\A/(?!/)[^\s<>"\']*\z~u', $value) === 1;
$serviceBreadcrumbHrefIsSafe = static function ($value) use ($legacySuffix): bool {
    if (!is_string($value) || preg_match('~\A/(?!/)[^\s<>"\']*\z~u', $value) !== 1) { return false; }
    if (preg_match('~^/uslugi/[^/]+/(.*)$~', $value, $match) !== 1) { return false; }
    return $match[1] === $legacySuffix;
};
$serviceHeadingMarkup = static function ($value) use ($serviceEscape, $legacyCity): string {
    if (!is_scalar($value)) { return ''; }
    $text = trim((string) $value);
    $location = $legacyCity['prep'];
    if ($location !== '' && preg_match('/' . preg_quote($location, '/') . '/iu', $text, $match, PREG_OFFSET_CAPTURE) === 1) {
        $offset = $match[0][1];
        $matchedText = $match[0][0];
        return $serviceEscape(substr($text, 0, $offset)) . '<span class="title-accent">' . $serviceEscape($matchedText) . '</span>' . $serviceEscape(substr($text, $offset + strlen($matchedText)));
    }
    if (preg_match('/(\S+)(\s*)$/u', $text, $match, PREG_OFFSET_CAPTURE) === 1) {
        return $serviceEscape(substr($text, 0, $match[1][1])) . '<span class="title-accent">' . $serviceEscape($match[1][0]) . '</span>' . $serviceEscape($match[2][0] ?? '');
    }
    return $serviceEscape($text);
};
$legacyLandingContextReady = true;
