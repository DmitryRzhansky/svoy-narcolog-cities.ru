<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?><main id="content">
      <section class="licenses licenses--page" aria-labelledby="licenses-title">
        <nav class="licenses__breadcrumbs" aria-label="Хлебные крошки">
          <ol class="licenses__breadcrumbs-list">
            <li class="licenses__breadcrumbs-item">
              <a class="licenses__breadcrumbs-link" href="/">Главная</a>
            </li>
            <li class="licenses__breadcrumbs-item">
              <span class="licenses__breadcrumbs-current">Лицензия</span>
            </li>
          </ol>
        </nav>

        <div class="licenses__layout">
          <div class="licenses__intro">
            <h1 class="licenses__title" id="licenses-title">
              <span class="title-accent">Лицензии</span> и
              разрешительная документация
            </h1>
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
                  data-lightbox-src="../assets/images/licenses/license-page-1.webp"
                  data-lightbox-alt="Выписка из реестра лицензий, страница 1"
                  data-lightbox-caption="Выписка из реестра лицензий"
                  aria-label="Открыть выписку из реестра лицензий"
                >
                  <img
                    class="license-doc__image"
                    src="../assets/images/licenses/license-page-1-thumb.webp"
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
                  data-lightbox-src="../assets/images/licenses/license-page-2.webp"
                  data-lightbox-alt="Выписка из реестра лицензий, страница 2"
                  data-lightbox-caption="Вторая страница выписки из реестра лицензий"
                  aria-label="Открыть вторую страницу выписки из реестра лицензий"
                >
                  <img
                    class="license-doc__image"
                    src="../assets/images/licenses/license-page-2-thumb.webp"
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
                src="../assets/images/licenses/license-seal.webp"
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

      <section class="guidelines guidelines--page" aria-labelledby="guidelines-title">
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