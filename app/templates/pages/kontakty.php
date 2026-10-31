<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?><main id="content">
      <section class="contacts" aria-labelledby="contacts-title">
        <nav class="contacts__breadcrumbs" aria-label="Хлебные крошки">
          <ol class="contacts__breadcrumbs-list">
            <li class="contacts__breadcrumbs-item">
              <a class="contacts__breadcrumbs-link" href="/">Главная</a>
            </li>
            <li class="contacts__breadcrumbs-item">
              <span class="contacts__breadcrumbs-current">Контакты</span>
            </li>
          </ol>
        </nav>

        <h1 class="contacts__title" id="contacts-title">
          <span class="title-accent">Контакты</span>
        </h1>

        <div class="contacts__layout">
          <div class="contacts__info">
            <ul class="contacts__list">
              <li class="contacts__item">
                <span class="icon icon--pin contacts__icon" aria-hidden="true"></span>
                <p class="contacts__label">Адрес</p>
                <p class="contacts__value">Иваново, ул. Жиделёва, 21, лит.&nbsp;А</p>
              </li>
              <li class="contacts__item">
                <span class="icon icon--phone contacts__icon" aria-hidden="true"></span>
                <p class="contacts__label">Телефон</p>
                <p class="contacts__value">
                  <a href="tel:+79936021432">+7 (993) 602-14-32</a>
                </p>
              </li>
              <li class="contacts__item">
                <span class="icon icon--mail contacts__icon" aria-hidden="true"></span>
                <p class="contacts__label">E-mail</p>
                <p class="contacts__value">
                  <a href="mailto:info@svoy-narcolog.ru">info@svoy-narcolog.ru</a>
                </p>
              </li>
              <li class="contacts__item">
                <span class="icon icon--clock-countdown contacts__icon" aria-hidden="true"></span>
                <p class="contacts__label">Режим работы</p>
                <p class="contacts__value">Круглосуточно, без выходных</p>
              </li>
              <li class="contacts__item">
                <span class="icon icon--certificate contacts__icon" aria-hidden="true"></span>
                <p class="contacts__label">Лицензия</p>
                <p class="contacts__value">
                  <a href="/litsenziya/">Л041-01132-76/01205418</a>
                </p>
              </li>
              <li class="contacts__item">
                <span class="icon icon--chat-circle contacts__icon" aria-hidden="true"></span>
                <p class="contacts__label">Мессенджеры</p>
                <ul class="contacts__social">
                  <li>
                    <a
                      class="contacts__social-link"
                      href="https://t.me/rehab_pro"
                      target="_blank"
                      rel="noopener noreferrer"
                      aria-label="Telegram"
                    >
                      <img src="../assets/icons/telegram.svg" alt="" width="24" height="24">
                    </a>
                  </li>
                  <li>
                    <a
                      class="contacts__social-link"
                      href="https://wa.me/79854014382"
                      target="_blank"
                      rel="noopener noreferrer"
                      aria-label="WhatsApp"
                    >
                      <img src="../assets/icons/whatsapp.svg" alt="" width="24" height="24">
                    </a>
                  </li>
                </ul>
              </li>
            </ul>

            <div class="contacts__actions">
              <a class="button button--consult" href="tel:+79936021432">
                <span>Позвонить</span>
                <span class="button__arrow">
                  <span class="icon icon--arrow" aria-hidden="true"></span>
                </span>
              </a>
              <button
                class="button button--consult"
                type="button"
                data-modal-open="consult"
              >
                <span>Оставить заявку</span>
                <span class="button__arrow">
                  <span class="icon icon--arrow" aria-hidden="true"></span>
                </span>
              </button>
            </div>
          </div>

          <div class="contacts__map">
            <iframe
              class="contacts__frame"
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