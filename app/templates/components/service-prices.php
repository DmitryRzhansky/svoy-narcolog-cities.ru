<?php
if (!defined('SITE_RENDERING') || empty($prices)) { return; }
$servicePriceConsultation = null;
$servicePriceCards = [];
foreach ($prices as $servicePriceItem) {
    if (!is_array($servicePriceItem)) { continue; }
    $servicePriceName = is_scalar($servicePriceItem['name'] ?? null) ? trim((string) $servicePriceItem['name']) : '';
    if ($servicePriceConsultation === null && preg_match('/консультац|при[её]м/iu', $servicePriceName) === 1) {
        $servicePriceConsultation = $servicePriceItem;
        continue;
    }
    $servicePriceCards[] = $servicePriceItem;
}
?>
<section class="home-help-pricing service-price-cards" aria-labelledby="service-prices-title" data-prices>
  <h2 class="home-help-pricing__title" id="service-prices-title"><?= $serviceHeadingMarkup($serviceContent['prices_title'] ?? 'Стоимость услуг') ?></h2>
  <?php if (!empty($serviceContent['prices_verified'])): ?><p class="home-help-pricing__verified"><i aria-hidden="true" class="icon ph ph-calendar-check"></i><span><strong>Цены актуальны и проверены на:</strong> <time datetime="<?= $serviceEscape($serviceContent['prices_verified_datetime'] ?? '') ?>"><?= $serviceEscape($serviceContent['prices_verified']) ?></time></span></p><?php endif; ?>
  <div class="home-help-pricing__layout">
    <div class="home-help-pricing__cards">
      <?php foreach ($servicePriceCards as $servicePriceItem): if (!is_array($servicePriceItem)) { continue; } $servicePriceAmount = is_scalar($servicePriceItem['price'] ?? null) ? trim((string) $servicePriceItem['price']) : ''; if ($servicePriceAmount === 'По согласованию') { $servicePriceAmount = 'Индивидуальный расчёт'; } ?>
      <article class="home-help-card">
        <div class="home-help-card__heading">
          <span data-heading-level="3" class="home-help-card__title"><?= $serviceEscape($servicePriceItem['name'] ?? '') ?></span>
          <p class="home-help-card__price"><?= $serviceEscape($servicePriceAmount) ?></p>
        </div>
        <?php if (!empty($servicePriceItem['description'])): ?>
        <dl class="home-help-card__details">
          <div><dt><i aria-hidden="true" class="home-help-card__detail-icon icon ph ph-list-checks"></i>Что важно знать</dt><dd><?= $serviceText($servicePriceItem['description']) ?></dd></div>
        </dl>
        <?php endif; ?>
        <a class="home-help-card__order" href="tel:+79881421432">Заказать <i aria-hidden="true" class="icon ph ph-arrow-right"></i></a>
      </article>
      <?php endforeach; ?>
    </div>
    <?php if (is_array($servicePriceConsultation)): ?>
    <aside class="home-help-consult" aria-labelledby="service-consult-price-title">
      <span class="home-help-consult__eyebrow"><i aria-hidden="true" class="icon ph ph-stethoscope"></i>Консультация</span>
      <span data-heading-level="3" class="home-help-consult__title" id="service-consult-price-title"><?= $serviceEscape($servicePriceConsultation['name'] ?? 'Консультация врача-нарколога') ?></span>
      <p class="home-help-consult__price"><?= $serviceEscape(($servicePriceConsultation['price'] ?? '') === 'По согласованию' ? 'Индивидуальный расчёт' : ($servicePriceConsultation['price'] ?? '')) ?></p>
      <?php if (!empty($servicePriceConsultation['description'])): ?>
      <div class="home-help-consult__copy"><p><?= $serviceText($servicePriceConsultation['description']) ?></p></div>
      <?php endif; ?>
      <img class="home-help-consult__doctor" src="/assets/images/home-help-doctor-cutout-v2.png" alt="Врач клиники" width="1024" height="1536" loading="lazy" decoding="async">
    </aside>
    <?php endif; ?>
  </div>
  <div class="home-help-pricing__footer">
    <div class="home-help-pricing__footer-bottom">
      <p class="home-help-pricing__assurance"><i aria-hidden="true" class="icon ph ph-warning-circle"></i><span><strong>Мы не навязываем лишние услуги.</strong> Врач составит индивидуальный план лечения с точным расчётом стоимости.</span></p>
      <a class="home-help-pricing__estimate" href="tel:+79881421432"><span>Рассчитать стоимость лечения</span><span class="home-help-pricing__action-icon"><i aria-hidden="true" class="icon ph ph-arrow-right"></i></span></a>
    </div>
  </div>
</section>
