<?php
if (!defined('SITE_RENDERING')) {
    http_response_code(404);
    exit;
}

$serviceCatalogPath = dirname(__DIR__, 2) . '/data/service_catalog.json';
$serviceCatalog = is_file($serviceCatalogPath)
    ? json_decode((string) file_get_contents($serviceCatalogPath), true)
    : array();
$serviceCatalog = is_array($serviceCatalog) ? $serviceCatalog : array();
$serviceCatalogEscape = static function ($value): string {
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
?>
<?php if ($serviceCatalog): ?>
  <section class="service-catalog" aria-labelledby="service-catalog-title">
    <div class="service-catalog__intro">
      <h2 class="service-catalog__title" id="service-catalog-title">Другие направления наркологической помощи</h2>
      <p class="service-catalog__lead">Выберите услугу, чтобы посмотреть описание, этапы обращения, ответы на вопросы и доступные варианты по Иваново и области.</p>
    </div>
    <div class="service-catalog__groups">
      <?php foreach ($serviceCatalog as $groupIndex => $group): ?>
        <?php if (!is_array($group) || empty($group['services']) || !is_array($group['services'])) { continue; } ?>
        <?php $groupId = 'service-catalog-group-' . (int) $groupIndex; ?>
        <?php $groupAnchor = ($group['category'] ?? '') === 'other_dependencies' ? 'other-dependencies' : ''; ?>
        <?php
          $groupLandingUrl = is_string($group['url'] ?? null)
              ? $group['url']
              : (is_array($group['services'][0] ?? null) ? ($group['services'][0]['url'] ?? '') : '');
          $groupLandingUrlIsSafe = is_string($groupLandingUrl)
              && preg_match('/\A\/uslugi\/(?!\/)[^\s<>"\']*\z/', $groupLandingUrl) === 1;
        ?>
        <section class="service-catalog__group"<?= $groupAnchor !== '' ? ' id="' . $groupAnchor . '"' : '' ?> aria-labelledby="<?= $groupId ?>">
          <span data-heading-level="3" class="service-catalog__group-title" id="<?= $groupId ?>"><?php if ($groupLandingUrlIsSafe): ?><a href="<?= $serviceCatalogEscape($groupLandingUrl) ?>"><?= $serviceCatalogEscape($group['title'] ?? '') ?></a><?php else: ?><?= $serviceCatalogEscape($group['title'] ?? '') ?><?php endif; ?></span>
          <ul class="service-catalog__list">
            <?php foreach ($group['services'] as $service): ?>
              <?php
                $serviceUrl = is_array($service) ? ($service['url'] ?? '') : '';
                $serviceName = is_array($service) ? ($service['service_name'] ?? '') : '';
                $serviceUrlIsSafe = is_string($serviceUrl)
                    && preg_match('/\A\/(?!\/)/', $serviceUrl) === 1
                    && !preg_match('/[\s<>"\']/', $serviceUrl);
              ?>
              <?php if ($serviceUrlIsSafe && is_string($serviceName) && $serviceName !== ''): ?>
                <li class="service-catalog__item">
                  <a class="service-catalog__link" href="<?= $serviceCatalogEscape($serviceUrl) ?>">
                    <span><?= $serviceCatalogEscape($serviceName) ?></span>
                    <span class="service-catalog__arrow" aria-hidden="true"><span class="icon icon--arrow"></span></span>
                  </a>
                </li>
              <?php endif; ?>
            <?php endforeach; ?>
          </ul>
        </section>
      <?php endforeach; ?>
    </div>
  </section>
<?php endif; ?>
