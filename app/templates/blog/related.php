<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
require_once __DIR__ . '/helpers.php';
?>
<section class="blog blog-related" aria-labelledby="related-title">
  <h2 id="related-title">Статьи по теме</h2>
  <div class="blog-grid">
    <?php foreach ($blogSelections['service'] as $article): ?>
      <?php require __DIR__ . '/card.php'; ?>
    <?php endforeach ?>
  </div>
  <a class="blog-text-link" href="/blog/">Все статьи блога</a>
</section>
