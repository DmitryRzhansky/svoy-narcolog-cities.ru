<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
$dates = ['published_at' => ['calendar-blank', 'Опубликовано'], 'updated_at' => ['arrows-clockwise', 'Обновлено']];
?>
<div class="blog-credits">
  <?php if ($article['author'] || $article['reviewer']): ?>
    <div class="blog-byline">
      <?php foreach (['author' => 'Автор', 'reviewer' => 'Рецензент'] as $key => $label): ?>
        <?php if ($doctor = $article[$key]): ?>
          <div class="blog-byline__<?= $key ?>">
            <strong><?= $label ?></strong>
            <?= blogDoctor($doctor) ?>
          </div>
        <?php endif ?>
      <?php endforeach ?>
    </div>
  <?php endif ?>
  <dl class="blog-facts">
    <?php foreach ($dates as $key => [$icon, $label]): ?>
      <?php if (!empty($article[$key])): ?>
        <div>
          <dt><?= blogIcon($icon) ?><?= $label ?></dt>
          <dd><time datetime="<?= blogEscape($article[$key]) ?>"><?= blogDate($article[$key]) ?></time></dd>
        </div>
      <?php endif ?>
    <?php endforeach ?>
    <div><dt><?= blogIcon('clock') ?>Время чтения</dt><dd><?= (int) $blog['minutes'] ?> мин</dd></div>
    <?php if ($blog['views'] !== null): ?>
      <div><dt><?= blogIcon('eye') ?>Просмотры</dt><dd><?= number_format($blog['views'], 0, ',', ' ') ?></dd></div>
    <?php endif ?>
  </dl>
</div>
