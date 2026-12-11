<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
require_once __DIR__ . '/helpers.php';
?>
<section class="blog blog-related blog-related--service" aria-labelledby="related-title">
  <header class="blog-related__head">
    <p class="blog-related__eyebrow">Блог клиники</p>
    <h2 id="related-title"><?= blogEscape($blogSelections['service_title'] ?? 'Статьи по теме') ?></h2>
    <?php if (!empty($blogSelections['service_intro'])): ?>
      <p class="blog-related__lede"><?= blogEscape($blogSelections['service_intro']) ?></p>
    <?php endif ?>
  </header>
  <div class="blog-grid blog-grid--service">
    <?php foreach ($blogSelections['service'] as $article): ?>
      <?php require __DIR__ . '/card.php'; ?>
    <?php endforeach ?>
  </div>
  <a class="blog-text-link" href="/blog/">Все статьи блога</a>
</section>
