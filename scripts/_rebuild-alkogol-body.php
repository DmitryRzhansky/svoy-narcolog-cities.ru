<?php
declare(strict_types=1);
$root = dirname(__DIR__);
require_once $root . '/app/blog/BlogController.php';
$blogDir = $root . '/app/data/blog';
$slug = 'alkogol-posle-kapelnitsy-ot-zapoya';
$h = file_get_contents("$blogDir/$slug/article.html");
BlogBody::build($h, (new BlogCatalog($blogDir))->find($slug));
echo "ok\n";