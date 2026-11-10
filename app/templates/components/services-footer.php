<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }

(static function (): void {
    $links = [
        ['/uslugi/vyzov-narkologa/', 'Вызов нарколога на дом'],
        ['/uslugi/kapelnitsa/', 'Капельница от алкоголя'],
        ['/uslugi/vyvod-iz-zapoya/', 'Вывод из запоя'],
        ['/uslugi/kodirovanie-ot-alkogolya/', 'Кодирование от алкоголя'],
        ['/uslugi/lechenie-narkomanii/', 'Лечение наркомании'],
        ['/uslugi/lechenie-alkogolizma/', 'Лечение алкоголизма'],
        ['/uslugi/snyatie-lomki/', 'Снятие ломки'],
        ['/uslugi/kodirovanie/raskodirovanie/', 'Раскодирование'],
        ['/uslugi/drugie-zavisimosti/', 'Лечение химических зависимостей'],
        ['/uslugi/', 'Все услуги'],
    ];
    $escape = static fn(string $value): string => htmlspecialchars($value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
    ?>
    <nav class="footer__nav" aria-label="Услуги">
      <a class="footer__col-title" href="/uslugi/">Услуги</a>
      <ul class="footer__list">
        <?php foreach ($links as [$href, $name]): ?>
          <li><a class="footer__link" href="<?= $escape($href) ?>"><?= $escape($name) ?></a></li>
        <?php endforeach; ?>
      </ul>
    </nav>
    <?php
})();
