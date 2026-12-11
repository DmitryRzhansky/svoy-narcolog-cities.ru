<?php
if (!defined('SITE_RENDERING')) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/helpers.php';
$blogServiceSections = is_array($blogServiceSections ?? null) ? $blogServiceSections : [];
if (!$blogServiceSections) {
    return;
}
foreach ($blogServiceSections as $sectionIndex => $section):
    if (!is_array($section)) {
        continue;
    }
    $articles = is_array($section['articles'] ?? null) ? $section['articles'] : [];
    if (!$articles) {
        continue;
    }
    $title = is_scalar($section['title'] ?? null) ? trim((string) $section['title']) : '';
    if ($title === '') {
        continue;
    }
    $sectionId = 'service-blog-section-' . ($sectionIndex + 1);
    ?>
<section class="blog blog-related blog-related--service" aria-labelledby="<?= blogEscape($sectionId) ?>">
  <header class="blog-related__head">
    <h2 class="service-page__title" id="<?= blogEscape($sectionId) ?>"><?= blogServiceLandingHeading($title) ?></h2>
    <?php if (is_scalar($section['intro'] ?? null) && trim((string) $section['intro']) !== ''): ?>
      <p class="blog-related__lede"><?= blogEscape(trim((string) $section['intro'])) ?></p>
    <?php endif ?>
  </header>
  <div class="blog-grid blog-grid--service blog-grid--service-teaser">
    <?php foreach ($articles as $article): ?>
      <?php if (!is_array($article)) {
          continue;
      } require __DIR__ . '/card-service-teaser.php'; ?>
    <?php endforeach ?>
  </div>
</section>
<?php endforeach;