<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }

$landingToday = new DateTimeImmutable('now', new DateTimeZone('Europe/Moscow'));
$landingMonths = ['января', 'февраля', 'марта', 'апреля', 'мая', 'июня', 'июля', 'августа', 'сентября', 'октября', 'ноября', 'декабря'];
$landingDateText = $landingToday->format('j') . ' ' . $landingMonths[(int) $landingToday->format('n') - 1] . ' ' . $landingToday->format('Y');
$landingSources = [
    ['Федеральный закон № 323-ФЗ «Об основах охраны здоровья граждан в Российской Федерации»', 'https://www.consultant.ru/document/cons_doc_LAW_121895/', 'consultant.ru'],
    ['Рубрикатор клинических рекомендаций Минздрава России', 'https://cr.minzdrav.gov.ru/clin-rec', 'cr.minzdrav.gov.ru'],
    ['Росздравнадзор: лицензирование медицинской деятельности', 'https://roszdravnadzor.gov.ru/services/licenses', 'roszdravnadzor.gov.ru'],
    ['Министерство здравоохранения Российской Федерации', 'https://minzdrav.gov.ru/', 'minzdrav.gov.ru'],
];
$landingEscape = static fn($value): string => htmlspecialchars((string) $value, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<section class="landing-legal" aria-labelledby="landing-legal-title">
  <div class="landing-legal__layout">
    <aside class="landing-legal__disclaimer" aria-labelledby="landing-legal-title">
      <div class="landing-legal__heading"><span class="icon icon--aid landing-legal__icon" aria-hidden="true"></span><h2 id="landing-legal-title">Медицинская <span class="title-accent">информация</span></h2></div>
      <p>Информация на странице носит справочный характер и не заменяет консультацию врача. Объём помощи специалист определяет после осмотра. Имеются противопоказания, необходима консультация специалиста.</p>
      <div class="landing-legal__emergency">
        <p>При потере сознания, судорогах, нарушении дыхания или боли в груди вызывайте скорую помощь:</p>
        <div class="landing-legal__phones"><a href="tel:103" aria-label="Позвонить 103">103</a><a href="tel:112" aria-label="Позвонить 112">112</a></div>
      </div>
    </aside>
    <div class="landing-legal__sources">
      <h2>Справочные <span class="title-accent">источники</span></h2>
      <ol class="landing-legal__list">
        <?php foreach ($landingSources as $index => [$title, $url, $host]): ?>
        <li><a href="<?= $landingEscape($url) ?>" target="_blank" rel="noopener noreferrer"><span class="landing-legal__number" aria-hidden="true"><?= $index + 1 ?></span><span><strong><?= $landingEscape($title) ?></strong><small><?= $landingEscape($host) ?></small></span><span class="icon icon--arrow" aria-hidden="true"></span></a></li>
        <?php endforeach; ?>
      </ol>
    </div>
  </div>
</section>

<section class="landing-reviewer" aria-label="Сведения о материале">
  <ul class="landing-reviewer__credits">
    <li class="landing-reviewer__credit landing-reviewer__credit--doctor">
      <img class="landing-reviewer__photo" src="/assets/images/doctors/paramonov-sergey-vladimirovich.webp" alt="" width="96" height="96" loading="lazy" decoding="async">
      <div><span class="landing-reviewer__label">Главный врач клиники</span><strong class="landing-reviewer__name">Парамонов Сергей Владимирович</strong><a class="landing-reviewer__link" href="/vrachi/">Специалисты клиники</a></div>
    </li>
    <li class="landing-reviewer__credit"><span class="icon icon--clock landing-reviewer__icon" aria-hidden="true"></span><div><span class="landing-reviewer__label">Дата обновления</span><time class="landing-reviewer__value" datetime="<?= $landingEscape($landingToday->format('Y-m-d')) ?>"><?= $landingEscape($landingDateText) ?></time></div></li>
    <li class="landing-reviewer__credit"><span class="icon icon--certificate landing-reviewer__icon" aria-hidden="true"></span><div><span class="landing-reviewer__label">Проверка врачом</span><span class="landing-reviewer__value">Ожидает подтверждения</span></div></li>
  </ul>
</section>
