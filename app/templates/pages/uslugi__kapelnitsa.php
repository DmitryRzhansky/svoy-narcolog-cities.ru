<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?>
<?php
$kapelnitsaLocationOptions = [
    'ivanovo' => ['in' => 'Иванове и области', 'prepositional' => 'Иванове', 'suffix' => ''],
    'shuya' => ['in' => 'Шуе', 'prepositional' => 'Шуе', 'nominative' => 'Шуя', 'suffix' => 'oblast/shuya/'],
    'kineshma' => ['in' => 'Кинешме', 'prepositional' => 'Кинешме', 'nominative' => 'Кинешма', 'suffix' => 'oblast/kineshma/'],
    'kokhma' => ['in' => 'Кохме', 'prepositional' => 'Кохме', 'nominative' => 'Кохма', 'suffix' => 'oblast/kokhma/'],
    'furmanov' => ['in' => 'Фурманове', 'prepositional' => 'Фурманове', 'nominative' => 'Фурманов', 'suffix' => 'oblast/furmanov/'],
    'privolzhsk' => ['in' => 'Приволжске', 'prepositional' => 'Приволжске', 'nominative' => 'Приволжск', 'suffix' => 'oblast/privolzhsk/'],
];
$kapelnitsaLocationKey = is_string($page['content_location'] ?? null) ? $page['content_location'] : 'ivanovo';
$kapelnitsaLocation = $kapelnitsaLocationOptions[$kapelnitsaLocationKey] ?? $kapelnitsaLocationOptions['ivanovo'];
$kapelnitsaIsCityPage = $kapelnitsaLocationKey !== 'ivanovo';
$kapelnitsaChildSuffix = $kapelnitsaLocation['suffix'];
?>
<main id="content" class="service-page service-page--adapted">
  <section class="hero hero--service" aria-labelledby="kapelnitsa-title">
    <div class="hero__layout">
      <div class="hero__content">
        <nav class="hero__breadcrumbs" aria-label="Хлебные крошки">
          <ol class="hero__breadcrumbs-list">
            <li class="hero__breadcrumbs-item"><a class="hero__breadcrumbs-link" href="/">Главная</a></li>
            <li class="hero__breadcrumbs-item"><a class="hero__breadcrumbs-link" href="/uslugi/">Услуги</a></li>
            <?php if ($kapelnitsaIsCityPage): ?>
              <li class="hero__breadcrumbs-item">
                <?php if (isset($pageRegistry['/uslugi/kapelnitsa/oblast/'])): ?>
                  <a class="hero__breadcrumbs-link" href="/uslugi/kapelnitsa/oblast/">Ивановская область</a>
                <?php else: ?>
                  <span class="hero__breadcrumbs-city">Ивановская область</span>
                <?php endif; ?>
              </li>
              <li class="hero__breadcrumbs-item"><span class="hero__breadcrumbs-city"><?= htmlspecialchars($kapelnitsaLocation['nominative'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span></li>
            <?php else: ?>
              <li class="hero__breadcrumbs-item"><span class="hero__breadcrumbs-city">Иваново</span></li>
            <?php endif; ?>
            <li class="hero__breadcrumbs-item"><span class="hero__breadcrumbs-current">Капельница от алкоголя</span></li>
          </ol>
        </nav>
        <p class="hero__badge"><i class="icon ph ph-house-line hero__badge-icon" aria-hidden="true"></i> Помощь врача на дому</p>
        <h1 class="hero__title" id="kapelnitsa-title">Капельница от алкоголя в <span class="title-accent"><?= htmlspecialchars($kapelnitsaLocation['in'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span></h1>
        <p class="hero__lead">Врач приедет по адресу, оценит самочувствие, давление и принимаемые лекарства, затем подберёт состав капельницы по состоянию. План и стоимость обсудит с вами до начала процедуры.</p>
        <ul class="hero__features" aria-label="Условия помощи">
          <li class="hero__feature"><span class="hero__feature-icon"><i class="icon ph ph-stethoscope" aria-hidden="true"></i></span><span class="hero__feature-text">Осмотр и измерение давления</span></li>
          <li class="hero__feature"><span class="hero__feature-icon"><i class="icon ph ph-shield-check" aria-hidden="true"></i></span><span class="hero__feature-text">Состав подбирает врач</span></li>
          <li class="hero__feature"><span class="hero__feature-icon"><i class="icon ph ph-clock" aria-hidden="true"></i></span><span class="hero__feature-text">Цену согласуем до процедуры</span></li>
        </ul>
        <div class="hero__meta">
          <div class="hero__meta-item">
            <span class="hero__meta-label">Капельница при запое</span>
            <span class="hero__meta-value">от 5 000 ₽</span>
          </div>
          <div class="hero__meta-item">
            <span class="hero__meta-label">Вызвать врача</span>
            <a class="hero__meta-value" href="tel:+79936021432">+7 (993) 602-14-32</a>
          </div>
          <div class="hero__meta-item">
            <span class="hero__meta-label">При потере сознания, судорогах или нарушении дыхания</span>
            <a class="hero__meta-value" href="tel:112">Звоните 112 или 103</a>
          </div>
        </div>
        <div class="hero__actions">
          <a class="button button--hero" href="tel:+79936021432"><span>Обсудить помощь</span><i class="icon ph ph-arrow-up-right" aria-hidden="true"></i></a>
          <a class="button button--hero button--hero-secondary" href="/prays-list/"><span>Прайс-лист</span><i class="icon ph ph-arrow-up-right" aria-hidden="true"></i></a>
        </div>
      </div>
      <div class="hero__person">
        <img class="hero__photo" src="/assets/images/paramonov-glavnyy-vrach.webp" alt="Парамонов Сергей Владимирович" width="433" height="577" fetchpriority="high" decoding="async">
        <article class="doctor-card">
          <img class="doctor-card__photo" src="/assets/images/paramonov-glavnyy-vrach.webp" alt="Парамонов Сергей Владимирович" width="433" height="577" decoding="async">
          <span class="doctor-card__name">Парамонов Сергей Владимирович</span>
          <p class="doctor-card__line"><i class="icon ph ph-caret-right doctor-card__mark" aria-hidden="true"></i>Главный врач</p>
          <p class="doctor-card__line"><i class="icon ph ph-caret-right doctor-card__mark" aria-hidden="true"></i>Стаж работы: 14 лет</p>
        </article>
      </div>
    </div>
  </section>

  <section class="service-content-section" aria-labelledby="kapelnitsa-options-title">
    <div class="service-content-section__heading">
      <span class="service-content-section__eyebrow"><i class="icon ph ph-drop" aria-hidden="true"></i> Выберите ситуацию</span>
      <h2 class="service-page__title" id="kapelnitsa-options-title">Капельницы по поводу обращения</h2>
      <p class="service-content-section__intro">Запросы после длительного употребления и при похмелье различаются. Выберите страницу с нужной информацией; окончательное решение о лечении врач принимает после оценки состояния.</p>
    </div>
    <ul class="service-content-section__grid">
      <li>
        <a class="service-content-section__card" href="/uslugi/kapelnitsa/ot-zapoya/<?= htmlspecialchars($kapelnitsaChildSuffix, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
          <span class="service-content-section__icon"><i class="icon ph ph-house-line" aria-hidden="true"></i></span>
          <span class="service-content-section__index">01</span>
          <span data-heading-level="3">Капельница при запое</span>
          <p>Оценка состояния после длительного употребления алкоголя и обсуждение безопасного формата помощи.</p>
          <span class="service-content-section__link">Подробнее <i class="icon ph ph-arrow-right" aria-hidden="true"></i></span>
        </a>
      </li>
      <li>
        <a class="service-content-section__card" href="/uslugi/kapelnitsa/ot-pokhmelya/<?= htmlspecialchars($kapelnitsaChildSuffix, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
          <span class="service-content-section__icon"><i class="icon ph ph-drop" aria-hidden="true"></i></span>
          <span class="service-content-section__index">02</span>
          <span data-heading-level="3">Капельница при похмелье</span>
          <p>Осмотр при плохом самочувствии после алкоголя и назначение терапии только по показаниям.</p>
          <span class="service-content-section__link">Подробнее <i class="icon ph ph-arrow-right" aria-hidden="true"></i></span>
        </a>
      </li>
    </ul>
  </section>

  <section class="home-help-pricing" aria-labelledby="kapelnitsa-pricing-title">
    <h2 class="home-help-pricing__title" id="kapelnitsa-pricing-title">Стоимость капельницы на дому в <span class="title-accent"><?= htmlspecialchars($kapelnitsaLocation['in'], ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?></span></h2>
    <p class="home-help-pricing__verified"><i class="icon ph ph-info" aria-hidden="true"></i><span>Врач оценит состояние и предложит подходящий вариант. Стоимость согласуем до начала процедуры.</span></p>
    <div class="home-help-pricing__layout">
      <div class="home-help-pricing__cards">
        <article class="home-help-card">
          <div class="home-help-card__heading"><span class="home-help-card__title">Стандартная капельница</span><p class="home-help-card__price">5 000<span> ₽</span></p></div>
          <dl class="home-help-card__details"><div><dt><i class="home-help-card__detail-icon icon ph ph-list-checks" aria-hidden="true"></i>Что входит</dt><dd>Осмотр врача и помощь при интоксикации. Состав подбирают по состоянию пациента.</dd></div></dl>
          <a class="home-help-card__order" href="tel:+79936021432">Уточнить и вызвать врача<i class="icon ph ph-arrow-right" aria-hidden="true"></i></a>
        </article>
        <article class="home-help-card">
          <div class="home-help-card__heading"><span class="home-help-card__title">Двойная капельница</span><p class="home-help-card__price">8 000<span> ₽</span></p></div>
          <dl class="home-help-card__details"><div><dt><i class="home-help-card__detail-icon icon ph ph-list-checks" aria-hidden="true"></i>Когда рассматривают</dt><dd>При более выраженных симптомах; необходимость определяет врач после осмотра.</dd></div></dl>
          <a class="home-help-card__order" href="tel:+79936021432">Уточнить и вызвать врача<i class="icon ph ph-arrow-right" aria-hidden="true"></i></a>
        </article>
        <article class="home-help-card">
          <div class="home-help-card__heading"><span class="home-help-card__title">Усиленная капельница</span><p class="home-help-card__price">12 000<span> ₽</span></p></div>
          <dl class="home-help-card__details"><div><dt><i class="home-help-card__detail-icon icon ph ph-list-checks" aria-hidden="true"></i>Индивидуальный состав</dt><dd>Врач оценит симптомы и объяснит, какой объём помощи подходит пациенту.</dd></div></dl>
          <a class="home-help-card__order" href="tel:+79936021432">Уточнить и вызвать врача<i class="icon ph ph-arrow-right" aria-hidden="true"></i></a>
        </article>
      </div>
    </div>
  </section>

  <section class="locations" aria-labelledby="locations-title">
    <div class="locations__intro">
      <h2 class="locations__title" id="locations-title">
        <span class="title-accent">Где</span> мы находимся
      </h2>
      <p class="locations__lead">
        Клиника «Свой нарколог» в Иваново и партнёрская площадка в Ярославле
      </p>
    </div>

    <div class="locations__grid">
      <ul class="locations__cards">
        <li>
          <article class="location-card">
            <span class="location-card__badge">Мы здесь</span>
            <span class="location-card__title">ООО «Свой нарколог»</span>
            <p class="location-card__address">
              <span class="icon icon--pin" aria-hidden="true"></span>
              <span>Иваново, ул. Жиделёва, 21, лит.&nbsp;А</span>
            </p>
          </article>
        </li>
        <li>
          <article class="location-card">
            <span class="location-card__badge location-card__badge--partner">Партнёр</span>
            <span class="location-card__title">ООО «Доверие+»</span>
            <p class="location-card__address">
              <span class="icon icon--pin" aria-hidden="true"></span>
              <span>Ярославль, ул. Свердлова, 25г</span>
            </p>
          </article>
        </li>
      </ul>

      <div class="locations__map">
        <iframe
          class="locations__frame"
          title="Клиника Свой нарколог на карте — Иваново, ул. Жиделёва, 21"
          src="https://yandex.ru/map-widget/v1/?ll=40.9682%2C57.0102&amp;z=16&amp;l=map&amp;pt=40.9682%2C57.0102%2Cpm2rdm"
          width="560"
          height="400"
          allowfullscreen
          loading="lazy"
        ></iframe>
      </div>
    </div>
    <?php require __DIR__ . '/../components/location-details.php'; ?>
  </section>
</main>
