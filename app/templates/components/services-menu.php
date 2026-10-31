<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }

(static function (): void {
    $oldServices = [
        ['Вызов нарколога на дом', 'vyzov-narkologa', 'house'],
        ['Капельница от запоя', 'kapelnitsa-ot-zapoya', 'drop'],
        ['Вывод из запоя', 'vyvod-iz-zapoya', 'aid'],
        ['Кодирование от алкоголя', 'kodirovanie-ot-alkogolya', 'shield'],
    ];
    $directions = [
        ['Лечение наркомании', 'lechenie-narkomanii'],
        ['Лечение алкоголизма', 'lechenie-alkogolizma'],
        ['Снятие ломки', 'snyatie-lomki'],
        ['Раскодирование', 'kodirovanie/raskodirovanie'],
        ['Диагностика зависимостей', 'diagnostika'],
        ['Лечение токсикомании', 'drugie-zavisimosti/toksikomaniya'],
        ['Лечение лекарственной зависимости', 'drugie-zavisimosti/lekarstvennaya'],
        ['Реабилитация', 'reabilitaciya'],
    ];
    $cities = [
        'shuya' => 'Шуя', 'kineshma' => 'Кинешма', 'kokhma' => 'Кохма',
        'furmanov' => 'Фурманов', 'privolzhsk' => 'Приволжск',
    ];
    $escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    ?>
    <ul class="nav__dropdown nav__dropdown--services" id="menu-services">
      <?php foreach ($oldServices as [$name, $slug, $icon]): ?>
        <li><a class="nav__dropdown-link" href="/uslugi/<?= $escape($slug) ?>/"><span class="icon icon--<?= $escape($icon) ?> nav__dropdown-icon" aria-hidden="true"></span><?= $escape($name) ?></a></li>
      <?php endforeach; ?>
      <li class="nav__subitem" data-dropdown>
        <button class="nav__subtoggle" type="button" aria-expanded="false" aria-controls="menu-service-directions" data-dropdown-toggle>
          <span class="nav__subtoggle-label"><span class="icon icon--aid nav__dropdown-icon" aria-hidden="true"></span>Направления лечения</span>
          <span class="icon icon--caret nav__caret" aria-hidden="true"></span>
        </button>
        <ul class="nav__subdropdown" id="menu-service-directions">
          <?php foreach ($directions as [$name, $slug]): ?>
            <li><a class="nav__dropdown-link" href="/uslugi/<?= $escape($slug) ?>/"><?= $escape($name) ?></a></li>
          <?php endforeach; ?>
        </ul>
      </li>
      <li><a class="nav__dropdown-link" href="/uslugi/">Все услуги</a></li>
      <li class="nav__regions">
        <p class="nav__regions-label">Города</p>
        <ul class="nav__regions-list">
          <?php foreach ($cities as $citySlug => $cityName): ?>
            <li class="nav__subitem" data-dropdown>
              <button class="nav__subtoggle" type="button" aria-expanded="false" aria-controls="menu-city-<?= $escape($citySlug) ?>" data-dropdown-toggle>
                <span class="nav__subtoggle-label"><span class="icon icon--pin nav__dropdown-icon" aria-hidden="true"></span><?= $escape($cityName) ?></span>
                <span class="icon icon--caret nav__caret" aria-hidden="true"></span>
              </button>
              <ul class="nav__subdropdown" id="menu-city-<?= $escape($citySlug) ?>">
                <?php foreach ($oldServices as [$name, $slug, $icon]): ?>
                  <li><a class="nav__dropdown-link" href="/uslugi/<?= $escape($slug) ?>/oblast/<?= $escape($citySlug) ?>/"><span class="icon icon--<?= $escape($icon) ?> nav__dropdown-icon" aria-hidden="true"></span><?= $escape($name) ?></a></li>
                <?php endforeach; ?>
                <?php foreach (array_slice($directions, 0, 4) as [$name, $slug]): ?>
                  <li><a class="nav__dropdown-link" href="/uslugi/<?= $escape($slug) ?>/oblast/<?= $escape($citySlug) ?>/"><?= $escape($name) ?></a></li>
                <?php endforeach; ?>
              </ul>
            </li>
          <?php endforeach; ?>
        </ul>
      </li>
    </ul>
    <?php
})();
