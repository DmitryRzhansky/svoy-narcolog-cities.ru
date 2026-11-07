<?php
if (!defined('SITE_RENDERING') || !isset($dispatchData) || !is_array($dispatchData)) { return; }
$dispatchEscape = static fn($value): string => htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
$dispatchHeading = is_callable($serviceHeadingMarkup ?? null) ? $serviceHeadingMarkup : $dispatchEscape;
$dispatchTitle = (string) ($dispatchData['title'] ?? 'Как вызвать врача на дом');
$dispatchName = (string) ($dispatchData['service_name'] ?? '');
$dispatchIsOutreach = !empty($dispatchData['is_outreach']);
$dispatchCustomSteps = is_array($dispatchData['steps'] ?? null) ? array_values($dispatchData['steps']) : [];
if (!$dispatchIsOutreach && !$dispatchCustomSteps) { return; }
$dispatchLocation = (string) ($dispatchData['location_name'] ?? 'Иваново');
$dispatchCities = ['Иваново' => 'ivanovo', 'Шуя' => 'shuya', 'Кинешма' => 'kineshma', 'Кохма' => 'kokhma', 'Фурманов' => 'furmanov', 'Приволжск' => 'privolzhsk', 'Ивановская область' => 'oblast'];
$dispatchLocationKey = $dispatchCities[$dispatchLocation] ?? 'ivanovo';
$dispatchRoutesPath = dirname(__DIR__, 2) . '/data/route_estimates.json';
$dispatchRoutes = is_file($dispatchRoutesPath) ? json_decode((string) file_get_contents($dispatchRoutesPath), true) : [];
$dispatchRoute = $dispatchRoutes['cities'][$dispatchLocationKey] ?? null;
$dispatchTravel = 'Ориентир по времени до конкретного адреса диспетчер уточнит при согласовании выезда.';
if (is_array($dispatchRoute) && isset($dispatchRoute['distance_km'], $dispatchRoute['duration_minutes'])) {
    $dispatchTravel = 'Расчёт автомобильного маршрута от ул. Жиделёва, 21 до въезда в город: около '
        . number_format((float) $dispatchRoute['distance_km'], 1, ',', ' ') . ' км и '
        . number_format((float) $dispatchRoute['duration_minutes'], 1, ',', ' ')
        . ' мин. Дорожная оценка OSRM без текущих пробок; время выезда и прибытия врача согласовывается отдельно.';
}
$dispatchSymptoms = [
    'В сознании ли пациент, отвечает ли на вопросы и ориентируется ли в происходящем?',
    'Когда появилось ухудшение: есть ли рвота, дрожь, бессонница, боль или затруднённое дыхание?',
    'Что и когда человек употреблял в последний раз; были ли другие вещества или лекарства?',
    'Какие хронические заболевания и аллергии известны, какие лекарства принимаются постоянно?',
    'Были ли раньше судороги, тяжёлая отмена или госпитализация после употребления?',
];
if (preg_match('/запо|алкогол|капельниц/iu', $dispatchName)) {
    $dispatchSymptoms[2] = 'Сколько продолжается употребление алкоголя, когда и сколько пациент выпил в последний раз?';
} elseif (preg_match('/ломк|наркот/iu', $dispatchName)) {
    $dispatchSymptoms[2] = 'Какое вещество могло употребляться, когда это было в последний раз и есть ли сведения о сочетании веществ?';
}
$dispatchSlides = [
    ['image' => 'address', 'title' => 'Назовите точный адрес', 'intro' => 'Диспетчеру нужны данные, которые помогут специалисту быстрее найти пациента:', 'items' => [
        'Улица, номер дома, корпус или строение, номер квартиры или помещения.',
        'Подъезд, этаж, код домофона и контактный телефон для связи.',
        'Работает ли лифт и может ли пациент самостоятельно передвигаться.',
        'Есть ли шлагбаум, пропускной режим или ограничения для подъезда автомобиля.',
        'Если обращение из офиса, гостиницы или другого здания — его название, вход и номер помещения.',
    ]],
    ['image' => 'patient', 'title' => 'Расскажите о состоянии пациента', 'intro' => 'Опишите ситуацию своими словами. Если что-то неизвестно, сообщите об этом — самостоятельно ставить диагноз не нужно:', 'items' => $dispatchSymptoms],
    ['image' => 'dispatch', 'title' => 'Согласуйте возможность выезда', 'intro' => 'После уточнения состояния и адреса диспетчер проверит доступный формат помощи:', 'items' => [
        'Сообщит ориентир по времени выезда и прибытия, стоимость вызова и осмотра.',
        'Уточнит удалённость адреса, возможную доплату и удобный способ оплаты.',
        'После подтверждения передаст специалисту адрес и сведения о состоянии пациента.',
        'Врач определит показания после осмотра, объяснит план и согласует стоимость процедур до начала.',
        'Если помощь дома небезопасна, специалист объяснит необходимость другого формата или госпитализации.',
    ]],
    ['image' => 'prepare', 'title' => 'Подготовьтесь к приезду врача', 'intro' => 'Пока специалист находится в пути, подготовьте всё необходимое для осмотра:', 'items' => [
        'Обеспечьте доступ к дому и квартире; при необходимости предупредите охрану или консьержа.',
        'Подготовьте достаточно освещённое место, где врач сможет осмотреть пациента.',
        'Соберите выписки, результаты исследований и упаковки принимаемых лекарств.',
        'По возможности оставайтесь рядом с пациентом и следите за изменением самочувствия.',
        'Не давайте новые успокоительные или другие препараты без назначения врача.',
        'Не пытайтесь самостоятельно проводить детоксикацию или вызывать рвоту.',
    ]],
];
if ($dispatchCustomSteps) {
    $dispatchImages = ['address', 'patient', 'dispatch', 'prepare'];
    $dispatchSlides = [];
    foreach ($dispatchCustomSteps as $stepIndex => $step) {
        if (!is_array($step)) { continue; }
        $stepTitle = is_scalar($step['title'] ?? null) ? trim((string) $step['title']) : '';
        $stepCopy = is_scalar($step['text'] ?? null) ? trim((string) $step['text']) : '';
        if ($stepTitle === '' && $stepCopy === '') { continue; }
        $dispatchSlides[] = [
            'image' => $dispatchImages[$stepIndex % count($dispatchImages)],
            'title' => $stepTitle,
            'intro' => $stepCopy,
            'items' => [],
        ];
    }
}
$dispatchIntro = is_scalar($dispatchData['intro'] ?? null) ? trim((string) $dispatchData['intro']) : '';
?>
<section class="service-page__section service-dispatch" aria-labelledby="service-dispatch-title" data-service-dispatch>
  <div class="service-dispatch__heading">
    <div><h2 class="service-page__title" id="service-dispatch-title"><?= $dispatchHeading($dispatchTitle) ?></h2></div>
    <?php if ($dispatchIsOutreach): ?><p>Связаться с клиникой может сам пациент или близкий человек. До выезда диспетчер уточнит адрес и состояние, чтобы определить доступный формат первичной помощи.</p><?php elseif ($dispatchIntro !== ''): ?><p><?= $dispatchEscape($dispatchIntro) ?></p><?php endif; ?>
  </div>
  <div class="service-dispatch__carousel" role="region" aria-roledescription="карусель" aria-label="<?= $dispatchEscape($dispatchIsOutreach ? 'Как организовать вызов врача' : $dispatchTitle) ?>" data-dispatch-carousel>
    <div class="service-dispatch__slides" aria-live="polite">
      <?php foreach ($dispatchSlides as $index => $slide): ?>
      <article class="service-dispatch__slide service-dispatch__slide--<?= $dispatchEscape($slide['image']) ?>" data-dispatch-slide aria-label="Шаг <?= $index + 1 ?> из <?= count($dispatchSlides) ?>">
        <img class="service-dispatch__image" src="/assets/images/outreach-dispatch/<?= $dispatchEscape($slide['image']) ?>.webp" alt="" width="1600" height="900" loading="lazy" decoding="async">
        <div class="service-dispatch__slide-content">
          <p class="service-dispatch__number">Шаг <?= str_pad((string) ($index + 1), 2, '0', STR_PAD_LEFT) ?> <span>из <?= count($dispatchSlides) ?></span></p>
          <p class="service-dispatch__slide-title"><?= $dispatchEscape($slide['title']) ?></p>
          <p><?= $dispatchEscape($slide['intro']) ?></p>
          <?php if (!empty($slide['items'])): ?><ul class="service-dispatch__details"><?php foreach ($slide['items'] as $item): ?><li><?= $dispatchEscape($item) ?></li><?php endforeach; ?></ul><?php endif; ?>
          <?php if ($dispatchIsOutreach && $index === count($dispatchSlides) - 1): ?><aside class="service-dispatch__urgent"><strong><span class="icon icon--aid service-dispatch__urgent-icon" aria-hidden="true"></span>Когда нужна скорая помощь</strong><p>При потере сознания, судорогах, нарушении дыхания, сильной боли в груди или резкой спутанности сознания сразу вызывайте скорую: <a href="tel:103">103</a> или <a href="tel:112">112</a>.</p></aside><?php endif; ?>
        </div>
      </article>
      <?php endforeach; ?>
    </div>
    <div class="service-dispatch__controls" data-dispatch-controls hidden>
      <button class="service-dispatch__arrow service-dispatch__arrow--prev" type="button" data-dispatch-prev aria-label="Предыдущий шаг"><span class="icon icon--arrow" aria-hidden="true"></span></button>
      <span class="visually-hidden" data-dispatch-status aria-live="polite">1 / <?= count($dispatchSlides) ?></span>
      <button class="service-dispatch__arrow" type="button" data-dispatch-next aria-label="Следующий шаг"><span class="icon icon--arrow" aria-hidden="true"></span></button>
    </div>
  </div>
</section>
<script type="module" src="/assets/js/modules/service-outreach-rich.js"></script>
