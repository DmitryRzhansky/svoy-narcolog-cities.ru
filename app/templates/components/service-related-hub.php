<?php
if (!defined('SITE_RENDERING') || !$related) { return; }
$relatedTitle = (string) ($serviceContent['related_title'] ?? 'Смежные направления помощи');
$relatedIntro = (string) ($serviceContent['related_intro'] ?? 'В зависимости от ситуации врач может обсудить и другие варианты наркологической помощи.');
$relatedImageMap = [
    'drug_treatment' => 'drug',
    'decoding' => 'decoding',
    'withdrawal' => 'withdrawal',
    'alcohol_treatment' => 'alcohol',
    'diagnostics' => 'diagnostics',
    'toxicomania' => 'drug',
    'medication_dependence' => 'medication',
    'rehabilitation' => 'rehab',
    'outreach' => 'outreach',
];
$relatedIconMap = [
    'drug_treatment' => 'heart',
    'decoding' => 'certificate',
    'withdrawal' => 'drop',
    'alcohol_treatment' => 'shield',
    'diagnostics' => 'search',
    'toxicomania' => 'heart',
    'medication_dependence' => 'shield',
    'rehabilitation' => 'house',
    'outreach' => 'ambulance',
];
$relatedOutreach = !empty($isOutreach);
?>
<section class="service-related<?= $relatedOutreach ? ' service-related--outreach' : '' ?>" aria-labelledby="service-related-title">
  <header class="service-related__header">
    <div>
      <h2 class="service-page__title" id="service-related-title"><?= $serviceHeadingMarkup($relatedTitle) ?></h2>
      <p class="service-related__intro"><?= $serviceEscape($relatedIntro) ?></p>
    </div>
  </header>
  <?php if ($relatedOutreach): ?>
  <div class="service-related__layout">
    <figure class="service-related__visual">
      <img class="service-related__portrait" src="/assets/images/service-illustrations/home-visit-doctor-patient.png" alt="Врач обсуждает помощь с пациентом на дому" width="780" height="1024" loading="lazy" decoding="async">
    </figure>
    <div class="service-related__panel">
  <?php endif; ?>
  <nav aria-label="Смежные услуги клиники">
    <ul class="service-related__list">
      <?php foreach ($related as $link):
          if (!is_array($link) || !$serviceHrefIsSafe($link['url'] ?? null)
              || !$serviceBreadcrumbHrefIsSafe($link['url'] ?? null)) {
              continue;
          }
          $linkCategory = (string) ($link['category'] ?? '');
          $linkSlug = trim((string) ($link['slug'] ?? ''), '/');
          $relatedIcon = $relatedIconMap[$linkCategory] ?? 'stethoscope';
          $imageKey = preg_replace('~[^a-z0-9_-]+~', '__', $linkSlug);
          $imagePath = '/assets/images/service-illustrations/' . $imageKey . '.webp';
          if ($imageKey === '' || !is_file(dirname(__DIR__, 3) . $imagePath)) {
              $imageKey = $relatedImageMap[$linkCategory] ?? 'clinic';
              $imagePath = '/assets/images/service-illustrations/' . $imageKey . '.webp';
          }
      ?>
      <li class="service-related__item">
        <a class="service-related__card" href="<?= $serviceEscape($link['url']) ?>">
          <?php if ($relatedOutreach): ?>
          <span class="service-related__icon-box" aria-hidden="true"><span class="icon icon--<?= $serviceEscape($relatedIcon) ?>"></span></span>
          <?php elseif (is_file(dirname(__DIR__, 3) . $imagePath)): ?>
          <img class="service-related__image" src="<?= $serviceEscape($imagePath) ?>" alt="Иллюстрация: <?= $serviceEscape($link['title'] ?? 'наркологическая услуга') ?>" width="480" height="270" loading="lazy" decoding="async">
          <?php endif; ?>
          <span class="service-related__copy">
            <span class="service-related__name"><?= $serviceEscape($link['title'] ?? '') ?></span>
            <span class="service-related__description"><?= $serviceEscape($link['description'] ?? '') ?></span>
          </span>
          <span class="service-related__action" aria-hidden="true"><span class="icon icon--arrow"></span></span>
        </a>
      </li>
      <?php endforeach; ?>
    </ul>
  </nav>
  <?php if ($relatedOutreach): ?>
    </div>
  </div>
  <?php endif; ?>
</section>
