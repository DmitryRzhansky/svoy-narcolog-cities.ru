<?php
declare(strict_types=1);

$root = dirname(__DIR__);
$path = $root . '/app/data/blog/alkogol-posle-kapelnitsy-ot-zapoya/article.html';
$html = file_get_contents($path);
if (!is_string($html)) {
    fwrite(STDERR, "read fail\n");
    exit(1);
}

for ($i = 0; $i < 40; $i++) {
    $next = preg_replace(
        '#<div class="nova-panel(?:\s+nova-panel--[a-z0-9-]+)?">\s*(.*?)\s*</div>#su',
        '$1',
        $html
    );
    if ($next === null || $next === $html) {
        break;
    }
    $html = $next;
}

$html = preg_replace(
    '#<div class="nova-panel-stack[^"]*"[^>]*>(.*?)</div>#su',
    '$1',
    $html
) ?? $html;

$html = preg_replace('#<div class="nova-panel-stack[^"]*"[^>]*>\s*</div>#u', '', $html) ?? $html;

file_put_contents($path, $html);
echo 'nova-panel count: ' . substr_count($html, 'nova-panel') . "\n";