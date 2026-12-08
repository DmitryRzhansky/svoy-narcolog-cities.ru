<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
require_once __DIR__ . '/helpers.php';
?>
<details class="blog blog-authored">
  <summary>Статьи <?= blogEscape($authored[0]['author']['name_genitive']) ?></summary>
  <div class="blog-grid">
    <?php foreach ($authored as $article): ?>
      <?php require __DIR__ . '/card.php'; ?>
    <?php endforeach ?>
  </div>
</details>
