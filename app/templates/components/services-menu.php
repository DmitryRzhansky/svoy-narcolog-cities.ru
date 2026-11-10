<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }

(static function (): void {
    $services = [
        ['Вызов нарколога на дом', 'vyzov-narkologa', 'house'],
        ['Капельница от алкоголя', 'kapelnitsa', 'drop'],
        ['Вывод из запоя', 'vyvod-iz-zapoya', 'aid'],
        ['Кодирование от алкоголя', 'kodirovanie-ot-alkogolya', 'shield'],
        ['Лечение наркомании', 'lechenie-narkomanii', 'heart'],
        ['Лечение алкоголизма', 'lechenie-alkogolizma', 'stethoscope'],
        ['Снятие ломки', 'snyatie-lomki', 'aid'],
        ['Раскодирование', 'kodirovanie/raskodirovanie', 'shield'],
        ['Лечение химических зависимостей', 'other-dependencies', 'hospital'],
        ['Реабилитация', 'reabilitaciya', 'target'],
    ];
    $cities = [
        'shuya' => 'Шуя',
        'kineshma' => 'Кинешма',
        'kokhma' => 'Кохма',
        'furmanov' => 'Фурманов',
        'privolzhsk' => 'Приволжск',
    ];
    $escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    ?>
    <ul class="nav__dropdown nav__dropdown--services" id="menu-services" data-services-mega-menu>
      <li class="nav__mega">
        <div class="nav__mega-layout">
          <section class="nav__mega-section nav__mega-services" aria-labelledby="menu-ivanovo-title">
            <span class="nav__mega-title" id="menu-ivanovo-title">Иваново</span>
            <ul class="nav__mega-service-list">
              <?php foreach ($services as [$name, $slug, $icon]): ?>
                <li>
                  <?php $href = $slug === 'other-dependencies' ? '/uslugi/drugie-zavisimosti/' : '/uslugi/' . $slug . '/'; ?>
                  <a class="nav__dropdown-link" href="<?= $escape($href) ?>">
                    <span class="icon icon--<?= $escape($icon) ?> nav__dropdown-icon" aria-hidden="true"></span>
                    <?= $escape($name) ?>
                  </a>
                </li>
              <?php endforeach; ?>
            </ul>
          </section>

          <section class="nav__mega-section nav__mega-locations" aria-labelledby="menu-cities-title">
            <span class="nav__mega-title" id="menu-cities-title">Города области</span>
            <div class="nav__city-selector" role="group" aria-label="Выберите город">
              <?php foreach ($cities as $citySlug => $cityName): ?>
                <button
                  class="nav__city-button"
                  type="button"
                  aria-expanded="false"
                  aria-controls="menu-city-services-<?= $escape($citySlug) ?>"
                  data-mega-city-toggle
                >
                  <span class="nav__city-label">
                    <span class="icon icon--pin nav__city-icon" aria-hidden="true"></span>
                    <span class="nav__city-name"><?= $escape($cityName) ?></span>
                  </span>
                  <span class="icon icon--caret nav__city-caret" aria-hidden="true"></span>
                </button>
              <?php endforeach; ?>
            </div>

            <p class="nav__city-hint" data-mega-city-hint>Выберите город, чтобы увидеть услуги.</p>
            <?php foreach ($cities as $citySlug => $cityName): ?>
              <div
                class="nav__city-services"
                id="menu-city-services-<?= $escape($citySlug) ?>"
                role="region"
                aria-label="Услуги в городе <?= $escape($cityName) ?>"
                data-mega-city-panel
                hidden
              >
                <ul class="nav__city-service-list">
                  <?php foreach ($services as [$name, $slug, $icon]): ?>
                    <li>
                      <?php $href = $slug === 'other-dependencies'
                          ? '/uslugi/drugie-zavisimosti/oblast/' . $citySlug . '/'
                          : ($slug === 'kapelnitsa'
                              ? '/uslugi/kapelnitsa/oblast/' . $citySlug . '/'
                              : '/uslugi/' . $slug . '/oblast/' . $citySlug . '/'); ?>
                      <a class="nav__dropdown-link" href="<?= $escape($href) ?>">
                        <span class="icon icon--<?= $escape($icon) ?> nav__dropdown-icon" aria-hidden="true"></span>
                        <?= $escape($name) ?>
                      </a>
                    </li>
                  <?php endforeach; ?>
                </ul>
              </div>
            <?php endforeach; ?>
          </section>
        </div>
      </li>
    </ul>
    <?php
})();
