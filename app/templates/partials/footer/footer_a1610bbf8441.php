<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?><footer class="footer" data-footer>
      <div class="footer__inner">
        <div class="footer__grid">
          <div class="footer__brand">
            <a class="footer__logo" href="/" aria-label="Свой нарколог">
              <img
                class="footer__mark"
                src="../../../../assets/images/logo-mark.webp"
                alt=""
                width="71"
                height="92"
              >
              <span class="footer__logo-text">Свой нарколог</span>
            </a>
            <p class="footer__text">
              Вызов врача на дом и медицинская помощь в клинике — круглосуточно.
            </p>
            <ul class="footer__social">
              <li>
                <a
                  class="footer__social-link"
                  href="https://t.me/rehab_pro"
                  target="_blank"
                  rel="noopener noreferrer"
                  aria-label="Telegram"
                >
                  <img src="../../../../assets/icons/telegram.svg" alt="" width="24" height="24">
                </a>
              </li>
              <li>
                <a
                  class="footer__social-link"
                  href="https://wa.me/79854014382"
                  target="_blank"
                  rel="noopener noreferrer"
                  aria-label="WhatsApp"
                >
                  <img src="../../../../assets/icons/whatsapp.svg" alt="" width="24" height="24">
                </a>
              </li>
            </ul>
          </div>

          <?php require __DIR__ . '/../../components/services-footer.php'; ?>

          <nav class="footer__nav" aria-label="О клинике">
            <span class="footer__col-title">О клинике</span>
            <ul class="footer__list">
              <li>
                <a class="footer__link" href="/vrachi/">Врачи</a>
              </li>
              <li>
                <a class="footer__link" href="/blog/"<?= ($currentRoute ?? '') === '/blog/' ? ' aria-current="page"' : '' ?>>Блог</a>
              </li>
              <li>
                <a class="footer__link" href="/litsenziya/">Лицензия</a>
              </li>
              <li>
                <a class="footer__link" href="/fotogalereya/">Фотогалерея</a>
              </li>
              <li>
                <a class="footer__link" href="/o-nas/">О нас</a>
              </li>
            </ul>
          </nav>

          <div class="footer__contacts">
            <span class="footer__col-title">Контакты</span>
            <ul class="footer__contacts-list">
              <li class="footer__contact">
                <span class="footer__contact-label">Адрес «Свой нарколог»</span>
                <span class="footer__contact-value">Иваново, ул. Жиделёва, 21, лит. А</span>
              </li>
              <li class="footer__contact">
                <span class="footer__contact-label">Телефон</span>
                <span class="footer__contact-value">
                  <a href="tel:+79881421432">+7 (988) 142-14-32</a>
                </span>
              </li>
              <li class="footer__contact">
                <span class="footer__contact-label">E-mail</span>
                <span class="footer__contact-value">
                  <a href="mailto:info@svoy-narcolog.ru">info@svoy-narcolog.ru</a>
                </span>
              </li>
              <li class="footer__contact">
                <span class="footer__contact-label">Лицензия</span>
                <span class="footer__contact-value">
                  <a href="/litsenziya/">Л041-01132-76/01205418</a>
                </span>
              </li>
              <li class="footer__contact">
                <span class="footer__contact-label">ИНН</span>
                <span class="footer__contact-value">3700038157</span>
              </li>
              <li class="footer__contact">
                <span class="footer__contact-label">ОГРН</span>
                <span class="footer__contact-value">1263700002169</span>
              </li>
              <li class="footer__contact">
                <span class="footer__contact-label">КПП</span>
                <span class="footer__contact-value">370001001</span>
              </li>
              <li class="footer__contact">
                <span class="footer__contact-label">Директор</span>
                <span class="footer__contact-value">Парамонов Сергей Владимирович</span>
              </li>
            </ul>
          </div>
        </div>

        <div class="footer__bottom">
          <p class="footer__copy">© 2026 ООО «СВОЙ НАРКОЛОГ»</p>
          <ul class="footer__legal">
            <li>
              <a class="footer__legal-link" href="/politika-konfidencialnosti/">Политика конфиденциальности</a>
            </li>
            <li>
              <a class="footer__legal-link" href="/soglasie-na-obrabotku-personalnyh-dannyh/">Согласие на обработку персональных данных</a>
            </li>
          </ul>
        </div>
      </div>
    </footer>