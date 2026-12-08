<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
$esc = static fn(string $text): string => htmlspecialchars($text, ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8');
?>
<main id="content" class="specialist">
  <nav aria-label="Хлебные крошки" class="specialist-path">
    <?php foreach ($crumbs as $label => $path): ?>
      <?php if ($path === $currentRoute): ?><span aria-current="page"><?= $esc($label) ?></span>
      <?php else: ?><a href="<?= $esc($path) ?>"><?= $esc($label) ?></a><span aria-hidden="true">/</span><?php endif ?>
    <?php endforeach ?>
  </nav>
  <article>
    <header class="specialist-hero">
      <img src="<?= $esc($doctor['photo']) ?>" alt="<?= $esc($doctor['name']) ?>" width="<?= $width ?>" height="<?= $height ?>" fetchpriority="high">
      <div>
        <p class="specialist-role"><?= $esc($doctor['role']) ?></p>
        <h1><?= $esc($doctor['name']) ?></h1>
        <p class="specialist-tenure"><?= $esc($doctor['experience']) ?></p>
        <?php if ($doctor['bio']): ?><p><?= $esc($doctor['bio']) ?></p><?php endif ?>
        <div class="specialist-actions">
          <button type="button" data-modal-open="consult">Записаться к врачу</button>
        </div>
      </div>
    </header>
    <section class="specialist-details">
      <h2><?= preg_match('/врач|психиатр/ui', $doctor['role']) ? 'О враче' : 'О специалисте' ?></h2>
      <dl>
        <?php foreach ($doctor['facts'] as $key => $value): ?>
          <div><dt><?= $esc($key) ?></dt><dd><?= $esc($value) ?></dd></div>
        <?php endforeach ?>
      </dl>
    </section>
    <?php if ($publications): ?>
      <section>
        <h2>Статьи в блоге</h2>
        <div class="specialist-posts">
          <?php foreach ($publications as $publication): $entry = $publication['post']; ?>
            <a href="<?= $esc($entry['url']) ?>">
              <img src="<?= $esc($entry['cover']) ?>" alt="" width="480" height="270" loading="lazy">
              <small><?= $esc($publication['label']) ?></small>
              <strong><?= $esc($entry['title']) ?></strong>
            </a>
          <?php endforeach ?>
        </div>
      </section>
    <?php endif ?>
  </article>
</main>
