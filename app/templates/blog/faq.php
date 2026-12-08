<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
if (empty($article['faq'])) return;
?>
<section class="blog-faq">
  <h2 id="blog-faq"><?= blogEscape($article['faq_title']) ?></h2>
  <?php foreach ($article['faq'] as $index => $item): ?>
    <details class="faq-item" id="faq-<?= $index + 1 ?>">
      <summary class="faq-item__toggle"><?= blogEscape($item['question']) ?></summary>
      <div class="faq-item__content">
        <?php if ($doctor = $article['author'] ?? null): ?>
          <div class="faq-doctor" data-no-gallery><?= blogDoctor($doctor, false) ?></div>
        <?php endif ?>
        <?= $item['answer'] ?>
      </div>
    </details>
  <?php endforeach ?>
</section>
