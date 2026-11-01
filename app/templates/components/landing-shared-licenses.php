<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?>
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
                  data-lightbox-src="/assets/images/licenses/license-page-1.webp"
                  data-lightbox-alt="Выписка из реестра лицензий, страница 1"
                  data-lightbox-caption="Выписка из реестра лицензий"
                  aria-label="Открыть выписку из реестра лицензий"
                >
                  <img
                    class="license-doc__image"
                    src="/assets/images/licenses/license-page-1-thumb.webp"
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
                  data-lightbox-src="/assets/images/licenses/license-page-2.webp"
                  data-lightbox-alt="Выписка из реестра лицензий, страница 2"
                  data-lightbox-caption="Вторая страница выписки из реестра лицензий"
                  aria-label="Открыть вторую страницу выписки из реестра лицензий"
                >
                  <img
                    class="license-doc__image"
                    src="/assets/images/licenses/license-page-2-thumb.webp"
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
                  Окончание срока действия лицензии — бессрочно.<br>
                </p>
                <a class="licenses__legal-link" href="/litsenziya/">
                  <span>Реквизиты и разрешительные документы</span>
                  <span class="licenses__legal-link-icon" aria-hidden="true">
                    <span class="icon icon--paperclip"></span>
                  </span>
                </a>
              </div>
              <img
                class="licenses__seal"
                src="/assets/images/licenses/license-seal.webp"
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
