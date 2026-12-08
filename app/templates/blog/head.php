<?php
if (!defined('SITE_RENDERING')) { http_response_code(404); exit; }
$entry = $blog['article'];
$styles = ['/assets/css/blog/blog.css'];
$scripts = [];
if ($entry && empty($blog['planner'])) {
    $styles[] = '/assets/css/blog/gallery.css';
    $scripts = ['/assets/js/blog/article.js', '/assets/js/blog/gallery.js'];
}
$styles = array_merge($styles, $entry['styles'] ?? []);
$scripts = array_merge($scripts, $entry['scripts'] ?? []);
?>
<?php if ($page['noindex']): ?><meta name="robots" content="noindex,follow"><?php endif ?>
<?php if (empty($blog['planner'])): ?>
<link rel="preload" as="image" href="<?= $headEscape($entry['cover'] ?? BlogCatalog::BANNER) ?>">
<?php endif ?>
<link rel="stylesheet" href="/assets/outreach-reference/fonts/phosphor/regular/style.css">
<?php foreach ($styles as $href): ?>
<link rel="stylesheet" href="<?= $headEscape($href) ?>">
<?php endforeach ?>
<?php if ($entry && empty($blog['planner'])): ?>
<script type="module">
  import { bindConsultForm } from '/assets/js/modules/consult-form.js';
  bindConsultForm(document.querySelector('.blog-consult form'));
</script>
<?php endif ?>
<?php foreach ($scripts as $src): ?>
<script defer src="<?= $headEscape($src) ?>"></script>
<?php endforeach ?>
