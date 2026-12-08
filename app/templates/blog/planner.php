<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
require_once __DIR__ . '/helpers.php';
$article = $blog['article'];
?>
<main id="content" class="blog">
  <div class="blog-reading blog-planner">
    <div>
      <nav class="blog-crumbs" aria-label="Хлебные крошки">
        <a href="/">Главная</a>
        <a href="/blog/">Блог</a>
        <a href="<?= blogEscape($article['url']) ?>"><?= blogEscape($article['title']) ?></a>
        <span aria-current="page">Памятка</span>
      </nav>
      <div class="article-prose">
        <h1><?= blogEscape($blog['heading']) ?></h1>
        <p>
          <a class="blog-text-link" href="<?= blogEscape($article['url']) ?>" target="_blank" rel="noopener noreferrer">Открыть статью в новой вкладке</a>
        </p>
        <?= $blog['body'] ?>
        <p>Перед уходом сохраните нужные записи. <a href="<?= blogEscape($article['url']) ?>">Вернуться к статье</a></p>
      </div>
    </div>
  </div>
</main>
