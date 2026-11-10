<?php
if (!defined('SITE_RENDERING')) {
    http_response_code(404);
    exit;
}

$serviceClustersPath = dirname(__DIR__, 2) . '/data/service_clusters.json';
$serviceClusters = is_file($serviceClustersPath)
    ? json_decode((string) file_get_contents($serviceClustersPath), true)
    : array();
$serviceClusters = is_array($serviceClusters) ? $serviceClusters : array();
$serviceClustersEscape = static function ($value): string {
    return htmlspecialchars(is_scalar($value) ? (string) $value : '', ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
};
$serviceClustersTitle = is_scalar($serviceClustersTitle ?? null)
    ? trim((string) $serviceClustersTitle)
    : 'Другие направления помощи';
$serviceClustersTitleMarkup = is_string($serviceClustersTitleMarkup ?? null)
    ? $serviceClustersTitleMarkup
    : $serviceClustersEscape($serviceClustersTitle);
$serviceClustersShowTitle = isset($serviceClustersShowTitle) ? (bool) $serviceClustersShowTitle : true;
$serviceClustersSectionId = is_string($serviceClustersSectionId ?? null)
    && preg_match('/\A[a-z][a-z0-9_-]*\z/', $serviceClustersSectionId) === 1
    ? $serviceClustersSectionId
    : '';
?>
<?php if ($serviceClusters): ?>
  <section class="services services--clusters"<?= $serviceClustersSectionId !== '' ? ' id="' . $serviceClustersEscape($serviceClustersSectionId) . '"' : '' ?> <?= $serviceClustersShowTitle ? 'aria-labelledby="service-clusters-title"' : 'aria-label="Каталог услуг"' ?>>
    <?php if ($serviceClustersShowTitle): ?><h2 class="services__title" id="service-clusters-title"><?= $serviceClustersTitleMarkup ?></h2><?php endif; ?>
    <ul class="services__list">
      <?php foreach ($serviceClusters as $clusterIndex => $cluster): ?>
        <?php
          if (!is_array($cluster)) { continue; }
          $clusterTitle = is_scalar($cluster['title'] ?? null) ? trim((string) $cluster['title']) : '';
          $clusterDescription = is_scalar($cluster['description'] ?? null) ? trim((string) $cluster['description']) : '';
          $clusterUrl = $cluster['url'] ?? '';
          $clusterImage = $cluster['image'] ?? '';
          $clusterUrlIsSafe = is_string($clusterUrl)
              && preg_match('~\A/uslugi/(?!/)[^\s<>"\']*/?\z~u', $clusterUrl) === 1;
          $clusterImageIsSafe = is_string($clusterImage)
              && preg_match('~\A/assets/images/[a-z0-9_/-]+\.(?:webp|png)\z~i', $clusterImage) === 1
              && is_file(dirname(__DIR__, 3) . $clusterImage);
          if ($clusterTitle === '' || !$clusterUrlIsSafe || !$clusterImageIsSafe) { continue; }
        ?>
        <li>
          <article class="service-card">
            <a class="service-card__link" href="<?= $serviceClustersEscape($clusterUrl) ?>">
              <span class="service-card__media">
                <img
                  class="service-card__image"
                  src="<?= $serviceClustersEscape($clusterImage) ?>"
                  alt=""
                  width="1280"
                  height="720"
                  loading="lazy"
                  decoding="async"
                >
                <span class="service-card__shade"></span>
              </span>
              <span class="service-card__dots" aria-hidden="true">
                <?php for ($dotIndex = 0; $dotIndex < count($serviceClusters); $dotIndex++): ?>
                  <span class="service-card__dot<?= $dotIndex === (int) $clusterIndex ? ' service-card__dot--active' : '' ?>"></span>
                <?php endfor; ?>
              </span>
              <span class="service-card__corner" aria-hidden="true">
                <span class="icon icon--arrow-up"></span>
              </span>
              <span class="service-card__body">
                <span class="service-card__title"><?= $serviceClustersEscape($clusterTitle) ?></span>
                <span class="service-card__text"><?= $serviceClustersEscape($clusterDescription) ?></span>
                <span class="service-card__cta">Перейти</span>
              </span>
            </a>
          </article>
        </li>
      <?php endforeach; ?>
    </ul>
  </section>
<?php endif; ?>
