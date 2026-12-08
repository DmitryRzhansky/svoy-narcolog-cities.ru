<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
require_once __DIR__ . '/helpers.php';
?>
<article class="blog-card">
  <div class="blog-card__inner">
    <img class="blog-card__cover" src="<?= blogEscape($article['cover']) ?>" alt="<?= blogEscape($article['cover_alt'] ?? '') ?>" width="800" height="450" loading="lazy" decoding="async">
    <div class="blog-card__body">
      <?php if ($article['status'] === 'placeholder'): ?><span class="blog-badge">Материал готовится</span><?php endif ?>
      <span class="blog-card__title"><a class="blog-card__link" href="<?= blogEscape($article['url']) ?>"><?= blogEscape($article['title']) ?></a></span>
      <p><?= blogEscape($article['description']) ?></p>
      <div class="blog-card__footer">
        <?php if (!empty($article['published_at'])): ?>
          <span class="blog-card__date"><?= blogIcon('calendar-blank') ?> Дата публикации <time datetime="<?= blogEscape($article['published_at']) ?>"><?= blogDate($article['published_at']) ?></time></span>
        <?php endif ?>
        <?php if ($doctor = $article['author'] ?? $article['specialist'] ?? null): ?>
          <a class="blog-person" href="<?= blogEscape($doctor['url']) ?>">
            <?php if (!empty($doctor['photo'])): ?><img src="<?= blogEscape($doctor['photo']) ?>" alt="" width="52" height="52" loading="lazy" decoding="async"><?php endif ?>
            <span><strong class="blog-text-link"><?= blogEscape($doctor['name']) ?></strong><small><?= blogEscape($doctor['role']) ?></small></span>
          </a>
        <?php endif ?>
      </div>
    </div>
  </div>
</article>
