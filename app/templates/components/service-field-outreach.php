<?php
if (!defined('SITE_RENDERING') || !isset($outreachData) || !is_array($outreachData)) { return; }
$fieldEscape = static fn($value): string => htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$fieldHeading = is_callable($serviceHeadingMarkup ?? null) ? $serviceHeadingMarkup : $fieldEscape;
$fieldLocation = (string) ($outreachData['location_key'] ?? 'ivanovo');
$fieldLocationName = (string) ($outreachData['location_name'] ?? 'Иваново');
$fieldReferencePath = dirname(__DIR__, 2) . '/data/outreach_reference.json';
$fieldReferences = is_file($fieldReferencePath) ? json_decode((string) file_get_contents($fieldReferencePath), true) : [];
$fieldReference = is_array($fieldReferences[$fieldLocation] ?? null) ? $fieldReferences[$fieldLocation] : [];
$fieldIncludeReference = $outreachData['include_reference'] ?? true;
$fieldDistricts = $fieldIncludeReference ? ($fieldReference['districts'] ?? []) : [];
$fieldStats = $fieldIncludeReference ? ($fieldReference['stats'] ?? []) : [];
$fieldRoutesPath = dirname(__DIR__, 2) . '/data/route_estimates.json';
$fieldRoutes = is_file($fieldRoutesPath) ? json_decode((string) file_get_contents($fieldRoutesPath), true) : [];
$fieldCities = ['shuya' => 'Шуя', 'kineshma' => 'Кинешма', 'kokhma' => 'Кохма', 'furmanov' => 'Фурманов', 'privolzhsk' => 'Приволжск'];
$fieldEquipment = [
    ['Реанимационный набор', 'Набор для оказания неотложной помощи при угрозе дыханию и кровообращению до прибытия экстренной бригады.', 'Средства для обеспечения проходимости дыхательных путей и ручной вентиляции.', 'Использование определяется состоянием пациента и подготовкой специалиста.', 'emergency-kit'],
    ['Мешок Амбу', 'Ручной аппарат для поддержания дыхания, если самостоятельного дыхания недостаточно.', 'Маска и мешок для ручной вентиляции лёгких.', 'Применяется обученным специалистом при неотложном состоянии.', 'ambu-bag'],
    ['Ларингоскоп', 'Инструмент для осмотра гортани и обеспечения проходимости дыхательных путей.', 'Рукоять и клинок входят в состав реанимационной укладки.', 'Применяется специалистом по показаниям при необходимости защиты дыхательных путей.', 'emergency-kit'],
    ['Аппарат ЭКГ', 'Портативный электрокардиограф позволяет зарегистрировать электрическую активность сердца на адресе.', 'ЭКГ по стандартным и грудным отведениям с записью результатов.', 'Врач использует аппарат по показаниям, например при жалобах на сердце или нарушениях ритма.', 'ecg'],
    ['Тонометр', 'Оборудование для контроля давления во время первичного осмотра и наблюдения.', 'Omron M2 Basic HEM-7121-RU: артериальное давление и пульс.', 'Показатели измеряют при осмотре и повторно, когда это необходимо.', 'blood-pressure'],
    ['Пульсоксиметр', 'Позволяет быстро оценить насыщение крови кислородом и частоту пульса.', 'Неинвазивное измерение SpO₂ и пульса.', 'Используется при осмотре, одышке и изменении состояния по усмотрению врача.', 'pulse-oximeter'],
    ['Глюкометр', 'Помогает врачу оценить уровень глюкозы крови при соответствующих показаниях.', 'Портативный прибор и тест-полоски.', 'Используется при жалобах и состояниях, требующих проверки глюкозы.', 'glucose-meter'],
    ['Укладка с препаратами', 'Медицинская укладка с лекарствами и расходными материалами для помощи на адресе.', 'Препараты, шприцы, катетеры, системы и средства обработки.', 'Назначения и состав помощи определяются врачом после осмотра.', 'equipment'],
    ['Укладка с растворами', 'Запас растворов и расходных материалов для инфузионной терапии по показаниям.', 'Инфузионные растворы и материалы для проведения процедуры.', 'Врач решает, нужна ли инфузия, и подбирает состав индивидуально.', 'outreach'],
];
$fieldVehicles = [
    ['Hyundai Creta', 'Компактный кроссовер', 'Вместительный салон позволяет разместить медицинскую укладку и приборы для осмотра на адресе.', 'car-creta'],
    ['Škoda Karoq', 'Кроссовер', 'Высокая посадка и место для выездного оборудования подходят для поездок по городу и ближайшим районам.', 'car-karoq'],
    ['Volkswagen Passat', 'Легковой автомобиль', 'Автомобиль с багажным отделением для укладки и диагностических приборов специалиста.', 'car-passat'],
    ['Volkswagen Multivan', 'Многофункциональный автомобиль', 'Просторный салон рассчитан на размещение специалистов, оборудования и сопровождающих.', 'car-multivan'],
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
    <button type="button" role="tab" id="field-tab-geography" aria-controls="field-panel-geography" aria-selected="false" tabindex="-1" data-outreach-tab="geography"><span class="icon icon--pin" aria-hidden="true"></span> География и время</button>
    <button type="button" role="tab" id="field-tab-transport" aria-controls="field-panel-transport" aria-selected="false" tabindex="-1" data-outreach-tab="transport"><span class="icon icon--clock" aria-hidden="true"></span> Автомобили</button>
  </div>

  <div class="service-field-rich__panel" id="field-panel-equipment" role="tabpanel" aria-labelledby="field-tab-equipment" data-outreach-panel="equipment">
    <div class="service-field-rich__panel-intro"><div><p class="service-field-rich__panel-title">Оборудование выездного врача</p></div><p>Оборудование помогает оценить состояние пациента на месте и контролировать важные показатели. Необходимость исследований и процедур определяет врач.</p></div>
    <div class="service-field-rich__equipment" data-outreach-tabs>
      <div class="service-field-rich__equipment-tabs" role="tablist" aria-label="Выберите оборудование">
        <?php foreach ($fieldEquipment as $index => $item): ?><button type="button" role="tab" id="field-device-tab-<?= $index ?>" aria-controls="field-device-panel-<?= $index ?>" aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"<?= $index === 0 ? '' : ' tabindex="-1"' ?> data-outreach-tab="<?= $index ?>"><?= $fieldEscape($item[0]) ?></button><?php endforeach; ?>
      </div>
      <?php foreach ($fieldEquipment as $index => [$name, $purpose, $measures, $when, $imageName]): ?>
      <article class="service-field-rich__device" role="tabpanel" id="field-device-panel-<?= $index ?>" aria-labelledby="field-device-tab-<?= $index ?>" data-outreach-panel="<?= $index ?>">
        <figure class="service-field-rich__device-image"><img src="/assets/images/service-illustrations/<?= $fieldEscape($imageName) ?>.webp" alt="Иллюстрация оборудования: <?= $fieldEscape($name) ?>" width="1024" height="576" loading="lazy" decoding="async"></figure>
        <div class="service-field-rich__device-info"><p class="service-field-rich__device-title"><?= $fieldEscape($name) ?></p><dl><div><dt>Назначение</dt><dd><?= $fieldEscape($purpose) ?></dd></div><div><dt>Что входит или измеряется</dt><dd><?= $fieldEscape($measures) ?></dd></div><div><dt>Когда используется</dt><dd><?= $fieldEscape($when) ?></dd></div></dl><p class="service-field-rich__note">Комплектация выезда определяется задачей обращения.</p></div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>

  <div class="service-field-rich__panel" id="field-panel-geography" role="tabpanel" aria-labelledby="field-tab-geography" data-outreach-panel="geography">
    <div class="service-field-rich__geo">
      <div><p class="service-field-rich__panel-title">Иваново и города области</p><p>Принимаем обращения из Иванова, Шуи, Кинешмы, Кохмы, Фурманова и Приволжска. Выезд по конкретному адресу согласовывается диспетчером после уточнения состояния пациента.</p><p><?= $fieldEscape($outreachData['travel'] ?? 'Время пути зависит от конкретного адреса и дорожной обстановки.') ?></p><p>Среднее пяти расчётных поездок до границ городов области — около 43 минут по OSRM. Оценка не учитывает текущие пробки и время ожидания врача.</p></div>
      <div class="service-field-rich__route-list"><span>Ориентиры по дорогам от клиники</span><ul><?php foreach ($fieldCities as $key => $name): $route = $fieldRoutes['cities'][$key] ?? []; ?><li><span><?= $fieldEscape($name) ?></span><strong><?= isset($route['duration_minutes']) ? $fieldEscape(number_format((float) $route['duration_minutes'], 0, ',', ' ') . ' мин') : 'Уточните' ?></strong></li><?php endforeach; ?></ul></div>
    </div>
  </div>

  <div class="service-field-rich__panel" id="field-panel-transport" role="tabpanel" aria-labelledby="field-tab-transport" data-outreach-panel="transport">
    <div class="service-field-rich__transport-intro"><p class="service-field-rich__panel-title">Автомобили выездной службы</p><p>Специалист направляется по согласованному адресу с необходимой медицинской укладкой. Ниже представлены примеры моделей из материалов партнёрской службы; состав автопарка требует подтверждения владельца.</p></div>
    <div class="service-field-rich__vehicles" data-outreach-tabs>
      <div class="service-field-rich__equipment-tabs" role="tablist" aria-label="Выберите автомобиль">
        <?php foreach ($fieldVehicles as $index => $vehicle): ?><button type="button" role="tab" id="field-vehicle-tab-<?= $index ?>" aria-controls="field-vehicle-panel-<?= $index ?>" aria-selected="<?= $index === 0 ? 'true' : 'false' ?>"<?= $index === 0 ? '' : ' tabindex="-1"' ?> data-outreach-tab="<?= $index ?>"><?= $fieldEscape($vehicle[0]) ?></button><?php endforeach; ?>
      </div>
      <?php foreach ($fieldVehicles as $index => [$name, $type, $description, $imageName]): ?>
      <article class="service-field-rich__device" role="tabpanel" id="field-vehicle-panel-<?= $index ?>" aria-labelledby="field-vehicle-tab-<?= $index ?>" data-outreach-panel="<?= $index ?>">
        <?php $vehicleImage = '/assets/images/service-illustrations/' . $imageName . '.webp'; ?>
        <figure class="service-field-rich__device-image">
          <?php if (is_file(dirname(__DIR__, 3) . $vehicleImage)): ?><img src="<?= $fieldEscape($vehicleImage) ?>" alt="Иллюстрация автомобиля <?= $fieldEscape($name) ?>" width="1024" height="576" loading="lazy" decoding="async"><?php endif; ?>
        </figure>
        <div class="service-field-rich__device-info"><p class="service-field-rich__device-title"><?= $fieldEscape($name) ?></p><dl><div><dt>Тип</dt><dd><?= $fieldEscape($type) ?></dd></div><div><dt>Возможности</dt><dd><?= $fieldEscape($description) ?></dd></div><div><dt>Оснащение</dt><dd>Медицинская укладка, приборы и расходные материалы для согласованного выезда.</dd></div><div><dt>Порядок выезда</dt><dd>Перед выездом диспетчер уточняет адрес, возможность подъезда и ориентир по времени.</dd></div></dl><p class="service-field-rich__note">Иллюстрация и модель приведены для предпросмотра; актуальный состав автомобилей уточняется.</p></div>
      </article>
      <?php endforeach; ?>
    </div>
  </div>
</section>
<script type="module" src="/assets/js/modules/service-outreach-rich.js"></script>
