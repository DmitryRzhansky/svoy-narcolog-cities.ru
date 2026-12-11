<?php
if (!defined('SITE_RENDERING')) {
    http_response_code(404);
    exit;
}
require_once __DIR__ . '/helpers.php';
$teaserUrl = is_string($article['url'] ?? null) ? $article['url'] : '';
$cover = is_string($article['cover'] ?? null) ? $article['cover'] : '';
$coverAlt = is_string($article['cover_alt'] ?? null) ? $article['cover_alt'] : '';
?>
<article class="blog-card blog-card--service-teaser">
  <?php if ($cover !== '' && $teaserUrl !== ''): ?>
    <a class="blog-card__cover-link" href="<?= blogEscape($teaserUrl) ?>">
      <img
        class="blog-card__cover"
        src="<?= blogEscape($cover) ?>"
        alt="<?= blogEscape($coverAlt) ?>"
        width="800"
        height="450"
        loading="lazy"
        decoding="async"
      >
    </a>
  <?php endif ?>
  <div class="blog-card__body">
    <h3 class="blog-card__title">
      <a class="blog-card__link blog-card__title-link" href="<?= blogEscape($teaserUrl) ?>">
        <?= blogEscape($article['title']) ?><span aria-hidden="true" class="icon icon--paperclip"></span>
      </a>
    </h3>
    <?php if (!empty($article['description'])): ?>
      <p class="blog-card__teaser"><?= blogEscape($article['description']) ?></p>
    <?php endif ?>
    <?php if ($teaserUrl !== ''): ?>
      <a class="blog-card__read" href="<?= blogEscape($teaserUrl) ?>">Читать статью</a>
    <?php endif ?>
  </div>
</article>