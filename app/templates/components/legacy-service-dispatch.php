<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
require __DIR__ . '/legacy-service-context.php';

$legacyDispatchPath = parse_url((string) ($page['canonical'] ?? ''), PHP_URL_PATH);
$legacyDispatchServices = [
    'vyzov-narkologa' => ['name' => 'Вызов нарколога', 'title' => 'Как вызвать врача-нарколога'],
    'kapelnitsa-ot-zapoya' => ['name' => 'Капельница от запоя', 'title' => 'Как вызвать врача для постановки капельницы'],
    'vyvod-iz-zapoya' => ['name' => 'Вывод из запоя', 'title' => 'Как вызвать врача для вывода из запоя'],
];
$legacyDispatchCities = [
    '' => ['name' => 'Иваново', 'prepositional' => 'Иванове'],
    'oblast/' => ['name' => 'Ивановская область', 'prepositional' => 'Ивановской области'],
    'oblast/shuya/' => ['name' => 'Шуя', 'prepositional' => 'Шуе'],
    'oblast/kineshma/' => ['name' => 'Кинешма', 'prepositional' => 'Кинешме'],
    'oblast/kokhma/' => ['name' => 'Кохма', 'prepositional' => 'Кохме'],
    'oblast/furmanov/' => ['name' => 'Фурманов', 'prepositional' => 'Фурманове'],
    'oblast/privolzhsk/' => ['name' => 'Приволжск', 'prepositional' => 'Приволжске'],
];

if (is_string($legacyDispatchPath)
    && preg_match('~^/uslugi/([^/]+)/~', $legacyDispatchPath, $legacyDispatchMatch)
    && isset($legacyDispatchServices[$legacyDispatchMatch[1]])) {
    $legacyDispatchBase = '/uslugi/' . $legacyDispatchMatch[1] . '/';
    $legacyDispatchSuffix = substr($legacyDispatchPath, strlen($legacyDispatchBase));
    $legacyDispatchCity = $legacyDispatchCities[$legacyDispatchSuffix] ?? null;
    if (is_array($legacyDispatchCity)) {
        $legacyDispatchService = $legacyDispatchServices[$legacyDispatchMatch[1]];
        $legacyTravel = $legacyCity['key'] === 'oblast'
            ? 'Для городов области в списке приведены отдельные маршруты до выбранных точек внутри каждого города. На страницах городов время рассчитано отдельно до каждой указанной улицы и ориентира.'
            : ($legacyCity['key'] === 'ivanovo'
                ? 'Клиника находится в Иванове; время маршрута к выбранному адресу зависит от района и условий выезда.'
                : 'На странице для каждой указанной улицы и каждого ориентира приведено отдельное расчётное время маршрута от клиники. Оно не учитывает текущие пробки и формирование экипажа; фактическое время приезда подтвердит диспетчер.');
        $dispatchData = [
            'service_name' => $legacyDispatchService['name'],
            'location_name' => $legacyDispatchCity['name'],
            'title' => $legacyDispatchService['title'] . ' в ' . $legacyDispatchCity['prepositional'],
        ];
        require __DIR__ . '/service-dispatch.php';
        $outreachData = [
            'location_key' => $legacyCity['key'],
            'location_name' => $legacyCity['name'],
            'service_name' => $legacyDispatchService['name'],
            'travel' => $legacyTravel,
            'include_reference' => false,
        ];
        require __DIR__ . '/service-field-outreach.php';
    }
}
