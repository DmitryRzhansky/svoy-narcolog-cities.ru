<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
require_once __DIR__ . '/helpers.php';
$currentPage = (int) $blog['page'];
?>
<main id="content" class="blog">
  <nav class="blog-crumbs" aria-label="Хлебные крошки">
    <a href="/">Главная</a>
    <?php if ($currentPage > 1): ?><a href="/blog/">Блог</a><?php endif ?>
    <span aria-current="page"><?= $currentPage > 1 ? 'Страница ' . $currentPage : 'Блог' ?></span>
  </nav>
  <header class="blog-banner">
    <img src="<?= blogEscape(BlogCatalog::BANNER) ?>" alt="" width="1600" height="900" fetchpriority="high" decoding="async">
    <h1><?= blogEscape($blog['heading']) ?></h1>
    <p><?= blogEscape($blog['intro']) ?></p>
  </header>
  <div class="blog-grid">
    <?php foreach ($blog['articles'] as $article): ?>
      <?php require __DIR__ . '/card.php'; ?>
    <?php endforeach ?>
  </div>
  <?php if ($blog['pages'] > 1): ?>
    <nav class="blog-pages" aria-label="Страницы блога">
      <?php if ($currentPage > 1): ?><a rel="prev" href="<?= BlogCatalog::archive($currentPage - 1) ?>">Назад</a><?php endif ?>
      <?php for ($n = 1; $n <= $blog['pages']; $n++): ?>
        <?php if ($n === $currentPage): ?>
          <span aria-current="page"><?= $n ?></span>
        <?php else: ?>
          <a href="<?= BlogCatalog::archive($n) ?>" aria-label="Страница <?= $n ?>"><?= $n ?></a>
        <?php endif ?>
      <?php endfor ?>
      <?php if ($currentPage < $blog['pages']): ?><a rel="next" href="<?= BlogCatalog::archive($currentPage + 1) ?>">Далее</a><?php endif ?>
    </nav>
  <?php endif ?>
</main>
