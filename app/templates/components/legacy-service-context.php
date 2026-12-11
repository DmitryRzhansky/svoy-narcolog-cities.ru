<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
if (isset($legacyLandingContextReady)) { return; }

$legacyPath = parse_url((string) ($page['canonical'] ?? ''), PHP_URL_PATH);
$legacyServices = [
    'vyzov-narkologa' => ['name' => 'Вызов нарколога', 'category' => 'outreach', 'outreach' => true],
    'kapelnitsa' => ['name' => 'Капельница от алкоголя', 'category' => 'outreach', 'outreach' => true],
    'kapelnitsa-ot-zapoya' => ['name' => 'Капельница от запоя', 'category' => 'outreach', 'outreach' => true],
    'kapelnitsa-ot-pohmelya' => ['name' => 'Капельница от похмелья', 'category' => 'outreach', 'outreach' => true],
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

if (!is_string($legacyPath)) {
    $legacyLandingContextReady = false;
    return;
}

if (preg_match('~^/uslugi/kapelnitsa/(ot-zapoya|ot-pokhmelya)/(.*)$~', $legacyPath, $kapelnitsaMatch) === 1) {
    $legacyMatch = [0 => $kapelnitsaMatch[0], 1 => $kapelnitsaMatch[1] === 'ot-zapoya' ? 'kapelnitsa-ot-zapoya' : 'kapelnitsa-ot-pohmelya'];
    $legacySuffix = $kapelnitsaMatch[2];
} elseif (preg_match('~^/uslugi/([^/]+)/~', $legacyPath, $legacyMatch) === 1) {
    $legacyBase = '/uslugi/' . $legacyMatch[1] . '/';
    $legacySuffix = substr($legacyPath, strlen($legacyBase));
} else {
    $legacyLandingContextReady = false;
    return;
}
if (!isset($legacyServices[$legacyMatch[1]])) {
    $legacyLandingContextReady = false;
    return;
}
$legacyService = $legacyServices[$legacyMatch[1]];
$legacyCity = $legacyCities[$legacySuffix] ?? $legacyCities[''];
$legacyAllServices = [
    'vyzov-narkologa' => ['title' => 'Вызов врача-нарколога', 'text' => 'Если нужна помощь по адресу, специалист сначала уточнит состояние пациента и возможность выезда.'],
    'kapelnitsa' => ['title' => 'Капельница от алкоголя', 'text' => 'Врач оценивает состояние и подбирает инфузионную терапию с учётом симптомов, заболеваний и принимаемых лекарств.'],
    'kapelnitsa-ot-zapoya' => ['title' => 'Капельница от запоя', 'text' => 'Инфузионную терапию назначают после оценки состояния и медицинских показаний. Врач учитывает симптомы, сопутствующие заболевания и возможные риски.', 'url' => '/uslugi/kapelnitsa/ot-zapoya/' . $legacySuffix],
    'kapelnitsa-ot-pohmelya' => ['title' => 'Капельница от похмелья', 'text' => 'Врач оценивает симптомы и решает, показана ли инфузионная терапия. Если состояние требует другого формата помощи, это обсуждают после осмотра.', 'url' => '/uslugi/kapelnitsa/ot-pokhmelya/' . $legacySuffix],
    'vyvod-iz-zapoya' => ['title' => 'Вывод из запоя', 'text' => 'Формат помощи при длительном употреблении зависит от самочувствия, сопутствующих заболеваний и риска осложнений.'],
    'kodirovanie-ot-alkogolya' => ['title' => 'Кодирование от алкоголя', 'text' => 'Метод и возможность кодирования обсуждаются с врачом после оценки состояния и предыдущего лечения.'],
];
$legacyServiceRelations = [
    'vyzov-narkologa' => 'Врач сначала оценивает состояние, симптомы и возможные осложнения, затем объясняет подходящий формат помощи. После острого эпизода можно отдельно обсудить лечение зависимости и дальнейшее наблюдение.',
    'kapelnitsa' => 'При длительном употреблении врач оценивает признаки абстиненции и риск осложнений. После разового эпизода — выраженность симптомов и показания к инфузионной терапии. Выберите описание своей ситуации ниже.',
    'kapelnitsa-ot-zapoya' => 'Капельница помогает решать отдельные медицинские задачи, но не заменяет оценку причин и последствий запоя. После осмотра врач объяснит, когда достаточно помощи на дому, а когда безопаснее стационар и последующее лечение.',
    'kapelnitsa-ot-pohmelya' => 'Похмелье и состояние после длительного употребления требуют разной оценки. Если симптомы выражены или повторяются, врач проверит риски и подскажет, какие дальнейшие шаги уместны.',
    'vyvod-iz-zapoya' => 'После стабилизации можно обсудить лечение алкогольной зависимости и поддержку, которая помогает снизить риск повторного запоя. Подходящий формат врач определяет с учётом состояния и согласия пациента.',
    'kodirovanie-ot-alkogolya' => 'Кодирование — один из возможных этапов помощи, оно не заменяет лечение зависимости и поддержку после процедуры. Если требуется продолжить лечение, ниже собраны амбулаторные, стационарные и реабилитационные форматы.',
];
$legacyRelatedTitle = [
    'vyzov-narkologa' => 'Наркологическая помощь в ' . $legacyCity['prep'],
    'kapelnitsa' => 'В каком случае нужна капельница?',
    'kapelnitsa-ot-zapoya' => 'Что может потребоваться после капельницы в ' . $legacyCity['prep'],
    'kapelnitsa-ot-pohmelya' => 'Как действовать после осмотра в ' . $legacyCity['prep'],
    'vyvod-iz-zapoya' => 'Дальнейшее лечение алкогольной зависимости в ' . $legacyCity['prep'],
    'kodirovanie-ot-alkogolya' => 'Другие этапы помощи при алкогольной зависимости в ' . $legacyCity['prep'],
][$legacyMatch[1]];

$serviceContent = [
    'service_name' => $legacyService['name'],
    'location_name' => $legacyCity['name'],
    'location_prepositional' => $legacyCity['prep'],
    'location_key' => $legacyCity['key'],
    'related_title' => $legacyRelatedTitle,
    'related_intro' => $legacyServiceRelations[$legacyMatch[1]],
    'category' => $legacyService['category'],
    'source_slug' => $legacyMatch[1],
    'service_mode' => $legacyService['outreach'] ? 'outreach' : 'mixed',
];
if ($legacyMatch[1] === 'kapelnitsa') {
    $city = $legacyCity['key'] === 'ivanovo' ? $legacyCity['name'] : $legacyCity['prep'];
    $serviceSuffix = $legacyCity['key'] === 'ivanovo'
        ? ''
        : ($legacyCity['key'] === 'oblast' ? 'oblast/' : 'oblast/' . $legacyCity['key'] . '/');
    $serviceContent = array_merge($serviceContent, [
        'h1' => 'Капельница от алкоголя в ' . $legacyCity['name'],
        'hero_price' => 'от 1 500 ₽',
        'hero_cta' => 'Вызвать врача',
        'lead' => 'Врач приедет по адресу, оценит давление, пульс, самочувствие и принимаемые лекарства. Подберёт состав капельницы по состоянию и объяснит стоимость до начала процедуры.',
        'steps_title' => 'Как вызвать врача-нарколога для постановки капельницы в ' . $legacyCity['prep'],
        'hero_features' => [
            ['icon' => 'ph-stethoscope', 'title' => 'СНАЧАЛА ОСМОТР', 'description' => 'врач оценит состояние и симптомы'],
            ['icon' => 'ph-drop', 'title' => 'СОСТАВ ПО СОСТОЯНИЮ', 'description' => 'назначение после медицинской оценки'],
            ['icon' => 'ph-info', 'title' => 'ЦЕНА ДО НАЧАЛА', 'description' => 'обсудим объём помощи и стоимость'],
        ],
        'prices_title' => 'Стоимость капельницы на дому в ' . $city,
        'prices' => [
            ['name' => 'Стандартная капельница при запое', 'price' => '5 000 ₽', 'description' => 'Осмотр врача и помощь при интоксикации. Состав подбирают по состоянию пациента.'],
            ['name' => 'Двойная капельница', 'price' => '8 000 ₽', 'description' => 'Вариант при более выраженных симптомах; необходимость определяет врач после осмотра.'],
            ['name' => 'Усиленная капельница', 'price' => '12 000 ₽', 'description' => 'Врач оценит симптомы и объяснит подходящий объём помощи.'],
        ],
        'faq_title' => 'Частые вопросы о капельнице от алкоголя в ' . $city,
        'faq' => [
            ['question' => 'Можно вызвать врача, если пациент продолжает пить?', 'answer' => 'Позвонить можно. Сразу сообщите диспетчеру, что употребление продолжается и когда пациент пил в последний раз. Врач оценит состояние и определит дальнейший формат помощи после осмотра.'],
            ['question' => 'Что сообщить, если неизвестно, сколько выпито?', 'answer' => 'Назовите примерное время и всё, что известно о напитке и количестве; если данных нет, так и скажите. Опишите наблюдаемые симптомы и хронические болезни — не нужно угадывать объём.'],
            ['question' => 'Пациент уже принял таблетки — что делать?', 'answer' => 'Запишите название препарата, примерную дозу и время приёма, покажите врачу упаковку. Не давайте дополнительные лекарства без назначения. Если пациента трудно разбудить или нарушено дыхание, вызывайте скорую: 103 или 112.'],
            ['question' => 'Можно вызвать врача, если пациент не хочет разговаривать с диспетчером?', 'answer' => 'Да, близкий может сообщить адрес и то, что наблюдает. Перед процедурой врач объяснит план пациенту и получит его информированное добровольное согласие, кроме случаев, предусмотренных законом.'],
            ['question' => 'Нужно ли сообщить о кодировании или импланте?', 'answer' => 'Да. Назовите метод или препарат и дату процедуры, если знаете; покажите врачу карточку или выписку. Также сообщите о лекарствах, которые пациент принимает сейчас.'],
            ['question' => 'Врач приедет в гостиницу, на дачу или в съёмную квартиру?', 'answer' => 'При оформлении вызова назовите фактический адрес, подъезд или корпус и ориентиры. Диспетчер уточнит возможность выезда и подскажет, как встретить врача.'],
            ['question' => 'Что делать, если пациент уснул до приезда врача?', 'answer' => 'Если он отвечает на обращение и дышит обычно, сообщите об этом диспетчеру. Если разбудить не удаётся, дыхание нарушено или начались судороги — сразу вызывайте скорую помощь по номеру 103 или 112.'],
            ['question' => 'Подходит ли домашняя капельница при диабете или болезнях сердца?', 'answer' => 'Универсального ответа нет. Назовите врачу диагнозы и принимаемые препараты: он оценит их вместе с текущими симптомами и определит безопасный формат помощи.'],
            ['question' => 'Нужно ли искать выписки и список лекарств перед приездом?', 'answer' => 'Если документы и упаковки рядом, подготовьте их. Не откладывайте вызов ради поиска: недостающие сведения можно сообщить врачу позже.'],
            ['question' => 'Можно узнать состав помощи и цену до процедуры?', 'answer' => 'Да. После осмотра врач объяснит назначение и стоимость предложенной помощи до начала платных процедур. Вы сможете обсудить план и принять решение.'],
        ],
    ]);
}
if ($legacyMatch[1] === 'kapelnitsa-ot-pohmelya') {
    $hangoverLocation = $legacyCity['key'] === 'ivanovo' ? 'Иванове' : $legacyCity['prep'];
    $serviceContent = array_merge($serviceContent, [
        'h1' => 'Капельница от похмелья на дому в ' . $hangoverLocation,
        'lead' => 'Врач оценит симптомы, уточнит употребление алкоголя, лекарства и сопутствующие заболевания. Инфузионную терапию назначают только после осмотра и при наличии показаний; врач объяснит безопасный план помощи.',
        'faq_title' => 'Частые вопросы о капельнице от похмелья в ' . $hangoverLocation,
        'faq' => [
            ['question' => 'Капельница нужна при любом похмелье?', 'answer' => 'Нет. Врач сначала оценивает состояние и решает, есть ли медицинские показания к инфузионной терапии.'],
            ['question' => 'Можно ли поставить капельницу без осмотра?', 'answer' => 'Нет. Сначала врач уточняет симптомы, употребление алкоголя, заболевания и лекарства, затем объясняет возможные варианты помощи.'],
            ['question' => 'Поможет ли капельница при тошноте и слабости?', 'answer' => 'Причину симптомов и безопасную тактику определяет врач после оценки. Самостоятельно подбирать препараты или состав раствора не следует.'],
            ['question' => 'Можно ли вызвать врача домой?', 'answer' => 'Возможность выезда и формат помощи диспетчер согласует после уточнения адреса и состояния пациента.'],
            ['question' => 'Сколько длится процедура?', 'answer' => 'Продолжительность зависит от назначенной терапии и самочувствия. Врач объяснит порядок действий до начала процедуры.'],
            ['question' => 'Что сообщить врачу?', 'answer' => 'Назовите время и примерное количество выпитого, симптомы, хронические заболевания, аллергии и все принятые лекарства.'],
            ['question' => 'Можно ли принимать лекарства до приезда врача?', 'answer' => 'Сообщите диспетчеру и врачу, что уже принимали. Не сочетайте препараты и алкоголь без медицинской рекомендации.'],
            ['question' => 'Что делать при потере сознания или судорогах?', 'answer' => 'Немедленно вызывайте скорую помощь по номеру 112 или 103. Домашняя капельница не заменяет экстренную помощь.'],
            ['question' => 'Когда требуется стационар?', 'answer' => 'При тяжёлых симптомах, нарушении сознания, судорогах, проблемах с дыханием или подозрении на осложнение может потребоваться неотложная помощь и госпитализация.'],
            ['question' => 'Сколько стоит помощь?', 'answer' => 'Стоимость зависит от осмотра и согласованной помощи. Врач сообщает цену до начала платных процедур.'],
        ],
    ]);
}
$legacyTemplateId = is_string($page['id'] ?? null) && preg_match('/\A[a-z0-9_-]+\z/', $page['id']) === 1 ? $page['id'] : '';
$legacyTemplateFile = $legacyTemplateId !== '' ? dirname(__DIR__) . '/pages/' . $legacyTemplateId . '.php' : '';
$legacyTemplateMarkup = $legacyTemplateFile !== '' && is_file($legacyTemplateFile) ? file_get_contents($legacyTemplateFile) : false;
if (is_string($legacyTemplateMarkup)
    && preg_match('~<section\b(?=[^>]*\bclass="[^"]*\breviews\b[^"]*")[^>]*>.*?</section>~si', $legacyTemplateMarkup, $legacyReviewsMatch) === 1) {
    $serviceContent['reviews_markup'] = preg_replace('~((?:src|href)=")(?:(?:\.\./)+)assets/~i', '$1/assets/', $legacyReviewsMatch[0]) ?? $legacyReviewsMatch[0];
}

if ($legacyMatch[1] === 'kapelnitsa-ot-zapoya' && is_string($legacyTemplateMarkup)
    && preg_match_all('~<table\b[^>]*class="[^"]*\bprices-table\b[^"]*"[^>]*>(.*?)</table>~si', $legacyTemplateMarkup, $dripPriceTables) > 0) {
    $sourceDripPrices = [];
    $dripPriceText = static function ($markup): string {
        $text = html_entity_decode(strip_tags((string) $markup), ENT_QUOTES | ENT_HTML5, 'UTF-8');
        $text = str_replace("\xC2\xA0", ' ', $text);
        return trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
    };
    foreach ($dripPriceTables[1] as $dripPriceTable) {
        if (preg_match_all('~<tr\b[^>]*>(.*?)</tr>~si', $dripPriceTable, $dripPriceRows) === false) { continue; }
        foreach ($dripPriceRows[1] as $dripPriceRow) {
            if (preg_match_all('~<t[dh]\b[^>]*>(.*?)</t[dh]>~si', $dripPriceRow, $dripPriceCells) < 3) { continue; }
            $cells = array_map($dripPriceText, $dripPriceCells[1]);
            $priceName = $cells[0] ?? '';
            if (preg_match('/\A(?:Вывод из запоя \((?:стандартная|двойная) капельница\)|Вывод из запоя [—-] усиленная капельница)\z/iu', $priceName) !== 1) { continue; }
            $priceDescription = $cells[1] ?? '';
            $priceAmount = $cells[2] ?? '';
            if ($priceAmount === '') { continue; }
            $sourceDripPrices[] = ['name' => $priceName, 'price' => $priceAmount, 'description' => $priceDescription];
        }
    }
    if ($sourceDripPrices) {
        $serviceContent['prices_title'] = 'Стоимость капельницы от запоя в ' . $legacyCity['prep'];
        $serviceContent['prices'] = $sourceDripPrices;
    }
}

if ($legacyMatch[1] === 'kodirovanie-ot-alkogolya') {
    $cityPrep = $legacyCity['prep'];
    $serviceContent = array_merge($serviceContent, [
        'page_variant' => 'coding',
        'h1' => 'Кодирование от алкоголя в ' . $cityPrep,
        'hero_badge' => '',
        'hero_price' => 'от 6 000 ₽',
        'prices_verified' => 'ноябрь 2026',
        'prices_verified_datetime' => '2026-11',
        'doctor_experience' => '15+ лет',
        'doctor_statement' => '«Лично контролирую качество выезда наших врачей»',
        'hero_cta' => 'Записаться на приём',
        'hero_features' => [
            ['icon' => 'ph-certificate', 'text' => 'Лицензия МЗ РФ'],
            ['icon' => 'ph-stethoscope', 'text' => 'Врачи с опытом от 10 лет'],
            ['icon' => 'ph-shield-check', 'text' => 'Полная анонимность'],
        ],
        'lead' => 'Кодирование при алкогольной зависимости проводится с участием врача-нарколога на дому или в клинике.',
        'prices_title' => 'Стоимость кодирования от алкоголя в ' . $cityPrep,
        'prices' => [
            ['name' => 'В/м кодирование 1 мес. «Эспераль»', 'price' => '6 000 ₽', 'description' => 'Внутримышечное кодирование препаратом «Эспераль» сроком на 1 месяц.'],
            ['name' => 'Кодирование «Эспераль»', 'price' => '6 000 ₽', 'description' => 'Медикаментозное кодирование препаратом «Эспераль» в стационаре.'],
            ['name' => 'Кодирование «Дисульфирам»', 'price' => '13 000 ₽', 'description' => 'Кодирование препаратом «Дисульфирам» после осмотра врача.'],
            ['name' => 'Вывод из запоя + кодирование на 6 месяцев', 'price' => '12 000 ₽', 'description' => 'Детоксикация и кодирование в/м или в/в с поддержкой на полгода.'],
            ['name' => 'Консультация нарколога', 'price' => '4 000 ₽', 'description' => 'Очный приём психиатра-нарколога с рекомендациями по лечению.'],
        ],
        'steps_title' => 'Как проходит кодирование от алкоголя в ' . $cityPrep,
        'steps' => [
            ['title' => 'Обращение и цель', 'text' => 'Сообщите, что именно хотите обсудить: кодирование, прежний срыв или выбор формата консультации.'],
            ['title' => 'Сбор сведений', 'text' => 'Врач уточнит употребление алкоголя, принимаемые лекарства, заболевания и прежние методы кодирования.'],
            ['title' => 'Осмотр и оценка', 'text' => 'Специалист оценит текущее состояние и определит, можно ли обсуждать процедуру сейчас или сначала нужна другая помощь.'],
            ['title' => 'Обсуждение метода', 'text' => 'Врач объяснит варианты, срок действия, ограничения, возможные риски и условия проведения.'],
            ['title' => 'Согласие и план', 'text' => 'Процедура проводится только после добровольного решения пациента. До начала согласуются формат, стоимость и рекомендации.'],
        ],
        'sections' => [[
            'eyebrow' => 'Варианты кодирования',
            'title' => 'Методы кодирования',
            'intro' => 'Подбираем способ после осмотра врача — с учётом состояния и срока, на который нужна поддержка.',
            'items' => [
                ['number' => '01', 'icon' => 'ph-syringe', 'title' => '«Эспераль» в/м', 'text' => 'Инъекция после осмотра, срок по показаниям.'],
                ['number' => '02', 'icon' => 'ph-pill', 'title' => '«Дисульфирам»', 'text' => 'Медикаментозное кодирование в клинике.'],
                ['number' => '03', 'icon' => 'ph-drop', 'title' => 'С выводом из запоя', 'text' => 'Сначала детокс, затем кодирование на срок.'],
                ['number' => '04', 'icon' => 'ph-house', 'title' => 'На дому или в стационаре', 'text' => 'Формат выбирает врач после осмотра.'],
            ],
        ]],
        'stats' => [],
        'faq_title' => 'Частые вопросы о кодировании от алкоголя в ' . $cityPrep,
        'faq' => [
            ['question' => 'Как проходит консультация перед кодированием?', 'answer' => 'Врач уточняет состояние, употребление алкоголя, заболевания, лекарства и прежний опыт. Затем объясняет возможные методы, ограничения и риски.'],
            ['question' => 'Можно ли провести процедуру на дому?', 'answer' => 'Формат определяет врач после оценки состояния и возможности безопасного проведения. Если есть медицинские риски, специалист предложит другой формат помощи.'],
            ['question' => 'Нужно ли сначала прекратить употребление алкоголя?', 'answer' => 'Условия подготовки зависят от состояния и выбранного метода. Их обсуждают с врачом; при опьянении или тяжёлом самочувствии сначала требуется оценка медицинской ситуации.'],
            ['question' => 'Какой метод лучше — «Эспераль» или «Дисульфирам»?', 'answer' => 'Универсально лучшего метода нет. Врач объяснит различия и ограничения, учитывая состояние пациента и медицинские сведения.'],
            ['question' => 'Сколько действует кодирование?', 'answer' => 'Срок зависит от метода и выбранного варианта. Его обсуждают заранее; точные условия указываются в рекомендациях врача.'],
            ['question' => 'Что будет, если употребить алкоголь после процедуры?', 'answer' => 'Реакция может быть опасной и зависит от применённого метода. Врач объясняет риски до процедуры. При выраженном ухудшении самочувствия вызывайте 112 или 103.'],
            ['question' => 'Можно ли закодировать человека без его согласия?', 'answer' => 'Нет. Процедуру проводят только после консультации и добровольного согласия самого пациента.'],
            ['question' => 'Сколько стоит кодирование?', 'answer' => 'Стоимость зависит от выбранного метода и препарата. Врач объяснит варианты и назовёт итоговую цену до проведения процедуры.'],
            ['question' => 'Сохраняется ли конфиденциальность обращения?', 'answer' => 'Сведения о факте обращения и здоровье относятся к врачебной тайне. Исключения возможны только в случаях, установленных законом.'],
            ['question' => 'Что делать, если человек сейчас в запое?', 'answer' => 'Сначала нужна оценка состояния врачом. Кодирование не заменяет помощь при интоксикации; при судорогах, потере сознания или нарушении дыхания вызывайте скорую помощь.'],
        ],
        'reviews' => $legacyCity['key'] === 'ivanovo' ? [
            ['author' => 'Тимофей Н.', 'text' => 'Долго крутил в голове, потом сам записался. Укол Эспераля сделали в клинике, всё объяснили заранее. Уже третий месяц без срывов. Если бы знал раньше, не тянул бы.', 'date' => '3 февраля 2026', 'source' => 'Яндекс Карты', 'avatar' => '/assets/images/reviews/kodirovanie/kod-ivanovo-01.webp', 'source_icon' => '/assets/icons/yandex-maps.svg', 'rating' => 5],
            ['author' => 'Олег', 'text' => 'Жена сказала либо кодируешься, либо живём отдельно. Выбрал укол на полгода. Дома сделали после осмотра. Страшно было только до процедуры, потом обычный день.', 'date' => '18 сентября 2025', 'source' => 'Яндекс Карты', 'avatar' => '/assets/images/reviews/kodirovanie/kod-ivanovo-02.webp', 'source_icon' => '/assets/icons/yandex-maps.svg', 'rating' => 5],
            ['author' => 'Валерий С.', 'text' => 'Сначала вывели, через пару дней закодировали. Я думал будут пугать. Нет, спокойно рассказали про реакцию на алкоголь и всё. Держусь, работу не прогуливаю.', 'date' => '27 мая 2025', 'source' => 'Яндекс Карты', 'avatar' => '/assets/images/reviews/kodirovanie/kod-ivanovo-03.webp', 'source_icon' => '/assets/icons/yandex-maps.svg', 'rating' => 5],
            ['author' => 'Денис Крутов', 'text' => 'Брата кодировали в Иваново после новогоднего загула. Он сам согласился, это главное. Цена как по телефону, без докидывания. Сейчас нормально ходит на смену.', 'date' => '11 января 2026', 'source' => 'Яндекс Карты', 'avatar' => '/assets/images/reviews/kodirovanie/kod-ivanovo-04.webp', 'source_icon' => '/assets/icons/yandex-maps.svg', 'rating' => 5],
            ['author' => 'Григорий', 'text' => 'Искал именно кодирование, не капельницу. Нашёл этих. Максим всё разложил по полочкам. Укол, памятка, звонок через неделю. Без воды и сказок.', 'date' => '4 июля 2025', 'source' => 'Яндекс Карты', 'avatar' => '/assets/images/reviews/kodirovanie/kod-ivanovo-05.webp', 'source_icon' => '/assets/icons/yandex-maps.svg', 'rating' => 5],
            ['author' => 'Анатолий П.', 'text' => 'Отцу сделали в стационаре. Он сначала ругался, потом сказал спасибо. Полгода прошло, не пьёт. Для семьи это уже другой человек.', 'date' => '22 ноября 2025', 'source' => 'Яндекс Карты', 'avatar' => '/assets/images/reviews/kodirovanie/kod-ivanovo-06.webp', 'source_icon' => '/assets/icons/yandex-maps.svg', 'rating' => 5],
        ] : [],
    ]);
    $legacyCodingSections = [];
    $serviceContent['faq'] = [];
    $serviceContent['reviews'] = [];
    if (is_string($legacyTemplateMarkup)) {
        foreach (['geography--districts', 'guidelines', 'stats'] as $legacySectionName) {
            $legacySectionPattern = '~<section\b(?=[^>]*\bclass="[^"]*\b' . preg_quote($legacySectionName, '~') . '\b[^"]*")[^>]*>.*?</section>~si';
            if (preg_match($legacySectionPattern, $legacyTemplateMarkup, $legacySectionMatch) === 1) {
                $legacyCodingSections[$legacySectionName === 'geography--districts' ? 'districts' : $legacySectionName] = $legacySectionMatch[0];
            }
        }
        $legacyCodingText = static function ($markup): string {
            $text = html_entity_decode(strip_tags((string) $markup), ENT_QUOTES | ENT_HTML5, 'UTF-8');
            $text = str_replace("\xC2\xA0", ' ', $text);
            return trim(preg_replace('/\s+/u', ' ', $text) ?? $text);
        };

        if (preg_match('~<h1\b[^>]*class="[^"]*\bhero__title\b[^"]*"[^>]*>(.*?)</h1>~si', $legacyTemplateMarkup, $legacyH1Match) === 1) {
            $legacySourceH1 = $legacyCodingText($legacyH1Match[1]);
            if ($legacySourceH1 !== '') { $serviceContent['h1'] = $legacySourceH1; }
        }

        if (preg_match('~<p\b[^>]*class="[^"]*\bhero__lead\b[^"]*"[^>]*>(.*?)</p>~si', $legacyTemplateMarkup, $legacyLeadMatch) === 1) {
            $legacyLeadMarkup = preg_replace('~<span\b[^>]*class="[^"]*\bhero__lead-call\b[^"]*"[^>]*>.*?</span>~si', '', $legacyLeadMatch[1]) ?? $legacyLeadMatch[1];
            $legacySourceLead = $legacyCodingText($legacyLeadMarkup);
            if ($legacySourceLead !== '') { $serviceContent['lead'] = $legacySourceLead; }
        }

        if (preg_match_all('~<li\b[^>]*class="[^"]*\bhero__feature\b[^"]*"[^>]*>.*?<span\b[^>]*class="[^"]*\bhero__feature-text\b[^"]*"[^>]*>(.*?)</span>.*?</li>~si', $legacyTemplateMarkup, $legacyFeatureMatches) > 0) {
            $featureIcons = ['ph-certificate', 'ph-stethoscope', 'ph-shield-check'];
            $sourceFeatures = [];
            foreach (array_slice($legacyFeatureMatches[1], 0, 3) as $featureIndex => $featureMarkup) {
                $featureText = $legacyCodingText($featureMarkup);
                if ($featureText !== '') { $sourceFeatures[] = ['icon' => $featureIcons[$featureIndex] ?? 'ph-check-circle', 'text' => $featureText]; }
            }
            if ($sourceFeatures) { $serviceContent['hero_features'] = $sourceFeatures; }
        }

        if (preg_match_all('~<li\b[^>]*class="[^"]*\bstages__item\b[^"]*"[^>]*>.*?<span\b[^>]*class="[^"]*\bstages__item-title\b[^"]*"[^>]*>(.*?)</span>.*?<p\b[^>]*class="[^"]*\bstages__item-text\b[^"]*"[^>]*>(.*?)</p>.*?</li>~si', $legacyTemplateMarkup, $legacyStepMatches, PREG_SET_ORDER) > 0) {
            $sourceSteps = [];
            foreach ($legacyStepMatches as $sourceStep) {
                $sourceSteps[] = ['title' => $legacyCodingText($sourceStep[1]), 'text' => $legacyCodingText($sourceStep[2])];
            }
            if ($sourceSteps) { $serviceContent['steps'] = $sourceSteps; }
        }

        if (preg_match_all('~<li\b[^>]*class="[^"]*\bincluded__item\b[^"]*"[^>]*>(.*?)</li>~si', $legacyTemplateMarkup, $legacyMethodMatches) > 0) {
            $sourceMethods = [];
            foreach (array_slice($legacyMethodMatches[1], 0, 4) as $methodIndex => $methodMarkup) {
                if (preg_match('~<span\b[^>]*class="[^"]*\bincluded__name\b[^"]*"[^>]*>(.*?)</span>~si', $methodMarkup, $methodNameMatch) !== 1
                    || preg_match('~<p\b[^>]*class="[^"]*\bincluded__text\b[^"]*"[^>]*>(.*?)</p>~si', $methodMarkup, $methodTextMatch) !== 1) { continue; }
                $sourceMethods[] = [
                    'number' => str_pad((string) ($methodIndex + 1), 2, '0', STR_PAD_LEFT),
                    'icon' => ['ph-syringe', 'ph-pill', 'ph-drop', 'ph-house'][$methodIndex] ?? 'ph-check-circle',
                    'title' => $legacyCodingText($methodNameMatch[1]),
                    'text' => $legacyCodingText($methodTextMatch[1]),
                ];
            }
            if ($sourceMethods) {
                $sourceMethodsIntro = '';
                if (preg_match('~<p\b[^>]*class="[^"]*\bincluded__lead\b[^"]*"[^>]*>(.*?)</p>~si', $legacyTemplateMarkup, $methodsIntroMatch) === 1) {
                    $sourceMethodsIntro = $legacyCodingText($methodsIntroMatch[1]);
                }
                $serviceContent['sections'] = [[
                    'eyebrow' => 'Методы кодирования',
                    'title' => 'Методы кодирования',
                    'intro' => $sourceMethodsIntro,
                    'items' => $sourceMethods,
                ]];
            }
        }

        if (preg_match_all('~<table\b[^>]*class="[^"]*\bprices-table\b[^"]*"[^>]*>(.*?)</table>~si', $legacyTemplateMarkup, $legacyPriceTables) > 0) {
            $sourcePrices = [];
            foreach ($legacyPriceTables[1] as $legacyPriceTable) {
                if (preg_match_all('~<tr\b[^>]*>(.*?)</tr>~si', $legacyPriceTable, $legacyPriceRows) === false) { continue; }
                foreach ($legacyPriceRows[1] as $legacyPriceRow) {
                    if (preg_match_all('~<t[dh]\b[^>]*>(.*?)</t[dh]>~si', $legacyPriceRow, $legacyPriceCells) < 3) { continue; }
                    $cells = array_map($legacyCodingText, $legacyPriceCells[1]);
                    $priceName = $cells[0] ?? '';
                    $priceDescription = $cells[1] ?? '';
                    $priceAmount = $cells[2] ?? '';
                    if ($priceName === '' || $priceAmount === ''
                        || preg_match('/кодир|консультация нарколога/iu', $priceName) !== 1) { continue; }
                    $sourcePrices[] = ['name' => $priceName, 'price' => $priceAmount, 'description' => $priceDescription];
                }
            }
            if ($sourcePrices) { $serviceContent['prices'] = $sourcePrices; }
        }

        if (preg_match('~<h2\b[^>]*class="[^"]*\bfaq__title\b[^"]*"[^>]*>(.*?)</h2>~si', $legacyTemplateMarkup, $legacyFaqTitleMatch) === 1) {
            $legacySourceFaqTitle = $legacyCodingText($legacyFaqTitleMatch[1]);
            if ($legacySourceFaqTitle !== '') { $serviceContent['faq_title'] = $legacySourceFaqTitle; }
        }

        if (preg_match_all('~<span\b[^>]*class="[^"]*\bfaq-item__question\b[^"]*"[^>]*>(.*?)</span>.*?<div\b[^>]*class="[^"]*\bfaq-item__answer\b[^"]*"[^>]*>(.*?)</div>~si', $legacyTemplateMarkup, $legacyFaqMatches, PREG_SET_ORDER) > 0) {
            $sourceFaq = [];
            foreach (array_slice($legacyFaqMatches, 0, 10) as $sourceFaqItem) {
                $sourceFaq[] = ['question' => $legacyCodingText($sourceFaqItem[1]), 'answer' => $legacyCodingText($sourceFaqItem[2])];
            }
            if ($sourceFaq) { $serviceContent['faq'] = $sourceFaq; }
        }

        if (preg_match_all('~<li\b(?=[^>]*class="[^"]*\breviews__item\b[^"]*")[^>]*>(.*?)</li>~si', $legacyTemplateMarkup, $legacyReviewMatches) > 0) {
            $sourceReviews = [];
            $normalizeLegacyAsset = static function ($path): string {
                $path = is_string($path) ? trim($path) : '';
                if (preg_match('~\A(?:\.\./)+assets/([a-z0-9_./-]+)\z~i', $path, $assetMatch) === 1) {
                    return '/assets/' . $assetMatch[1];
                }
                return str_starts_with($path, '/assets/') ? $path : '';
            };
            foreach (array_slice($legacyReviewMatches[1], 0, 10) as $reviewMarkup) {
                if (preg_match('~<span\b[^>]*class="[^"]*\breview-card__name\b[^"]*"[^>]*>(.*?)</span>~si', $reviewMarkup, $reviewNameMatch) !== 1
                    || preg_match('~<p\b[^>]*class="[^"]*\breview-card__text\b[^"]*"[^>]*>(.*?)</p>~si', $reviewMarkup, $reviewTextMatch) !== 1) { continue; }
                $review = ['author' => $legacyCodingText($reviewNameMatch[1]), 'text' => $legacyCodingText($reviewTextMatch[1])];
                if (preg_match('~<p\b[^>]*class="[^"]*\breview-card__meta\b[^"]*"[^>]*>(.*?)</p>~si', $reviewMarkup, $reviewMetaMatch) === 1) {
                    if (preg_match_all('~<span\b[^>]*>(.*?)</span>~si', $reviewMetaMatch[1], $reviewMetaSpans) > 0) {
                        $reviewMetaValues = array_map($legacyCodingText, $reviewMetaSpans[1]);
                        $review['date'] = trim(rtrim($reviewMetaValues[0] ?? '', " \t\n\r\0\x0B·"));
                        $review['source'] = trim($reviewMetaValues[count($reviewMetaValues) - 1] ?? '');
                    }
                    if (preg_match('~<img\b(?=[^>]*class="[^"]*\breview-card__source-icon\b[^"]*")[^>]*\bsrc="([^"]+)"~si', $reviewMetaMatch[1], $reviewSourceIconMatch) === 1) {
                        $review['source_icon'] = $normalizeLegacyAsset($reviewSourceIconMatch[1]);
                    }
                }
                if (preg_match('~<img\b(?=[^>]*class="[^"]*\breview-card__avatar\b[^"]*")[^>]*\bsrc="([^"]+)"~si', $reviewMarkup, $reviewAvatarMatch) === 1) {
                    $review['avatar'] = $normalizeLegacyAsset($reviewAvatarMatch[1]);
                }
                if (preg_match('~class="[^"]*\breview-card__stars\b[^"]*"[^>]*aria-label="[^"]*?([1-5])\s+из\s+5~si', $reviewMarkup, $reviewRatingMatch) === 1) {
                    $review['rating'] = (int) $reviewRatingMatch[1];
                }
                if ($review['author'] !== '' && $review['text'] !== '') { $sourceReviews[] = $review; }
            }
            if ($sourceReviews) { $serviceContent['reviews'] = $sourceReviews; }
        }
    }
}

if (($legacyMatch[1] ?? '') === 'kodirovanie-ot-alkogolya') {
    $sourceLead = trim((string) ($serviceContent['lead'] ?? ''));
    $leadParts = preg_split('/(?<=\.)\s+/u', $sourceLead, 2);
    $travelSentence = is_array($leadParts) ? trim((string) ($leadParts[1] ?? '')) : '';
    $serviceContent['lead'] = 'Врач-нарколог проводит кодирование от алкоголя на дому или в клинике. Перед процедурой врач объяснит варианты на основе «Эспераля» и «Дисульфирама» и их стоимость.'
        . ($travelSentence !== '' ? ' ' . $travelSentence : '');
}

$isOutreach = $legacyService['outreach'];
$related = [];
foreach ($legacyAllServices as $slug => $item) {
    if ($slug === $legacyMatch[1]) { continue; }
    $related[] = [
        'title' => $item['title'],
        'url' => $item['url'] ?? ('/uslugi/' . $slug . '/' . $legacySuffix),
        'slug' => $slug,
        'category' => $legacyServices[$slug]['category'],
        'description' => $item['text'],
    ];
}

if ($legacyMatch[1] === 'kodirovanie-ot-alkogolya') {
    // Suppress legacy rich/SEO sections for these routes; core page content is retained.
    $serviceContent['sections'] = [];

    $relatedServices = [
        [
            'slug' => 'lechenie-alkogolizma',
            'title' => 'Лечение алкоголизма',
            'description' => 'Врач оценивает длительность употребления, самочувствие и сопутствующие заболевания. На консультации обсуждают, какие этапы нужны дальше: медицинское наблюдение, амбулаторное лечение или стационар.',
        ],
        [
            'slug' => 'lechenie-alkogolizma__ambulatorno',
            'title' => 'Амбулаторное лечение алкоголизма',
            'description' => 'Если состояние позволяет обходиться без круглосуточного наблюдения, пациент приезжает на консультации и продолжает лечение амбулаторно. Врач согласует план встреч и оценивает изменения самочувствия.',
        ],
        [
            'slug' => 'lechenie-alkogolizma__v-stacionare',
            'title' => 'Лечение алкоголизма в стационаре',
            'description' => 'Стационар рассматривают, если состояние или риск осложнений требуют круглосуточного наблюдения. Перед госпитализацией врач оценивает симптомы и сопутствующие заболевания, затем объясняет задачи лечения в палате.',
        ],
        [
            'slug' => 'reabilitaciya__alkogolizm',
            'title' => 'Реабилитация при алкоголизме',
            'description' => 'После медицинской стабилизации можно обсудить программу реабилитации и поддержку в повседневной жизни. Содержание программы подбирают с учётом потребностей человека и согласованного плана лечения.',
        ],
    ];
    $serviceContent['related'] = array_map(static function (array $item) use ($legacySuffix): array {
        return [
            'title' => $item['title'],
            'url' => '/uslugi/' . str_replace('__', '/', $item['slug']) . '/' . $legacySuffix,
            'slug' => $item['slug'],
            'category' => 'alcohol_treatment',
            'description' => $item['description'],
        ];
    }, $relatedServices);
}

if ($legacyMatch[1] === 'kapelnitsa') {
    $serviceContent['related'] = [
        ['title' => 'Капельница при запое', 'url' => '/uslugi/kapelnitsa/ot-zapoya/' . $serviceSuffix, 'description' => 'Врач оценит симптомы и лекарства, затем решит, подходит ли капельница на дому. Стоимость — от 5 000 ₽.'],
        ['title' => 'Капельница при похмелье', 'url' => '/uslugi/kapelnitsa/ot-pokhmelya/' . $serviceSuffix, 'description' => 'Врач оценит самочувствие и показания к инфузионной терапии. План и стоимость согласуют после осмотра и до процедуры.'],
        ['title' => 'Вызов нарколога на дом', 'url' => '/uslugi/vyzov-narkologa/' . $serviceSuffix, 'description' => 'Врач осмотрит пациента, измерит давление и пульс, затем объяснит доступный формат помощи. Выезд — от 1 500 ₽.'],
        ['title' => 'Вывод из запоя', 'url' => '/uslugi/vyvod-iz-zapoya/' . $serviceSuffix, 'description' => 'После осмотра врач оценит риск осложнений и подберёт помощь на дому или объяснит, когда нужен стационар. Стоимость — от 5 000 ₽.'],
    ];
}

$serviceEscape = static fn($value): string => htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$serviceHrefIsSafe = static fn($value): bool => is_string($value) && preg_match('~\A/(?!/)[^\s<>"\']*\z~u', $value) === 1;
$serviceBreadcrumbHrefIsSafe = static function ($value) use ($legacySuffix): bool {
    if (!is_string($value) || preg_match('~\A/(?!/)[^\s<>"\']*\z~u', $value) !== 1) { return false; }
    if (preg_match('~\A/uslugi/[^/]+/.+\z~u', $value) !== 1) { return false; }
    if ($legacySuffix === '') { return !str_contains($value, '/oblast/'); }
    return str_ends_with($value, $legacySuffix);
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
if (($legacyMatch[1] ?? '') === 'kodirovanie-ot-alkogolya') {
    $serviceContent['lead'] = 'Перед процедурой нарколог обсудит, как человек употребляет алкоголь и какие методы уже пробовал. Врач объяснит подходящие варианты, их ограничения и стоимость; метод и дата процедуры — только после осмотра и согласия пациента.';
    $serviceContent['hero_features'] = [
        ['icon' => 'ph-stethoscope', 'title' => 'ОСМОТР ДО ПРОЦЕДУРЫ', 'description' => 'врач оценит состояние и ограничения'],
        ['icon' => 'ph-list-checks', 'title' => 'ВЫБОР МЕТОДА', 'description' => 'специалист объяснит доступные варианты'],
        ['icon' => 'ph-info', 'title' => 'УСЛОВИЯ ЗАРАНЕЕ', 'description' => 'стоимость и дальнейшие шаги обсудят до процедуры'],
    ];
} elseif (($legacyMatch[1] ?? '') === 'kapelnitsa-ot-zapoya') {
    $kapelnitsaBlogIvanovo = [
        'title' => 'Что нужно знать перед капельницей от запоя',
        'intro' => 'Как действует капельница, из чего состоит и достаточно ли одной процедуры для стабилизации состояния.',
        'items' => [
            [
                'slug' => 'pomogaet-li-kapelnitsa-ot-zapoya',
                'title' => 'Помогает ли капельница от запоя?',
                'description' => 'Возможности и ограничения процедуры.',
            ],
            [
                'slug' => 'chto-kapayut-pri-vyvode-iz-zapoya',
                'title' => 'Что капают при выводе из запоя?',
                'description' => 'Состав растворов и назначение препаратов.',
            ],
            [
                'slug' => 'kak-chasto-mozhno-delat-kapelnitsu-ot-zapoya',
                'title' => 'Как часто можно делать капельницу?',
                'description' => 'Количество процедур и показания к повторному осмотру.',
            ],
        ],
    ];
    $kapelnitsaBlogShuya = [
        'title' => 'Восстановление после капельницы от запоя',
        'intro' => 'Как может меняться самочувствие после процедуры, на какие симптомы обратить внимание и когда необходимо повторно обратиться за медицинской помощью.',
        'items' => [
            [
                'slug' => 'alkogol-posle-kapelnitsy-ot-zapoya',
                'title' => 'Самочувствие после капельницы',
                'description' => 'Изменения состояния в период восстановления.',
            ],
            [
                'slug' => 'ploho-posle-kapelnitsy-ot-zapoya',
                'title' => 'Почему после капельницы может стать плохо',
                'description' => 'Причины ухудшения состояния и опасные симптомы.',
            ],
            [
                'slug' => 'protivopokazaniya-k-kapelnitse-ot-zapoya',
                'title' => 'Рекомендации после капельницы',
                'description' => 'Дальнейшее восстановление и медицинское наблюдение.',
            ],
        ],
    ];
    $serviceContent['blog_pick_sections'] = ($legacyCity['key'] ?? '') === 'shuya'
        ? [$kapelnitsaBlogShuya]
        : [$kapelnitsaBlogIvanovo];
    $serviceContent['lead'] = 'Врач осмотрит пациента, уточнит симптомы и принимаемые лекарства. После оценки объяснит, подходит ли капельница и безопасно ли продолжать помощь на дому. План и стоимость обсудят до процедуры.';
    $serviceContent['hero_features'] = [
        ['icon' => 'ph-stethoscope', 'title' => 'ОСМОТР ДО КАПЕЛЬНИЦЫ', 'description' => 'врач сначала оценит состояние'],
        ['icon' => 'ph-first-aid-kit', 'title' => 'ТЕРАПИЯ ПО ПОКАЗАНИЯМ', 'description' => 'решение после медицинской оценки'],
        ['icon' => 'ph-house', 'title' => 'ПОМОЩЬ ДОМА', 'description' => 'если этот формат подходит пациенту'],
    ];
} elseif (($legacyMatch[1] ?? '') === 'kapelnitsa-ot-pohmelya') {
    $serviceContent['lead'] = 'Врач уточнит, сколько алкоголя было выпито, какие лекарства принимает пациент и что его беспокоит. После осмотра объяснит, подходит ли инфузионная терапия в этой ситуации. Капельницу ставят только при наличии показаний.';
    $serviceContent['hero_features'] = [
        ['icon' => 'ph-heartbeat', 'title' => 'ОЦЕНКА СИМПТОМОВ', 'description' => 'врач выяснит причину плохого самочувствия'],
        ['icon' => 'ph-stethoscope', 'title' => 'ПО НАЗНАЧЕНИЮ ВРАЧА', 'description' => 'капельницу ставят после осмотра'],
        ['icon' => 'ph-chat-circle-text', 'title' => 'РЕКОМЕНДАЦИИ ПОСЛЕ', 'description' => 'что делать дальше и на что обратить внимание'],
    ];
} elseif (($legacyMatch[1] ?? '') === 'vyvod-iz-zapoya') {
    $serviceContent['lead'] = 'Врач приедет домой, оценит самочувствие, симптомы и возможные осложнения. Если состояние позволяет остаться дома, подберёт помощь и объяснит, что делать дальше. Если нужен другой формат лечения, врач объяснит пациенту и близким, какой следующий шаг.';
    $serviceContent['hero_features'] = [
        ['icon' => 'ph-stethoscope', 'title' => 'СНАЧАЛА ОСМОТР', 'description' => 'оценка симптомов и рисков перед назначением'],
        ['icon' => 'ph-house', 'title' => 'ПОМОЩЬ ДОМА', 'description' => 'если домашний формат подходит пациенту'],
        ['icon' => 'ph-path', 'title' => 'ПОНЯТНЫЙ ПЛАН', 'description' => 'что делать после осмотра и процедуры'],
    ];
}
$outreachFaq = (require __DIR__ . '/../../data/outreach_faq.php')($legacyMatch[1], $legacyCity);
if ($outreachFaq) {
    $serviceContent['faq'] = $outreachFaq;
}
$legacyLandingContextReady = true;
