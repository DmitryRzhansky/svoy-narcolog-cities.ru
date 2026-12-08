<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?><header class="header header--scrolled" data-header data-header-scrolled>
      <div class="header__bar">
        <a class="header__logo" href="/" aria-label="Свой нарколог">
          <img
            class="header__mark"
            src="/assets/images/logo-mark.webp"
            alt=""
            width="71"
            height="92"
          >
          <span class="header__logo-text">Свой нарколог</span>
        </a>

        <div class="header__panel" id="header-menu" data-menu>
          <nav class="nav" aria-label="Основная навигация">
            <ul class="nav__list">
              <li class="nav__item" data-dropdown>
                <button
                  class="nav__toggle"
                  type="button"
                  aria-expanded="false"
                  aria-controls="menu-clinic"
                  data-dropdown-toggle
                >
                  О клинике
                  <span class="icon icon--caret nav__caret" aria-hidden="true"></span>
                </button>
                <ul class="nav__dropdown" id="menu-clinic">
                  <li>
                    <a class="nav__dropdown-link" href="/vrachi/">
                      <span class="icon icon--user nav__dropdown-icon" aria-hidden="true"></span>
                      Врачи
                    </a>
                  </li>
                  <li>
                    <a class="nav__dropdown-link" href="/litsenziya/">
                      <span class="icon icon--certificate nav__dropdown-icon" aria-hidden="true"></span>
                      Лицензия
                    </a>
                  </li>
                  <li>
                    <a class="nav__dropdown-link" href="/fotogalereya/">
                      <span class="icon icon--images nav__dropdown-icon" aria-hidden="true"></span>
                      Фотогалерея
                    </a>
                  </li>
                  <li>
                    <a class="nav__dropdown-link" href="/o-nas/">
                      <span class="icon icon--info nav__dropdown-icon" aria-hidden="true"></span>
                      О нас
                    </a>
                  </li>
                </ul>
              </li>
              <li class="nav__item" data-dropdown>
                <button
                  class="nav__toggle"
                  type="button"
                  aria-expanded="false"
                  aria-controls="menu-services"
                  data-dropdown-toggle
                >
                  Услуги
                  <span class="icon icon--caret nav__caret" aria-hidden="true"></span>
                </button>
                <?php require __DIR__ . '/../../components/services-menu.php'; ?>
              </li>
              <li class="nav__item">
                <a class="nav__link" href="/aktsii/">Акции</a>
              </li>
              <li class="nav__item">
                <a class="nav__link" href="/faq/"<?= isset($blogJsonLd) ? '' : ' aria-current="page"' ?>>FAQ</a>
              </li>
              <li class="nav__item">
                <a class="nav__link" href="/blog/"<?= ($currentRoute ?? '') === '/blog/' ? ' aria-current="page"' : '' ?>>Блог</a>
              </li>
              <li class="nav__item">
                <a class="nav__link" href="/kontakty/">Контакты</a>
              </li>
              <li class="nav__item">
                <a class="nav__link" href="/prays-list/">Прайс-лист</a>
              </li>
            </ul>
          </nav>

          <div class="header__tools">
            <div class="header__phones">
              <a class="header__phone" href="tel:+79881421432">+7 (988) 142-14-32</a>
            </div>
            <ul class="header__social">
              <li>
                <a class="header__social-link header__social-link--brand" href="https://t.me/rehab_pro" target="_blank" rel="noopener noreferrer" aria-label="Telegram">
                  <img src="/assets/icons/telegram.svg" alt="" width="24" height="24">
                </a>
              </li>
              <li>
                <a class="header__social-link header__social-link--brand" href="https://wa.me/79854014382" target="_blank" rel="noopener noreferrer" aria-label="WhatsApp">
                  <img src="/assets/icons/whatsapp.svg" alt="" width="24" height="24">
                </a>
              </li>
            </ul>
            <a class="button button--hero button--shine header__cta" href="tel:+79881421432">
              <span>Получить консультацию</span>
              <span class="button__arrow">
                <span class="icon icon--arrow" aria-hidden="true"></span>
              </span>
            </a>
          </div>
        </div>

        <a class="header__quick" href="tel:+79881421432">
          <span class="header__quick-brand">Свой нарколог</span>
          <span class="header__quick-phone">
            <span class="icon icon--phone" aria-hidden="true"></span>
            +7 (988) 142-14-32
          </span>
        </a>
        <button
          class="header__burger"
          type="button"
          aria-expanded="false"
          aria-controls="header-menu"
          aria-label="Открыть меню"
          data-menu-toggle
        >
          <span class="icon icon--list" aria-hidden="true"></span>
          <span class="icon icon--close" aria-hidden="true"></span>
        </button>
      </div>
    </header>