<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?><main id="content">
      <section class="promotions" aria-labelledby="promotions-title">
        <nav class="promotions__breadcrumbs" aria-label="Хлебные крошки">
          <ol class="promotions__breadcrumbs-list">
            <li class="promotions__breadcrumbs-item">
              <a class="promotions__breadcrumbs-link" href="/">Главная</a>
            </li>
            <li class="promotions__breadcrumbs-item">
              <span class="promotions__breadcrumbs-current">Акции</span>
            </li>
          </ol>
        </nav>

        <h1 class="promotions__title" id="promotions-title">
          <span class="title-accent">Акции</span>
        </h1>

        <ul class="promotions__list">
          <li>
            <article class="promo-card">
              <p class="promo-card__label">Скидка</p>
              <p class="promo-card__discount">5%</p>
              <span class="promo-card__title">При повторном обращении</span>
              <button
                class="button button--consult promo-card__action"
                type="button"
                data-modal-open="consult"
              >
                <span>Получить скидку</span>
                <span class="button__arrow">
                  <span class="icon icon--arrow" aria-hidden="true"></span>
                </span>
              </button>
            </article>
          </li>
          <li>
            <article class="promo-card">
              <p class="promo-card__label">Скидка</p>
              <p class="promo-card__discount">10%</p>
              <span class="promo-card__title">Капельница + кодирование</span>
              <button
                class="button button--consult promo-card__action"
                type="button"
                data-modal-open="consult"
              >
                <span>Получить скидку</span>
                <span class="button__arrow">
                  <span class="icon icon--arrow" aria-hidden="true"></span>
                </span>
              </button>
            </article>
          </li>
          <li>
            <article class="promo-card">
              <p class="promo-card__label">Скидка</p>
              <p class="promo-card__discount">10%</p>
              <span class="promo-card__title">Участникам СВО</span>
              <button
                class="button button--consult promo-card__action"
                type="button"
                data-modal-open="consult"
              >
                <span>Получить скидку</span>
                <span class="button__arrow">
                  <span class="icon icon--arrow" aria-hidden="true"></span>
                </span>
              </button>
            </article>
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
              <span class="consult-banner__title-line">Оставьте заявку на</span>
              <span class="consult-banner__title-line title-accent">бесплатную консультацию</span>
            </span>
            <button
              class="button button--consult"
              type="button"
              data-modal-open="consult"
            >
              <span>Получить консультацию</span>
              <span class="button__arrow">
                <span class="icon icon--arrow" aria-hidden="true"></span>
              </span>
            </button>
          </div>

          <div class="consult-banner__media">
            <img
              class="consult-banner__photo"
              src="../assets/images/cta/doctor-glasses.webp"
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
              src="../assets/images/cta/lines.png"
              alt=""
              width="1200"
              height="200"
              loading="lazy"
              decoding="async"
            >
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

    </main>