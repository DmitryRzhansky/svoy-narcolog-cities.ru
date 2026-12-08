<?php if (!defined('SITE_RENDERING')) { http_response_code(404); exit; } ?><!doctype html>
<html lang="<?= htmlspecialchars((string) ($page['lang'] ?? 'ru'), ENT_QUOTES | ENT_SUBSTITUTE, 'UTF-8') ?>">
  <head>
<?php require __DIR__ . '/partials/head.php'; echo "\r\n"; ?>
  </head>
  <body<?= $page['body_attributes'] ?>>
<?php
require $pagePartials['prefix'];
require $pagePartials['header'];
echo "\r\n";
require $pagePartials['before_main'];
require $bodyTemplate;
if (!empty($blogSelections['service'])) {
    require __DIR__ . '/blog/related.php';
}
echo "\r\n";
require $pagePartials['after_main'];
require $pagePartials['footer'];
echo "\r\n";
require __DIR__ . '/components/consult-modal.php';
echo "\r\n";
require $pagePartials['suffix'];
?>
    <script src="//cdn.callibri.ru/callibri.js" type="text/javascript" charset="utf-8" defer></script>
<?php
echo "\r\n  </body>\r\n</html>\r\n";
