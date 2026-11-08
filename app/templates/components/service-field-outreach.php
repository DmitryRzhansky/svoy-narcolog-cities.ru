<?php
if (!defined('SITE_RENDERING') || !isset($outreachData) || !is_array($outreachData)) { return; }
$fieldEscape = static fn($value): string => htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$fieldFormatRouteTime = require __DIR__ . '/route-estimate-format.php';
$fieldHeading = is_callable($serviceHeadingMarkup ?? null) ? $serviceHeadingMarkup : $fieldEscape;
$fieldLocation = (string) ($outreachData['location_key'] ?? 'ivanovo');
$fieldLocationName = (string) ($outreachData['location_name'] ?? 'Иваново');
$fieldReferencePath = dirname(__DIR__, 2) . '/data/outreach_reference.json';
$fieldReferences = is_file($fieldReferencePath) ? json_decode((string) file_get_contents($fieldReferencePath), true) : [];
$fieldReference = is_array($fieldReferences[$fieldLocation] ?? null) ? $fieldReferences[$fieldLocation] : [];
$fieldIncludeReference = $outreachData['include_reference'] ?? true;
$fieldDistricts = $fieldIncludeReference ? ($fieldReference['districts'] ?? []) : [];
$fieldStats = $fieldIncludeReference ? ($fieldReference['stats'] ?? []) : [];
$fieldAreaRoutesPath = dirname(__DIR__, 2) . '/data/service_area_route_estimates.json';
$fieldAreaRoutes = is_file($fieldAreaRoutesPath) ? json_decode((string) file_get_contents($fieldAreaRoutesPath), true) : [];
$fieldCities = [
    'shuya' => ['name' => 'Шуя', 'target' => 'пл. Ленина', 'target_label' => 'пл. Ленина'],
    'kineshma' => ['name' => 'Кинешма', 'target' => 'Волжский бульвар', 'target_label' => 'Волжский бульвар'],
    'kokhma' => ['name' => 'Кохма', 'target' => 'пл. Октябрьская', 'target_label' => 'пл. Октябрьская'],
    'furmanov' => ['name' => 'Фурманов', 'target' => 'сквер у ДК', 'target_label' => 'ул. Советская, 7'],
    'privolzhsk' => ['name' => 'Приволжск', 'target' => 'сквер у администрации', 'target_label' => 'ул. Революционная, 63'],
];
$fieldEquipment = [
    [
        'name' => 'Реанимационный набор',
        'label' => 'Комплект экстренной помощи Gima 3',
        'image' => 'resuscitation-kit-gima.jpg',
        'alt' => 'Открытая медицинская сумка экстренной помощи с дыхательным мешком, маской и инструментами',
        'sections' => [
            ['title' => 'Что внутри', 'text' => 'ручной респиратор Ambu SPUR II (мешок 1600 мл, с резервуаром для кислорода), ларингоскоп Heine Classic+ F.O. с клинками Макинтош №2–4, глоссофарингеальные и назофарингеальные воздуховоды, кислородный баллон 5 л с редуктором и кислородной маской.'],
            ['title' => 'Кто применяет', 'text' => 'только врач с действующим сертификатом по неотложной медицине / анестезиологии-реаниматологии. Средний и младший медперсонал набор не применяет.'],
            ['title' => 'Когда открывается', 'items' => [
                'SpO₂ < 90% на фоне дополнительного кислорода;',
                'отсутствие самостоятельного дыхания или частота дыхания < 8 или > 40 в минуту;',
                'остановка кровообращения — начало СЛР по протоколу Европейского совета реанимации;',
                'шкала комы Глазго < 8 баллов с невозможностью защитить дыхательные пути.',
            ]],
            ['title' => 'Когда НЕ берём', 'text' => 'при плановой консультации по вопросам лечения зависимости, если пациент в стабильном состоянии и нет признаков острой интоксикации или нарушения дыхания, реанимационный набор остаётся в машине; врач берёт с собой только необходимое для осмотра.'],
        ],
    ],
    [
        'name' => 'Мешок Амбу',
        'label' => 'Респиратор Ambu SPUR II Adult',
        'image' => 'ambu-spur-ii-product.jpg',
        'alt' => 'Ручной респиратор Ambu SPUR II Adult с кислородным резервуаром и маской',
        'sections' => [
            ['title' => 'Как применяется', 'text' => 'вентиляция по маске техникой «врач–помощник» (E–C-grip), 10–12 вдохов в минуту; при подключении к кислороду достигается FiO₂ до 100%. Контроль эффективности — по экскурсии грудной клетки и цвету кожи.'],
            ['title' => 'Критерий достаточности', 'text' => 'SpO₂ ≥ 94% в течение 5 минут вентиляции. Не достигли — врач переходит к воздуховодам и готовит дыхательные пути к защите, одновременно вызывая реанимационную бригаду. Мешок Амбу не заменяет скорую — он удерживает пациента живым до её приезда.'],
        ],
    ],
    [
        'name' => 'Ларингоскоп',
        'label' => 'Ларингоскоп HEINE Classic+ F.O.',
        'image' => 'laryngoscope-heine.jpg',
        'alt' => 'Набор ларингоскопа HEINE Classic+ F.O. с рукоятью и клинками',
        'sections' => [
            ['title' => 'Специфика', 'text' => 'оптоволоконная подсветка (не гаснет от толчков и мороза, в отличие от ламповых), рукоять с зарядкой в укладке, клинки №2 (дети), №3 (взрослые), №4 (крупные пациенты). Стерилизация после каждого применения — влажная термодезинфекция, пакет с индикатором, журнал учёта.'],
            ['title' => 'Когда доходим до ларингоскопа', 'text' => 'только при неэффективности маочной вентиляции. Интубация на адресе выполняется врачом с правами анестезиолога-реаниматолога и оформляется в протоколе неотложной помощи; во всех остальных случаях до прибытия скорой — восстановление проходимости воздуховодами.'],
        ],
    ],
    [
        'name' => 'Аппарат ЭКГ',
        'label' => '12-канальный ЭКГ EDAN SE-12 Express',
        'image' => 'ecg-machine.jpg',
        'alt' => 'Портативный 12-канальный электрокардиограф EDAN SE-12 Express',
        'sections' => [
            ['title' => 'Что снимаем', 'text' => '12-канальная ЭКГ с автоматической интерпретацией и распечаткой на термобумаге на месте — результат пациент получает в руки до ухода врача. Аппарат распознаёт ритм пейсмейкера и имеет программу тромболизиса для ишемического инфаркта.'],
            ['title' => 'Протокол', 'text' => '10 электродов, запись 10 секунд с фильтрацией сетевых помех 50 Гц; при подозрении на ишемию — дополнительно правосторонние (V3R–V4R) и задние (V7–V9) отведения.'],
            ['title' => 'Обязательные показания (выезд не считается завершённым без ЭКГ)', 'items' => [
                'боль в груди любого характера у пациента старше 40 лет или с факторами риска;',
                'нарушения ритма по пальпации пульса или словам пациента;',
                'обморок, предобморочное состояние;',
                'давление < 90/60 без явной причины.',
            ]],
            ['title' => 'Что дальше с результатом', 'text' => 'ЭКГ с расшифровкой заносится в карту вызова; при инфарктных изменениях фото передаётся кардиологу для решения о тромболизисе/госпитализации до прибытия скорой.'],
        ],
    ],
    [
        'name' => 'Тонометр',
        'label' => 'Тонометр Omron M2 Basic HEM-7121-RU',
        'image' => 'tonometer-omron.jpg',
        'alt' => 'Автоматический тонометр Omron M2 Basic с манжетой',
        'sections' => [
            ['title' => 'Протокол измерения', 'text' => '5 минут покоя, манжета на уровне сердца, рука без одежды. Первое измерение — на обеих руках, далее — на руке с большим давлением; повторное через 2–3 минуты, чтобы отсечь «эффект белого халата».'],
            ['title' => 'Регистрация', 'text' => 'давление и пульс записываются в карту с указанием руки и положения пациента (лёжа/сидя).'],
            ['title' => 'Особый случай', 'text' => 'при окружности плеча > 42 см стандартная манжета Omron M2 завышает цифры — обязательна усиленная манжета Omron HEM-RML31, она лежит в машине отдельно.'],
        ],
    ],
    [
        'name' => 'Пульсоксиметр',
        'label' => 'Пульсоксиметр Contec CMS50D',
        'image' => 'pulse-oximeter-contec.jpg',
        'alt' => 'Пальцевой пульсоксиметр Contec CMS50D',
        'sections' => [
            ['title' => 'Что фиксируем', 'text' => 'SpO₂ и пульс непрерывно, контроль не реже одного раза в 10 минут при наблюдении.'],
            ['title' => 'Критические пороги', 'items' => [
                'SpO₂ < 94% — назначение кислорода и поиск причины;',
                'SpO₂ < 90% — реанимационный кейс готовится к открытию;',
                'SpO₂ < 85% — немедленное вмешательство на дыхательных путях.',
            ]],
            ['title' => 'Ограничения — честно', 'text' => 'Contec CMS50D отлично работает на обычных пациентах, но при холодных руках, шоке или отёках показания недостоверны — врач оценивает цифру вместе с клиникой, а не вместо неё.'],
        ],
    ],
    [
        'name' => 'Глюкометр',
        'label' => 'Глюкометр OneTouch Verio IQ',
        'image' => 'glucometer.jpg',
        'alt' => 'Портативный глюкометр и тест-полоски',
        'credit' => 'Celeda',
        'license' => 'CC BY-SA 4.0',
        'sections' => [
            ['title' => 'Точность', 'text' => 'Погрешность ±10% — достаточно для экстренной диагностики гипогликемии на адресе.'],
            ['title' => 'Когда замер обязателен', 'items' => [
                'нарушение сознания любой степени (гипогликемию исключаем до диагноза «инсульт»);',
                'потливость, тремор, агрессия, спутанность — особенно у диабетиков и пожилых;',
                'перед инфузионной терапией пациентам с сахарным диабетом.',
            ]],
            ['title' => 'Порог действий', 'text' => 'глюкоза < 3,9 ммоль/л — внутривенно 40% раствор глюкозы по протоколу (или сладкий раствор per os при сохранном глотании), обязательный контроль через 15 минут до нормализации сознания.'],
        ],
    ],
    [
        'name' => 'Укладка с препаратами',
        'label' => 'Препараты для выездной наркологической помощи',
        'image' => 'emergency-medication.jpg',
        'alt' => 'Ампулы с лекарственными препаратами для неотложной помощи',
        'sections' => [
            ['title' => 'Состав', 'text' => 'лекарственные препараты и расходные материалы для помощи при алкогольном абстинентном состоянии (синдроме отмены алкоголя) и сопутствующих симптомах. Конкретные препараты и способ введения врач выбирает после осмотра с учётом состояния пациента и противопоказаний; инфузионная терапия назначается по показаниям.'],
            ['title' => 'Контроль и маршрутизация', 'text' => 'укладка опечатана, сроки годности и комплектность проверяются до каждой смены, журнал контроля ведёт старшая медсестра; просроченные препараты заменяются до выезда. При средней или тяжёлой степени состояния, судорогах либо отсутствии эффекта от амбулаторного лечения врач организует госпитализацию.'],
        ],
    ],
    [
        'name' => 'Укладка с растворами',
        'label' => 'Раствор NaCl 0,9% Baxter',
        'image' => 'iv-solution-bag.png',
        'alt' => 'Пакет стерильного раствора натрия хлорида 0,9% Baxter для инфузий',
        'sections' => [
            ['title' => 'Что возим', 'text' => 'физраствор 0,9% NaCl (Дальхимфарм), Рингер-лактат (Озон), 5% глюкоза (Гемофарм); системы для инфузии с воздухоуловителем, катетеры в/в 18G–22G, жгут, антисептик. Объёма укладки хватает на полноценную стартовую инфузионную терапию — не на один «для галочки» флакон.'],
            ['title' => 'Когда инфузия ставится на адресе', 'items' => [
                'признаки гиповолемии и обезвоживания (рвота, диарея, интоксикация);',
                'необходимость быстрого введения препаратов без в/м формы;',
                'стабилизация гемодинамики перед транспортировкой.',
            ]],
            ['title' => 'Когда НЕ ставим', 'text' => '«капельница для профилактики», «почистить сосуды», «для тонуса» — без клинических показаний врач отказывает и объясняет почему. Это защищает и пациента, и врача.'],
        ],
    ],
];
$fieldEquipmentIcons = [
    'Что внутри' => 'aid',
    'Кто применяет' => 'user',
    'Когда открывается' => 'heart',
    'Когда НЕ берём' => 'shield',
    'Как применяется' => 'heart',
    'Критерий достаточности' => 'check-circle',
    'Специфика' => 'stethoscope',
    'Когда доходим до ларингоскопа' => 'stethoscope',
    'Что снимаем' => 'heart',
    'Протокол' => 'list',
    'Обязательные показания (выезд не считается завершённым без ЭКГ)' => 'check-circle',
    'Что дальше с результатом' => 'hospital',
    'Протокол измерения' => 'target',
    'Регистрация' => 'list',
    'Особый случай' => 'info',
    'Что фиксируем' => 'heart',
    'Критические пороги' => 'shield',
    'Ограничения — честно' => 'info',
    'Точность' => 'target',
    'Когда замер обязателен' => 'check-circle',
    'Порог действий' => 'heart',
    'Состав' => 'aid',
    'Контроль и маршрутизация' => 'ambulance',
    'Что возим' => 'drop',
    'Когда инфузия ставится на адресе' => 'drop',
    'Когда НЕ ставим' => 'shield',
];
$fieldVehicles = [
    [
        'name' => 'Hyundai Creta',
        'role' => 'основной экипаж вывода из запоя',
        'image' => 'hyundai-creta.webp',
        'alt' => 'Красный Hyundai Creta второго поколения',
        'width' => 1280,
        'height' => 750,
        'year' => '2022, второе поколение (SU2).',
        'facts' => 'багажник 433 л, клиренс 190 мм. 433 л — это реанимационный кейс, инфузионная укладка и ЭКГ Cardiovit AT-102 в фирменном чемодане, при этом остаётся место для вещей пациента, которого после детоксикации часто нужно устроить в машине до состояния, когда его отпустят домой.',
        'purpose' => 'основная масса выездов — вывод из запоя на дому, снятие абстинентного синдрома, купирование похмелья. Creta проходит там, где фургон встанет или не развернётся: плотная застройка, узкие дворы, частный сектор. Высокая посадка — врач быстро оценивает пациента ещё у подъезда.',
        'when' => 'стандартные наркологические вызовы по городу. Реанимационный кейс и кислородный баллон 5 л в багажнике — всегда, независимо от типа вызова: алкогольная интоксикация с рвотой и риском аспирации — не редкость даже на «обычном» запое.',
    ],
    [
        'name' => 'Škoda Karoq',
        'role' => 'экипаж «город + район»',
        'image' => 'skoda-karoq.webp',
        'alt' => 'Белая Škoda Karoq спереди',
        'width' => 1777,
        'height' => 885,
        'year' => '2021.',
        'facts' => 'багажник 479 л, с системой VarioFlex (сдвижные/снимаемые задние сиденья) — до 588 л и до 1810 л со сложенным рядом. Практический смысл для выезда: при необходимости транспортировки пациента в стационар задний ряд раскладывается в ровную поверхность — пациент в состоянии средней тяжести едет лёжа, а не согнувшись.',
        'purpose' => 'выезды в ближайшие районы и посёлки — в частном секторе, где распространены запойные состояния, важен запас хода и устойчивость на разбитой дороге. Клиренс 194 мм и мотор 1.4 TSI (150 л.с.) — укладывается в ориентир «до 40 минут до адреса» даже за городом, что критично при передозировках и острой алкогольной интоксикации.',
        'when' => 'вызовы с транспортировкой (показания к стационару: не купируемая рвота, судороги, делирий), выезды с двумя специалистами — врач + фельдшер, стандартная наркологическая бригада.',
    ],
    [
        'name' => 'Volkswagen Passat',
        'role' => '«скоростной» экипаж',
        'image' => 'volkswagen-passat.webp',
        'alt' => 'Тёмно-серый седан Volkswagen Passat B8',
        'width' => 1800,
        'height' => 1246,
        'year' => '2020, кузов B8.',
        'facts' => 'седан, багажник 586 л — самый большой в легковом классе. 586 л вмещает полный комплект выездного нарколога (реанимационный кейс + укладки + ЭКГ) с запасом на 30–40%, что важно зимой, когда к комплекту добавляются тёплые вещи пациента и дополнительные расходники.',
        'purpose' => 'экстренные вызовы, где решают минуты: острая алкогольная интоксикация с угнетением дыхания, передозировка психоактивными веществами, смешанные отравления. 2.0 TDI с автоматом держит трассу устойчиво, шумоизоляция позволяет врачу по дороге связаться с токсикологом и согласовать тактику до прибытия в стационар.',
        'when' => 'экстренные и неотложные вызовы, межгород до 100–150 км, эвакуация пациента в наркологический стационар другого города. Стандартные запои на Passat не ездим — экономика вызова не та, его держим для состояний, где скорость — часть лечения.',
    ],
    [
        'name' => 'Volkswagen Multivan',
        'role' => 'экипаж «бригада / транспортировка»',
        'image' => 'volkswagen-multivan.webp',
        'alt' => 'Серый Volkswagen Multivan T6.1',
        'width' => 1538,
        'height' => 1023,
        'year' => '2021, T6.1.',
        'facts' => 'багажное отделение ≈750 л в короткой базе, салон с капитанскими креслами на поворотном механизме. Раздельные кресла второго ряда: пациент едет на одном, рядом — врач с пульсоксиметром на пальце пациента и видом на монитор, а не через плечо водителя. При агрессивном поведении пациента в абстиненции раздельные кресла и просторный салон — физическая безопасность бригады.',
        'purpose' => 'выезды укомплектованной бригады (врач + фельдшер), транспортировка пациентов в стационар, выезды к пациентам с сопровождающими, паллиативные перевозки. В наркологии часто вызывают родственники пациента — в Multivan врач, пациент и два сопровождающих размещаются без складок.',
        'when' => 'по заявке диспетчера, когда в карточке вызова указано: «пациент агрессивен», «нужен подъём с этажа», «едет с сопровождающими», «бригада из двух специалистов». Заявка «стандартный вывод из запоя» — Multivan не тратим, его пробег дороже.',
    ],
];
?>
<?php if ($fieldDistricts): ?>
<section class="service-page__section field-service" aria-labelledby="field-districts-title">
  <h2 class="service-page__title" id="field-districts-title"><?= $fieldHeading('Где работает выездная служба: ' . $fieldLocationName) ?></h2>
  <p>Специалист может приехать по согласованному адресу в городе и ближайших районах. Среди ориентиров, по которым принимаются обращения:</p>
  <ul class="field-service__districts"><?php foreach ($fieldDistricts as $district): ?><li><?= $fieldEscape($district) ?></li><?php endforeach; ?></ul>
  <p>Другие адреса, время и возможность выезда уточняйте при обращении.</p>
</section>
<?php endif; ?>
<?php if ($fieldStats): ?>
<section class="stats" aria-labelledby="field-stats-title">
  <div class="stats__header"><h2 class="stats__title" id="field-stats-title"><?= $fieldHeading('Статистика обращений: ' . $fieldLocationName) ?></h2></div>
  <ul class="stats__panel"><?php foreach ($fieldStats as $stat): ?><li class="stats__item"><p class="stats__value"><?= $fieldEscape($stat['value'] ?? '') ?></p><p class="stats__label"><?= $fieldEscape($stat['label'] ?? '') ?></p><p class="stats__note"><?= $fieldEscape($stat['note'] ?? '') ?></p></li><?php endforeach; ?></ul>
  <p class="stats__source">Мы собираем статистику на основе данных колл-трекинга и обновляем её каждые 12 месяцев.</p>
</section>
<?php endif; ?>
<section class="service-page__section service-field-rich" aria-labelledby="field-service-title" data-outreach-tabs>
  <header class="service-field-rich__header">
    <div><h2 class="service-page__title" id="field-service-title"><?= $fieldHeading('Как работает наша выездная служба') ?></h2></div>
    <p>Диспетчер принимает обращение, уточняет адрес и состояние пациента, затем согласовывает выезд. Специалист приезжает с необходимым оснащением, проводит осмотр и обсуждает дальнейшую помощь.</p>
  </header>
  <div class="service-field-rich__tabs" role="tablist" aria-label="Разделы выездной службы">
    <button type="button" role="tab" id="field-tab-equipment" aria-controls="field-panel-equipment" aria-selected="true" data-outreach-tab="equipment"><span class="icon icon--stethoscope" aria-hidden="true"></span> Оборудование</button>
    <button type="button" role="tab" id="field-tab-geography" aria-controls="field-panel-geography" aria-selected="false" tabindex="-1" data-outreach-tab="geography"><span class="icon icon--pin" aria-hidden="true"></span> Районы выезда</button>
    <button type="button" role="tab" id="field-tab-transport" aria-controls="field-panel-transport" aria-selected="false" tabindex="-1" data-outreach-tab="transport"><span class="icon icon--ambulance" aria-hidden="true"></span> Автомобили</button>
    <button type="button" role="tab" id="field-tab-stats" aria-controls="field-panel-stats" aria-selected="false" tabindex="-1" data-outreach-tab="stats"><span class="icon icon--timer" aria-hidden="true"></span> Статистика</button>
  </div>

  <div class="service-field-rich__panel" id="field-panel-equipment" role="tabpanel" aria-labelledby="field-tab-equipment" data-outreach-panel="equipment">
    <div class="service-field-rich__panel-intro"><div><p class="service-field-rich__panel-title">Оборудование выездного врача</p></div><p>Мы не работаем «на глазок»: каждый выезд оснащён как кабинет функциональной диагностики и неотложной помощи, перенесённый на адрес.</p></div>
    <div class="service-field-rich__equipment" data-outreach-tabs>
      <div class="service-field-rich__equipment-tabs" role="tablist" aria-label="Выберите оборудование">
        <?php foreach ($fieldEquipment as $index => $item): ?><button type="button" role="tab" id="field-device-tab-<?= $index ?>" aria-controls="field-device-panel-<?= $index ?>" aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"<?= $index === 0 ? '' : ' tabindex="-1"' ?> data-outreach-tab="<?= $index ?>"><?= $fieldEscape($item['name']) ?></button><?php endforeach; ?>
      </div>
      <?php foreach ($fieldEquipment as $index => $item): ?>
      <article class="service-field-rich__device service-field-rich__equipment-device" role="tabpanel" id="field-device-panel-<?= $index ?>" aria-labelledby="field-device-tab-<?= $index ?>" data-outreach-panel="<?= $index ?>">
        <figure class="service-field-rich__device-image">
          <img src="/assets/images/service-equipment/<?= $fieldEscape($item['image']) ?>" alt="<?= $fieldEscape($item['alt']) ?>" loading="lazy" decoding="async">
          <figcaption class="service-field-rich__device-label">
            <span><?= $fieldEscape($item['label'] ?? $item['name']) ?></span>
          </figcaption>
        </figure>
        <div class="service-field-rich__device-info">
          <div class="service-field-rich__device-copy">
            <?php foreach ($item['sections'] as $section): ?>
            <section class="service-field-rich__device-section">
              <span class="service-field-rich__info-icon" aria-hidden="true"><span class="icon icon--<?= $fieldEscape($fieldEquipmentIcons[$section['title']] ?? 'info') ?>"></span></span>
              <div class="service-field-rich__info-content">
                <p class="service-field-rich__device-section-title"><?= $fieldEscape($section['title']) ?></p>
                <?php if (isset($section['text'])): ?><p><?= $fieldEscape($section['text']) ?></p><?php endif; ?>
                <?php if (!empty($section['items'])): ?><ul><?php foreach ($section['items'] as $detail): ?><li><?= $fieldEscape($detail) ?></li><?php endforeach; ?></ul><?php endif; ?>
              </div>
            </section>
            <?php endforeach; ?>
          </div>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="service-field-rich__panel" id="field-panel-geography" role="tabpanel" aria-labelledby="field-tab-geography" data-outreach-panel="geography">
    <div class="service-field-rich__geo">
      <div class="service-field-rich__districts" data-outreach-geography-target></div>
      <div><p class="service-field-rich__panel-title">Иваново и города области</p><p>Принимаем обращения из Иванова, Шуи, Кинешмы, Кохмы, Фурманова и Приволжска. Для каждого района и ориентира на странице время маршрута рассчитано отдельно от ул. Жиделёва, 21 по автомобильной дорожной сети OpenStreetMap сервисом OSRM.</p><p><?= $fieldEscape($outreachData['travel'] ?? 'Расчёт показывает длительность поездки до выбранной точки и округлён до ближайшей минуты. Текущие пробки и время формирования экипажа не учтены, поэтому это не фактическое время приезда врача.') ?></p></div>
      <div class="service-field-rich__route-list"><span>Маршрут до выбранного ориентира в каждом городе</span><ul><?php foreach ($fieldCities as $key => $city): $route = $fieldAreaRoutes['service_areas'][$key][$city['target']] ?? []; ?><li><span><?= $fieldEscape($city['name'] . ' — ' . $city['target_label']) ?></span><strong><?= $fieldEscape($fieldFormatRouteTime($route) ?? '') ?></strong></li><?php endforeach; ?></ul></div>
    </div>
  </div>

  <div class="service-field-rich__panel" id="field-panel-transport" role="tabpanel" aria-labelledby="field-tab-transport" data-outreach-panel="transport">
    <div class="service-field-rich__transport-intro"><p class="service-field-rich__panel-title">Автомобили выездной службы</p><p>Врач приезжает не «на чём придётся»: автопарк подобран под задачи наркологического выезда — от срочного вызова при передозировке до планового вывода из запоя и транспортировки в стационар. Каждая машина проходит ежедневный осмотр перед сменой, техническое обслуживание каждые 10 000 км, сезонную смену резины (зима — с ноября по апрель, по региону) и застрахована по ОСАГО и КАСКО.</p></div>
    <div class="service-field-rich__vehicles" data-outreach-tabs>
      <div class="service-field-rich__equipment-tabs" role="tablist" aria-label="Выберите автомобиль">
        <?php foreach ($fieldVehicles as $index => $vehicle): ?><button type="button" role="tab" id="field-vehicle-tab-<?= $index ?>" aria-controls="field-vehicle-panel-<?= $index ?>" aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"<?= $index === 0 ? '' : ' tabindex="-1"' ?> data-outreach-tab="<?= $index ?>"><?= $fieldEscape($vehicle['name']) ?></button><?php endforeach; ?>
      </div>
      <?php foreach ($fieldVehicles as $index => $vehicle): ?>
      <article class="service-field-rich__device service-field-rich__vehicle-device" role="tabpanel" id="field-vehicle-panel-<?= $index ?>" aria-labelledby="field-vehicle-tab-<?= $index ?>" data-outreach-panel="<?= $index ?>">
        <?php $vehicleImage = '/assets/images/service-vehicles/' . $vehicle['image']; ?>
        <figure class="service-field-rich__device-image">
          <?php if (is_file(dirname(__DIR__, 3) . $vehicleImage)): ?><img src="<?= $fieldEscape($vehicleImage) ?>" alt="<?= $fieldEscape($vehicle['alt']) ?>" width="<?= $fieldEscape((string) $vehicle['width']) ?>" height="<?= $fieldEscape((string) $vehicle['height']) ?>" loading="lazy" decoding="async"><?php endif; ?>
          <figcaption class="service-field-rich__device-label"><span><?= $fieldEscape($vehicle['name']) ?> — <?= $fieldEscape($vehicle['role']) ?></span></figcaption>
        </figure>
        <div class="service-field-rich__device-info service-field-rich__vehicle-info">
          <?php foreach ([
              ['icon' => 'certificate', 'title' => 'Год выпуска', 'text' => $vehicle['year']],
              ['icon' => 'info', 'title' => 'Факты по машине', 'text' => $vehicle['facts']],
              ['icon' => 'target', 'title' => 'Зачем в парке', 'text' => $vehicle['purpose']],
              ['icon' => 'ambulance', 'title' => 'Когда выделяется', 'text' => $vehicle['when']],
          ] as $detail): ?>
          <div class="service-field-rich__vehicle-detail">
            <span class="service-field-rich__info-icon" aria-hidden="true"><span class="icon icon--<?= $fieldEscape($detail['icon']) ?>"></span></span>
            <div class="service-field-rich__info-content"><p class="service-field-rich__device-section-title"><?= $fieldEscape($detail['title']) ?></p><p><?= $fieldEscape($detail['text']) ?></p></div>
          </div>
          <?php endforeach; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <section class="service-field-rich__dispatch-order" aria-labelledby="field-vehicle-order-title">
      <p class="service-field-rich__panel-title" id="field-vehicle-order-title">Порядок выезда — единый для всех машин</p>
      <ol>
        <li>Диспетчер фиксирует адрес, этаж, лифт/нет лифта, телефон, жалобы и состояние пациента (контактен / не контактен / агрессивен) — от этого зависит, какая машина и какой состав бригады уйдут на вызов.</li>
        <li>Ориентир по времени называется сразу и фиксируется в СМС после завершения звонка; опоздание больше 15 минут — причина указывается в карте вызова.</li>
        <li>Перед выездом водитель проверяет: топливо, давление в шинах, исправность ближнего света и крепление укладок. Неисправность любого пункта — машина не выезжает, вызов передаётся на другой экипаж.</li>
      </ol>
    </section>
  </div>

  <div class="service-field-rich__panel service-field-rich__stats-panel" id="field-panel-stats" role="tabpanel" aria-labelledby="field-tab-stats" data-outreach-panel="stats" hidden>
    <p class="service-field-rich__panel-title">Статистика выездной помощи</p>
    <div class="service-field-rich__stats" data-outreach-stats-target></div>
  </div>
</section>
<script type="module" src="/assets/js/modules/service-outreach-rich.js?v=outreach-tabs-20261102-1"></script>
