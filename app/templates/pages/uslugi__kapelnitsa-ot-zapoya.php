<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?>
<?php
require __DIR__ . '/../components/legacy-service-context.php';
if (!empty($isOutreach)) {
    require __DIR__ . '/../components/outreach-reference-page.php';
    return;
}
?>
<main id="content" class="service-page--outreach">
      <section class="hero hero--service" aria-labelledby="hero-title">
        <div class="hero__layout">
          <div class="hero__content">
                        <nav class="hero__breadcrumbs" aria-label="Хлебные крошки">
              <ol class="hero__breadcrumbs-list">
                <li class="hero__breadcrumbs-item">
                  <a class="hero__breadcrumbs-link" href="/">Главная</a>
                </li>
                <li class="hero__breadcrumbs-item">
                  <a class="hero__breadcrumbs-link" href="/uslugi/">Услуги</a>
                </li>
                <li class="hero__breadcrumbs-item">
                  <span class="hero__breadcrumbs-city">Иваново</span>
                </li>
                <li class="hero__breadcrumbs-item">
                  <span class="hero__breadcrumbs-current">Капельница от запоя</span>
                </li>
              </ol>
            </nav>

            <p class="hero__badge">
              <span class="icon icon--pin hero__badge-icon" aria-hidden="true"></span>
              Бригада в вашем районе
            </p>

            <h1 class="hero__title" id="hero-title">
              Капельница от запоя в <span class="title-accent">Иваново</span>
            </h1>

            <p class="hero__lead">
              Нарколог приедет на дом, оценит состояние и при наличии показаний проведёт инфузионную терапию после запоя. В Иваново обычно добираемся за 20–40 минут после согласования адреса.
              <span class="hero__lead-call">
                Звоните:
                <a class="hero__lead-phone" href="tel:+79881421432">+7&nbsp;(993)&nbsp;602-14-32</a>
              </span>
            </p>

            <ul class="hero__features">
              <li class="hero__feature">
                <span class="hero__feature-icon">
                  <span class="icon icon--certificate" aria-hidden="true"></span>
                </span>
                <span class="hero__feature-text">Лицензия МЗ РФ</span>
              </li>
              <li class="hero__feature">
                <span class="hero__feature-icon">
                  <span class="icon icon--stethoscope" aria-hidden="true"></span>
                </span>
                <span class="hero__feature-text">Врачи с опытом от 10 лет</span>
              </li>
              <li class="hero__feature">
                <span class="hero__feature-icon">
                  <span class="icon icon--shield" aria-hidden="true"></span>
                </span>
                <span class="hero__feature-text">Полная анонимность</span>
              </li>
            </ul>

            <div class="hero__meta">
              <div class="hero__meta-item">
                <span class="hero__meta-label">Бесплатная консультация</span>
                <a class="hero__meta-value" href="tel:+79881421432">+7 (988) 142-14-32</a>
              </div>
              <div class="hero__meta-item">
                <span class="hero__meta-label">Стоимость</span>
                <span class="hero__meta-value">от 5 000 ₽</span>
              </div>
            </div>

            <div class="hero__actions">
              <a class="button button--hero" href="tel:+79881421432">
                <span>Записаться на прием</span>
                <span class="button__arrow">
                  <span class="icon icon--arrow" aria-hidden="true"></span>
                </span>
              </a>
              <a class="button button--hero button--hero-secondary" href="/prays-list/">
                <span>Прайс-лист</span>
                <span class="button__arrow">
                  <span class="icon icon--arrow" aria-hidden="true"></span>
                </span>
              </a>
            </div>
          </div>

          <div class="hero__person">
            <img
              class="hero__photo"
              src="../../assets/images/paramonov-glavnyy-vrach.webp"
              alt="Парамонов Сергей Владимирович"
              width="433"
              height="577"
              fetchpriority="high"
              decoding="async"
            >
            <article class="doctor-card">
              <img
                class="doctor-card__photo"
                src="../../assets/images/paramonov-glavnyy-vrach.webp"
                alt="Парамонов Сергей Владимирович"
                width="433"
                height="577"
                decoding="async"
              >
              <span class="doctor-card__name">Парамонов Сергей Владимирович</span>
              <p class="doctor-card__line">
                <span class="icon icon--caret doctor-card__mark" aria-hidden="true"></span>
                Главный врач</p>
              <p class="doctor-card__line">
                <span class="icon icon--caret doctor-card__mark" aria-hidden="true"></span>
                Стаж работы: 14 лет</p>
            </article>
          </div>
        </div>
      </section>

      <section class="included included--composition" aria-labelledby="composition-title">
        <h2 class="included__title" id="composition-title">
          Что входит в состав <span class="title-accent">капельницы</span> от запоя
        </h2>

        <ul class="included__grid">
          <li class="included__item included__item--detox" data-index="01">
            <div class="included__visual">
              <img
                class="included__image"
                src="../../assets/images/composition/detox.svg"
                alt=""
                width="160"
                height="160"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="included__body">
              <span class="included__name">Детоксикационные растворы</span>
              <p class="included__text">Регидратация и снижение интоксикации</p>
            </div>
          </li>
          <li class="included__item included__item--vitamins" data-index="02">
            <div class="included__visual">
              <img
                class="included__image"
                src="../../assets/images/composition/vitamins.svg"
                alt=""
                width="160"
                height="160"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="included__body">
              <span class="included__name">Витамины группы B</span>
              <p class="included__text">Поддержка нервной системы, снятие слабости</p>
            </div>
          </li>
          <li class="included__item included__item--electrolytes" data-index="03">
            <div class="included__visual">
              <img
                class="included__image"
                src="../../assets/images/composition/electrolytes.svg"
                alt=""
                width="160"
                height="160"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="included__body">
              <span class="included__name">Электролиты и магний</span>
              <p class="included__text">Баланс солей, меньше тремора и судорог</p>
            </div>
          </li>
          <li class="included__item included__item--liver" data-index="04">
            <div class="included__visual">
              <img
                class="included__image"
                src="../../assets/images/composition/liver.svg"
                alt=""
                width="160"
                height="160"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="included__body">
              <span class="included__name">Гепатопротекторы</span>
              <p class="included__text">Поддержка печени после запоя</p>
            </div>
          </li>
          <li class="included__item included__item--stabilize" data-index="05">
            <div class="included__visual">
              <img
                class="included__image"
                src="../../assets/images/composition/stabilize.svg"
                alt=""
                width="160"
                height="160"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="included__body">
              <span class="included__name">Препараты стабилизации</span>
              <p class="included__text">Давление, тошнота, общее самочувствие</p>
            </div>
          </li>
          <li class="included__item included__item--sedative" data-index="06">
            <div class="included__visual">
              <img
                class="included__image"
                src="../../assets/images/composition/sedative.svg"
                alt=""
                width="160"
                height="160"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="included__body">
              <span class="included__name">Седативная поддержка</span>
              <p class="included__text">Спокойствие и мягкое восстановление сна по показаниям</p>
            </div>
          </li>
        </ul>
      </section>

      <section class="indications" aria-labelledby="indications-title">
        <h2 class="indications__title" id="indications-title">
          Когда ставят <span class="title-accent">капельницу</span> при запое
        </h2>

        <ul class="indications__grid">
          <li class="indications-card">
            <div class="indications-card__header">
              <span class="indications-card__icon" aria-hidden="true">
                <span class="icon icon--drop"></span>
              </span>
              <span class="indications-card__title">Капельница нужна</span>
            </div>
            <ul class="indications-card__list">
              <li class="indications-card__item">
                <span class="indications-card__marker" aria-hidden="true"></span>
                <span>Запой длится несколько дней, сами остановиться не получается</span>
              </li>
              <li class="indications-card__item">
                <span class="indications-card__marker" aria-hidden="true"></span>
                <span>Сильная слабость, обезвоживание, тошнота или рвота</span>
              </li>
              <li class="indications-card__item">
                <span class="indications-card__marker" aria-hidden="true"></span>
                <span>Тремор, тревога, бессонница, «скачет» давление</span>
              </li>
              <li class="indications-card__item">
                <span class="indications-card__marker" aria-hidden="true"></span>
                <span>Нужно быстро прийти в себя дома, без госпитализации</span>
              </li>
            </ul>
          </li>

          <li class="indications-card indications-card--urgent">
            <div class="indications-card__header">
              <span class="indications-card__icon" aria-hidden="true">
                <span class="icon icon--hospital"></span>
              </span>
              <span class="indications-card__title">Нужен стационар</span>
            </div>
            <ul class="indications-card__list">
              <li class="indications-card__item">
                <span class="indications-card__marker" aria-hidden="true"></span>
                <span>Судороги, потеря сознания или спутанность</span>
              </li>
              <li class="indications-card__item">
                <span class="indications-card__marker" aria-hidden="true"></span>
                <span>Бред, галлюцинации, сильное возбуждение</span>
              </li>
              <li class="indications-card__item">
                <span class="indications-card__marker" aria-hidden="true"></span>
                <span>Боль в груди, одышка, рвота с кровью</span>
              </li>
              <li class="indications-card__item">
                <span class="indications-card__marker" aria-hidden="true"></span>
                <span>Нет рядом человека, кто присмотрит, или состояние тяжёлое</span>
              </li>
            </ul>
          </li>
        </ul>
      </section>

      <section class="geography geography--districts" aria-labelledby="districts-title">
        <h2 class="geography__title" id="districts-title">
          Районы <span class="title-accent">выезда</span>
        </h2>
<div class="geography__layout">
          <ul class="geography__cities">
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">Ленинский район</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">Фрунзенский район</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">Октябрьский район</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">Советский район</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">пр-т Ленина</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">ул. Лежневская</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">мкр. Авдотьино</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">мкр. Балино</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">мкр. Московский</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">парк им. Степанова</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">парк Харинка</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">сквер «Московский»</span>
              </span>
            </li>
          </ul>
        </div>
      </section>


<section class="prices" aria-labelledby="prices-title" data-prices>
        <h2 class="prices__title" id="prices-title">Стоимость капельницы от запоя в <span class="title-accent">Иванове</span></h2>

        <div class="prices__tabs" role="tablist" aria-label="Категории цен">
          <button
            class="prices__tab prices__tab--active"
            type="button"
            role="tab"
            id="prices-tab-home"
            aria-selected="true"
            aria-controls="prices-panel-home"
            data-prices-tab
          >
            <span class="icon icon--house prices__tab-icon" aria-hidden="true"></span>
            <span>Капельница от запоя на дому</span>
          </button>
          <button
            class="prices__tab"
            type="button"
            role="tab"
            id="prices-tab-clinic"
            aria-selected="false"
            aria-controls="prices-panel-clinic"
            tabindex="-1"
            data-prices-tab
          >
            <span class="icon icon--hospital prices__tab-icon" aria-hidden="true"></span>
            <span>Стационарные услуги</span>
          </button>
        </div>

        <div
          class="prices__panel"
          role="tabpanel"
          id="prices-panel-home"
          aria-labelledby="prices-tab-home"
          data-prices-panel
        >
          <div class="prices-table-wrap">
            <table class="prices-table">
              <caption class="visually-hidden">Цены на капельницу от запоя на дому</caption>
              <thead>
                <tr>
                  <th scope="col">Услуга</th>
                  <th scope="col">Описание</th>
                  <th scope="col">Цена</th>
                  <th scope="col"><span class="visually-hidden">Действие</span></th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-clipboard.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">Назначение лечения</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Врач оценивает состояние и составляет план лечения бесплатно.</td>
                  <td class="prices-table__price prices-table__price--free">Бесплатно</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-home.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">Выезд нарколога на дом</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Срочный выезд врача к вам домой в Иваново и области.</td>
                  <td class="prices-table__price">1 500&nbsp;₽</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-drip.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">Вывод из запоя (стандартная капельница)</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Стандартная капельница для снятия интоксикации и улучшения самочувствия.</td>
                  <td class="prices-table__price">5 000&nbsp;₽</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-coding.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">В/м кодирование 1&nbsp;мес. «Эспераль»</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Внутримышечное кодирование препаратом «Эспераль» сроком на 1 месяц.</td>
                  <td class="prices-table__price">6 000&nbsp;₽</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-drip-double.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">Вывод из запоя (двойная капельница)</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Усиленная детоксикация двойной капельницей при более тяжёлом состоянии.</td>
                  <td class="prices-table__price">8 000&nbsp;₽</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-combo.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">Вывод из запоя + кодирование на 6&nbsp;месяцев</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Детоксикация и кодирование в/м или в/в с поддержкой на полгода.</td>
                  <td class="prices-table__price">12 000&nbsp;₽</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-drip-strong.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">Вывод из запоя — усиленная капельница</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Интенсивная капельница для быстрого облегчения при тяжёлом запое.</td>
                  <td class="prices-table__price">12 000&nbsp;₽</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-transport.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">Доставка до стационара</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Диагностика и стабилизация на адресе с доставкой в стационар.</td>
                  <td class="prices-table__price">15 000&nbsp;₽</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-vip.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">VIP-очищение</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Расширенная программа очищения организма премиум-уровня на дому.</td>
                  <td class="prices-table__price">25 000&nbsp;₽</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-home-care.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">Домашний стационар</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Полноценное лечение в домашних условиях под наблюдением врача.</td>
                  <td class="prices-table__price">35 000&nbsp;₽</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>

        <div
          class="prices__panel"
          role="tabpanel"
          id="prices-panel-clinic"
          aria-labelledby="prices-tab-clinic"
          hidden
          data-prices-panel
        >
          <div class="prices-table-wrap">
            <table class="prices-table">
              <caption class="visually-hidden">Цены на стационарные услуги</caption>
              <thead>
                <tr>
                  <th scope="col">Услуга</th>
                  <th scope="col">Описание</th>
                  <th scope="col">Цена</th>
                  <th scope="col"><span class="visually-hidden">Действие</span></th>
                </tr>
              </thead>
              <tbody>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-consult.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">Консультация нарколога</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Очный приём психиатра-нарколога с рекомендациями по лечению.</td>
                  <td class="prices-table__price">4 000&nbsp;₽</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-consult.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">Консультация психиатра</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Консультация психиатра по состоянию и дальнейшей терапии.</td>
                  <td class="prices-table__price">5 000&nbsp;₽</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-drip.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">Амбулаторный вывод из запоя</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Вывод из запоя в клинике без круглосуточного пребывания.</td>
                  <td class="prices-table__price">6 000&nbsp;₽</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-coding.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">Кодирование «Эспераль»</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Медикаментозное кодирование препаратом «Эспераль» в стационаре.</td>
                  <td class="prices-table__price">6 000&nbsp;₽</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-bed.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">Палата общая и лечение Алко</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Лечение алкоголизма в общей палате под контролем специалистов.</td>
                  <td class="prices-table__price">7 500&nbsp;₽</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-bed.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">Палата комфорт и лечение Алко</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Лечение в палате повышенной комфортности с индивидуальным уходом.</td>
                  <td class="prices-table__price">10 000&nbsp;₽</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-drip-strong.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">Экстренное вытрезвление амбулаторно</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Срочное купирование интоксикации в клинике в амбулаторном режиме.</td>
                  <td class="prices-table__price">10 000&nbsp;₽</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-coding.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">Кодирование «Дисульфирам»</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Кодирование препаратом «Дисульфирам» после осмотра врача.</td>
                  <td class="prices-table__price">13 000&nbsp;₽</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
                <tr>
                  <td>
                    <div class="prices-table__service">
                      <img
                        class="prices-table__icon"
                        src="../../assets/images/prices/price-vip.webp"
                        alt=""
                        width="128"
                        height="128"
                        loading="lazy"
                        decoding="async"
                      >
                      <span class="prices-table__name">Палата ВИП</span>
                    </div>
                  </td>
                  <td class="prices-table__desc">Индивидуальная VIP-палата с максимальным комфортом и вниманием.</td>
                  <td class="prices-table__price">15 000&nbsp;₽</td>
                  <td class="prices-table__action">
                    <a class="button button--price" href="tel:+79881421432">Заказать</a>
                  </td>
                </tr>
              </tbody>
            </table>
          </div>
        </div>
      </section>
<?php require __DIR__ . '/../components/legacy-service-dispatch.php'; ?>
<?php require __DIR__ . '/../components/legacy-service-primary.php'; ?>


<section class="doctors" id="doctors" aria-labelledby="doctors-title">
        <h2 class="doctors__title" id="doctors-title">
          Наши <span class="title-accent">врачи</span>
        </h2>

                <ul class="doctors__grid">
          <li>
            <article class="doctor-profile doctor-profile--full">
              <figure class="doctor-profile__media">
                <img
                  class="doctor-profile__image"
                  src="../../assets/images/doctors/paramonov-sergey-vladimirovich.webp"
                  alt="Парамонов Сергей Владимирович"
                  width="768"
                  height="1024"
                  loading="lazy"
                  decoding="async"
                >
              </figure>
              <div class="doctor-profile__body">
                <span class="doctor-profile__name"><a class="specialist-link" href="/vrachi/paramonov-sergey-vladimirovich/">Парамонов Сергей Владимирович</a></span>
                <ul class="doctor-profile__meta">
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--certificate doctor-profile__meta-icon" aria-hidden="true"></span>
                      Образование
                    </span>
                    <span class="doctor-profile__meta-value">Среднее профессиональное (лечебное дело)</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--target doctor-profile__meta-icon" aria-hidden="true"></span>
                      Специализация
                    </span>
                    <span class="doctor-profile__meta-value">Главный врач</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--lightbulb doctor-profile__meta-icon" aria-hidden="true"></span>
                      Повышение квалификации
                    </span>
                    <span class="doctor-profile__meta-value">Нет</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--clock doctor-profile__meta-icon" aria-hidden="true"></span>
                      Опыт работы
                    </span>
                    <span class="doctor-profile__meta-value">14&nbsp;лет (с&nbsp;2012&nbsp;года) в наркологии и психиатрии</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--check-circle doctor-profile__meta-icon" aria-hidden="true"></span>
                      Профессиональные навыки
                    </span>
                    <span class="doctor-profile__meta-value">Сбор жалоб и анамнеза, оценка физического и психического статуса пациента, инструментальная диагностика, купирование острых состояний, подбор медикаментозной терапии</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--aid doctor-profile__meta-icon" aria-hidden="true"></span>
                      Какие услуги оказывает
                    </span>
                    <span class="doctor-profile__meta-value">Оказание экстренной и неотложной помощи: купирование абстинентного синдрома, детоксикационная терапия, лечение острых интоксикаций, купирование металкогольных психозов на догоспитальном этапе, запретительные процедуры, мотивационное консультирование</span>
                  </li>
                </ul>
              </div>
            </article>
          </li>

          <li>
            <article class="doctor-profile doctor-profile--full">
              <figure class="doctor-profile__media">
                <img
                  class="doctor-profile__image"
                  src="../../assets/images/doctors/morozov-ruslan.webp"
                  alt="Врач психиатр-нарколог Морозов Руслан Антонович"
                  width="448"
                  height="448"
                  loading="lazy"
                  decoding="async"
                >
              </figure>
              <div class="doctor-profile__body">
                <span class="doctor-profile__name"><a class="specialist-link" href="/vrachi/morozov-ruslan/">Морозов Руслан Антонович</a></span>
                <ul class="doctor-profile__meta">
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--user doctor-profile__meta-icon" aria-hidden="true"></span>
                      Дата рождения
                    </span>
                    <span class="doctor-profile__meta-value">21.05.2002</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--target doctor-profile__meta-icon" aria-hidden="true"></span>
                      Специализация
                    </span>
                    <span class="doctor-profile__meta-value">Врач психиатр-нарколог</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--certificate doctor-profile__meta-icon" aria-hidden="true"></span>
                      Образование
                    </span>
                    <span class="doctor-profile__meta-value">Среднее профессиональное (медицинское)</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--lightbulb doctor-profile__meta-icon" aria-hidden="true"></span>
                      Повышение квалификации
                    </span>
                    <span class="doctor-profile__meta-value">Регулярное прохождение курсов усовершенствования кадров, изучение современных методов дезинтоксикационной терапии и оказания неотложной наркологической помощи</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--clock doctor-profile__meta-icon" aria-hidden="true"></span>
                      Опыт работы
                    </span>
                    <span class="doctor-profile__meta-value">С&nbsp;2022&nbsp;года</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--check-circle doctor-profile__meta-icon" aria-hidden="true"></span>
                      Профессиональные навыки
                    </span>
                    <span class="doctor-profile__meta-value">Проведение инфузионной терапии любой сложности, контроль витальных показателей (АД, пульс, сатурация, ЭКГ, глюкометрия), экстренное купирование тяжёлых состояний и абстиненции</span>
                  </li>
                  <li class="doctor-profile__meta-item">
                    <span class="doctor-profile__meta-label">
                      <span class="icon icon--aid doctor-profile__meta-icon" aria-hidden="true"></span>
                      Какие услуги оказывает
                    </span>
                    <span class="doctor-profile__meta-value">Безопасное выведение из запоя (на дому и амбулаторно); купирование алкогольного абстинентного синдрома; медикаментозное кодирование и противорецидивная терапия; снятие похмельного синдрома и общая детоксикация организма</span>
                  </li>
                </ul>
              </div>
            </article>
          </li>

          <li>
            <article class="doctor-profile doctor-profile--all">
              <figure class="doctor-profile__all-media">
                <img
                  class="doctor-profile__all-image"
                  src="../../assets/images/doctors/all-doctors.webp"
                  alt=""
                  width="900"
                  height="1200"
                  loading="lazy"
                  decoding="async"
                >
              </figure>
              <a
                class="button button--hero doctor-profile__all-cta"
                href="/vrachi/"
              >
                <span>Смотреть всех</span>
                <span class="button__arrow">
                  <span class="icon icon--arrow" aria-hidden="true"></span>
                </span>
              </a>
            </article>
          </li>
        </ul>

      </section>

<section class="licenses" aria-labelledby="licenses-title">
        <div class="licenses__layout">
          <div class="licenses__intro">
            <h2 class="licenses__title" id="licenses-title">
              <span class="title-accent">Лицензии</span> и
              разрешительная документация
            </h2>
            <p class="licenses__lead">
              Документы, подтверждающие право на оказание наркологической и медицинской помощи
            </p>
            <div class="licenses__cta">
              <a
                class="button button--licenses"
                href="https://roszdravnadzor.gov.ru/"
                target="_blank"
                rel="noopener noreferrer"
              >
                <span>Проверить лицензию в реестре</span>
                <span class="button__arrow">
                  <span class="icon icon--arrow" aria-hidden="true"></span>
                </span>
              </a>
            </div>
          </div>

          <div class="licenses__panel">
            <ul class="licenses__docs">
              <li>
                <button
                  class="license-doc"
                  type="button"
                  data-lightbox-open
                  data-lightbox-src="../../assets/images/licenses/license-page-1.webp"
                  data-lightbox-alt="Выписка из реестра лицензий, страница 1"
                  data-lightbox-caption="Выписка из реестра лицензий"
                  aria-label="Открыть выписку из реестра лицензий"
                >
                  <img
                    class="license-doc__image"
                    src="../../assets/images/licenses/license-page-1-thumb.webp"
                    alt=""
                    width="800"
                    height="1066"
                    loading="lazy"
                    decoding="async"
                  >
                  <span class="license-doc__label">Выписка из реестра лицензий</span>
                  <span class="license-doc__preview" aria-hidden="true">
                    <span class="icon icon--search license-doc__preview-icon"></span>
                  </span>
                </button>
              </li>
              <li>
                <button
                  class="license-doc"
                  type="button"
                  data-lightbox-open
                  data-lightbox-src="../../assets/images/licenses/license-page-2.webp"
                  data-lightbox-alt="Выписка из реестра лицензий, страница 2"
                  data-lightbox-caption="Вторая страница выписки из реестра лицензий"
                  aria-label="Открыть вторую страницу выписки из реестра лицензий"
                >
                  <img
                    class="license-doc__image"
                    src="../../assets/images/licenses/license-page-2-thumb.webp"
                    alt=""
                    width="800"
                    height="1066"
                    loading="lazy"
                    decoding="async"
                  >
                  <span class="license-doc__label">Вторая страница выписки из реестра лицензий</span>
                  <span class="license-doc__preview" aria-hidden="true">
                    <span class="icon icon--search license-doc__preview-icon"></span>
                  </span>
                </button>
              </li>
            </ul>

            <div class="licenses__details">
              <div class="licenses__legal-block">
                <span class="licenses__badge">Партнёр</span>
                <p class="licenses__legal">
                  <strong>ООО «Доверие+»</strong><br>
                  ИНН: 7604396238;<br>
                  КПП: 760401001;<br>
                  ОГРН: 1247600002330;<br>
                  Адрес: 150040, г.&nbsp;Ярославль, ул.&nbsp;Свердлова, зд.&nbsp;25Г, пом.&nbsp;2;<br>
                  Директор: Волков Иван Александрович;<br>
                  Медицинская лицензия — Л041-01132-76/01205418, выдана 20.05.2024 Министерством здравоохранения Ярославской области;<br>
                  Начало срока действия лицензии — 20&nbsp;мая 2024&nbsp;г.;<br>
                  Окончание срока действия лицензии — бессрочно.
                </p>
              </div>
              <img
                class="licenses__seal"
                src="../../assets/images/licenses/license-seal.webp"
                alt=""
                width="512"
                height="512"
                loading="lazy"
                decoding="async"
              >
            </div>
          </div>
        </div>
      </section>

<section class="guidelines" aria-labelledby="guidelines-title">
        <div class="guidelines__layout">
          <div class="guidelines__intro">
            <h2 class="guidelines__title" id="guidelines-title">
              Работаем по клиническим рекомендациям
              <span class="title-accent">Минздрава РФ</span>
            </h2>
            <p class="guidelines__note">
              Все ссылки ведут на официальный портал клинических рекомендаций Минздрава РФ.
              Актуально на 2026 год
            </p>
          </div>

          <ul class="guidelines__list">
            <li>
              <a
                class="guideline-card"
                href="https://cr.minzdrav.gov.ru/preview-cr/899_1"
                target="_blank"
                rel="noopener noreferrer"
              >
                <span class="guideline-card__title">Синдром зависимости от алкоголя</span>
                <span class="guideline-card__footer">
                  <span class="guideline-card__meta">МКБ-10: F10.2</span>
                  <span class="guideline-card__action" aria-hidden="true">
                    <span class="icon icon--arrow"></span>
                  </span>
                </span>
              </a>
            </li>
            <li>
              <a
                class="guideline-card"
                href="https://cr.minzdrav.gov.ru/preview-cr/161_2"
                target="_blank"
                rel="noopener noreferrer"
              >
                <span class="guideline-card__title">Синдром зависимости от опиоидов</span>
                <span class="guideline-card__footer">
                  <span class="guideline-card__meta">МКБ-10: F11.2</span>
                  <span class="guideline-card__action" aria-hidden="true">
                    <span class="icon icon--arrow"></span>
                  </span>
                </span>
              </a>
            </li>
            <li>
              <a
                class="guideline-card"
                href="https://cr.minzdrav.gov.ru/preview-cr/590_2"
                target="_blank"
                rel="noopener noreferrer"
              >
                <span class="guideline-card__title">Абстинентное состояние с делирием</span>
                <span class="guideline-card__footer">
                  <span class="guideline-card__meta">МКБ-10: F10.4</span>
                  <span class="guideline-card__action" aria-hidden="true">
                    <span class="icon icon--arrow"></span>
                  </span>
                </span>
              </a>
            </li>
            <li>
              <a
                class="guideline-card"
                href="https://publication.pravo.gov.ru/document/0001202305150009"
                target="_blank"
                rel="noopener noreferrer"
              >
                <span class="guideline-card__title">Реабилитация при зависимости</span>
                <span class="guideline-card__footer">
                  <span class="guideline-card__meta">Приказ Минздрава №345н</span>
                  <span class="guideline-card__action" aria-hidden="true">
                    <span class="icon icon--arrow"></span>
                  </span>
                </span>
              </a>
            </li>
          </ul>
        </div>
      </section>
      <section class="gallery" aria-labelledby="clinic-photos-title">
        <h2 class="gallery__title" id="clinic-photos-title">
          Фотографии <span class="title-accent">нашей клиники</span>
        </h2>
        <ul class="gallery__grid">
          <li>
            <button
              class="gallery__item"
              type="button"
              data-lightbox-open
              data-lightbox-src="../../assets/images/clinic/dver-s-vyveskoy-svoy-narkolog.webp"
              data-lightbox-alt="Входная дверь клиники «Свой нарколог» с табличкой круглосуточного режима работы"
              data-lightbox-caption="Входная дверь клиники «Свой нарколог» с табличкой круглосуточного режима работы"
              aria-label="Открыть фото: Входная дверь клиники «Свой нарколог» с табличкой круглосуточного режима работы"
            >
              <img
                class="gallery__image"
                src="../../assets/images/clinic/dver-s-vyveskoy-svoy-narkolog.webp"
                alt="Входная дверь клиники «Свой нарколог» с табличкой круглосуточного режима работы"
                width="720"
                height="1280"
                loading="lazy"
                decoding="async"
              >
            </button>
          </li>
          <li>
            <button
              class="gallery__item"
              type="button"
              data-lightbox-open
              data-lightbox-src="../../assets/images/clinic/koridor-kliniki-golubye-steny.webp"
              data-lightbox-alt="Светлый коридор клиники с голубыми стенами и указателем на полу"
              data-lightbox-caption="Светлый коридор клиники с голубыми стенами и указателем на полу"
              aria-label="Открыть фото: Светлый коридор клиники с голубыми стенами и указателем на полу"
            >
              <img
                class="gallery__image"
                src="../../assets/images/clinic/koridor-kliniki-golubye-steny.webp"
                alt="Светлый коридор клиники с голубыми стенами и указателем на полу"
                width="720"
                height="1280"
                loading="lazy"
                decoding="async"
              >
            </button>
          </li>
          <li>
            <button
              class="gallery__item"
              type="button"
              data-lightbox-open
              data-lightbox-src="../../assets/images/clinic/palata-statsionara-obshchiy-vid.webp"
              data-lightbox-alt="Общий вид палаты стационара: кушетка, кровать, штатив и медицинские шкафы"
              data-lightbox-caption="Общий вид палаты стационара: кушетка, кровать, штатив и медицинские шкафы"
              aria-label="Открыть фото: Общий вид палаты стационара: кушетка, кровать, штатив и медицинские шкафы"
            >
              <img
                class="gallery__image"
                src="../../assets/images/clinic/palata-statsionara-obshchiy-vid.webp"
                alt="Общий вид палаты стационара: кушетка, кровать, штатив и медицинские шкафы"
                width="1280"
                height="960"
                loading="lazy"
                decoding="async"
              >
            </button>
          </li>
          <li>
            <button
              class="gallery__item"
              type="button"
              data-lightbox-open
              data-lightbox-src="../../assets/images/clinic/palata-krovat-shtativ-shkafy.webp"
              data-lightbox-alt="Палата клиники с медицинской кроватью, штативом для капельницы и белыми шкафами"
              data-lightbox-caption="Палата клиники с медицинской кроватью, штативом для капельницы и белыми шкафами"
              aria-label="Открыть фото: Палата клиники с медицинской кроватью, штативом для капельницы и белыми шкафами"
            >
              <img
                class="gallery__image"
                src="../../assets/images/clinic/palata-krovat-shtativ-shkafy.webp"
                alt="Палата клиники с медицинской кроватью, штативом для капельницы и белыми шкафами"
                width="1280"
                height="960"
                loading="lazy"
                decoding="async"
              >
            </button>
          </li>
          <li>
            <button
              class="gallery__item"
              type="button"
              data-lightbox-open
              data-lightbox-src="../../assets/images/clinic/priem-pacienta-u-vracha.webp"
              data-lightbox-alt="Приём пациента: врач и пациент сидят за столом во время консультации"
              data-lightbox-caption="Приём пациента: врач и пациент сидят за столом во время консультации"
              aria-label="Открыть фото: Приём пациента: врач и пациент сидят за столом во время консультации"
            >
              <img
                class="gallery__image"
                src="../../assets/images/clinic/priem-pacienta-u-vracha.webp"
                alt="Приём пациента: врач и пациент сидят за столом во время консультации"
                width="1280"
                height="960"
                loading="lazy"
                decoding="async"
              >
            </button>
          </li>
          <li>
            <button
              class="gallery__item"
              type="button"
              data-lightbox-open
              data-lightbox-src="../../assets/images/clinic/procedurnaya-s-medikamentami.webp"
              data-lightbox-alt="Процедурная с медицинскими шкафами, стеллажом препаратов и умывальником"
              data-lightbox-caption="Процедурная с медицинскими шкафами, стеллажом препаратов и умывальником"
              aria-label="Открыть фото: Процедурная с медицинскими шкафами, стеллажом препаратов и умывальником"
            >
              <img
                class="gallery__image"
                src="../../assets/images/clinic/procedurnaya-s-medikamentami.webp"
                alt="Процедурная с медицинскими шкафами, стеллажом препаратов и умывальником"
                width="1280"
                height="960"
                loading="lazy"
                decoding="async"
              >
            </button>
          </li>
        </ul>
      </section>

<section class="reviews" aria-labelledby="reviews-title" data-reviews>
        <div class="reviews__header">
          <h2 class="reviews__title" id="reviews-title"><span class="title-accent">Отзывы</span> наших клиентов</h2>
          <div class="reviews__controls">
            <button
              class="slider-nav slider-nav--prev"
              type="button"
              data-reviews-prev
              aria-label="Предыдущие отзывы"
            >
              <span class="icon icon--arrow" aria-hidden="true"></span>
            </button>
            <button
              class="slider-nav slider-nav--next"
              type="button"
              data-reviews-next
              aria-label="Следующие отзывы"
            >
              <span class="icon icon--arrow" aria-hidden="true"></span>
            </button>
          </div>
        </div>

        <div class="reviews__viewport">
                    <ul class="reviews__track" aria-label="Отзывы пациентов" data-reviews-track>
          <li class="reviews__item">
            <article class="review-card">
              <img
                class="review-card__avatar"
                src="../../assets/images/reviews/kapelnitsa/kap-ivanovo-01.webp"
                alt=""
                width="256"
                height="256"
                loading="lazy"
                decoding="async"
              >
              <span class="review-card__name">Роман Щ.</span>
              <p class="review-card__meta"><span>14 марта 2026 ·</span><img class="review-card__source-icon" src="../../assets/icons/yandex-maps.svg" alt="" width="14" height="14"><span>Яндекс Карты</span></p>
              <div class="review-card__stars" aria-label="Оценка 5 из 5">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
              </div>
              <p class="review-card__text">Искал именно капельницу на дом, не стационар. В Иваново приехали через час, состав капельницы объяснили до начала. Отец к обеду уже сидел, пил чай. Без лишней болтовни, всё по делу.</p>
            </article>
          </li>
          <li class="reviews__item">
            <article class="review-card">
              <img
                class="review-card__avatar"
                src="../../assets/images/reviews/kapelnitsa/kap-ivanovo-02.webp"
                alt=""
                width="256"
                height="256"
                loading="lazy"
                decoding="async"
              >
              <span class="review-card__name">Кирилл</span>
              <p class="review-card__meta"><span>2 октября 2025 ·</span><img class="review-card__source-icon" src="../../assets/icons/yandex-maps.svg" alt="" width="14" height="14"><span>Яндекс Карты</span></p>
              <div class="review-card__stars" aria-label="Оценка 5 из 5">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
              </div>
              <p class="review-card__text">Сам лежал третий день. Жена нашла номер пока я спал. Проснулся уже под капельницей. Стыдно было, но голова отпустила. Цена совпала с тем что сказали по телефону.</p>
            </article>
          </li>
          <li class="reviews__item">
            <article class="review-card">
              <img
                class="review-card__avatar"
                src="../../assets/images/reviews/kapelnitsa/kap-ivanovo-03.webp"
                alt=""
                width="256"
                height="256"
                loading="lazy"
                decoding="async"
              >
              <span class="review-card__name">Богдан М.</span>
              <p class="review-card__meta"><span>19 июня 2025 ·</span><img class="review-card__source-icon" src="../../assets/icons/yandex-maps.svg" alt="" width="14" height="14"><span>Яндекс Карты</span></p>
              <div class="review-card__stars" aria-label="Оценка 5 из 5">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
              </div>
              <p class="review-card__text">Брату капельницу ставили в субботу утром. Я думал будут тянуть время и докидывать услуги. Нет, сделали что нужно и уехали. Через сутки брат уже на работу смог.</p>
            </article>
          </li>
          <li class="reviews__item">
            <article class="review-card">
              <img
                class="review-card__avatar"
                src="../../assets/images/reviews/kapelnitsa/kap-ivanovo-04.webp"
                alt=""
                width="256"
                height="256"
                loading="lazy"
                decoding="async"
              >
              <span class="review-card__name">Эдуард В.</span>
              <p class="review-card__meta"><span>8 января 2026 ·</span><img class="review-card__source-icon" src="../../assets/icons/yandex-maps.svg" alt="" width="14" height="14"><span>Яндекс Карты</span></p>
              <div class="review-card__stars" aria-label="Оценка 5 из 5">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
              </div>
              <p class="review-card__text">После новогодних вызвал на себя в центре. Стеснялся двери открывать. Врач спокойный, без нравоучений. Капельница шла часа полтора, к ночи уже спал нормально.</p>
            </article>
          </li>
          <li class="reviews__item">
            <article class="review-card">
              <img
                class="review-card__avatar"
                src="../../assets/images/reviews/kapelnitsa/kap-ivanovo-05.webp"
                alt=""
                width="256"
                height="256"
                loading="lazy"
                decoding="async"
              >
              <span class="review-card__name">Леонид Краев</span>
              <p class="review-card__meta"><span>25 августа 2025 ·</span><img class="review-card__source-icon" src="../../assets/icons/yandex-maps.svg" alt="" width="14" height="14"><span>Яндекс Карты</span></p>
              <div class="review-card__stars" aria-label="Оценка 5 из 5">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
              </div>
              <p class="review-card__text">На даче за Ивановом сорвался. Думал далеко, откажут. Приехали, давление померили, капельницу поставили прямо в комнате. Наутро уже косил траву. Максим нормальный мужик.</p>
            </article>
          </li>
          <li class="reviews__item">
            <article class="review-card">
              <img
                class="review-card__avatar"
                src="../../assets/images/reviews/kapelnitsa/kap-ivanovo-06.webp"
                alt=""
                width="256"
                height="256"
                loading="lazy"
                decoding="async"
              >
              <span class="review-card__name">Ярослав</span>
              <p class="review-card__meta"><span>11 апреля 2025 ·</span><img class="review-card__source-icon" src="../../assets/icons/yandex-maps.svg" alt="" width="14" height="14"><span>Яндекс Карты</span></p>
              <div class="review-card__stars" aria-label="Оценка 5 из 5">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../assets/icons/star.svg" alt="" width="16" height="16">
              </div>
              <p class="review-card__text">Сосед посоветовал после своей истории. У меня тесть валялся, капельница помогла за вечер. Потом ещё раз позвонили спросить как самочувствие. Такого не ждал, приятно.</p>
            </article>
          </li>
        </ul>
        </div>
      </section>

      

<section class="cases" aria-labelledby="cases-title" data-cases>
        <div class="cases__header">
          <h2 class="cases__title" id="cases-title">
            Ситуации клиентов, которым мы помогли в <span class="title-accent">Иванове</span>
          </h2>
          <div class="cases__controls">
            <button
              class="slider-nav slider-nav--prev"
              type="button"
              data-cases-prev
              aria-label="Предыдущий кейс"
            >
              <span class="icon icon--arrow" aria-hidden="true"></span>
            </button>
            <button
              class="slider-nav slider-nav--next"
              type="button"
              data-cases-next
              aria-label="Следующий кейс"
            >
              <span class="icon icon--arrow" aria-hidden="true"></span>
            </button>
          </div>
        </div>

        <div class="cases__viewport">
          <button
            class="slider-nav slider-nav--prev cases__nav cases__nav--prev"
            type="button"
            data-cases-prev
            aria-label="Предыдущий кейс"
          >
            <span class="icon icon--arrow" aria-hidden="true"></span>
          </button>
          <button
            class="slider-nav slider-nav--next cases__nav cases__nav--next"
            type="button"
            data-cases-next
            aria-label="Следующий кейс"
          >
            <span class="icon icon--arrow" aria-hidden="true"></span>
          </button>

                              <ul class="cases__track" aria-label="Ситуации клиентов" data-cases-track>
            <li class="cases__item">
              <article class="case-card">
                <figure class="case-card__media">
                  <img
                    class="case-card__image"
                    src="../../assets/images/cases/kapelnitsa/kap-case-ivanovo-01.webp"
                    alt="Врач приезжает на дом для капельницы в Иваново"
                    width="1600"
                    height="900"
                    loading="lazy"
                    decoding="async"
                  >
                </figure>
                <div class="case-card__overlay" aria-hidden="true"></div>
                <div class="case-card__content">
                  <span class="case-card__title">Роман, 41 год - срочная капельница после недельного запоя</span>

                  <div class="case-card__block">
                    <p class="case-card__label">
                      <span class="icon icon--target case-card__label-icon" aria-hidden="true"></span>
                      Задача:
                    </p>
                    <p class="case-card__text">Неделя без еды, обезвоживание и спутанность. Семья в Иваново искала выездную капельницу в тот же день.</p>
                  </div>

                  <div class="case-card__block">
                    <p class="case-card__label">
                      <span class="icon icon--lightbulb case-card__label-icon" aria-hidden="true"></span>
                      Решение:
                    </p>
                    <p class="case-card__text">Бригада приехала, осмотрела, поставила детокс-капельницу и контролировала состояние на месте.</p>
                  </div>

                  <div class="case-card__block">
                    <p class="case-card__label">
                      <span class="icon icon--check-circle case-card__label-icon" aria-hidden="true"></span>
                      Результат:
                    </p>
                    <ul class="case-card__results">
                      <li class="case-card__result">Сознание прояснилось ещё во время капельницы</li>
                      <li class="case-card__result">Появились силы и тяга к воде с едой</li>
                      <li class="case-card__result">Семья получила план наблюдения на сутки</li>
                    </ul>
                  </div>
                </div>
              </article>
            </li>
            <li class="cases__item">
              <article class="case-card">
                <figure class="case-card__media">
                  <img
                    class="case-card__image"
                    src="../../assets/images/cases/kapelnitsa/kap-case-ivanovo-02.webp"
                    alt="Капельница на дому пациенту в Иваново"
                    width="1600"
                    height="900"
                    loading="lazy"
                    decoding="async"
                  >
                </figure>
                <div class="case-card__overlay" aria-hidden="true"></div>
                <div class="case-card__content">
                  <span class="case-card__title">Игорь, 37 лет - ночная ломка без стационара</span>

                  <div class="case-card__block">
                    <p class="case-card__label">
                      <span class="icon icon--target case-card__label-icon" aria-hidden="true"></span>
                      Задача:
                    </p>
                    <p class="case-card__text">Ночью усилились тремор, тревога и бессонница. Просил снять состояние дома, без госпитализации.</p>
                  </div>

                  <div class="case-card__block">
                    <p class="case-card__label">
                      <span class="icon icon--lightbulb case-card__label-icon" aria-hidden="true"></span>
                      Решение:
                    </p>
                    <p class="case-card__text">Врач приехал ночью, подобрал схему капельницы и мягко восстановил сон прямо на месте.</p>
                  </div>

                  <div class="case-card__block">
                    <p class="case-card__label">
                      <span class="icon icon--check-circle case-card__label-icon" aria-hidden="true"></span>
                      Результат:
                    </p>
                    <ul class="case-card__results">
                      <li class="case-card__result">Тревога и тремор снизились в ту же ночь</li>
                      <li class="case-card__result">Сон вернулся без стационара</li>
                      <li class="case-card__result">Даны рекомендации по утреннему самочувствию</li>
                    </ul>
                  </div>
                </div>
              </article>
            </li>
            <li class="cases__item">
              <article class="case-card">
                <figure class="case-card__media">
                  <img
                    class="case-card__image"
                    src="../../assets/images/cases/kapelnitsa/kap-case-ivanovo-03.webp"
                    alt="Консультация после капельницы от запоя в Иваново"
                    width="1600"
                    height="900"
                    loading="lazy"
                    decoding="async"
                  >
                </figure>
                <div class="case-card__overlay" aria-hidden="true"></div>
                <div class="case-card__content">
                  <span class="case-card__title">Василий, 54 года - капельница после срыва на фоне ремиссии</span>

                  <div class="case-card__block">
                    <p class="case-card__label">
                      <span class="icon icon--target case-card__label-icon" aria-hidden="true"></span>
                      Задача:
                    </p>
                    <p class="case-card__text">После нескольких лет трезвости сорвался. Слабость, скачки давления и страх повторения.</p>
                  </div>

                  <div class="case-card__block">
                    <p class="case-card__label">
                      <span class="icon icon--lightbulb case-card__label-icon" aria-hidden="true"></span>
                      Решение:
                    </p>
                    <p class="case-card__text">На дому стабилизировали давление, поставили капельницу и разобрали план поддержки на ближайшие дни.</p>
                  </div>

                  <div class="case-card__block">
                    <p class="case-card__label">
                      <span class="icon icon--check-circle case-card__label-icon" aria-hidden="true"></span>
                      Результат:
                    </p>
                    <ul class="case-card__results">
                      <li class="case-card__result">Давление выровнялось в ходе визита</li>
                      <li class="case-card__result">Слабость заметно уменьшилась</li>
                      <li class="case-card__result">Пациент ушёл с понятным планом на неделю</li>
                    </ul>
                  </div>
                </div>
              </article>
            </li>
          </ul>
        </div>
      </section>

<section class="stats" aria-labelledby="stats-title">
        <div class="stats__header">
          <h2 class="stats__title" id="stats-title">
            Статистика обращений пациентов в <span class="title-accent">Иванове</span>
          </h2>
          <p class="stats__lead">
            Данные по вызовам капельницы от запоя в Иваново и области: среднее время приезда, число обращений за год и доля помощи на дому.
          </p>
        </div>

        <ul class="stats__panel">
          <li class="stats__item">
            <span class="stats__icon" aria-hidden="true">
              <span class="icon icon--timer"></span>
            </span>
            <p class="stats__value">~22 мин</p>
            <p class="stats__label">Среднее время приезда</p>
            <p class="stats__note">от звонка до начала капельницы в Иваново и ближайших районах области</p>
          </li>

          <li class="stats__item">
            <span class="stats__icon" aria-hidden="true">
              <span class="icon icon--drop"></span>
            </span>
            <p class="stats__value">365+</p>
            <p class="stats__label">Вызовов в городе за год</p>
            <p class="stats__note">выездные капельницы по Иваново и области за последний год</p>
          </li>

          <li class="stats__item">
            <span class="stats__icon" aria-hidden="true">
              <span class="icon icon--moon-stars"></span>
            </span>
            <p class="stats__value">46%</p>
            <p class="stats__label">Ночных обращений</p>
            <p class="stats__note">с 22:00 до 08:00, когда капельницу чаще ставят ночью дома</p>
          </li>

          <li class="stats__item">
            <span class="stats__icon" aria-hidden="true">
              <span class="icon icon--shield"></span>
            </span>
            <p class="stats__value">95%</p>
            <p class="stats__label">Помощь оказана на месте</p>
            <p class="stats__note">состояние стабилизировали капельницей без срочной госпитализации</p>
          </li>
        </ul>
        <p class="stats__source">Мы собираем статистику на основе данных колл-трекинга и обновляем её каждые 12 месяцев.</p>
      </section>
<section class="consult-banner" aria-labelledby="consult-banner-title">
        <div class="consult-banner__card">
          <div class="consult-banner__content">
            <p class="consult-banner__badge">
              <span class="icon icon--clock-countdown consult-banner__badge-icon" aria-hidden="true"></span>
              Круглосуточно на связи
            </p>
            <span class="consult-banner__title" id="consult-banner-title">
              <span class="consult-banner__title-line">Получите</span>
              <span class="consult-banner__title-line title-accent">бесплатную консультацию</span>
            </span>
            <a
              class="button button--consult" href="tel:+79881421432"
            >
              <span>Позвонить врачу</span>
              <span class="button__arrow">
                <span class="icon icon--arrow" aria-hidden="true"></span>
              </span>
            </a>
          </div>

          <div class="consult-banner__media">
            <img
              class="consult-banner__photo"
              src="../../assets/images/cta/doctor-glasses.webp"
              alt="Парамонов Сергей Владимирович, главный врач клиники"
              width="556"
              height="525"
              loading="lazy"
              decoding="async"
            >
          </div>

          <div class="consult-banner__lines" aria-hidden="true">
            <img
              class="consult-banner__lines-img"
              src="../../assets/images/cta/lines.png"
              alt=""
              width="1200"
              height="200"
              loading="lazy"
              decoding="async"
            >
          </div>
        </div>
      </section>
                    <?php require __DIR__ . '/../components/privacy-section.php'; ?>
<section class="faq" aria-labelledby="faq-title" data-faq>
        <h2 class="faq__title" id="faq-title">Частые вопросы о капельнице от запоя в <span class="title-accent">Иванове</span></h2>

        <div class="faq__grid">
          <div class="faq__col">
            <article class="faq-item" data-faq-item>
              <span class="faq-item__heading">
                <button
                  class="faq-item__toggle"
                  type="button"
                  id="faq-btn-1"
                  aria-expanded="false"
                  aria-controls="faq-panel-1"
                  data-faq-toggle
                >
                  <span class="faq-item__question">Из чего состоит капельница от запоя?</span>
                  <span class="faq-item__icons" aria-hidden="true">
                    <span class="icon icon--plus faq-item__icon-plus"></span>
                    <span class="icon icon--minus faq-item__icon-minus"></span>
                  </span>
                </button>
              </span>
              <div
                class="faq-item__panel"
                id="faq-panel-1"
                role="region"
                aria-labelledby="faq-btn-1"
                aria-hidden="true"
                data-faq-panel
              >
                <div class="faq-item__panel-inner">
                  <div class="faq-item__content">
                    <div class="faq-item__answer">
                      <p>Состав подбирают после осмотра: растворы для восполнения жидкости, препараты от тошноты, поддержки сердца и нервной системы.</p>
                      <p>Готовой одинаковой схемы на всех нет. Врач собирает капельницу под давление, пульс и длительность запоя.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../assets/images/paramonov-glavnyy-vrach.webp"
                        alt="Парамонов Сергей Владимирович"
                        width="433"
                        height="577"
                        loading="lazy"
                        decoding="async"
                      >
                      <div class="faq-item__author-body">
                        <p class="faq-item__author-label">на вопрос ответил:</p>
                        <p class="faq-item__author-name">Парамонов Сергей Владимирович</p>
                        <p class="faq-item__author-role">главный врач</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </article>

            <article class="faq-item" data-faq-item>
              <span class="faq-item__heading">
                <button
                  class="faq-item__toggle"
                  type="button"
                  id="faq-btn-2"
                  aria-expanded="false"
                  aria-controls="faq-panel-2"
                  data-faq-toggle
                >
                  <span class="faq-item__question">Как быстро приедет врач с капельницей в Иваново?</span>
                  <span class="faq-item__icons" aria-hidden="true">
                    <span class="icon icon--plus faq-item__icon-plus"></span>
                    <span class="icon icon--minus faq-item__icon-minus"></span>
                  </span>
                </button>
              </span>
              <div
                class="faq-item__panel"
                id="faq-panel-2"
                role="region"
                aria-labelledby="faq-btn-2"
                aria-hidden="true"
                data-faq-panel
              >
                <div class="faq-item__panel-inner">
                  <div class="faq-item__content">
                    <div class="faq-item__answer">
                      <p>В городе обычно укладываемся примерно в 20-40 минут после согласования адреса.</p>
                      <p>По области время больше: зависит от Кинешмы, Шуи, Кохмы, Фурманова, Приволжска и дорожной ситуации.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../assets/images/paramonov-glavnyy-vrach.webp"
                        alt="Парамонов Сергей Владимирович"
                        width="433"
                        height="577"
                        loading="lazy"
                        decoding="async"
                      >
                      <div class="faq-item__author-body">
                        <p class="faq-item__author-label">на вопрос ответил:</p>
                        <p class="faq-item__author-name">Парамонов Сергей Владимирович</p>
                        <p class="faq-item__author-role">главный врач</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </article>

            <article class="faq-item" data-faq-item>
              <span class="faq-item__heading">
                <button
                  class="faq-item__toggle"
                  type="button"
                  id="faq-btn-3"
                  aria-expanded="false"
                  aria-controls="faq-panel-3"
                  data-faq-toggle
                >
                  <span class="faq-item__question">Больно ли ставить капельницу дома?</span>
                  <span class="faq-item__icons" aria-hidden="true">
                    <span class="icon icon--plus faq-item__icon-plus"></span>
                    <span class="icon icon--minus faq-item__icon-minus"></span>
                  </span>
                </button>
              </span>
              <div
                class="faq-item__panel"
                id="faq-panel-3"
                role="region"
                aria-labelledby="faq-btn-3"
                aria-hidden="true"
                data-faq-panel
              >
                <div class="faq-item__panel-inner">
                  <div class="faq-item__content">
                    <div class="faq-item__answer">
                      <p>Сама постановка вены обычно терпимая. Используем одноразовые расходники и работаем аккуратно.</p>
                      <p>Если вены сложные, врач подскажет положение руки и не будет торопиться. Дискомфорт чаще слабый и короткий.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../assets/images/paramonov-glavnyy-vrach.webp"
                        alt="Парамонов Сергей Владимирович"
                        width="433"
                        height="577"
                        loading="lazy"
                        decoding="async"
                      >
                      <div class="faq-item__author-body">
                        <p class="faq-item__author-label">на вопрос ответил:</p>
                        <p class="faq-item__author-name">Парамонов Сергей Владимирович</p>
                        <p class="faq-item__author-role">главный врач</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </article>

            <article class="faq-item" data-faq-item>
              <span class="faq-item__heading">
                <button
                  class="faq-item__toggle"
                  type="button"
                  id="faq-btn-4"
                  aria-expanded="false"
                  aria-controls="faq-panel-4"
                  data-faq-toggle
                >
                  <span class="faq-item__question">Нужно ли ложиться в стационар после капельницы?</span>
                  <span class="faq-item__icons" aria-hidden="true">
                    <span class="icon icon--plus faq-item__icon-plus"></span>
                    <span class="icon icon--minus faq-item__icon-minus"></span>
                  </span>
                </button>
              </span>
              <div
                class="faq-item__panel"
                id="faq-panel-4"
                role="region"
                aria-labelledby="faq-btn-4"
                aria-hidden="true"
                data-faq-panel
              >
                <div class="faq-item__panel-inner">
                  <div class="faq-item__content">
                    <div class="faq-item__answer">
                      <p>В большинстве случаев достаточно помощи на дому, если давление и сознание стабильны.</p>
                      <p>В стационар направляем при судорогах, тяжёлой спутанности, опасных скачках давления или если дома некому проконтролировать.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../assets/images/paramonov-glavnyy-vrach.webp"
                        alt="Парамонов Сергей Владимирович"
                        width="433"
                        height="577"
                        loading="lazy"
                        decoding="async"
                      >
                      <div class="faq-item__author-body">
                        <p class="faq-item__author-label">на вопрос ответил:</p>
                        <p class="faq-item__author-name">Парамонов Сергей Владимирович</p>
                        <p class="faq-item__author-role">главный врач</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </article>

            <article class="faq-item" data-faq-item>
              <span class="faq-item__heading">
                <button
                  class="faq-item__toggle"
                  type="button"
                  id="faq-btn-5"
                  aria-expanded="false"
                  aria-controls="faq-panel-5"
                  data-faq-toggle
                >
                  <span class="faq-item__question">Останется ли запись о капельнице в госструктурах?</span>
                  <span class="faq-item__icons" aria-hidden="true">
                    <span class="icon icon--plus faq-item__icon-plus"></span>
                    <span class="icon icon--minus faq-item__icon-minus"></span>
                  </span>
                </button>
              </span>
              <div
                class="faq-item__panel"
                id="faq-panel-5"
                role="region"
                aria-labelledby="faq-btn-5"
                aria-hidden="true"
                data-faq-panel
              >
                <div class="faq-item__panel-inner">
                  <div class="faq-item__content">
                    <div class="faq-item__answer">
                      <p>Нет. Частный выезд анонимный, на учёт в диспансер мы никого не ставим.</p>
                      <p>Сведения о пациенте защищены медицинской тайной и не уходят в открытые базы.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../assets/images/paramonov-glavnyy-vrach.webp"
                        alt="Парамонов Сергей Владимирович"
                        width="433"
                        height="577"
                        loading="lazy"
                        decoding="async"
                      >
                      <div class="faq-item__author-body">
                        <p class="faq-item__author-label">на вопрос ответил:</p>
                        <p class="faq-item__author-name">Парамонов Сергей Владимирович</p>
                        <p class="faq-item__author-role">главный врач</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </article>
          </div>

          <div class="faq__col">
            <article class="faq-item" data-faq-item>
              <span class="faq-item__heading">
                <button
                  class="faq-item__toggle"
                  type="button"
                  id="faq-btn-6"
                  aria-expanded="false"
                  aria-controls="faq-panel-6"
                  data-faq-toggle
                >
                  <span class="faq-item__question">Что будет, если выпить сразу после капельницы?</span>
                  <span class="faq-item__icons" aria-hidden="true">
                    <span class="icon icon--plus faq-item__icon-plus"></span>
                    <span class="icon icon--minus faq-item__icon-minus"></span>
                  </span>
                </button>
              </span>
              <div
                class="faq-item__panel"
                id="faq-panel-6"
                role="region"
                aria-labelledby="faq-btn-6"
                aria-hidden="true"
                data-faq-panel
              >
                <div class="faq-item__panel-inner">
                  <div class="faq-item__content">
                    <div class="faq-item__answer">
                      <p>Так делать нельзя. После детокса организм ещё слаб, повторный алкоголь легко даёт новый срыв и осложнения.</p>
                      <p>Врач на месте скажет, сколько держать сухой режим и когда имеет смысл обсуждать кодирование.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../assets/images/paramonov-glavnyy-vrach.webp"
                        alt="Парамонов Сергей Владимирович"
                        width="433"
                        height="577"
                        loading="lazy"
                        decoding="async"
                      >
                      <div class="faq-item__author-body">
                        <p class="faq-item__author-label">на вопрос ответил:</p>
                        <p class="faq-item__author-name">Парамонов Сергей Владимирович</p>
                        <p class="faq-item__author-role">главный врач</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </article>

            <article class="faq-item" data-faq-item>
              <span class="faq-item__heading">
                <button
                  class="faq-item__toggle"
                  type="button"
                  id="faq-btn-7"
                  aria-expanded="false"
                  aria-controls="faq-panel-7"
                  data-faq-toggle
                >
                  <span class="faq-item__question">Чем отличается обычная капельница от усиленной?</span>
                  <span class="faq-item__icons" aria-hidden="true">
                    <span class="icon icon--plus faq-item__icon-plus"></span>
                    <span class="icon icon--minus faq-item__icon-minus"></span>
                  </span>
                </button>
              </span>
              <div
                class="faq-item__panel"
                id="faq-panel-7"
                role="region"
                aria-labelledby="faq-btn-7"
                aria-hidden="true"
                data-faq-panel
              >
                <div class="faq-item__panel-inner">
                  <div class="faq-item__content">
                    <div class="faq-item__answer">
                      <p>Обычная схема снимает интоксикацию при относительно стабильном состоянии.</p>
                      <p>Усиленная нужна при долгом запое, сильной слабости, рвоте или сердечных рисках: больше препаратов и дольше контроль врача.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../assets/images/paramonov-glavnyy-vrach.webp"
                        alt="Парамонов Сергей Владимирович"
                        width="433"
                        height="577"
                        loading="lazy"
                        decoding="async"
                      >
                      <div class="faq-item__author-body">
                        <p class="faq-item__author-label">на вопрос ответил:</p>
                        <p class="faq-item__author-name">Парамонов Сергей Владимирович</p>
                        <p class="faq-item__author-role">главный врач</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </article>

            <article class="faq-item" data-faq-item>
              <span class="faq-item__heading">
                <button
                  class="faq-item__toggle"
                  type="button"
                  id="faq-btn-8"
                  aria-expanded="false"
                  aria-controls="faq-panel-8"
                  data-faq-toggle
                >
                  <span class="faq-item__question">Сколько стоит выездная капельница от запоя?</span>
                  <span class="faq-item__icons" aria-hidden="true">
                    <span class="icon icon--plus faq-item__icon-plus"></span>
                    <span class="icon icon--minus faq-item__icon-minus"></span>
                  </span>
                </button>
              </span>
              <div
                class="faq-item__panel"
                id="faq-panel-8"
                role="region"
                aria-labelledby="faq-btn-8"
                aria-hidden="true"
                data-faq-panel
              >
                <div class="faq-item__panel-inner">
                  <div class="faq-item__content">
                    <div class="faq-item__answer">
                      <p>Базовый выезд с капельницей начинается от 5 000 рублей. Точная сумма зависит от схемы и состояния.</p>
                      <p>Цену озвучиваем до начала процедуры. Актуальные тарифы есть в блоке цен на этой странице.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../assets/images/paramonov-glavnyy-vrach.webp"
                        alt="Парамонов Сергей Владимирович"
                        width="433"
                        height="577"
                        loading="lazy"
                        decoding="async"
                      >
                      <div class="faq-item__author-body">
                        <p class="faq-item__author-label">на вопрос ответил:</p>
                        <p class="faq-item__author-name">Парамонов Сергей Владимирович</p>
                        <p class="faq-item__author-role">главный врач</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </article>

            <article class="faq-item" data-faq-item>
              <span class="faq-item__heading">
                <button
                  class="faq-item__toggle"
                  type="button"
                  id="faq-btn-9"
                  aria-expanded="false"
                  aria-controls="faq-panel-9"
                  data-faq-toggle
                >
                  <span class="faq-item__question">Можно ли вызвать капельницу ночью и в праздники?</span>
                  <span class="faq-item__icons" aria-hidden="true">
                    <span class="icon icon--plus faq-item__icon-plus"></span>
                    <span class="icon icon--minus faq-item__icon-minus"></span>
                  </span>
                </button>
              </span>
              <div
                class="faq-item__panel"
                id="faq-panel-9"
                role="region"
                aria-labelledby="faq-btn-9"
                aria-hidden="true"
                data-faq-panel
              >
                <div class="faq-item__panel-inner">
                  <div class="faq-item__content">
                    <div class="faq-item__answer">
                      <p>Да, выезжаем круглосуточно, включая выходные и праздничные дни.</p>
                      <p>Ночью до клиники обычно сложнее добраться своим ходом, поэтому домашняя капельница особенно востребована.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../assets/images/paramonov-glavnyy-vrach.webp"
                        alt="Парамонов Сергей Владимирович"
                        width="433"
                        height="577"
                        loading="lazy"
                        decoding="async"
                      >
                      <div class="faq-item__author-body">
                        <p class="faq-item__author-label">на вопрос ответил:</p>
                        <p class="faq-item__author-name">Парамонов Сергей Владимирович</p>
                        <p class="faq-item__author-role">главный врач</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
            </article>

            <article class="faq-item" data-faq-item>
              <span class="faq-item__heading">
                <button
                  class="faq-item__toggle"
                  type="button"
                  id="faq-btn-10"
                  aria-expanded="false"
                  aria-controls="faq-panel-10"
                  data-faq-toggle
                >
                  <span class="faq-item__question">Что делать родным, пока едет бригада?</span>
                  <span class="faq-item__icons" aria-hidden="true">
                    <span class="icon icon--plus faq-item__icon-plus"></span>
                    <span class="icon icon--minus faq-item__icon-minus"></span>
                  </span>
                </button>
              </span>
              <div
                class="faq-item__panel"
                id="faq-panel-10"
                role="region"
                aria-labelledby="faq-btn-10"
                aria-hidden="true"
                data-faq-panel
              >
                <div class="faq-item__panel-inner">
                  <div class="faq-item__content">
                    <div class="faq-item__answer">
                      <p>Уберите алкоголь, обеспечьте доступ свежего воздуха, не оставляйте человека одного и не давайте свои таблетки без согласования.</p>
                      <p>При судорогах, потере сознания или остановке дыхания сразу звоните 103, а нам сообщите об ухудшении по телефону.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../assets/images/paramonov-glavnyy-vrach.webp"
                        alt="Парамонов Сергей Владимирович"
                        width="433"
                        height="577"
                        loading="lazy"
                        decoding="async"
                      >
                      <div class="faq-item__author-body">
                        <p class="faq-item__author-label">на вопрос ответил:</p>
                        <p class="faq-item__author-name">Парамонов Сергей Владимирович</p>
                        <p class="faq-item__author-role">главный врач</p>
                      </div>
                    </div>
                  </div>
                </div>
              </div>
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
      </section>

    <?php require __DIR__ . '/../components/legacy-service-extras.php'; ?>
</main>