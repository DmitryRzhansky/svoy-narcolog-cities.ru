<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
require_once __DIR__ . '/helpers.php';
$article = $blog['article'];
$body = blogRenderQuotes($blog['body'], $article);
?>
<main id="content" class="blog">
  <nav class="blog-crumbs" aria-label="Хлебные крошки">
    <a href="/">Главная</a><a href="/blog/">Блог</a><span aria-current="page"><?= blogEscape($article['title']) ?></span>
  </nav>
  <article>
    <header>
      <?php if ($article['status'] === 'placeholder'): ?><span class="blog-badge">Материал готовится</span><?php endif ?>
      <h1><?= blogEscape($article['title']) ?></h1>
      <?php
        $coverStyle = '';
        if (!empty($article['cover_object_position']) && is_string($article['cover_object_position'])) {
            $coverStyle = ' style="object-position:' . blogEscape($article['cover_object_position']) . '"';
        }
      ?>
      <img class="blog-cover" src="<?= blogEscape($article['cover']) ?>" alt="<?= blogEscape($article['cover_alt'] ?? '') ?>" width="<?= (int) ($article['cover_width'] ?? 1600) ?>" height="<?= (int) ($article['cover_height'] ?? 900) ?>" fetchpriority="high" decoding="async"<?= $coverStyle ?>>
      <?php require __DIR__ . '/credits.php'; ?>
    </header>
    <?php if (!empty($article['summary']) && empty($article['summary_hide'])): ?>
      <section class="blog-summary">
        <h2 id="blog-summary">Краткая выжимка статьи</h2>
        <?php if (!empty($article['summary_lead'])): ?><p><?= $article['summary_lead'] ?></p><?php endif ?>
        <ul>
          <?php foreach ($article['summary'] as $i => $point): ?>
            <li>
              <?= blogIcon($article['summary_icons'][$i] ?? 'check-circle') ?>
              <span><?= $point ?></span>
            </li>
          <?php endforeach ?>
        </ul>
      </section>
    <?php endif ?>
    <div class="blog-reading">
      <?php if ($blog['toc']): ?>
        <aside class="blog-toc">
          <details>
            <summary>Содержание</summary>
            <nav aria-label="Содержание статьи">
              <?php foreach ($blog['toc'] as $item): ?>
                <a class="blog-toc__level-<?= (int) $item['level'] ?>" href="#<?= blogEscape($item['id']) ?>"><span><?= blogEscape($item['number']) ?></span><?= blogEscape($item['title']) ?></a>
              <?php endforeach ?>
            </nav>
          </details>
        </aside>
      <?php endif ?>
      <div class="article-prose">
        <?= $body ?>
        <?php require __DIR__ . '/faq.php'; ?>
      </div>
    </div>
    <?php require __DIR__ . '/sources.php'; ?>
  </article>
  <?php require __DIR__ . '/../components/landing-shared-consult.php'; ?>
  <?php require __DIR__ . '/gallery.php'; ?>
  <script type="application/json" id="blog-glossary"><?= json_encode($blog['glossary'], JSON_HEX_TAG | JSON_UNESCAPED_UNICODE) ?></script>
</main>
