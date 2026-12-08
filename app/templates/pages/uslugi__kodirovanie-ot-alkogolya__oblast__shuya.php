<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } require __DIR__ . '/../components/legacy-service-context.php'; if (($legacyMatch[1] ?? '') === 'kodirovanie-ot-alkogolya') { require __DIR__ . '/service.php'; return; } ?><main id="content" class="service-page service-page--adapted service-page--coding">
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
                  <a class="hero__breadcrumbs-link" href="/uslugi/kodirovanie-ot-alkogolya/oblast/">Область</a>
                </li>
                <li class="hero__breadcrumbs-item">
                  <span class="hero__breadcrumbs-city">Шуя</span>
                </li>
                <li class="hero__breadcrumbs-item">
                  <span class="hero__breadcrumbs-current">Кодирование от алкоголя</span>
                </li>
              </ol>
            </nav>

            <p class="hero__badge">
              <span class="icon icon--pin hero__badge-icon" aria-hidden="true"></span>
              Бригада в вашем районе
            </p>

            <h1 class="hero__title" id="hero-title">
              Кодирование от алкоголя в <span class="title-accent">Шуе</span>
            </h1>

            <p class="hero__lead">
              Кодирование при алкогольной зависимости доступно на дому или в клинике. При выезде врача в Шую ориентир по приезду составляет 25–45 минут после согласования адреса.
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
                <span class="hero__meta-value">от 6 000 ₽</span>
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
              src="../../../../assets/images/paramonov-glavnyy-vrach.webp"
              alt="Парамонов Сергей Владимирович"
              width="433"
              height="577"
              fetchpriority="high"
              decoding="async"
            >
            <article class="doctor-card">
              <img
                class="doctor-card__photo"
                src="../../../../assets/images/paramonov-glavnyy-vrach.webp"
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

      <section class="included included--methods" aria-labelledby="methods-title">
        <h2 class="included__title" id="methods-title">
          Методы <span class="title-accent">кодирования</span>
        </h2>
        <p class="included__lead">
          Подбираем способ после осмотра врача — с учётом состояния и срока, на который нужна поддержка.
        </p>

        <ul class="included__grid">
          <li class="included__item included__item--esperal" data-index="01">
            <div class="included__visual">
              <img
                class="included__image"
                src="../../../../assets/images/methods/esperal.svg"
                alt=""
                width="160"
                height="160"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="included__body">
              <span class="included__name">«Эспераль» в/м</span>
              <p class="included__text">Инъекция после осмотра, срок по показаниям</p>
            </div>
          </li>
          <li class="included__item included__item--disulfiram" data-index="02">
            <div class="included__visual">
              <img
                class="included__image"
                src="../../../../assets/images/methods/disulfiram.svg"
                alt=""
                width="160"
                height="160"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="included__body">
              <span class="included__name">«Дисульфирам»</span>
              <p class="included__text">Медикаментозное кодирование в клинике</p>
            </div>
          </li>
          <li class="included__item included__item--detox-coding" data-index="03">
            <div class="included__visual">
              <img
                class="included__image"
                src="../../../../assets/images/methods/detox-coding.svg"
                alt=""
                width="160"
                height="160"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="included__body">
              <span class="included__name">С выводом из запоя</span>
              <p class="included__text">Сначала детокс, затем кодирование на срок</p>
            </div>
          </li>
          <li class="included__item included__item--home-clinic" data-index="04">
            <div class="included__visual">
              <img
                class="included__image"
                src="../../../../assets/images/methods/home-clinic.svg"
                alt=""
                width="160"
                height="160"
                loading="lazy"
                decoding="async"
              >
            </div>
            <div class="included__body">
              <span class="included__name">На дому или в стационаре</span>
              <p class="included__text">Формат выбирает врач после осмотра</p>
            </div>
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
                <span class="geography__city-name">пл. Ленина</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">мкр. Афанасьева</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">мкр. Победа</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">Южный городок</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">Учебный городок</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">ул. Зинаиды Касаткиной</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">ул. 1-я Московская</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">пл. Тезинская</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">набережная реки Теза</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">Городской парк культуры и отдыха</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">Лихушинский парк</span>
              </span>
            </li>
            <li>
              <span class="geography__place">
                <span class="geography__city-icon">
                  <span class="icon icon--pin" aria-hidden="true"></span>
                </span>
                <span class="geography__city-name">Павловский парк</span>
              </span>
            </li>
          </ul>
        </div>
      </section>
<section class="stages service-page__stages" aria-labelledby="stages-title">
        <h2 class="stages__title" id="stages-title">Этапы кодирования от алкоголя в <span class="title-accent">Шуе</span></h2>
        <p class="stages__lead">
          Понятный процесс — от первого звонка до стабильного состояния и рекомендаций врача.
        </p>

        <ol class="stages__list">
          <li class="stages__item">
            <span class="stages__marker" aria-hidden="true">01</span>
            <span class="stages__item-title">Заявка или звонок</span>
            <p class="stages__item-text">
              Оставьте заявку или позвоните. Принимаем обращения круглосуточно и анонимно.
            </p>
          </li>
          <li class="stages__item">
            <span class="stages__marker" aria-hidden="true">02</span>
            <span class="stages__item-title">Консультация врача</span>
            <p class="stages__item-text">
              Уточняем состояние и симптомы, подбираем формат помощи: на дому или в стационаре.
            </p>
          </li>
          <li class="stages__item">
            <span class="stages__marker" aria-hidden="true">03</span>
            <span class="stages__item-title">Выезд и осмотр</span>
            <p class="stages__item-text">
              Врач приезжает в согласованное время, проводит осмотр и определяет тактику лечения.
            </p>
          </li>
          <li class="stages__item">
            <span class="stages__marker" aria-hidden="true">04</span>
            <span class="stages__item-title">Оказание помощи</span>
            <p class="stages__item-text">
              Проводим лечение по показаниям: капельница, вывод из запоя, кодирование и другие методы.
            </p>
          </li>
          <li class="stages__item">
            <span class="stages__marker" aria-hidden="true">05</span>
            <span class="stages__item-title">Рекомендации и контроль</span>
            <p class="stages__item-text">
              Даём рекомендации по восстановлению и при необходимости сопровождаем дальше.
            </p>
          </li>
        </ol>
      </section>

<section class="prices" aria-labelledby="prices-title" data-prices>
        <h2 class="prices__title" id="prices-title">Стоимость кодирования от алкоголя в <span class="title-accent">Шуе</span></h2>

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
            <span>Кодирование от алкоголя</span>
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
              <caption class="visually-hidden">Цены на кодирование от алкоголя</caption>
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
                        src="../../../../assets/images/prices/price-clipboard.webp"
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
                        src="../../../../assets/images/prices/price-home.webp"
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
                        src="../../../../assets/images/prices/price-drip.webp"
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
                        src="../../../../assets/images/prices/price-coding.webp"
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
                        src="../../../../assets/images/prices/price-drip-double.webp"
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
                        src="../../../../assets/images/prices/price-combo.webp"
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
                        src="../../../../assets/images/prices/price-drip-strong.webp"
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
                        src="../../../../assets/images/prices/price-transport.webp"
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
                        src="../../../../assets/images/prices/price-vip.webp"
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
                        src="../../../../assets/images/prices/price-home-care.webp"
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
                        src="../../../../assets/images/prices/price-consult.webp"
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
                        src="../../../../assets/images/prices/price-consult.webp"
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
                        src="../../../../assets/images/prices/price-drip.webp"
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
                        src="../../../../assets/images/prices/price-coding.webp"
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
                        src="../../../../assets/images/prices/price-bed.webp"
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
                        src="../../../../assets/images/prices/price-bed.webp"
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
                        src="../../../../assets/images/prices/price-drip-strong.webp"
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
                        src="../../../../assets/images/prices/price-coding.webp"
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
                        src="../../../../assets/images/prices/price-vip.webp"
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
                  src="../../../../assets/images/doctors/paramonov-sergey-vladimirovich.webp"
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
                  src="../../../../assets/images/doctors/morozov-ruslan.webp"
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
                  src="../../../../assets/images/doctors/all-doctors.webp"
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
                  data-lightbox-src="../../../../assets/images/licenses/license-page-1.webp"
                  data-lightbox-alt="Выписка из реестра лицензий, страница 1"
                  data-lightbox-caption="Выписка из реестра лицензий"
                  aria-label="Открыть выписку из реестра лицензий"
                >
                  <img
                    class="license-doc__image"
                    src="../../../../assets/images/licenses/license-page-1-thumb.webp"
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
                  data-lightbox-src="../../../../assets/images/licenses/license-page-2.webp"
                  data-lightbox-alt="Выписка из реестра лицензий, страница 2"
                  data-lightbox-caption="Вторая страница выписки из реестра лицензий"
                  aria-label="Открыть вторую страницу выписки из реестра лицензий"
                >
                  <img
                    class="license-doc__image"
                    src="../../../../assets/images/licenses/license-page-2-thumb.webp"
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
                src="../../../../assets/images/licenses/license-seal.webp"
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
              data-lightbox-src="../../../../assets/images/clinic/dver-s-vyveskoy-svoy-narkolog.webp"
              data-lightbox-alt="Входная дверь клиники «Свой нарколог» с табличкой круглосуточного режима работы"
              data-lightbox-caption="Входная дверь клиники «Свой нарколог» с табличкой круглосуточного режима работы"
              aria-label="Открыть фото: Входная дверь клиники «Свой нарколог» с табличкой круглосуточного режима работы"
            >
              <img
                class="gallery__image"
                src="../../../../assets/images/clinic/dver-s-vyveskoy-svoy-narkolog.webp"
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
              data-lightbox-src="../../../../assets/images/clinic/koridor-kliniki-golubye-steny.webp"
              data-lightbox-alt="Светлый коридор клиники с голубыми стенами и указателем на полу"
              data-lightbox-caption="Светлый коридор клиники с голубыми стенами и указателем на полу"
              aria-label="Открыть фото: Светлый коридор клиники с голубыми стенами и указателем на полу"
            >
              <img
                class="gallery__image"
                src="../../../../assets/images/clinic/koridor-kliniki-golubye-steny.webp"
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
              data-lightbox-src="../../../../assets/images/clinic/palata-statsionara-obshchiy-vid.webp"
              data-lightbox-alt="Общий вид палаты стационара: кушетка, кровать, штатив и медицинские шкафы"
              data-lightbox-caption="Общий вид палаты стационара: кушетка, кровать, штатив и медицинские шкафы"
              aria-label="Открыть фото: Общий вид палаты стационара: кушетка, кровать, штатив и медицинские шкафы"
            >
              <img
                class="gallery__image"
                src="../../../../assets/images/clinic/palata-statsionara-obshchiy-vid.webp"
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
              data-lightbox-src="../../../../assets/images/clinic/palata-krovat-shtativ-shkafy.webp"
              data-lightbox-alt="Палата клиники с медицинской кроватью, штативом для капельницы и белыми шкафами"
              data-lightbox-caption="Палата клиники с медицинской кроватью, штативом для капельницы и белыми шкафами"
              aria-label="Открыть фото: Палата клиники с медицинской кроватью, штативом для капельницы и белыми шкафами"
            >
              <img
                class="gallery__image"
                src="../../../../assets/images/clinic/palata-krovat-shtativ-shkafy.webp"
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
              data-lightbox-src="../../../../assets/images/clinic/priem-pacienta-u-vracha.webp"
              data-lightbox-alt="Приём пациента: врач и пациент сидят за столом во время консультации"
              data-lightbox-caption="Приём пациента: врач и пациент сидят за столом во время консультации"
              aria-label="Открыть фото: Приём пациента: врач и пациент сидят за столом во время консультации"
            >
              <img
                class="gallery__image"
                src="../../../../assets/images/clinic/priem-pacienta-u-vracha.webp"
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
              data-lightbox-src="../../../../assets/images/clinic/procedurnaya-s-medikamentami.webp"
              data-lightbox-alt="Процедурная с медицинскими шкафами, стеллажом препаратов и умывальником"
              data-lightbox-caption="Процедурная с медицинскими шкафами, стеллажом препаратов и умывальником"
              aria-label="Открыть фото: Процедурная с медицинскими шкафами, стеллажом препаратов и умывальником"
            >
              <img
                class="gallery__image"
                src="../../../../assets/images/clinic/procedurnaya-s-medikamentami.webp"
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
                src="../../../../assets/images/reviews/kodirovanie/kod-shuya-01.webp"
                alt=""
                width="256"
                height="256"
                loading="lazy"
                decoding="async"
              >
              <span class="review-card__name">Ростислав</span>
              <p class="review-card__meta"><span>9 марта 2026 ·</span><img class="review-card__source-icon" src="../../../../assets/icons/yandex-maps.svg" alt="" width="14" height="14"><span>Яндекс Карты</span></p>
              <div class="review-card__stars" aria-label="Оценка 5 из 5">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
              </div>
              <p class="review-card__text">Из Шуи ехал в Иваново специально под кодирование. Укол занял минут двадцать с разговором. Домой вернулся уже без этой мысли про пятницу и бутылку.</p>
            </article>
          </li>
          <li class="reviews__item">
            <article class="review-card">
              <img
                class="review-card__avatar"
                src="../../../../assets/images/reviews/kodirovanie/kod-shuya-02.webp"
                alt=""
                width="256"
                height="256"
                loading="lazy"
                decoding="async"
              >
              <span class="review-card__name">Михаил Т.</span>
              <p class="review-card__meta"><span>16 августа 2025 ·</span><img class="review-card__source-icon" src="../../../../assets/icons/yandex-maps.svg" alt="" width="14" height="14"><span>Яндекс Карты</span></p>
              <div class="review-card__stars" aria-label="Оценка 5 из 5">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
              </div>
              <p class="review-card__text">Кодировали мужа дома. Он отнекивался полгода. Врач приехал, осмотрел, сделал Эспераль. Муж молчит, но пиво из холодильника сам выкинул. Уже прогресс.</p>
            </article>
          </li>
          <li class="reviews__item">
            <article class="review-card">
              <img
                class="review-card__avatar"
                src="../../../../assets/images/reviews/kodirovanie/kod-shuya-03.webp"
                alt=""
                width="256"
                height="256"
                loading="lazy"
                decoding="async"
              >
              <span class="review-card__name">Фёдор</span>
              <p class="review-card__meta"><span>5 декабря 2025 ·</span><img class="review-card__source-icon" src="../../../../assets/icons/yandex-maps.svg" alt="" width="14" height="14"><span>Яндекс Карты</span></p>
              <div class="review-card__stars" aria-label="Оценка 5 из 5">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
              </div>
              <p class="review-card__text">После срыва на даче решил хватит. В Шуе выезд нормальный. Закодировали на месяц для пробы. Держусь, хочу продлить. Люди спокойные, без морали.</p>
            </article>
          </li>
          <li class="reviews__item">
            <article class="review-card">
              <img
                class="review-card__avatar"
                src="../../../../assets/images/reviews/kodirovanie/kod-shuya-04.webp"
                alt=""
                width="256"
                height="256"
                loading="lazy"
                decoding="async"
              >
              <span class="review-card__name">Игорь В.</span>
              <p class="review-card__meta"><span>21 апреля 2025 ·</span><img class="review-card__source-icon" src="../../../../assets/icons/yandex-maps.svg" alt="" width="14" height="14"><span>Яндекс Карты</span></p>
              <div class="review-card__stars" aria-label="Оценка 5 из 5">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
              </div>
              <p class="review-card__text">Друг советовал после своей кодировки. Я тоже решился. Ничего страшного, укол и всё. Сейчас на свадьбах стою с колой и не дёргаюсь. Норм.</p>
            </article>
          </li>
          <li class="reviews__item">
            <article class="review-card">
              <img
                class="review-card__avatar"
                src="../../../../assets/images/reviews/kodirovanie/kod-shuya-05.webp"
                alt=""
                width="256"
                height="256"
                loading="lazy"
                decoding="async"
              >
              <span class="review-card__name">Степан Юдин</span>
              <p class="review-card__meta"><span>30 октября 2025 ·</span><img class="review-card__source-icon" src="../../../../assets/icons/yandex-maps.svg" alt="" width="14" height="14"><span>Яндекс Карты</span></p>
              <div class="review-card__stars" aria-label="Оценка 5 из 5">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
              </div>
              <p class="review-card__text">Дядю кодировали перед рыбалкой, чтобы не сорвался. Он злился, а через месяц сам признал что так лучше. Спасибо что доехали до Шуи без отмазок.</p>
            </article>
          </li>
          <li class="reviews__item">
            <article class="review-card">
              <img
                class="review-card__avatar"
                src="../../../../assets/images/reviews/kodirovanie/kod-shuya-06.webp"
                alt=""
                width="256"
                height="256"
                loading="lazy"
                decoding="async"
              >
              <span class="review-card__name">Артём</span>
              <p class="review-card__meta"><span>14 июня 2025 ·</span><img class="review-card__source-icon" src="../../../../assets/icons/yandex-maps.svg" alt="" width="14" height="14"><span>Яндекс Карты</span></p>
              <div class="review-card__stars" aria-label="Оценка 5 из 5">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
                <img class="review-card__star" src="../../../../assets/icons/star.svg" alt="" width="16" height="16">
              </div>
              <p class="review-card__text">Зимой почти сорвался, весной закодировался. Выбрал клинику, не дом. Врач нормальный, вопросы ответил. Четыре месяца сухо, работаю.</p>
            </article>
          </li>
        </ul>
        </div>
      </section>

<section class="cases" aria-labelledby="cases-title" data-cases>
        <div class="cases__header">
          <h2 class="cases__title" id="cases-title">
            Ситуации клиентов, которым мы помогли в <span class="title-accent">Шуе</span>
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
                    src="../../../../assets/images/cases/kodirovanie/kod-case-shuya-01.webp"
                    alt="Выезд врача на кодирование в Шую"
                    width="1600"
                    height="900"
                    loading="lazy"
                    decoding="async"
                  >
                </figure>
                <div class="case-card__overlay" aria-hidden="true"></div>
                <div class="case-card__content">
                  <span class="case-card__title">Ростислав, 42 года - кодирование в Шуе после дачного срыва</span>

                  <div class="case-card__block">
                    <p class="case-card__label">
                      <span class="icon icon--target case-card__label-icon" aria-hidden="true"></span>
                      Задача:
                    </p>
                    <p class="case-card__text">После срыва на даче сам позвонил и попросил выезд в Шую на кодирование.</p>
                  </div>

                  <div class="case-card__block">
                    <p class="case-card__label">
                      <span class="icon icon--lightbulb case-card__label-icon" aria-hidden="true"></span>
                      Решение:
                    </p>
                    <p class="case-card__text">Доехали, осмотрели у подъезда и дома, подтвердили сухой режим и сделали укол.</p>
                  </div>

                  <div class="case-card__block">
                    <p class="case-card__label">
                      <span class="icon icon--check-circle case-card__label-icon" aria-hidden="true"></span>
                      Результат:
                    </p>
                    <ul class="case-card__results">
                      <li class="case-card__result">Кодировку провели в тот же день</li>
                      <li class="case-card__result">Без поездки в стационар</li>
                      <li class="case-card__result">Пациент остался с планом на ближайшие недели</li>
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
                    src="../../../../assets/images/cases/kodirovanie/kod-case-shuya-02.webp"
                    alt="Осмотр перед кодированием на кухне в Шуе"
                    width="1600"
                    height="900"
                    loading="lazy"
                    decoding="async"
                  >
                </figure>
                <div class="case-card__overlay" aria-hidden="true"></div>
                <div class="case-card__content">
                  <span class="case-card__title">Фёдор, 55 лет - проверка перед уколом Эспераля</span>

                  <div class="case-card__block">
                    <p class="case-card__label">
                      <span class="icon icon--target case-card__label-icon" aria-hidden="true"></span>
                      Задача:
                    </p>
                    <p class="case-card__text">Жена переживала за давление. Нужно было спокойно осмотреть и только потом кодировать.</p>
                  </div>

                  <div class="case-card__block">
                    <p class="case-card__label">
                      <span class="icon icon--lightbulb case-card__label-icon" aria-hidden="true"></span>
                      Решение:
                    </p>
                    <p class="case-card__text">На кухне проверили давление и пульс, объяснили риски и сделали кодирование дома.</p>
                  </div>

                  <div class="case-card__block">
                    <p class="case-card__label">
                      <span class="icon icon--check-circle case-card__label-icon" aria-hidden="true"></span>
                      Результат:
                    </p>
                    <ul class="case-card__results">
                      <li class="case-card__result">Давление было под контролем до укола</li>
                      <li class="case-card__result">Процедуру провели без спешки</li>
                      <li class="case-card__result">Жена получила инструкцию наблюдения</li>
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
                    src="../../../../assets/images/cases/kodirovanie/kod-case-shuya-03.webp"
                    alt="Подготовка укола кодирования дома в Шуе"
                    width="1600"
                    height="900"
                    loading="lazy"
                    decoding="async"
                  >
                </figure>
                <div class="case-card__overlay" aria-hidden="true"></div>
                <div class="case-card__content">
                  <span class="case-card__title">Игорь, 47 лет - кодировка на месяц для пробы</span>

                  <div class="case-card__block">
                    <p class="case-card__label">
                      <span class="icon icon--target case-card__label-icon" aria-hidden="true"></span>
                      Задача:
                    </p>
                    <p class="case-card__text">Хотел короткий срок, без давления продлевать. Нужна была честная схема на месяц.</p>
                  </div>

                  <div class="case-card__block">
                    <p class="case-card__label">
                      <span class="icon icon--lightbulb case-card__label-icon" aria-hidden="true"></span>
                      Решение:
                    </p>
                    <p class="case-card__text">Подготовили укол, закодировали на месяц и оставили возможность продлить позже.</p>
                  </div>

                  <div class="case-card__block">
                    <p class="case-card__label">
                      <span class="icon icon--check-circle case-card__label-icon" aria-hidden="true"></span>
                      Результат:
                    </p>
                    <ul class="case-card__results">
                      <li class="case-card__result">Срок выбрали вместе без уговоров</li>
                      <li class="case-card__result">Укол сделали дома спокойно</li>
                      <li class="case-card__result">Через месяц сам попросил продление</li>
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
            Статистика кодирования в <span class="title-accent">Шуе</span>
          </h2>
          <p class="stats__lead">
            Сводка по кодированию в Шуе: время выезда из Иваново, число процедур за год и сколько пациентов кодируют дома.
          </p>
        </div>

        <ul class="stats__panel">
          <li class="stats__item">
            <span class="stats__icon" aria-hidden="true">
              <span class="icon icon--timer"></span>
            </span>
            <p class="stats__value">~35 мин</p>
            <p class="stats__label">Среднее время приезда</p>
            <p class="stats__note">от звонка до приезда на кодирование в Шую и ближайшие улицы</p>
          </li>

          <li class="stats__item">
            <span class="stats__icon" aria-hidden="true">
              <span class="icon icon--user"></span>
            </span>
            <p class="stats__value">88+</p>
            <p class="stats__label">Кодирований за год</p>
            <p class="stats__note">кодировки по Шуе и прилегающим районам за последний год</p>
          </li>

          <li class="stats__item">
            <span class="stats__icon" aria-hidden="true">
              <span class="icon icon--house"></span>
            </span>
            <p class="stats__value">71%</p>
            <p class="stats__label">Кодирование на дому</p>
            <p class="stats__note">большинство выбирают укол дома, без поездки в стационар</p>
          </li>

          <li class="stats__item">
            <span class="stats__icon" aria-hidden="true">
              <span class="icon icon--shield"></span>
            </span>
            <p class="stats__value">84%</p>
            <p class="stats__label">Без госпитализации</p>
            <p class="stats__note">процедуру завершили на месте, без экстренной госпитализации</p>
          </li>
        </ul>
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
              src="../../../../assets/images/cta/doctor-glasses.webp"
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
              src="../../../../assets/images/cta/lines.png"
              alt=""
              width="1200"
              height="200"
              loading="lazy"
              decoding="async"
            >
          </div>
        </div>
      </section>
                    <section class="faq" aria-labelledby="faq-title" data-faq>
        <h2 class="faq__title" id="faq-title">Частые вопросы о кодировании от алкоголя в <span class="title-accent">Шуе</span></h2>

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
                  <span class="faq-item__question">Как проходит кодирование Эспералем?</span>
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
                      <p>Сначала врач осматривает, измеряет давление и пульс, уточняет срок сухого режима.</p>
                      <p>Если состояние позволяет, делают внутримышечный укол. После процедуры дают памятку и контакт на вопросы.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../../../assets/images/paramonov-glavnyy-vrach.webp"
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
                  <span class="faq-item__question">Как быстро приедет врач на кодирование в Шую?</span>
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
                      <p>В Шую обычно добираемся примерно за 25-45 минут после согласования адреса.</p>
                      <p>Точное время зависит от района города и дороги из Иваново. Выезжаем круглосуточно.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../../../assets/images/paramonov-glavnyy-vrach.webp"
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
                  <span class="faq-item__question">Больно ли делать укол кодирования?</span>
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
                      <p>Укол обычно терпимый, как обычная внутримышечная инъекция. Используем одноразовые расходники.</p>
                      <p>Дискомфорт короткий. Если есть страх уколов, скажите врачу заранее, подберём удобное положение.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../../../assets/images/paramonov-glavnyy-vrach.webp"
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
                  <span class="faq-item__question">Нужно ли ложиться в стационар для кодирования?</span>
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
                      <p>Часто достаточно дома или амбулаторного приёма, если человек уже трезв и показатели стабильны.</p>
                      <p>В клинику направляем, если нужен контроль после запоя, дома небезопасно или врач выбирает другой формат.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../../../assets/images/paramonov-glavnyy-vrach.webp"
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
                  <span class="faq-item__question">Останется ли запись о кодировании в госструктурах?</span>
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
                      <p>Нет. Частное кодирование анонимное, на учёт в диспансер мы никого не ставим.</p>
                      <p>Сведения о пациенте защищены медицинской тайной и не уходят в открытые базы.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../../../assets/images/paramonov-glavnyy-vrach.webp"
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
                  <span class="faq-item__question">Что будет, если выпить после кодирования?</span>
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
                      <p>После Эспераля алкоголь может дать тяжёлую реакцию: тошнота, давление, сердцебиение, слабость.</p>
                      <p>Так делать нельзя. Если сорвались или появились симптомы, сразу звоните нам или в скорую.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../../../assets/images/paramonov-glavnyy-vrach.webp"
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
                  <span class="faq-item__question">Чем кодирование дома отличается от клиники?</span>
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
                      <p>Дома удобнее тем, кто не хочет ехать и стесняется больницы. Врач приезжает с препаратом после осмотра.</p>
                      <p>В клинике проще, если нужен спокойный контроль, другой препарат или кодирование сразу после вывода из запоя.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../../../assets/images/paramonov-glavnyy-vrach.webp"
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
                  <span class="faq-item__question">Сколько стоит кодирование от алкоголя?</span>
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
                      <p>Внутримышечное кодирование Эспералем на 1 месяц начинается от 6 000 рублей.</p>
                      <p>Точная сумма зависит от срока и формата. Цену озвучиваем до процедуры, тарифы есть в блоке цен.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../../../assets/images/paramonov-glavnyy-vrach.webp"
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
                  <span class="faq-item__question">Можно ли закодироваться ночью и в праздники?</span>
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
                      <p>Да, выезд на кодирование возможен круглосуточно, включая выходные и праздники.</p>
                      <p>Ночью чаще кодируют дома. Если нужен стационар, согласуем время приёма по телефону.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../../../assets/images/paramonov-glavnyy-vrach.webp"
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
                  <span class="faq-item__question">Сколько нужно быть трезвым перед кодированием?</span>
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
                      <p>Обычно нужен короткий сухой режим. Точный срок скажет врач после осмотра.</p>
                      <p>Если человек ещё в запое, сначала снимаем интоксикацию, и только потом обсуждаем укол.</p>
                    </div>
                    <div class="faq-item__author">
                      <img
                        class="faq-item__photo"
                        src="../../../../assets/images/paramonov-glavnyy-vrach.webp"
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
