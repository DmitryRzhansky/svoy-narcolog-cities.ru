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
        $legacyRouteFile = dirname(__DIR__, 2) . '/data/route_estimates.json';
        $legacyRouteData = is_file($legacyRouteFile) ? json_decode((string) file_get_contents($legacyRouteFile), true) : [];
        $legacyRoute = is_array($legacyRouteData) ? ($legacyRouteData['cities'][$legacyCity['key']] ?? null) : null;
        $legacyTravel = 'Ориентир по времени до конкретного адреса диспетчер уточнит при обращении.';
        if (is_array($legacyRoute) && isset($legacyRoute['distance_km'], $legacyRoute['duration_minutes'])) {
            $legacyTravel = 'Маршрутный ориентир от клиники до въезда в ' . $legacyCity['prep'] . ': около '
                . number_format((float) $legacyRoute['distance_km'], 1, ',', ' ') . ' км и '
                . number_format((float) $legacyRoute['duration_minutes'], 1, ',', ' ') . ' мин по расчёту OSRM, без текущих пробок.';
        }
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
